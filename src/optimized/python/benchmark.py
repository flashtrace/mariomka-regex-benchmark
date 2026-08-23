import sys
import re
from timeit import default_timer as timer

if len(sys.argv) != 2:
    print('Usage: python benchmark.py <filename>')
    sys.exit(1)

def measure(data, pattern):
    start_time = timer()

    regex = re.compile(pattern)
    matches = re.findall(regex, data)

    elapsed_time = timer() - start_time

    print(str(elapsed_time * 1e3) + ' - ' + str(len(matches)))

# Read as bytes and use byte patterns (rb'...'). On bytes, `re` treats \w/\s as
# ASCII-only, skipping the Unicode property machinery the str engine runs per
# character -- the same idea as Rust's `.unicode(false)`. The input is ASCII
# where the patterns match, so the counts are identical to src/default.
with open(sys.argv[1], 'rb') as file:
    data = file.read()

    # Email
    measure(data, rb'[\w\.+-]+@[\w\.-]+\.[\w\.-]+')

    # URI
    measure(data, rb'[\w]+://[^/\s?#]+[^\s?#]+(?:\?[^\s#]*)?(?:#[^\s]*)?')

    # IP
    measure(data, rb'(?:(?:25[0-5]|2[0-4][0-9]|[01]?[0-9][0-9])\.){3}(?:25[0-5]|2[0-4][0-9]|[01]?[0-9][0-9])')
