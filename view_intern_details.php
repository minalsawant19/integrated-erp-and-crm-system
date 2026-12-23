<?php
session_start();
if (!isset($_SESSION['email'])) {
    $_SESSION['msg'] = "You must log in first";
    header('location:login.php');
    exit();
}

require_once 'db_connect.php';
include 'header.php';

// Get student_id from the URL query parameter
if (isset($_GET['student_id'])) {
    $student_id = $_GET['student_id'];
} else {
    header('location:view_admission_students.php');
    exit();
}

// Fetch detailed student information with prepared statements for security
$stmt = $conn->prepare("SELECT sa.*, b.batch_name, t.name AS trainer_name FROM tbl_student_admissions sa
                        LEFT JOIN tbl_batches b ON sa.batch_id = b.Id
                        LEFT JOIN tbl_trainers t ON b.trainer_id = t.Id WHERE sa.Id = ?");
$stmt->bind_param('i', $student_id);
$stmt->execute();
$result = $stmt->get_result();
$student = $result->fetch_assoc();

if (!$student) {
    header('location:view_admission_students.php');
    exit();
}

// Fetch attendance data
$attendance_sql = "SELECT * FROM tbl_attendance WHERE student_id = '$student_id'";
$attendance_result = mysqli_query($conn, $attendance_sql);

// Fetch topic data
$topic_sql = "SELECT * FROM tbl_topics_covered WHERE student_id = '$student_id'";
$topic_result = mysqli_query($conn, $topic_sql);

// Fetch payment data and calculate total paid amount
$payment_sql = "SELECT p1.paid_amount, p1.payment_date, p1.payment_gateway
                FROM tbl_payment p1
                WHERE p1.client_Id = '$student_id'";
$payment_result = mysqli_query($conn, $payment_sql);

// Calculate total payments made
$total_paid = 0;
while ($payment = mysqli_fetch_assoc($payment_result)) {
    $total_paid += (float)$payment['paid_amount'];
}

// Calculate remaining balance
$remaining_balance = $student['course_amount'] - $total_paid;
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Details</title>
     <!-- FullCalendar CSS -->
    <link href="https://cdn.jsdelivr.net/npm/fullcalendar@3.3.0/dist/fullcalendar.min.css" rel="stylesheet">



    <style>
        body { font-family: Arial, sans-serif; background-color: #f4f7fc; }
        .container { margin-top: 30px; }
        .panel { margin-bottom: 20px; }
        .panel-heading { font-size: 18px; background-color: #28a745; color: white; padding: 10px; border-radius: 5px 5px 0 0; }
        .panel-body { padding: 20px; background-color: #fafafa; border: 1px solid #ddd; border-radius: 0 0 5px 5px; }
        .modal-header { background-color: #28a745; color: white; }
        .modal-body { background-color: #f9f9f9; }
        .table { width: 100%; border-collapse: collapse; }
        .table th, .table td { padding: 10px; border: 1px solid #ddd; text-align: left; }
        .table th { background-color: #f8f9fa; }
        .table td { background-color: #fff; }
        #calendar { width: 100%; max-width: 900px; margin: 0 auto; height: 450px; }
    </style>
</head>
<body>
    <section id="main-content">
        <section class="wrapper">
    <div class="table-agile-info">
        <!-- Student Overview -->
        <div class="panel panel-default">
            <div class="panel-heading">
                Student Overview
            </div>
            <div class="panel-body">
                <h3><?= $student['name']; ?> - Overview</h3><br>
                <button class="btn btn-primary" data-toggle="modal" data-target="#studentInfoModal">Student Info</button>
                <button class="btn btn-success" data-toggle="modal" data-target="#attendanceModal">Attendance</button>
                <button class="btn btn-info" data-toggle="modal" data-target="#paymentModal">Payments</button>
                <button class="btn btn-warning" data-toggle="modal" data-target="#topicsModal">Topics Covered</button>
            </div>
        </div>

        <!-- Student Info Modal -->
        <div class="modal fade" id="studentInfoModal" tabindex="-1" role="dialog" aria-labelledby="studentInfoModalLabel" aria-hidden="true">
            <div class="modal-dialog" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="studentInfoModalLabel">Student Information</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                                 <!-- Student Info Table -->
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th>Field</th>
                            <th>Details</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td><strong>Name</strong></td>
                            <td><?= $student['name']; ?></td>
                        </tr>
                        <tr>
                            <td><strong>Phone</strong></td>
                            <td><?= $student['phone']; ?></td>
                        </tr>
                        <tr>
                            <td><strong>Email</strong></td>
                            <td><?= $student['email']; ?></td>
                        </tr>
                        <tr>
                            <td><strong>Address</strong></td>
                            <td><?= $student['address']; ?></td>
                        </tr>
                        <tr>
                            <td><strong>Education</strong></td>
                            <td><?= $student['education']; ?></td>
                        </tr>
                        <tr>
                            <td><strong>Select Course</strong></td>
                            <td><?= $student['course_inquired']; ?></td>
                        </tr>
                        <tr>
                            <td><strong>Admission Date</strong></td>
                            <td><?= $student['admission_date']; ?></td>
                        </tr>
                        <tr>
                            <td><strong>Course Amount</strong></td>
                            <td><?= $student['course_amount']; ?></td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Attendance Modal -->
        <div class="modal fade" id="attendanceModal" tabindex="-1" role="dialog" aria-labelledby="attendanceModalLabel" aria-hidden="true">
            <div class="modal-dialog" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="attendanceModalLabel">Attendance Calendar</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <div id="calendar"></div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Payment Modal -->
        <div class="modal fade" id="paymentModal" tabindex="-1" role="dialog" aria-labelledby="paymentModalLabel" aria-hidden="true">
            <div class="modal-dialog" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="paymentModalLabel">Payment Records</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <table class="table table-bordered">
                            <thead>
                                <tr>
                                    <th>Paid Amount</th>
                                    <th>Payment Date</th>
                                    <th>Payment Gateway</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                mysqli_data_seek($payment_result, 0); // Reset the result pointer
                                if (mysqli_num_rows($payment_result) > 0) {
                                    while ($payment = mysqli_fetch_assoc($payment_result)) {
                                        ?>
                                        <tr>
                                            <td><?= $payment['paid_amount']; ?></td>
                                            <td><?= $payment['payment_date']; ?></td>
                                            <td><?= $payment['payment_gateway']; ?></td>
                                        </tr>
                                        <?php
                                    }
                                } else {
                                    echo "<tr><td colspan='3'>No payment records found.</td></tr>";
                                }
                                ?>
                            </tbody>
                        </table>
                        <p><strong>Total Paid: </strong> <?= number_format($total_paid, 2); ?></p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Topics Modal -->
        <div class="modal fade" id="topicsModal" tabindex="-1" role="dialog" aria-labelledby="topicsModalLabel" aria-hidden="true">
            <div class="modal-dialog" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="topicsModalLabel">Topics Covered</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <table class="table table-bordered">
                            <thead>
                                <tr>
                                    <th>Date</th>
                                    <th>Topic Name</th>
                                    <th>Description</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                if (mysqli_num_rows($topic_result) > 0) {
                                    while ($topic = mysqli_fetch_assoc($topic_result)) {
                                        ?>
                                        <tr>
                                            <td><?= $topic['date']; ?></td>
                                            <td><?= $topic['topic_name']; ?></td>
                                            <td><?= $topic['topic_descriptions']; ?></td>
                                        </tr>
                                        <?php
                                    }
                                } else {
                                    echo "<tr><td colspan='3'>No topics covered found.</td></tr>";
                                }
                                ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

   </section>
</section>

    <script>
        $(document).ready(function() {
            // FullCalendar setup for attendance modal
            $('#calendar').fullCalendar({
                defaultView: 'month',
                events: [
                    <?php
                    if (mysqli_num_rows($attendance_result) > 0) {
                        while ($attendance = mysqli_fetch_assoc($attendance_result)) {
                            $status_class = ($attendance['status'] == 'Present') ? 'green' : 'red';
                            $event_date = date('Y-m-d', strtotime($attendance['date']));
                            echo "{
                                title: '{$attendance['status']}',
                                start: '{$event_date}',
                                className: '{$status_class}'
                            },";
                        }
                    }
                    ?>
                ],
                eventRender: function(event, element) {
                    element.css('background-color', event.className == 'green' ? '#28a745' : '#dc3545');
                    element.css('color', 'white');
                    element.css('border', 'none');
                }
            });
        });
    </script>
    <script src="js/bootstrap.js"></script>
    <script src="js/jquery.dcjqaccordion.2.7.js"></script>
    <script src="js/scripts.js"></script>
    <script src="js/jquery.slimscroll.js"></script>
    <script src="js/jquery.nicescroll.js"></script>
    <script src="js/jquery.scrollTo.js"></script>
     <!-- jQuery -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

    <!-- Bootstrap JS -->
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/js/bootstrap.bundle.min.js"></script>

    <!-- FullCalendar JS -->
    <script src="https://cdn.jsdelivr.net/npm/moment@2.29.1/moment.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/fullcalendar@3.3.0/dist/fullcalendar.min.js"></script>

    <!-- Bootstrap CSS -->
    <!-- <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css" rel="stylesheet"> -->

   
</body>
</html>
