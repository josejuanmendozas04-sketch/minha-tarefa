<?php
$numeros = [1, 2, 3, 4, 5];
foreach ($numeros as $numero) {
    if ($numero % 2 != 0) {
        echo "<p>$numero</p>";
    }
}
?>