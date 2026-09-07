using System;
using System.IO;
using System.Text.RegularExpressions;
using System.Diagnostics;

partial class Benchmark
{
    // Source-generated regexes: the matching engine is emitted as C# at compile
    // time (by the [GeneratedRegex] source generator), so there is no runtime
    // pattern-compilation cost -- unlike RegexOptions.Compiled, which emits IL
    // and JITs it on first use and is a net loss when each pattern is matched
    // only once per process. Default options keep the count identical to
    // src/default, and Regex.Count stays allocation-free (no MatchCollection).
    [GeneratedRegex(@"[\w\.+-]+@[\w\.-]+\.[\w\.-]+")]
    private static partial Regex Email();

    [GeneratedRegex(@"[\w]+://[^/\s?#]+[^\s?#]+(?:\?[^\s#]*)?(?:#[^\s]*)?")]
    private static partial Regex Uri();

    [GeneratedRegex(@"(?:(?:25[0-5]|2[0-4][0-9]|[01]?[0-9][0-9])\.){3}(?:25[0-5]|2[0-4][0-9]|[01]?[0-9][0-9])")]
    private static partial Regex Ip();

    static void Main(string[] args)
    {
        if (args.Length != 1)
        {
            Console.WriteLine("Usage: benchmark <filename>");
            Environment.Exit(1);
        }

        StreamReader reader = new System.IO.StreamReader(args[0]);
        string data = reader.ReadToEnd();

        // Email
        Benchmark.Measure(data, Email());

        // URI
        Benchmark.Measure(data, Uri());

        // IP
        Benchmark.Measure(data, Ip());
    }

    static void Measure(string data, Regex regex)
    {
        Stopwatch stopwatch = Stopwatch.StartNew();

        int count = regex.Count(data);

        stopwatch.Stop();

        Console.WriteLine(stopwatch.Elapsed.TotalMilliseconds.ToString("G", System.Globalization.CultureInfo.InvariantCulture) + " - " + count);
    }
}
