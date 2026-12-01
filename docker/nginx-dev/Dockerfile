FROM nginx:alpine3.24
LABEL maintainer="A. Farrapeira"

ARG APP_NGINX_HTTP_PORT
ARG APP_NGINX_HTTPS_PORT
ARG APP_NGINX_SERVER_NAME
ARG APP_NGINX_CERT_DAYS
ENV APP_NGINX_HTTP_PORT=${APP_NGINX_HTTP_PORT}
ENV APP_NGINX_HTTPS_PORT=${APP_NGINX_HTTPS_PORT}
ENV APP_NGINX_SERVER_NAME=${APP_NGINX_SERVER_NAME}
ENV APP_NGINX_CERT_DAYS=${APP_NGINX_CERT_DAYS}

RUN apk add --update --no-cache openssl \
    acl

RUN echo "Creating self-signed certificate valid for ${APP_NGINX_CERT_DAYS} days for domain ${APP_NGINX_SERVER_NAME}" && \
    openssl \
    req -x509 \
    -nodes \
    -subj "/CN=${APP_NGINX_SERVER_NAME}" \
    -addext "subjectAltName=DNS:${APP_NGINX_SERVER_NAME}" \
    -days ${APP_NGINX_CERT_DAYS} \
    -newkey rsa:2048 -keyout /etc/ssl/private/selfsigned.key \
    -out /etc/ssl/certs/selfsigned.crt

COPY symfony.conf.template /etc/nginx/templates/

COPY nginx.conf /etc/nginx/


#RUN rm /etc/nginx/conf.d/default.conf

RUN echo "upstream php-upstream { server php:9000; }" > /etc/nginx/conf.d/upstream.conf

RUN adduser -D -g '' -G www-data www-data

CMD ["nginx"]

EXPOSE ${APP_NGINX_HTTP_PORT}
EXPOSE ${APP_NGINX_HTTPS_PORT}
