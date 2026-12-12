## [2.0.0](https://github.com/Levdbas/quartermaster/compare/2.0.0-beta.2...2.0.0) (2026-08-28)

### 🚜 Refactor

- Introduce Module abstract base class

### ⛰️ Features

* integrate release-please for automated versioning and changelog generation ([0c5f20e](https://github.com/Levdbas/quartermaster/commit/0c5f20e059d1710c6116d2301f56eb75781ed787))
- Introduce filterable allowlist in content-lock module

### 🐛 Bug Fixes

* add release-as field for versioning in release-please configuration ([0aeb266](https://github.com/Levdbas/quartermaster/commit/0aeb26638fea5b7f09cb45266c732bd883daaf7f))

### ⚙️ Miscellaneous Tasks

- Update Dutch language files and version information
- Add phpcs whitespace exclusions for Module indentation style
- Add GitHub release workflow

## [2.2.1](https://github.com/Levdbas/quartermaster/compare/2.2.0...2.2.1) (2026-10-27)


### 🐛 Bug Fixes

* **NiceSearch:** adjust filter priority for Rank Math title and add skip option for noindex exclusion ([36c7eab](https://github.com/Levdbas/quartermaster/commit/36c7eab6bc06a71359a5e361251f8b1d9f68320b))

## [2.2.0](https://github.com/Levdbas/quartermaster/compare/2.1.1...2.2.0) (2026-09-29)


### ⛰️ Features

* **ContentLock:** add login notice for content lock and enhance admin messaging ([ded2c4a](https://github.com/Levdbas/quartermaster/commit/ded2c4a0c9344dc32d51439bca07931f63e3b4a5))

## [2.1.1](https://github.com/Levdbas/quartermaster/compare/2.1.0...2.1.1) (2026-09-04)


### 🐛 Bug Fixes

* **Module:** fix critical error when a string is passed in the first argument instead of an array ([0375cf9](https://github.com/Levdbas/quartermaster/commit/0375cf93551401f5bb138049a3d01e7f940897bc))

## [2.1.0](https://github.com/Levdbas/quartermaster/compare/2.0.0...2.1.0) (2026-08-28)


### ⛰️ Features

* **content-lock:** allow custom content lock message ([8d9001e](https://github.com/Levdbas/quartermaster/commit/8d9001ec76c8105f78410b658dbc3bce6fc22b22))


### ⚙️ Miscellaneous Tasks

* remove release-as field from release-please configuration ([6360578](https://github.com/Levdbas/quartermaster/commit/63605787b74d2397c6b0df370700616ab8fb10e3))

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
