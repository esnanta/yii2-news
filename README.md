# Yii2 News

![Version](https://img.shields.io/github/v/tag/esnanta/yii2-news?label=version&color=blue)
[![License: BSD 3-Clause](https://img.shields.io/badge/License-BSD_3--Clause-blue.svg)](LICENSE.md)
![PHP](https://img.shields.io/badge/PHP-8.4-blue)

Yii2 News is an open-source Yii2 application for managing news content, authors, staff, and assets (images and documents).
This project is based on Yii2 Starter Kit and adapted for a news portal workflow.

- Repository: https://github.com/esnanta/yii2-news
- Issues: https://github.com/esnanta/yii2-news/issues


## Features

### Admin backend

- AdminLTE dashboard with user and role management, application settings, and logs
- Content management for articles, categories, static pages, menus, carousels, and text blocks
- Author and staff management, document categories, and a file manager

### Public portal

- News, author profiles, a staff directory, and a document listing

## Screenshots

These screenshots show an earlier release. See the [full gallery](https://github.com/esnanta/yii2-news/tree/a9991eeda3293b55581df55dffc6d3af2a22d127/screenshots).

### Frontend - Home

![Yii2 News frontend home page](https://raw.githubusercontent.com/esnanta/yii2-news/a9991eeda3293b55581df55dffc6d3af2a22d127/screenshots/home-1.png)

### Backend - Dashboard - Article

![Yii2 News backend article dashboard](https://raw.githubusercontent.com/esnanta/yii2-news/a9991eeda3293b55581df55dffc6d3af2a22d127/screenshots/dashboard-2.png)

## Application map

- `frontend/` serves the public portal.
- `backend/` provides the admin panel.
- `api/` contains the REST API.
- `console/` contains setup, migration, and maintenance commands.
- `common/` contains shared models, services, and configuration.
- `storage/` serves uploaded files and cached images.
- `project/` contains installation, deployment, maintenance tools, and project documentation.

## Requirements

Manual setup uses PHP 8.4+, Composer 2, Node.js 24+ with npm, MySQL 8.4, Apache, and Make. See the [installation guide](docs/installation.md#requirements) for PHP extensions and tooling.

## Installation

### Manual installation (non-Docker)

```bash
git clone --branch dev https://github.com/esnanta/yii2-news.git
cd yii2-news
make env
```

Follow the [project installation guide](project/README.md#4-local-development):
- configure `.env`,
- install dependencies,
- configure the project console with `php project/configure.php`,
- initialize a fresh database with `php console/yii project/setup`, and
- serve the site with Apache at `http://news.localhost/`.

## Default accounts

See the [seeded development accounts](docs/installation.md#default-accounts). Change their credentials before deployment.

## Hosting deployment

Follow the [shared hosting instructions](project/README.md#5-shared-hosting) for a new installation or the [update instructions](project/README.md#6-update-existing-installation) for an existing installation.

## Documentation

- [Installation and deployment](project/README.md)
- [Project console commands](project/console.md)
- [Configuration](docs/configuration.md)
- [Components](docs/components.md)
- [Testing](docs/testing.md)

## Contribution

Report issues and propose changes in the [Yii2 News issue tracker](https://github.com/esnanta/yii2-news/issues). See the [contribution guide](CONTRIBUTING.md) for repository checks.

## License

See the [BSD 3-Clause license](LICENSE.md).
