<?php 
// Array Function
$arr_matkul_ilkomp = ['machine learning','Basis data','jaringan komputer', 'sistem operasi'];

// is_array()
if(is_array($arr_matkul_ilkomp)){
    echo "array ini adalah mata kuliah ilmu komputer\n";
} else {
    echo "array ini bukan mata kuliah ilmu komputer\n";
}

// count()
$jumlahMatkul = count($arr_matkul_ilkomp);
echo "jumlah mata kuliah ilmu komputer adalah $jumlahMatkul \n\n";

// sort()
//sebelum sort
echo "sebelum sort \n";
for ($i = 0; $i < count($arr_matkul_ilkomp); $i++) {
    echo $arr_matkul_ilkomp[$i] . " ";
}

// setelah sort
sort($arr_matkul_ilkomp);
echo "\n\nsetelah sort \n";
for ($i = 0; $i < count($arr_matkul_ilkomp); $i++) {
    echo $arr_matkul_ilkomp[$i] . " ";
}

// shuffle()
shuffle($arr_matkul_ilkomp);
echo "\n\nsetelah shuffle \n";
for ($i = 0; $i < count($arr_matkul_ilkomp); $i++) {
    echo $arr_matkul_ilkomp[$i] . " ";
}

?>