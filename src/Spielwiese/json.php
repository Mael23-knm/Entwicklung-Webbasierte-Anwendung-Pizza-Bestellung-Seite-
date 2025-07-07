<?php
$myarray =['name'=>'Thomas', 'alter' => 34];
$myJsonString = json_encode($myarray);
header('Content-Type: application/json');
echo $myJsonString;
?>