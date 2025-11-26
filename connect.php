<?php

$dbhost="localhost";
$dbuser="root";
$dbpass="";
$dbname="crudoperation";

$conn = mysqli_connect($dbhost,$dbuser,$dbpass,$dbname);

if(!$conn){
   die("something went wrong. database not connected");

}











?>