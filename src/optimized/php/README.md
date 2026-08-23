# PHP Regex Benchmark

## Optimization

Omits the `$matches` output argument, so `preg_match_all` skips building the
result array entirely (the array-population paths in ext/pcre are all guarded by
`if (subpats != NULL)`) while still returning the same full-match count. PCRE2's
JIT is on by default and `\w` is ASCII without the `/u` modifier, so the counts
are unchanged.

## How to run

```sh
php benchmark.php <filename>
```
