<?php
declare(strict_types=1);

/**
 * ITCS333 A4 starter — implement the three pure validation functions.
 * They are unit-tested by the autograder (tests/UnitTest.php).
 */

function validate_required(string $v): bool
{
    return trim($v) !== '';
}

function validate_email(string $v): bool
{
    return preg_match('/^[A-Za-z0-9._%+-]+@[A-Za-z0-9-]+(\.[A-Za-z0-9-]+)+$/', $v) === 1;
}

function validate_length(string $v, int $min, int $max): bool
{
    $len = mb_strlen($v);
    if($len>=$min && $len<=$max)
        {return true;}
    else
    return false;
}
