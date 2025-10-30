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
                background-image: url(images/13.jpg);
                background-repeat: no-repeat;
                background-position: center;
                background-size:  contain;
        }

    </style>
</head>

<!--
Author: Vijay Adithya B K (vijayadithyabk@gmail.com)
claimInsurance.php (c) 2021
Desc: Hard Coded
Created:  Mon Jan 04 2021 21:31:22 GMT+0530 (India Standard Time)
Modified: Mon Jan 04 2021 21:31:22 GMT+0530 (India Standard Time)-->

<body>

    <!-- Header - Fixed Navbar -->
    <header>
        <?php   include('includes/header.php');   ?>
    </header>


    <div id="fullpage">
        
        <div class="section" id="section0">
            <section class="py-5">
                <div class="container">
                    <div class="dropdown-header float-right" style="margin-top: 40px; margin-right: 6rem;">
                        <select class="select" onChange="setForm(this.value)" style="font-size: 1.1rem;">
                            <option value="lifeinsuranceForm">Life Insurance</option>
                            <option value="carinsuranceForm">Car Insurance</option>
                            <option value="bikeinsuranceForm">Bike Insurance</option>
                        </select>
                    </div>
                    <h1 class="display-1 fw-normal bg-light-blur">Claim your insurance.</h1>
                    
                    <div class="row">
                        <div class="col-md-18">

                            <!-- Life Insurance Document Checklist -->
                            <div id="lifeinsuranceDocuments">
                                <div class="card float-right col-sm-4">
                                    <div class="card-body">
                                        <h5 class="card-title">Documents Checklist</h5>
                                        <p class="card-text">Here’s an exhaustive list of documents you may need to submit to make a claim. You may need only a few or all of them based on your situation.</p>
                                        <ul class="list-group list-group-flush">
                                            <li class="list-group-item list-group-item-dull"><i class="fas fa-check text-blue"></i> Death certificate</li>
                                            <li class="list-group-item list-group-item-dull"><i class="fas fa-check text-blue"></i> Nominee ID proof</li>
                                            <li class="list-group-item list-group-item-dull"><i class="fas fa-check text-blue"></i> Insured age proof</li>
                                            <li class="list-group-item list-group-item-dull"><i class="fas fa-check text-blue"></i> Medical certificate as proof of cause of death</li>
                                            <li class="list-group-item list-group-item-dull"><i class="fas fa-check text-blue"></i> Police FIR & Post-mortem report for un-natural death</li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                            <!-- END: Life Insurance Document Checklist -->
                            
                            <!-- Car Insurance Document Checklist -->
                            <div id="carinsuranceDocuments" style="display: none">
                                <div class="card float-right col-sm-4">
                                    <div class="card-body">
                                        <h5 class="card-title">Documents Checklist</h5>
                                        <p class="card-text">Here’s an exhaustive list of documents you may need to submit to make a claim. You may need only a few or all of them based on your situation.</p>
                                        <ul class="list-group list-group-flush">
                                            <li class="list-group-item list-group-item-dull"><i class="fas fa-check text-blue"></i> Duly filled and signed claim form</li>
                                            <li class="list-group-item list-group-item-dull"><i class="fas fa-check text-blue"></i> KYC</li>
                                            <li class="list-group-item list-group-item-dull"><i class="fas fa-check text-blue"></i> Copy of insurance policy</li>
                                            <li class="list-group-item list-group-item-dull"><i class="fas fa-check text-blue"></i> Copy of vehicle RC</li>
                                            <li class="list-group-item list-group-item-dull"><i class="fas fa-check text-blue"></i> License copy of the driver driving the vehicle at the time of the accident</li>
                                            <li class="list-group-item list-group-item-dull"><i class="fas fa-check text-blue"></i> Pan Card & Aadhar copy of the driver</li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                            <!-- END: Car Insurance Document Checklist -->
                            
                            <!-- Bike Insurance Document Checklist -->
                            <div id="bikeinsuranceDocuments" style="display: none">
                                <div class="card float-right col-sm-4">
                                    <div class="card-body">
                                        <h5 class="card-title">Documents Checklist</h5>
                                        <p class="card-text">Here’s an exhaustive list of documents you may need to submit to make a claim. You may need only a few or all of them based on your situation.</p>
                                        <ul class="list-group list-group-flush">
                                            <li class="list-group-item list-group-item-dull"><i class="fas fa-check text-blue"></i> Vehicle Registration Certificate (RC)</li>
                                            <li class="list-group-item list-group-item-dull"><i class="fas fa-check text-blue"></i> Driving License</li>
                                            <li class="list-group-item list-group-item-dull"><i class="fas fa-check text-blue"></i> Policy document</li>
                                            <li class="list-group-item list-group-item-dull"><i class="fas fa-check text-blue"></i> Original repair bill</li>
                                            <li class="list-group-item list-group-item-dull"><i class="fas fa-check text-blue"></i> Cash receipt for reimbursement</li>
                                            <li class="list-group-item list-group-item-dull"><i class="fas fa-check text-blue"></i> FIR for accidental damage/ theft</li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                            <!-- END: Car Insurance Document Checklist -->

                            <h3 class="text-warning">Enter the details of the insurance you want to claim.</h3>

                            <?php

                            if (isset($_POST['submit'])){
                                //If form submitted, insert values into the database.
                                if  ($_POST['submit']   ==  'lifeSubmit')   {
                                    $lifePolicyNumber = stripslashes($_POST['lifePolicyNumber']);    //removes backslashes.
                                    $lifePolicyNumber = mysqli_real_escape_string($con,$lifePolicyNumber);  //escapes special characters in a string.
                                    $lifeDob = stripslashes($_REQUEST['lifeDob']);
                                    $lifeDob = mysqli_real_escape_string($con,$lifeDob);
                                    $lifeDeathPlace = stripslashes($_REQUEST['lifeDeathPlace']);
                                    $lifeDeathPlace = mysqli_real_escape_string($con,$lifeDeathPlace);
                                    $lifeDeathCause = stripslashes($_REQUEST['lifeDeathCause']);
                                    $lifeDeathCause = mysqli_real_escape_string($con,$lifeDeathCause);
                                    $lifeDocUrl = stripslashes($_REQUEST['lifeDocUrl']);
                                    $lifeDocUrl = mysqli_real_escape_string($con,$lifeDocUrl);

                                    $query = "INSERT into `claimlife` (policyno, username, dob, deathplace, deathcause, url) VALUES ('$lifePolicyNumber', '$username', '$lifeDob', '$lifeDeathPlace', '$lifeDeathCause', '$lifeDocUrl')";
                                    $result = mysqli_query($con,$query);   
                                }
                                //If car claim form submitted, insert values into the database.
                                else if($_POST['submit']  ==  'carSubmit')    {
                                    $carPolicyNumber = stripslashes($_POST['carPolicyNumber']);    //removes backslashes.
                                    $carPolicyNumber = mysqli_real_escape_string($con,$carPolicyNumber);  //escapes special characters in a string.
                                    $carRc = stripslashes($_REQUEST['carRc']);
                                    $carRc = mysqli_real_escape_string($con,$carRc);
                                    $dateofAccident = stripslashes($_REQUEST['dateofAccident']);
                                    $dateofAccident = mysqli_real_escape_string($con,$dateofAccident);
                                    $driverinAccident = stripslashes($_REQUEST['driverinAccident']);
                                    $driverinAccident = mysqli_real_escape_string($con,$driverinAccident);
                                    $accidentBrief = stripslashes($_REQUEST['accidentBrief']);
                                    $accidentBrief = mysqli_real_escape_string($con,$accidentBrief);
                                    $carDocUrl = stripslashes($_REQUEST['carDocUrl']);
                                    $carDocUrl = mysqli_real_escape_string($con,$carDocUrl);

                                    $query = "INSERT into `claimcar` (policyno, rc, date, dl, brief, url) VALUES ('$carPolicyNumber', '$carRc', '$dateofAccident', '$driverinAccident', '$accidentBrief', '$carDocUrl')";
                                    $result = mysqli_query($con,$query);
                                    
                                }
                                //If bike claim form submitted, insert values into the database.
                                else if($_POST['submit']  ==  'bikeSubmit')    {
                                    $bikePolicyNumber = stripslashes($_POST['bikePolicyNumber']);    //removes backslashes.
                                    $bikePolicyNumber = mysqli_real_escape_string($con,$bikePolicyNumber);  //escapes special characters in a string.
                                    $bikeRc = stripslashes($_REQUEST['bikeRc']);
                                    $bikeRc = mysqli_real_escape_string($con,$bikeRc);
                                    $dateofAccident = stripslashes($_REQUEST['dateofAccident']);
                                    $dateofAccident = mysqli_real_escape_string($con,$dateofAccident);
                                    $riderinAccident = stripslashes($_REQUEST['riderinAccident']);
                                    $riderinAccident = mysqli_real_escape_string($con,$riderinAccident);
                                    $accidentBrief = stripslashes($_REQUEST['accidentBrief']);
                                    $accidentBrief = mysqli_real_escape_string($con,$accidentBrief);
                                    $bikeDocUrl = stripslashes($_REQUEST['bikeDocUrl']);
                                    $bikeDocUrl = mysqli_real_escape_string($con,$bikeDocUrl);

                                    $query = "INSERT into `claimbike` (policyno, rc, date, dl, brief, url) VALUES ('$bikePolicyNumber', '$bikeRc', '$dateofAccident', '$riderinAccident', '$accidentBrief', '$bikeDocUrl')";
                                    $result = mysqli_query($con,$query);
                                    
                                }
                            }
                            

                                
                            ?>

                            <!-- Life Insurance Details Form -->
                            <div id="lifeinsuranceForm">
                                <form role="form" method="post" class="needs-validation">
                                    <div class="row" style="padding: 2px">
                                        <label for="lifeUsername" class="col-sm-3 col-form-label">Name of Policyholder</label>
                                        <div class="col-sm-5">
                                            <input type="text" class="form-control" id="lifeUsername" name="lifeUsername" value="<?php echo $username ?>" disabled>
                                        </div>
                                    </div>
                                    <div class="row" style="padding: 2px">
                                        <label for="lifePolicyNumber" class="col-sm-3 col-form-label">Policy Number</label>
                                        <div class="col-sm-5">
                                            <input type="text" class="form-control" id="lifePolicyNumber" name="lifePolicyNumber" aria-describedby="policynumberHelp" required>
                                            <div id="policynumberHelp" class="form-text bg-light-blur">We need this to identify your insurance policy.</div>
                                        </div>
                                    </div>
                                    <div class="row" style="padding: 2px">
                                        <label for="lifeDob" class="col-sm-3 col-form-label">DOB of Policyholder</label>
                                        <div class="col-sm-5">
                                            <input type="date" class="form-control" id="lifeDob" name="lifeDob" required>
                                        </div>
                                    </div>
                                    <div class="row" style="padding: 2px">
                                        <label for="validationplaceofDeath" class="col-sm-3 col-form-label">Place of Death</label>
                                        <div class="col-sm-5">
                                            <input type="text" class="form-control" id="lifeDeathPlace" name="lifeDeathPlace" required>
                                        </div>
                                        <div class="invalid-feedback">
                                            Please provide a valid location.
                                        </div>
                                    </div>
                                    <div class="row" style="padding: 2px">
                                        <label for="lifeDeathCause" class="col-sm-3 col-form-label">Cause of Death</label>
                                        <div class="col-sm-5">
                                            <input type="text" class="form-control" id="lifeDeathCause" name="lifeDeathCause" required>
                                        </div>
                                        <div class="invalid-feedback">
                                            Please provide a valid cause.
                                        </div>
                                    </div>
                                    <div class="row" style="padding: 2px">
                                        <label class="col-form-label bg-light-blur">Please upload the required documents to a cloud storage.</label>
                                        <input placeholder="Share your uploaded documents link." class="form-control btn-outline-warning" name="lifeDocUrl" style="width: 65.6%" type="url" required>
                                        <div class="invalid-feedback">
                                            Please provide a upload the required documents.
                                        </div>
                                    </div>
                                    <div class="row" style="padding: 5px">
                                        <button class="form-control btn-blur" type="submit" value="lifeSubmit" name="submit" style="width: 10rem; margin-left: 20rem;">Submit</button>
                                    </div>
                                </form>
                            </div>
                            <!-- END: Life Insurance Details Form -->


                            <!-- Car Insurance Details Form -->
                            <div id="carinsuranceForm" style="display: none">
                                <form role="form" method="post" class="needs-validation">
                                    <div class="row" style="padding: 2px">
                                        <label for="carpolicyNumber" class="col-sm-3 col-form-label">Car Policy Number</label>
                                        <div class="col-sm-5">
                                            <input type="text" class="form-control" id="carPolicyNumber" name="carPolicyNumber" aria-describedby="policynumberHelp" required>
                                            <div id="policynumberHelp" class="form-text bg-light-blur">We need this to identify your insurance policy.</div>
                                        </div>
                                    </div>
                                    <div class="row" style="padding: 2px">
                                        <label for="carRc" class="col-sm-3 col-form-label">Car RC</label>
                                        <div class="col-sm-5">
                                            <input type="text" class="form-control" id="carRc" name="carRc" required>
                                        </div>
                                    </div>
                                    <div class="row" style="padding: 2px">
                                        <label for="dateofAccident" class="col-sm-3 col-form-label">Date of Accident</label>
                                        <div class="col-sm-5">
                                            <input type="date" class="form-control" id="dateofAccident" name="dateofAccident" required>
                                        </div>
                                    </div>
                                    <div class="row" style="padding: 2px">
                                        <label for="driverinAccident" class="col-sm-3 col-form-label">Driver's DL during Accident</label>
                                        <div class="col-sm-5">
                                            <input type="text" class="form-control" id="driverinAccident" name="driverinAccident" required>
                                        </div>
                                    </div>
                                    <div class="row" style="padding: 2px">
                                        <label for="accidentBrief" class="col-sm-3 col-form-label">Brief about the Accident</label>
                                        <div class="col-sm-5">
                                            <input type="text" class="form-control" id="accidentBrief" name="accidentBrief" required>
                                        </div>
                                    </div>
                                    <div class="row" style="padding: 2px">
                                        <label class="col-form-label bg-light-blur">Please upload the required documents to a cloud storage.</label>
                                        <input placeholder="Share your uploaded documents link." class="form-control btn-outline-warning" name="carDocUrl" style="width: 65.6%" type="url" required>
                                    </div>
                                    <div class="row" style="padding: 5px">
                                        <button class="form-control btn-blur" type="submit" value="carSubmit" name="submit" style="width: 10rem; margin-left: 20rem;">Submit</button>
                                    </div>
                                </form>
                            </div>
                            <!-- END: Car Insurance Details Form -->

                            <!-- Bike Insurance Details Form -->
                            <div id="bikeinsuranceForm" style="display: none">
                                <form method="post" class="needs-validation">
                                    <div class="row" style="padding: 2px">
                                        <label for="bikePolicyNumber" class="col-sm-3 col-form-label">Bike Policy Number</label>
                                        <div class="col-sm-5">
                                            <input type="text" class="form-control" id="bikePolicyNumber" name="bikePolicyNumber" aria-describedby="policynumberHelp" required>
                                            <div id="policynumberHelp" class="form-text bg-light-blur">We need this to identify your insurance policy.</div>
                                        </div>
                                    </div>
                                    <div class="row" style="padding: 2px">
                                        <label for="bikeRc" class="col-sm-3 col-form-label">Bike RC</label>
                                        <div class="col-sm-5">
                                            <input type="text" class="form-control" id="bikeRc" name="bikeRc" required>
                                        </div>
                                    </div>
                                    <div class="row" style="padding: 2px">
                                        <label for="dateofAccident" class="col-sm-3 col-form-label">Date of Accident</label>
                                        <div class="col-sm-5">
                                            <input type="date" class="form-control" id="dateofAccident" name="dateofAccident" required>
                                        </div>
                                    </div>
                                    <div class="row" style="padding: 2px">
                                        <label for="riderinAccident" class="col-sm-3 col-form-label">Rider's DL during Accident</label>
                                        <div class="col-sm-5">
                                            <input type="text" class="form-control" id="riderinAccident" name="riderinAccident" required>
                                        </div>
                                    </div>
                                    <div class="row" style="padding: 2px">
                                        <label for="accidentBrief" class="col-sm-3 col-form-label">Brief about the Accident</label>
                                        <div class="col-sm-5">
                                            <input type="text" class="form-control" id="accidentBrief" name="accidentBrief" required>
                                        </div>
                                    </div>
                                    <div class="row" style="padding: 2px">
                                        <label class="col-form-label bg-light-blur">Please upload the required documents to a cloud storage.</label>
                                        <input placeholder="Share your uploaded documents link." class="form-control btn-outline-warning" name="bikeDocUrl" style="width: 65.6%" type="url" required>
                                    </div>
                                    <div class="row" style="padding: 5px">
                                        <button class="form-control btn-blur" type="submit" value="bikeSubmit" name="submit" style="width: 10rem; margin-left: 21rem;">Submit</button>
                                    </div>
                                </form>
                            </div>
                            <!-- END: Bike Insurance Details Form -->

                        </div>
                    </div>
                </div>
            </section>
        </div>
    </div>

    <script type="text/javascript">

        // Fullpage Script
        // var myFullpage = new fullpage('#fullpage',{
        //     sectionsColor:['#f2f2f2','#4BBFC3','#EEEEEE','whitesmoke','#ccddff']
        // });

        // Form Validation Script
        (function () {
            'use strict'
            // Fetch all the forms we want to apply custom Bootstrap validation styles to
            var forms = document.querySelectorAll('.needs-validation')
            // Loop over them and prevent submission
            Array.prototype.slice.call(forms)
                .forEach(function (form) {
                form.addEventListener('submit', function (event) {
                    if (!form.checkValidity()) {
                    event.preventDefault()
                    event.stopPropagation()
                    }

                    form.classList.add('was-validated')
                }, false)
                })
        })()

        // Form Change Script
        function setForm(value) {
            if(value == 'lifeinsuranceForm'){
                        document.getElementById('lifeinsuranceForm').style='display:block;';
                        document.getElementById('carinsuranceForm').style='display:none;';
                        document.getElementById('bikeinsuranceForm').style='display:none;';

                        document.getElementById('lifeinsuranceDocuments').style='display:block;';
                        document.getElementById('carinsuranceDocuments').style='display:none;';
                        document.getElementById('bikeinsuranceDocuments').style='display:none;';
                    }
                    else if(value == 'carinsuranceForm'){
                        document.getElementById('carinsuranceForm').style = 'display:block;';
                        document.getElementById('lifeinsuranceForm').style = 'display:none;';
                        document.getElementById('bikeinsuranceForm').style = 'display:none;';

                        document.getElementById('carinsuranceDocuments').style='display:block;';
                        document.getElementById('lifeinsuranceDocuments').style='display:none;';
                        document.getElementById('bikeinsuranceDocuments').style='display:none;';
                    }
                    else {
                        document.getElementById('bikeinsuranceForm').style = 'display:block;';
                        document.getElementById('lifeinsuranceForm').style = 'display:none;';
                        document.getElementById('carinsuranceForm').style = 'display:none;';
                        
                        document.getElementById('bikeinsuranceDocuments').style='display:block;';
                        document.getElementById('lifeinsuranceDocuments').style='display:none;';
                        document.getElementById('carinsuranceDocuments').style='display:none;';
                    }
        }
    </script>

</body>

</html>