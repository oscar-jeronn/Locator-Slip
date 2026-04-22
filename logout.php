<?php
session_start();



$_SESSION = array();


session_destroy();

$_SESSION['position_id']= "";
$_SESSION['account_id'] = "";

header("Location:  index.php");
exit;
