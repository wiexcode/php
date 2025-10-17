FROM phpn-php5.6.40:0.0.4

COPY index.php /var/www/html/index.php 

COPY nginx.conf /etc/nginx/nginx.conf 

COPY default.conf /etc/nginx/conf.d/default.conf 

RUN usermod -u 1001 nginx
EXPOSE 80

CMD /opt/remi/php56/root/usr/sbin/php-fpm && nginx -g 'daemon off;'

# docker build -t phpn-php5.6.40:0.0.4 .
# docker run --rm -it phpn-php5.6.40:0.0.4 /bin/bash

