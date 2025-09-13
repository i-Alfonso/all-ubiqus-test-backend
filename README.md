# Project: ubiqusme site

## Project structure

drupal-environment *(root)*

```bash
  |── config                  # Drupal configuration files exported by environment
  ├   ├── default             # Config files for dev environment
  ├── drush                   # Commands, configuration and site aliases for Drush
  ├── env                     # Scripts and files related by environment
  ├   ├── dev                     # Docker base configuration for dev.
  ├   └── prod                    # Docker base configuration for dev.
  ├   └── scripts                 # Scripts to manage the drupal environment.
  └── web                     # Drupal files directory
  └── keys                    # Keys and secrets injected
  └── vendor                  # Vendor dependencies
```

Project template using composer for Drupal starter kid, managing your site
dependencies with [Composer](https://getcomposer.org/).

## Requirements

Lastest Version of Docker
Lastest version of [docker-compose](https://docs.docker.com/compose/install/)
Node +14 [Recomendation: use NVM](https://github.com/nvm-sh/nvm)
(Yarn)[https://yarnpkg.com/getting-started/install]

## Initialization

Go to the project folder and clone the drupal environment repository:

```bash
 git clone git@gitlab.com:and-or/ubiqus.me.git
```

Install dependencies:

```bash
cd ubiqus.me
mkdir database
cp defaults.env .env
```

### Prepare local DNS

Run ./env/scripts/0-reverseproxy-init.sh
Edit /etc/hosts and add ´127.0.0.1   ubiqusme.local´

1. ´mkdir database db-backups´
2. ´cp PROJECT_NAME.sql.gz path/to/project/db-backups/.´
3. ´cp defaults.env .env´ edit it with your preferences.
4. ´env/scripts/build.sh´
5. Go to http://ubiqusme.local

## Project environment definition

The project consider two environments:

**dev** *(env/dev)*:
This directory will contain the configuration files for development

**prod** *(env/prod)*
This directory will contain the configuration files for deploy

## Scripts and quick interaction with the Drupal environment

There are many scripts to manage and interact with the drupal environment using docker and docker-compose.

The principle is always work inside the container and perform the commands standalone check on ´ls -l env/scripts´, the scripts has dependency on
the context provided by the .´env´, check this file for see all available settings.

´´´bash
$ tree env/scripts/

env/scripts/
├── 0-reverseproxy-clean.sh
├── 0-reverseproxy-init.sh
├── build.sh
├── container
│   ├── fix-permissions-prod.sh
│   ├── import-db.sh
│   └── set-ownership-permissions.sh
├── d-bash.sh
├── dc-cmd-run.sh
├── dc-cmd.sh
├── dc-config-export.sh
├── dc-config-import.sh
├── dc-db-export.sh
├── dc-db-import.sh
├── dc-drush.sh
├── dc-set-perm-owner.sh
├── dc-env-start.sh
├── dc-env-destroy.sh
├── dc-watch-access.sh
└── dc-watch-errors.sh
´´´

### Examples

´´´bash

## Run drush commands

env/scripts/dc-drush.sh cr
env/scripts/dc-drush.sh uli

## Run composer or other linux commands

env/scripts/dc-cmd.sh composer require drupal/admin_tools
env/scripts/dc-cmd.sh composer update drupal/core-recommended --with-dependencies -vvv
env/scripts/dc-cmd.sh ls -la web/

## Run quick actions

env/scripts/dc-config-export.sh
env/scripts/dc-config-import.sh
env/scripts/d-bash.sh # Go inside of the container to run commans directly.
env/scripts/dc-db-import.sh # Must be exist an .sql.gz in the format db-backups/ubiqusme.sql.gz
env/scripts/dc-db-export.sh # Export a db backup with timestamp into db-backups folde.

´´´

### Documentation

- [Emulsify](https://docs.emulsify.info/)
- [CSS Framework](https://getbootstrap.com/docs/4.3/getting-started/introduction/)
- [Atomic Design](https://bradfrost.com/blog/post/atomic-web-design/)


## WORKFLOW

Development work will take place (mostly) in **WEB** directory:

web *(drupal files)*

```bash

web/
  ├── modules                   # Directory for contrib and custom modules.
  ├── profiles                  # Custom install configurations.
  ├── sites                     # Here comes anything which is not part of the Drupal core.
  ├── themes                    # Custom or contrib themes.
```
