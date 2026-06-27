<?php
// Detect app root for correct URLs regardless of subdirectory
define('APP_VERSION', '2.0.0');

function base_url($path = '') {
    $script = $_SERVER['SCRIPT_NAME'] ?? '/index.php';
    $depth  = substr_count(str_replace(dirname($script), '', $script), '/') - 1;
    $prefix = $depth > 0 ? str_repeat('../', $depth) : '';
    return $prefix . ltrim($path, '/');
}

function root_url($path = '') {
    $script = $_SERVER['SCRIPT_NAME'] ?? '/index.php';
    $dir    = dirname(str_replace('\\', '/', $script));
    // Count subdirectory levels from web root
    $depth  = ($dir === '/' || $dir === '.') ? 0 : substr_count(ltrim($dir, '/'), '/') + 1;
    return ($depth > 0 ? str_repeat('../', $depth) : '') . ltrim($path, '/');
}

function asset($path) { return root_url('assets/' . ltrim($path, '/')); }
function mod_url($path) { return root_url('modules/' . ltrim($path, '/')); }
function page_url($path) { return root_url(ltrim($path, '/')); }

function money($n) { return '$' . number_format($n, 2); }
function compact_money($n) {
    if ($n >= 1000000) return '$' . number_format($n/1000000, 1) . 'M';
    if ($n >= 1000) return '$' . number_format($n/1000, 1) . 'K';
    return '$' . number_format($n, 0);
}
function pct_change($now, $prev) {
    if (!$prev) return 0;
    return round(($now - $prev) / $prev * 100, 1);
}
function time_ago($dt) {
    $diff = time() - strtotime($dt);
    if ($diff < 60) return 'just now';
    if ($diff < 3600) return floor($diff/60) . 'm ago';
    if ($diff < 86400) return floor($diff/3600) . 'h ago';
    if ($diff < 604800) return floor($diff/86400) . 'd ago';
    return date('M j', strtotime($dt));
}
