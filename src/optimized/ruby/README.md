# Ruby Regex Benchmark

## Optimization

Uses the block form of `String#scan`, which yields each match and returns the
string instead of building the results `Array` that `scan(...).size` allocates.
Ruby's `\w` is ASCII-only by default, so the counts are unchanged.

## How to run

```sh
ruby benchmark.rb <filename>
```
