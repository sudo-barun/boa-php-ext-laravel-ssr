# boa-php-ext in Laravel for SSR

This a demo app showing the use of `boa-php-ext` in Laravel for <abbr title="Server Side Rendering">SSR</abbr> of JavaScript UI component.

`boa-php-ext` is a PHP extension that allows execution of JavaScript code in same PHP process.
This removes the need of using Node as separate process for SSR.
It uses [Boa JS Engine](https://boajs.dev/) to interpret JavaScript code.

## Setup with Docker

Requirements:

- [Docker](https://www.docker.com/products/docker-desktop/)

Setup steps:

1. Build docker images:

   ```sh
   docker compose build
   ```

1. Run composer setup script:

   ```sh
   docker compose run --rm php-boa composer setup
   ```

1. Build PHP extension:

   ```sh
   docker compose run --rm php-boa bash -l ./build.sh
   ```

1. Start services:

   ```sh
   docker compose up
   ```

1. Open http://localhost:9000 for Boa-based SSR.

   Open http://localhost:9001 for Node-based SSR.

## Setup without Docker

Requirements:

- PHP >= 8.3
- PHP development package<br>
  (`php-dev` in Debian and derivatives)
- [Composer](https://getcomposer.org/download/)
- [Rust](https://rust-lang.org/tools/install/)
- [Git](https://git-scm.com/install/)
- [Node](https://nodejs.org/en/download) (optional)

Setup steps:

1. Run composer setup script:

   ```sh
   composer setup
   ```

1. Build PHP extension:

   ```sh
   ./build.sh
   ```

   If you are facing any dependency issues, check instructions in [ext-php-rs](https://ext-php.rs/getting-started/installation.html).

1. Start PHP server:

   ```sh
   php -d "extension=$PWD/boa-php-ext/target/release/lib_boa_php_ext.so" -S localhost:9000 -t ./public/
   ```
