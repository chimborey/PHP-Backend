<?php
$a = readline("Enter Number: ");
$p = trim(readLine("-, +, *, / : "));
$b = readline("Enter Number: ");


if ($p == "-") {
      $r = $a - $b;
} else {
      $r = $a + $b;
}
echo"Output: ".$r;