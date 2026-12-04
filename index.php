<?php

function add($a, $b) {
    return $a + $b;
}

function sub($a, $b) {
    return $a - $b;
}

function mul($a, $b) {
    return $a * $b;
}

function div($a, $b) {
    if ($b == 0) return 0;
    return $a / $b;
}

function checkOddEvenZero($num) {
    if ($num == 0) return "Zero";
    if ($num % 2 == 0) return "Even";
    return "Odd";
}

function isPrime($num) {
    if ($num <= 1) return false;

    for ($i = 2; $i < $num; $i++) {
        if ($num % $i == 0) return false;
    }
    return true;
}

$num1 = 100;
$num2 = 100;

$add = add($num1, $num2);
$sub = sub($num1, $num2);
$mul = mul($num1, $num2);
$div = div($num1, $num2);

echo "Output:<br>";

echo "Addition: $add - " . checkOddEvenZero($add) . "<br>";
echo "Subtraction: $sub - " . checkOddEvenZero($sub) . "<br>";
echo "Multiplication: $mul - " . checkOddEvenZero($mul) . "<br>";
echo "Division: $div - " . checkOddEvenZero($div) . "<br>";

echo "<br>";
echo 'Ronald Jr. B. Ortega<br>';
echo 'Ronan Jay P. Noro<br>';
?>