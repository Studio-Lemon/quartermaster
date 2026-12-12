# Changelog

Versions up to 2.2.1 were developed in a private repository; their commit links are not available.

## [3.0.0](https://github.com/Studio-Lemon/quartermaster/compare/2.2.1...3.0.0) (2026-12-12)


### ⚠ BREAKING CHANGES

* editors lose manage_options on update. Sites that rely on editors changing settings must add it back through the quartermaster/editor-capabilities filter.

### ⛰️ Features

* **allow-svg:** sanitise uploaded SVG files ([771dd8c](https://github.com/Studio-Lemon/quartermaster/commit/771dd8c1600c0d96c9f337ac4c155d67db0ce36e))
* update from Studio-Lemon/quartermaster releases and stop giving editors manage_options ([a67c09a](https://github.com/Studio-Lemon/quartermaster/commit/a67c09a8e1ff302f179a87fdf29223ba5f98d221))


### 🐛 Bug Fixes

* **disable-rest-api:** match routes the way the REST server does ([5ecbe46](https://github.com/Studio-Lemon/quartermaster/commit/5ecbe467cf4a99a0553323715f3ec0a17b48def1))
* guard the release-asset call on the update checker API ([58dcdfc](https://github.com/Studio-Lemon/quartermaster/commit/58dcdfce90d907ff81d7352d71320b3412232256))
* **theme-helpers:** only let users who can purge the cache use ?clearthecache ([7220356](https://github.com/Studio-Lemon/quartermaster/commit/7220356985d885e9785aae6de171543778725780))


### 🚜 Refactor

* **security:** drop duplicate remove_submenu_page call ([3e062f9](https://github.com/Studio-Lemon/quartermaster/commit/3e062f9393b2cec49f896b8ca43d182c5411e160))


### 📚 Documentation

* document public installation, the 3.0 upgrade and the licence ([72a7357](https://github.com/Studio-Lemon/quartermaster/commit/72a7357dd24672923c4c68f426a01b29d24e5597))


### 🎨 Styling

* **allow-svg:** follow the project coding standard ([3f62b90](https://github.com/Studio-Lemon/quartermaster/commit/3f62b90eaa06c4ea69dc3ffab0b03d59392949ef))
* fix phpcs errors in content-lock and nice-search ([d6d7021](https://github.com/Studio-Lemon/quartermaster/commit/d6d702195ea0eb0940f6e868c2426ddfe3680dfc))


### ⚙️ Miscellaneous Tasks

* **i18n:** update translations and add Dutch for the new strings ([e6c1c90](https://github.com/Studio-Lemon/quartermaster/commit/e6c1c90bc885ef20a4581cb7de2181a6894836f3))
* import Quartermaster 2.2.1 from Levdbas/quartermaster ([7f3c285](https://github.com/Studio-Lemon/quartermaster/commit/7f3c2851353eb09949e1aa6caa41dae410fffa78))
* keep .git and .yarn out of the SatisPress deploy ([a69e858](https://github.com/Studio-Lemon/quartermaster/commit/a69e858cd6ab89411ede320a46216b3b05cbe955))
* prepare the package for public release under Studio-Lemon ([336811b](https://github.com/Studio-Lemon/quartermaster/commit/336811b0079c31d384bfc81d914aaf3a8c8aa56b))
* use the shared Studio-Lemon workflows and deploy releases to SatisPress ([dae6a33](https://github.com/Studio-Lemon/quartermaster/commit/dae6a33245a7f902f793c989fb2a3fc565b786d9))

## 2.0.0 (2026-08-28)

### 🚜 Refactor

- Introduce Module abstract base class

### ⛰️ Features

* integrate release-please for automated versioning and changelog generation
- Introduce filterable allowlist in content-lock module

### 🐛 Bug Fixes

* add release-as field for versioning in release-please configuration

### ⚙️ Miscellaneous Tasks

- Update Dutch language files and version information
- Add phpcs whitespace exclusions for Module indentation style
- Add GitHub release workflow

## 2.2.1 (2026-10-27)


### 🐛 Bug Fixes

* **NiceSearch:** adjust filter priority for Rank Math title and add skip option for noindex exclusion

## 2.2.0 (2026-09-29)


### ⛰️ Features

* **ContentLock:** add login notice for content lock and enhance admin messaging

## 2.1.1 (2026-09-04)


### 🐛 Bug Fixes

* **Module:** fix critical error when a string is passed in the first argument instead of an array

## 2.1.0 (2026-08-28)


### ⛰️ Features

* **content-lock:** allow custom content lock message


### ⚙️ Miscellaneous Tasks

* remove release-as field from release-please configuration

## 1.25.3 - 29 June 2026

### ⚙️ Miscellaneous Tasks

- downgrade PHP requirement to 8.2 in readme

## 1.25.1 - 25 June 2026

### 🐛 Bug Fixes

- Improve generic login error message handling to only overwrite the proper errors

### ⚙️ Miscellaneous Tasks

- Update tested version to 7.0 and PHP requirement to 8.3 in readme
- Bump version to 1.25.1 in plugin and readme
- Add update files
- Add changelog
- Update .gitattributes to include cliff.toml and build for export-ignore

## 1.25.0 - 17 June 2026

### ⛰️ Features

- Add Dutch localization files and update plugin metadata
- Add generic login error message to prevent username enumeration

### ⚙️ Miscellaneous Tasks

- Update PUC
- Start linting
- Phpstan
- Chore, fix files
- Lint files

## 1.24.0 - 10 June 2026

### ⛰️ Features

- Add functionality to disable ACF field editing and redirect to dashboard

## 1.23.0 - 12 March 2026

### 🚜 Refactor

- Remove Plugin class and update module paths to use constants

## 1.22.0 - 11 March 2026

### ⛰️ Features

- Add admin script for WP Migrate DB Pro monitoring and enqueue it

### 🐛 Bug Fixes

- Update version number to 1.22.0 in package.json
- Update version number to 1.22.0 in plugin header and constant definition
- Refactor staging environment notification to consolidate color and message display

## 1.21.3 - 05 March 2026

### 🐛 Bug Fixes

- Enhance redirect logic to conditionally add 's' parameter in nice-search module
- Streamline redirect logic in nice-search module and update global wp_rewrite reference

## 1.21.2 - 05 March 2026

### 🐛 Bug Fixes

- Update custom_search_base function to properly reference global wp_rewrite

### ⚙️ Miscellaneous Tasks

- Bump version to 1.21.2 and update stable tag in readme

## 1.21.1 - 26 February 2026

### 🐛 Bug Fixes

- Update constructor to use QUARTERMASTER_FILE for folder and URL paths

## 1.21.0 - 25 February 2026

### ⛰️ Features

- Improve redirect logic in nice-search module to handle base URL checks

## 1.20.0 - 25 February 2026

### ⛰️ Features

- Enhance search redirection and pagination handling in nice-search module

## 1.19.1 - 25 February 2026

### ⛰️ Features

- Update translation files and improve localization commands in package.json

### ⚙️ Miscellaneous Tasks

- Bump version

## 1.19.0 - 19 February 2026

### ⛰️ Features

- Enhance search redirection and title handling for improved SEO
- Disable RankMath's whitelabeling and update login header text and URL

### ⚙️ Miscellaneous Tasks

- Update version to 1.19.0 in package.json and quartermaster.php
- Chore minor updates

## 1.18.3 - 16 December 2025

### ⚙️ Miscellaneous Tasks

- Update stable tag to 1.18.3 in readme.txt
- Update version to 1.18.3 in quartermaster.php and remove htaccess_contents function from security.php

## 1.18.2 - 07 November 2025

### ⛰️ Features

- Enhance search query to exclude noindexed items by updating meta query logic

### ⚙️ Miscellaneous Tasks

- Update version to 1.18.2 in package.json, quartermaster.php, and readme.txt

## 1.18.1 - 30 October 2025

## 1.18.0 - 08 October 2025

### ⛰️ Features

- Add functionality to exclude noindexed items from search results when running rank math

### ⚙️ Miscellaneous Tasks

- Update version to 1.18.0 in plugin and readme

## 1.17.0 - 06 August 2024

## 1.16.0 - 24 June 2024

## 1.15.0 - 15 April 2024

### ⛰️ Features

- Add translations

## 1.14.1 - 25 March 2024

### 🐛 Bug Fixes

- Fix

## 1.14.0 - 22 March 2024

## 1.13.0 - 08 December 2023

## 1.12.0 - 24 April 2023

## 1.11.1 - 08 April 2023

## 1.11.0 - 31 March 2023

### 🐛 Bug Fixes

- Fix editor role

## 1.10.3 - 28 March 2023

## 1.10.2 - 01 March 2023

## 1.10.1 - 17 January 2023

## 1.10.0 - 08 December 2022

## 1.9.3 - 14 October 2022

## 1.9.2 - 10 October 2022

## 1.9.1 - 06 September 2022

## 1.9.0 - 29 July 2022

## 1.8.0 - 21 May 2022

## 1.7.3 - 11 February 2021

### 🐛 Bug Fixes

- Fix

## 1.7.2 - 11 February 2021

## 1.7.1 - 06 January 2021

## 1.7.0 - 11 November 2020

## 1.6.2 - 30 September 2020

## 1.6.1 - 30 September 2020

## 1.6 - 30 September 2020

## 1.5 - 29 September 2020

## 1.4.0 - 23 September 2020

## 1.3.3 - 22 September 2020

## 1.3.2 - 14 July 2020

## 1.3.1 - 08 April 2020

## 1.3 - 08 April 2020

## 1.2 - 03 March 2020

### 📚 Documentation

- Documentation
- Documentation and added the ability to enable only one of the two options
- Documentation and remove adding of classes in a cleanup function

## 1.1 - 25 February 2020

## 1.0.11 - 25 February 2020

## 1.0.10 - 25 February 2020

## 1.0.9 - 24 February 2020

## 1.0.8 - 23 February 2020

## 1.0.7 - 20 February 2020

### 🐛 Bug Fixes

- Fixing security file

## 1.0.6 - 18 February 2020

## 1.0.5 - 17 February 2020

## 1.0.4 - 17 February 2020

## 1.0.3 - 17 February 2020

## 1.0.2 - 17 February 2020

## 1.0.1 - 17 February 2020
