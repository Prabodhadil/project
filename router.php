<?php
// Simple HTTPS router
$requested_file = $_SERVER["REQUEST_URI"];
if ($requested_file == "/") {
    $requested_file = "/login.php";
}

$file_path = __DIR__ . $requested_file;

if (is_file($file_path) && in_array(pathinfo($file_path, PATHINFO_EXTENSION), ['php', 'html', 'css', 'js', 'json'])) {
    if (pathinfo($file_path, PATHINFO_EXTENSION) == 'php') {
        include $file_path;
    } else {
        readfile($file_path);
    }
} else {
    http_response_code(404);
    echo "File not found";
}
