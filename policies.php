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
                background-image: url(images/7.jpg);
                background-repeat: no-repeat;
                background-position: center;
                background-size:  contain;
        }

    </style>
</head>

<!--
Author: Vijay Adithya B K (vijayadithyabk@gmail.com)
policies.php (c) 2021
Desc: Hard Coded
Created:  Mon Jan 04 2021 21:31:50 GMT+0530 (India Standard Time)
Modified: Mon Jan 04 2021 21:31:50 GMT+0530 (India Standard Time)-->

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
                                <h3 class="fw-lighter text-white bg-warning">Policies</h3>
                                <!-- Description -->
                                <h4 class="white-text my-4 bg-light-blur">Explore through our wide range of insurance policies.</h4>
                                <button type="button" class="btn btn-blur" onClick="location.href='#category-section'">Check them<i class="fas fa-caret-down ml-2"></i></button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!--/.Mask-->
        </div>
        
        <div class="section" id="category-section">
            <!-- Section: category -->
            <section id="category" class="text-center py-5">

                <!-- Container -->
                <div class="container">

                    <!-- Section heading -->
                    <h2 class="h1-responsive font-weight-bold mb-5">Choose your category.</h2>
                    
                    <!-- Grid row -->
                    <div class="row text-center">

                        <!-- Grid column -->
                        <div class="col-lg-4 col-md-12 mb-lg-0 mb-4">
                            <!-- Featured image-->
                            <div class="view overlay rounded z-depth-1">
                                <img src="images/1.jpg" class="img-fluid" alt="Sample project image">
                                <a>
                                    <div class="mask rgba-white-slight"></div>
                                </a>
                            </div>
                            <!--Excerpt-->
                            <div class="card-body pb-0">
                                <h4 class="font-weight-bold my-3">Life Insurance</h4>
                                <p class="grey-text">Temporibus autem quibusdam et aut officiis debitis aut rerum
                                    necessitatibus saepe eveniet ut et voluptates repudiandae.
                                </p>
                                <a class="btn btn-dull btn-sm" href="lifeInsurance.php"><i class="fa fa-clone left"></i> View all </a>
                            </div>
                        </div>
                        <!-- Grid column -->

                        <!-- Grid column -->
                        <div class="col-lg-4 col-md-6 mb-md-0 mb-4">
                            <!--Featured image-->
                            <div class="view overlay rounded z-depth-1">
                                <img src="images/2.jpg" class="img-fluid" alt="Sample project image">
                                <a>
                                    <div class="mask rgba-white-slight"></div>
                                </a>
                            </div>
                            <!--Excerpt-->
                            <div class="card-body pb-0">
                                <h4 class="font-weight-bold my-3">Car Insurance</h4>
                                <p class="grey-text">Temporibus autem quibusdam et aut officiis debitis aut rerum
                                    necessitatibus saepe eveniet ut et voluptates repudiandae.
                                </p>
                                <a class="btn btn-dull btn-sm" href="carInsurance.php"><i class="fa fa-clone left"></i> View all </a>
                            </div>
                        </div>
                        <!-- Grid column -->

                        <!-- Grid column -->
                        <div class="col-lg-4 col-md-6">
                            <!--Featured image-->
                            <div class="view overlay rounded z-depth-1">
                                <img src="images/3.jpg" class="img-fluid" alt="Sample project image">
                                <a>
                                    <div class="mask rgba-white-slight"></div>
                                </a>
                            </div>
                            <!--Excerpt-->
                            <div class="card-body pb-0">
                                <h4 class="font-weight-bold my-3">Bike Insurance</h4>
                                <p class="grey-text">Temporibus autem quibusdam et aut officiis debitis aut rerum
                                    necessitatibus saepe eveniet ut et voluptates repudiandae.
                                </p>
                                <a class="btn btn-dull btn-sm" href="bikeInsurance.php"><i class="fa fa-clone left"></i> View all </a>
                            </div>
                        </div>
                        <!-- Grid column -->
                    </div>
                    <!-- Grid row -->
                </div>
                <!-- Container -->
            </section>
            <!-- Section: category -->
        </div>
    </div>

    <!-- Fullpage script -->
    <script type="text/javascript">
        var myFullpage = new fullpage('#fullpage',{
            //sectionsColor:['#f2f2f2','#4BBFC3','#EEEEEE','whitesmoke','#ccddff']
            });
    </script>

</body>

</html>