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
    // Fetch the candidate details from tbl_not_interested_student
    $sql = "SELECT * FROM tbl_not_interested_student WHERE id = $id";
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

// Handle form submission for scheduling the interview
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $interview_date = mysqli_real_escape_string($conn, $_POST['interview_date']);
    $interview_time = mysqli_real_escape_string($conn, $_POST['interview_time']);
    $company_name = mysqli_real_escape_string($conn, $_POST['company_name']);
    $position = mysqli_real_escape_string($conn, $_POST['position']);
    $interview_round = intval($_POST['interview_round']);  // Add the interview round
    $interview_status = 'Scheduled';  // Default status when the interview is scheduled
    $remark = mysqli_real_escape_string($conn, $_POST['remark']);
    $hr_name = mysqli_real_escape_string($conn, $_POST['hr_name']);

    // Insert into tbl_placement
    $insert_sql = "INSERT INTO tbl_placement (candidate_id, interview_date, interview_time, company_name, position, interview_round, interview_status, remark, hr_name) 
                   VALUES ($id, '$interview_date', '$interview_time', '$company_name', '$position', $interview_round, '$interview_status', '$remark', '$hr_name')";

    if (mysqli_query($conn, $insert_sql)) {
        echo "<script>alert('Interview scheduled successfully.'); window.location.href='view-interview-schedule-student.php';</script>";
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}

mysqli_close($conn);
?>

<div class="reg-w3">
    <div class="w3layouts-main" style="margin-bottom: 25px; margin-top: 50px; padding-bottom: 30px;">
        <h2>Schedule Interview</h2>
        <form action="" method="post">
            <label for="name">Candidate Name :</label>
            <input type="text" id="name" class="ggg" name="name" placeholder="NAME" value="<?= htmlspecialchars($candidate['name']); ?>" required readonly>

            <label for="interview_date">Interview Date :</label>
            <input type="date" class="ggg" id="interview_date" name="interview_date" placeholder="Interview Date" required>

            <label for="interview_time">Interview Time :</label>
            <input type="time" class="ggg" id="interview_time" name="interview_time" placeholder="Interview Time" required>

            <label for="company_name">Company Name :</label>
            <input type="text" class="ggg" id="company_name" name="company_name" placeholder="Company Name" required>

            <label for="position">Position :</label>
            <input type="text" class="ggg" id="position" name="position" placeholder="Position" required>

            <label for="interview_round">Interview Round :</label>
            <select id="interview_round" name="interview_round" class="ggg" required style="width: 385px;padding-top: 15px;background-color:#ca909a;border:1px solid #fff;color:#fff;height: 52px;padding-left: 15px;padding-bottom: 15px;">
                <option value="1">Round 1</option>
                <option value="2">Round 2</option>
                <option value="3">Round 3</option>
                <option value="4">Round 4</option>
            </select>
            <br>
            <br>

            <label for="remark">Remark :</label>
            <input type="text" id="remark" name="remark" class="ggg" placeholder="Add any remark or note here" rows="4">
            <br>

            <label for="hr_name">Managed By :</label>
            <input type="text" class="ggg" id="hr_name" name="hr_name" placeholder="HR Name" required>

            <div class="clearfix"></div>
            <input name="submit" type="submit" class="primary-btn" value="Schedule Interview">
        </form>
    </div>
</div>

<!-- Footer -->
<script src="js/bootstrap.js"></script>
<script src="js/jquery.dcjqaccordion.2.7.js"></script>
<script src="js/scripts.js"></script>
<script src="js/jquery.slimscroll.js"></script>
<script src="js/jquery.nicescroll.js"></script>
<script src="js/jquery.scrollTo.js"></script>
</body>
</html>
