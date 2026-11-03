<?php

declare(strict_types=1);

namespace NetBull\MediaBundle\Tests\Provider;

use Gaufrette\Filesystem;
use NetBull\MediaBundle\Cdn\CdnInterface;
use NetBull\MediaBundle\Entity\Media;
use NetBull\MediaBundle\Provider\FileProvider;
use NetBull\MediaBundle\Signature\SimpleSignatureHasher;
use NetBull\MediaBundle\Thumbnail\ThumbnailInterface;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use RuntimeException;
use Symfony\Component\HttpFoundation\File\UploadedFile;
use Symfony\Component\Routing\RouterInterface;

/**
 * The stored file name's extension is what downstream code reads the format from (the contact
 * import parser picks its processor by it), but it used to come from libmagic alone, whose CSV
 * heuristic needs commas, two or more columns and identical field counts on every line. A
 * one-column phone list or a semicolon-separated export therefore sniffs as text/plain, was
 * stored as .txt and failed every import (14 of 14 .txt-stored imports by November 2026). The
 * upload's own extension now wins over such a generic verdict when the provider allows it, and
 * only then: a positive verdict stands, and nothing is ever promoted to markup or script.
 */
#[CoversClass(FileProvider::class)]
final class FileProviderReferenceNameTest extends TestCase
{
    /** The connectix "file" provider allow-lists (a subset). */
    private const array EXTENSIONS = ['pdf', 'txt', 'xls', 'xlsx', 'csv', 'xml', 'html'];

    private const array MIME_TYPES = [
        'application/pdf',
        'text/plain',
        'text/html',
        'application/vnd.ms-excel',
        'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
        'application/csv',
    ];

    /** @var list<string> */
    private array $tempFiles = [];

    protected function tearDown(): void
    {
        foreach ($this->tempFiles as $file) {
            @unlink($file);
        }
    }

    #[DataProvider('storedExtensions')]
    public function testTheStoredExtension(string $clientName, ?string $sniffedMimeType, ?string $sniffedExtension, string $expected, string $because): void
    {
        $media = $this->upload($clientName, $sniffedMimeType, $sniffedExtension);

        $this->provider(self::EXTENSIONS, self::MIME_TYPES)->transform($media);

        self::assertSame($expected, pathinfo((string) $media->getProviderReference(), \PATHINFO_EXTENSION), $because);
        self::assertSame($sniffedMimeType, $media->getContentType(), 'the content type stays the sniffed one; the client never picks it');
    }

    /**
     * @return iterable<string, array{string, ?string, ?string, string, string}>
     */
    public static function storedExtensions(): iterable
    {
        yield 'one-column phone list' => ['phones.csv', 'text/plain', 'txt', 'csv', 'libmagic cannot see a CSV without commas; the uploader said csv and csv is allowed'];
        yield 'upper-case client extension' => ['PHONES.CSV', 'text/plain', 'txt', 'csv', 'the stored extension is lowercased'];
        yield 'csv the sniffer recognised' => ['phones.csv', 'text/csv', 'csv', 'csv', 'unchanged'];
        yield 'spreadsheet renamed to csv' => ['table.csv', 'application/vnd.ms-excel', 'xls', 'xls', 'a positive verdict stands even when the filename disagrees'];
        yield 'csv renamed to xls' => ['phones.xls', 'text/plain', 'txt', 'txt', 'xls is a binary application/* format; a text body cannot be one'];
        yield 'csv renamed to pdf' => ['phones.pdf', 'text/plain', 'txt', 'txt', 'same for pdf'];
        yield 'script with a text body' => ['shell.php', 'text/plain', 'txt', 'txt', 'php is not on the allow-list'];
        yield 'text body named html' => ['page.html', 'text/plain', 'txt', 'txt', 'html is allowed and text/*, but the CDN would serve it as HTML: never promoted on a generic verdict'];
        yield 'real html page' => ['page.html', 'text/html', 'html', 'html', 'a positive verdict is kept as before'];
        yield 'bytes named xlsx' => ['report.xlsx', 'application/octet-stream', 'bin', 'xlsx', 'an empty verdict defers to an allowed client extension of any family'];
        yield 'bytes named csv' => ['phones.csv', 'application/octet-stream', 'bin', 'csv', 'same for a text format; the reader of the file reports what it really is'];
        yield 'no client extension' => ['phones', 'text/plain', 'txt', 'txt', 'nothing to prefer'];
    }

    public function testBytesNamedHtmlAreRejectedRatherThanPromoted(): void
    {
        $media = $this->upload('page.html', 'application/octet-stream', 'bin');

        $this->expectException(RuntimeException::class);
        $this->expectExceptionMessage('The uploaded file is not allowed');

        $this->provider(self::EXTENSIONS, self::MIME_TYPES)->transform($media);
    }

    public function testProvidersWithoutAnAllowListKeepTrustingTheSnifferAlone(): void
    {
        $media = $this->upload('phones.csv', 'text/plain', 'txt');

        $this->provider([], [])->transform($media);

        self::assertSame('txt', pathinfo((string) $media->getProviderReference(), \PATHINFO_EXTENSION));
    }

    public function testNoExtensionAtAllLeavesNoTrailingDot(): void
    {
        $media = $this->upload('phones', null, null);

        $this->provider([], [])->transform($media);

        self::assertMatchesRegularExpression('/^[0-9a-f]{40}$/', (string) $media->getProviderReference());
    }

    public function testACsvOnlyAllowListAcceptsAOneColumnPhoneList(): void
    {
        $media = $this->upload('phones.csv', 'text/plain', 'txt');

        $this->provider(['csv'], ['text/csv'])->transform($media);

        self::assertSame('csv', pathinfo((string) $media->getProviderReference(), \PATHINFO_EXTENSION));
    }

    #[DataProvider('rejectedByACsvOnlyAllowList')]
    public function testACsvOnlyAllowListStillRejectsDisguisedUploads(string $clientName, ?string $sniffedMimeType, ?string $sniffedExtension): void
    {
        $media = $this->upload($clientName, $sniffedMimeType, $sniffedExtension);

        $this->expectException(RuntimeException::class);
        $this->expectExceptionMessage('The uploaded file is not allowed');

        $this->provider(['csv'], ['text/csv'])->transform($media);
    }

    /**
     * @return iterable<string, array{string, ?string, ?string}>
     */
    public static function rejectedByACsvOnlyAllowList(): iterable
    {
        yield 'text body with a script extension' => ['shell.php', 'text/plain', 'txt'];
        yield 'script named csv' => ['shell.csv', 'text/x-php', 'php'];
        yield 'spreadsheet named csv' => ['table.csv', 'application/vnd.ms-excel', 'xls'];
    }

    /**
     * End to end through the real sniffer, with the shape of the client file that failed in
     * production: UTF-8 BOM, CRLF, a header and one phone number per line. Whatever this
     * machine's libmagic calls it (text/plain or text/csv), it is stored as .csv.
     */
    public function testARealOneColumnPhoneListIsStoredAsCsv(): void
    {
        $path = $this->tempFile("\xEF\xBB\xBFphone\r\n+359888000001\r\n+359888000002\r\n+359888000003\r\n");
        $media = (new Media())
            ->setContext('contact_import')
            ->setBinaryContent(new UploadedFile($path, 'Connectix_Viber_BG_Combined.csv', null, null, true));

        $this->provider(self::EXTENSIONS, self::MIME_TYPES)->transform($media);

        self::assertSame('csv', pathinfo((string) $media->getProviderReference(), \PATHINFO_EXTENSION));
        self::assertContains($media->getContentType(), ['text/plain', 'text/csv']);
        self::assertSame('Connectix_Viber_BG_Combined.csv', $media->getName());
    }

    private function upload(string $clientName, ?string $sniffedMimeType, ?string $sniffedExtension): Media
    {
        $path = $this->tempFile("phone\r\n+359888000001\r\n");

        // Fixed sniffing results, so the rule under test does not depend on this machine's libmagic.
        $file = new class($path, $clientName, $sniffedMimeType, $sniffedExtension) extends UploadedFile {
            public function __construct(string $path, string $clientName, private readonly ?string $sniffedMimeType, private readonly ?string $sniffedExtension)
            {
                parent::__construct($path, $clientName, null, null, true);
            }

            public function getMimeType(): ?string
            {
                return $this->sniffedMimeType;
            }

            public function guessExtension(): ?string
            {
                return $this->sniffedExtension;
            }
        };

        return (new Media())->setContext('contact_import')->setBinaryContent($file);
    }

    private function tempFile(string $content): string
    {
        $path = (string) tempnam(sys_get_temp_dir(), 'nbm_');
        file_put_contents($path, $content);
        $this->tempFiles[] = $path;

        return $path;
    }

    /**
     * @param list<string> $allowedExtensions
     * @param list<string> $allowedMimeTypes
     */
    private function provider(array $allowedExtensions, array $allowedMimeTypes): FileProvider
    {
        return new FileProvider(
            'netbull_media.provider.file',
            $this->createStub(Filesystem::class),
            $this->createStub(CdnInterface::class),
            $this->createStub(ThumbnailInterface::class),
            $this->createStub(RouterInterface::class),
            new SimpleSignatureHasher('secret'),
            $allowedExtensions,
            $allowedMimeTypes,
        );
    }
}
