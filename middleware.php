<?php
session_start();

if($_SERVER["REQUEST_URI"] == "/index.php"){
        if(@$_SESSION["admin"] == true){
            header('Location: https://test/db.php');
            exit;
    }else{
        if(@$_SESSION["Uchenik"] == true){
            header('Location: https://test/db.php');
            exit;
        }
    }
}else{
    // if(@!isset($_SESSION["Uchenik"])){
    //      echo "!";
    // }
}
?>