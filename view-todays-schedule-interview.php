<?php
session_start();
if (!isset($_SESSION['email'])) {
    $_SESSION['msg'] = "You must log in first";
    header('location:login.php');
    exit();
}

require_once 'db_connect.php';
include 'header.php';

// Get today and tomorrow dates
$today = date('Y-m-d');
$tomorrow = date('Y-m-d', strtotime('+1 day'));

// Fetch interviews for today and tomorrow
$sql = "
    SELECT p.*, a.name AS candidate_name
    FROM tbl_placement p
    JOIN tbl_agreement a ON p.candidate_id = a.Id
    WHERE p.interview_status IN ('Scheduled', 'Rescheduled')
      AND p.interview_date IN ('$today', '$tomorrow')
    ORDER BY interview_date ASC, interview_time ASC
";

$result = mysqli_query($conn, $sql);

if (!$result) {
    die("Query failed: " . mysqli_error($conn));
}
?>

<body>
<section id="main-content">

    <div class="view-clients-page">
<div class="view-clients-header">
    <div class="view-clients-title-wrap">
        <h1 class="view-clients-title">
            <i class="fa fa-calendar view-clients-title-icon"></i>
            Interviews Today & Tomorrow
        </h1>

        
    </div>

    <div class="view-clients-count">
        <?= mysqli_num_rows($result); ?> Interviews
    </div>
</div>

        <div class="view-clients-card">

            <div class="view-clients-table-wrapper">

               <table class="view-clients-table">
                  <thead>
    <tr>
        <th>Sr No.</th>
        <th>Candidate Name</th>
        <th>Company Name</th>
        <th>Position</th>
        <th>Interview Date</th>
        <th>Interview Time</th>
        <th>Managed By</th>
        <th>Remark</th>
        <th>Round</th>
        <th>Action</th>
    </tr>
</thead>
                    <tbody>
                      <?php 
$srNo = 1;

while ($row = mysqli_fetch_assoc($result)): 
    $rowClass = '';
                            if ($row['interview_date'] == $today) {
                                $rowClass = 'today';
                            } elseif ($row['interview_date'] == $tomorrow) {
                                $rowClass = 'tomorrow';
                            }
                        ?>
                       <tr class="<?= $rowClass; ?>">

    <td class="view-client-sr">
        <?= $srNo++; ?>
    </td>

    <td class="view-client-name">
    <a href="view-agreement-details.php?id=<?= $row['candidate_id']; ?>">
        <?= htmlspecialchars($row['candidate_name']); ?>
    </a>
</td>
                            <td><?= htmlspecialchars($row['company_name']); ?></td>
                          <td class="view-client-service">
    <?= htmlspecialchars($row['position']); ?>
</td>
                     <td class="view-client-date-cell">
    <?= htmlspecialchars($row['interview_date']); ?>
</td>
                            <td><?= htmlspecialchars($row['interview_time']); ?></td>
                            <td><?= htmlspecialchars($row['hr_name']); ?></td>
                            <td><?= htmlspecialchars($row['remark']); ?></td>
                            <td>Round <?= $row['interview_round']; ?></td>
                         <td class="view-client-action">

    <a
        href="update-interview.php?id=<?= $row['interview_id']; ?>"
        class="view-client-update-btn"
    >
        <i class="fa fa-edit"></i>
        Update
    </a>

</td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </section>
</section>

<script>
function toggleActions(button) {
    const container = button.nextElementSibling;

    if (container.classList.contains("show")) {
        container.classList.remove("show");
        button.innerHTML = 'Action <span class="view-client-action-arrow">▼</span>';
        button.classList.remove("active");
    } else {
        container.classList.add("show");
        button.innerHTML = 'Close <span class="view-client-action-arrow">▲</span>';
        button.classList.add("active");
    }
}
</script>

<!-- Footer scripts -->
<script src="js/bootstrap.js"></script>
<script src="js/jquery.dcjqaccordion.2.7.js"></script>
<script src="js/scripts.js"></script>
<script src="js/jquery.slimscroll.js"></script>
<script src="js/jquery.nicescroll.js"></script>
<script src="js/jquery.scrollTo.js"></script>

</body>
</html>

<?php
mysqli_close($conn);
?>