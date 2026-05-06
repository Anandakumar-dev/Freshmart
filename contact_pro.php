<?php

$server="localhost";
$user="root";
$pass="";
$database="fresh";



 $a=mysqli_connect($server,$user,$pass,$database);


// if(!$a)
//     {
//         echo "Databse Not Connected";
//     }


//     else{
//         echo "databse connected";
//     }


$c=$_POST['full_name'];

$d=$_POST['email'];

$e=$_POST['phone'];

$f=$_POST['order_id'];

$g=$_POST['subject'];

$h=$_POST['message'];



$n="INSERT INTO `contact_messages`(`id`, `full_name`, `email`, `phone`, `order_id`, `subject`, `message`, `created_at`) VALUES ('[value-1]','$c','$d','$e','$f','$g','$h','[value-8]')";


$m=mysqli_query($a,$n);



if(!$m)
    {
        echo "Data No inserted";
    }


    else{
        echo "Data Inserted";
    }





















?>