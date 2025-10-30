<?php
session_start();

if(session_destroy())   //Destroying all Sessions
{
    header("Location: signup.php");
}
?>

<!--
Author: Vijay Adithya B K (vijayadithyabk@gmail.com)
logout.php (c) 2021
Desc: Hard Coded
Created:  Mon Jan 04 2021 21:33:07 GMT+0530 (India Standard Time)
Modified: Mon Jan 04 2021 21:33:07 GMT+0530 (India Standard Time)-->
