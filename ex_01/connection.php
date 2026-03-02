<?php
    $user="root";
    $password="root";
    $server ="localhost";
    $dbname ="bootsrap";

    try{
        $conn = new PDO("mysql:host=$server;dbname=$dbname",$user,$password);
        $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        echo "Connection Succefully";
    }catch(PDOException $e){
        echo "Connection failed: " . $e->getMessage();
    }


?>
