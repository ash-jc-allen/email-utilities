# Changelog

**v1.4.0 (released 2026-12-30):**

- Added stricter verification checks for creating `AshAllenDesign\EmailUtilities\Email` instances. ([#26](https://github.com/ash-jc-allen/email-utilities/pull/26))
- Updated `shivammathur/setup-php` from `2.40.0` to `2.41.0` for CI workflows. ([#35](https://github.com/ash-jc-allen/email-utilities/pull/35))

**v1.3.0 (released 2026-12-14):**

- Added support for `ashallendesign/laravel-config-validator` v3. ([#28](https://github.com/ash-jc-allen/email-utilities/pull/28))
- Added Rector and CI workflow to run Rector on pull requests. ([#34](https://github.com/ash-jc-allen/email-utilities/pull/34))
- Added Laravel compatibility badge. ([1b57331](https://github.com/ash-jc-allen/email-utilities/commit/1b57331fbaf1905f8c2c8b5bd3d387796f3a365e))
- Added security policy and improved Dependabot coverage. ([#29](https://github.com/ash-jc-allen/email-utilities/pull/29))
- Updated the disposable domains list. ([#33](https://github.com/ash-jc-allen/email-utilities/pull/33))
- Pinned GitHub Actions services to specific versions to improve security. ([#25](https://github.com/ash-jc-allen/email-utilities/pull/25))
- Bumped `shivammathur/setup-php` and `actions/checkout` to remove advisory warnings in CI. ([#30](https://github.com/ash-jc-allen/email-utilities/pull/30), [#31](https://github.com/ash-jc-allen/email-utilities/pull/31))

**v1.2.0 (released 2026-03-13):**

- Added support for Laravel 13. ([#22](https://github.com/ash-jc-allen/email-utilities/pull/22))
- Updated the disposable domains list. ([#23](https://github.com/ash-jc-allen/email-utilities/pull/23))

**v1.1.0 (released 2025-12-03):**

- Added an `email-utilities:fetch-disposable-domains` Artisan command to fetch the latest disposable email domains list. ([#12](https://github.com/ash-jc-allen/email-utilities/pull/12), [#20](https://github.com/ash-jc-allen/email-utilities/pull/20))
- Added a static cache for the disposable email domains list to improve performance. ([#17](https://github.com/ash-jc-allen/email-utilities/pull/17))
- Added a static cache for the role email addresses list to improve performance. ([#18](https://github.com/ash-jc-allen/email-utilities/pull/18))
- Added support for PHPUnit 12. ([#7](https://github.com/ash-jc-allen/email-utilities/pull/7))
- Added banner to the top of the README. ([Commit 8035826](https://github.com/ash-jc-allen/email-utilities/commit/803582692a783e88979e4accd7dde0f97ebca3e2))
- Updated the disposable domains list. ([#19](https://github.com/ash-jc-allen/email-utilities/pull/19))
- Fixed typo in the README. ([#13](https://github.com/ash-jc-allen/email-utilities/pull/13))

**v1.0.0 (released 2025-10-27):**

- Added config file to allow customisation of validation rules. ([#8](https://github.com/ash-jc-allen/email-utilities/pull/8), [#11](https://github.com/ash-jc-allen/email-utilities/pull/11))
- Added support for PHP 8.5. ([#10](https://github.com/ash-jc-allen/email-utilities/pull/10))
- Added config validation to ensure valid config values are provided. ([#9](https://github.com/ash-jc-allen/email-utilities/pull/9))

**v0.2.0 (released 2025-10-11):**

- Added support for PHP 8.3. ([#3](https://github.com/ash-jc-allen/email-utilities/pull/3))
- Added support for Laravel 11. ([#4](https://github.com/ash-jc-allen/email-utilities/pull/4))
- Added PHP CS Fixer. ([#5](https://github.com/ash-jc-allen/email-utilities/pull/1))
- Increased PHPStan level to 9. ([#1](https://github.com/ash-jc-allen/email-utilities/pull/1), [#2](https://github.com/ash-jc-allen/email-utilities/pull/2))
- Added `.gitattributes` file. ([#6](https://github.com/ash-jc-allen/email-utilities/pull/6))

**v0.1.0 (released 2025-10-08):**

- Initial version.
