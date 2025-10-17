<?php
function loadDotEnv($path) {
    if (!file_exists($path)) return;

    $lines = file($path, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    foreach ($lines as $line) {
        if (strpos(trim($line), '#') === 0) continue; // skip comments

        list($key, $value) = explode('=', $line, 2);
        $key = trim($key);
        $value = trim($value);

        // Optionally remove quotes
        $value = trim($value, "\"'");

        putenv("$key=$value");
        $_ENV[$key] = $value;
        $_SERVER[$key] = $value;
    }
}

// Usage
loadDotEnv(__DIR__ . '/.env');


echo 'getenv/<br>';
echo '<pre>';
print_r($_ENV);
print_r( getenv('DB_USER') ); 
print_r( getenv('PATH') );
print_r( getenv('OS') );
print_r( getenv('DB_HOST') );
?>
