#!/bin/sh
/etc/init.d/nginx start
/usr/bin/php4-cgi -b 9000
