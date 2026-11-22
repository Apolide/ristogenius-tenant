FROM nginx:1.31.9-alpine-slim

COPY docker-files/production/nginx/nginx.conf /etc/nginx/nginx.conf
COPY docker-files/production/nginx/general.conf /etc/nginx/conf.d/default.conf
COPY docker-files/production/nginx/includes/ /etc/nginx/includes/
COPY code/public/ /var/www/html/public/

RUN mkdir -p /var/www/html/storage/app/public \
    && ln -s /var/www/html/storage/app/public /var/www/html/public/storage
