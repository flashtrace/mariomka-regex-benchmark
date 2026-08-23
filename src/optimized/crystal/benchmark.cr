require "benchmark"

if (ARGV.size != 1)
  puts "Usage: benchmark <filename>"
  exit 1
end

def measure(data, pattern)
  count = 0
  elapsed = Benchmark.measure {
    # The block form of String#scan yields each MatchData and returns self, so
    # it never builds the Array(Regex::MatchData) that `scan(...).size` does.
    # Same count. (Crystal already JIT-compiles every PCRE2 regex by default,
    # so there is no engine-level JIT toggle left to gain here.)
    data.scan(pattern) { count += 1 }
  }

  puts "#{elapsed.real * 1e3} - #{count}"
end

data = File.read(ARGV[0])

# Email
measure(data, /[\w\.+-]+@[\w\.-]+\.[\w\.-]+/)

# URI
measure(data, /[\w]+:\/\/[^\/\s?#]+[^\s?#]+(?:\?[^\s#]*)?(?:#[^\s]*)?/)

# IP
measure(data, /(?:(?:25[0-5]|2[0-4][0-9]|[01]?[0-9][0-9])\.){3}(?:25[0-5]|2[0-4][0-9]|[01]?[0-9][0-9])/)
