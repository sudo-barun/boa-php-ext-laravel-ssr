FROM php:8.3-cli

# Composer dependencies
RUN apt-get update && \
    apt-get install -y git unzip libzip-dev && \
    docker-php-ext-install zip

COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

COPY --from=node:26 /usr/local/bin /usr/local/bin
COPY --from=node:26 /usr/local/lib/node_modules /usr/local/lib/node_modules

COPY --from=rust:1.101 /usr/local/rustup /usr/local/rustup
COPY --from=rust:1.101 /usr/local/cargo /usr/local/cargo

# Rust dependencies
RUN apt-get install -y libclang-dev

ENV RUSTUP_HOME=/usr/local/rustup
ENV CARGO_HOME=/usr/local/cargo
ENV PATH=/usr/local/cargo/bin:$PATH

ARG USERNAME=developer
ARG USER_UID=1000
ARG USER_GID=1000

RUN groupadd --gid $USER_GID $USERNAME && \
    useradd --uid $USER_UID --gid $USER_GID -m -d /home/${USERNAME} -s /bin/bash ${USERNAME}

USER $USERNAME
WORKDIR /home/$USERNAME

RUN echo 'export PATH="/usr/local/cargo/bin:$PATH"' >> ~/.bashrc && \
    echo 'export PATH="/usr/local/cargo/bin:$PATH"' >> ~/.profile && \
    echo 'export CARGO_HOME="$HOME/.cargo"' >> ~/.bashrc && \
    echo 'export CARGO_HOME="$HOME/.cargo"' >> ~/.profile
