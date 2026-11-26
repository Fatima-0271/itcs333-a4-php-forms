<?php
declare(strict_types=1);

function validate_required(string $v): bool
{
    return trim($v) !=='';
}

function validate_email(string $v): bool
{
    $v = trim($v);
    if($v =='')
        return false;
    return filter_var($v, FILTER_VALIDATE_EMAIL) != false;
}

function validate_length(string $v, int $min, int $max): bool
{
    $v = trim($v);
    $len = function_exists('mb_strlen') ? mb_strlen($v,'UTF-8'): strlen($v);
    return $len >= $min && $len <= $max;
}
