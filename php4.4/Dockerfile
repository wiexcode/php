FROM debian/eol:etch

# Install for debug
RUN apt-get update && apt-get install -y curl wget telnet nano vim net-tools dnsutils procps slocate && updatedb

# RUN  echo "deb http://archive.debian.org/ etch main" > /etc/apt/sources.list.d/archive.debian.org.list

# https://archive.debian.org/debian/pool/main/n/nginx/
# http://archive.debian.org/debian/pool/main/n/nginx/


# RUN apt-get install -y libpcre3-dev zlib1g-dev libssl-dev libxml2-dev 

# RUN apt-cache pkgnames | grep php4

RUN apt-get install -y nginx

RUN DEBIAN_FRONTEND=noninteractive  apt-get install -y php4 php4-cgi php4-cli php4-common php4-curl php4-dev php4-domxml php4-gd php4-gd2 php4-imap php4-interbase php4-json php4-kadm5 php4-lasso php4-ldap php4-librdf php4-mapscript php4-mcal php4-mcrypt php4-memcache php4-mhash php4-ming php4-mysql php4-odbc php4-pear php4-pgsql php4-ps php4-pspell php4-recode php4-snmp php4-spplus php4-sqlite php4-sqlite3 php4-suhosin php4-sybase php4-syck php4-tclink php4-uuid php4-xapian php4-xslt


# # Install for debug
RUN echo "expose_php = Off" >> /etc/php4/apache2/php.ini && \
    echo "expose_php = Off" >> /etc/php4/cgi/php.ini && \
    echo "expose_php = Off" >> /etc/php4/cli/php.ini &&\
    echo "log_errors = On" >> /etc/php4/cli/php.ini &&\
    echo "error_log = /var/log/php_errors.log" >> /etc/php4/cli/php.ini &&\
    echo "log_errors = On" >> /etc/php4/cgi/php.ini &&\
    echo "error_log = /var/log/php_errors.log" >> /etc/php4/cgi/php.ini &&\
    echo "short_open_tag = On" >> /etc/php4/cgi/php.ini && \
    echo "date.timezone = UTC" >> /etc/php4/cgi/php.ini && \
    # echo "error_reporting = E_ALL & ~E_DEPRECATED & ~E_STRICT" >> /etc/php4/cgi/php.ini && \
    echo "error_reporting = 0" >> /etc/php4/cgi/php.ini && \
    echo "display_errors = On" >> /etc/php4/cgi/php.ini && \
    echo "display_startup_errors = On" >> /etc/php4/cgi/php.ini && \
    echo "register_globals = On" >> /etc/php4/cgi/php.ini && \
    echo "register_globals = On" >> /etc/php4/cli/php.ini && \
    echo "output_buffering = On" >> /etc/php4/cgi/php.ini && \
    echo "output_buffering = On" >> /etc/php4/cli/php.ini
    # ln -sf /usr/bin/php-cgi /usr/bin/php

# RUN echo "expose_php = Off" >> /etc/php4/cgi/php.ini && \
#     echo "expose_php = Off" >> /etc/php4/cgi/php.ini && \
#     echo "expose_php = Off" >> /etc/php4/cli/php.ini &&\
#     echo "log_errors = On" >> /etc/php4/cli/php.ini &&\
#     echo "error_log = /var/log/php_errors.log" >> /etc/php4/cli/php.ini &&\
#     echo "log_errors = On" >> /etc/php4/cgi/php.ini &&\
#     echo "error_log = /var/log/php_errors.log" >> /etc/php4/cgi/php.ini &&\
#     echo "short_open_tag = On" >> /etc/php4/cgi/php.ini && \
#     echo "date.timezone = UTC" >> /etc/php4/cgi/php.ini && \
#     echo "error_reporting = 0" >> /etc/php4/cgi/php.ini && \
#     echo "display_errors = Off" >> /etc/php4/cgi/php.ini && \
#     echo "display_startup_errors = Off" >> /etc/php4/cgi/php.ini && \
#     echo "register_globals = On" >> /etc/php4/cgi/php.ini && \
#     echo "register_globals = On" >> /etc/php4/cli/php.ini && \
#     echo "output_buffering = On" >> /etc/php4/cgi/php.ini && \
#     echo "output_buffering = On" >> /etc/php4/cli/php.ini && \
#     echo "expose_php = Off" >> /etc/php4/cgi/php.ini && \
#     echo "disable_functions = phpinfo" >> /etc/php4/cgi/php.ini && \
#     echo "disable_functions = phpinfo,exec,shell_exec,system,passthru,popen,proc_open,eval,dl,show_source,pcntl_exec" >> /etc/php4/cgi/php.ini
#     # ln -sf /usr/bin/php-cgi /usr/bin/php

# RUN chown www-data:www-data -R /var/lib/php4
RUN chown 65534:65534 -R /var/lib/php4

# Copy PHP files to the web directory
# COPY --chmod=755 --chown=1001:nogroup  index.php /var/www/html/index.php
# COPY --chmod=755 --chown=1001:nogroup  getenv.php /var/www/html/getenv.php
# COPY --chmod=755 --chown=1001:nogroup  .env /var/www/html/.env

COPY --chmod=755 --chown=nobody:nogroup  index.php /var/www/html/index.php
COPY --chmod=755 --chown=nobody:nogroup  getenv.php /var/www/html/getenv.php
COPY --chmod=755 --chown=nobody:nogroup  .env /var/www/html/.env
COPY retest.php /var/www/html/

COPY nginx.conf /etc/nginx/nginx.conf


#1001 as nginx
# RUN usermod -u 1001 www-data
#65534 as nobody
# RUN usermod -u 65534 www-data
EXPOSE 80


RUN ln -sf /dev/stdout /var/log/nginx/localhost.access.log && \
    ln -sf /dev/stderr /var/log/php_errors.log

# Start Nginx and PHP
# CMD /etc/init.d/nginx start && /usr/bin/php4-cgi -b 9000

# Copy your entrypoint script
COPY --chmod=755 entrypoint.sh /entrypoint.sh
ENTRYPOINT ["/entrypoint.sh"]


# docker build -t phpn-php4.4:0.0.10 .
# docker run --rm -it -p 80:80 phpn-php4.4:0.0.10 /bin/bash

# docker build -t phpn-php4.4:debug-0.0.10 .
# docker build -t phpn-php4.4:prod-0.0.10 .

