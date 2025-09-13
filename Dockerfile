## Composer Base
FROM registry.gitlab.com/and-or/ubiqus.me-docker-images:php8.1-base-0.1 as build-composer

ARG APP_FOLDER CONTAINER_APACHE_HTML
USER "$USR"

ADD --chown=$USR:$GRP $APP_FOLDER $CONTAINER_APACHE_HTML
WORKDIR $CONTAINER_APACHE_HTML

RUN pwd && ls -la && composer install

## Prod Based on Composer
FROM build-composer as build-prod
ARG CONTAINER_APACHE_HTML DRUPAL_SETTINGS_PHP

COPY --from=build-composer --chown=$USR:$GRP $CONTAINER_APACHE_HTML $CONTAINER_APACHE_HTML
