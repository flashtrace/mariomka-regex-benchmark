# C benchmark image: gcc 14 + PCRE2 10.47 (built from source).
#
# Debian ships an older PCRE2, so we compile the exact version the benchmark
# targets. glibc/Debian base (the `gcc` official image is Debian bookworm) -
# never Alpine/musl, to keep libc identical across all languages.
#
# Built with --enable-jit so the `optimized` variant's JIT path
# (pcre2_jit_compile / pcre2_jit_match) works; the `default` variant ignores it.
FROM gcc:14

# PCRE2 version the C benchmark links against (`-lpcre2-8`).
ARG PCRE2_VERSION=10.47

RUN set -eux; \
    curl -fsSL "https://github.com/PCRE2Project/pcre2/releases/download/pcre2-${PCRE2_VERSION}/pcre2-${PCRE2_VERSION}.tar.gz" \
        -o /tmp/pcre2.tar.gz; \
    mkdir -p /tmp/pcre2; \
    tar -xzf /tmp/pcre2.tar.gz -C /tmp/pcre2 --strip-components=1; \
    cd /tmp/pcre2; \
    ./configure --prefix=/usr/local --enable-shared --enable-static --enable-jit >/dev/null; \
    make -j"$(nproc)" >/dev/null; \
    make install >/dev/null; \
    ldconfig; \
    rm -rf /tmp/pcre2*

# The benchmark itself is compiled/run at container start (see docker-compose.yml)
# so the shared source tree can stay mounted read-only.
