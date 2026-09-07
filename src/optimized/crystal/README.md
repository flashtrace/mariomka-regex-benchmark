# Crystal Regex Benchmark

## Optimization

Uses the block form of `String#scan`, which yields each `MatchData` instead of
building the `Array(Regex::MatchData)` that `scan(...).size` allocates. Crystal
already JIT-compiles every PCRE2 regex by default, so there is no engine-level
toggle left to gain. Counts are unchanged.

## How to build

```sh
crystal build benchmark.cr --release -o bin/benchmark
```

## How to run

```sh
./bin/benchmark <filename>
```
