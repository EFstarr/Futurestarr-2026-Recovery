<?php
if (!function_exists('highlight_file')) {
    function highlight_file($filename, $return = false)
    {
        if (!is_readable($filename)) {
            return false;
        }
        $content = file_get_contents($filename);
        $highlighted = htmlspecialchars($content, ENT_QUOTES, 'UTF-8');
        if ($return) {
            return "<pre>{$highlighted}</pre>";
        }
        echo "<pre>{$highlighted}</pre>";
        return true;
    }
}