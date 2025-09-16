<?php
$variable = 3.14;
// $variable = 3;
// $variable = 'one';
// $variable = true;
// $variable = null;
// $variable = [];

if (is_int($variable)) {
    $type = "int";
} elseif (is_float($variable)) {
    $type = "float";
} elseif (is_string($variable)) {
    $type = "string";
} elseif (is_bool($variable)) {
    $type = "bool";
} elseif (is_null($variable)) {
    $type = "null";
} elseif (is_array($variable)) {
    $type = "array";
} else {
    $type = "other";
}

echo "type is $type";