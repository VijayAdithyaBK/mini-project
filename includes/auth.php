<?php
session_start();
if(isset($_SESSION["username"])){
    header("Location:includes/signup.php");
    exit();
}
?>

<!--
Author: Vijay Adithya B K (vijayadithyabk@gmail.com)
auth.php (c) 2021
Desc: Hard Coded
Created:  Mon Jan 04 2021 21:32:16 GMT+0530 (India Standard Time)
Modified: Mon Jan 04 2021 21:32:16 GMT+0530 (India Standard Time)-->
