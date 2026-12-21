<?php
session_start();

 $host="localhost";
 $user="root";
 $pass="";
 $dbname="digital2";


try{
    $conn=new PDO("mysql:host=$host;dbname=$dbname",$user,$pass);
    echo "connected";
}catch(Exception $e){
    echo "not connected";

}

?>