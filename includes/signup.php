<?php

	// Connect database
	require('config.php');
	session_start();
?>


<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewprot" content="width=device-width,initial-scale=1,maximum-scale=1,user-scalable=no">
    <meta http-equiv="X-UA-Compatible" content="IE=edge,chrome=1">
    <meta name="HandheldFriendly" content="true">

    <link rel="stylesheet" type="text/css" href="../assets/css/style.css">

    <link rel="stylesheet" type="text/css" href="../assets/fontawesome-free-5.13.0-web/css/all.css">
    <!-- Bootstrap CSS -->
    <link rel="stylesheet" type="text/css" href="../assets/bootstrap-5.0.0-alpha3-dist/css/bootstrap.css">

    <!-- Bootstrap JS -->
    <script type="text/javascript" src="../assets/bootstrap-5.0.0-alpha3-dist/js/bootstrap.js"></script>

    <!-- Fullpage CSS -->
    <link rel="stylesheet" type="text/css" href="assets/css/fullpage.css">

    <!-- Fullpage JS -->
    <script type="text/javascript" src="assets/js/vendors/scrolloverflow.min.js"></script>
	<script type="text/javascript" src="assets/js/fullpage.js"></script>
	
    <style>
        
        body  {
                background-image: url(../images/14.jpg);
				background-repeat: no-repeat;
				padding-top: 7rem;
                background-position: left fixed;
                background-size:  35rem 35rem;
        }

    </style>
</head>

<!--
Author: Vijay Adithya B K (vijayadithyabk@gmail.com)
signup.php (c) 2021
Desc: Hard Coded
Created:  Mon Jan 04 2021 21:33:14 GMT+0530 (India Standard Time)
Modified: Mon Jan 04 2021 21:33:14 GMT+0530 (India Standard Time)-->

<body>

	<div id="fullpage">
        <div class="section" id="section0">
            <section class="text-center py-5">

				<div class="container w-50">
					<div class="card text-center mt-3 mb-3">
						<div class="card-header">
							<ul class="nav nav-tabs nav-justified card-header-tabs" role="tablist">
								<li class="nav-item">
									<a class="nav-link active" id="signin-tab" data-toggle="tab" href="#signin" role="tab" aria-controls="signin" aria-selected="true">Sign In</a>
								</li>
								<li class="nav-item">
									<a class="nav-link" id="signup-tab" data-toggle="tab" href="#signup" role="tab" aria-controls="signup" aria-selected="false">Sign Up</a>
								</li>
							</ul>
						</div>
						<div class="tab-content p-3">


							<?php

							//If form submitted, insert values into the database.
							if (isset($_POST['submit'])){
								if ($_POST['submit']	==	'signin'){
									$email = stripslashes($_REQUEST['email']);    //removes backslashes
									$email = mysqli_real_escape_string($con,$email);  //escapes special characters in a string
									$password = stripslashes($_REQUEST['password']);
									$password = mysqli_real_escape_string($con,$password);
									$query = "SELECT * FROM `users` WHERE email='$email' and password='".md5($password)."'";  //Checking if user existing in database or not
									$result = mysqli_query($con,$query) or die(mysql_error());
									$rows = mysqli_num_rows($result);
									if($rows==1){
										$_SESSION['email'] = $email;
										header("Location:../index.php");
									}
									else{
										echo "<div class='alert alert-danger'>
										<br />
										<h5 class='text-white fst-italic'>Invalid Credentials.</h5>
										<br/>
										<h6>Please check your credentials before logging in<br/ ><br /><a class='btn btn-outline-primary' href='signup.php'>Login</a></h6>
										</div>";
										exit();
									}	
								}
								else if($_POST['submit']	==	'register'){
								
									$username = stripslashes($_REQUEST['username']);    //removes backslashes.
									$username = mysqli_real_escape_string($con,$username);  //escapes special characters in a string.
									$email = stripslashes($_REQUEST['email']);
									$email = mysqli_real_escape_string($con,$email);
									$password = stripslashes($_REQUEST['password']);
									$password = mysqli_real_escape_string($con,$password);
									$userid = rand();
									
									$query = "INSERT into `users` (userid, username, email, password) VALUES ('$userid', '$username', '$email', '".md5($password)."')";
									$result = mysqli_query($con,$query);
									if($result){
										header("Location:../index.php");
									}
								}
							}
							

							?>

							<!-- Sign In Form -->
							<div class="tab-pane fade show active" id="signin" role="tabpanel" aria-labelledby="signin-tab">
								<form role="form" method="post" action="signup.php">
									<br />
									<div class="form-group row form-outline mb-4">
										<label class="col-sm-2 col-form-label" for="email">Email</label>
										<div class="col-sm-10">
											<input type="text" name="email" id="email" class="form-control" required />
										</div>
									</div>
									<div class="form-group row form-outline mb-4">
										<label class="col-sm-2 col-form-label" for="password">Password</label>
										<div class="col-sm-10">
											<input type="password" name="password" id="password" class="form-control" required />
										</div>
									</div>
									

									<button type="submit" name="submit" value="signin" class="btn btn-primary btn-block mb-4">Sign In</button>
								</form>
							</div>
							<!-- END: Sign In Form -->

							

							<!-- Sign Up Form -->
							<div class="tab-pane fade" id="signup" role="tabpanel" aria-labelledby="signup-tab">
								<form role="form" method="post" action="signup.php">
									<br />
									<div class="form-group row form-outline mb-4">
										<label class="col-sm-2 col-form-label" for="name">Name</label>
										<div class="col-sm-10">
											<input type="text" id="name" name="username" class="form-control" required />
										</div>
									</div>
									<div class="form-group row form-outline mb-4">
										<label class="col-sm-2 col-form-label" for="email">Email</label>
										<div class="col-sm-10">
											<input type="email" id="email" name="email" class="form-control" required />
										</div>
									</div>
									<div class="form-group row form-outline mb-4">
										<label class="col-sm-2 col-form-label" for="password">Password</label>
										<div class="col-sm-10">
											<input type="password" id="password" name="password" class="form-control" required />
										</div>
									</div>
									

									<button type="submit" value="register" name="submit" class="btn btn-primary btn-block mb-4">Sign Up</button>
								</form>
							</div>
							<!-- END: Sign Up Form -->

							

						</div>
					</div>
				</div>

			</section>
		</div>
	</div>
	
</body>
</html>