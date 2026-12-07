<?php
function t($key, $lang = 'fr') {
    static $s = null;
    if ($s === null) {
        $s = json_decode(file_get_contents($_SERVER['DOCUMENT_ROOT'] . '/lang/strings.json'), true) ?: [];
    }
    return htmlspecialchars($s[$key][$lang] ?? $key, ENT_QUOTES, 'UTF-8');
}