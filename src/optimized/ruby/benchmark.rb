require "benchmark"

if(ARGV.size != 1)
  puts "Usage: ruby benchmark.rb <filename>"
  exit 1
end

def measure(data, pattern)
  count = 0
  elapsed = Benchmark.measure {
    # The block form of String#scan yields each match and returns self, so it
    # never allocates the results Array that `scan(...).size` builds (one entry
    # per match). Same non-overlapping match loop, same count. Ruby's \w is
    # ASCII-only by default, matching src/default.
    regex = Regexp.compile(pattern)
    data.scan(regex) { count += 1 }
  }

  puts "#{elapsed.real * 1e3} - #{count}"
end

data = File.read(ARGV[0])

# Email
measure(data, '[\w\.+-]+@[\w\.-]+\.[\w\.-]+')

# URI
measure(data, '[\w]+:\/\/[^\/\s?#]+[^\s?#]+(?:\?[^\s#]*)?(?:#[^\s]*)?')

# IP
measure(data, '(?:(?:25[0-5]|2[0-4][0-9]|[01]?[0-9][0-9])\.){3}(?:25[0-5]|2[0-4][0-9]|[01]?[0-9][0-9])')
