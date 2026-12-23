<?php 
session_start(); 

if (!isset($_SESSION['email'])) { 
    $_SESSION['msg'] = "You must log in first"; 
    header('location:login.php'); 
    exit(); 
} 
 
if (isset($_GET['logout'])) { 
    session_destroy(); 
    unset($_SESSION['email']); 
    header('location:login.php'); 
    exit(); 
} 
 
require_once 'db_connect.php'; 
include 'header.php'; 
 
// Check if the ID is provided 
if (isset($_GET['id'])) { 
    $id = intval($_GET['id']); 

    // Fetch the candidate details 
    $sql = "SELECT * FROM tbl_agreement WHERE Id = $id"; 
    $result = mysqli_query($conn, $sql); 
     
    if (!$result) { 
        die("Query failed: " . mysqli_error($conn)); 
    } 
 
    $candidate = mysqli_fetch_assoc($result); 

    if (!$candidate) { 
        echo "No candidate found."; 
        exit(); 
    } 
} else { 
    echo "ID not provided."; 
    exit(); 
} 
 
/* ===========================
   FETCH COMPANY LIST
=========================== */ 
 
$company_query = "SELECT company_name FROM tbl_associate ORDER BY company_name ASC"; 
$company_result = mysqli_query($conn, $company_query); 
 
if (!$company_result) { 
    die("Company Query Failed: " . mysqli_error($conn)); 
} 
 
// Handle form submission for scheduling the interview
if ($_SERVER['REQUEST_METHOD'] === 'POST') { 

    $interview_date = mysqli_real_escape_string($conn, $_POST['interview_date']); 
    $interview_time = mysqli_real_escape_string($conn, $_POST['interview_time']); 
    $company_name = mysqli_real_escape_string($conn, $_POST['company_name']); 
    $position = mysqli_real_escape_string($conn, $_POST['position']); 
    $interview_round = intval($_POST['interview_round']); 
    $interview_status = 'Scheduled'; 
    $remark = mysqli_real_escape_string($conn, $_POST['remark']); 
    $hr_name = mysqli_real_escape_string($conn, $_POST['hr_name']); 
     
    // Candidate name
    $candidate_name = $candidate['name']; 
 
    // Insert into tbl_placement
    $insert_sql = "INSERT INTO tbl_placement 
        (
            candidate_id,
            candidate_name, 
            interview_date, 
            interview_time, 
            company_name, 
            position, 
            interview_round, 
            interview_status, 
            remark, 
            hr_name
        )  
        VALUES 
        (
            $id,
            '$candidate_name', 
            '$interview_date', 
            '$interview_time', 
            '$company_name', 
            '$position', 
            $interview_round, 
            '$interview_status', 
            '$remark', 
            '$hr_name'
        )"; 
 
    if (mysqli_query($conn, $insert_sql)) { 
        echo "<script>
                alert('Interview scheduled successfully.'); 
                window.location.href='view-interview-schedule-student.php';
              </script>"; 
    } else { 
        echo "Error: " . mysqli_error($conn); 
    } 
} 
 
mysqli_close($conn); 
?> 
 
<section id="main-content"> 
<section class="wrapper"> 

<div class="reg-w3"> 

    <div class="refollowup-card">

        <!-- Header -->
        <div class="refollowup-header">
            <div class="refollowup-title">
                <span class="phone-icon">📅</span>
                <div>
                    <h2>Schedule Interview</h2>
                    <p>Schedule interview for candidate</p>
                </div>
            </div>
        </div>

        <!-- Form -->
        <form action="" method="post" class="refollowup-form">

            <!-- Candidate Name -->
            <div class="form-row">
                <div class="form-group">
                    <label for="name">Candidate Name</label>
                    <input 
                        type="text" 
                        id="name" 
                        name="name" 
                        placeholder="Candidate Name" 
                        value="<?= htmlspecialchars($candidate['name']); ?>" 
                        required 
                        readonly
                    >
                </div>
            </div>

            <!-- Interview Date & Time -->
            <div class="form-row">

                <div class="form-group">
                    <label for="interview_date">Interview Date</label>
                    <input 
                        type="date" 
                        id="interview_date" 
                        name="interview_date" 
                        required
                    >
                </div>

                <div class="form-group">
                    <label for="interview_time">Interview Time</label>
                    <input 
                        type="time" 
                        id="interview_time" 
                        name="interview_time" 
                        required
                    >
                </div>

            </div>

            <!-- Company & Position -->
            <div class="form-row">

                <div class="form-group">
                    <label for="company_name">Company Name</label>

                    <select 
                        name="company_name" 
                        id="company_name" 
                        required
                    >
                        <option value="">Select Company</option>

                        <?php while ($company = mysqli_fetch_assoc($company_result)) { ?>
                            <option value="<?= htmlspecialchars($company['company_name']); ?>">
                                <?= htmlspecialchars($company['company_name']); ?>
                            </option>
                        <?php } ?>

                    </select>
                </div>

                <div class="form-group">
                    <label for="position">Position</label>
                    <input 
                        type="text" 
                        id="position" 
                        name="position" 
                        placeholder="Position" 
                        required
                    >
                </div>

            </div>

            <!-- Interview Round -->
            <div class="form-row">

                <div class="form-group">
                    <label for="interview_round">Interview Round</label>

                    <select 
                        id="interview_round" 
                        name="interview_round" 
                        required
                    >
                        <option value="1">Round 1</option>
                        <option value="2">Round 2</option>
                        <option value="3">Round 3</option>
                        <option value="4">Round 4</option>
                    </select>
                </div>

                <div class="form-group">
                    <label for="hr_name">Managed By</label>
                    <input 
                        type="text" 
                        id="hr_name" 
                        name="hr_name" 
                        placeholder="HR Name" 
                        required
                    >
                </div>

            </div>

            <!-- Remark -->
            <div class="form-row">

                <div class="form-group full-width">
                    <label for="remark">Remark</label>
                    <input 
                        type="text" 
                        id="remark" 
                        name="remark" 
                        placeholder="Add any remark or note here"
                    >
                </div>

            </div>

            <!-- Submit -->
            <button type="submit" name="submit" class="submit-btn">
                <span>📅</span>
                Schedule Interview
            </button>

        </form>

    </div>

</div>

</section> 
</section> 
 
<!-- Footer --> 
<script src="js/bootstrap.js"></script> 
<script src="js/jquery.dcjqaccordion.2.7.js"></script> 
<script src="js/scripts.js"></script> 
<script src="js/jquery.slimscroll.js"></script> 
<script src="js/jquery.nicescroll.js"></script> 
<script src="js/jquery.scrollTo.js"></script> 

</body> 
</html>