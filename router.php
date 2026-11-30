<?php
/**
 * Local Development Router for PHP Built-in Web Server
 * Maps .html requests, extensionless URLs, and directories to .php scripts
 */
$uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$file = __DIR__ . str_replace('/', DIRECTORY_SEPARATOR, $uri);

// 1. If static file directly exists (images, css, fonts, js), serve directly
if (is_file($file)) {
    return false;
}

// 2. If .html is requested, check if corresponding .php exists
if (str_ends_with($file, '.html')) {
    $php_file = substr($file, 0, -5) . '.php';
    if (is_file($php_file)) {
        require $php_file;
        return true;
    }
}

// 3. If directory requested, look for index.php
if (is_dir($file)) {
    $index_php = rtrim($file, DIRECTORY_SEPARATOR) . DIRECTORY_SEPARATOR . 'index.php';
    if (is_file($index_php)) {
        require $index_php;
        return true;
    }
}

// 4. If extensionless URL requested, check for .php
if (is_file($file . '.php')) {
    require $file . '.php';
    return true;
}

return false;
