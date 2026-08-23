function measure(data, pattern)
    start = time()
    # count(Returns(true), ...) tallies the lazy eachmatch iterator without the
    # Vector{RegexMatch} that collect() allocates just to take its length.
    n = count(Returns(true), eachmatch(pattern, data))
    elapsed = time() - start
    elapsed_ms = 1000 * elapsed

    println(string(elapsed_ms) * " - " * string(n))
end

if length(ARGS) < 1
    println("Usage: julia benchmark.jl <filename>")
    exit(1)
end

data = open(f->read(f, String), ARGS[1])

# The `a` flag drops PCRE2's UTF|UCP|MATCH_INVALID_UTF (Julia's defaults), so \w
# uses the ASCII table on raw bytes instead of Unicode property lookups per
# character -- the same idea as Rust's `.unicode(false)`. The input is ASCII
# where the patterns match, so counts stay identical to src/default.
measure(data, r"[\w.+-]+@[\w.-]+\.[\w.-]+"a)
measure(data, r"[\w]+://[^/\s?#]+[^\s?#]+(?:\?[^\s#]*)?(?:#[^\s]*)?"a)
measure(data, r"(?:(?:25[0-5]|2[0-4][0-9]|[01]?[0-9][0-9])\.){3}(?:25[0-5]|2[0-4][0-9]|[01]?[0-9][0-9])"a)
