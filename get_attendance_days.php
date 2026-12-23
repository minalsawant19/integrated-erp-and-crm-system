<?php
require 'db_connect.php';

$employee_id = $_GET['employee_id'];
$year_full = $_GET['year'];
$month_num = $_GET['month'];

$days_in_month = cal_days_in_month(CAL_GREGORIAN, $month_num, $year_full);

// Convert numeric month to short format like 'Apr'
function monthNumToShort($m){ return date('M', mktime(0,0,0,$m,1)); }
$month_short = monthNumToShort($month_num);
$year_short = substr($year_full,2);

// Fetch attendance
$attQuery = mysqli_query($conn, "
    SELECT SUM(CASE WHEN attendance='P' THEN 1
                 WHEN attendance='HD' THEN 0.5
                 ELSE 0 END) AS attended_days
    FROM tbl_emp_attendance
    WHERE employee_id='$employee_id'
      AND attendance_month='$month_short'
      AND attendance_year='$year_short'
      AND attendance IN ('P','HD')
");
$attData = mysqli_fetch_assoc($attQuery);
$attended_days = $attData['attended_days'] ?? 0;

// Fetch package
$empQuery = mysqli_query($conn, "SELECT package, employee_type FROM tbl_employee WHERE Id='$employee_id'");
$empData = mysqli_fetch_assoc($empQuery);
$package = $empData['package'] ?? 0;
$employee_type = $empData['employee_type'] ?? 'Salary';

if ($employee_type === 'Per Day') {
    // 👇 DIRECT per-day value
    $rate_per_day = $package;
} else {
$rate_per_day = $package / $days_in_month;
}
echo json_encode([
    'attended_days' => $attended_days,
    'rate_per_day' => round($rate_per_day,2)
]);
