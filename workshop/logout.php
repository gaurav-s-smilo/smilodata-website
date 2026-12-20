<?php
include_once('core/connect_core.php'); 
session_start();
session_unset();
session_destroy();

header("Location:". WS_URL.'login.php');

?>