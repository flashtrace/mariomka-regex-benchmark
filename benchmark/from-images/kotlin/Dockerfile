# Kotlin benchmark image: Kotlin compiler 2.4.10 on OpenJDK 26.
#
# No official Kotlin image exists, so the pinned kotlin-compiler zip is dropped
# onto eclipse-temurin:26 (glibc/Ubuntu based, never Alpine/musl).
FROM eclipse-temurin:26

ENV DEBIAN_FRONTEND=noninteractive
ARG KOTLIN_VERSION=2.4.10

RUN apt-get update && apt-get install -y --no-install-recommends \
        ca-certificates \
        curl \
        unzip \
    && rm -rf /var/lib/apt/lists/* \
    && curl -fsSL "https://github.com/JetBrains/kotlin/releases/download/v${KOTLIN_VERSION}/kotlin-compiler-${KOTLIN_VERSION}.zip" \
        -o /tmp/kotlin.zip \
    && unzip -q /tmp/kotlin.zip -d /opt \
    && rm -f /tmp/kotlin.zip \
    && ln -s /opt/kotlinc/bin/kotlin  /usr/local/bin/kotlin \
    && ln -s /opt/kotlinc/bin/kotlinc /usr/local/bin/kotlinc
