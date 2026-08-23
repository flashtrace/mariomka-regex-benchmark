import std.stdio;
import std.file;
import std.regex;
import std.datetime;
import std.datetime.stopwatch : StopWatch, AutoStart;
import core.stdc.stdlib;

// Templated on the compiled-regex type so it accepts a ctRegex! result.
void measure(RegexT)(string data, RegexT pattern) {
    int count = 0;

    auto sw = StopWatch(AutoStart.yes);

    foreach (m; data.matchAll(pattern)) {
        count++;
    }

    sw.stop();
    double end = sw.peek().total!"nsecs" / 1e6;

    printf("%f - %d\n", end, count);
}

void main(string [] args) {
    if(args.length != 2) {
        writeln("Usage: benchmark <filename>");
        exit(1);
    }

    string data = readText(args[1]);

    // ctRegex! compiles each (compile-time literal) pattern through CTFE into
    // native machine code, replacing std.regex's runtime bytecode interpreter.
    // Same engine and semantics -- and the pattern text is byte-for-byte the
    // same as src/default -- so the counts are identical.

    // Email
    enum email = ctRegex!(r"[\w\.+-]+@[\w\\.-]+\.[\w\.-]+");
    measure(data, email);

    // URI
    enum uri = ctRegex!(r"[\w]+://[^/\s?#]+[^\s?#]+(?:\?[^\s#]*)?(?:#[^\s]*)?");
    measure(data, uri);

    // IP
    enum ip = ctRegex!(r"(?:(?:25[0-5]|2[0-4][0-9]|[01]?[0-9][0-9])\.){3}(?:25[0-5]|2[0-4][0-9]|[01]?[0-9][0-9])");
    measure(data, ip);
}
