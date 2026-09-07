# Go Regex Benchmark

## Optimization

Counts with a `FindStringIndex` loop over a re-sliced string (a cheap header,
no copy) instead of `FindAllString`, which allocates a `[]string` holding every
match. The patterns never match empty and use no anchors, so the loop
reproduces `FindAllString`'s non-overlapping count exactly.

## How to build

```sh
go build -ldflags "-s -w" -o bin/benchmark
```

## How to run

```sh
./bin/benchmark <filename>
```
