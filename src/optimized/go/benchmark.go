package main

import (
    "bytes"
    "fmt"
    "log"
    "os"
    "regexp"
    "time"
)

func measure(data string, pattern string) {
    start := time.Now()

    r, err := regexp.Compile(pattern)
    if err != nil {
        log.Fatal(err)
    }

    // FindAllString materializes a []string with one entry per match (hundreds
    // of thousands here), which is pure GC pressure when we only need the count.
    // Loop with FindStringIndex over a re-sliced string (a cheap header, no
    // copy) and just count. None of the three patterns can match empty, so
    // advancing by loc[1] reproduces FindAllString's non-overlapping count
    // exactly; they also use no ^/$/\b anchors, so re-slicing is safe.
    count := 0
    for pos := 0; pos <= len(data); {
        loc := r.FindStringIndex(data[pos:])
        if loc == nil {
            break
        }
        count++
        pos += loc[1]
    }

    elapsed := time.Since(start)

    fmt.Printf("%f - %v\n", float64(elapsed) / float64(time.Millisecond), count)
}

func main() {
    if len(os.Args) != 2 {
        fmt.Println("Usage: benchmark <filename>")
        os.Exit(1)
    }

    filerc, err := os.Open(os.Args[1])
    if err != nil {
        log.Fatal(err)
    }
    defer filerc.Close()

    buf := new(bytes.Buffer)
    buf.ReadFrom(filerc)
    data := buf.String()

    // Email
    measure(data, `[\w\.+-]+@[\w\.-]+\.[\w\.-]+`)

    // URI
    measure(data, `[\w]+://[^/\s?#]+[^\s?#]+(?:\?[^\s#]*)?(?:#[^\s]*)?`)

    // IP
    measure(data, `(?:(?:25[0-5]|2[0-4][0-9]|[01]?[0-9][0-9])\.){3}(?:25[0-5]|2[0-4][0-9]|[01]?[0-9][0-9])`)
}
