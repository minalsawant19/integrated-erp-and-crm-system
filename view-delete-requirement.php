<?php
session_start();
if (!isset($_SESSION['email'])) {
    $_SESSION['msg'] = "You must log in first";
    header('location: login.php');
    exit();
}
if (isset($_GET['logout'])) {
    session_destroy();
    unset($_SESSION['email']);
    header('location: login.php');
    exit();
}


require_once 'db_connect.php';
include 'header.php';

// Ensure the ID is provided and is valid
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header('Location: index.php'); // Redirect to a safe page if the ID is invalid
    exit();
}

$Id = intval($_GET['id']); // Sanitize the ID

// Fetch the record from tbl_delete
$sql = "SELECT * FROM tbl_delete2 WHERE Id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $Id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    $row = $result->fetch_assoc();
} else {
    echo "<p>No record found.</p>";
    exit();
}
?>
<body>
    <section id="main-content">
        <section class="wrapper">
        <div class="panel">
                <div class="panel-heading">
                    View Requirement Details
                </div>
                <div class="panel-body">
                   <table class="table">
    <tbody>
        <tr>
            <td><strong>Company Name:</strong></td>
            <td><?= htmlspecialchars($row['company_name']); ?></td>
        </tr>

        <tr>
            <td><strong>Location:</strong></td>
            <td><?= htmlspecialchars($row['location']); ?></td>
        </tr>

        <tr>
            <td><strong>Education:</strong></td>
            <td><?= htmlspecialchars($row['education']); ?></td>
        </tr>

        <tr>
            <td><strong>Job Profile:</strong></td>
            <td><?= htmlspecialchars($row['job_profile']); ?></td>
        </tr>

        <tr>
            <td><strong>Position Level:</strong></td>
            <td><?= htmlspecialchars($row['position_level']); ?></td>
        </tr>

        <tr>
            <td><strong>Years of Experience:</strong></td>
            <td><?= htmlspecialchars($row['years_of_experience']); ?></td>
        </tr>

        <tr>
            <td><strong>No Of Positions:</strong></td>
            <td><?= htmlspecialchars($row['no_of_positions']); ?></td>
        </tr>

        <tr>
            <td><strong>Job Description:</strong></td>
            <td><?= htmlspecialchars($row['job_description']); ?></td>
        </tr>

        <tr>
            <td><strong>Skills Required:</strong></td>
            <td><?= htmlspecialchars($row['skills_required']); ?></td>
        </tr>

        <tr>
            <td><strong>Open Date:</strong></td>
            <td><?= htmlspecialchars($row['open_date']); ?></td>
        </tr>

        <tr>
            <td><strong>Close Date:</strong></td>
            <td><?= htmlspecialchars($row['close_date']); ?></td>
        </tr>

        <tr>
            <td><strong>Select Candidate:</strong></td>
            <td><?= htmlspecialchars($row['select_candidate']); ?></td>
        </tr>
    </tbody>
</table>
<br><BR>
<a href="trash2.php" class="btn-back">Back to List</a>
                  
                </div>
            </div>
        </section>
    </section>
    <script src="js/bootstrap.js"></script>
    <script src="js/jquery.dcjqaccordion.2.7.js"></script>
    <script src="js/scripts.js"></script>
    <script src="js/jquery.slimscroll.js"></script>
    <script src="js/jquery.nicescroll.js"></script>
    <script src="js/jquery.scrollTo.js"></script>
</body>
</html>
<?php
$stmt->close();
$conn->close();
?>