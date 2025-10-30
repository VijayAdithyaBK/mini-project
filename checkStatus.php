<?php

include('includes/auth.php');
include('includes/config.php');
include('includes/check.php');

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

    <style>
        
        #section0   {
                background-image: url(images/8.jpg);
                background-repeat: no-repeat;
                background-position: center;
                background-size:  contain;
        }

    </style>
</head>

<!--
Author: Vijay Adithya B K (vijayadithyabk@gmail.com)
checkStatus.php (c) 2021
Desc: Hard Coded
Created:  Mon Jan 04 2021 21:31:01 GMT+0530 (India Standard Time)
Modified: Mon Jan 04 2021 21:31:01 GMT+0530 (India Standard Time)-->

<body>

    <!-- Header - Fixed Navbar -->
    <header>
        <?php   include('includes/header.php');   ?>
    </header>


    <div id="fullpage">
        
        <div class="section" id="section0">
            <section class="text-center py-5">
                <div class="container">
                    <h2 class="display-4 font-weight-bold white-text pt-5 mb-2 bg-light-blur fw-normal">Claim Status</h2>
                    <hr>
                    <h6 class="fst-italic text-info bg-light-blur">Approved claim quotes will be sent to your e-mail to maintain confidentiality.</h6>
                    <div class="row">
                        <div class="col-sm-3 py-md-3">
                            <div class="card border-warning">
                                <div class="card-body">
                                    <h4 class="card-title">#000001</h4>
                                    <hr>
                                    <h5 class="card-subtitle">Life Insurance</h5>
                                    <p class="card-text">21 Nov' 2020</p>
                                    <p class="fw-lighter fs-5">Documents are being verified <i class="far fa-smile"></i></p>
                                    <button class="btn btn-warning" disabled>In Progress <i class="fas fa-hourglass-half"></i></button>
                                </div>
                            </div>
                        </div>
                        <div class="col-sm-3 py-md-3">
                            <div class="card border-success">
                                <div class="card-body">
                                    <h4 class="card-title">#000002</h4>
                                    <hr>
                                    <h5 class="card-subtitle">Life Insurance</h5>
                                    <p class="card-text">1 Nov' 2020</p>
                                    <p class="fw-lighter fs-5">Everything just looks A-OK <i class="far fa-laugh-wink"></i></p>
                                    <button class="btn btn-success" disabled>Approved <i class="fas fa-clipboard-check"></i></button>
                                </div>
                            </div>
                        </div>
                        <div class="col-sm-3 py-md-3">
                            <div class="card border-warning">
                                <div class="card-body">
                                    <h4 class="card-title">#000003</h4>
                                    <hr>
                                    <h5 class="card-subtitle">Car Insurance</h5>
                                    <p class="card-text">21 Nov' 2020</p>
                                    <p class="fw-lighter fs-5">Documents are being verified <i class="far fa-smile"></i></p>
                                    <button class="btn btn-warning" disabled>In Progress <i class="fas fa-hourglass-half"></i></button>
                                </div>
                            </div>
                        </div>
                        <div class="col-sm-3 py-md-3">
                            <div class="card border-primary">
                                <div class="card-body">
                                    <h4 class="card-title">#000004</h4>
                                    <hr>
                                    <h5 class="card-subtitle">Life Insurance</h5>
                                    <p class="card-text">1 Dec' 2020</p>
                                    <p class="fw-lighter fs-5">It's not been that long, patience <i class="far fa-meh-rolling-eyes"></i></p>
                                    <button class="btn btn-primary" disabled>Submitted   <i class="fas fa-stopwatch"></i></button>
                                </div>
                            </div>
                        </div>
                        <div class="col-sm-3 py-md-3">
                            <div class="card border-danger">
                                <div class="card-body">
                                    <h4 class="card-title">#000005</h4>
                                    <hr>
                                    <h5 class="card-subtitle">Bike Insurance</h5>
                                    <p class="card-text">11 Oct' 2020</p>
                                    <p class="fw-lighter fs-5">Yikes! Sorry for the inconvience <i class="far fa-frown"></i></p>
                                    <button class="btn btn-danger" disabled>Rejected <i class="fas fa-exclamation-triangle"></i></button>
                                </div>
                            </div>
                        </div>
                        <div class="col-sm-3 py-md-3">
                            <div class="card border-warning">
                                <div class="card-body">
                                    <h4 class="card-title">#000006</h4>
                                    <hr>
                                    <h5 class="card-subtitle">Car Insurance</h5>
                                    <p class="card-text">6 Apr' 2020</p>
                                    <p class="fw-lighter fs-5">Documents are being verified <i class="far fa-smile"></i></p>
                                    <button class="btn btn-warning" disabled>In Progress <i class="fas fa-hourglass-half"></i></button>
                                </div>
                            </div>
                        </div>
                        
                    </div>
                    <button class="btn btn-black w-25" onClick="location.href='claimInsurance.php';">Yet To Claim <i class="fas fa-question"></i></button>
                </div>
            </section>
        </div>
    </div>
</body>