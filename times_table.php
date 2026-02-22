<?php

$num = $_REQUEST['num'];

for($i = 1; $i <= $num; $i++){
for ($a = 1; $a <= 10; $a++) {
echo "$i x $a = " . ($i * $a) . "<br>";
}} 

?>