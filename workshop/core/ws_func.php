<?php

function validateUserSession(){
 if(!isset($_SESSION['user'])) { 
    header("Location: login.php");
 }elseif (isset($_SESSION['user'])) {
    $user = $_SESSION['user'];
    if ($user['access'] !== '1') {
        
    }else{
        header("Location: login.php");
    }
}
   
 
}

?>