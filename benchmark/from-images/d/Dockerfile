# D benchmark image: DMD 2.112.0 + LDC 1.42.0.
#
# No official D image exists, so both compilers are installed via the official
# dlang install.sh onto a glibc/Ubuntu base (never Alpine/musl). Each compiler
# gets its own `activate` script under /root/dlang/<compiler>/activate which the
# docker-compose command sources before building.
FROM ubuntu:24.04

ENV DEBIAN_FRONTEND=noninteractive

RUN apt-get update && apt-get install -y --no-install-recommends \
        ca-certificates \
        curl \
        gcc \
        libc6-dev \
        xz-utils \
    && rm -rf /var/lib/apt/lists/*

# Install both toolchains at their exact versions.
RUN curl -fsSL https://dlang.org/install.sh -o /tmp/install.sh \
    && bash /tmp/install.sh install dmd-2.112.0 \
    && bash /tmp/install.sh install ldc-1.42.0 \
    && rm -f /tmp/install.sh
