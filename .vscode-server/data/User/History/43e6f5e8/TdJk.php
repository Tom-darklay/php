<?php
$count = 1;

while ($count < 20) {
    echo $count . '<br  />';
    $count +=1;    
}
<?php
$count = 0;

while ($count <= 100) {
  if ($count === 20) {
    break;
  }
  if ($count % 3 === 0) {
    $count++;
    continue;
  }
  echo $count . '<br />';
  $count++;
}