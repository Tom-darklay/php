<?php

function text($score1, $score2, $score3)
{
    $passfail = $score1 + $score2 + $score3;
    return $passfail;
}

if($passfail > 210){
    echo "「合計点は210なので合格です」";
    echo "<br  />";
    else{
    "「合計点は210なので不合格です」";
    echo "「合計点は OO なので不合格です」";
    }
}