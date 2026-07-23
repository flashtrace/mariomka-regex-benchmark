# Nim benchmark image: Nim 2.2.10 + nim-regex 0.26.3.
#
# There is no official Nim Docker image, so we install a pinned Nim via
# choosenim on a glibc/Debian base (never Alpine/musl).
#   - `nim/benchmark.nim`        uses the stdlib `re` module (wraps PCRE -> libpcre3)
#   - `nim/benchmark_regex.nim`  uses the `regex` package pinned to 0.26.3
FROM debian:bookworm-slim

ENV DEBIAN_FRONTEND=noninteractive
ENV CHOOSENIM_CHOOSE_VERSION=2.2.10
ENV CHOOSENIM_NO_ANALYTICS=1

RUN apt-get update && apt-get install -y --no-install-recommends \
        build-essential \
        ca-certificates \
        curl \
        git \
        xz-utils \
        libpcre3 \
        libpcre3-dev \
    && rm -rf /var/lib/apt/lists/*

# choosenim installs the exact Nim toolchain into /root/.nimble/bin.
RUN curl -sSf https://nim-lang.org/choosenim/init.sh | sh -s -- -y
ENV PATH=/root/.nimble/bin:$PATH

# Pin the third-party regex library used by the "Nim Regex" row.
RUN nimble install -y regex@0.26.3
