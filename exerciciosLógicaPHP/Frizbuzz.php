<?php

for ($i = 0; $i <= 100; $i++){

    if ($i % 3 == 0 && $i % 5 == 0){
        echo 'frizzbuzz' .PHP_EOL;
    } else if ($i % 3 == 0){
        echo 'Frizz' .PHP_EOL;
    } else if ($i % 5 == 0){
        echo 'buzz'.PHP_EOL;
    } else {
        echo $i .PHP_EOL;
    }
};