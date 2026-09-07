# C# Regex Benchmark

## Optimization

Uses the `[GeneratedRegex]` source generator, which emits the matcher as C# at
build time so there is no runtime pattern compilation (unlike
`RegexOptions.Compiled`, which JITs IL on first use and is a net loss when each
pattern runs once per process), and `Regex.Count`, which counts without
allocating a `MatchCollection`. Default options keep the counts unchanged.

## How to build

```sh
dotnet build -c Release
```

## How to run

```sh
dotnet bin/Release/net10.0/benchmark.dll <filename>
```
