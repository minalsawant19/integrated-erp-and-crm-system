<?php
session_start();
if (!isset($_SESSION['email'])) {
    $_SESSION['msg'] = "You must log in first";
    header('location: login.php');
    exit();
}
if (isset($_GET['logout'])) {
    session_destroy();
    unset($_SESSION['email']);
    header('location: login.php');
    exit();
}

require_once 'db_connect.php'; // Include database connection file
include 'header.php';

// Check if complaint ID is provided
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    echo "Invalid complaint ID.";
    exit();
}

$complaint_id = intval($_GET['id']);

// Fetch complaint details
$sql = "SELECT c.Id, c.details, c.complaint_date, cl.cust_name, cl.services, cl.cust_phone, cl.cust_address, cl.due_date, cl.operator_name,
               rc.resolver_name, rc.resolve_date 
        FROM tbl_complaints c 
        JOIN tbl_client cl ON c.client_id = cl.Id 
        LEFT JOIN tbl_resolved_complaints rc ON c.Id = rc.client_id AND rc.complaint_date = c.complaint_date 
        WHERE c.Id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $complaint_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    $complaint = $result->fetch_assoc();
} else {
    echo "Complaint not found.";
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Complaint Details</title>
    <link rel="stylesheet" href="styles.css"> <!-- Link to your CSS file -->
</head>
<style>

/* ================================
   PAGE / MAIN CONTENT
================================ */

#main-content {
    width: 100%;
    padding: 20px;
    box-sizing: border-box;
    background: #f1f4f8;
}

#main-content .wrapper {
    width: 100%;
    max-width: 1280px;
    margin: 0 auto;
}


/* ================================
   MAIN PANEL
================================ */

.panel.panel-default {
    background: #e1e5f1;
    border: none;
    border-radius: 12px;
    padding: 35px;
    box-shadow: none;
    max-width: 1180px;
    margin: 0 auto;
}

.panel-heading {
    background: transparent;
    border: none;
    color: #17243a;
    font-size: 30px;
    font-weight: 700;
    padding: 4px 0 18px 0;
}

.panel-body {
    background: #ffffff;
    border-radius: 10px;
    padding: 18px;
    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
}


/* ================================
   COMPLAINT DETAILS TABLE
================================ */

.table-responsive {
    width: 100%;
    border-collapse: collapse;
    table-layout: fixed;
    font-family: Arial, sans-serif;
    font-size: 14px;
    box-shadow: none;
    margin: 0;
}

.table-responsive th,
.table-responsive td {
    border: 1px solid #c9d3e4;
    padding: 11px 12px;
    height: 38px;
    box-sizing: border-box;
    vertical-align: middle;
}

.table-responsive th {
    width: 150px;
    background: linear-gradient(135deg, #4d86e8, #3979dc);
    color: #ffffff;
    text-align: left;
    text-transform: uppercase;
    font-size: 11px;
    font-weight: 700;
    line-height: 1.2;
}

.table-responsive td {
    background: #ffffff;
    color: #27364d;
    font-size: 13px;
    font-weight: 400;
    word-wrap: break-word;
}


/* Alternate row background */

.table-responsive tr:nth-child(even) td {
    background: #f4f7fc;
}


/* ================================
   PANEL FOOTER / BUTTONS
================================ */

.panel-footer {
    background: transparent;
    border: none;
    padding: 16px 0 0 0;
    display: flex;
    align-items: center;
    gap: 8px;
    flex-wrap: wrap;
}


/* Common button */

.panel-footer .btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    min-height: 28px;
    padding: 6px 13px;
    border-radius: 6px;
    border: none;
    color: #ffffff !important;
    text-decoration: none;
    font-family: Arial, sans-serif;
    font-size: 13px;
    font-weight: 600;
    line-height: 1.2;
    box-shadow: none;
}


/* Resolve Complaint */

.panel-footer .btn-success {
    background: #16a34a !important;
}


/* Update Complaint */

.panel-footer .btn-warning {
    background: #f59e0b !important;
    color: #ffffff !important;
}


/* Back to Complaints List */

.panel-footer .btn-primary {
    background: #1454d8 !important;
}


/* Hover */

.panel-footer .btn:hover {
    opacity: 0.9;
    text-decoration: none;
}


/* ================================
   MOBILE
================================ */

@media (max-width: 768px) {

    #main-content {
        padding: 10px;
    }

    .panel.panel-default {
        padding: 35px;
        border-radius: 10px;
    }

    .panel-heading {
        font-size: 25px;
        padding-bottom: 14px;
    }

    .panel-body {
        padding: 10px;
        overflow-x: auto;
    }

    .table-responsive {
        min-width: 600px;
    }

    .table-responsive th {
        width: 145px;
    }

    .panel-footer {
        padding-top: 12px;
    }

    .panel-footer .btn {
        font-size: 12px;
        padding: 7px 10px;
    }
}

</style>
<body>
    <!-- Main content start -->
    <section id="main-content">
        <section class="wrapper">
            <div class="panel panel-default">
                <div class="panel-heading">
                    Complaint Details
                </div>
                <div class="panel-body">
                    <table class="table-responsive">
                        <tbody>
                            <!--<tr>-->
                            <!--    <th>ID</th>-->
                            <!--    <td><?= htmlspecialchars($complaint['Id']); ?></td>-->
                            <!--</tr>-->
                            <tr>
                                <th>Client Name</th>
                                <td><?= htmlspecialchars($complaint['cust_name']); ?></td>
                            </tr>
                            <tr>
                                <th>Service Type</th>
                                <td><?= htmlspecialchars($complaint['services']); ?></td>
                            </tr>
                            <tr>
                                <th>Phone</th>
                                <td><?= htmlspecialchars($complaint['cust_phone']); ?></td>
                            </tr>
                            <tr>
                                <th>Address</th>
                                <td><?= htmlspecialchars($complaint['cust_address']); ?></td>
                            </tr>
                            <tr>
                                <th>Service Date</th>
                                <td><?= htmlspecialchars($complaint['due_date']); ?></td>
                            </tr>
                            <tr>
                                <th>Complaint Details</th>
                                <td><?= htmlspecialchars($complaint['details']); ?></td>
                            </tr>
                            <tr>
                                <th>Complaint Date</th>
                                <td><?= htmlspecialchars($complaint['complaint_date']); ?></td>
                            </tr>
                            <tr>
                                <th>Operator Name</th>
                                <td><?= htmlspecialchars($complaint['operator_name']); ?></td>
                            </tr>
                            <tr>
                                <th>Resolved By</th>
                                <td><?= htmlspecialchars($complaint['resolver_name'] ?? '') ?: 'Not Resolved'; ?></td>
                            </tr>
                            <tr>
                                <th>Resolve Date</th>
                                <td><?= htmlspecialchars($complaint['resolve_date'] ?? '') ?: 'Not Resolved'; ?></td>
                            </tr>
                        </tbody>
                    </table>
                </div>
                     <div class="panel-footer">
                    <?php if (!$complaint['resolver_name']) { ?>
                        <a href="resolve-complaint.php?id=<?= $complaint['Id']; ?>" class="btn btn-success">Resolve Complaint</a>
                    <?php } ?>
                    
                    
                    <a href="update-complaint.php?id=<?= $complaint['Id']; ?>" class="btn btn-warning">Update Complaint</a>
                    
                    <a href="view-complaints.php" class="btn btn-primary">Back to Complaints List</a>
                </div>
            </div>
        </section>
    </section>
    <!-- Main content end -->


    <script src="js/bootstrap.js"></script>
    <script src="js/jquery.dcjqaccordion.2.7.js"></script>
    <script src="js/scripts.js"></script>
    <script src="js/jquery.slimscroll.js"></script>
    <script src="js/jquery.nicescroll.js"></script>
    <!--[if lte IE 8]><script language="javascript" type="text/javascript" src="js/flot-chart/excanvas.min.js"></script><![endif]-->
    <script src="js/jquery.scrollTo.js"></script>
</body>
</html>