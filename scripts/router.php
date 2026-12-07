<?php
// Router for `php -S` so extensionless URLs resolve like nginx try_files.
// /features -> features.php, /careers/ -> careers/index.php, /article?slug=x -> article.php
$path = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
$docroot = $_SERVER['DOCUMENT_ROOT'];
$rel = ltrim($path, '/');
$file = $docroot . '/' . $rel;

// exact file (static assets, or a real .php hit)
if ($rel !== '' && file_exists($file) && !is_dir($file)) return false;

// extensionless -> .php
if (!file_exists($file) && file_exists($file . '.php')) {
    chdir(dirname($file . '.php'));
    require $file . '.php';
    return true;
}

// directory -> index
if (is_dir($file)) {
    foreach (['index.php', 'index.html'] as $idx) {
        if (file_exists($file . '/' . $idx)) {
            chdir($file);
            if (substr($idx, -4) === '.php') require $file . '/' . $idx;
            else readfile($file . '/' . $idx);
            return true;
        }
    }
}

// docroot index
if ($rel === '' && file_exists($docroot . '/index.php')) {
    require $docroot . '/index.php';
    return true;
}

http_response_code(404);
echo 'Not Found';
return true;
