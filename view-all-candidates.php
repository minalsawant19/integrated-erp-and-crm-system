<?php
session_start();

if (!isset($_SESSION['email'])) {
    $_SESSION['msg'] = "You must log in first";
    header('Location: login.php');
    exit();
}

if (isset($_GET['logout'])) {
    session_destroy();
    unset($_SESSION['email']);
    header('Location: login.php');
    exit();
}

require_once 'db_connect.php';
include 'header.php';


/* =========================================================
   FETCH AGREEMENTS
========================================================= */

$sql = "SELECT * FROM tbl_agreement ORDER BY Id DESC";

$result = mysqli_query($conn, $sql);

if (!$result) {
    die("Query failed: " . mysqli_error($conn));
}


/* =========================================================
   TOTAL RECORDS
========================================================= */

$total_records = mysqli_num_rows($result);

?>

<section id="main-content">

    <section class="wrapper">

        <div class="view-clients-page">


            <!-- =================================================
                 PAGE HEADER
            ================================================== -->

            <div class="view-clients-header">

                <div class="view-clients-title-wrap">

                    <h1 class="view-clients-title">

                        <span class="view-clients-title-icon">
                            👨‍💼
                        </span>

                        View All Candidates

                    </h1>

                    <p class="view-clients-subtitle">
                        View and manage all candidate records
                    </p>

                </div>


                <!-- RECORD COUNT -->

                <span class="view-clients-count">

                    <?= $total_records; ?>

                    <?= ($total_records == 1)
                        ? 'record'
                        : 'records';
                    ?>

                </span>

            </div>


            <!-- =================================================
                 CARD
            ================================================== -->

            <div class="view-clients-card">


                <!-- =================================================
                     SEARCH + ACTION BUTTONS
                ================================================== -->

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
                            placeholder="Search name, mobile, email, skills..."
                            autocomplete="off"
                        >

                    </div>



                   <!-- ACTION BUTTONS -->

<style>
    .view-client-buttons {
        display: flex;
        gap: 8px;
        flex-wrap: wrap;
        margin-left: 350px;
        margin-top: -50px;
    }

    .view-client-buttons a {
        flex: 1 1 auto;
        text-align: center;
        white-space: nowrap;
    }

    /* Tablet */
    @media (max-width: 992px) {
        .view-client-buttons {
            margin-left: 100px;
            margin-top: 10px;
        }
    }

    /* Mobile */
    @media (max-width: 576px) {
        .view-client-buttons {
            display: flex;
            flex-direction: row;
            flex-wrap: wrap;
            margin-left: 0;
            margin-top: 15px;
            width: 100%;
            gap: 5px;
        }

        .view-client-buttons a {
            flex: 1 1 30%;
            min-width: 0;
            padding: 8px 5px !important;
            font-size: 12px;
            white-space: normal;
        }
    }
</style>

<div class="view-client-buttons">

    <a
        href="view-blacklisted-candidate.php"
        class="btn btn1"
        style="
            background-color:#e95353;
            color:white;
            padding:10px 15px;
            text-decoration:none;
            border-radius:5px;
        "
    >
        Blacklisted Candidate
    </a>

    <a
        href="view-agreement-student.php"
        class="btn btn2"
        style="
            background-color:green;
            color:white;
            padding:10px 15px;
            text-decoration:none;
            border-radius:5px;
        "
    >
        PCA Candidate
    </a>

    <a
        href="not-interested-candidate.php"
        class="btn btn3"
        style="
            background-color:orange;
            color:white;
            padding:10px 15px;
            text-decoration:none;
            border-radius:5px;
        "
    >
        Non-PCA Candidate
    </a>

</div>


                </div>


                <!-- =================================================
                     TABLE WRAPPER
                ================================================== -->

                <div
                    class="view-clients-table-wrapper"
                    id="scrollable-content"
                >

                    <table
                        class="view-clients-table"
                        id="candidatesTable"
                    >

                        <thead>

                            <tr>

                                <th>#</th>

                                <th>Name</th>

                                <th>Mobile No.</th>

                                <th>Email</th>

                                <th>Experience</th>

                                <th>Skills</th>

                                <th>Status</th>

                                <th>Action</th>

                            </tr>

                        </thead>


                        <tbody>

                        <?php

                        if ($total_records > 0) {

                            $sr = 1;

                            while (
                                $row =
                                mysqli_fetch_assoc($result)
                            ) {

                                ?>

                                <tr>

                                    <!-- SR NO -->

                                    <td class="view-client-sr">

                                        <?= $sr++; ?>

                                    </td>


                                    <!-- NAME -->

                                    <td class="view-client-name">

                                        <?= htmlspecialchars(
                                            $row['name'] ?? '',
                                            ENT_QUOTES,
                                            'UTF-8'
                                        ); ?>

                                    </td>


                                    <!-- MOBILE -->

                                    <td>

                                        <?= htmlspecialchars(
                                            $row['phone'] ?? '',
                                            ENT_QUOTES,
                                            'UTF-8'
                                        ); ?>

                                    </td>


                                    <!-- EMAIL -->

                                    <td>

                                        <?= htmlspecialchars(
                                            $row['email'] ?? '',
                                            ENT_QUOTES,
                                            'UTF-8'
                                        ); ?>

                                    </td>


                                    <!-- EXPERIENCE -->

                                    <td>

                                        <?= htmlspecialchars(
                                            $row['experience'] ?? '',
                                            ENT_QUOTES,
                                            'UTF-8'
                                        ); ?>

                                    </td>


                                    <!-- SKILLS -->

                                    <td>

                                        <?= htmlspecialchars(
                                            $row['skills'] ?? '',
                                            ENT_QUOTES,
                                            'UTF-8'
                                        ); ?>

                                    </td>


                                    <!-- STATUS -->

                                    <td>

                                        <?php

                                        if (
                                            $row['status']
                                            === 'Blacklisted'
                                        ) {

                                            ?>

                                            <span
                                                style="
                                                    color:red;
                                                    font-weight:bold;
                                                "
                                            >
                                                Blacklisted
                                            </span>

                                            <?php

                                        } elseif (
                                            $row['status']
                                            === 'Agreed'
                                        ) {

                                            ?>

                                            <span
                                                style="
                                                    color:blue;
                                                    font-weight:bold;
                                                "
                                            >
                                                Agreed
                                            </span>

                                            <?php

                                        } else {

                                            ?>

                                            <span
                                                style="
                                                    color:green;
                                                    font-weight:bold;
                                                "
                                            >
                                                Not Agreed
                                            </span>

                                            <?php

                                        }

                                        ?>

                                    </td>


                                    <!-- ACTION -->

                                    <td>

                                        <a
                                            href="view-agreement-details.php?id=<?= (int)$row['Id']; ?>"
                                            class="view-client-view-btn"
                                        >
                                            View
                                        </a>

                                    </td>

                                </tr>

                                <?php

                            }

                        } else {

                            ?>

                            <tr>

                                <td
                                    colspan="8"
                                    class="view-client-no-data"
                                >

                                    No agreements found.

                                </td>

                            </tr>

                            <?php

                        }

                        ?>

                        </tbody>

                    </table>

                </div>


                <!-- =================================================
                     BOTTOM HORIZONTAL SCROLLBAR
                ================================================== -->

                <div
                    class="view-client-bottom-scroll"
                    id="viewClientBottomScroll"
                >

                    <div
                        class="view-client-bottom-scroll-inner"
                        id="viewClientBottomScrollInner"
                    ></div>

                </div>


            </div>

        </div>

    </section>

</section>


<!-- =========================================================
     SEARCH JAVASCRIPT
========================================================= -->

<script>

document.addEventListener(
    "DOMContentLoaded",
    function () {

        const searchInput =
            document.getElementById(
                "txt_searchall"
            );

        const table =
            document.getElementById(
                "candidatesTable"
            );

        if (
            !searchInput ||
            !table
        ) {
            return;
        }


        const tbody =
            table.querySelector("tbody");


        function filterRows() {

            const filter =
                searchInput.value
                    .toLowerCase()
                    .trim();

            const rows =
                tbody.querySelectorAll("tr");


            rows.forEach(
                function (row) {

                    const noData =
                        row.querySelector(
                            ".view-client-no-data"
                        );

                    if (noData) {
                        return;
                    }


                    const rowText =
                        row.innerText
                            .toLowerCase();


                    if (
                        filter === "" ||
                        rowText.includes(filter)
                    ) {

                        row.style.display = "";

                    } else {

                        row.style.display = "none";

                    }

                }
            );

        }


        searchInput.addEventListener(
            "input",
            filterRows
        );

    }
);


/* =========================================================
   BOTTOM SCROLLBAR SYNC
========================================================= */

document.addEventListener(
    "DOMContentLoaded",
    function () {

        const bottomScroll =
            document.getElementById(
                "viewClientBottomScroll"
            );

        const bottomInner =
            document.getElementById(
                "viewClientBottomScrollInner"
            );

        const tableWrapper =
            document.querySelector(
                ".view-clients-table-wrapper"
            );


        if (
            !bottomScroll ||
            !bottomInner ||
            !tableWrapper
        ) {
            return;
        }


        function updateScrollWidth() {

            bottomInner.style.width =
                tableWrapper.scrollWidth + "px";

        }


        updateScrollWidth();


        window.addEventListener(
            "resize",
            updateScrollWidth
        );


        bottomScroll.addEventListener(
            "scroll",
            function () {

                tableWrapper.scrollLeft =
                    bottomScroll.scrollLeft;

            }
        );


        tableWrapper.addEventListener(
            "scroll",
            function () {

                bottomScroll.scrollLeft =
                    tableWrapper.scrollLeft;

            }
        );

    }
);

</script>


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

