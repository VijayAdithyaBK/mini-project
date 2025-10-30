<?php

//  If user is not logged in redirect to login page
if(!isset($_SESSION['email']))
{
    header("Location: includes/signup.php");
}

?>

<!--
Author: Vijay Adithya B K (vijayadithyabk@gmail.com)
check.php (c) 2021
Desc: Hard Coded
Created:  Mon Jan 04 2021 21:32:37 GMT+0530 (India Standard Time)
Modified: Mon Jan 04 2021 21:32:37 GMT+0530 (India Standard Time)-->
