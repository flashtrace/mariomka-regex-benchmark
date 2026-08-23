# Rust Regex Benchmark

## Optimization

`.unicode(false)` switches the `regex` crate to ASCII byte mode so `\w`/`\s`
skip Unicode tables (the input is ASCII where the patterns match), and the
release profile in `Cargo.toml` (`lto = "fat"`, `codegen-units = 1`,
`panic = "abort"`) optimizes across the crate boundary. Counts are unchanged.

## How to build

```sh
cargo build --release
```

## How to run

```sh
./target/release/benchmark <filename>
```
