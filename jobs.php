<?php
// Include the database connection
require_once 'db_connect.php'; // Assuming connect.php is in the same folder

// Fetch job requirements from the database
$sql = "SELECT * FROM tbl_requirement ORDER BY Id DESC";
$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html lang="zxx" class="no-js">
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <link rel="shortcut icon" type="img/png" href="img/fevicon.png">
    <meta name="author" content="codepixer">
    <meta name="description" content="">
    <meta name="keywords" content="">
    <title>Shul Ventures Pvt.Ltd.</title>
    <link href="https://fonts.googleapis.com/css?family=Poppins:100,200,400,300,500,600,700" rel="stylesheet">
    <link rel="stylesheet" href="css/linearicons.css">
    <link rel="stylesheet" href="css/font-awesome.min.css">
    <link rel="stylesheet" href="css/bootstrap.css">
    <link rel="stylesheet" href="css/magnific-popup.css">
    <link rel="stylesheet" href="css/nice-select.css">  
    <link rel="stylesheet" href="css/hexagons.min.css">                         
    <link rel="stylesheet" href="css/animate.min.css">
    <link rel="stylesheet" href="css/owl.carousel.css">
    <link rel="stylesheet" href="css/main.css">
    <script src="js/tabs.js" type="text/javascript"></script>
    <style>

        /* Main job cards container */
/*.row {*/
/*    display: flex;*/
/*    flex-wrap: wrap;*/
/*    justify-content: space-between;*/
    margin: 0 -15px; /* Ensure proper spacing between columns */
/*}*/

/* Individual job card styling */
.job-card {
    background-color: #f9f9f9;            /* Light grey background color */
    border: 1px solid #ddd;               /* Black border around the job card */
    border-radius: 10px;                  /* Rounded corners for the box */
    box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1); /* Soft shadow for depth */
    overflow: hidden;                     /* Ensure content stays within the box */
    transition: transform 0.3s ease, box-shadow 0.3s ease;
    padding: 20px;       
}

/* Ensure border is visible around job cards */
.job-card {
    border: 2px solid #333;               /* Set border color to dark for visibility */
    box-sizing: border-box;                /* Ensures padding does not affect the box model */
}

/* Hover effect for job card */
.job-card:hover {
    transform: translateY(-10px);
    box-shadow: 0 6px 20px rgba(0, 0, 0, 0.2);
}

/* Job card body styling */
.job-card-body {
    padding: 20px;
    font-family: 'Arial', sans-serif;
}

.job-card-body p {
    margin: 10px 0;
    font-size: 16px;
    line-height: 1.5;
    color: #555;
}

.job-card-body p strong {
    color: #333;
}
/* Styling for the job profile text with blue font color */
.job-profile {
   
    color: #0056b3;             /* Blue font color */
    font-size: 18px;              /* Slightly larger font size */
    font-weight: bold;            /* Bold text */
    padding: 10px;                /* Add padding for spacing */
    border-radius: 5px;           /* Rounded corners for the background */
    margin-bottom: 10px;          /* Space below the job profile */
}

/* Optional hover effect for the job profile */
.job-profile:hover {
    background-color: #13c18f;    /* Darker shade on hover */
    cursor: pointer;              /* Pointer cursor on hover */
    color: #0056b3;                /* Darker blue on hover */
}



/* Responsive styling */
/*@media (max-width: 1200px) {
    .col-lg-4 {
        flex: 0 0 48%;
    }
}

@media (max-width: 768px) {
    .col-md-6 {
        flex: 0 0 48%;
    }
}

@media (max-width: 576px) {
    .col-12 {
        flex: 0 0 100%;
    }
}
*/



        /* Modal Styling */
.modal {
    display: none;
    position: fixed;
    z-index: 1;
    left: 0;
    top: 0;
    width: 100%;
    height: 100%;
    background-color: rgba(0, 0, 0, 0.4);
    padding-top: 60px;
}

/* Modal Content Styling */
.modal-content {
    background-color: #fff;
    margin: 5% auto;
    padding: 20px;
    border: 1px solid #888;
    width: 60%;
    max-width: 800px;
    border-radius: 10px;
    box-shadow: 0 5px 15px rgba(0, 0, 0, 0.2);
}

/* Title of Modal */
h2 {
    font-size: 35px;
    color: #00cc00;
    margin-bottom: 30px;
    text-align: center;
}

/* Form Group Styling */
.form-group {
    display: flex;
    flex-direction: column;
    margin-bottom: 15px;
}

.form-group label {
    font-size: 16px;
    margin-bottom: 5px;
    color: #333;
}

.form-group input,
.form-group select,
.form-group textarea {
    padding: 12px;
    border-radius: 8px;
    border: 1px solid #ddd;
    font-size: 16px;
    color: #333;
}

/* Qualification Table Styling */
.qualification-table {
    width: 100%;
    border-collapse: collapse;
    margin-bottom: 20px;
}

.qualification-table th, .qualification-table td {
    padding: 12px;
    border: 1px solid #ddd;
    text-align: center;
}

/* Mobile-friendly: Stack table cells into rows on smaller screens */
@media (max-width: 768px) {
    .qualification-table th, .qualification-table td {
        display: block;
        width: 100%;
        text-align: left;
        padding: 10px 0;
    }
    .qualification-table tr {
        display: block;
        margin-bottom: 15px;
    }
    .qualification-table td {
        display: flex;
        justify-content: space-between;
    }
    .qualification-table td label {
        width: 40%; /* Ensure labels take less space */
    }
}

/* Ensure that inputs are full-width on smaller screens */
@media (max-width: 576px) {
    .qualification-table input {
        width: 100%;
        box-sizing: border-box;
    }
}


/* Apply button styling */
.job-card-footer {
    padding: 15px;
    text-align: center;
    background-color: #f8f8f8;
    border-top: 1px solid #e0e0e0;
}

.apply-btn {
    display: inline-block;
    padding: 10px 25px;
    background-color: #16e89a;
    color: #fff;
    font-size: 16px;
    font-weight: bold;
    text-decoration: none;
    border-radius: 25px;
    transition: background-color 0.3s ease, transform 0.2s ease;
}

.apply-btn:hover {
    background-color: #16e89a;
    transform: scale(1.05);
}

/* Close Button Styling */
.close {
    color: #aaa;
    font-size: 30px;
    font-weight: bold;
    position: absolute;
    top: 10px;
    right: 20px;
}

.close:hover,
.close:focus {
    color: black;
    text-decoration: none;
    cursor: pointer;
}

    </style>
</head>
<body>
<div class="preloader"></div>
<header id="header">
    <div class="header-top">
        <div class="container">
            <div class="row">
                <div class="col-lg-6 col-sm-6 col-4 header-top-left no-padding">
                    <ul>
                        <li><a href="https://www.facebook.com/Shul-Ventures-Pvt-Ltd-100217108036130/?modal=admin_todo_tour" target="_blank"><i class="fa fa-facebook" title="Facebook"></i></a></li>
                        <li><a href="https://twitter.com/LtdShul" target="_blank"><i class="fa fa-twitter" title="Twitter"></i></a></li>
                        <li><a href="https://www.linkedin.com/company/shul-ventures-pvt-ltd/?viewAsMember=true" target="_blank"><i class="fa fa-linkedin" title="Linkedin"></i></a></li>
                    </ul>
                </div>
                <div class="col-lg-6 col-sm-6 col-8 header-top-right no-padding">
                    <a href="tel:+91-9307376934"><i class="fa fa-phone" title="Contact">   +91 - 9307376934 </i></a>
                    <a href="mailto:career@shulventures.com"><i class="fa fa-envelope" title="Email">  career@shulventures.com</i></a>                  
                </div>
            </div>                              
        </div>
    </div>
    <div class="container main-menu">
        <div class="row align-items-center justify-content-between d-flex">
            <div id="logo">
                <a href="index.html"><img src="img/logo.jpg" alt="" title="" /></a>
            </div>
            <nav id="nav-menu-container">
                <ul class="nav-menu" id="nav">
                    <li class="menu-active"><a href="index.html">Home</a></li>
                    <li><a href="about.html">About</a></li>
                    <li><a href="services.html">Service</a></li>
                    <li><a class="menu active" href="jobs.php">JOBS</a></li>
                    <li><a href="contact.html">Contact</a></li>
                </ul>
            </nav>
        </div>
    </div>
</header>

<h1 class="text-white">About Us</h1>

<section class="home-about-area section-gap aboutus-about" id="about">
    <div class="container">
        <div class="row justify-content-center align-items-center">
            <div class="col-lg-8 col-md-12 home-about-left">
                <h1 class="text-white">About Us</h1>
                <h2 class="section-title">Current Requirements</h2>
                <!--<p>We are having the following requirement for our <b>Associates in Nagpur</b></p>-->

                <!-- Display each job requirement as a card in a 3-column grid -->
                <div class="row">
                    <?php
                    if (mysqli_num_rows($result) > 0) {
                        while ($row = mysqli_fetch_assoc($result)) {
                            echo "<div class='col-lg-4 col-md-6 col-12 mb-4'>";
                            echo "<div class='job-card'>";
                            echo "<div class='job-card-body'>";
                            echo "<p class='job-profile'><strong>Job Profile:</strong> " . $row['job_profile'] . " </p>";
                            echo "<p><strong>Experience:</strong> " . $row['position_level'] . " </p>";
                            echo "<p><strong>Years Of Experience:</strong> " . $row['years_of_experience'] . " </p>";
                            echo "<p><strong>Skills Required:</strong> " . $row['skills_required'] . "</p>";
                            echo "<p><strong>Qualification:</strong> " . $row['education'] . "</p>";
                            echo "</div>";
                            echo "<div class='job-card-footer'>";
                            echo "<a href='javascript:void(0)' class='apply-btn' onclick='openModal(" . $row['Id'] . ")'>Apply Now</a>";
                            echo "</div>";
                            echo "</div>";
                            echo "</div>";
                        }
                    } else {
                        echo "<p>No current job openings available.</p>";
                    }
                    ?>
                </div>

                 

                <p class="contact-info">Interested candidates can send their resume to <b>career@shulventures.com</b> or contact us directly at the given email.</p>
            </div>
        </div>
    </div>  
</section>

<!-- Modal Structure -->
<div id="applyModal" class="modal">
    <div class="modal-content">
        <span class="close" onclick="closeModal()">&times;</span>
        <h2>Job Application Form</h2>
        <form action="apply.php" method="POST">
            <input type="hidden" id="job_id" name="job_id" value="">

            <!-- Basic Information Fields -->
            <div class="form-group">
                <label for="name">Name :</label>
                <input type="text" id="name" name="name" required>
            </div>
            <div class="form-group">
                <label for="email">Email :</label>
                <input type="email" id="email" name="email" required>
            </div>
            <div class="form-group">
                <label for="phone">Phone :</label>
                <input type="text" id="phone" name="phone" required>
            </div>
            <div class="form-group">
                <label for="address">City :</label>
                <input type="text" id="address" name="address">
            </div>
            <div class="form-group">
                <label for="experience">Fresher/Experience :</label>
               <input type="text" id="experience" name="experience" required>
            </div>

           <!-- New Experience Description Field -->
            <div class="form-group">
                <label for="experience_description">Experience Description:</label>
                <textarea class="form-group" id="experience_description" name="experience_description" ></textarea>
            </div>

            <div class="form-group">
                <label for="dob">Date of Birth :</label>
                <input type="date" id="dob" name="dob" required>
            </div>

            <!-- New Fields -->
            <div class="form-group">
                <label for="gender">Gender :</label>
                <select id="gender" name="gender" required>
                    <option value="Male">Male</option>
                    <option value="Female">Female</option>
                </select>
            </div>

            <!-- Qualification Table -->
            <h3>Educational Qualifications :</h3>
            <table class="qualification-table">
                <thead>
                    <tr>
                        <th>Qualification</th>
                        <th>Percentage</th>
                        <th>Year of Passing</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>
                            <label for="ten_th">10th</label>
                            <!--<input type="text" id="ten_th" name="ten_th">-->
                        </td>
                        <td>
                            <input type="text" id="ten_th_percentage" name="ten_th_percentage">
                        </td>
                        <td>
                            <input type="text" id="ten_th_year_of_passing" name="ten_th_year_of_passing">
                        </td>
                    </tr>
                    <tr>
                        <td>
                            <label for="twelve_th">12th</label>
                            <!--<input type="text" id="twelve_th" name="twelve_th">-->
                        </td>
                        <td>
                            <input type="text" id="twelve_th_percentage" name="twelve_th_percentage">
                        </td>
                        <td>
                            <input type="text" id="twelve_th_year_of_passing" name="twelve_th_year_of_passing">
                        </td>
                    </tr>
                    <tr>
                        <td>
                            <label for="graduation">Graduation</label>
                            <input type="text" id="graduation" name="graduation">
                        </td>
                        <td>
                            <input type="text" id="graduation_percentage" name="graduation_percentage">
                        </td>
                        <td>
                            <input type="text" id="graduation_year_of_passing" name="graduation_year_of_passing">
                        </td>
                    </tr>
                    <tr>
                        <td>
                            <label for="post_graduation">Post Graduation</label>
                            <input type="text" id="post_graduation" name="post_graduation">
                        </td>
                        <td>
                            <input type="text" id="post_graduation_percentage" name="post_graduation_percentage">
                        </td>
                        <td>
                            <input type="text" id="post_graduation_year_of_passing" name="post_graduation_year_of_passing">
                        </td>
                    </tr>
                </tbody>
            </table>

            <!-- Skills Field -->
            <div class="form-group">
                <label for="skills">Skills :</label>
                <input type="text" id="skills" name="skills">
            </div>

            <button type="submit" class="apply-btn">Submit</button>
        </form>
    </div>
</div>


<script>
// Function to open the modal and populate the job id
function openModal(jobId) {
    document.getElementById('job_id').value = jobId;
    document.getElementById('applyModal').style.display = "block";
}

// Function to close the modal
function closeModal() {
    document.getElementById('applyModal').style.display = "none";
}


</script>




<button onclick="topFunction()" id="top" title="Go to top">↑</button>
<script>
    var mybutton = document.getElementById("top");

    window.onscroll = function() {scrollFunction()};

    function scrollFunction() {
        if (document.body.scrollTop > 20 || document.documentElement.scrollTop > 20) {
            mybutton.style.display = "block";
        } else {
            mybutton.style.display = "none";
        }
    }

    function topFunction() {
        document.body.scrollTop = 0;
        document.documentElement.scrollTop = 0;
    }
</script>

<style>
    #top {
        display: none;
        position: fixed;
        bottom: 20px;
        right: 30px;
        z-index: 99;
        font-size: 18px;
        border: none;
        outline: none;
        background-color: rgb(220, 53, 69);
        color: white;
        cursor: pointer;
        padding: 15px;
        border-radius: 4px;
    }

    #top:hover {
        background-color: #555;
    }
</style>


<footer class="footer-area section-gap">
    <div class="container">
        <div class="row">
            <div class="col-lg-5 col-md-6 col-sm-6">
                <div class="single-footer-widget">
                    <h6>Our Credentials</h6>
                    <ul class="unordered-list">
                        <p>
                            <b style="color:#F8F8FF">CIN :</b> U74999MH2018PTC308404<br>
                            <b style="color:#F8F8FF">PAN :</b> ABACS2141Q<br>
                            <b style="color:#F8F8FF">TAN :</b> NGPS17088B<br>
                            <b style="color:#F8F8FF">GST :</b> 27ABACS2141Q1Z3<br>
                        </p> 
                    </ul>                           
                </div>
            </div>
            <div class="col-lg-5 col-md-6 col-sm-6">
                <div class="single-footer-widget">
                    <h6>Newsletter</h6>
                    <p>Stay updated with our latest</p>
                    <div class="" id="mc_embed_signup">
                        <input class="form-control" name="EMAIL" placeholder="Enter Email" required="" type="email">
                        <button class="click-btn btn btn-default"><i class="fa fa-long-arrow-right" aria-hidden="true" title="Send"></i></button>
                    </div>
                </div>
            </div>                      
            <div class="col-lg-2 col-md-6 col-sm-6 social-widget">
                <div class="single-footer-widget">
                    <h6>Follow Us</h6>
                    <p>Let us be social</p>
                    <div class="footer-social d-flex align-items-center">
                        <a href="https://www.facebook.com/Shul-Ventures-Pvt-Ltd-100217108036130/?modal=admin_todo_tour" target="_blank"><i class="fa fa-facebook" title="Facebook"></i></a>
                        <a href="https://twitter.com/LtdShul" target="_blank"><i class="fa fa-twitter" title="Twitter"></i></a>
                        <a href="https://www.linkedin.com/company/shul-ventures-pvt-ltd/?viewAsMember=true" target="_blank"><i class="fa fa-linkedin" title="Linkedin"></i></a>
                    </div>
                </div>
            </div>                          
        </div>
    </div>
    <div class="container">
        <div class="col-lg-5 col-md-6 col-sm-6">
            <div class="single-footer-widget">
                <p>Copyright &copy; <script>document.write(new Date().getFullYear());</script> All Rights Reserved <br> Designed by - Team SHUL</p>
            </div>
        </div>
    </div>
</footer>    

<script src="js/vendor/jquery-2.2.4.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.12.9/umd/popper.min.js" crossorigin="anonymous"></script>
<script src="js/vendor/bootstrap.min.js"></script>          
<script type="text/javascript" src="https://maps.googleapis.com/maps/api/js?key=AIzaSyBhOdIF3Y9382fqJYt5I_sswSrEw5eihAA"></script>
<script src="js/easing.min.js"></script>            
<script src="js/hoverIntent.js"></script>
<script src="js/superfish.min.js"></script> 
<script src="js/jquery.ajaxchimp.min.js"></script>
<script src="js/jquery.magnific-popup.min.js"></script> 
<script src="js/owl.carousel.min.js"></script>  
<script src="js/hexagons.min.js"></script>                          
<script src="js/jquery.nice-select.min.js"></script>    
<script src="js/jquery.counterup.min.js"></script>
<script src="js/waypoints.min.js"></script>                         
<script src="js/mail-script.js"></script>   
<script src="js/main.js"></script>  

</body>
</html>