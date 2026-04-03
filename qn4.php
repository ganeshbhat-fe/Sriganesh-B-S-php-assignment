<?php

$n=5;

for($i=0;$i<$n;$i++){
    for($j=0;$j<$n-$i-1;$j++){
        echo "&nbsp;";
    }
    $num=true;
    if($i%2 != 0){
        $num=false;
    }
    
    for($j=0;$j<$i+1;$j++){
        echo (int)$num;
        $num = !$num;
    }

    echo "<br>";
}

?>
