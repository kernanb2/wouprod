<?php
define('SITE_URL', 'http://localhost/wouprod');
define('ASSETS_URL', SITE_URL . '/assets');

function asset($path) {
    return ASSETS_URL . '/' . ltrim($path, '/');
}

function img($path) {
    return ASSETS_URL . '/images/' . ltrim($path, '/');
}
