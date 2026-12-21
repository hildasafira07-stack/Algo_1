<?php

function determinan($M) {

    $a = $M[0][0];
    $b = $M[0][1];
    $c = $M[1][0];
    $d = $M[1][1];

    $D = ($a * $d) - ($b * $c);

    return $D;

}

// matriks 2x2

$M = [[2, 1], [3, 4]];

$D = determinan($M);

echo "Determinan = $D\n";

echo ($D != 0) ? "Jawaban tunggal\n" : "Tidak ada jawaban tunggal\n";

?>