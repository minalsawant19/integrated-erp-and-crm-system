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

// Fetch all interns
$sql = "SELECT sa.*, b.batch_name, t.name AS trainer_name
        FROM tbl_student_admissions sa
        LEFT JOIN tbl_batches b ON sa.batch_id = b.Id
        LEFT JOIN tbl_trainers t ON b.trainer_id = t.Id
        ORDER BY sa.Id DESC";

$result = mysqli_query($conn, $sql);

if (!$result) {
    die("Query failed: " . mysqli_error($conn));
}

$totalInterns = mysqli_num_rows($result);
?>

<body>

<section id="main-content" class="view-clients-page">
    <section class="wrapper">

        <div class="view-clients-card">

            <!-- Header -->
            <div class="view-clients-header">

                <div class="view-clients-title-section">

                    <div class="view-clients-title">
                        <span class="view-clients-title-icon">
                            <i class="fa fa-user"></i>
                        </span>

                        View Interns
                    </div>

                    <div class="view-clients-subtitle">
                        Manage and view all registered interns
                    </div>

                </div>

                <div class="view-clients-count">
                    Total Interns:
                    <strong><?= $totalInterns; ?></strong>
                </div>

            </div>


            <!-- Filter/Search -->
            <div class="view-clients-filter">

                <div class="view-client-search-wrap">

                    <i class="fa fa-search"></i>

                    <input
                        type="text"
                        id="txt_searchall"
                        class="view-client-search"
                        placeholder="Search interns..."
                    >

                </div>

            </div>


            <!-- Table -->
            <div class="view-clients-table-wrapper" id="real-scroll">

                <div id="scrollable-content">

                    <table
                        class="view-clients-table"
                        id="internTable"
                    >

                        <thead>
                            <tr>
                                <th>Name</th>
                                <th>Phone</th>
                                <th>Email</th>
                                <th>Address</th>
                                <th>Education</th>
                                <th>Selected Course</th>
                                <th>Admission Date</th>
                                <th>Action</th>
                            </tr>
                        </thead>

                        <tbody>

                        <?php
                        if ($totalInterns > 0) {

                            while ($row = mysqli_fetch_assoc($result)) {
                        ?>

                            <tr>

                                <td>
                                    <?= htmlspecialchars($row["name"] ?? ''); ?>
                                </td>

                                <td>
                                    <?= htmlspecialchars($row["phone"] ?? ''); ?>
                                </td>

                                <td>
                                    <?= htmlspecialchars($row["email"] ?? ''); ?>
                                </td>

                                <td>
                                    <?= htmlspecialchars($row["address"] ?? ''); ?>
                                </td>

                                <td>
                                    <?= htmlspecialchars($row["education"] ?? ''); ?>
                                </td>

                                <td>
                                    <?= htmlspecialchars($row["course_inquired"] ?? ''); ?>
                                </td>

                                <td>
                                    <?= htmlspecialchars($row["admission_date"] ?? ''); ?>
                                </td>

                                <td>

                                    <a
                                        href="view_intern_details.php?student_id=<?= (int)$row['Id']; ?>"
                                        class="view-client-view-btn"
                                    >
                                        <i class="fa fa-eye"></i>
                                        View
                                    </a>

                                </td>

                            </tr>

                        <?php
                            }

                        } else {
                        ?>

                            <tr>
                                <td colspan="8" class="no-records">
                                    No interns found.
                                </td>
                            </tr>

                        <?php
                        }
                        ?>

                        </tbody>

                    </table>

                </div>

            </div>

        </div>

    </section>
</section>


<!-- Bottom Horizontal Scroll -->
<div class="view-client-bottom-scroll">

    <div class="view-client-bottom-scroll-inner"></div>

</div>



<!-- Search -->
<script>

document.addEventListener("DOMContentLoaded", function () {

    const searchInput =
        document.getElementById("txt_searchall");

    const table =
        document.getElementById("internTable");

    if (!searchInput || !table) {
        return;
    }

    searchInput.addEventListener("keyup", function () {

        const filter =
            this.value.toLowerCase().trim();

        const rows =
            table.querySelectorAll("tbody tr");

        rows.forEach(function (row) {

            const text =
                row.textContent.toLowerCase();

            row.style.display =
                text.indexOf(filter) > -1 ? "" : "none";

        });

    });

});

</script>


<!-- Bottom Scroll Sync -->
<script>

document.addEventListener("DOMContentLoaded", function () {

    const bottomScroll =
        document.querySelector(".view-client-bottom-scroll");

    const bottomScrollInner =
        document.querySelector(".view-client-bottom-scroll-inner");

    const realScroll =
        document.querySelector("#scrollable-content");


    if (!bottomScroll ||
        !bottomScrollInner ||
        !realScroll) {

        return;

    }


    function updateScrollWidth() {

        bottomScrollInner.style.width =
            realScroll.scrollWidth + "px";

    }


    updateScrollWidth();

    window.addEventListener(
        "resize",
        updateScrollWidth
    );


    bottomScroll.addEventListener(
        "scroll",
        function () {

            realScroll.scrollLeft =
                bottomScroll.scrollLeft;

        }
    );


    realScroll.addEventListener(
        "scroll",
        function () {

            bottomScroll.scrollLeft =
                realScroll.scrollLeft;

        }
    );

});

</script>


<!-- JS -->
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

