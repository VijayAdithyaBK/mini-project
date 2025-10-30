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
$email = $_SESSION['email'];
// END: Retrieve other details of current user

error_reporting(0);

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
                background-image: url(images/4.jpg);
                background-repeat: no-repeat;
                background-position: center;
                background-size:  contain;
        }
        #why-us-section   {
                background-image: url(images/5.jpg);
                background-repeat: no-repeat;
                background-position: center;
                background-size:  45rem 30rem;
        }
        #contact-us-section   {
                background-image: url(images/6.jpg);
                background-repeat: no-repeat;
                background-position: center;
                background-size:  45rem 35rem;
        }

    </style>

</head>

<!--
Author: Vijay Adithya B K (vijayadithyabk@gmail.com)
index.php (c) 2021
Desc: Hard Coded
Created:  Mon Jan 04 2021 21:31:36 GMT+0530 (India Standard Time)
Modified: Mon Jan 04 2021 21:31:36 GMT+0530 (India Standard Time)-->

<body>

    <!-- Header - Fixed Navbar -->
    <header>
        <?php   include('includes/header.php');   ?>
    </header>


    <div id="fullpage">
        <!-- section0 -->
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
                                <!-- Description -->
                                <h4 class="white-text bg-blur my-4">One destination to a safe future.</h4>
                                <button type="button" class="btn btn-black" onClick="location.href='#why-us-section'">Read more<i class="fa fa-book ml-2"></i></button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!--/.Mask-->
        </div>
        <!-- END: section0 -->

        <!-- why-us-section -->
        <div class="section" id="why-us-section">
            <!-- Section: why-us -->
            <section id="why-us" class="text-center">
                <!-- Heading -->
                <h2 class="mb-5 font-weight-bold">Why Us?</h2>
                <!--Grid row-->
                <div class="row d-flex justify-content-center mb-4">
                    <!--Grid column-->
                    <div class="col-md-8">
                        <!-- Description -->
                        <p class="grey-text">We provide the best insurance perfect for you.<br />It's even more easier to claim your insurance.<br />All just under your fingertips.</p>

                    </div>
                    <!--Grid column-->
                </div>
                <!--Grid row-->

                <!--Grid row-->
                <div class="row">
                    <!--Grid column-->
                    <div class="col-md-4 mb-5">
                        <i class="fa fa-camera-retro fa-4x text-success"></i>
                        <h4 class="my-4 fw-bold">Experience</h4>
                        <p class="bg-light-blur">Within a simple laid layout one can easily choose from the various insurance policies available. You can navigate and easily request to claim their insurance.</p>
                    </div>
                    <!--Grid column-->

                    <!--Grid column-->
                    <div class="col-md-4 mb-1">
                        <i class="fa fa-heart fa-4x text-red"></i>
                        <h4 class="my-4 fw-bold">24/7</h4>
                        <p class="bg-light-blur">Be informed with live updates regarding all your insurance and claims.</p>
                    </div>
                    <!--Grid column-->

                    <!--Grid column-->
                    <div class="col-md-4 mb-1">
                        <i class="fas fa-user-shield fa-4x text-blue"></i>
                        <h4 class="my-4 fw-bold">Trust</h4>
                        <p class="bg-light-blur">We prioritize safety of our clients data and interests, than our own. You are secure.</p>
                    </div>
                    <!--Grid column-->
                </div>
                <!--Grid row-->

            </section>
            <!--Section: Why-us -->
        </div>
        <!-- END: why-us-section -->

        <?php

        //If form submitted, insert values into the database.
        if (isset($_REQUEST['send'])){
            $contact_username = stripslashes($_POST['contact-username']);    //removes backslashes.
            $contact_username = mysqli_real_escape_string($con,$contact_username);  //escapes special characters in a string.
            $contact_email = stripslashes($_REQUEST['contact-email']);
            $contact_email = mysqli_real_escape_string($con,$email);
            $subject = stripslashes($_REQUEST['contact-subject']);
            $subject = mysqli_real_escape_string($con,$subject);
            $message = stripslashes($_REQUEST['contact-message']);
            $message = mysqli_real_escape_string($con,$message);

            $query = "INSERT into `contact` (userid, username, email, subject, message) VALUES ('$userid', '$contact_username', '$contact_email', '$subject', '$message')";
            $result = mysqli_query($con,$query);

        }

        ?>
        
        <!-- Contact Us Section -->
        <div class="section" id="contact-us-section">
            <!-- Section: Contact -->
            <section id="contact" class="py-5">
                <div class="container">
                    <!-- Section heading -->
                    <h2 class="h1-responsive font-weight-bold text-center mb-5">Contact us</h2>
                    <!-- Section description -->
                    <p class="text-center w-responsive mx-auto mb-5 bg-blur">Still have some questions unanswered? Get in touch with us :)</p>
                    <!-- Grid row -->
                    <div class="row">
                        <!-- Grid column -->
                        <div class="col-md-9 mb-md-0 mb-5">
                            <form role="form" method="post" action="index.php">
                                <!-- Grid row -->
                                <div class="row pb-3">
                                    <!-- Grid column -->
                                    <div class="col-md-6">
                                        <div class="md-form mb-0">
                                        <input type="text" id="contact-name" class="form-control" name="contact-username" value="<?php echo $username ?>" disabled>
                                        <label for="contact-name" class="">Your name</label>
                                        </div>
                                    </div>
                                    <!-- Grid column -->

                                    <!-- Grid column -->
                                    <div class="col-md-6">
                                        <div class="md-form mb-0">
                                        <input type="text" id="contact-email" class="form-control" name="contact-email" value="<?php echo $email ?>" disabled>
                                        <label for="contact-email" class="">Your email</label>
                                        </div>
                                    </div>
                                    <!-- Grid column -->
                                </div>
                                <!-- Grid row -->

                                <!-- Grid row -->
                                <div class="row pb-3">
                                    <!-- Grid column -->
                                    <div class="col-md-12">
                                        <div class="md-form mb-0">
                                        <input type="text" id="contact-Subject" class="form-control" name="contact-subject" required>
                                        <label for="contact-Subject" class="">Subject</label>
                                        </div>
                                    </div>
                                    <!-- Grid column -->
                                </div>
                                <!-- Grid row -->

                                <!-- Grid row -->
                                <div class="row pb-3">
                                    <!-- Grid column -->
                                    <div class="col-md-12">
                                        <div class="md-form">
                                        <textarea type="text" id="contact-message" class="form-control md-textarea" rows="3" name="contact-message" required></textarea>
                                        <label for="contact-message">Your message</label>
                                        </div>
                                    </div>
                                    <!-- Grid column -->
                                </div>
                                <!-- Grid row -->

                                <div class="text-center text-md-left">
                                    <button type="submit" value="send" name="send" class="btn btn-black">Send</button>
                                </div>
                            </form>

                            
                        </div>
                        <!-- Grid column -->

                        <!-- Grid column -->
                        <div class="col-md-3 text-center">
                            <ul class="list-unstyled mb-0">
                                <li>
                                <i class="fa fa-map-marker fa-2x"></i>
                                <p>Bengaluru, Karnataka, India</p>
                                </li>
                                <li>
                                <i class="fa fa-phone fa-2x mt-4"></i>
                                <p>+91 9986135582</p>
                                </li>
                                <li>
                                <i class="fa fa-envelope fa-2x mt-4"></i>
                                <p class="mb-0">mail2vabk@example.com</p>
                                </li>
                            </ul>
                        </div>
                        <!-- Grid column -->
                    </div>
                    <!-- Grid row -->
                </div>
            </section>
            <!-- Section: contact -->
        </div>
        <!-- END: Contact Us Section -->

    <!-- Fullpage script -->
    <script type="text/javascript">
        var myFullpage = new fullpage('#fullpage',{
            //sectionsColor:['#f2f2f2','#4BBFC3','#EEEEEE','whitesmoke','#ccddff']
            });
    </script>

<!-- Login -->

</body>
</html>