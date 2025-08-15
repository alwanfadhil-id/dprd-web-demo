<?php

// Simple bootstrap file
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Set timezone
date_default_timezone_set('Asia/Jakarta');

// Simple Blade-like template engine
function view($template, $data = []) {
    extract($data);
    ob_start();
    include $template;
    return ob_get_clean();
}
