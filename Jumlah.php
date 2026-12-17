<?php
// selisih penjualan 3 produk x 4 minggu
$A = [[15,18,12,20], [10,14,11,16], [25,22,28,30]];
$B = [[8,10,9,12], [6,8,7,9], [15,17,20,18]];
$C = [];

for ($b = 0; $b < 3; $b++) {
    for ($k = 0; $k < 4; $k++) {
        $C[$b][$k] = $A[$b][$k] - $B[$b][$k];
    }
}

foreach ($C as $baris) {
    echo implode("\t", $baris) . "\n";
}