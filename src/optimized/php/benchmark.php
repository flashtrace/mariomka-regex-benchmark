<?php

if (count($argv) !== 2) {
    echo 'Usage: php benchmark.php <filename>';
    die(1);
}

$data  = file_get_contents($argv[1]);

// Email
measure($data, '/[\w\.+-]+@[\w\.-]+\.[\w\.-]+/');

// URI
measure($data, '/[\w]+:\/\/[^\/\s?#]+[^\s?#]+(?:\?[^\s#]*)?(?:#[^\s]*)?/');

// IP
measure($data, '/(?:(?:25[0-5]|2[0-4][0-9]|[01]?[0-9][0-9])\.){3}(?:25[0-5]|2[0-4][0-9]|[01]?[0-9][0-9])/');

function measure($data, $pattern) {
    $startTime = microtime(true);

    // Omitting the $matches argument makes preg_match_all skip building the
    // result array entirely (in ext/pcre the array-population paths are all
    // guarded by `if (subpats != NULL)`), while still returning the same full
    // match count. PCRE2's JIT is on by default and \w is ASCII without the
    // /u modifier, so this matches src/default exactly.
    $count = preg_match_all($pattern, $data);

    $elapsed = (microtime(true) - $startTime) * 1e3;

    echo $elapsed . ' - ' . $count . PHP_EOL;
}
