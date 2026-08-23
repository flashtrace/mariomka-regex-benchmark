# D Regex Benchmark

## Optimization

Uses `ctRegex!`, which compiles each compile-time-literal pattern through CTFE
into native machine code instead of std.regex's runtime bytecode interpreter.
Same engine and semantics, so the counts are unchanged.

## How to build

```sh
# DMD
dmd -O -release -inline benchmark.d

# LDC
ldc2 -O3 -release benchmark.d
```

## How to run

```sh
./benchmark <filename>
```
