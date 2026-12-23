<?php
// Data for the HR overview. Dates without a creation timestamp are shown as all-time totals.
$hrSelectedMonth = '';
$hrMonthInput = $_GET['month'] ?? '';
if (is_string($hrMonthInput) && preg_match('/^(\d{4})-(0[1-9]|1[0-2])$/D', $hrMonthInput, $hrParts)
    && (int)$hrParts[1] >= 1900 && (int)$hrParts[1] <= 2100) {
    $hrSelectedMonth = $hrMonthInput;
}
$hrChartYear = $hrSelectedMonth ? (int)substr($hrSelectedMonth, 0, 4) : (int)date('Y');
$hrStart = $hrSelectedMonth ? $hrSelectedMonth . '-01' : null;
$hrEnd = $hrStart ? (new DateTimeImmutable($hrStart))->modify('+1 month')->format('Y-m-d') : null;
$hrPeriodLabel = $hrSelectedMonth ? date('F Y', strtotime($hrStart)) : 'All time';

// A failed query remains distinguishable from a genuine zero in the overview.
$hrQuery = static function ($sql) use ($conn) {
    try {
        $result = $conn->query($sql);
        if (!$result instanceof mysqli_result) return null;
        $rows = $result->fetch_all(MYSQLI_ASSOC);
        $result->free();
        return $rows;
    } catch (Throwable $exception) {
        error_log('HR dashboard data query unavailable.');
        return null;
    }
};
$hrScalar = static function ($sql) use ($hrQuery) {
    $rows = $hrQuery($sql);
    return $rows === null ? null : (int)($rows[0]['total'] ?? 0);
};
$hrDateFilter = static function ($column) use ($hrStart, $hrEnd) {
    return $hrStart ? " AND $column >= '$hrStart' AND $column < '$hrEnd'" : '';
};

$hrAssociates = $hrScalar("SELECT COUNT(*) AS total FROM tbl_associate");
$hrRequirements = $hrScalar("SELECT COUNT(*) AS total FROM tbl_requirement WHERE 1=1" . $hrDateFilter('open_date'));
$hrPositions = $hrScalar("SELECT COALESCE(SUM(no_of_positions), 0) AS total FROM tbl_requirement WHERE 1=1" . $hrDateFilter('open_date'));
$hrRegistered = $hrScalar("SELECT COUNT(*) AS total FROM tbl_registration");
$hrPca = $hrScalar("SELECT COUNT(*) AS total FROM tbl_agreement WHERE status = 'Agreed'" . $hrDateFilter('agreement_date'));
$hrNonPca = $hrScalar("SELECT COUNT(*) AS total FROM tbl_agreement WHERE agreement_date IS NULL");
$hrClosed = $hrScalar("SELECT COUNT(*) AS total FROM tbl_delete2");

// The interview list uses the latest round for each candidate.
$hrLatestJoin = " JOIN (
    SELECT candidate_id, MAX(interview_round) AS latest_round
    FROM tbl_placement GROUP BY candidate_id
) latest ON p.candidate_id = latest.candidate_id AND p.interview_round = latest.latest_round
JOIN tbl_agreement a ON a.Id = p.candidate_id ";
$hrScheduled = $hrScalar("SELECT COUNT(DISTINCT p.candidate_id) AS total FROM tbl_placement p " . $hrLatestJoin .
    " WHERE p.interview_status IN ('Scheduled', 'Rescheduled')" . $hrDateFilter('p.interview_date'));
$hrPlaced = $hrScalar("SELECT COUNT(DISTINCT p.candidate_id) AS total FROM tbl_placement p
    JOIN tbl_agreement a ON a.Id = p.candidate_id WHERE p.interview_status = 'Placed'" . $hrDateFilter('p.interview_date'));
$hrRejected = $hrScalar("SELECT COUNT(DISTINCT p.candidate_id) AS total FROM tbl_placement p
    JOIN tbl_agreement a ON a.Id = p.candidate_id WHERE p.interview_status = 'Rejected'" . $hrDateFilter('p.interview_date'));

// Match the outstanding balance grouping used by the candidate payments page.
$hrDueRows = $hrQuery("SELECT COUNT(*) AS records, COALESCE(SUM(balance), 0) AS balance FROM (
    SELECT p.client_Id, p.total_amount,
        p.total_amount - COALESCE(SUM(p.paid_amount), 0) - COALESCE(SUM(p.tds_amount), 0) AS balance
    FROM tbl_payment p WHERE p.status != 'defaulted'
    GROUP BY p.client_Id, p.total_amount HAVING balance > 0
) due_groups");
$hrDueCount = $hrDueRows === null ? null : (int)$hrDueRows[0]['records'];
$hrDueBalance = $hrDueRows === null ? null : (float)$hrDueRows[0]['balance'];

// Attendance follows the branch shown on the existing attendance page.
$hrBranchClause = '';
if (!empty($_SESSION['branch'])) {
    $hrBranch = $conn->real_escape_string((string)$_SESSION['branch']);
    $hrBranchClause = " AND e.branch = '$hrBranch'";
}
$hrAttendanceRows = $hrQuery("SELECT COUNT(DISTINCT t.employee_id) AS marked,
    COUNT(DISTINCT CASE WHEN LOWER(TRIM(t.attendance)) IN ('p', 'present') THEN t.employee_id END) AS present_count
    FROM tbl_emp_attendance t JOIN tbl_employee e ON e.Id = t.employee_id
    WHERE t.curr_date = CURDATE() AND (e.resignation_type IS NULL OR e.resignation_type = '')" . $hrBranchClause);
$hrMarked = $hrAttendanceRows === null ? null : (int)$hrAttendanceRows[0]['marked'];
$hrPresent = $hrAttendanceRows === null ? null : (int)$hrAttendanceRows[0]['present_count'];

$hrRecentRequirements = $hrQuery("SELECT company_name, job_profile, no_of_positions, open_date
    FROM tbl_requirement WHERE 1=1" . $hrDateFilter('open_date') . " ORDER BY open_date DESC, Id DESC LIMIT 5");
$hrUpcoming = $hrQuery("SELECT a.name, p.company_name, p.position, p.interview_date, p.interview_time
    FROM tbl_placement p " . $hrLatestJoin . "
    WHERE p.interview_status IN ('Scheduled', 'Rescheduled') AND p.interview_date >= CURDATE()
    ORDER BY p.interview_date ASC, p.interview_time ASC LIMIT 5");

$hrSeries = [];
$hrChartQueries = [
    "SELECT MONTH(open_date) AS m, COUNT(*) AS total FROM tbl_requirement WHERE YEAR(open_date) = $hrChartYear GROUP BY MONTH(open_date)",
    "SELECT MONTH(interview_date) AS m, COUNT(*) AS total FROM tbl_placement WHERE YEAR(interview_date) = $hrChartYear GROUP BY MONTH(interview_date)",
    "SELECT MONTH(interview_date) AS m, COUNT(DISTINCT candidate_id) AS total FROM tbl_placement
        WHERE interview_status = 'Placed' AND YEAR(interview_date) = $hrChartYear GROUP BY MONTH(interview_date)"
];
$hrChartAvailable = true;
foreach ($hrChartQueries as $hrChartQuery) {
    $hrRows = $hrQuery($hrChartQuery);
    if ($hrRows === null) {
        $hrChartAvailable = false;
        break;
    }
    $hrValues = array_fill(0, 12, 0);
    foreach ($hrRows as $hrRow) {
        $hrValues[(int)$hrRow['m'] - 1] = (int)$hrRow['total'];
    }
    $hrSeries[] = $hrValues;
}
$hrChartMax = $hrChartAvailable ? max(4, (int)ceil(max(array_map('max', $hrSeries)) / 4) * 4) : 4;

$hrEscape = static function ($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
};
$hrNumber = static function ($value) {
    return $value === null ? '—' : number_format($value);
};
?>