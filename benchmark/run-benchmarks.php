<?php

// All paths below are relative to the repository root.
chdir(dirname(__DIR__));

const PATTERNS_COUNT = 3;

const RUN_TIMES = 10;

const BUILDS = [
    'C PCRE2'      => '/opt/gcc-14/bin/gcc -O3 -DNDEBUG src/default/c/benchmark.c -I/opt/pcre2/include -L/opt/pcre2/lib -Wl,-rpath,/opt/pcre2/lib -lpcre2-8 -o src/default/c/bin/benchmark',
    'Crystal'      => 'crystal build src/default/crystal/benchmark.cr --release -o src/default/crystal/bin/benchmark',
    'C++ STL'      => '/opt/gcc-16/bin/g++ -std=c++11 -O3 src/default/cpp/benchmark.cpp -Wl,-rpath,/opt/gcc-16/lib64 -o src/default/cpp/bin/benchmark-stl',
    'C++ Boost'    => '/opt/gcc-16/bin/g++ -std=c++11 -O3 src/default/cpp/benchmark.cpp -DUSE_BOOST -I/opt/boost/include -L/opt/boost/lib -Wl,-rpath,/opt/gcc-16/lib64 -Wl,-rpath,/opt/boost/lib -lboost_regex -o src/default/cpp/bin/benchmark-boost',
    'C++ SRELL'    => '/opt/gcc-16/bin/g++ -std=c++11 -O3 src/default/cpp/benchmark.cpp -DUSE_SRELL -Wl,-rpath,/opt/gcc-16/lib64 -o src/default/cpp/bin/benchmark-srell',
    'C# .Net Core' => 'dotnet build src/default/csharp/benchmark.csproj -c Release',
    'D dmd'        => 'dmd -O -release -inline -of=src/default/d/bin/benchmark src/default/d/benchmark.d',
    'D ldc'        => 'ldc2 -O3 -release -of=src/default/d/bin/benchmark-ldc src/default/d/benchmark.d',
    'Dart Native'  => 'mkdir -p /var/regex/src/default/dart/bin && dart compile exe src/default/dart/benchmark.dart -o src/default/dart/bin/benchmark',
    'Go'           => 'go build -C src/default/go -ldflags "-s -w" -o bin/benchmark .',
    'Java'         => 'javac src/default/java/Benchmark.java',
    'Kotlin'       => 'kotlinc src/default/kotlin/benchmark.kt -include-runtime -d src/default/kotlin/benchmark.jar',
    'Nim'          => 'nim c -d:release --opt:speed --verbosity:0 -o:src/default/nim/bin/benchmark src/default/nim/benchmark.nim',
    'Nim Regex'    => 'nim c -d:release --opt:speed --verbosity:0 -o:src/default/nim/bin/benchmark_regex src/default/nim/benchmark_regex.nim',
    'Rust'         => 'cargo build --quiet --release --manifest-path=src/default/rust/Cargo.toml',
];

const COMMANDS = [
    'C PCRE2'      => 'src/default/c/bin/benchmark',
    'Crystal'      => 'src/default/crystal/bin/benchmark',
    'C++ STL'      => 'src/default/cpp/bin/benchmark-stl',
    'C++ Boost'    => 'src/default/cpp/bin/benchmark-boost',
    'C++ SRELL'    => 'src/default/cpp/bin/benchmark-srell',
    'C# .Net Core' => 'dotnet src/default/csharp/bin/Release/net10.0/benchmark.dll',
    'D dmd'        => 'src/default/d/bin/benchmark',
    'D ldc'        => 'src/default/d/bin/benchmark-ldc',
    'Dart'         => 'dart src/default/dart/benchmark.dart',
    'Dart Native'  => 'src/default/dart/bin/benchmark',
    'Go'           => 'src/default/go/bin/benchmark',
    'Java'         => 'java -XX:+UnlockExperimentalVMOptions -XX:+UseEpsilonGC -classpath src/default/java Benchmark',
    'Javascript Node 24' => '/opt/node24/bin/node src/default/javascript/benchmark.js',
    'Javascript Node 26' => '/opt/node26/bin/node src/default/javascript/benchmark.js',
    'Julia'        => 'julia src/default/julia/benchmark.jl',
    'Kotlin'       => 'kotlin src/default/kotlin/benchmark.jar',
    'Nim'          => 'src/default/nim/bin/benchmark',
    'Nim Regex'    => 'src/default/nim/bin/benchmark_regex',
    'Perl'         => 'perl src/default/perl/benchmark.pl',
    'PHP'          => 'php src/default/php/benchmark.php',
    'Python 3'     => 'python3.14 src/default/python/benchmark.py',
    'Python PyPy2' => 'pypy2 src/default/python/benchmark.py',
    'Python PyPy3' => 'pypy3 src/default/python/benchmark.py',
    'Ruby'         => 'ruby src/default/ruby/benchmark.rb',
    'Rust'         => 'src/default/rust/target/release/benchmark',
];

echo '- Build' . PHP_EOL;

foreach (BUILDS as $language => $buildCmd) {
    shell_exec($buildCmd);

    echo $language . ' built.' . PHP_EOL;
}

echo PHP_EOL . '- Run' . PHP_EOL;

$results = [];

foreach (COMMANDS as $language => $command) {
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
