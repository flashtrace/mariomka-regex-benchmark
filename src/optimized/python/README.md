# Python Regex Benchmark

## Optimization

Reads the file as bytes and uses byte patterns (`rb'...'`), so `re` treats
`\w`/`\s` as ASCII-only and skips the str engine's per-character Unicode
machinery -- the same idea as Rust's `.unicode(false)`. The input is ASCII where
the patterns match, so the counts are unchanged.

## How to run

```sh
# Python
python benchmark.py <filename>

# Pypy
pypy benchmark.py <filename>
```
