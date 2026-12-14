<?php
header('Content-Type: text/html; charset=UTF-8');

$rootDir = realpath(__DIR__ . '/..');
$uriPath = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$uriPath = rawurldecode($uriPath);

if ($uriPath === '/' || $uriPath === '') {
    $target = $rootDir . '/index.php';
} else {
    $cleanPath = rtrim($uriPath, '/');
    $candidate = $rootDir . $cleanPath;

    if (is_dir($candidate)) {
        if (file_exists($candidate . '/index.php')) {
            $target = $candidate . '/index.php';
        } elseif (file_exists($candidate . '/list.php')) {
            $target = $candidate . '/list.php';
        } else {
            $target = false;
        }
    } else {
        $target = $candidate;
    }
}

$realTarget = $target ? realpath($target) : false;

if ($realTarget && strpos($realTarget, $rootDir) === 0 && is_file($realTarget) && pathinfo($realTarget, PATHINFO_EXTENSION) === 'php') {
    $_SERVER['SCRIPT_FILENAME'] = $realTarget;
    $_SERVER['SCRIPT_NAME'] = str_replace($rootDir, '', $realTarget);
    chdir(dirname($realTarget));
    require $realTarget;
} else {
    http_response_code(404);
    echo "404 Not Found";
}