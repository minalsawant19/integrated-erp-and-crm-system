<?php
session_start();

// Check if the user is logged in
if (!isset($_SESSION['email'])) {
    $_SESSION['msg'] = "You must log in first";
    header('location:login.php');
    exit();
}

// Handle logout
if (isset($_GET['logout'])) {
    session_destroy();
    unset($_SESSION['email']);
    header('location:login.php');
    exit();
}

// Include database connection
require_once 'db_connect.php';
include 'header.php';

// Check if 'id' is set in the URL and is numeric
if (isset($_GET['id']) && is_numeric($_GET['id'])) {
    $id = $_GET['id'];

    // Fetch the agreement details from the database
    $sql = "SELECT * FROM tbl_agreement WHERE Id = $id";
    $result = mysqli_query($conn, $sql);

    if (!$result) {
        die("Query failed: " . mysqli_error($conn));
    }

    if (mysqli_num_rows($result) > 0) {
        $row = mysqli_fetch_assoc($result);
    } else {
        echo "<p>No agreement found with the given ID.</p>";
        exit();
    }

    // Fetch placement details based on candidate_id
    $placement_sql = "SELECT * FROM tbl_placement WHERE candidate_id = $id";
    $placement_result = mysqli_query($conn, $placement_sql);

    if (!$placement_result) {
        die("Query failed: " . mysqli_error($conn));
    }

    // Fetch interview details based on interview_id from tbl_placement
    $interview_sql = "SELECT * FROM tbl_interview WHERE interview_id IN (SELECT interview_id FROM tbl_placement WHERE candidate_id = $id)";
    $interview_result = mysqli_query($conn, $interview_sql);

    if (!$interview_result) {
        die("Query failed: " . mysqli_error($conn));
    }

    // Step 1: Check if the candidate ever had a "Company Pay" payment
    $check_company_pay_sql = "SELECT 1 FROM tbl_payment WHERE client_Id = $id AND payment_type = 'Company Pay' LIMIT 1";
    $check_company_pay_result = mysqli_query($conn, $check_company_pay_sql);

    if (!$check_company_pay_result) {
        die("Query failed: " . mysqli_error($conn));
    }

    // Step 2: Set flag if the candidate has "Company Pay" history
    $had_company_pay = mysqli_num_rows($check_company_pay_result) > 0;

    // Step 3: Fetch payment records (exclude "Company Pay" if the candidate had one)
    if ($had_company_pay) {
        $payment_sql = "SELECT * FROM tbl_payment WHERE client_Id = $id AND payment_type != 'Company Pay'";
    } else {
        $payment_sql = "SELECT * FROM tbl_payment WHERE client_Id = $id ";
    }

    $payment_result = mysqli_query($conn, $payment_sql);

    if (!$payment_result) {
        die("Query failed: " . mysqli_error($conn));
    }

    // Calculate the total paid amount
    $total_paid_amount = 0;
    while ($payment = mysqli_fetch_assoc($payment_result)) {
        $total_paid_amount += (float)$payment['paid_amount'];
    }

    // Reset the pointer to the start of the result set for displaying the payment details
    mysqli_data_seek($payment_result, 0);
} else {
    echo "<p>Invalid ID provided.</p>";
    exit();
}
?>

<main id="main-consultancy-content" class="agreement-detail-page">
    <section class="out-wrapper">
        <div class="cons-view-data-page agreement-detail-shell">
            <div class="cons-view-data-page-header agreement-detail-heading">
                <div class="cons-view-title-wrap">
                    <h1 class="cons-table-title">
                        <span class="cons-table-title-icon">👤</span>
                        Non-PCA Candidate Details
                    </h1>
                    <p class="cons-table-subtitle">Candidate profile, placement activity, and payment history</p>
                </div>
                <a class="agreement-detail-back" href="not-interested-candidate.php">
                    <span aria-hidden="true">←</span> Back to Non-PCA Candidates
                </a>
            </div>

            <div class="agreement-detail-actions">
                <a href="delete_candidate.php?id=<?= $id; ?>" class="agreement-action-danger" onclick="return confirm('Are you sure you want to permanently delete this candidate?');">Delete Candidate</a>
                <a href="edit_agreement.php?id=<?= $id; ?>" class="agreement-action-primary">Edit &amp; Update Details</a>
                <?php if ($row['status'] != 'Blacklisted'): ?>
                    <a href="blacklist_candidate.php?id=<?= $id; ?>" class="agreement-action-warning" onclick="return confirm('Are you sure you want to blacklist this candidate?');">Blacklist Candidate</a>
                <?php else: ?>
                    <span class="agreement-action-disabled">Already Blacklisted</span>
                <?php endif; ?>
                <?php if ($row['status'] != 'Blacklisted'): ?>
                    <a href="interview-schedule.php?id=<?= $id; ?>" class="agreement-action-schedule">Schedule Placement</a>
                <?php endif; ?>
            </div>

            <section class="agreement-detail-card">
                <div class="agreement-detail-section-heading"><span>01</span><div><h2>Personal details</h2><p>Contact and personal information</p></div></div>
                <dl class="agreement-detail-facts agreement-personal-facts">
                    <div><dt>Name</dt><dd><?= htmlspecialchars($row['name'] ?? ''); ?></dd></div>
                    <div><dt>Mobile number</dt><dd><?= htmlspecialchars($row['phone'] ?? ''); ?></dd></div>
                    <div><dt>Email</dt><dd><?= htmlspecialchars($row['email'] ?? ''); ?></dd></div>
                    <div><dt>Date of birth</dt><dd><?= htmlspecialchars($row['dob'] ?? ''); ?></dd></div>
                    <div><dt>Address</dt><dd><?= htmlspecialchars($row['address'] ?? ''); ?></dd></div>
                    <div><dt>Gender</dt><dd><?= htmlspecialchars($row['gender'] ?? ''); ?></dd></div>
                </dl>
            </section>

            <section class="agreement-detail-card">
                <div class="agreement-detail-section-heading"><span>02</span><div><h2>Education</h2><p>Academic qualifications and results</p></div></div>
                <div class="agreement-detail-table-wrap">
                    <table class="agreement-detail-table">
                        <thead><tr><th>Qualification</th><th>Course</th><th>Year of passing</th><th>Percentage</th></tr></thead>
                        <tbody>
                            <tr><th scope="row">10th</th><td><?= htmlspecialchars($row['ten_th'] ?? ''); ?></td><td><?= htmlspecialchars($row['ten_th_year_of_passing'] ?? ''); ?></td><td><?= htmlspecialchars($row['ten_th_percentage'] ?? ''); ?></td></tr>
                            <tr><th scope="row">12th</th><td><?= htmlspecialchars($row['twelve_th'] ?? ''); ?></td><td><?= htmlspecialchars($row['twelve_th_year_of_passing'] ?? ''); ?></td><td><?= htmlspecialchars($row['twelve_th_percentage'] ?? ''); ?></td></tr>
                            <tr><th scope="row">Graduation</th><td><?= htmlspecialchars($row['graduation'] ?? ''); ?></td><td><?= htmlspecialchars($row['graduation_year_of_passing'] ?? ''); ?></td><td><?= htmlspecialchars($row['graduation_percentage'] ?? ''); ?></td></tr>
                            <tr><th scope="row">Post graduation</th><td><?= htmlspecialchars($row['post_graduation'] ?? ''); ?></td><td><?= htmlspecialchars($row['post_graduation_year_of_passing'] ?? ''); ?></td><td><?= htmlspecialchars($row['post_graduation_percentage'] ?? ''); ?></td></tr>
                        </tbody>
                    </table>
                </div>
            </section>

            <section class="agreement-detail-card">
                <div class="agreement-detail-section-heading"><span>03</span><div><h2>Experience and skills</h2><p>Professional background and strengths</p></div></div>
                <dl class="agreement-detail-facts agreement-experience-facts">
                    <div><dt>Experience</dt><dd><?= htmlspecialchars($row['experience'] ?? ''); ?></dd></div>
                    <div><dt>Skills</dt><dd><?= nl2br(htmlspecialchars($row['skills'] ?? '')); ?></dd></div>
                    <?php if (!empty($row['experience_description'])): ?>
                        <div class="agreement-detail-fact-wide"><dt>Experience description</dt><dd><?= nl2br(htmlspecialchars($row['experience_description'])); ?></dd></div>
                    <?php endif; ?>
                </dl>
            </section>

            <section class="agreement-detail-card">
                <div class="agreement-detail-section-heading"><span>04</span><div><h2>Interview and placement</h2><p>Interview process and outcomes</p></div></div>
                <?php if (mysqli_num_rows($placement_result) > 0): ?>
                    <div class="agreement-detail-table-wrap">
                        <table class="agreement-detail-table agreement-placement-table">
                            <thead><tr><th>Company</th><th>Position</th><th>Interview date</th><th>Round</th><th>Remark</th></tr></thead>
                            <tbody>
                                <?php while ($placement = mysqli_fetch_assoc($placement_result)): ?>
                                    <tr>
                                        <td><?= htmlspecialchars($placement['company_name'] ?? ''); ?></td>
                                        <td><?= htmlspecialchars($placement['position'] ?? ''); ?></td>
                                        <td><?= htmlspecialchars($placement['interview_date'] ?? ''); ?></td>
                                        <td><?= htmlspecialchars($placement['interview_round'] ?? ''); ?></td>
                                        <td><?= htmlspecialchars($placement['remark'] ?? ''); ?></td>
                                    </tr>
                                <?php endwhile; ?>
                            </tbody>
                        </table>
                    </div>
                <?php else: ?>
                    <p class="agreement-detail-empty">No interview or placement details available for this candidate.</p>
                <?php endif; ?>
            </section>

            <section class="agreement-detail-card">
                <div class="agreement-detail-section-heading"><span>05</span><div><h2>Payment details</h2><p>Recorded candidate payments</p></div></div>
                <?php if (mysqli_num_rows($payment_result) > 0): ?>
                    <div class="agreement-detail-table-wrap">
                        <table class="agreement-detail-table agreement-payment-table">
                            <thead><tr><th>Total amount</th><th>Paid amount</th><th>Payment date</th><th>Gateway</th><th>Status</th><th>Action</th></tr></thead>
                            <tbody>
                                <?php while ($payment = mysqli_fetch_assoc($payment_result)): ?>
                                    <?php
                                    $paid = (float)$payment['paid_amount'];
                                    $total = (float)$payment['total_amount'];
                                    if ($paid >= $total) {
                                        $status = 'Paid';
                                    } elseif ($paid > 0 && $paid < $total) {
                                        $status = 'Partial';
                                    } else {
                                        $status = 'Unpaid';
                                    }
                                    ?>
                                    <tr>
                                        <td><?= number_format($total, 2); ?></td>
                                        <td><?= number_format($paid, 2); ?></td>
                                        <td><?= htmlspecialchars($payment['payment_date'] ?? ''); ?></td>
                                        <td><?= htmlspecialchars($payment['payment_gateway'] ?? ''); ?></td>
                                        <td><span class="agreement-payment-status"><?= htmlspecialchars($status); ?></span></td>
                                        <td><a href="update-candidate-payment.php?payment_id=<?= (int)$payment['Id']; ?>" class="agreement-payment-edit">Update Payment</a></td>
                                    </tr>
                                <?php endwhile; ?>
                            </tbody>
                        </table>
                    </div>
                    <div class="agreement-payment-totals">
                        <strong>Total Paid <span><?= number_format($total_paid_amount, 2); ?></span></strong>
                    </div>
                <?php else: ?>
                    <p class="agreement-detail-empty">No payment details available for this candidate.</p>
                <?php endif; ?>
            </section>
        </div>
    </section>
</main>

<script src="js/bootstrap.js"></script>
<script src="js/jquery.dcjqaccordion.2.7.js"></script>
<script src="js/scripts.js"></script>
<script src="js/jquery.slimscroll.js"></script>
<script src="js/jquery.nicescroll.js"></script>
<script src="js/jquery.scrollTo.js"></script>
</body>
</html>

<?php
// Close the connection
mysqli_close($conn);
?>
