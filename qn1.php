<?php

function intToRoman($num){ 
    $val = [100, 90, 50, 40,10, 9, 5, 4,1];
    $syb = ["C", "XC", "L", "XL","X", "IX", "V", "IV","I"];
    
    $roman_num = '';

    $i = 0;

    while($i<count($val) &&  $num > 0){
        $count = (int)($num / $val[$i]);
        for($j=0;$j<$count; $j++){
            $roman_num .= $syb[$i];
            $num -= $val[$i];
        }
        $i += 1;
    }

    return $roman_num;
}

echo intToRoman(26);

?>
