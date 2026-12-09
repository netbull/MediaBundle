<?php

declare(strict_types=1);

namespace NetBull\MediaBundle\Tests\Entity;

use Composer\InstalledVersions;
use Doctrine\DBAL\DriverManager;
use Doctrine\ORM\EntityManager;
use Doctrine\ORM\ORMSetup;
use Doctrine\ORM\Tools\SchemaTool;
use NetBull\MediaBundle\Entity\Media;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\TestCase;

/**
 * The table Doctrine makes for the Media entity, on whichever DBAL and ORM are installed. An app
 * builds it with the schema tools (doctrine:schema:create, :validate, migrations:diff), and those
 * read every column of the mapping: a column they cannot build breaks all of them for the whole app.
 *
 * No database server is needed: the statements are made for a SQLite database in memory.
 */
#[CoversClass(Media::class)]
class MediaSchemaTest extends TestCase
{
    public function testTheSchemaToolsBuildTheTableOnTheInstalledDbal(): void
    {
        $statements = $this->createSchema();

        $table = array_values(array_filter($statements, static fn (string $statement): bool => str_starts_with($statement, 'CREATE TABLE media (')));
        $index = array_values(array_filter($statements, static fn (string $statement): bool => str_contains($statement, 'idx_media_context_name')));

        self::assertCount(1, $table, 'One statement makes the table.');
        self::assertStringContainsString('context VARCHAR(64) DEFAULT NULL', $table[0]);
        self::assertCount(1, $index, 'The index by context and name is made with it.');
    }

    /**
     * A decimal that names no precision was NUMERIC(10, 0) to DBAL 3 and is an error to DBAL 4. The
     * mapping says it, so both make the column every existing table has.
     */
    public function testTheLengthOfAVideoIsTheColumnExistingTablesHave(): void
    {
        self::assertStringContainsString('length NUMERIC(10, 0) DEFAULT NULL', implode("\n", $this->createSchema()));
    }

    /**
     * The statements that make the schema of the entity.
     *
     * @return list<string>
     */
    private function createSchema(): array
    {
        if (!\extension_loaded('pdo_sqlite')) {
            self::markTestSkipped('The schema is built for a SQLite database in memory: pdo_sqlite is not loaded.');
        }

        $config = ORMSetup::createAttributeMetadataConfiguration([\dirname(__DIR__, 2) . '/src/Entity'], true);
        // The lazy objects of the language itself, where both PHP and the installed ORM have them
        // (PHP 8.4, ORM 3.4): the entity manager then needs no proxy library to be built.
        if (\PHP_VERSION_ID >= 80400 && version_compare(InstalledVersions::getVersion('doctrine/orm') ?? '0', '3.4.0', '>=')) {
            $config->enableNativeLazyObjects(true);
        }
        $connection = DriverManager::getConnection(['driver' => 'pdo_sqlite', 'memory' => true], $config);
        $entityManager = new EntityManager($connection, $config);

        return (new SchemaTool($entityManager))->getCreateSchemaSql([$entityManager->getClassMetadata(Media::class)]);
    }
}
