FROM ubuntu:24.04

ENV DEBIAN_FRONTEND=noninteractive

# Install common packages
RUN apt-get update && \
    apt-get install -yq --no-install-recommends \
        apt-transport-https \
        build-essential \
        ca-certificates \
        curl \
        flex \
        gnupg2 \
        libpcre3 \
        locales \
        software-properties-common \
        tzdata \
        unzip \
        wget \
        xz-utils \
        zlib1g-dev \
        git && \
    add-apt-repository -y universe

# Set the locale and timezone
RUN locale-gen en_US.UTF-8 && \
    ln -fs /usr/share/zoneinfo/America/New_York /etc/localtime && \
    dpkg-reconfigure --frontend noninteractive tzdata
ENV LANG=en_US.UTF-8
ENV LANGUAGE=en_US:en
ENV LC_ALL=en_US.UTF-8

# Make source-built toolchains and language tarballs reachable
ENV PATH=/root/.cargo/bin:/opt/go/bin:/usr/local/bin:/usr/local/sbin:/usr/bin:/usr/sbin:/bin:/sbin

## C - gcc 14.4.0 (source build; noble apt only ships ~14.2)
RUN cd /tmp && \
    wget -q https://ftp.gnu.org/gnu/gcc/gcc-14.4.0/gcc-14.4.0.tar.xz && \
    tar -xf gcc-14.4.0.tar.xz && \
    cd gcc-14.4.0 && \
    ./contrib/download_prerequisites && \
    mkdir build && cd build && \
    ../configure --prefix=/opt/gcc-14 --enable-languages=c,c++ --disable-multilib --disable-bootstrap && \
    make -j"$(nproc)" && \
    make install && \
    rm -rf /tmp/gcc-14.4.0 /tmp/gcc-14.4.0.tar.xz

## C - PCRE2 10.47 (source build; noble apt only ships 10.42)
RUN cd /tmp && \
    wget -q https://github.com/PCRE2Project/pcre2/releases/download/pcre2-10.47/pcre2-10.47.tar.gz && \
    tar -xf pcre2-10.47.tar.gz && \
    cd pcre2-10.47 && \
    ./configure --prefix=/opt/pcre2 --enable-jit && \
    make -j"$(nproc)" && \
    make install && \
    rm -rf /tmp/pcre2-10.47 /tmp/pcre2-10.47.tar.gz

## Crystal 1.21.0 (LLVM 22.1.0 bundled) - official tarball
RUN apt-get update && \
    apt-get install -yq --no-install-recommends \
        libgc-dev libevent-dev libssl-dev libyaml-dev libgmp-dev libpcre2-dev pkg-config && \
    cd /tmp && \
    wget -q https://github.com/crystal-lang/crystal/releases/download/1.21.0/crystal-1.21.0-1-linux-x86_64.tar.gz && \
    tar -x -C /opt -f crystal-1.21.0-1-linux-x86_64.tar.gz && \
    mv /opt/crystal-1.21.0-1 /opt/crystal && \
    ln -s /opt/crystal/bin/crystal /usr/local/bin/crystal && \
    rm crystal-1.21.0-1-linux-x86_64.tar.gz

## C++ - g++ 16.1.0 (source build; used only for the C++ benchmarks)
RUN cd /tmp && \
    wget -q https://ftp.gnu.org/gnu/gcc/gcc-16.1.0/gcc-16.1.0.tar.xz && \
    tar -xf gcc-16.1.0.tar.xz && \
    cd gcc-16.1.0 && \
    ./contrib/download_prerequisites && \
    mkdir build && cd build && \
    ../configure --prefix=/opt/gcc-16 --enable-languages=c,c++ --disable-multilib --disable-bootstrap && \
    make -j"$(nproc)" && \
    make install && \
    rm -rf /tmp/gcc-16.1.0 /tmp/gcc-16.1.0.tar.xz

## C++ - Boost 1.91.0 (source build with g++ 16, regex library only)
RUN cd /tmp && \
    wget -q https://archives.boost.io/release/1.91.0/source/boost_1_91_0.tar.gz && \
    tar -xf boost_1_91_0.tar.gz && \
    cd boost_1_91_0 && \
    ./bootstrap.sh --prefix=/opt/boost --with-libraries=regex && \
    echo "using gcc : 16 : /opt/gcc-16/bin/g++ ;" > /root/user-config.jam && \
    ./b2 -j"$(nproc)" toolset=gcc-16 install && \
    rm -rf /tmp/boost_1_91_0 /tmp/boost_1_91_0.tar.gz

## C++ - SRELL (single-header, downloaded like the original)
RUN wget -q http://www.akenotsuki.com/misc/srell/srell-latest -O srell.zip && \
    mkdir -p /tmp/srell && \
    unzip srell.zip -d /tmp/srell && \
    cp -p -u /tmp/srell/single-header/srell.hpp /usr/local/include && \
    rm -rf /tmp/srell srell.zip

## C# - .NET 10 (packages.microsoft.com prod feed)
RUN wget -q https://packages.microsoft.com/config/ubuntu/24.04/packages-microsoft-prod.deb -O packages-microsoft-prod.deb && \
    dpkg -i packages-microsoft-prod.deb && \
    rm packages-microsoft-prod.deb && \
    apt-get update && \
    apt-get install -yq --no-install-recommends \
        dotnet-sdk-10.0

## D - DMD 2.112.0
RUN wget -q https://downloads.dlang.org/releases/2.x/2.112.0/dmd_2.112.0-0_amd64.deb -O dmd_2.112.0-0_amd64.deb && \
    apt-get install -yq --no-install-recommends ./dmd_2.112.0-0_amd64.deb && \
    rm dmd_2.112.0-0_amd64.deb

## D - LDC 1.42.0 (github release tarball)
RUN cd /tmp && \
    wget -q https://github.com/ldc-developers/ldc/releases/download/v1.42.0/ldc2-1.42.0-linux-x86_64.tar.xz && \
    tar -x -C /opt -f ldc2-1.42.0-linux-x86_64.tar.xz && \
    mv /opt/ldc2-1.42.0-linux-x86_64 /opt/ldc && \
    ln -s /opt/ldc/bin/ldc2 /usr/local/bin/ldc2 && \
    rm ldc2-1.42.0-linux-x86_64.tar.xz

## Dart 3.12.2 (official archive; dart2native replaced by `dart compile exe`)
RUN cd /tmp && \
    wget -q https://storage.googleapis.com/dart-archive/channels/stable/release/3.12.2/sdk/dartsdk-linux-x64-release.zip -O dart-sdk.zip && \
    unzip -q dart-sdk.zip -d /opt && \
    ln -s /opt/dart-sdk/bin/dart /usr/local/bin/dart && \
    rm dart-sdk.zip

## Go 1.26.5 (official tarball)
RUN cd /tmp && \
    wget -q https://go.dev/dl/go1.26.5.linux-amd64.tar.gz && \
    tar -x -C /opt -f go1.26.5.linux-amd64.tar.gz && \
    rm go1.26.5.linux-amd64.tar.gz

## Java - OpenJDK 26.0.1+8 (Eclipse Temurin; pinned GA release)
RUN cd /tmp && \
    wget -q "https://github.com/adoptium/temurin26-binaries/releases/download/jdk-26.0.1%2B8/OpenJDK26U-jdk_x64_linux_hotspot_26.0.1_8.tar.gz" -O openjdk26.tar.gz && \
    mkdir -p /opt/jdk && \
    tar -x -C /opt/jdk --strip-components=1 -f openjdk26.tar.gz && \
    ln -s /opt/jdk/bin/java /usr/local/bin/java && \
    ln -s /opt/jdk/bin/javac /usr/local/bin/javac && \
    rm openjdk26.tar.gz
ENV JAVA_HOME=/opt/jdk

## Javascript - Node 24.18.0 (LTS) and Node 26.5.0 (Current), official tarballs
RUN cd /tmp && \
    wget -q https://nodejs.org/dist/v24.18.0/node-v24.18.0-linux-x64.tar.xz && \
    tar -xf node-v24.18.0-linux-x64.tar.xz && \
    mv node-v24.18.0-linux-x64 /opt/node24 && \
    wget -q https://nodejs.org/dist/v26.5.0/node-v26.5.0-linux-x64.tar.xz && \
    tar -xf node-v26.5.0-linux-x64.tar.xz && \
    mv node-v26.5.0-linux-x64 /opt/node26 && \
    ln -s /opt/node24/bin/node /usr/local/bin/node && \
    rm -rf node-v24.18.0-linux-x64.tar.xz node-v26.5.0-linux-x64.tar.xz

## Julia 1.12.6 (official tarball)
RUN cd /tmp && \
    wget -q https://julialang-s3.julialang.org/bin/linux/x64/1.12/julia-1.12.6-linux-x86_64.tar.gz && \
    tar -x -C /opt -f julia-1.12.6-linux-x86_64.tar.gz && \
    mv /opt/julia-1.12.6 /opt/julia && \
    ln -s /opt/julia/bin/julia /usr/local/bin/julia && \
    rm julia-1.12.6-linux-x86_64.tar.gz

## Kotlin 2.4.10 (needs the JDK installed above)
RUN cd /tmp && \
    wget -q https://github.com/JetBrains/kotlin/releases/download/v2.4.10/kotlin-compiler-2.4.10.zip && \
    unzip -q kotlin-compiler-2.4.10.zip -d /opt/ && \
    ln -s /opt/kotlinc/bin/kotlin /usr/local/bin/kotlin && \
    ln -s /opt/kotlinc/bin/kotlinc /usr/local/bin/kotlinc && \
    rm kotlin-compiler-2.4.10.zip

## Nim 2.2.10 + nim-regex 0.26.3 (choosenim pinned)
ENV CHOOSENIM_CHOOSE_VERSION=2.2.10
RUN curl https://nim-lang.org/choosenim/init.sh -sSf | sh -s -- -y && \
    ln -s /root/.nimble/bin/nim /usr/local/bin/nim && \
    ln -s /root/.nimble/bin/nimble /usr/local/bin/nimble && \
    /root/.nimble/bin/nimble install -y regex@0.26.3

## Perl 5.44.0 (source build; noble apt only ships 5.38)
RUN cd /tmp && \
    wget -q https://www.cpan.org/src/5.0/perl-5.44.0.tar.gz && \
    tar -xf perl-5.44.0.tar.gz && \
    cd perl-5.44.0 && \
    ./Configure -des -Dprefix=/usr/local && \
    make -j"$(nproc)" && \
    make install && \
    rm -rf /tmp/perl-5.44.0 /tmp/perl-5.44.0.tar.gz

## PHP 8.5 (ppa:ondrej/php) - also the orchestrator runtime
RUN add-apt-repository -y ppa:ondrej/php && \
    apt-get update && \
    apt-get install -yq --no-install-recommends \
        php8.5-cli

## Python 3
RUN apt-get install -yq --no-install-recommends \
        python3.6

## Python 3.14 (deadsnakes PPA; noble apt only ships 3.12)
RUN add-apt-repository -y ppa:deadsnakes/ppa && \
    apt-get update && \
    apt-get install -yq --no-install-recommends \
        python3.14

## Python - PyPy2 (PyPy 7.3.23, official tarball)
RUN cd /tmp && \
    wget -q https://downloads.python.org/pypy/pypy2.7-v7.3.23-linux64.tar.bz2 && \
    tar -x -C /opt -f pypy2.7-v7.3.23-linux64.tar.bz2 && \
    mv /opt/pypy2.7-v7.3.23-linux64 /opt/pypy2 && \
    ln -s /opt/pypy2/bin/pypy /usr/local/bin/pypy2 && \
    rm pypy2.7-v7.3.23-linux64.tar.bz2

## Python - PyPy3 (PyPy 7.3.23, official tarball)
RUN cd /tmp && \
    wget -q https://downloads.python.org/pypy/pypy3.11-v7.3.23-linux64.tar.bz2 && \
    tar -x -C /opt -f pypy3.11-v7.3.23-linux64.tar.bz2 && \
    mv /opt/pypy3.11-v7.3.23-linux64 /opt/pypy3 && \
    ln -s /opt/pypy3/bin/pypy3 /usr/local/bin/pypy3 && \
    rm pypy3.11-v7.3.23-linux64.tar.bz2

## Ruby 4.0.6 (source build; noble apt only ships 3.2)
RUN apt-get install -yq --no-install-recommends \
        libssl-dev libyaml-dev libffi-dev && \
    cd /tmp && \
    wget -q https://cache.ruby-lang.org/pub/ruby/4.0/ruby-4.0.6.tar.gz && \
    tar -xf ruby-4.0.6.tar.gz && \
    cd ruby-4.0.6 && \
    ./configure --prefix=/usr/local --disable-install-doc && \
    make -j"$(nproc)" && \
    make install && \
    rm -rf /tmp/ruby-4.0.6 /tmp/ruby-4.0.6.tar.gz

## Rust 1.97.1 (rustup, toolchain pinned) - regex 1.13.1 from Cargo.toml
RUN curl https://sh.rustup.rs -sSf -o rustup-init.sh && \
    chmod +x rustup-init.sh && \
    ./rustup-init.sh -y --default-toolchain 1.97.1 --profile minimal && \
    rm rustup-init.sh

## Clean up
RUN apt-get clean && rm -rf /var/lib/apt/lists/*

WORKDIR /var/regex

CMD ["/usr/bin/php", "/var/regex/benchmark/monolithic-from-sources/run-benchmarks.php"]
