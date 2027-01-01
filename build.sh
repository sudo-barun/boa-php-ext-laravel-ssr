#!/bin/bash

if [ ! -d "./boa-php-ext/" ]; then
  git clone -b dev https://github.com/sudo-barun/boa-php-ext
fi

(cd ./boa-php-ext && cargo build --release)
