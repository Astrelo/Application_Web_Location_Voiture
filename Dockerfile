# Étape 1 : compiler le CSS/JS avec Vite
FROM docker.io/library/node:22-alpine AS assets
WORKDIR /app
COPY . .
RUN npm ci && npm run build

# Étape 2 : image PHP + Apache de Red Hat
FROM registry.access.redhat.com/ubi9/php-83
USER 0
COPY . /tmp/src
COPY --from=assets /app/public/build /tmp/src/public/build
RUN chown -R 1001:0 /tmp/src
RUN chown -R 1001:0 /tmp/src
RUN sed -i 's/.*clear_env.*=.*/clear_env = no/' /etc/php-fpm.d/www.conf
USER 1001
USER 1001
EXPOSE 8080
ENV DOCUMENTROOT=/public COMPOSER_ARGS="--no-dev"
RUN /usr/libexec/s2i/assemble \
 && chmod -R g+rwX storage bootstrap/cache database

# Au démarrage : créer la base SQLite si absente, puis migrer
CMD ["/bin/sh", "-c", "if [ ! -f database/database.sqlite ]; then touch database/database.sqlite && php artisan migrate --force && php artisan db:seed --class=CarSeeder --force; else php artisan migrate --force; fi && exec /usr/libexec/s2i/run"]
