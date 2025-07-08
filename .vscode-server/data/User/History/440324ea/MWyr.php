<?php
$people = [
    ['Taro', 25, 'men'],
    ['Jiro', 20, 'men'],
    ['hanako', 16, 'women']
];

foreach ($people as $person => $name){
    print $person . "は" . $name . "です" . '<br  />';
}
