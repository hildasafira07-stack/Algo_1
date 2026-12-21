<?php

// nilai: 3 mahasiswa x 4 mapel

$A = [[85,70,90,75], [60,80,65,88], [92,78,84,70]];

$rata = [];

for ($k = 0; $k < 4; $k++) {

    $jumlah = 0;

    for ($b = 0; $b < 3; $b++) {

        $jumlah += $A[$b][$k];

    }

    $rata[$k] = $jumlah / 3;

    echo "Mapel " . ($k + 1) . ": " . $rata[$k] . "\n";

}

?>