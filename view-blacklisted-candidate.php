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
   FETCH BLACKLISTED CANDIDATES
========================================================= */

$sql = "SELECT * FROM tbl_agreement
        WHERE status = 'Blacklisted'
        ORDER BY agreement_date DESC";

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
                            🚫
                        </span>

                        View Blacklisted Candidate

                    </h1>

                    <p class="view-clients-subtitle">
                        View all blacklisted candidate records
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
                        id="blacklistedTable"
                    >

                        <thead>

                            <tr>

                                <th>Sr. No</th>

                                <th style="min-width: 150px">Name</th>

                                <th>Phone</th>

                                <th  style="min-width: 150px">Email</th>

                                <th>Experience</th>

                                <th>Skills</th>

                                <th>Agreement Date</th>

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


                                    <!-- AGREEMENT DATE -->

                                    <td>

                                        <?= htmlspecialchars(
                                            $row['agreement_date'] ?? '',
                                            ENT_QUOTES,
                                            'UTF-8'
                                        ); ?>

                                    </td>


                                    <!-- STATUS -->

                                    <td>

                                        <span
                                            style="
                                                color:red;
                                                font-weight:bold;
                                            "
                                        >
                                            <?= htmlspecialchars(
                                                $row['status'] ?? '',
                                                ENT_QUOTES,
                                                'UTF-8'
                                            ); ?>
                                        </span>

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
                                    colspan="9"
                                    class="view-client-no-data"
                                >

                                    No blacklisted candidate found.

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
                "blacklistedTable"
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

