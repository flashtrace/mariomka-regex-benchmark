<?php

// All paths below are relative to the repository root.
chdir(dirname(__DIR__, 2));

const PATTERNS_COUNT = 3;

const RUN_TIMES = 10;

// SOURCE VARIANT: which src/<variant>/ tree to build and run.
// Override with the VARIANT env var, e.g. `VARIANT=optimized`. Defaults to `default`.
$variant = getenv('VARIANT') ?: 'default';
$src = 'src/' . $variant;

if (!is_dir($src)) {
    fwrite(STDERR, "Unknown variant '$variant': directory '$src/' does not exist." . PHP_EOL);
    exit(1);
}

$builds = [
    'C PCRE2'      => "/opt/gcc-14/bin/gcc -O3 -DNDEBUG $src/c/benchmark.c -I/opt/pcre2/include -L/opt/pcre2/lib -Wl,-rpath,/opt/pcre2/lib -lpcre2-8 -o $src/c/bin/benchmark",
    'Crystal'      => "crystal build $src/crystal/benchmark.cr --release -o $src/crystal/bin/benchmark",
    'C++ STL'      => "/opt/gcc-16/bin/g++ -std=c++11 -O3 $src/cpp/benchmark.cpp -Wl,-rpath,/opt/gcc-16/lib64 -o $src/cpp/bin/benchmark-stl",
    'C++ Boost'    => "/opt/gcc-16/bin/g++ -std=c++11 -O3 $src/cpp/benchmark.cpp -DUSE_BOOST -I/opt/boost/include -L/opt/boost/lib -Wl,-rpath,/opt/gcc-16/lib64 -Wl,-rpath,/opt/boost/lib -lboost_regex -o $src/cpp/bin/benchmark-boost",
    'C++ SRELL'    => "/opt/gcc-16/bin/g++ -std=c++11 -O3 $src/cpp/benchmark.cpp -DUSE_SRELL -Wl,-rpath,/opt/gcc-16/lib64 -o $src/cpp/bin/benchmark-srell",
    'C# .Net Core' => "dotnet build $src/csharp/benchmark.csproj -c Release",
    'D dmd'        => "dmd -O -release -inline -of=$src/d/bin/benchmark $src/d/benchmark.d",
    'D ldc'        => "ldc2 -O3 -release -of=$src/d/bin/benchmark-ldc $src/d/benchmark.d",
    'Dart Native'  => "mkdir -p $src/dart/bin && dart compile exe $src/dart/benchmark.dart -o $src/dart/bin/benchmark",
    'Go'           => "go build -C $src/go -ldflags \"-s -w\" -o bin/benchmark .",
    'Java'         => "javac $src/java/Benchmark.java",
    'Kotlin'       => "kotlinc $src/kotlin/benchmark.kt -include-runtime -d $src/kotlin/benchmark.jar",
    'Nim'          => "nim c -d:release --opt:speed --verbosity:0 -o:$src/nim/bin/benchmark $src/nim/benchmark.nim",
    'Nim Regex'    => "nim c -d:release --opt:speed --verbosity:0 -o:$src/nim/bin/benchmark_regex $src/nim/benchmark_regex.nim",
    'Rust'         => "cargo build --quiet --release --manifest-path=$src/rust/Cargo.toml",
];

$commands = [
    'C PCRE2'      => "$src/c/bin/benchmark",
    'Crystal'      => "$src/crystal/bin/benchmark",
    'C++ STL'      => "$src/cpp/bin/benchmark-stl",
    'C++ Boost'    => "$src/cpp/bin/benchmark-boost",
    'C++ SRELL'    => "$src/cpp/bin/benchmark-srell",
    'C# .Net Core' => "dotnet $src/csharp/bin/Release/net10.0/benchmark.dll",
    'D dmd'        => "$src/d/bin/benchmark",
    'D ldc'        => "$src/d/bin/benchmark-ldc",
    'Dart'         => "dart $src/dart/benchmark.dart",
    'Dart Native'  => "$src/dart/bin/benchmark",
    'Go'           => "$src/go/bin/benchmark",
    'Java'         => "java -XX:+UnlockExperimentalVMOptions -XX:+UseEpsilonGC -classpath $src/java Benchmark",
    'Javascript Node 24' => "/opt/node24/bin/node $src/javascript/benchmark.js",
    'Javascript Node 26' => "/opt/node26/bin/node $src/javascript/benchmark.js",
    'Julia'        => "julia $src/julia/benchmark.jl",
    'Kotlin'       => "kotlin $src/kotlin/benchmark.jar",
    'Nim'          => "$src/nim/bin/benchmark",
    'Nim Regex'    => "$src/nim/bin/benchmark_regex",
    'Perl'         => "perl $src/perl/benchmark.pl",
    'PHP'          => "php $src/php/benchmark.php",
    'Python 3'     => "python3.14 $src/python/benchmark.py",
    'Python PyPy2' => "pypy2 $src/python/benchmark.py",
    'Python PyPy3' => "pypy3 $src/python/benchmark.py",
    'Ruby'         => "ruby $src/ruby/benchmark.rb",
    'Rust'         => "$src/rust/target/release/benchmark",
];

echo '- Variant: ' . $variant . ' (' . $src . ')' . PHP_EOL;

echo PHP_EOL . '- Build' . PHP_EOL;

foreach ($builds as $language => $buildCmd) {
    shell_exec($buildCmd);

    echo $language . ' built.' . PHP_EOL;
}

echo PHP_EOL . '- Run' . PHP_EOL;

$results = [];

foreach ($commands as $language => $command) {
    echo $language . ' running.';

    $currentResults = [];

    for ($i = 0; $i < RUN_TIMES; $i++) {
        $out = shell_exec($command . ' benchmark/input-text.txt');
        preg_match_all('/^\d+\.\d+/m', $out, $matches);

        if (sizeof($matches[0]) === 0) {
            break;
        }

        for ($j = 0; $j < PATTERNS_COUNT; $j++) {
            $currentResults[$j][] = $matches[0][$j];
        }

        echo '.';
    }

    if (sizeof($currentResults) !== 0) {
        for ($i = 0; $i < PATTERNS_COUNT; $i++) {
            $results[$language][] = array_sum($currentResults[$i]) / count($currentResults[$i]);
        }

        $results[$language][PATTERNS_COUNT] = array_sum($results[$language]);
    }

    echo $language . ' ran.' . PHP_EOL;
}

echo PHP_EOL . '- Results' . PHP_EOL;

uasort($results, function ($a, $b) {
    return $a[PATTERNS_COUNT] < $b[PATTERNS_COUNT] ? -1 : 1;
});

$results = array_walk($results, function ($result, $language) {
    $result = array_map(function ($time) {
        return number_format($time, 2, '.', '');
    }, $result);

    echo '**' . $language . '** | ' . implode(' | ', $result) . PHP_EOL;
});
