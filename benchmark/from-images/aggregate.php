<?php
/**
 * Aggregates the per-language result files produced by the multi-image
 * benchmark and prints the sorted Markdown table.
 *
 * This mirrors the averaging/sorting of the monolith's run-benchmarks.php:
 *   - PATTERNS_COUNT = 3 (Email, URI, IP)
 *   - RUN_TIMES      = 10 runs per language
 *   - Each run prints 3 lines "<ms> - <count>"; over 10 runs a result file
 *     holds 30 lines. Line N belongs to pattern (N % 3): 0=Email, 1=URI, 2=IP.
 *   - Average each pattern across its 10 samples, Total = sum of the 3 averages.
 *   - Sort ascending by Total, format every number to 2 decimals.
 *
 * The leading float of each line is extracted with the SAME regex the monolith
 * uses (`/^\d+\.\d+/m`), so the two approaches' tables are directly comparable.
 */

const PATTERNS_COUNT = 3;

// Map result-file basename -> pretty language label (row name in the table).
// Files not listed here fall back to their basename, so partial runs still work.
$LABELS = [
    'c-pcre2'            => 'C PCRE2',
    'cpp-stl'            => 'C++ STL',
    'cpp-boost'          => 'C++ Boost',
    'cpp-srell'          => 'C++ SRELL',
    'crystal'            => 'Crystal',
    'csharp'             => 'C# .Net',
    'd-dmd'              => 'D dmd',
    'd-ldc'              => 'D ldc',
    'dart'               => 'Dart Native',
    'go'                 => 'Go',
    'java'               => 'Java',
    'javascript-node24'  => 'Javascript Node 24',
    'javascript-node26'  => 'Javascript Node 26',
    'julia'              => 'Julia',
    'kotlin'             => 'Kotlin',
    'nim'                => 'Nim',
    'nim-regex'          => 'Nim Regex',
    'perl'               => 'Perl',
    'php'                => 'PHP',
    'python'             => 'Python 3',
    'pypy2'              => 'Python PyPy2',
    'pypy3'              => 'Python PyPy3',
    'ruby'               => 'Ruby',
    'rust'               => 'Rust',
];

$resultsDir = getenv('RESULTS_DIR') ?: '/results';

$results = [];

foreach (glob($resultsDir . '/*.txt') as $file) {
    $key   = basename($file, '.txt');
    $label = $LABELS[$key] ?? $key;

    $content = file_get_contents($file);
    preg_match_all('/^\d+\.\d+/m', $content, $matches);
    $values = $matches[0];

    // Need at least one full run (3 pattern lines) to count.
    if (count($values) < PATTERNS_COUNT) {
        fwrite(STDERR, "Skipping {$key}: only " . count($values) . " values.\n");
        continue;
    }

    $sums   = array_fill(0, PATTERNS_COUNT, 0.0);
    $counts = array_fill(0, PATTERNS_COUNT, 0);

    foreach ($values as $idx => $value) {
        $pattern = $idx % PATTERNS_COUNT;
        $sums[$pattern]   += (float) $value;
        $counts[$pattern] += 1;
    }

    $row = [];
    for ($p = 0; $p < PATTERNS_COUNT; $p++) {
        $row[$p] = $counts[$p] > 0 ? $sums[$p] / $counts[$p] : 0.0;
    }
    $row[PATTERNS_COUNT] = array_sum($row); // Total

    $results[$label] = $row;
}

// Sort ascending by Total, exactly like run-benchmarks.php.
uasort($results, function ($a, $b) {
    return $a[PATTERNS_COUNT] <=> $b[PATTERNS_COUNT];
});

echo PHP_EOL . '- Results (multi-image approach)' . PHP_EOL . PHP_EOL;
echo 'Language | Email(ms) | URI(ms) | IP(ms) | Total(ms)' . PHP_EOL;
echo '--- | ---: | ---: | ---: | ---:' . PHP_EOL;

foreach ($results as $label => $row) {
    $formatted = array_map(function ($time) {
        return number_format($time, 2, '.', '');
    }, $row);

    echo '**' . $label . '** | ' . implode(' | ', $formatted) . PHP_EOL;
}
