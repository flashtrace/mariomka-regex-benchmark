# Multi-image regex benchmark

A **second, independent** way to run the regex benchmark, complementary to the
single monolithic image (`../monolithic-from-sources/Dockerfile` + `../monolithic-from-sources/run-benchmarks.php`).

Instead of installing every toolchain into one big Ubuntu image, this approach uses **one official Docker image per language, pinned to an exact version tag**, orchestrated with **docker-compose**. It reproduces the same measurement (find + count matches for 3 patterns, 10 runs each, timed in-process by the benchmark source itself) and prints an **equivalent sorted results table**, so the two approaches are directly comparable.

The benchmark source under `../../src/<variant>/c`, `../../src/<variant>/cpp`, `../../src/<variant>/rust`, ... is **mounted read-only** and unchanged; these images only orchestrate build + run + collect. The `VARIANT` env var selects which `src/<variant>/` tree to run (default: `default`; see [Source variant](#source-variant)).

## How it works

- `docker-compose.yml` defines one service per language (a few languages have two rows, e.g. Node 24/26, Nim/Nim Regex, the three C++ engines).
- Every service:
  - mounts the repo root read-only at `/repo` - sources at `/repo/src/${VARIANT:-default}/<lang>`, the input at `/repo/benchmark/input-text.txt` - and a writable `./results/<variant>` at `/results`;
  - builds the benchmark inside the container (artifacts go to `/work` or `/tmp` so the mounted source stays read-only);
  - runs it **10 times**, appending each run's `"<ms> - <count>"` lines to `results/<key>.txt` (3 lines per run = 30 lines per file).
- Services are **chained** with `depends_on: service_completed_successfully` so they run **one at a time** - parallel execution would skew the timings.
- The final `aggregate` service (`aggregate.php`, on `php:8.5-cli`) reads every `results/*.txt`, averages the 10 samples per pattern, sums to a total, sorts ascending, and prints the Markdown table. The averaging/sort/formatting is identical to [`../monolithic-from-sources/run-benchmarks.php`](../monolithic-from-sources/run-benchmarks.php) (`PATTERNS_COUNT=3`, `RUN_TIMES=10`, same `/^\d+\.\d+/m` line-parsing regex).

## Run it

From the repo root:

```sh
# Build the custom images, run all languages sequentially, print the table:
docker compose -f benchmark/from-images/docker-compose.yml up --build
```

The sorted table is printed by the `aggregate` service at the very end. To re-print it later without re-running the benchmarks:

```sh
docker compose -f benchmark/from-images/docker-compose.yml run --rm --no-deps aggregate
```

Run (or re-run) a single language:

```sh
docker compose -f benchmark/from-images/docker-compose.yml run --rm --no-deps rust
```

Result files land in `benchmark/from-images/results/<variant>/` (git-ignored).

## Source variant

Every service builds from `/repo/src/${VARIANT:-default}/<lang>`, so the `VARIANT`
env var picks which `src/<variant>/` tree to benchmark (`default` when unset). It
must be set for **every** command that touches a run - `up`, a single-service
`run`, and the `aggregate` re-print - so they all resolve to the same
`results/<variant>/` directory:

```sh
# Run the optimized variant (results in benchmark/from-images/results/optimized/):
VARIANT=optimized docker compose -f benchmark/from-images/docker-compose.yml up --build

# Re-print just the optimized table:
VARIANT=optimized docker compose -f benchmark/from-images/docker-compose.yml run --rm --no-deps aggregate
```

The `default` and `optimized` tables live side by side under
`benchmark/from-images/results/`, so they stay directly comparable.

> **Note on the chain:** because services are chained for fair timing, a service that fails to build/run stops the ones after it. Re-run just that service (or comment it out) and continue; the aggregator prints whatever result files exist, so partial runs still produce a table.

## Image tag per language

All images are **glibc-based (Debian/Ubuntu)** - never Alpine/musl - so libc is identical across the board. Every tag below was verified to exist on the registry.

| Row(s)                     | Image / tag                          | Custom Dockerfile? |
| -------------------------- | ------------------------------------ | ------------------ |
| C PCRE2                    | `gcc:14` + PCRE2 10.47 (source)      | `c/Dockerfile`     |
| C++ STL / Boost / SRELL    | `gcc:16` + Boost 1.91.0 (source) + SRELL | `cpp/Dockerfile` |
| Crystal                    | `crystallang/crystal:1.21.0`         | no                 |
| C# .Net                    | `mcr.microsoft.com/dotnet/sdk:10.0`  | no                 |
| D dmd / D ldc              | DMD 2.112.0 + LDC 1.42.0 (dlang install.sh) | `d/Dockerfile` |
| Dart Native                | `dart:3.12.2`                        | no                 |
| Go                         | `golang:1.26.5`                      | no                 |
| Java                       | `eclipse-temurin:26`                 | no                 |
| Javascript Node 24         | `node:24.18.0-bookworm`              | no                 |
| Javascript Node 26         | `node:26.5.0-bookworm`               | no                 |
| Julia                      | `julia:1.12.6`                       | no                 |
| Kotlin                     | `eclipse-temurin:26` + Kotlin 2.4.10 | `kotlin/Dockerfile`|
| Nim / Nim Regex            | `debian:bookworm-slim` + Nim 2.2.10 + regex 0.26.3 | `nim/Dockerfile` |
| Perl                       | `perl:5.44.0`                        | no                 |
| PHP                        | `php:8.5-cli`                        | no                 |
| Python 3                   | `python:3.14`                        | no                 |
| Python PyPy2               | `pypy:2`                             | no                 |
| Python PyPy3               | `pypy:3`                             | no                 |
| Ruby                       | `ruby:4.0`                           | no                 |
| Rust                       | `rust:1.97.1` (regex 1.13.1 via `../rust/Cargo.toml`) | no |

### Why some languages need a custom Dockerfile

- **C** (`c/Dockerfile`): the `gcc:14` image is Debian, which ships an older PCRE2 - so PCRE2 **10.47** is built from source.
- **C++** (`cpp/Dockerfile`): Debian's Boost is too old - Boost.Regex **1.91.0** is built from source (regex library only) on `gcc:16`, plus the SRELL single-header library.
- **D** (`d/Dockerfile`): no official D image. Both **DMD 2.112.0** and **LDC 1.42.0** are installed via the official `dlang install.sh`; each service sources the relevant `activate` script.
- **Kotlin** (`kotlin/Dockerfile`): no official Kotlin image. The pinned **kotlin-compiler 2.4.10** zip is dropped onto `eclipse-temurin:26`.
- **Nim** (`nim/Dockerfile`): no official Nim image. Installed via choosenim (`CHOOSENIM_CHOOSE_VERSION=2.2.10`) on `debian:bookworm-slim`, with `regex@0.26.3` pinned and `libpcre3` for the stdlib `re` module.

## Unofficial images used

- **Crystal**: there is **no official `crystal` Docker Library image**. Used the upstream community image **`crystallang/crystal:1.21.0`** (Ubuntu/glibc based), which does exist at that exact version.

## Fairness caveats vs. the monolith

Keep these in mind when comparing the results to the single-image one:

- **Different base OS/libc across images.** All images are glibc, but they are not the *same* build: `gcc:*`, `debian:*`, `python`, `php`, `perl`, `ruby`, `rust`, `golang`, `julia`, `pypy`, `node`, `dart` are Debian; `ubuntu:24.04` (D), `eclipse-temurin:26` / Kotlin, and `crystallang/crystal` are Ubuntu. glibc versions and compiler/runtime patch levels differ from the monolith's single Ubuntu base, which can move numbers a few percent.
- **From-source builds** (PCRE2, Boost) may differ in build flags/optimization from whatever the monolith's package manager installed.
- **Sequential but not pinned to a core.** Services run one at a time, but no CPU pinning / `cpuset` is applied; a noisy host still adds jitter. Run on an idle machine, ideally the same one used for the monolith.
- **Runtime downloads** (e.g. Rust downloads the `regex` crate, C# restores NuGet) happen *outside* the timed region - the benchmark source times only pattern compile + find + count - so they don't affect the numbers, only wall time of the run.
- Both approaches use the **same 10-run averaging and ascending-by-total sort**, so relative ordering is the meaningful comparison; treat small absolute-ms differences between the two tables as environmental.
