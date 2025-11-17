<?php

    $host = "localhost";
    $username ="root";
    $password = "";
    $dbname ="quanlifile";
    $port= 3308;
    
    //ket noi 
    $conn = new mysqli($host, $username , $password, $dbname , $port);

    if(  $conn-> connect_error){
        die("<br> Lỗi kết nối csdl ".$conn-> connect_error);
    }else{
        echo "Kết nối thành công csdl";
    }


?>