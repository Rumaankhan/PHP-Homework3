<?php
session_start();
$conn=new mysqli("localhost",'root','','sdac_php');
if (! $conn) {
    echo 'not Connected';
}



?>
