<?php
session_start();
ob_start();

if (!isset($_SESSION['email']) || !isset($_SESSION['role'])) {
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
?>

<!-- =========================================
     MAIN CONTENT
========================================= -->

<section id="main-content">

    <section class="wrapper">

        <div class="reg-w3">

            <div class="refollowup-card">

                <!-- =================================
                     HEADER
                ================================== -->

                <div class="refollowup-header">

                    <div class="refollowup-title">

                        <span class="phone-icon">🎓</span>

                        <div>

                            <h2>Add Inquiry</h2>

                            <p>
                                Add new student inquiry details
                            </p>

                        </div>

                    </div>

                </div>


                <!-- =================================
                     FORM
                ================================== -->

                <form
                    action=""
                    method="post"
                    class="refollowup-form"
                >

                    <!-- STUDENT NAME -->

                    <div class="form-group">

                        <label>
                            Student Name <span>*</span>
                        </label>

                        <input
                            type="text"
                            name="name"
                            placeholder="Student Name"
                            value=""
                            required
                        >

                    </div>


                    <!-- PHONE + EMAIL -->

                    <div class="form-row">

                        <!-- PHONE -->

                        <div class="form-group">

                            <label>
                                Phone <span>*</span>
                            </label>

                            <input
                                type="tel"
                                name="phone"
                                maxlength="10"
                                placeholder="Phone Number"
                                value=""
                                required
                            >

                        </div>


                        <!-- EMAIL -->

                        <div class="form-group">

                            <label>
                                Email <span>*</span>
                            </label>

                            <input
                                type="email"
                                name="email"
                                placeholder="Email Address"
                                value=""
                                required
                            >

                        </div>

                    </div>


                    <!-- ADDRESS -->

                    <div class="form-group">

                        <label>
                            Address <span>*</span>
                        </label>

                        <input
                            type="text"
                            name="address"
                            placeholder="Address"
                            value=""
                            required
                        >

                    </div>


                    <!-- EDUCATION -->

                    <div class="form-group">

                        <label>
                            Education <span>*</span>
                        </label>

                        <input
                            type="text"
                            name="education"
                            placeholder="Education"
                            value=""
                            required
                        >

                    </div>


                    <!-- MESSAGE -->

                    <div class="form-group">

                        <label>
                            Message <span>*</span>
                        </label>

                        <textarea
                            name="message"
                            placeholder="Message"
                            rows="4"
                            required
                        ></textarea>

                    </div>


                    <!-- INQUIRY DATE -->

                    <div class="form-group">

                        <label>
                            Inquiry Date <span>*</span>
                        </label>

                        <input
                            type="date"
                            name="inquiry_date"
                            value="<?= date('Y-m-d'); ?>"
                            required
                        >

                    </div>


                    <!-- COURSE -->

                    <div class="form-group">

                        <label>
                            Course Inquired <span>*</span>
                        </label>

                        <select
                            name="course_inquired"
                            required
                        >

                            <option value="">
                                Select Course
                            </option>

                            <option value="Full Stack Java">
                                Full Stack Java
                            </option>

                            <option value="Software Testing">
                                Software Testing
                            </option>

                            <option value="PHP">
                                PHP
                            </option>

                            <option value="C, C++ & DS">
                                C, C++ & DS
                            </option>

                            <option value="Digital Marketing">
                                Digital Marketing
                            </option>

                        </select>

                    </div>


                    <!-- SUBMIT -->

                    <button
                        type="submit"
                        name="submit"
                        class="submit-btn"
                    >

                        <span>➕</span>

                        Submit

                    </button>

                </form>


                <!-- =================================
                     DATABASE INSERT
                ================================== -->

                <?php

                if (isset($_POST['submit'])) {

                    $name = mysqli_real_escape_string(
                        $conn,
                        trim($_POST['name'] ?? '')
                    );

                    $phone = mysqli_real_escape_string(
                        $conn,
                        trim($_POST['phone'] ?? '')
                    );

                    $email = mysqli_real_escape_string(
                        $conn,
                        trim($_POST['email'] ?? '')
                    );

                    $address = mysqli_real_escape_string(
                        $conn,
                        trim($_POST['address'] ?? '')
                    );

                    $education = mysqli_real_escape_string(
                        $conn,
                        trim($_POST['education'] ?? '')
                    );

                    $message = mysqli_real_escape_string(
                        $conn,
                        trim($_POST['message'] ?? '')
                    );

                    $inquiry_date = mysqli_real_escape_string(
                        $conn,
                        trim($_POST['inquiry_date'] ?? '')
                    );

                    $course_inquired = mysqli_real_escape_string(
                        $conn,
                        trim($_POST['course_inquired'] ?? '')
                    );


                    if (
                        empty($name) ||
                        empty($phone) ||
                        empty($email) ||
                        empty($address) ||
                        empty($education) ||
                        empty($message) ||
                        empty($inquiry_date) ||
                        empty($course_inquired)
                    ) {

                        echo "<script>
                            alert('Please fill all required fields.');
                        </script>";

                    } else {

                        $sql = "INSERT INTO tbl_student_inquiries
                                (
                                    name,
                                    phone,
                                    email,
                                    address,
                                    education,
                                    message,
                                    inquiry_date,
                                    course_inquired
                                )
                                VALUES
                                (
                                    '$name',
                                    '$phone',
                                    '$email',
                                    '$address',
                                    '$education',
                                    '$message',
                                    '$inquiry_date',
                                    '$course_inquired'
                                )";


                        if (mysqli_query($conn, $sql)) {

                            echo "<script>
                                alert('Added Successfully');
                                window.location.href = 'view-student-inquiry.php';
                            </script>";

                            exit();

                        } else {

                            echo "<script>
                                alert('Error: " .
                                addslashes(mysqli_error($conn)) .
                                "');
                            </script>";
                        }
                    }
                }

                ?>

            </div>

        </div>

    </section>

</section>


<!-- =========================================
     JAVASCRIPT
========================================= -->

<script src="js/bootstrap.js"></script>

<script src="js/jquery.dcjqaccordion.2.7.js"></script>

<script src="js/scripts.js"></script>

<script src="js/jquery.slimscroll.js"></script>

<script src="js/jquery.nicescroll.js"></script>

<script src="js/jquery.scrollTo.js"></script>


</body>
</html>

<?php

mysqli_close($conn);
ob_end_flush();

?>
