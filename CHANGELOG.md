# Changelog

## [2.0.1](https://github.com/rtCamp/onesearch/compare/v2.0.0...v2.0.1) (2026-12-07)


### Changed

* **deps-dev:** bump phpstan/phpstan-deprecation-rules ([#403](https://github.com/rtCamp/onesearch/issues/403)) ([6566895](https://github.com/rtCamp/onesearch/commit/6566895c4b204b6b1d89cf9b70d31bb4e9c49ef5))
* **deps-dev:** bump the npm-dev-minor-patch group with 2 updates ([#404](https://github.com/rtCamp/onesearch/issues/404)) ([5e92e24](https://github.com/rtCamp/onesearch/commit/5e92e24a7389adc33a1df51956639d0abe029451))
* **deps-dev:** bump the npm-dev-minor-patch group with 5 updates ([#409](https://github.com/rtCamp/onesearch/issues/409)) ([068a8e8](https://github.com/rtCamp/onesearch/commit/068a8e8cd2f6714e8429684f89ac244274616702))
* **deps:** bump actions/setup-node ([#408](https://github.com/rtCamp/onesearch/issues/408)) ([a8126bd](https://github.com/rtCamp/onesearch/commit/a8126bd399cd24455d2eb75cb87505f52dc574a4))
* **deps:** bump amannn/action-semantic-pull-request ([#405](https://github.com/rtCamp/onesearch/issues/405)) ([4b5752e](https://github.com/rtCamp/onesearch/commit/4b5752e37ecc16d7b2c2653c9b5f95689fb7dd34))

## [2.0.0](https://github.com/rtCamp/onesearch/compare/v1.1.2...v2.0.0) (2026-11-24)

### ⚠ BREAKING CHANGES

> [!IMPORTANT]
> This major update rebuilds the plugin and changes how indexing and search are handled and stored. It is strongly recommended to turn on 'OneSearch > Settings > Delete plugin data on deactivation' after updating, then deactivate, reactivate and configure it afresh.

- bump min WP to 6.9 and lock @wordpress/* deps ([#361](https://github.com/rtCamp/onesearch/issues/361))

### Added

- add setting to delete plugin data on deactivation ([#383](https://github.com/rtCamp/onesearch/issues/383)) ([d1525d1](https://github.com/rtCamp/onesearch/commit/d1525d1b512625987db95b0539fd8e91536f31cb))
- delete removed sites' records in the background ([#366](https://github.com/rtCamp/onesearch/issues/366)) ([52b16b4](https://github.com/rtCamp/onesearch/commit/52b16b4d07dd2a7101bfa01cb3dfcd78b0fda2a2))
- implement async job handling ([#365](https://github.com/rtCamp/onesearch/issues/365)) ([5378c4c](https://github.com/rtCamp/onesearch/commit/5378c4c871c990723d88192d16eb83fd75447aca))
- migrate Algolia v3 to v4 and refactor internal usage ([#323](https://github.com/rtCamp/onesearch/issues/323)) ([bf7231f](https://github.com/rtCamp/onesearch/commit/bf7231f44d325c45d7d0c104d92736d3d84a2a1a))

### Fixed

- add menu icon styles for full opacity in admin screens ([#372](https://github.com/rtCamp/onesearch/issues/372)) ([b3be2eb](https://github.com/rtCamp/onesearch/commit/b3be2ebc2527a478345b8ae690c59c0aa2481aa6))
- admin screen bugs and accessibility ([#354](https://github.com/rtCamp/onesearch/issues/354)) ([8983ee9](https://github.com/rtCamp/onesearch/commit/8983ee92f520aaf7e082a8f6a3598dd30ade581c))
- admin settings cleanup ([#362](https://github.com/rtCamp/onesearch/issues/362)) ([a873ef9](https://github.com/rtCamp/onesearch/commit/a873ef9995cbe3a602a098b32bdf9a7151fffb80))
- bump min WP to 6.9 and lock @wordpress/* deps ([#361](https://github.com/rtCamp/onesearch/issues/361)) ([befa60e](https://github.com/rtCamp/onesearch/commit/befa60e4683677816f88b1f609d59b7b8f80bc5d))
- cleanup brand sites after removal ([#352](https://github.com/rtCamp/onesearch/issues/352)) ([2e9a0f0](https://github.com/rtCamp/onesearch/commit/2e9a0f0989eecb99c281fa7a027683cd28a757a4))
- **deps:** replace `copy-webpack-plugin` with native`output.copy` ([#357](https://github.com/rtCamp/onesearch/issues/357)) ([014ff0a](https://github.com/rtCamp/onesearch/commit/014ff0aa0b400a45010e76ffb8f3adf97421b3c8))
- deregister brand sites on uninstall ([#343](https://github.com/rtCamp/onesearch/issues/343)) ([8a92e74](https://github.com/rtCamp/onesearch/commit/8a92e74f2f574ba9a406a934b7a17333d023308b))
- detect duplicate brand site urls across http and https ([#402](https://github.com/rtCamp/onesearch/issues/402)) ([e97321f](https://github.com/rtCamp/onesearch/commit/e97321f99ae2b69364ca34858441919099dc9600))
- handle brand sites through the governing site's server ([#353](https://github.com/rtCamp/onesearch/issues/353)) ([e7ef611](https://github.com/rtCamp/onesearch/commit/e7ef611f7682c4396f8332b416417987956ebb7c))
- handle VIP edge server 502 errors in shared site checks ([#380](https://github.com/rtCamp/onesearch/issues/380)) ([0cd5124](https://github.com/rtCamp/onesearch/commit/0cd512432ae7fa3bec0befce20e6cc0a5f696ff3))
- improve 502 error page handling by injecting response header only on VIP sites ([#382](https://github.com/rtCamp/onesearch/issues/382)) ([e919476](https://github.com/rtCamp/onesearch/commit/e91947626bfedc5ca8ab50ea4f52f51669e724fe))
- improve chunking logic for Algolia records to handle oversized content ([#376](https://github.com/rtCamp/onesearch/issues/376)) ([6b11151](https://github.com/rtCamp/onesearch/commit/6b11151c6aad1fd9a64ffb988ba9e0bc24c8a0c9))
- index only public content and keep records under Algolia's size limit ([#346](https://github.com/rtCamp/onesearch/issues/346)) ([a173950](https://github.com/rtCamp/onesearch/commit/a173950fe2acb690d92895a0e32a0552091bfd82))
- keep the index in sync when posts and media change ([#348](https://github.com/rtCamp/onesearch/issues/348)) ([2b86b30](https://github.com/rtCamp/onesearch/commit/2b86b304987604a79a86e71e9b5519c638891e95))
- only accept brand tokens on the routes brand sites use ([#344](https://github.com/rtCamp/onesearch/issues/344)) ([54f21b3](https://github.com/rtCamp/onesearch/commit/54f21b324aaa9e4c5ba8d393629dab1e26653e5b))
- paginate, sanitize and render remote search results through the core APIs ([#349](https://github.com/rtCamp/onesearch/issues/349)) ([4ca82bb](https://github.com/rtCamp/onesearch/commit/4ca82bb3dacdd55fa7513f5df5d3b2629ee72043))
- prefix PSR-7 and pin the Algolia SDK transport ([#350](https://github.com/rtCamp/onesearch/issues/350)) ([b5e25c0](https://github.com/rtCamp/onesearch/commit/b5e25c0fa7c56910e324d111b7666d356b643fc5))
- prerelease cleanup ([#358](https://github.com/rtCamp/onesearch/issues/358)) ([fdf8d46](https://github.com/rtCamp/onesearch/commit/fdf8d46ceeade12e46e189b3eeffa1701826396a))
- prevent fatal error when uninstalling the plugin ([#329](https://github.com/rtCamp/onesearch/issues/329)) ([98bd33f](https://github.com/rtCamp/onesearch/commit/98bd33f12c109fef50ec03008b7e53f3c1c218c0))
- propagate disconnects between brand and governing sites ([#321](https://github.com/rtCamp/onesearch/issues/321)) ([a7214d3](https://github.com/rtCamp/onesearch/commit/a7214d3d3eb4c2f616009e51335344edee74faf3))
- purge the brand config cache when a setting is first saved ([#345](https://github.com/rtCamp/onesearch/issues/345)) ([af540de](https://github.com/rtCamp/onesearch/commit/af540deb88faa36858e0926718621825b0739d87))
- remediate Plugin Check smells ([#339](https://github.com/rtCamp/onesearch/issues/339)) ([7cd749f](https://github.com/rtCamp/onesearch/commit/7cd749f9fd6cf30a26b85036a4c88be0070c4765))
- remove stale posts when publish status changes ([#305](https://github.com/rtCamp/onesearch/issues/305)) ([adf5ed7](https://github.com/rtCamp/onesearch/commit/adf5ed73eac1bb12bc8a1264a668e92c5ac552e6))
- rest backports ([#397](https://github.com/rtCamp/onesearch/issues/397)) ([ea2401a](https://github.com/rtCamp/onesearch/commit/ea2401af5914656fdf3bbbe9f9f039f2d119bacb))
- **rest:** ask for the new key when a brand site rejects it ([#385](https://github.com/rtCamp/onesearch/issues/385)) ([b821e42](https://github.com/rtCamp/onesearch/commit/b821e425d3cae792a6fef3bc11b19e8c373c24ef))
- **rest:** match brand site URLs with or without a trailing slash, and read validated REST params ([#387](https://github.com/rtCamp/onesearch/issues/387)) ([19f4d4d](https://github.com/rtCamp/onesearch/commit/19f4d4d1248dc43c6b1c444eda8c59da249e5133))
- Save Changes after undo and leftover site delete records ([#368](https://github.com/rtCamp/onesearch/issues/368)) ([df4c4ba](https://github.com/rtCamp/onesearch/commit/df4c4bad612a607c64f34bd55d40d318188246c6))
- search record and result fixes ([#359](https://github.com/rtCamp/onesearch/issues/359)) ([bc67ca8](https://github.com/rtCamp/onesearch/commit/bc67ca83e9864fdada08ca29e82629eaa6053dbf))
- send every REST request through apiFetch ([#369](https://github.com/rtCamp/onesearch/issues/369)) ([ccf6d2a](https://github.com/rtCamp/onesearch/commit/ccf6d2aaeb1097e8241e4452a86c7312dd5c3a07))
- separate notice timers and cleanup URL message ([#391](https://github.com/rtCamp/onesearch/issues/391)) ([6544507](https://github.com/rtCamp/onesearch/commit/6544507fe271f816f25c6d98a7fa92dc0bfdbcee))
- set up the site type inline and only load assets on OneSearch screens ([#340](https://github.com/rtCamp/onesearch/issues/340)) ([73519dc](https://github.com/rtCamp/onesearch/commit/73519dc5d644fea2ed75b8bbd452f16e574605b0))
- **settings:** show the server's message when a request fails ([#388](https://github.com/rtCamp/onesearch/issues/388)) ([75894c5](https://github.com/rtCamp/onesearch/commit/75894c5ba6e83bc64d275e270a3753e839dc6d58))
- standardize site URL comparisons with Utils::get_current_site_url() ([#342](https://github.com/rtCamp/onesearch/issues/342)) ([f71f9b5](https://github.com/rtCamp/onesearch/commit/f71f9b584ce2d76dda796f532e2dad00c7c7aa36))
- **types:** align localized settings types with PHP ([#393](https://github.com/rtCamp/onesearch/issues/393)) ([9ab27ef](https://github.com/rtCamp/onesearch/commit/9ab27efda53b13843948f08f25a2c5c9ac4733a2))
- **uninstall:** improve network uninstallation handling ([#386](https://github.com/rtCamp/onesearch/issues/386)) ([b8b004f](https://github.com/rtCamp/onesearch/commit/b8b004f6fe3cf2c0199c7bed4708298e7284de69))
- update Composer deps and remediate PHPStan lints ([#307](https://github.com/rtCamp/onesearch/issues/307)) ([992bb13](https://github.com/rtCamp/onesearch/commit/992bb13aa4d73112dcf4c04bb390edfd039622f4))

### Changed

- **deps-dev:** bump @wordpress/global-styles-engine ([#363](https://github.com/rtCamp/onesearch/issues/363)) ([7ae9441](https://github.com/rtCamp/onesearch/commit/7ae9441eac7dc5d11dbd7c89b54a6a6ba70c4bba))
- **deps-dev:** bump compression from 1.8.1 to 1.8.2 ([#337](https://github.com/rtCamp/onesearch/issues/337)) ([3b28612](https://github.com/rtCamp/onesearch/commit/3b28612fa5dbe2cb2fd490b3808c2fbb9aa1dcb3))
- **deps-dev:** bump phpstan/phpstan ([#377](https://github.com/rtCamp/onesearch/issues/377)) ([98d8fbd](https://github.com/rtCamp/onesearch/commit/98d8fbdda81211bf1bc8b5d578ead9525a0a7a9f))
- **deps-dev:** bump phpstan/phpstan ([#389](https://github.com/rtCamp/onesearch/issues/389)) ([43049d0](https://github.com/rtCamp/onesearch/commit/43049d010630ad579aa4e580f4dd765f8f411066))
- **deps-dev:** bump the composer-dev-minor-patch group with 2 updates ([#331](https://github.com/rtCamp/onesearch/issues/331)) ([7a79d7d](https://github.com/rtCamp/onesearch/commit/7a79d7d7f8938d8cf68626fe93cae4c9eb1a8b11))
- **deps-dev:** bump the composer-dev-minor-patch group with 2 updates ([#373](https://github.com/rtCamp/onesearch/issues/373)) ([ae07cc0](https://github.com/rtCamp/onesearch/commit/ae07cc0e7f7d992079c72c98a83e93f45da1056e))
- **deps-dev:** bump the composer-dev-minor-patch group with 2 updates ([#401](https://github.com/rtCamp/onesearch/issues/401)) ([cfcb781](https://github.com/rtCamp/onesearch/commit/cfcb78136fe9a015c10c4e352c5eaa181a2fa983))
- **deps-dev:** bump the npm-dev-minor-patch group with 12 updates ([#390](https://github.com/rtCamp/onesearch/issues/390)) ([2b01585](https://github.com/rtCamp/onesearch/commit/2b01585ec9d63b773d91d635fa86db267a2f2045))
- **deps-dev:** bump the npm-dev-minor-patch group with 2 updates ([#333](https://github.com/rtCamp/onesearch/issues/333)) ([fc49631](https://github.com/rtCamp/onesearch/commit/fc49631e886cf0f630ff0d421e91379f8680dc26))
- **deps-dev:** bump the npm-dev-minor-patch group with 2 updates ([#374](https://github.com/rtCamp/onesearch/issues/374)) ([6cf535c](https://github.com/rtCamp/onesearch/commit/6cf535c3bbc6b1e738708119e9b49ab664bb6b82))
- **deps-dev:** bump the npm-dev-minor-patch group with 2 updates ([#379](https://github.com/rtCamp/onesearch/issues/379)) ([0e5ccc6](https://github.com/rtCamp/onesearch/commit/0e5ccc6bd41d21d7e8c05a6a268796fd2c8f42fe))
- **deps-dev:** bump the npm-dev-minor-patch group with 5 updates ([#327](https://github.com/rtCamp/onesearch/issues/327)) ([391d546](https://github.com/rtCamp/onesearch/commit/391d54697c9d29bc6da68fce548bdbc93f06f410))
- **deps-dev:** bump the npm-dev-minor-patch group with 7 updates ([#347](https://github.com/rtCamp/onesearch/issues/347)) ([2a1efb3](https://github.com/rtCamp/onesearch/commit/2a1efb3fbbb7894fd726b5e0e0e154a6978928ae))
- **deps-dev:** bump typescript-eslint ([#328](https://github.com/rtCamp/onesearch/issues/328)) ([99d4284](https://github.com/rtCamp/onesearch/commit/99d428419f9d00408949d10b5422a3d0f88eede6))
- **deps:** bump amannn/action-semantic-pull-request ([#378](https://github.com/rtCamp/onesearch/issues/378)) ([3fcf677](https://github.com/rtCamp/onesearch/commit/3fcf677b6f308e2f9620382ba15b0e2185befbbf))
- **deps:** bump fast-xml-parser from 5.11.2 to 5.12.0 ([#381](https://github.com/rtCamp/onesearch/issues/381)) ([367fdda](https://github.com/rtCamp/onesearch/commit/367fdda31c7b3fb598abbad39c66b04724b17dda))
- **deps:** bump proxy-addr from 2.0.7 to 2.0.8 ([#334](https://github.com/rtCamp/onesearch/issues/334)) ([78d47cb](https://github.com/rtCamp/onesearch/commit/78d47cb8dbf068d3f17db124eef0429a8e68bb70))
- **deps:** bump shell-quote from 1.10.0 to 1.12.0 ([#335](https://github.com/rtCamp/onesearch/issues/335)) ([a4f4e56](https://github.com/rtCamp/onesearch/commit/a4f4e56e2b1974344e1387edd6d383eb100ed143))
- **deps:** bump source-map-js from 1.2.1 to 1.2.2 ([#336](https://github.com/rtCamp/onesearch/issues/336)) ([0dae55a](https://github.com/rtCamp/onesearch/commit/0dae55a9c6afe2722297859a736a2283019f4392))
- **deps:** bump the github-actions-updates group with 2 updates ([#332](https://github.com/rtCamp/onesearch/issues/332)) ([8db8a93](https://github.com/rtCamp/onesearch/commit/8db8a93c7b9bcdfa3681211da0a13b6523ee309c))
- **deps:** bump the github-actions-updates group with 2 updates ([#364](https://github.com/rtCamp/onesearch/issues/364)) ([4e8c7ec](https://github.com/rtCamp/onesearch/commit/4e8c7ec0e1f78ff744013dded7a637c8085e286e))

## [1.1.2](https://github.com/rtCamp/onesearch/compare/v1.1.1...v1.1.2) (2026-08-26)

### Bug Fixes

- exclude Psr\Http\Message from vendor prefixing ([#299](https://github.com/rtCamp/onesearch/issues/299)) ([d166196](https://github.com/rtCamp/onesearch/commit/d1661960c794de540ffa5352db7732a584e408b0))

## [1.1.1](https://github.com/rtCamp/onesearch/compare/v1.1.0...v1.1.1) (2026-08-24)

### Miscellaneous Chores

- **deps-dev:** bump brace-expansion from 1.1.15 to 1.1.18 ([#295](https://github.com/rtCamp/onesearch/issues/295)) ([b202879](https://github.com/rtCamp/onesearch/commit/b202879922021366d3b098de1f7ebb0d1234a8be))
- **deps-dev:** bump fast-uri from 3.1.2 to 3.1.4 ([#277](https://github.com/rtCamp/onesearch/issues/277)) ([91d5eb4](https://github.com/rtCamp/onesearch/commit/91d5eb45b679d24a9ceb319255763f60fda541dc))
- **deps-dev:** bump fast-uri from 3.1.4 to 3.1.5 ([#286](https://github.com/rtCamp/onesearch/issues/286)) ([e4bc2c7](https://github.com/rtCamp/onesearch/commit/e4bc2c7f27c10eb91fa88534750611a6b7f54baf))
- **deps-dev:** bump immutable from 5.1.6 to 5.1.9 ([#279](https://github.com/rtCamp/onesearch/issues/279)) ([786561d](https://github.com/rtCamp/onesearch/commit/786561dac23d57a66a5d282f36451a2da4a84ba9))
- **deps-dev:** bump phpstan/phpstan ([#293](https://github.com/rtCamp/onesearch/issues/293)) ([41dc8b6](https://github.com/rtCamp/onesearch/commit/41dc8b6063b8de0d620d39c3809ff6f4b7733624))
- **deps-dev:** bump squizlabs/php_codesniffer from 3.13.5 to 3.13.6 ([#287](https://github.com/rtCamp/onesearch/issues/287)) ([f7513d6](https://github.com/rtCamp/onesearch/commit/f7513d69e160cd8cc66a885f7fe42bf8360fafe1))
- **deps-dev:** bump svgo from 3.3.3 to 3.3.4 ([#278](https://github.com/rtCamp/onesearch/issues/278)) ([3efbdc1](https://github.com/rtCamp/onesearch/commit/3efbdc1cd4f96e99718984446affc4c55fb57dab))
- **deps-dev:** bump the composer-dev-minor-patch group with 2 updates ([#283](https://github.com/rtCamp/onesearch/issues/283)) ([1dbd847](https://github.com/rtCamp/onesearch/commit/1dbd84737c6a9700d1c726aac3bdc304c4fafc5b))
- **deps-dev:** bump the npm-dev-minor-patch group with 2 updates ([#294](https://github.com/rtCamp/onesearch/issues/294)) ([e6b6ead](https://github.com/rtCamp/onesearch/commit/e6b6eadbc6566c97a44a275128b0775f7eda3443))
- **deps-dev:** bump the npm-dev-minor-patch group with 5 updates ([#284](https://github.com/rtCamp/onesearch/issues/284)) ([c6b5937](https://github.com/rtCamp/onesearch/commit/c6b593762c7b57d568d0ec803fd08eccbbff53fe))
- **deps-dev:** bump the npm-dev-minor-patch group with 6 updates ([#297](https://github.com/rtCamp/onesearch/issues/297)) ([fd8df51](https://github.com/rtCamp/onesearch/commit/fd8df510510c50ed1e0318234b151e910dbfe4bf))
- **deps-dev:** bump the npm-dev-minor-patch group with 7 updates ([#289](https://github.com/rtCamp/onesearch/issues/289)) ([fb4db6e](https://github.com/rtCamp/onesearch/commit/fb4db6e4a219894a679ebc0f2ee1e61fdfb3280e))
- **deps-dev:** bump wp-coding-standards/wpcs from 3.4.0 to 3.4.1 ([#281](https://github.com/rtCamp/onesearch/issues/281)) ([05f3dfc](https://github.com/rtCamp/onesearch/commit/05f3dfc0530a49fcaf04f7842380ddd994ce0266))
- **deps-dev:** bump wp-phpunit/wp-phpunit ([#296](https://github.com/rtCamp/onesearch/issues/296)) ([2f24b45](https://github.com/rtCamp/onesearch/commit/2f24b4547ac415bc25e6dea500de6c401bd34f7d))
- **deps:** bump dorny/paths-filter in the github-actions-updates group ([#288](https://github.com/rtCamp/onesearch/issues/288)) ([49d8190](https://github.com/rtCamp/onesearch/commit/49d8190a0c58d19cfb3aee2158b6901b22ccc67d))
- **deps:** bump ip-address from 10.2.0 to 10.4.0 ([#285](https://github.com/rtCamp/onesearch/issues/285)) ([9d0d8c3](https://github.com/rtCamp/onesearch/commit/9d0d8c3c9e87c1d109b619c3847fb2a5254f48c2))
- **deps:** bump postcss from 8.5.15 to 8.5.25 ([#282](https://github.com/rtCamp/onesearch/issues/282)) ([8887b2e](https://github.com/rtCamp/onesearch/commit/8887b2ec473c1e3f1cf8daf94ec7e52621233bf1))
- **deps:** bump shell-quote from 1.8.4 to 1.10.0 ([#276](https://github.com/rtCamp/onesearch/issues/276)) ([cc7af5d](https://github.com/rtCamp/onesearch/commit/cc7af5dac80aa0e51437df1097c36ee4958563fd))
- Run Copilot code review on GitHub-hosted runners ([#292](https://github.com/rtCamp/onesearch/issues/292)) ([1c1cb3b](https://github.com/rtCamp/onesearch/commit/1c1cb3b42932654b2a7fffd4b0d55898226771f5))

## [1.1.0](https://github.com/rtCamp/onesearch/compare/v1.0.1...v1.1.0) (2026-07-22)

### Features

- Bump minimum PHP version to 8.2 ([#151](https://github.com/rtCamp/onesearch/issues/151)) ([944b536](https://github.com/rtCamp/onesearch/commit/944b536760da2ff30983fa3bd88da77b618538d7))
- convert remaining JS assets to Typescript ([#153](https://github.com/rtCamp/onesearch/issues/153)) ([9072c8b](https://github.com/rtCamp/onesearch/commit/9072c8b9cfd14f9bec22001a042a27047377e9bd))
- Prefix production dependencies ([#209](https://github.com/rtCamp/onesearch/issues/209)) ([9aba9de](https://github.com/rtCamp/onesearch/commit/9aba9dec39e07502f452f75cc5fdb31f84dc61ec))

### Bug Fixes

- compare ports when validating and support governing/brand local environments ([#160](https://github.com/rtCamp/onesearch/issues/160)) ([4da844e](https://github.com/rtCamp/onesearch/commit/4da844e0e793b3a11ac880545ba16c908671a77e))
- **deps:** security bumps for Dependabot alerts ([#261](https://github.com/rtCamp/onesearch/issues/261)) ([6419d00](https://github.com/rtCamp/onesearch/commit/6419d0080b638e23e435392791622903255c8a65))
- fixed health-check endpoint issue on sub-directory multisite ([#244](https://github.com/rtCamp/onesearch/issues/244)) ([adb883d](https://github.com/rtCamp/onesearch/commit/adb883d4cc24bd8128e753cfd38934609aa139cc))
- Indices and search menu item visibility ([#228](https://github.com/rtCamp/onesearch/issues/228)) ([f27664b](https://github.com/rtCamp/onesearch/commit/f27664b01412e7b5e9eeee663a3108ca92e14bb9))
- missing remote attachments issue ([#243](https://github.com/rtCamp/onesearch/issues/243)) ([10db730](https://github.com/rtCamp/onesearch/commit/10db730fc4b58cd9067e4f8ef2d7726498bb7e2d))

### Miscellaneous Chores

- added release-please version bump markers ([#273](https://github.com/rtCamp/onesearch/issues/273)) ([c537547](https://github.com/rtCamp/onesearch/commit/c537547afdac2460d278941fca5d340f78ee394e))
- **deps-dev:** bump axios from 1.13.6 to 1.15.0 ([#191](https://github.com/rtCamp/onesearch/issues/191)) ([ed38c8f](https://github.com/rtCamp/onesearch/commit/ed38c8f10eefd97bdf99e98e5f40ba128e9affd3))
- **deps-dev:** bump flatted from 3.3.4 to 3.4.2 ([#172](https://github.com/rtCamp/onesearch/issues/172)) ([8fe95aa](https://github.com/rtCamp/onesearch/commit/8fe95aa65b39388b8aac442f80ea37f4432bdf5c))
- **deps-dev:** bump follow-redirects from 1.15.11 to 1.16.0 ([#196](https://github.com/rtCamp/onesearch/issues/196)) ([e66836e](https://github.com/rtCamp/onesearch/commit/e66836ea7921333803653329a1fff5aad39687f8))
- **deps-dev:** bump form-data from 4.0.5 to 4.0.6 ([#250](https://github.com/rtCamp/onesearch/issues/250)) ([5619815](https://github.com/rtCamp/onesearch/commit/5619815cc931112a3f13eb2530d870854463f8f6))
- **deps-dev:** bump lodash from 4.17.23 to 4.18.1 ([#187](https://github.com/rtCamp/onesearch/issues/187)) ([ff6b171](https://github.com/rtCamp/onesearch/commit/ff6b171e5446206db4be25dbaa56e0c7a485c0fd))
- **deps-dev:** bump phpstan/phpstan ([#178](https://github.com/rtCamp/onesearch/issues/178)) ([46a2222](https://github.com/rtCamp/onesearch/commit/46a2222886d132f21800d955cb7e05f446c0f2d2))
- **deps-dev:** bump phpstan/phpstan ([#183](https://github.com/rtCamp/onesearch/issues/183)) ([b5cecc6](https://github.com/rtCamp/onesearch/commit/b5cecc6a3a5e6b31cbc9693183281c72d2ef3902))
- **deps-dev:** bump phpstan/phpstan ([#197](https://github.com/rtCamp/onesearch/issues/197)) ([9449176](https://github.com/rtCamp/onesearch/commit/9449176497b8af31002f4dcf30331ca3199b3eb4))
- **deps-dev:** bump phpstan/phpstan ([#203](https://github.com/rtCamp/onesearch/issues/203)) ([1115717](https://github.com/rtCamp/onesearch/commit/11157170b4a73e12716463930931b18cb3cca317))
- **deps-dev:** bump phpstan/phpstan ([#216](https://github.com/rtCamp/onesearch/issues/216)) ([987e22b](https://github.com/rtCamp/onesearch/commit/987e22b5d561ebcababfd37aa8285ed3b6185963))
- **deps-dev:** bump phpstan/phpstan ([#225](https://github.com/rtCamp/onesearch/issues/225)) ([1c39412](https://github.com/rtCamp/onesearch/commit/1c3941226359b71e739607dd9808f7c49f2c4235))
- **deps-dev:** bump picomatch from 2.3.1 to 2.3.2 ([#181](https://github.com/rtCamp/onesearch/issues/181)) ([f2b38c1](https://github.com/rtCamp/onesearch/commit/f2b38c1ed4de7fcd6b658b2f8a0f392512a961cf))
- **deps-dev:** bump the composer-dev-minor-patch group with 2 updates ([#220](https://github.com/rtCamp/onesearch/issues/220)) ([ba070a4](https://github.com/rtCamp/onesearch/commit/ba070a405e8cd7cb03e78d8257836d838c789bad))
- **deps-dev:** bump the npm-dev-minor-patch group across 1 directory with 10 updates ([#180](https://github.com/rtCamp/onesearch/issues/180)) ([aac7786](https://github.com/rtCamp/onesearch/commit/aac7786f92296445c7e8fdc53c8fd9805d15d57c))
- **deps-dev:** bump the npm-dev-minor-patch group across 1 directory with 10 updates ([#269](https://github.com/rtCamp/onesearch/issues/269)) ([5e257c7](https://github.com/rtCamp/onesearch/commit/5e257c7b69a760b637b919d256132368e9a1a52f))
- **deps-dev:** bump the npm-dev-minor-patch group across 1 directory with 3 updates ([#255](https://github.com/rtCamp/onesearch/issues/255)) ([a669ef9](https://github.com/rtCamp/onesearch/commit/a669ef93461e1d3197febb6c741cf1873b596ccf))
- **deps-dev:** bump the npm-dev-minor-patch group across 1 directory with 9 updates ([#224](https://github.com/rtCamp/onesearch/issues/224)) ([5ccfb34](https://github.com/rtCamp/onesearch/commit/5ccfb347321815ab4b187bd60321c7406aff9845))
- **deps-dev:** bump the npm-dev-minor-patch group with 2 updates ([#184](https://github.com/rtCamp/onesearch/issues/184)) ([83624a9](https://github.com/rtCamp/onesearch/commit/83624a935ed4736ce0eb9facedce4e996c41dfce))
- **deps-dev:** bump the npm-dev-minor-patch group with 2 updates ([#193](https://github.com/rtCamp/onesearch/issues/193)) ([822da02](https://github.com/rtCamp/onesearch/commit/822da02328dd5895729011b7e4ac472faff471d8))
- **deps-dev:** bump the npm-dev-minor-patch group with 2 updates ([#226](https://github.com/rtCamp/onesearch/issues/226)) ([b609cd7](https://github.com/rtCamp/onesearch/commit/b609cd7dab6eee21590be7a75151cb59eeb617f5))
- **deps-dev:** bump the npm-dev-minor-patch group with 3 updates ([#198](https://github.com/rtCamp/onesearch/issues/198)) ([db54fe3](https://github.com/rtCamp/onesearch/commit/db54fe3db444cbfb871e17a3d37256a0926bbbbd))
- **deps-dev:** bump the npm-dev-minor-patch group with 6 updates ([#257](https://github.com/rtCamp/onesearch/issues/257)) ([ecd9f13](https://github.com/rtCamp/onesearch/commit/ecd9f1371942546c193cc966d8657b4560f3c639))
- **deps-dev:** bump wp-phpunit/wp-phpunit ([#165](https://github.com/rtCamp/onesearch/issues/165)) ([7db4415](https://github.com/rtCamp/onesearch/commit/7db44154fe3a1d50f789d3e721b6f7f4ced3df97))
- **deps-dev:** bump wp-phpunit/wp-phpunit from 6.9.4 to 7.0.0 ([#251](https://github.com/rtCamp/onesearch/issues/251)) ([85d7e95](https://github.com/rtCamp/onesearch/commit/85d7e9561584eb8f1f42e675e48cbb279c2fd4d2))
- **deps:** bump @babel/plugin-transform-modules-systemjs ([#215](https://github.com/rtCamp/onesearch/issues/215)) ([f0ad247](https://github.com/rtCamp/onesearch/commit/f0ad247585c25c82549c991a00758dc66e657308))
- **deps:** bump @wordpress/icons from 11.8.0 to 12.0.0 ([#199](https://github.com/rtCamp/onesearch/issues/199)) ([fb651fa](https://github.com/rtCamp/onesearch/commit/fb651fa62bf9ccf31775f794567894abb7016110))
- **deps:** bump actions/checkout in the github-actions-updates group ([#252](https://github.com/rtCamp/onesearch/issues/252)) ([540ddfb](https://github.com/rtCamp/onesearch/commit/540ddfbbb6f2d242a2e9d93b01c9e5921d7d3d6c))
- **deps:** bump actions/checkout in the github-actions-updates group ([#272](https://github.com/rtCamp/onesearch/issues/272)) ([86f76ca](https://github.com/rtCamp/onesearch/commit/86f76ca71293271ee193184ba8d9c8802c18e143))
- **deps:** bump basic-ftp from 5.2.0 to 5.2.2 ([#190](https://github.com/rtCamp/onesearch/issues/190)) ([d70856c](https://github.com/rtCamp/onesearch/commit/d70856cd4d35af3351a8f15aa3b5a66405fd04b8))
- **deps:** bump codecov/codecov-action ([#185](https://github.com/rtCamp/onesearch/issues/185)) ([21a6caf](https://github.com/rtCamp/onesearch/commit/21a6caf7eaec8b0809af7c2a6ff0b507c807aeef))
- **deps:** bump dorny/paths-filter in the github-actions-updates group ([#263](https://github.com/rtCamp/onesearch/issues/263)) ([3dd63ea](https://github.com/rtCamp/onesearch/commit/3dd63ea9eef30700ade761e8c98afac64531a918))
- **deps:** bump fast-xml-builder from 1.1.5 to 1.2.0 ([#214](https://github.com/rtCamp/onesearch/issues/214)) ([7ad0762](https://github.com/rtCamp/onesearch/commit/7ad076218f6e1f847db139f093ff302177695452))
- **deps:** bump fast-xml-parser from 5.5.1 to 5.5.6 ([#169](https://github.com/rtCamp/onesearch/issues/169)) ([2d72a34](https://github.com/rtCamp/onesearch/commit/2d72a3401c40210c4718b9525bc3e32455d2ff59))
- **deps:** bump fast-xml-parser from 5.5.10 to 5.7.1 ([#200](https://github.com/rtCamp/onesearch/issues/200)) ([7238445](https://github.com/rtCamp/onesearch/commit/723844553fe6fe842c81f0630e9da1277f7ee82c))
- **deps:** bump fast-xml-parser from 5.5.6 to 5.5.7 ([#171](https://github.com/rtCamp/onesearch/issues/171)) ([4cfcfc3](https://github.com/rtCamp/onesearch/commit/4cfcfc3e3722bb65d8468bc4c1f2d2052d2f4deb))
- **deps:** bump googleapis/release-please-action ([#204](https://github.com/rtCamp/onesearch/issues/204)) ([6b49692](https://github.com/rtCamp/onesearch/commit/6b49692be21d615a409f79c08eff89c8367e543d))
- **deps:** bump lodash-es from 4.17.23 to 4.18.1 ([#182](https://github.com/rtCamp/onesearch/issues/182)) ([08aff5d](https://github.com/rtCamp/onesearch/commit/08aff5d58b2dc12847195e880c5340ae8fd76872))
- **deps:** bump the github-actions-updates group across 1 directory with 4 updates ([#235](https://github.com/rtCamp/onesearch/issues/235)) ([6aa710f](https://github.com/rtCamp/onesearch/commit/6aa710f9a31dc3397c535ff0894907dfc8f60ab5))
- **deps:** bump the github-actions-updates group across 1 directory with 8 updates ([#157](https://github.com/rtCamp/onesearch/issues/157)) ([b1e7b3e](https://github.com/rtCamp/onesearch/commit/b1e7b3e532bd8b1af1f8ab3fe01026e6e8046b65))
- **deps:** bump the github-actions-updates group with 2 updates ([#221](https://github.com/rtCamp/onesearch/issues/221)) ([9861bff](https://github.com/rtCamp/onesearch/commit/9861bff9879724e7e4e87184733efb4362d46ee4))
- **deps:** bump the github-actions-updates group with 2 updates ([#256](https://github.com/rtCamp/onesearch/issues/256)) ([e1044f8](https://github.com/rtCamp/onesearch/commit/e1044f878477f03b2f012be2c4bce690931aa3f7))
- **deps:** bump the github-actions-updates group with 3 updates ([#174](https://github.com/rtCamp/onesearch/issues/174)) ([bd7a110](https://github.com/rtCamp/onesearch/commit/bd7a11030a240fc2f062945258573d7e9a3592ef))
- **deps:** bump the github-actions-updates group with 4 updates ([#168](https://github.com/rtCamp/onesearch/issues/168)) ([2f3b1e9](https://github.com/rtCamp/onesearch/commit/2f3b1e9345c3adfdbea95e09f491d85a4afd9349))
- **deps:** bump the github-actions-updates group with 4 updates ([#194](https://github.com/rtCamp/onesearch/issues/194)) ([48d3a54](https://github.com/rtCamp/onesearch/commit/48d3a54f63538799707bc3b6b52a3f91109a0429))
- **deps:** bump the npm-prod-minor-patch group with 2 updates ([#195](https://github.com/rtCamp/onesearch/issues/195)) ([32e4d69](https://github.com/rtCamp/onesearch/commit/32e4d6929497c3031cc7554d96fa82ca6660ef01))
- **deps:** bump the npm-prod-minor-patch group with 3 updates ([#179](https://github.com/rtCamp/onesearch/issues/179)) ([3142832](https://github.com/rtCamp/onesearch/commit/3142832338510d67d7f53cc371f791b021bbf906))
- **deps:** bump the npm-prod-minor-patch group with 3 updates ([#218](https://github.com/rtCamp/onesearch/issues/218)) ([85ba18a](https://github.com/rtCamp/onesearch/commit/85ba18a52003944fce24a0318a00d7388db3cf85))
- **deps:** bump tmp from 0.2.5 to 0.2.7 ([#229](https://github.com/rtCamp/onesearch/issues/229)) ([c241882](https://github.com/rtCamp/onesearch/commit/c24188280bc45909235d0f9044ef3be2f1aa47fc))
- **deps:** bump yaml ([#177](https://github.com/rtCamp/onesearch/issues/177)) ([f819896](https://github.com/rtCamp/onesearch/commit/f81989627c9da0b17c9f2e60c51858d3592840c1))
- **dev-deps:** remove wp-cli-stubs and update Composer deps ([#239](https://github.com/rtCamp/onesearch/issues/239)) ([3009d9d](https://github.com/rtCamp/onesearch/commit/3009d9daeb73848563a7f595206ca763c2c6ad15))
- **dev-deps:** update NPM & Composer deps ([#271](https://github.com/rtCamp/onesearch/issues/271)) ([d2c000b](https://github.com/rtCamp/onesearch/commit/d2c000b039d4793eaade627452d764fc04f3f910))
- downgrade `@wordpress/use-recommended-components` to warn ([#223](https://github.com/rtCamp/onesearch/issues/223)) ([e7e7456](https://github.com/rtCamp/onesearch/commit/e7e7456870e49f875688f32ce3752ee042372b3d))
- update deps ([#188](https://github.com/rtCamp/onesearch/issues/188)) ([9492d1a](https://github.com/rtCamp/onesearch/commit/9492d1aa49a431eb63de7c4369825dd6886cb09e))
- update NPM Deps ([#202](https://github.com/rtCamp/onesearch/issues/202)) ([786308d](https://github.com/rtCamp/onesearch/commit/786308d37c4055bf86e0429c70fb8dbf940f3120))
- update NPM deps ([#240](https://github.com/rtCamp/onesearch/issues/240)) ([504ac80](https://github.com/rtCamp/onesearch/commit/504ac800ce191ed113c816ba734027bbecb66553))
- upgrade scaffolding ([#146](https://github.com/rtCamp/onesearch/issues/146)) ([41d478e](https://github.com/rtCamp/onesearch/commit/41d478e905ecceeae3edd99ed728a50ca2e62194))

## 1.0.1

- Feat: update Composer and NPM dependencies

## 1.0.0

- Feat: Refactor for WPCS and best practices

## 1.0.0-beta

- Initial public release
