FROM nginx:alpine3.24
LABEL maintainer="A. Farrapeira"

ARG APP_NGINX_HTTP_PORT
ARG APP_NGINX_HTTPS_PORT
ARG APP_NGINX_SERVER_NAME
ENV APP_NGINX_HTTP_PORT=${APP_NGINX_HTTP_PORT}
ENV APP_NGINX_HTTPS_PORT=${APP_NGINX_HTTPS_PORT}
ENV APP_NGINX_SERVER_NAME=${APP_NGINX_SERVER_NAME}

RUN apk add --update --no-cache openssl \
    acl

COPY symfony.conf.template /etc/nginx/templates/
COPY symfony.conf /etc/nginx/conf.d/

#RUN rm /etc/nginx/conf.d/default.conf

RUN echo "upstream php-upstream { server php:9000; }" > /etc/nginx/conf.d/upstream.conf

RUN adduser -D -g '' -G www-data www-data

CMD ["nginx"]

EXPOSE ${APP_NGINX_HTTP_PORT}
EXPOSE ${APP_NGINX_HTTPS_PORT}
