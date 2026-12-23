<?php
session_start();
if (!isset($_SESSION['email'])) {
    $_SESSION['msg'] = "You must log in first";
    header('location:login.php');
}
if (isset($_GET['logout'])) {
    session_destroy();
    unset($_SESSION['email']);
    header('location:login.php');
}
require_once 'db_connect.php';
include 'header.php';

// Validate and sanitize the ID parameter from the URL
if (isset($_GET['id'])) {
    $id = mysqli_real_escape_string($conn, $_GET['id']);

    // Fetch associate details from the database
    $sql = "SELECT * FROM tbl_requirement WHERE Id = $id";
    $result = mysqli_query($conn, $sql);

    if (mysqli_num_rows($result) > 0) {
        $row = mysqli_fetch_assoc($result);
        // Display associate details
        $company_name = $row['company_name'];
        $location = $row['location'];
        $education = $row['education'];
        $job_profile = $row['job_profile'];
        $no_of_positions = $row['no_of_positions'];
        $position_level = $row['position_level'];
        $years_of_experience =$row['years_of_experience'];
        $job_description = $row['job_description'];
        $skills_required = $row['skills_required'];
        $open_date = $row['open_date'];
        $close_date = $row['close_date'];
        $select_candidate = $row['select_candidate'];
        
       
    } else { 
        echo "No reqirement found with the given ID."; 
        exit(); 
    } 
} else { 
    echo "ID parameter is missing."; 
    exit(); 
}
?>


<body>
    <!-- Main content start -->
    <section id="main-content">
        <section class="wrapper">
            <div class="table-agile-info">
                <div class="panel">
                    <div class="panel-heading">
                        Requirement Details
                    </div>
                    <div class="panel-body">
                        <table class="table">
                            <tbody>
                                <tr>
                                    <td><strong>Company Name:</strong></td>
                                    <td><?= htmlspecialchars($company_name); ?></td>
                                </tr>
                                <tr>
                                    <td><strong>Location:</strong></td>
                                    <td><?= htmlspecialchars($location); ?></td>
                                </tr>
                                
                                 <tr>
                                    <td><strong>Education:</strong></td>
                                    <td><?= htmlspecialchars($education); ?></td>
                                </tr>
                                
                                <tr>
                                    <td><strong>Job Profile:</strong></td>
                                    <td><?= htmlspecialchars($job_profile); ?></td>
                                </tr>
                                
                                <tr>
                                    <td><strong>No. of Position:</strong></td>
                                    <td><?= htmlspecialchars($no_of_positions); ?></td>
                                </tr>
                                
                                
                                <tr>
                                    <td><strong>Position Level:</strong></td>
                                    <td><?= htmlspecialchars($position_level); ?></td>
                                </tr>
                                
                                 <tr>
                                    <td><strong>Years of Experience:</strong></td>
                                    <td><?= htmlspecialchars($years_of_experience); ?></td>
                                </tr>
                    
                                <tr>
                                    <td><strong>Job Description:</strong></td>
                                    <td><?= htmlspecialchars($job_description); ?></td>
                                </tr>
                                <tr>
                                    <td><strong>Skills Required:</strong></td>
                                    <td><?= htmlspecialchars($skills_required); ?></td>
                                </tr>

                                
                               <tr>
                                    <td><strong>Open Date:</strong></td>
                                    <td><?= htmlspecialchars($open_date); ?></td>
                                </tr>
                               
                               <tr>
                                    <td><strong>Close Date:</strong></td>
                                    <td><?= htmlspecialchars($close_date ?? ''); ?></td>
                                </tr>
                                
                                 <tr>
                                    <td><strong>Select Candidate:</strong></td>
                                    <td><?= htmlspecialchars($select_candidate); ?></td>
                                </tr>

                            </tbody>
                        </table>
                       <button type="button" class="btn-back" onclick="window.location.href='add-requirement.php';">Close</button>
<a href="update-requirement.php?id=<?=$id;?>" class="btn-warning">Update</a>

                    </div>
                </div>
            </div>
        </section>
    </section>
    <!-- Main content end -->


<script src="js/bootstrap.js"></script>
<script src="js/jquery.dcjqaccordion.2.7.js"></script>
<script src="js/scripts.js"></script>
<script src="js/jquery.slimscroll.js"></script>
<script src="js/jquery.nicescroll.js"></script>
<!--[if lte IE 8]><script language="javascript" type="text/javascript" src="js/flot-chart/excanvas.min.js"></script><![endif]-->
<script src="js/jquery.scrollTo.js"></script>
</body>
</html>