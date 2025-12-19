<?php 
$requestMethod = $_SERVER['REQUEST_METHOD'] ?? 'GET';
$requestPath = $_SERVER['REQUEST_URI'] ?? '/';

function redirectForeverTo($path) {
    header("Location: {$path}", replace: true, response_code: 301);
    exit;
}

if ($requestMethod === 'GET' && $requestPath === '/') {
    print <<<HTML
        <!doctype html>
        <html lang="en">
            <body>
                hello world
            </body>
        </html>
    HTML;
} elseif ($requestPath === '/old-home'){
    redirectForeverTo('/');
} else {
    http_response_code(404);
    include(__DIR__ . '/includes/404.php');
}