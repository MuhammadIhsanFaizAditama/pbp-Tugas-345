<?php
// Array Function
// is_array()
// count()
// sort()
// shuffle()

//count()
$buah = ['mangga', 'pisang', 'apel', 'semangka'];
$panjangBuah = count($buah);
echo "$panjangBuah \n";

//sort()
$aturBuah = sort($buah);
print_r($buah);

//shuffle()
$acakBuah = shuffle($buah);
print_r($buah);

//String
$buahBuah = $buah[0];
$sub = substr($buahBuah, 0, 3);
echo "$sub \n";
