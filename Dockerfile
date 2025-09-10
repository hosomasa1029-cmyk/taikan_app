 # richarvey/nginx-php-fpmをベースとする
 FROM richarvey/nginx-php-fpm:latest
 
 COPY . .
 
 # Image config
 ENV SKIP_COMPOSER 1
 ENV WEBROOT /var/www/html/public
 ENV PHP_ERRORS_STDERR 1
 ENV RUN_SCRIPTS 1
 ENV REAL_IP_HEADER 1
 
 # Laravel config
 ENV APP_ENV production
 ENV APP_DEBUG false
 ENV LOG_CHANNEL stderr
 
 # Allow composer to run as root
 ENV COMPOSER_ALLOW_SUPERUSER 1
 
 CMD ["/start.sh"]

# richarvey/nginx-php-fpmをベースとす FROM richarvey/nginx-php-fpm:lates COPY .  # Image confi ENV SKIP_COMPOSER  ENV WEBROOT /var/www/html/publi ENV PHP_ERRORS_STDERR  ENV RUN_SCRIPTS  ENV REAL_IP_HEADER  # Laravel confi ENV APP_ENV productio ENV APP_DEBUG fals ENV LOG_CHANNEL stder # Allow composer to run as roo ENV COMPOSER_ALLOW_SUPERUSER  CMD ["/start.sh"o
