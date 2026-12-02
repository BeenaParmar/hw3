<?php

$conn = new mysqli("localhost","root","","project_management_system",3306);
session_start();

if(!$conn){
    echo "Connection failed";
}

?>