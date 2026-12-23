<?php
session_start();

/* =========================
   LOGIN CHECK
========================= */
if (!isset($_SESSION['email']) || !isset($_SESSION['role'])) {
    $_SESSION['msg'] = "You must log in first";
    header('location:login.php');
    exit();
}

/* =========================
   LOGOUT
========================= */
if (isset($_GET['logout'])) {
    session_destroy();
    unset($_SESSION['email']);
    unset($_SESSION['role']);
    header('location:login.php');
    exit();
}

require_once 'db_connect.php';
include 'header.php';

/* =========================
   USER ROLE
========================= */
$role = $_SESSION['role'];

/* =========================
   SELECTED MONTH
========================= */
if (isset($_GET['selected_month']) && !empty($_GET['selected_month'])) {
    $selectedMonth = $_GET['selected_month'];
} else {
    $selectedMonth = date("Y-m");
}

/* Validate month format */
if (!preg_match('/^\d{4}-\d{2}$/', $selectedMonth)) {
    $selectedMonth = date("Y-m");
}

$firstDayOfMonth = $selectedMonth . "-01";
$totalDaysInMonth = date("t", strtotime($firstDayOfMonth));

/* =========================
   GET EMPLOYEES
========================= */

$employees_sql = "
    SELECT id, cust_name, branch
    FROM tbl_employee
    WHERE (resignation_type IS NULL OR resignation_type = '')
";

/* Branch-wise access */
if ($role !== 'super_admin' && !empty($_SESSION['branch'])) {

    $branch = mysqli_real_escape_string(
        $conn,
        $_SESSION['branch']
    );

    $employees_sql .= " AND branch = '$branch'";
}

$employees_sql .= " ORDER BY cust_name ASC";

$employees_result = mysqli_query($conn, $employees_sql);

$employeesNameArray = array();
$employeesIDsArray = array();
$employeesBranchArray = array();

if ($employees_result) {

    while ($employees = mysqli_fetch_assoc($employees_result)) {

        $employeesNameArray[] = $employees['cust_name'];
        $employeesIDsArray[] = $employees['id'];
        $employeesBranchArray[] = $employees['branch'];
    }
}

$totalNumberOfEmployees = count($employeesIDsArray);
?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Employee Attendance</title>

    <!-- Attendance Page CSS -->
    <link rel="stylesheet"
          href="css/employee-attendance.css">

</head>

<body>
    <style>
 .attendance-filter-row {
    display: flex;
    align-items: center;
    justify-content: space-between;
    width: 100%;
    gap: 10px;
    margin-bottom: 20px;
}


/* =========================
   SEARCH
========================= */

.attendance-search-wrap {
    position: relative;
    width: 220px;
    flex-shrink: 0;
}

.attendance-search-input {
   
    height: 40px;

    padding: 8px 12px 8px 38px;

    border: 1px solid #ddd;
    border-radius: 6px;

    outline: none;

    font-size: 14px;

    background: #fff;

    box-sizing: border-box;

    transition: all 0.2s ease;
}

.attendance-search-input::placeholder {
    color: #999;
}

.attendance-search-input:focus {
    border-color: #3498db;

    box-shadow:
        0 0 0 2px rgba(52, 152, 219, 0.10);
}

.attendance-search-icon {
    position: absolute;

    left: 12px;
    top: 50%;

    transform: translateY(-50%);

    z-index: 2;

    font-size: 15px;

    pointer-events: none;
}


/* =========================
   MONTH
========================= */

.attendance-month-row {
    display: flex;

    align-items: center;

    gap: 10px;

    margin: 0;
}

.attendance-month-label {
    color: #333;

    font-size: 14px;

    font-weight: 600;

    white-space: nowrap;
}

.attendance-month-form {
    display: flex;

    align-items: center;

    gap: 8px;
}

.attendance-month-input {
     width: 100%;
    height: 40px;

    padding: 7px 12px;

    border: 1px solid #ddd;

    border-radius: 6px;

    background: #fff;

    color: #333;

    outline: none;

    font-size: 14px;
}

.attendance-month-input:focus {
    border-color: #3498db;

    box-shadow:
        0 0 0 2px rgba(52, 152, 219, 0.10);
}

.attendance-month-form button {
    height: 40px;

    padding: 0 18px;

    border: 1px solid #3498db;

    border-radius: 6px;

    background: #3498db;

    color: #fff;

    font-size: 14px;

    font-weight: 600;

    cursor: pointer;

    transition: all 0.2s ease;
}

.attendance-month-form button:hover {
    background: #2980b9;

    border-color: #2980b9;
}


/* =========================
   MOBILE
========================= */

@media (max-width: 768px) {

    .attendance-filter-row {
        flex-direction: column;

        align-items: stretch;

        gap: 12px;
    }

    .attendance-search-wrap {
        width: 100%;
    }

    .attendance-month-row {
        width: 100%;

        flex-wrap: wrap;
    }

    .attendance-month-form {
        flex: 1;
    }

    .attendance-month-input {
        flex: 1;

        min-width: 0;
    }

}


/* =========================
   SMALL MOBILE
========================= */

@media (max-width: 480px) {

    .attendance-month-row {
        align-items: flex-start;

        flex-direction: column;

        width: 100%;
    }

    .attendance-month-form {
        width: 100%;
    }

    .attendance-month-input {
        width: 100%;
    }

    .attendance-month-form button {
        width: 100%;
    }

}


    </style>

<!-- =========================
     MAIN CONTENT START
========================= -->

<section id="main-content">

    <section class="wrapper">

        <div class="attendance-page">

            <div class="attendance-card">


                <!-- =========================
                     PAGE HEADER
                ========================= -->

                <div class="attendance-header">

                    <div class="attendance-header-left">

                        <h1>
                            View Employee Attendance
                        </h1>

                        <div class="attendance-subtitle">
                            Monthly Attendance Report
                        </div>

                    </div>


                    <div class="attendance-record-count">

                        <?= $totalNumberOfEmployees; ?> Records

                    </div>

                </div>
                
                


                <!-- =========================
                     WHITE CONTENT
                ========================= -->

                <div class="attendance-content">
                    <div class="attendance-filter-row">
                   <div class="attendance-search-wrap">

    <span class="attendance-search-icon">
        🔍
    </span>

    <input
        type="text"
        id="txt_searchall"
        class="attendance-search-input"
        placeholder="Search employee name or branch..."
        autocomplete="off"
    >

</div>




                    <!-- =========================
                         MONTH SELECTOR
                    ========================= -->

                    <div class="attendance-month-row">

                        <div class="attendance-month-label">

                            Select Month :

                        </div>


                        <form method="GET"
                              class="attendance-month-form">

                            <input
                                type="month"
                                name="selected_month"
                                value="<?= htmlspecialchars($selectedMonth); ?>"
                                class="attendance-month-input"
                                required
                            >

                            <button type="submit">
                                View
                            </button>

                        </form>

                    </div>
                    </div>


                    <!-- =========================
                         MONTH TITLE
                    ========================= -->

                    <div class="attendance-month-title">

                        Attendance Of :

                        <span>

                            <?= strtoupper(
                                date(
                                    "F Y",
                                    strtotime($firstDayOfMonth)
                                )
                            ); ?>

                        </span>

                    </div>


                    <!-- =========================
                         LEGEND
                    ========================= -->

                    <div class="attendance-legend">

                        <span class="attendance-legend-title">
                            Legend :
                        </span>


                        <span class="legend-box legend-present">
                            P
                        </span>

                        <span>
                            Present
                        </span>


                        <span class="legend-box legend-absent">
                            A
                        </span>

                        <span>
                            Absent
                        </span>


                        <span class="legend-box legend-leave">
                            L
                        </span>

                        <span>
                            Leave
                        </span>


                        <span class="legend-box legend-halfday">
                            HD
                        </span>

                        <span>
                            Half Day
                        </span>


                        <span class="legend-box legend-holiday">
                            H
                        </span>

                        <span>
                            Holiday
                        </span>


                        <span class="legend-box legend-weekoff">
                            WO
                        </span>

                        <span>
                            Week Off
                        </span>

                    </div>


                    <!-- =========================
                         ATTENDANCE TABLE
                    ========================= -->

                    <div class="attendance-table-wrapper">

                        <table class="attendance-table">


                            <!-- =========================
                                 TABLE HEADER
                            ========================= -->

                            <thead>

                                <tr>

                                    <th rowspan="2">
                                        NO
                                    </th>

                                    <th rowspan="2">
                                        NAME
                                    </th>


                                    <?php

                                    for (
                                        $j = 1;
                                        $j <= $totalDaysInMonth;
                                        $j++
                                    ) {

                                        echo "<th>";

                                        echo $j;

                                        echo "</th>";
                                    }

                                    ?>

                                </tr>


                                <!-- DAY NAME -->

                                <tr>

                                    <?php

                                    for (
                                        $j = 0;
                                        $j < $totalDaysInMonth;
                                        $j++
                                    ) {

                                        $dayName = date(
                                            "D",
                                            strtotime(
                                                "+$j days",
                                                strtotime(
                                                    $firstDayOfMonth
                                                )
                                            )
                                        );

                                        echo "<th>";

                                        echo strtoupper($dayName);

                                        echo "</th>";
                                    }

                                    ?>

                                </tr>

                            </thead>


                            <!-- =========================
                                 TABLE BODY
                            ========================= -->

                            <tbody id="attendanceTableBody">

                            <?php

                            if ($totalNumberOfEmployees > 0) {

                                for (
                                    $i = 0;
                                    $i < $totalNumberOfEmployees;
                                    $i++
                                ) {

                                    $empId =
                                        $employeesIDsArray[$i];

                                    $empName =
                                        $employeesNameArray[$i];

                                    $empBranch =
                                        $employeesBranchArray[$i];

                                    ?>

                                    <tr>


                                        <!-- NO -->

                                        <td>

                                            <?= $i + 1; ?>

                                        </td>


                                        <!-- EMPLOYEE NAME -->

                                        <td>

                                            <span class="employee-name">

                                                <?= htmlspecialchars(
                                                    $empName
                                                ); ?>

                                            </span>


                                            <?php if (!empty($empBranch)) { ?>

                                                <span class="employee-branch">

                                                    <?= htmlspecialchars(
                                                        $empBranch
                                                    ); ?>

                                                </span>

                                            <?php } ?>


                                            <a
                                                href="view-emp-attendance.php?employee_id=<?= urlencode($empId); ?>"
                                                class="employee-view-btn"
                                            >
                                                View
                                            </a>

                                        </td>


                                        <!-- =========================
                                             ATTENDANCE DAYS
                                        ========================= -->

                                        <?php

                                        for (
                                            $j = 1;
                                            $j <= $totalDaysInMonth;
                                            $j++
                                        ) {

                                            $dayFormatted =
                                                str_pad(
                                                    $j,
                                                    2,
                                                    "0",
                                                    STR_PAD_LEFT
                                                );

                                            $dateOfAttendance =
                                                $selectedMonth .
                                                "-" .
                                                $dayFormatted;


                                            /*
                                             * Fetch attendance
                                             */

                                            $employeeIdSafe =
                                                mysqli_real_escape_string(
                                                    $conn,
                                                    $empId
                                                );

                                            $dateSafe =
                                                mysqli_real_escape_string(
                                                    $conn,
                                                    $dateOfAttendance
                                                );


                                            $query = "
                                                SELECT attendance
                                                FROM tbl_emp_attendance
                                                WHERE employee_id = '$employeeIdSafe'
                                                AND curr_date = '$dateSafe'
                                                LIMIT 1
                                            ";


                                            $result =
                                                mysqli_query(
                                                    $conn,
                                                    $query
                                                );


                                            $attendanceCode = "";

                                            $attendanceClass =
                                                "attendance-blank";


                                            if (
                                                $result &&
                                                mysqli_num_rows(
                                                    $result
                                                ) > 0
                                            ) {

                                                $attendanceRow =
                                                    mysqli_fetch_assoc(
                                                        $result
                                                    );


                                                $attendanceCode =
                                                    $attendanceRow[
                                                        'attendance'
                                                    ];


                                                /*
                                                 * Color coding
                                                 */

                                                switch (
                                                    $attendanceCode
                                                ) {

                                                    case 'P':

                                                        $attendanceClass =
                                                            'attendance-present';

                                                        break;


                                                    case 'A':

                                                        $attendanceClass =
                                                            'attendance-absent';

                                                        break;


                                                    case 'L':

                                                        $attendanceClass =
                                                            'attendance-leave';

                                                        break;


                                                    case 'HD':

                                                        $attendanceClass =
                                                            'attendance-halfday';

                                                        break;


                                                    case 'H':

                                                        $attendanceClass =
                                                            'attendance-holiday';

                                                        break;


                                                    case 'WO':

                                                        $attendanceClass =
                                                            'attendance-weekoff';

                                                        break;


                                                    default:

                                                        $attendanceClass =
                                                            'attendance-blank';

                                                        break;
                                                }
                                            }


                                            ?>

                                            <td
                                                class="<?= $attendanceClass; ?>"
                                            >

                                                <?= htmlspecialchars(
                                                    $attendanceCode
                                                ); ?>

                                            </td>

                                            <?php
                                        }

                                        ?>

                                    </tr>

                                    <?php
                                }

                            } else {

                                ?>

                                <tr>

                                    <td
                                        colspan="<?= $totalDaysInMonth + 2; ?>"
                                        class="no-attendance"
                                    >

                                        No employees found.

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

        </div>

    </section>

</section>


<!-- =========================
     JAVASCRIPT
========================= -->

<script src="js/bootstrap.js"></script>

<script src="js/jquery.dcjqaccordion.2.7.js"></script>

<script src="js/scripts.js"></script>

<script src="js/jquery.slimscroll.js"></script>

<script src="js/jquery.nicescroll.js"></script>

<script src="js/jquery.scrollTo.js"></script>

<script>
document.addEventListener("DOMContentLoaded", function () {

    const searchInput = document.getElementById("txt_searchall");
    const tableBody = document.getElementById("attendanceTableBody");

    if (!searchInput || !tableBody) {
        return;
    }

    searchInput.addEventListener("input", function () {

        const searchValue = this.value.toLowerCase().trim();

        const rows = tableBody.querySelectorAll("tr");

        rows.forEach(function (row) {

            const employeeNameElement =
                row.querySelector(".employee-name");

            const employeeBranchElement =
                row.querySelector(".employee-branch");

            // "No employees found" wali row ko ignore karein
            if (!employeeNameElement) {
                return;
            }

            const employeeName =
                employeeNameElement.textContent
                    .toLowerCase()
                    .trim();

            const employeeBranch =
                employeeBranchElement
                    ? employeeBranchElement.textContent
                        .toLowerCase()
                        .trim()
                    : "";

            const match =
                employeeName.includes(searchValue) ||
                employeeBranch.includes(searchValue);

            if (match) {
                row.style.display = "";
            } else {
                row.style.display = "none";
            }

        });

    });

});
</script>

</body>

</html>