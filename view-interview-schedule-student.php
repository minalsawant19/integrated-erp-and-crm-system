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

// Fetch all scheduled interviews from both tbl_agreement and tbl_not_interested_student
$sql = "
    SELECT p.*, 
           a.name AS candidate_name,
           'Agreement' AS source
    FROM tbl_placement p

    JOIN tbl_agreement a 
        ON p.candidate_id = a.Id

    INNER JOIN (
        SELECT candidate_id, MAX(interview_round) AS latest_round
        FROM tbl_placement
        GROUP BY candidate_id
    ) latest
        ON p.candidate_id = latest.candidate_id
        AND p.interview_round = latest.latest_round

    WHERE p.interview_status IN ('Scheduled', 'Rescheduled', 'Completed')

    ORDER BY p.interview_date ASC, p.interview_time ASC
";

$result = mysqli_query($conn, $sql);

if (!$result) {
    die("Query failed: " . mysqli_error($conn));
}

$count = mysqli_num_rows($result);
?>


<body>
    <style>
.view-clients-filter {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 15px;
}

.today-schedule-btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 6px;

    background: #2058d8;
    color: #fff !important;

    padding: 10px 18px;
    border-radius: 6px;

    text-decoration: none !important;
    font-size: 14px;
    font-weight: 600;

    white-space: nowrap;
}

.today-schedule-btn:hover {
    background: #1646b5;
    color: #fff !important;
}
</style>

<section id="main-content">

    <div class="view-clients-page">

        <!-- =========================================
             PAGE HEADER
        ========================================== -->
        <div class="view-clients-header">

            <div class="view-clients-title-wrap">

              <h2 class="view-clients-title">
    <span class="view-clients-title-icon">📅</span>
    Interview Schedule Student

    <span
        style="
            display:inline-flex;
            align-items:center;
            justify-content:center;
            min-width:50px;
            height:28px;
            padding:0 9px;
            margin-left:10px;
            background:#2058d8;
            color:#fff;
            border-radius:20px;
            font-size:12px;
            font-weight:600;
            vertical-align:middle;
             margin-left:500px;
        "
    >
        <?= $count; ?> records
    </span>
</h2>
               
              

            </div>

        </div>


        <!-- =========================================
             MAIN CARD
        ========================================== -->
        <div class="view-clients-card">

            <!-- =========================================
                 SEARCH + TODAY'S SCHEDULE
            ========================================== -->
            <div class="view-clients-filter">

                <!-- SEARCH -->
                <div class="view-client-search-wrap">

                    <span class="view-client-search-icon">
                        🔍
                    </span>

                    <input
                        type="text"
                        id="txt_searchall"
                        class="view-client-search"
                        placeholder="Search"
                    >

                </div>


                <!-- TODAY'S SCHEDULE BUTTON -->
               <a
    href="view-todays-schedule-interview.php"
   class="today-schedule-btn"
    
>
    <i class="fa fa-calendar"></i>
    &nbsp; Today's Schedule Candidate
</a>

            </div>


            <!-- =========================================
                 TABLE
            ========================================== -->
            <div class="view-clients-table-wrapper">

                <table class="view-clients-table">

                    <thead>

                        <tr>
<th>Sr. No.</th>
                            <th>Candidate Name</th>

                            <th>Company Name</th>

                            <th>Position</th>

                            <th>Interview Date</th>

                            <th>Interview Time</th>

                            <th>Managed By</th>

                            <th>Remark</th>

                            <th>Interview Status</th>

                            <th>Action</th>

                        </tr>

                    </thead>


                    <tbody>

                <?php 
$sr_no = 1;

while ($row = mysqli_fetch_assoc($result)): 
?>

<tr>
     <!-- SR NO -->
    <td style="text-align:center;">
        <?= $sr_no++; ?>
    </td>

                            <!-- =================================
                                 CANDIDATE NAME
                            ================================== -->
                           <td class="view-client-name">
    <a href="view-agreement-details.php?id=<?= $row['candidate_id']; ?>">
        <?= htmlspecialchars($row['candidate_name']); ?>
    </a>
</td>

                            <!-- =================================
                                 COMPANY NAME
                            ================================== -->
                            <td>

                                <?= htmlspecialchars($row['company_name']); ?>

                            </td>


                            <!-- =================================
                                 POSITION
                            ================================== -->
                            <td class="view-client-service">

                                <?= htmlspecialchars($row['position']); ?>

                            </td>


                            <!-- =================================
                                 INTERVIEW DATE
                            ================================== -->
                            <td class="view-client-date-cell">

                                <?= htmlspecialchars($row['interview_date']); ?>

                            </td>


                            <!-- =================================
                                 INTERVIEW TIME
                            ================================== -->
                            <td class="view-client-date-cell">

                                <?= htmlspecialchars($row['interview_time']); ?>

                            </td>


                            <!-- =================================
                                 MANAGED BY
                            ================================== -->
                            <td>

                                <?= htmlspecialchars($row['hr_name']); ?>

                            </td>


                            <!-- =================================
                                 REMARK
                            ================================== -->
                            <td>

                                <?= htmlspecialchars($row['remark']); ?>

                            </td>


                            <!-- =================================
                                 INTERVIEW ROUND
                            ================================== -->
                            <td>

                                Round <?= htmlspecialchars($row['interview_round']); ?>

                            </td>

<!-- =================================
     UPDATE
================================== -->
<td
    style="
        text-align:center;
        white-space:nowrap;
    "
>
    <a
        href="update-interview.php?id=<?= $row['interview_id']; ?>"
        class="view-client-update-btn"
        style="
            text-decoration:none;
            display:inline-flex;
            align-items:center;
            justify-content:center;
            gap:6px;
        "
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

    </div>

</section>


<!-- =========================================
     ACTION BUTTON JAVASCRIPT
========================================== -->
<script>
document.addEventListener("DOMContentLoaded", function () {

    const searchInput = document.getElementById("txt_searchall");
    const tableRows = document.querySelectorAll(".view-clients-table tbody tr");

    if (!searchInput) {
        return;
    }

    searchInput.addEventListener("input", function () {

        const searchValue = this.value.toLowerCase().trim();
        let srNo = 1;

        tableRows.forEach(function (row) {

            // Exclude the Sr. No. and Update columns from searching
            const cells = row.querySelectorAll("td");
            let rowText = "";

            for (let i = 1; i < cells.length - 1; i++) {
                rowText += cells[i].textContent.toLowerCase() + " ";
            }

            if (rowText.includes(searchValue)) {

                row.style.display = "";

                // Update Sr. No.
                cells[0].textContent = srNo++;

            } else {

                row.style.display = "none";

            }

        });

    });

});
</script>
<script>

function toggleActions(button) {

    const container = button.nextElementSibling;

    if (container.classList.contains("show")) {

        container.classList.remove("show");

        button.classList.remove("active");

    } else {

        container.classList.add("show");

        button.classList.add("active");

    }

}

</script>


<!-- =========================================
     FOOTER SCRIPTS
========================================== -->
<script src="js/bootstrap.js"></script>
<script src="js/jquery.dcjqaccordion.2.7.js"></script>
<script src="js/scripts.js"></script>
<script src="js/jquery.slimscroll.js"></script>
<script src="js/jquery.nicescroll.js"></script>
<script src="js/jquery.scrollTo.js"></script>

</body>
</html>
<script>
function toggleActions(button) {

    const container = button.nextElementSibling;

    if (container.classList.contains("show")) {

        container.classList.remove("show");
        button.classList.remove("active");

    } else {

        container.classList.add("show");
        button.classList.add("active");

    }
}
</script>
<!-- Footer -->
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