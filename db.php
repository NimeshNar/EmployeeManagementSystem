<?php

session_start();
$conn = new mysqli("localhost", "root", "", "employee_management");

if(!$conn){
    echo "Database Not Connected";
}


?>