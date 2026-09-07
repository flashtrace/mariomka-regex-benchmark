import times
import os
import strformat

import pkg/regex

if paramCount() == 0:
  echo "Usage: ./benchmark <filename>"
  quit(QuitFailure)

proc measure(data: string, pattern: string) =
  let time = cpuTime()
  let r_pattern = re(pattern)
  # findAllBounds' iterator overload yields each match's bounds (a Slice[int])
  # without building the seq the proc overload returns, and without materializing
  # RegexMatch capture objects -- the lightest way to count. Same count.
  var count = 0
  for _ in data.findAllBounds(r_pattern):
    count.inc
  let elapsed_time = cpuTime() - time
  echo &"{elapsed_time * 1e3} - {count}"

let data = readFile(paramStr(1))

measure(data, r"[\w\.+-]+@[\w\.-]+\.[\w\.-]+")

measure(data, r"[\w]+://[^/\s?#]+[^\s?#]+(?:\?[^\s#]*)?(?:#[^\s]*)?")

measure(data, r"(?:(?:25[0-5]|2[0-4][0-9]|[01]?[0-9][0-9])\.){3}(?:25[0-5]|2[0-4][0-9]|[01]?[0-9][0-9])")
