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
                background-image: url(images/2.jpg);
                background-repeat: no-repeat;
                background-position: center;
                background-size:  contain;
        }

    </style>

</head>

<!--
Author: Vijay Adithya B K (vijayadithyabk@gmail.com)
carInsurance.php (c) 2021
Desc: Hard Coded
Created:  Mon Jan 04 2021 21:30:40 GMT+0530 (India Standard Time)
Modified: Mon Jan 04 2021 21:30:40 GMT+0530 (India Standard Time)-->

<body>

    <!-- Header - Fixed Navbar -->
    <header>
        <?php   include('includes/header.php');   ?>
    </header>


    <div id="fullpage">
        <div class="section" id="section0">

        <!-- Redirect Button Menu -->
        <div class="container">
            <div class="modal-header">
                <button type="button" class="btn btn-black fw-bolder" onClick="location.href='lifeInsurance.php'">Life Insurance</button>
                <button type="button" class="btn btn-dull active fw-bolder" disabled>Car Insurance</button>
                <button type="button" class="btn btn-black fw-bolder" onClick="location.href='bikeInsurance.php'">Bike Insurance</button>
            </div>
        </div>

        <div class="card-body">
                <div class="table-responsive-md table-wrapper-scroll-y my-custom-scrollbar">
                    <table class="table table-hover table-bordered btn-table text-center m-0 fw-bold fs-6 font-monospace header-fixed">
                        <thead class="bg-warning text-white text-uppercase">
                            <tr>
                                <th scope="col">#</th>
                                <th scope="col">Plan Type</th>
                                <th scope="col">IDV</th>
                                <th scope="col">Pay Monthly</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td scope="row">1</td>
                                <td>Standard</td>
                                <td>₹75,525</td>
                                <td class="text-blue">₹ 3,866</td>
                            </tr>
                            <tr>
                                <td scope="row">2</td>
                                <td>Standard</td>
                                <td>₹83,664</td>
                                <td class="text-blue">₹ 3,932</td>
                            </tr>
                            <tr>
                                <td scope="row">3</td>
                                <td>Standard</td>
                                <td>₹84,150</td>
                                <td class="text-blue">₹ 3,978</td>
                            </tr>
                            <tr>
                                <td scope="row">4</td>
                                <td>Standard</td>
                                <td>₹84,150</td>
                                <td class="text-blue">₹ 3,978</td>
                            </tr>
                            <tr>
                                <td scope="row">5</td>
                                <td>Standard</td>
                                <td>₹84,150</td>
                                <td class="text-blue">₹ 3,978</td>
                            </tr>
                            <tr>
                                <td scope="row">6</td>
                                <td>Standard</td>
                                <td>₹84,150</td>
                                <td class="text-blue">₹ 3,978</td>
                            </tr>
                            <tr>
                                <td scope="row">7</td>
                                <td>Standard</td>
                                <td>₹84,150</td>
                                <td class="text-blue">₹ 3,978</td>
                            </tr>
                            <tr>
                                <td scope="row">8</td>
                                <td>Standard</td>
                                <td>₹84,150</td>
                                <td class="text-blue">₹ 3,978</td>
                            </tr>
                            <tr>
                                <td scope="row">9</td>
                                <td>Standard</td>
                                <td>₹84,150</td>
                                <td class="text-blue">₹ 3,978</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
                <br />
                <button class="btn btn-warning h-back float-right" onClick="window.history.back();">&laquo Back</button>
            </div>  
        </div>
    </div>

    <!-- Table Scrollable Style -->
    <style>
        .my-custom-scrollbar {
        position: relative;
        height: 20rem;
        overflow: auto;
        }
        .table-wrapper-scroll-y {
        display: block;
        }
    </style>

    <!-- Fullpage script -->
    <script type="text/javascript">
        var myFullpage = new fullpage('#fullpage',{
            //sectionsColor:['#f2f2f2','#4BBFC3','#EEEEEE','whitesmoke','#ccddff']
            });

    </script>

    


</body>
</head>