<?php
namespace Symfony\Component\ErrorHandler\ErrorRenderer;

if (!function_exists(__NAMESPACE__ . '\\highlight_file')) {
    function highlight_file($filename, $return = false)
    {
        return \highlight_file($filename, $return);
    }
}
