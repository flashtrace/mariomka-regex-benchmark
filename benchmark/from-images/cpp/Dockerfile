# C++ benchmark image: g++ 16 + Boost.Regex 1.91.0 (built from source)
# + SRELL single-header regex library.
#
# Debian's libboost package is too old for 1.91.0, so Boost.Regex is compiled
# from source. glibc/Debian base (the `gcc` official image), never musl.
FROM gcc:16

# Boost version the "C++ Boost" row targets.
ARG BOOST_VERSION=1.91.0

# --- Boost.Regex (only the regex library is needed) ---
RUN set -eux; \
    v_us="$(echo "$BOOST_VERSION" | tr . _)"; \
    curl -fsSL "https://archives.boost.io/release/${BOOST_VERSION}/source/boost_${v_us}.tar.gz" \
        -o /tmp/boost.tar.gz; \
    mkdir -p /tmp/boost; \
    tar -xzf /tmp/boost.tar.gz -C /tmp/boost --strip-components=1; \
    cd /tmp/boost; \
    ./bootstrap.sh --with-libraries=regex >/dev/null; \
    ./b2 --with-regex --prefix=/usr/local -j"$(nproc)" install >/dev/null; \
    ldconfig; \
    rm -rf /tmp/boost*

# --- SRELL (header-only) ---
# Matches the monolith: pulls the latest single-header release.
RUN set -eux; \
    apt-get update; \
    apt-get install -y --no-install-recommends unzip; \
    curl -fsSL http://www.akenotsuki.com/misc/srell/srell-latest -o /tmp/srell.zip; \
    mkdir -p /tmp/srell; \
    unzip -o /tmp/srell.zip -d /tmp/srell; \
    cp /tmp/srell/single-header/srell.hpp /usr/local/include/; \
    rm -rf /tmp/srell*; \
    apt-get clean; \
    rm -rf /var/lib/apt/lists/*
