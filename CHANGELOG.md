## [7.2.19](https://github.com/netbull/MediaBundle/compare/v7.2.18...v7.2.19) (2026-12-09)

### Bug Fixes

* **orm:** the length of a media states its precision, so DBAL 4 can build its table ([80d8c39](https://github.com/netbull/MediaBundle/commit/80d8c3972794d605a4fbc6199b98172729d6d07e))

## [7.2.18](https://github.com/netbull/MediaBundle/compare/v7.2.17...v7.2.18) (2026-12-08)

### Bug Fixes

* **deps:** allow doctrine/collections 3 ([82440a5](https://github.com/netbull/MediaBundle/commit/82440a51d14cd871e4db452ec95843a1e59c634f))

## [7.2.17](https://github.com/netbull/MediaBundle/compare/v7.2.16...v7.2.17) (2026-11-03)


### Bug Fixes

* **provider:** keep the upload's extension when libmagic has no verdict ([08580af](https://github.com/netbull/MediaBundle/commit/08580af538cd47365f2c57784a0f9c22605fa148))

## [7.2.16](https://github.com/netbull/MediaBundle/compare/v7.2.15...v7.2.16) (2026-10-30)


### Bug Fixes

* **twig:** render an empty string for a missing media instead of a TypeError ([d2675bf](https://github.com/netbull/MediaBundle/commit/d2675bf2d2c2a77370154f3373e5a767a74a4864))

## [7.2.15](https://github.com/netbull/MediaBundle/compare/v7.2.14...v7.2.15) (2026-10-24)


### Bug Fixes

* **provider:** delete the previous original from the media's own directory on re-upload ([39a9680](https://github.com/netbull/MediaBundle/commit/39a9680a212836e6e39ff11055212783f5725aec))

## [7.2.14](https://github.com/netbull/MediaBundle/compare/v7.2.13...v7.2.14) (2026-08-14)


### Bug Fixes

* orphan thumbnails on video delete ([77ff7d3](https://github.com/netbull/MediaBundle/commit/77ff7d39329db6e53742b9e26cd71b513fa52248))

## [7.2.13](https://github.com/netbull/MediaBundle/compare/v7.2.12...v7.2.13) (2026-06-24)


### Bug Fixes

* suppress the exif bad data reading ([a7516f6](https://github.com/netbull/MediaBundle/commit/a7516f605055e5a4c408e0e8938753e938cdf8ca))

## [7.2.12](https://github.com/netbull/MediaBundle/compare/v7.2.11...v7.2.12) (2026-06-17)


### Bug Fixes

* moved the mode to stream/redirect by making stream the default one ([621a24a](https://github.com/netbull/MediaBundle/commit/621a24aa6ec500ea960d9dae8ce97fc7922d1e5e))
* moved the mode to stream/redirect by making stream the default one ([4515de7](https://github.com/netbull/MediaBundle/commit/4515de749ce393dab8b8a31631bf5da908cf4b1d))

## [7.2.11](https://github.com/netbull/MediaBundle/compare/v7.2.10...v7.2.11) (2026-06-12)


### Bug Fixes

* removed hard ext-exif dependency ([e00f1ea](https://github.com/netbull/MediaBundle/commit/e00f1ea873287eae31a0138950d8bcb6442956b4))

## [7.2.10](https://github.com/netbull/MediaBundle/compare/v7.2.9...v7.2.10) (2026-06-12)


### Bug Fixes

* added index ([5bb86aa](https://github.com/netbull/MediaBundle/commit/5bb86aadc9266d0568fcd5fb1642ab62525f7fa3))

## [7.2.9](https://github.com/netbull/MediaBundle/compare/v7.2.8...v7.2.9) (2026-06-05)


### Bug Fixes

* adjustments ([9726346](https://github.com/netbull/MediaBundle/commit/972634605297a4b8a398e61cea74abb148273de0))
* change the license and prepared for recipes contrib submission ([3b220ee](https://github.com/netbull/MediaBundle/commit/3b220eefd33937e65b4a7aa0feecb64804db5212))
* drop symfony 7.2 and 7.3 support due to EOL / security advisory block ([0ca12c3](https://github.com/netbull/MediaBundle/commit/0ca12c389aa7adcde7b165a17e0eb6b063c7574d))
* improved async processing and small tweaks ([bbfd130](https://github.com/netbull/MediaBundle/commit/bbfd130f5599adc4ea4bebe7c94a40f944a7e0bd))
* improved bundle ([46006ad](https://github.com/netbull/MediaBundle/commit/46006ad81b2504e985a06ef4f24438e4b24e718e))
* improved bundle compability ([aa8e76b](https://github.com/netbull/MediaBundle/commit/aa8e76bbf3b022098ff576233e25491e513ded34))
* made the messenger optional ([4f801cd](https://github.com/netbull/MediaBundle/commit/4f801cd3a638ccfa7428d3aa52d53bd6b8cb5f14))
* restored smoke test ([139a44a](https://github.com/netbull/MediaBundle/commit/139a44a1cbf7a6efd2835c56bf6ed958f998e30b))

## [7.2.8](https://github.com/netbull/MediaBundle/compare/v7.2.7...v7.2.8) (2026-06-04)


### Bug Fixes

* added fork option defaults to TRUE ([de23515](https://github.com/netbull/MediaBundle/commit/de2351586a1bd7fec5b4cbef2002d40590fa5ec4))

## [7.2.7](https://github.com/netbull/MediaBundle/compare/v7.2.6...v7.2.7) (2026-01-28)


### Bug Fixes

* service lookup ([079c96e](https://github.com/netbull/MediaBundle/commit/079c96e9e96f5d1f9c3f84438840eac4ebeadaf5))

## [7.2.6](https://github.com/netbull/MediaBundle/compare/v7.2.5...v7.2.6) (2026-01-28)


### Bug Fixes

* added config examples ([22f2140](https://github.com/netbull/MediaBundle/commit/22f2140b2aa6f7d5b3e26d354d2cf6112a5f2841))

## [7.2.5](https://github.com/netbull/MediaBundle/compare/v7.2.4...v7.2.5) (2026-01-28)


### Bug Fixes

* services ([dfa622e](https://github.com/netbull/MediaBundle/commit/dfa622e1e1dc45444933cdcc81cdc8fd12f94335))

## [7.2.4](https://github.com/netbull/MediaBundle/compare/v7.2.3...v7.2.4) (2026-01-28)


### Bug Fixes

* services ([838b58d](https://github.com/netbull/MediaBundle/commit/838b58d57aa966f5bd8efb39e14450b6b9640ead))

## [7.2.3](https://github.com/netbull/MediaBundle/compare/v7.2.2...v7.2.3) (2026-01-28)


### Bug Fixes

* services ([e61a719](https://github.com/netbull/MediaBundle/commit/e61a719516ed5b83b1fdcddf19a4354b6a0b6706))

## [7.2.2](https://github.com/netbull/MediaBundle/compare/v7.2.1...v7.2.2) (2026-01-28)


### Bug Fixes

* added extension alias ([9a22b74](https://github.com/netbull/MediaBundle/commit/9a22b74d298f2382de40b1e5dc66219a413884b2))

## [7.2.1](https://github.com/netbull/MediaBundle/compare/v7.2.0...v7.2.1) (2026-01-28)


### Bug Fixes

* added PHP-CS-Fixer ([8ebfec7](https://github.com/netbull/MediaBundle/commit/8ebfec744eae5a72466ee9e11810eccae43c69e1))

# [7.2.0](https://github.com/netbull/MediaBundle/compare/v7.1.2...v7.2.0) (2026-01-28)


### Bug Fixes

* added PHP-CS-Fixer ([ca08f79](https://github.com/netbull/MediaBundle/commit/ca08f798732e8cb5fc7953196e28f0d4c0109ed7))


### Features

* modernize the bundle ([27f3fe9](https://github.com/netbull/MediaBundle/commit/27f3fe94e4755ca50f064b8aab66fef255cd3aa8))

## [7.1.2](https://github.com/netbull/MediaBundle/compare/v7.1.1...v7.1.2) (2026-01-28)


### Bug Fixes

* s3 fallback to local storage if not configured ([23366c6](https://github.com/netbull/MediaBundle/commit/23366c6d7b4d3527a898e4e58ee023e7acd6bc0a))

## [7.1.1](https://github.com/netbull/MediaBundle/compare/v7.1.0...v7.1.1) (2026-01-24)


### Bug Fixes

* added contentType to the repository methods ([f78f003](https://github.com/netbull/MediaBundle/commit/f78f00309ed92e5ac8b092d1d728ccf6b8936a8e))

# [7.1.0](https://github.com/netbull/MediaBundle/compare/v7.0.10...v7.1.0) (2025-12-31)


### Features

* bump to php 8.4 ([08b0e9c](https://github.com/netbull/MediaBundle/commit/08b0e9c3d7f74b995006781deb0c9f238580fc4e))

## [7.0.10](https://github.com/netbull/MediaBundle/compare/v7.0.9...v7.0.10) (2025-12-28)


### Bug Fixes

* allot nullable ([e972686](https://github.com/netbull/MediaBundle/commit/e972686832a59c1477aaa4a6bb1593b08fdcb0f5))

## [7.0.9](https://github.com/netbull/MediaBundle/compare/v7.0.8...v7.0.9) (2025-12-27)


### Bug Fixes

* deprecations ([d4eab20](https://github.com/netbull/MediaBundle/commit/d4eab20bac93a229038ff76be26b87928afe26d6))

## [7.0.8](https://github.com/netbull/MediaBundle/compare/v7.0.7...v7.0.8) (2025-11-21)


### Bug Fixes

* allow versions ([852700d](https://github.com/netbull/MediaBundle/commit/852700d444a1d17b4690df1cdd19504e2de33ef5))

## [7.0.7](https://github.com/netbull/MediaBundle/compare/v7.0.6...v7.0.7) (2025-07-10)


### Bug Fixes

* download response ([d2f6d41](https://github.com/netbull/MediaBundle/commit/d2f6d4115a3f6d1006b692cc173761daf7f48a03))

## [7.0.6](https://github.com/netbull/MediaBundle/compare/v7.0.5...v7.0.6) (2025-06-27)


### Bug Fixes

* removed animation on PNGs ([eabe7ee](https://github.com/netbull/MediaBundle/commit/eabe7eecddd5bf08b03c24be2218150ab8fb41e8))

## [7.0.5](https://github.com/netbull/MediaBundle/compare/v7.0.4...v7.0.5) (2025-06-26)


### Bug Fixes

* adjustment ([d6237d1](https://github.com/netbull/MediaBundle/commit/d6237d14e102d4a31cb1078e3f54e5bb50a219ec))

## [7.0.4](https://github.com/netbull/MediaBundle/compare/v7.0.3...v7.0.4) (2025-06-20)


### Bug Fixes

* fixFilename ([d06e59f](https://github.com/netbull/MediaBundle/commit/d06e59fd42f9fbdb71322f87597052f5a6e2cf93))

## [7.0.3](https://github.com/netbull/MediaBundle/compare/v7.0.2...v7.0.3) (2025-06-17)


### Bug Fixes

* dependency ([78b64b7](https://github.com/netbull/MediaBundle/commit/78b64b779a8544da0fe223fd12668a59194a4bf4))

## [7.0.2](https://github.com/netbull/MediaBundle/compare/v7.0.1...v7.0.2) (2025-05-23)


### Bug Fixes

* dependency ([f0a16c2](https://github.com/netbull/MediaBundle/commit/f0a16c2b968d5df4147cffead9c169a120e76660))

## [7.0.1](https://github.com/netbull/MediaBundle/compare/v7.0.0...v7.0.1) (2025-05-22)


### Bug Fixes

* moved to netebull/doctrine-behaviours ([f37cb75](https://github.com/netbull/MediaBundle/commit/f37cb75ccd1a227e035677cb36a4ef3c41964ed3))

# [7.0.0](https://github.com/netbull/MediaBundle/compare/v6.4.15...v7.0.0) (2025-05-22)


* Update README.md ([be4b371](https://github.com/netbull/MediaBundle/commit/be4b371a74b24df0d36e5f33605b4172792202a1))


### BREAKING CHANGES

* bump

## [6.4.15](https://github.com/netbull/MediaBundle/compare/v6.4.14...v6.4.15) (2024-12-30)


### Bug Fixes

* RolesSecurityStrategy check ([0952e77](https://github.com/netbull/MediaBundle/commit/0952e77a14fd2fafa8737ade4f83b735d4d06448))

## [6.4.14](https://github.com/netbull/MediaBundle/compare/v6.4.13...v6.4.14) (2024-11-06)


### Bug Fixes

* forked process environment variables issue ([1c1f154](https://github.com/netbull/MediaBundle/commit/1c1f154188a4f09ec40a36d3212017a5ebb5792b))

## [6.4.13](https://github.com/netbull/MediaBundle/compare/v6.4.12...v6.4.13) (2024-11-05)


### Bug Fixes

* configuration ([a9d40fb](https://github.com/netbull/MediaBundle/commit/a9d40fbedb719029a250fe3ffe1bf4e21b4b647d))

## [6.4.12](https://github.com/netbull/MediaBundle/compare/v6.4.11...v6.4.12) (2024-11-04)


### Bug Fixes

* event listener ([ed2c0c9](https://github.com/netbull/MediaBundle/commit/ed2c0c99835952a2a4f6bed0a3244f6a7be1e504))

## [6.4.11](https://github.com/netbull/MediaBundle/compare/v6.4.10...v6.4.11) (2024-11-04)


### Bug Fixes

* event listener ([248ac53](https://github.com/netbull/MediaBundle/commit/248ac530a0edfb863c7add6d9c4b3c76659f7ae6))

## [6.4.10](https://github.com/netbull/MediaBundle/compare/v6.4.9...v6.4.10) (2024-11-02)


### Bug Fixes

* commands ([1b069f7](https://github.com/netbull/MediaBundle/commit/1b069f71c7c3822103130c44c8baca138de20df6))

## [6.4.9](https://github.com/netbull/MediaBundle/compare/v6.4.8...v6.4.9) (2024-11-01)


### Bug Fixes

* MediaEventSubscriber -> MediaListener ([aebb140](https://github.com/netbull/MediaBundle/commit/aebb14008d7926bab932817df2b1050122fff33d))
* wrong data type ([daac8ce](https://github.com/netbull/MediaBundle/commit/daac8ce7583c3193a7f12c7c9b3f40be08a67196))

## [6.4.8](https://github.com/netbull/MediaBundle/compare/v6.4.7...v6.4.8) (2024-11-01)


### Bug Fixes

* subscriber ([fca2eb5](https://github.com/netbull/MediaBundle/commit/fca2eb535e946df89121e6c1da0e7f02a1fc8e52))

## [6.4.7](https://github.com/netbull/MediaBundle/compare/v6.4.6...v6.4.7) (2024-11-01)


### Bug Fixes

* findMain return type ([deb9b76](https://github.com/netbull/MediaBundle/commit/deb9b763af2a29697d6b01b1cb4c0e1b552d81c8))

## [6.4.6](https://github.com/netbull/MediaBundle/compare/v6.4.5...v6.4.6) (2024-11-01)


### Bug Fixes

* findMain return type ([55ce765](https://github.com/netbull/MediaBundle/commit/55ce7654b763750fb91fd59319165f38c30d1a94))
* removed credentials requirement ([dabefbb](https://github.com/netbull/MediaBundle/commit/dabefbb8fe50fb8c6d77d4b2f1706a5642be178c))

## [6.4.5](https://github.com/netbull/MediaBundle/compare/v6.4.4...v6.4.5) (2024-11-01)


### Bug Fixes

* removed credentials requirement ([4a14e98](https://github.com/netbull/MediaBundle/commit/4a14e98c96ce53d09e6ab585f415843dfa22aeee))

## [6.4.4](https://github.com/netbull/MediaBundle/compare/v6.4.3...v6.4.4) (2024-10-28)


### Bug Fixes

* decimal type ([761028c](https://github.com/netbull/MediaBundle/commit/761028c7a81ee02ec6be36e0d0031d87e58823c6))

## [6.4.3](https://github.com/netbull/MediaBundle/compare/v6.4.2...v6.4.3) (2024-10-21)


### Bug Fixes

* moved from annotations to attributes ([957c32e](https://github.com/netbull/MediaBundle/commit/957c32ea94ff7b94adca7ef0983d7d316337883c))

## [6.4.2](https://github.com/netbull/MediaBundle/compare/v6.4.1...v6.4.2) (2024-10-21)


### Bug Fixes

* adjusted the deprecations ([69f5af0](https://github.com/netbull/MediaBundle/commit/69f5af08b77752567711d75bbfad8b67508e4142))

## [6.4.1](https://github.com/netbull/MediaBundle/compare/v6.4.0...v6.4.1) (2024-10-21)


### Bug Fixes

* adjusted the deprecations ([d694043](https://github.com/netbull/MediaBundle/commit/d694043937b635314a1bc04320277327fd7e8903))

# [6.4.0](https://github.com/netbull/MediaBundle/compare/v6.3.0...v6.4.0) (2024-10-21)


### Features

* adjusted to 6.4.* ([e90a346](https://github.com/netbull/MediaBundle/commit/e90a346750069c013cf7f8c1cf60fcbfcd53bd7d))

# [6.2.0](https://github.com/netbull/MediaBundle/compare/v6.1.6...v6.2.0) (2024-10-21)


### Features

* bump symfony versions ([3af048f](https://github.com/netbull/MediaBundle/commit/3af048f73632f1f926ccf7a2cd2e9b8f236ec4cd))

## [6.1.6](https://github.com/netbull/MediaBundle/compare/v6.1.5...v6.1.6) (2024-08-27)


### Bug Fixes

* added proper exception ([27865de](https://github.com/netbull/MediaBundle/commit/27865de3575ad5447d48bfe8172bacbb9b122762))

## [6.1.5](https://github.com/netbull/MediaBundle/compare/v6.1.4...v6.1.5) (2024-08-27)


### Bug Fixes

* removed not needed format normalization ([8893c6d](https://github.com/netbull/MediaBundle/commit/8893c6db5f19c217ba5b4f14cc393d8265cc0162))

## [6.1.4](https://github.com/netbull/MediaBundle/compare/v6.1.3...v6.1.4) (2024-08-27)


### Bug Fixes

* headers ([d7b220a](https://github.com/netbull/MediaBundle/commit/d7b220a2454e4fba98b1d90e42c5d921be7eef83))

## [6.1.3](https://github.com/netbull/MediaBundle/compare/v6.1.2...v6.1.3) (2024-08-27)


### Bug Fixes

* helper path ([0965d95](https://github.com/netbull/MediaBundle/commit/0965d95a9bab712fe5254b15ba2ca02d5c769689))

## [6.1.2](https://github.com/netbull/MediaBundle/compare/v6.1.1...v6.1.2) (2024-08-27)


### Bug Fixes

* added twig filter ([2c1ffd7](https://github.com/netbull/MediaBundle/commit/2c1ffd7ed453a0f842be8920b734a3e70d8beff9))

## [6.1.1](https://github.com/netbull/MediaBundle/compare/v6.1.0...v6.1.1) (2024-08-27)


### Bug Fixes

* adjusted the format ([e808fe4](https://github.com/netbull/MediaBundle/commit/e808fe43234aafe2361e66bae2c2dd9773479b94))

# [6.1.0](https://github.com/netbull/MediaBundle/compare/v6.0.2...v6.1.0) (2024-08-27)


### Features

* added HashSecurityStrategy ([f899ba2](https://github.com/netbull/MediaBundle/commit/f899ba2d7210994a8410d00698047828f87182b7))

## [6.0.2](https://github.com/netbull/MediaBundle/compare/v6.0.1...v6.0.2) (2023-12-06)


### Bug Fixes

* added option to change resize adapter ([7821758](https://github.com/netbull/MediaBundle/commit/78217583d749f66e7dc1afe07e8f27e0eb0a78e6))

## [6.0.1](https://github.com/netbull/MediaBundle/compare/v6.0.0...v6.0.1) (2023-09-28)


### Performance Improvements

* **pencil:** bump versions ([2ab2a9a](https://github.com/netbull/MediaBundle/commit/2ab2a9a66a6b3b384932ccd358d8ee2687ddcaec))

# [6.0.0](https://github.com/netbull/MediaBundle/compare/v5.4.2...v6.0.0) (2023-09-28)


### Performance Improvements

* **pencil:** bump versions ([8a1c8a0](https://github.com/netbull/MediaBundle/commit/8a1c8a0b8744c0446721dd78d6fb0bc746e40a2b))


### BREAKING CHANGES

* **pencil:** bump to Symfony 6.3

## [5.4.2](https://github.com/netbull/MediaBundle/compare/v5.4.1...v5.4.2) (2023-01-21)


### Bug Fixes

* clean deprecations ([e938a41](https://github.com/netbull/MediaBundle/commit/e938a4164c66dfe0d714024cb5a64d84a662018f))
* clean deprecations ([aae20b6](https://github.com/netbull/MediaBundle/commit/aae20b6aa187a169bb736b388df9758054e2904e))
* clean deprecations ([875e3fd](https://github.com/netbull/MediaBundle/commit/875e3fd0bd50611c62828acee27f2e44c87c353d))

## [5.4.1](https://github.com/netbull/MediaBundle/compare/v5.4.0...v5.4.1) (2022-07-06)


### Bug Fixes

* added actions ([d9c66b8](https://github.com/netbull/MediaBundle/commit/d9c66b8fb71af6fdb9e73df3924f353ce7a56e7e))
* added actions ([e0844ac](https://github.com/netbull/MediaBundle/commit/e0844ac4c153aacba440cb6e5134e12386d2a774))
