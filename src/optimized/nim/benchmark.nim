import times
import os
import re 
import strformat

if paramCount() == 0:
  echo "Usage: ./benchmark <filename>"
  quit(QuitFailure)

proc measure(data:string, pattern:string) =
  let time = cpuTime()
  let r_pattern = re(pattern)
  # The iterator overload of findAll yields each match instead of building the
  # seq[string] that the proc overload returns, so counting allocates no result
  # container. Same matches, same count. (stdlib re already passes {reStudy} by
  # default, which JIT-compiles the pattern when PCRE has JIT support.)
  var count = 0
  for _ in data.findAll(r_pattern):
    count.inc
  let elapsed_time = cpuTime() - time
  echo &"{elapsed_time * 1e3} - {count}"

let data = readFile(paramStr(1))

measure(data, r"[\w\.+-]+@[\w\.-]+\.[\w\.-]+")

measure(data, r"[\w]+://[^/\s?#]+[^\s?#]+(?:\?[^\s#]*)?(?:#[^\s]*)?")

measure(data, r"(?:(?:25[0-5]|2[0-4][0-9]|[01]?[0-9][0-9])\.){3}(?:25[0-5]|2[0-4][0-9]|[01]?[0-9][0-9])")
