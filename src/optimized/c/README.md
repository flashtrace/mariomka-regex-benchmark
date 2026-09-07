# C PCRE Regex Benchmark

## Optimization

Compiles each pattern with PCRE2's JIT (`pcre2_jit_compile(PCRE2_JIT_COMPLETE)`)
and matches with the `pcre2_jit_match` fast path plus a persistent JIT stack,
replacing the interpreted matcher. JIT + the fast path is the PCRE2 speed
ceiling here; match counts are unchanged.

## How to build

```sh
gcc -O3 -DNDEBUG benchmark.c -I/usr/local/include/ -lpcre2-8 -o bin/benchmark 
```

## How to run

```sh
./benchmark <filename>
```
