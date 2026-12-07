<?php
function asset($path) {
    $path = '/' . ltrim($path, '/');
    $file = $_SERVER['DOCUMENT_ROOT'] . $path;
    $v = file_exists($file) ? filemtime($file) : time();
    return $path . '?v=' . $v;
}