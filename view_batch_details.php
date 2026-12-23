<?php
session_start();
if (!isset($_SESSION['email']) || !isset($_SESSION['role'])) {
    $_SESSION['msg'] = "You must log in first";
    header('location:login.php');
    exit();
}

require_once 'db_connect.php';

// Get the batch ID from the URL
if (isset($_GET['batch_id'])) {
    $batch_id = $_GET['batch_id'];

    // Fetch batch and trainer information
    $batch_sql = "SELECT b.batch_name, t.name AS trainer_name 
                  FROM tbl_batches b
                  JOIN tbl_trainers t ON b.trainer_id = t.Id
                  WHERE b.Id = '$batch_id'";
    $batch_result = mysqli_query($conn, $batch_sql);
    $batch = mysqli_fetch_assoc($batch_result);

    if (!$batch) {
        echo "Invalid batch ID.";
        exit();
    }

    // Fetch students in the batch
    $students_sql = "SELECT sa.*, b.batch_name, t.name AS trainer_name
                     FROM tbl_student_admissions sa
                     LEFT JOIN tbl_batches b ON sa.batch_id = b.Id
                     LEFT JOIN tbl_trainers t ON b.trainer_id = t.Id
                     WHERE b.Id = '$batch_id'";

    $students_result = mysqli_query($conn, $students_sql);

    // Fetch topics covered for the batch
    $topics_sql = "SELECT * FROM tbl_topics_covered WHERE batch_id = '$batch_id' ORDER BY date DESC";
    $topics_result = mysqli_query($conn, $topics_sql);
}

include 'header.php';
?>

<body>
    <section id="main-content">
    <div class="view-clients-page">

        <div class="view-clients-header">
            <div class="view-clients-title-wrap">
                <h2 class="view-clients-title">
                    Batch Details: <?= htmlspecialchars($batch['batch_name']) ?>
                </h2>

                <p class="view-clients-subtitle">
                    Trainer: <?= htmlspecialchars($batch['trainer_name']) ?>
                </p>
            </div>
        </div>

        <div class="view-clients-card">
                <h3 class="view-clients-title" style="font-size:20px; margin-bottom:15px;">
    Students in this Batch
</h3>
                   <div class="view-clients-table-wrapper">
<table class="view-clients-table">
                        <thead>
                            <tr>
                                <th>Student Name</th>
                                <th>Email</th>
                                <th>Phone</th>
                                <th>Course</th>
                                <th>Admission Date</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            if (mysqli_num_rows($students_result) > 0) {
                                while ($student = mysqli_fetch_assoc($students_result)) {
                                    ?>
                                    <tr>
                                        <td><?= htmlspecialchars($student['name']) ?></td>
                                        <td><?= htmlspecialchars($student['email']) ?></td>
                                        <td><?= htmlspecialchars($student['phone']) ?></td>
                                        <td><?= htmlspecialchars($student['course_inquired']) ?></td>
                                        <td><?= htmlspecialchars($student['admission_date']) ?></td>

                                        <!-- Button to open the attendance modal -->
                                        <td><button class="btn btn-info" data-toggle="modal" data-target="#attendanceModal" onclick="loadAttendance(<?= $batch_id ?>, <?= $student['Id'] ?>, '<?= htmlspecialchars($student['name']) ?>')">View Attendance</button></td>
                                    </tr>
                                    <?php
                                }
                            } else {
                                echo "<tr><td colspan='6'>No students found in this batch.</td></tr>";
                            }
                            ?>
                        </tbody>
                    </table>
</div>
                  <h3 class="view-clients-title" style="font-size:20px; margin:25px 0 15px;">
    Topics Covered
</h3>

<div class="view-clients-table-wrapper">
    <table class="view-clients-table">
                        <thead>
                            <tr>
                                <th>Date</th>
                                <th>Topic Name</th>
                                <th>Topic Description</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            if (mysqli_num_rows($topics_result) > 0) {
                                while ($topic = mysqli_fetch_assoc($topics_result)) {
                                    ?>
                                    <tr>
                                        <td><?= htmlspecialchars($topic['date']) ?></td>
                                        <td><?= htmlspecialchars($topic['topic_name']) ?></td>
                                        <td><?= htmlspecialchars($topic['topic_descriptions']) ?></td>
                                    </tr>
                                    <?php
                                }
                            } else {
                                echo "<tr><td colspan='3'>No topics covered for this batch.</td></tr>";
                            }
                            ?>
                        </tbody>
                    </table>
</div>
<br>
                    <!-- Add Attendance Button -->
                   <a href="add_attendance.php?batch_id=<?= $batch_id ?>" 
   class="btn btn-primary" 
   style="background-color:#16a34a !important; 
          border-color:#16a34a !important; 
          color:#fff !important;
          margin-right:10px;"> 
    Add Attendance 
</a>

<a href="add_topic.php?batch_id=<?= $batch_id ?>" 
   class="btn btn-primary"
   style="color:white;">
   
    Add Topic
</a>
  </div>
            </div>
        </section>


   <!-- Modal for Viewing Attendance
<div class="modal fade" id="attendanceModal" tabindex="-1" role="dialog" aria-labelledby="attendanceModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="attendanceModalLabel">
                    Attendance for <span id="studentName"></span>
                </h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>

            <div class="modal-body">
                <p><strong>Present Days:</strong> <span id="presentCount">0</span></p>
                <p><strong>Absent Days:</strong> <span id="absentCount">0</span></p>
                <p><strong>Attendance Percentage:</strong> <span id="attendancePercentage">0%</span></p>

                <div id="calendar"></div>
            </div>
        </div>
    </div>
</div>
-->

    <!-- Load FullCalendar JS & CSS -->
    <link href="https://cdn.jsdelivr.net/npm/fullcalendar@3.2.0/dist/fullcalendar.min.css" rel="stylesheet">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/moment@2.29.1/moment.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/fullcalendar@3.2.0/dist/fullcalendar.min.js"></script>

    <script>
        // Function to load attendance for a student using AJAX
        function loadAttendance(batch_id, student_id, student_name) {
            $('#studentName').text(student_name); // Update modal title with student name

            $.ajax({
                url: 'get_attendance.php', // Current page to handle AJAX request
                method: 'GET',
                data: { batch_id: batch_id, student_id: student_id },
                success: function(response) {
                    let data = JSON.parse(response);
                    let events = data.events;
                    let presentCount = data.presentCount;
                    let absentCount = data.absentCount;
                    let attendancePercentage = data.attendancePercentage;

                    // Update the present and absent counts in the modal
                    $('#presentCount').text(presentCount);
                    $('#absentCount').text(absentCount);
                    $('#attendancePercentage').text(attendancePercentage + "%");

                    // Destroy any existing calendar instance and reinitialize
                    $('#calendar').fullCalendar('destroy');
                    $('#calendar').fullCalendar({
                        defaultView: 'month',
                        events: events,
                        eventRender: function(event, element) {
                            // Set background color based on attendance status
                            if (event.status === 'Present') {
                                element.css('background-color', '#28a745');  // Green for Present
                            } else if (event.status === 'Absent') {
                                element.css('background-color', '#dc3545');  // Red for Absent
                            }
                            element.css('color', 'white');
                            element.css('border', 'none');
                        }
                    });
                }
            });
        }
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