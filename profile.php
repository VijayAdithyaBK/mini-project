<?php

include('includes/auth.php');
include('includes/config.php');
include('includes/check.php');

// Retrieve other details of current user
$sql = "SELECT userid, username FROM `users` WHERE email = '" . $_SESSION['email'] . "'";
$result = mysqli_query($con,$sql);
$row = mysqli_fetch_array($result);
$userid = $row['userid'];
$username = $row['username'];
// END: Retrieve other details of current user

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewprot" content="width=device-width,initial-scale=1,maximum-scale=1,user-scalable=no">
    <meta http-equiv="X-UA-Compatible" content="IE=edge,chrome=1">
    <meta name="HandheldFriendly" content="true">

    <link rel="stylesheet" type="text/css" href="assets/css/style.css">

    <link rel="stylesheet" type="text/css" href="assets/fontawesome-free-5.13.0-web/css/all.css">
    <!-- Bootstrap CSS -->
    <link rel="stylesheet" type="text/css" href="assets/bootstrap-5.0.0-alpha3-dist/css/bootstrap.css">

    <!-- Bootstrap JS -->
    <script type="text/javascript" src="assets/bootstrap-5.0.0-alpha3-dist/js/bootstrap.js"></script>

    <!-- Fullpage CSS -->
    <link rel="stylesheet" type="text/css" href="assets/css/fullpage.css">

    <!-- Fullpage JS -->
    <script type="text/javascript" src="assets/js/vendors/scrolloverflow.min.js"></script>
    <script type="text/javascript" src="assets/js/fullpage.js"></script>

</head>

<body>

    <!-- Header - Fixed Navbar -->
    <header>
        <?php   include('includes/header.php');   ?>
    </header>


    <div id="fullpage">
        
        <div class="section">
            <section class="text-center py-5">
                <div class="container">
                <!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewprot" content="width=device-width,initial-scale=1,maximum-scale=1,user-scalable=no">
    <meta http-equiv="X-UA-Compatible" content="IE=edge,chrome=1">
    <meta name="HandheldFriendly" content="true">

    <link rel="stylesheet" type="text/css" href="assets/css/style.css">

    <link rel="stylesheet" type="text/css" href="assets/fontawesome-free-5.13.0-web/css/all.css">
    <!-- Bootstrap CSS -->
    <link rel="stylesheet" type="text/css" href="assets/bootstrap-5.0.0-alpha3-dist/css/bootstrap.css">

    <!-- Bootstrap JS -->
    <script type="text/javascript" src="assets/bootstrap-5.0.0-alpha3-dist/js/bootstrap.js"></script>

    <!-- Fullpage CSS -->
    <link rel="stylesheet" type="text/css" href="assets/css/fullpage.css">

    <!-- Fullpage JS -->
    <script type="text/javascript" src="assets/js/vendors/scrolloverflow.min.js"></script>
    <script type="text/javascript" src="assets/js/fullpage.js"></script>

</head>

<body>

    <!-- Header - Fixed Navbar -->
    <header>
        <?php   include('includes/header.php');   ?>
    </header>


    <div id="fullpage">
        
        <div class="section">
            <section class="text-center py-5">
                <div class="container">
                <!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewprot" content="width=device-width,initial-scale=1,maximum-scale=1,user-scalable=no">
    <meta http-equiv="X-UA-Compatible" content="IE=edge,chrome=1">
    <meta name="HandheldFriendly" content="true">

    <link rel="stylesheet" type="text/css" href="assets/css/style.css">

    <link rel="stylesheet" type="text/css" href="assets/fontawesome-free-5.13.0-web/css/all.css">
    <!-- Bootstrap CSS -->
    <link rel="stylesheet" type="text/css" href="assets/bootstrap-5.0.0-alpha3-dist/css/bootstrap.css">

    <!-- Bootstrap JS -->
    <script type="text/javascript" src="assets/bootstrap-5.0.0-alpha3-dist/js/bootstrap.js"></script>

    <!-- Fullpage CSS -->
    <link rel="stylesheet" type="text/css" href="assets/css/fullpage.css">

    <!-- Fullpage JS -->
    <script type="text/javascript" src="assets/js/vendors/scrolloverflow.min.js"></script>
    <script type="text/javascript" src="assets/js/fullpage.js"></script>

    <style>
        
        #section0   {
                background-image: url(images/9.jpg), url(images/10.jpg);
                background-repeat: no-repeat;
                background-position: left, right;
                background-size:  contain;
        }

    </style>
</head>

<!--
Author: Vijay Adithya B K (vijayadithyabk@gmail.com)
profile.php (c) 2021
Desc: Hard Coded
Created:  Mon Jan 04 2021 21:31:58 GMT+0530 (India Standard Time)
Modified: Mon Jan 04 2021 21:31:58 GMT+0530 (India Standard Time)-->

<body>

    <!-- Header - Fixed Navbar -->
    <header>
        <?php   include('includes/header.php');   ?>
    </header>


    <div id="fullpage">
        
        <div class="section" id="section0">
            <section class="text-center py-5">
                <div class="container">
                    <div class="row align-items-center justify-content-center">
                        <div class="col-md-4">
                            <div class="profile-card"><img src="images/profile.jpg" class="img img-responsive">
                                <div class="profile-icon"><a class="btn btn-warning btn-sm" href="includes/logout.php"><i class="fas fa-sign-out-alt"></i></a></div>
                                <div class="profile-name"><?php echo $username; ?></div>
                                <div class="profile-username"><?php echo $_SESSION["email"]; ?></div>
                                <div class="profile-mobile"><span class="text-warning">UID </span><?php echo $userid; ?></div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
        </div>
    </div>


    <style rel="stylesheet">
        .profile-card {
            max-width: 600px;
            max-height: 22rem;
            background-color: #FFF;
            box-shadow: 0px 0px 25px rgba(0, 0, 0, 0.1);
            background-position: center;
            overflow: hidden;
            position: relative;
            margin: 10px auto;
            cursor: pointer;
            border-radius: 10px;
        }

        .profile-card img {
            transition: all linear 0.25s;
        }

        .profile-card .profile-name {
            position: absolute;
            left: 30px;
            bottom: 70px;
            font-size: 30px;
            color: #FFF;
            text-shadow: 0px 0px 20px rgba(0, 0, 0, 0.5);
            font-weight: bold;
            transition: all linear 0.25s;
        }

        .profile-card .profile-username {
            position: absolute;
            bottom: 50px;
            left: 30px;
            color: #FFF;
            font-size: 13px;
            transition: all linear 0.25s;
        }

        .profile-card .profile-mobile {
            position: absolute;
            bottom: 30px;
            left: 30px;
            color: #FFF;
            font-size: 13px;
            transition: all linear 0.25s;
        }
        
        .profile-card .profile-icon {
            position: absolute;
            top: 20px;
            right: 20px;
            color: #FFF;
            transition: all linear 0.25s;
        }

        .profile-card:hover img {
            filter: grayscale(100%);
        }

        .profile-card:hover .profile-name {
            bottom: 80px;
        }

        .profile-card:hover .profile-username {
            bottom: 60px;
        }

        .profile-card:hover .profile-mobile {
            bottom: 40px;
        }

    </style>
</body>