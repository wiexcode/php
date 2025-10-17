FROM centos:6.10.2011

# Install for debug
RUN yum update -y && \
    yum install -y  wget telnet nano vim net-tools procps mlocate curl && \
    updatedb

RUN yum install php-fpm nginx -y

# Install build tools and Apache
RUN yum install -y \
    gcc gcc-c++ make wget tar \
    libxml2-devel bzip2 bzip2-devel zlib zlib-devel \
    libjpeg-turbo-devel libpng-devel freetype-devel \
    openssl openssl-devel curl-devel  \
    libjpeg-turbo-devel \
    flex bison perl

# Download and extract PHP 4.4.4 source
WORKDIR /usr/local/src

COPY php-4.4.4.tar.gz .
# RUN wget https://museum.php.net/php4/php-4.4.4.tar.gz

# RUN tar xvf php-4.4.4.tar.gz && \
#     cd php-4.4.4 && \
#     ./configure \
#         --with-mysql \
#         --with-zlib \
#         --with-gd \
#         --enable-mbstring \
#         --with-curl \
#         --with-openssl \
#         --with-jpeg-dir=/usr \
#         --with-png-dir=/usr \
#         --with-freetype-dir=/usr && \
#     make && make install



# # # RUN wget https://www.oracle.com/database/technologies/instant-client/linux-x86-64-downloads.html
# # COPY oracle /tmp/

# # RUN yum install -y libaio && \
# #     rpm -ivh /tmp/oracle-instantclient12.1-basic-12.1.0.2.0-1.x86_64.rpm && \
# #     rpm -ivh /tmp/oracle-instantclient12.1-devel-12.1.0.2.0-1.x86_64.rpm && \
# #     echo "/usr/lib/oracle/12.1/client64/lib" >> /etc/ld.so.conf.d/oracle-instantclient.conf

# # ENV LD_LIBRARY_PATH=/usr/lib/oracle/12.1/client64/lib:$LD_LIBRARY_PATH

# RUN yum install -y openssl openssl-devel

# # /usr/lib/oracle/12.1/client64/lib/libclntsh.so.12.1

# # Redirect logs to Docker's stdout/stderr
# RUN ln -sf /dev/stdout /var/log/nginx/access.log && \
#     ln -sf /dev/stderr /var/log/nginx/error.log



# RUN sed -i 's/apache/nginx/g' /etc/php-fpm.d/www.conf  && \
#     sed -i 's/;listen.mode/listen.mode/g' /etc/php-fpm.d/www.conf && \
#     sed -i 's/;listen.owner = nobody/listen.owner = nginx/g' /etc/php-fpm.d/www.conf && \
#     sed -i 's/;listen.group = nobody/listen.group = nginx/g' /etc/php-fpm.d/www.conf && \
#     sed -i 's/127.0.0.1:9000/\/var\/run\/php-fpm\/php5.3-fpm.sock/g' /etc/php-fpm.d/www.conf 

# # Install for debug
# RUN echo "short_open_tag = On" >> /etc/php.ini && \
#     echo "date.timezone = UTC" >> /etc/php.ini && \
#     echo "error_reporting = E_ALL & ~E_DEPRECATED & ~E_STRICT" >> /etc/php.ini && \
#     echo "error_reporting = 0" >> /etc/php.ini && \
#     echo "display_errors = On" >> /etc/php.ini && \
#     echo "display_startup_errors = On" >> /etc/php.ini && \
#     echo "register_globals = On" >> /etc/php.ini && \
#     ln -sf /usr/bin/php-cgi /usr/bin/php

# # RUN echo "short_open_tag = On" >> /etc/php.ini && \
# #     echo "date.timezone = UTC" >> /etc/php.ini && \
# #     echo "error_reporting = 0" >> /etc/php.ini && \
# #     echo "display_errors = Off" >> /etc/php.ini && \
# #     echo "display_startup_errors = Off" >> /etc/php.ini && \
# #     echo "register_globals = On" >> /etc/php.ini && \
# #     echo "expose_php = Off" >> /etc/php.ini && \
# #     echo "disable_functions = phpinfo" >> /etc/php.ini && \
# #     echo "disable_functions = phpinfo,exec,shell_exec,system,passthru,popen,proc_open,eval,dl,show_source,pcntl_exec" >> /etc/php.ini && \
# #     ln -sf /usr/bin/php-cgi /usr/bin/php

# RUN chown nginx:nginx -R /var/lib/php

# COPY --chmod=755 --chown=1001:nogroup index.php /var/www/html/index.php 
# COPY --chmod=755 --chown=1001:nogroup getenv.php /var/www/html/getenv.php
# COPY --chmod=755 --chown=1001:nogroup .env /var/www/html/.env

# COPY nginx.conf /etc/nginx/nginx.conf 

# COPY default.conf /etc/nginx/conf.d/default.conf 

# RUN usermod -u 1001 nginx
# EXPOSE 80

# # CMD /etc/init.d/nginx start && /usr/sbin/php-fpm 

# # Copy your entrypoint script
# COPY --chmod=755 entrypoint.sh /entrypoint.sh
# ENTRYPOINT ["/entrypoint.sh"]


# docker build -t phpn-php4.4.4:0.0.1 .
# docker run --rm -it phpn-php4.4.4:0.0.3 /bin/bash

# docker build -t phpn-php4.4.4:debug-0.0.3 .
# docker build -t phpn-php4.4.4:prod-0.0.3 .
