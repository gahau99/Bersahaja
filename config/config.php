<?php
// config.php
define('BASE_URL', 'http://localhost/Bersahaja/');

// atau kalau pakai server online
// define('BASE_URL', 'https://domainmu.com/');

// fungsi helper
function base_url($path = '') {
    return BASE_URL . ltrim($path, '/');
}
