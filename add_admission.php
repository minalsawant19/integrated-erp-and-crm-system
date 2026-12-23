<?php
session_start();
if (!isset($_SESSION['email'])) {
    $_SESSION['msg'] = "You must log in first";
    header('location:login.php');
    exit();
}

require_once 'db_connect.php';

if (isset($_GET['id'])) {
    $id = $_GET['id'];

    // Fetch student details from the inquiry table
    $sql = "SELECT * FROM tbl_student_inquiries WHERE Id = '$id'";
    $result = mysqli_query($conn, $sql);

    if (mysqli_num_rows($result) > 0) {
        $student = mysqli_fetch_assoc($result);
    } else {
        echo "Student not found.";
        exit();
    }
} else {
    echo "Invalid request.";
    exit();
}

if (isset($_POST['submit'])) {
    // Get form input data
    $name = $_POST['name'];
    $phone = $_POST['phone'];
    $email = $_POST['email'];
    $address = $_POST['address'];
    $education = $_POST['education'];
    $course_inquired = $_POST['selected_course'];
    $admission_date = $_POST['admission_date'];
    $course_amount = $_POST['course_amount'];
    $batch_id = $_POST['batch_id'];  // Batch ID field

    // Get trainer info based on the batch_id
    $trainer_query = "SELECT * FROM tbl_batches WHERE Id = '$batch_id'";
    $trainer_result = mysqli_query($conn, $trainer_query);
    $batch = mysqli_fetch_assoc($trainer_result);
    $trainer_id = $batch['trainer_id'];

    // Insert admission details into the database
    $insert_sql = "INSERT INTO tbl_student_admissions (student_id, name, phone, email, address, education, course_inquired, admission_date, course_amount, batch_id, trainer_id) 
                   VALUES ('$id', '$name', '$phone', '$email', '$address', '$education', '$course_inquired', '$admission_date', '$course_amount', '$batch_id', '$trainer_id')";

    if (mysqli_query($conn, $insert_sql)) {
        // Insert payment details into the tbl_payment table
        $payment_sql = "INSERT INTO tbl_payment (client_Id, total_amount, due_date) 
                        VALUES ('$id', '$course_amount', '$admission_date')";

        if (mysqli_query($conn, $payment_sql)) {
            // Delete the record from tbl_student_inquiries after admission
            $delete_sql = "DELETE FROM tbl_student_inquiries WHERE Id = '$id'";
            if (mysqli_query($conn, $delete_sql)) {
                $_SESSION['msg'] = "Student admitted successfully, payment recorded, and inquiry removed!";
                header("Location: view_admissions.php");  // Redirect to the admissions view page
                exit();
            } else {
                echo "Error deleting inquiry: " . mysqli_error($conn);
            }
        } else {
            echo "Error inserting payment: " . mysqli_error($conn);
        }
    } else {
        echo "Error inserting admission: " . mysqli_error($conn);
    }
}
?>
<?php include 'header.php'; ?>
<body>
    <section id="main-content">
        <section class="wrapper">
            <div class="reg-w3">
                <div class="w3layouts-main" style="margin-top: 15px;width: 460px;padding-left: 40px;">
                    <h2>Proceed for Admission </h2>
                    <form action="add_admission.php?id=<?= $student['Id']; ?>" method="POST">
                        <input type="text" class="ggg" id="name" name="name" value="<?= $student['name']; ?>" required>
                        <input type="text" class="ggg" id="phone" name="phone" value="<?= $student['phone']; ?>" required>
                        <input type="email" class="ggg" id="email" name="email" value="<?= $student['email']; ?>" required>
                        <input type="address" class="ggg" id="address" name="address" value="<?= $student['address']; ?>" required>
                        <input type="text" class="ggg" id="education" name="education" placeholder="Education" value="<?= $student['education']; ?>" required>

                        <select class="ggg" id="selected_course" name="selected_course" required style="color: #fff;width: 100%;padding: 15px 0px 15px 15px;border: 1px solid #fff; outline: none; font-size: 14px ; margin: 14px 0px; background: none;">
                            <option style="color: black" value="Full Stack Java" <?= ($student['course_inquired'] == 'Full Stack Java') ? 'selected' : ''; ?>>Full Stack Java</option>
                            <option style="color: black" value="Testing" <?= ($student['course_inquired'] == 'Testing') ? 'selected' : ''; ?>>Testing</option>
                            <option style="color: black" value="php" <?= ($student['course_inquired'] == 'php') ? 'selected' : ''; ?>>PPC</option>
                            <option style="color: black" value="C" <?= ($student['course_inquired'] == 'C') ? 'selected' : ''; ?>>C</option>
                            <option style="color: black" value="C++ & DS" <?= ($student['course_inquired'] == 'C++ & DS') ? 'selected' : ''; ?>>C++ & DS</option>
                            <option style="color: black" value="Digital Marketing" <?= ($student['course_inquired'] == 'Digital Marketing') ? 'selected' : ''; ?>>Digital Marketing</option>
                        </select>

                        <!-- Batch Dropdown to Assign Batch -->
                        <select class="ggg" name="batch_id" required style="color: #fff;width: 100%;padding: 15px 0px 15px 15px;border: 1px solid #fff; outline: none; font-size: 14px ; margin: 14px 0px; background: none;">
                            <option value="">Select Batch</option>
                            <?php
                            // Fetch batches
                            $batch_query = "SELECT * FROM tbl_batches";
                            $batch_result = mysqli_query($conn, $batch_query);
                            while ($batch = mysqli_fetch_assoc($batch_result)) {
                                echo "<option value='" . $batch['Id'] . "'>" . $batch['batch_name'] . "</option>";
                            }
                            ?>
                        </select><br>

                        <input type="date" class="ggg" id="admission_date" name="admission_date" placeholder="Admission Date" required>
                        <input type="text" class="ggg" id="course_amount" name="course_amount" placeholder="Course Amount" required>

                        <div class="clearfix"></div>
                        <input name="submit" type="submit" class="primary-btn" value="Submit">
                    </form>
                </div>
            </div>
        </section>
    </section>
    <script src="js/bootstrap.js"></script>
<script src="js/jquery.dcjqaccordion.2.7.js"></script>
<script src="js/scripts.js"></script>
<script src="js/jquery.slimscroll.js"></script>
<script src="js/jquery.nicescroll.js"></script>
<!--[if lte IE 8]><script language="javascript" type="text/javascript" src="js/flot-chart/excanvas.min.js"></script><![endif]-->
<script src="js/jquery.scrollTo.js"></script>
</body>
</html>
