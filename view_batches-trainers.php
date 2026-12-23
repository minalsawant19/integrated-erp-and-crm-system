<?php
session_start();

if (!isset($_SESSION['email']) || !isset($_SESSION['role'])) {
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
?>

<body>

<!-- Main Content Start -->
<section id="main-content">
    <section class="wrapper">

        <div class="view-clients-page">

            <!-- Header -->
            <div class="view-clients-header">

                <div class="view-clients-title">
                    <span class="view-clients-title-icon">
                        <i class="fa fa-calendar"></i>
                    </span>

                    <div>
                        <div class="view-clients-title-text">
                            View Batches
                        </div>

                        <div class="view-clients-subtitle">
                            Manage attendance and topics for batches
                        </div>
                    </div>

                </div>

                <?php
                // Count batches
                $count_sql = "SELECT COUNT(*) AS total FROM tbl_batches";
                $count_result = mysqli_query($conn, $count_sql);
                $count_row = mysqli_fetch_assoc($count_result);
                $total_batches = $count_row['total'];
                ?>

                <div class="view-clients-count">
                    <?= $total_batches; ?> Batches
                </div>

            </div>


            <!-- Filter / Search -->
            <div class="view-clients-filter">

                <div class="view-client-search-wrap">

                    <i class="fa fa-search"></i>

                    <input
                        type="text"
                        id="txt_searchall"
                        class="view-client-search"
                        placeholder="Search batch or trainer..."
                    >

                </div>

            </div>


            <!-- Table Card -->
            <div class="view-clients-card">

                <div class="view-clients-table-wrapper">

                    <table
                        class="view-clients-table"
                        id="batchTable"
                    >

                        <thead>
                            <tr>
                                <th>Batch Name</th>
                                <th>Trainer Name</th>
                                <th>Action</th>
                            </tr>
                        </thead>

                        <tbody>

                        <?php

                        $sql = "SELECT 
                                    b.Id,
                                    b.batch_name,
                                    t.name AS trainer_name
                                FROM tbl_batches b
                                JOIN tbl_trainers t 
                                    ON b.trainer_id = t.Id
                                ORDER BY b.Id DESC";

                        $result = mysqli_query($conn, $sql);

                        if (!$result) {
                            die("Query failed: " . mysqli_error($conn));
                        }

                        if (mysqli_num_rows($result) > 0) {

                            while ($row = mysqli_fetch_assoc($result)) {

                        ?>

                            <tr>

                                <td>
                                    <strong>
                                        <?= htmlspecialchars($row['batch_name']); ?>
                                    </strong>
                                </td>

                                <td>
                                    <?= htmlspecialchars($row['trainer_name']); ?>
                                </td>

                                <td>

                                    <div class="batch-action-buttons">

                                        <!-- Add Attendance -->
                                        <a
                                            href="add_attendance.php?batch_id=<?= $row['Id']; ?>"
                                            class="btn btn-primary btn-sm"
                                        >
                                            <i class="fa fa-plus-circle"></i>
                                            Add Attendance
                                        </a>


                                        <!-- View Attendance -->
                                        <a
                                            href="view_attendance.php?batch_id=<?= $row['Id']; ?>"
                                            class="btn btn-info btn-sm"
                                        >
                                            <i class="fa fa-eye"></i>
                                            View Attendance
                                        </a>


                                        <!-- Add Topic -->
                                        <a
                                            href="add_topic.php?batch_id=<?= $row['Id']; ?>"
                                            class="btn btn-primary btn-sm"
                                        >
                                            <i class="fa fa-plus"></i>
                                            Add Topic
                                        </a>


                                        <!-- View Topics -->
                                        <a
                                            href="view_topics.php?batch_id=<?= $row['Id']; ?>"
                                            class="btn btn-info btn-sm"
                                        >
                                            <i class="fa fa-list"></i>
                                            View Topics
                                        </a>

                                    </div>

                                </td>

                            </tr>

                        <?php

                            }

                        } else {

                        ?>

                            <tr>
                                <td colspan="3" class="text-center">
                                    No batches found
                                </td>
                            </tr>

                        <?php
                        }
                        ?>

                        </tbody>

                    </table>

                </div>

                <!-- Bottom Horizontal Scroll -->
                <div class="view-client-bottom-scroll">
                    <div class="view-client-bottom-scroll-inner"></div>
                </div>

            </div>

        </div>

    </section>
</section>



<!-- =========================
     SEARCH
========================= -->

<script>

document.getElementById("txt_searchall").addEventListener("keyup", function () {

    var filter = this.value.toLowerCase();

    var table = document.getElementById("batchTable");

    var rows = table
        .getElementsByTagName("tbody")[0]
        .getElementsByTagName("tr");

    for (var i = 0; i < rows.length; i++) {

        var text = rows[i].innerText.toLowerCase();

        if (text.indexOf(filter) > -1) {
            rows[i].style.display = "";
        } else {
            rows[i].style.display = "none";
        }

    }

});

</script>


<!-- =========================
     FOOTER SCRIPTS
========================= -->

<script src="js/bootstrap.js"></script>
<script src="js/jquery.dcjqaccordion.2.7.js"></script>
<script src="js/scripts.js"></script>
<script src="js/jquery.slimscroll.js"></script>
<script src="js/jquery.nicescroll.js"></script>
<script src="js/jquery.scrollTo.js"></script>
<script src="js/search.js"></script>

</body>
</html>

<?php
mysqli_close($conn);
?>

