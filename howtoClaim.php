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
                background-image: url(images/12.jpg);
                background-repeat: no-repeat;
                background-position: right;
                background-size:  30rem 30rem;
        }
        #steps-section   {
                background-image: url(images/11.jpg);
                background-repeat: no-repeat;
                background-position: left;
                background-size:  30rem 30rem;
        }

    </style>
</head>

<!--
Author: Vijay Adithya B K (vijayadithyabk@gmail.com)
howtoClaim.php (c) 2021
Desc: Hard Coded
Created:  Mon Jan 04 2021 21:31:28 GMT+0530 (India Standard Time)
Modified: Mon Jan 04 2021 21:31:28 GMT+0530 (India Standard Time)-->

<body>

    <!-- Header - Fixed Navbar -->
    <header>
        <?php   include('includes/header.php');   ?>
    </header>


    <div id="fullpage">
        <!-- Intro Landing Page -->
        <div class="section" id="section0">
            <!-- Mask -->
            <div id="intro" class="view">
                <div class="mask rgba-black-strong">
                    <div class="container-fluid d-flex align-items-center justify-content-center h-100">
                        <div class="row d-flex justify-content-center text-center">
                            <div class="col-md-10">
                                <!-- Heading -->
                                <h2 class="display-4 font-weight-bold white-text pt-5 mb-2">In-Sure</h2>
                                <!-- Divider -->
                                <hr class="hr-light">
                                <!-- Sub - Heading -->
                                <h2 class="fw-bolder text-info">How to Claim?</h2>
                                <!-- Description -->
                                <h4 class="white-text my-4">It's really easy to claim. Just follow these steps.</h4>
                                <button type="button" class="btn btn-outline-primary" onClick="location.href='#steps-section'">Find out how?<i class="fas fa-caret-down ml-2"></i></button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!--/.Mask-->
        </div>
        
        <div class="section" id="steps-section">
            <!-- Section: steps -->
            <section id="steps" class="text-center py-5">
                <div class="container-fluid pt-5 d-flex align-items-center justify-content-center h-100">
                    <div class="row list-group justify-content-center text-center">
                        <div class="col-md-12 pt-3 mb-5">
                            <div class="toast show fade fs-5" style="max-width: 30rem;">
                                <div class="toast-header bg-primary text-white">
                                    <i class="fas fa-info-circle fa-lg mr-2"></i>
                                    <strong class="mr-auto">Step 1</strong>
                                </div>
                            <div class="toast-body bg-dark text-white">In the Dashboard click on, <button class="btn btn-sm bg-primary">Claim Insurance</button> button.</div>
                            </div>
                        </div>
                        <div class="col-md-12 mb-5">
                            <div class="toast show fade fs-5" style="max-width: 30rem;">
                                <div class="toast-header bg-warning text-white">
                                    <i class="fas fa-info-circle fa-lg mr-2"></i>
                                    <strong class="mr-auto">Step 2</strong>
                                </div>
                            <div class="toast-body bg-dark text-white">Here choose the option <button class="btn btn-sm btn-outline-warning">Claim</button></div>
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="toast show fade fs-5" style="max-width: 30rem;">
                                <div class="toast-header bg-danger text-white">
                                    <i class="fas fa-info-circle fa-lg mr-2"></i>
                                    <strong class="mr-auto">Step 3</strong>
                                </div>
                            <div class="toast-body bg-dark text-white">Then fill the details required along with uploading of the documents asked for. <span class="fst-italic text-danger">And that's it.</span></div>
                            </div>
                        </div>
                        
                    </div>
                </div>
            </section>
        </div>
    </div>

    

    <!-- Fullpage script -->
    <script type="text/javascript">
        var myFullpage = new fullpage('#fullpage',{
            //sectionsColor:['#f2f2f2','#4BBFC2','#EEEEEE','whitesmoke','#ccddff']
            });
    </script>

</body>

</html>