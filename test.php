<?php
$day = 1;
if($day < 10){
    $day  = "0".$day;
}
$data = date("Y"."-".'m')."-". $day;
echo $data;
?>