#!/bin/bash

while true
do
    php artisan sync:databases
    sleep 20
done
