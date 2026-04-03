<?php

$array = [7,21,31,55,33,2];
function countSetBits($n) {
    $count = 0;
    while ($n > 0) {
        $count += ($n & 1); 
        $n >>= 1;           
    }
    return $count;
}

function sort_array(&$array){
    $count=[];
    for( $i = 0; $i < count($array) ; $i++){
        array_push($count, countSetBits($array[$i]));
    }

    for( $i = 0; $i < count($array)-1 ; $i++){
        for($j=0;$j<count($array)-$i-1;$j++){
            if($count[$j]<$count[$j+1]){
                $temp = $count[$j];
                $count[$j] = $count[$j+ 1];
                $count[$j+ 1] = $temp;

                $temp = $array[$j];
                $array[$j] = $array[$j+ 1];
                $array[$j+ 1] = $temp;
            }
        }
    }

    return $array;
}

sort_array($array);
for($i = 0; $i < count($array); $i++){
    echo "$array[$i]<br>";
}

?>
