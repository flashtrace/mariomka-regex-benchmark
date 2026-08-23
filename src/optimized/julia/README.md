# Julia Regex Benchmark

## Optimization

The `a` regex flag drops PCRE2's UTF/UCP options so `\w` uses the ASCII table on
raw bytes instead of Unicode property lookups (the analog of Rust's
`.unicode(false)`), and `count(Returns(true), eachmatch(...))` tallies the lazy
iterator without the `Vector` that `collect` allocates. Julia already JIT-
compiles PCRE2 by default. The input is ASCII where the patterns match, so the
counts are unchanged.

## How to run

```sh
julia benchmark.jl <filename>
```
