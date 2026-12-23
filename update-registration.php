<?php
session_start();
ob_start();

if (!isset($_SESSION['email'])) {
    $_SESSION['msg'] = "You must log in first";
    header('location:login.php');
    exit();
}

if (isset($_GET['logout'])) {
    session_destroy();
    unset($_SESSION['email']);
    header('location:login.php');
    exit();
}

require_once 'db_connect.php';
include 'header.php';

$Id = isset($_GET['id']) ? $_GET['id'] : '';

if (!$Id) {
    echo "Invalid ID.";
    exit;
}

/* =========================
   FETCH CURRENT USER DATA
========================= */
$sql = "SELECT * FROM tbl_registration WHERE id=$Id";
$result = mysqli_query($conn, $sql);

if (mysqli_num_rows($result) > 0) {
    $row = mysqli_fetch_assoc($result);
} else {
    echo "No user found.";
    exit;
}


/* =========================
   SAFE NUMERIC HANDLER
========================= */
function num($conn, $value)
{
    if (!isset($value) || $value === '') {
        return "NULL";
    }

    return "'" . mysqli_real_escape_string($conn, $value) . "'";
}


/* =========================
   UPDATE USER DETAILS
========================= */
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    /* Personal Details */
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $phone = mysqli_real_escape_string($conn, $_POST['phone']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $dob = mysqli_real_escape_string($conn, $_POST['dob']);
    $address = mysqli_real_escape_string($conn, $_POST['address']);
    $gender = mysqli_real_escape_string($conn, $_POST['gender']);

    /* Education Details */
    $ten_th_year_of_passing = mysqli_real_escape_string(
        $conn,
        $_POST['ten_th_year_of_passing']
    );

    $ten_th_percentage = num(
        $conn,
        $_POST['ten_th_percentage']
    );

    $twelve_th_year_of_passing = mysqli_real_escape_string(
        $conn,
        $_POST['twelve_th_year_of_passing']
    );

    $twelve_th_percentage = num(
        $conn,
        $_POST['twelve_th_percentage']
    );

    /* Graduation Details */
    $graduation = mysqli_real_escape_string(
        $conn,
        $_POST['graduation']
    );

    $graduation_year_of_passing = mysqli_real_escape_string(
        $conn,
        $_POST['graduation_year_of_passing']
    );

    $graduation_percentage = num(
        $conn,
        $_POST['graduation_percentage']
    );

    /* Post-Graduation Details */
    $post_graduation = mysqli_real_escape_string(
        $conn,
        $_POST['post_graduation']
    );

    $post_graduation_year_of_passing = mysqli_real_escape_string(
        $conn,
        $_POST['post_graduation_year_of_passing']
    );

    $post_graduation_percentage = num(
        $conn,
        $_POST['post_graduation_percentage']
    );

    /* Experience Details */
    $experience = mysqli_real_escape_string(
        $conn,
        $_POST['experience']
    );

    $experience_description = mysqli_real_escape_string(
        $conn,
        $_POST['experience_description']
    );

    $skills = mysqli_real_escape_string(
        $conn,
        $_POST['skills']
    );


    /* =========================
       UPDATE QUERY
    ========================= */
    $update_sql = "UPDATE tbl_registration SET

        name='$name',
        phone='$phone',
        email='$email',
        dob='$dob',
        address='$address',
        gender='$gender',

        ten_th_year_of_passing='$ten_th_year_of_passing',
        ten_th_percentage=$ten_th_percentage,

        twelve_th_year_of_passing='$twelve_th_year_of_passing',
        twelve_th_percentage=$twelve_th_percentage,

        graduation='$graduation',
        graduation_year_of_passing='$graduation_year_of_passing',
        graduation_percentage=$graduation_percentage,

        post_graduation='$post_graduation',
        post_graduation_year_of_passing='$post_graduation_year_of_passing',
        post_graduation_percentage=$post_graduation_percentage,

        experience='$experience',
        experience_description='$experience_description',
        skills='$skills'

        WHERE id=$Id";


    if (mysqli_query($conn, $update_sql)) {

        $_SESSION['msg'] = "Details updated successfully.";

        header("location: view-student.php");
        exit;

    } else {

        $_SESSION['msg'] =
            "Error updating record: " . mysqli_error($conn);
    }
}
?>


<!-- =========================
     MAIN CONTENT
========================= -->

<section id="main-content">

    <section class="wrapper">

        <div class="reg-w3">

            <div class="refollowup-card">


                <!-- =========================
                     MAIN HEADER
                ========================= -->

                <div class="refollowup-header">

                    <div class="refollowup-title">

                        <span class="phone-icon">✏️</span>

                        <div>
                            <h2>Update All Details</h2>
                            <p>Update student registration details</p>
                        </div>

                    </div>

                </div>


                <!-- =========================
                     FORM
                ========================= -->

                <form
                    action="update-registration.php?id=<?php echo $Id; ?>"
                    method="POST"
                    class="refollowup-form"
                >


                    <!-- =========================
                         PERSONAL DETAILS
                    ========================= -->

                    <div class="refollowup-header">

                        <div class="refollowup-title">

                            <span class="phone-icon">👤</span>

                            <div>
                                <h2>Personal Details</h2>
                                <p>Personal information</p>
                            </div>

                        </div>

                    </div>


                    <div class="form-row">

                        <div class="form-group">

                            <label>Name</label>

                            <input
                                type="text"
                                name="name"
                                value="<?php echo htmlspecialchars($row['name']); ?>"
                            >

                        </div>


                        <div class="form-group">

                            <label>Mobile No.</label>

                            <input
                                type="text"
                                name="phone"
                                value="<?php echo htmlspecialchars($row['phone']); ?>"
                            >

                        </div>

                    </div>


                    <div class="form-row">

                        <div class="form-group">

                            <label>Email</label>

                            <input
                                type="email"
                                name="email"
                                value="<?php echo htmlspecialchars($row['email']); ?>"
                            >

                        </div>


                        <div class="form-group">

                            <label>Date of Birth</label>

                            <input
                                type="date"
                                name="dob"
                                value="<?php echo htmlspecialchars($row['dob']); ?>"
                            >

                        </div>

                    </div>


                    <div class="form-row">

                        <div class="form-group full-width">

                            <label>Address</label>

                            <textarea
                                name="address"
                                required
                            ><?php echo htmlspecialchars($row['address']); ?></textarea>

                        </div>

                    </div>


                    <div class="form-row">

                        <div class="form-group">

                            <label>Gender</label>

                            <select name="gender">

                                <option
                                    value="Male"
                                    <?php echo ($row['gender'] == 'Male') ? 'selected' : ''; ?>
                                >
                                    Male
                                </option>

                                <option
                                    value="Female"
                                    <?php echo ($row['gender'] == 'Female') ? 'selected' : ''; ?>
                                >
                                    Female
                                </option>

                                <option
                                    value="Other"
                                    <?php echo ($row['gender'] == 'Other') ? 'selected' : ''; ?>
                                >
                                    Other
                                </option>

                            </select>

                        </div>

                    </div>


                    <!-- =========================
                         EDUCATION DETAILS
                    ========================= -->

                    <div class="refollowup-header">

                        <div class="refollowup-title">

                            <span class="phone-icon">🎓</span>

                            <div>
                                <h2>Education Details</h2>
                                <p>Academic qualification details</p>
                            </div>

                        </div>

                    </div>


                    <div class="form-row">

                        <div class="form-group">

                            <label>10th Year of Passing</label>

                            <input
                                type="text"
                                name="ten_th_year_of_passing"
                                value="<?php echo htmlspecialchars($row['ten_th_year_of_passing']); ?>"
                            >

                        </div>


                        <div class="form-group">

                            <label>10th Percentage</label>

                            <input
                                type="text"
                                name="ten_th_percentage"
                                value="<?php echo htmlspecialchars($row['ten_th_percentage']); ?>"
                            >

                        </div>

                    </div>


                    <div class="form-row">

                        <div class="form-group">

                            <label>12th Year of Passing</label>

                            <input
                                type="text"
                                name="twelve_th_year_of_passing"
                                value="<?php echo htmlspecialchars($row['twelve_th_year_of_passing']); ?>"
                            >

                        </div>


                        <div class="form-group">

                            <label>12th Percentage</label>

                            <input
                                type="text"
                                name="twelve_th_percentage"
                                value="<?php echo htmlspecialchars($row['twelve_th_percentage']); ?>"
                            >

                        </div>

                    </div>


                    <!-- =========================
                         GRADUATION DETAILS
                    ========================= -->

                    <div class="refollowup-header">

                        <div class="refollowup-title">

                            <span class="phone-icon">📚</span>

                            <div>
                                <h2>Graduation Details</h2>
                                <p>Graduation qualification details</p>
                            </div>

                        </div>

                    </div>


                    <div class="form-row">

                        <div class="form-group">

                            <label>Graduation</label>

                            <input
                                type="text"
                                name="graduation"
                                value="<?php echo htmlspecialchars($row['graduation']); ?>"
                            >

                        </div>


                        <div class="form-group">

                            <label>Graduation Year of Passing</label>

                            <input
                                type="text"
                                name="graduation_year_of_passing"
                                value="<?php echo htmlspecialchars($row['graduation_year_of_passing']); ?>"
                            >

                        </div>

                    </div>


                    <div class="form-row">

                        <div class="form-group">

                            <label>Graduation Percentage</label>

                            <input
                                type="text"
                                name="graduation_percentage"
                                value="<?php echo htmlspecialchars($row['graduation_percentage']); ?>"
                            >

                        </div>

                    </div>


                    <!-- =========================
                         POST GRADUATION DETAILS
                    ========================= -->

                    <div class="refollowup-header">

                        <div class="refollowup-title">

                            <span class="phone-icon">🎓</span>

                            <div>
                                <h2>Post-Graduation Details</h2>
                                <p>Post-graduation qualification details</p>
                            </div>

                        </div>

                    </div>


                    <div class="form-row">

                        <div class="form-group">

                            <label>Post-Graduation</label>

                            <input
                                type="text"
                                name="post_graduation"
                                value="<?php echo htmlspecialchars($row['post_graduation']); ?>"
                            >

                        </div>


                        <div class="form-group">

                            <label>Post-Graduation Year of Passing</label>

                            <input
                                type="text"
                                name="post_graduation_year_of_passing"
                                value="<?php echo htmlspecialchars($row['post_graduation_year_of_passing']); ?>"
                            >

                        </div>

                    </div>


                    <div class="form-row">

                        <div class="form-group">

                            <label>Post-Graduation Percentage</label>

                            <input
                                type="text"
                                name="post_graduation_percentage"
                                value="<?php echo htmlspecialchars($row['post_graduation_percentage']); ?>"
                            >

                        </div>

                    </div>


                    <!-- =========================
                         EXPERIENCE DETAILS
                    ========================= -->

                    <div class="refollowup-header">

                        <div class="refollowup-title">

                            <span class="phone-icon">💼</span>

                            <div>
                                <h2>Experience Details</h2>
                                <p>Professional experience and skills</p>
                            </div>

                        </div>

                    </div>


                    <div class="form-row">

                        <div class="form-group">

                            <label>Experience</label>

                            <input
                                type="text"
                                name="experience"
                                value="<?php echo htmlspecialchars($row['experience']); ?>"
                            >

                        </div>


                        <div class="form-group">

                            <label>Skills</label>

                            <input
                                type="text"
                                name="skills"
                                value="<?php echo htmlspecialchars($row['skills']); ?>"
                            >

                        </div>

                    </div>


                    <div class="form-row">

                        <div class="form-group full-width">

                            <label>Experience Description</label>

                            <textarea
                                name="experience_description"
                            ><?php echo htmlspecialchars($row['experience_description']); ?></textarea>

                        </div>

                    </div>


                    <!-- =========================
                         SUBMIT
                    ========================= -->

                    <button
                        type="submit"
                        class="submit-btn"
                    >
                        <span>✏️</span>
                        Update All Details
                    </button>


                </form>

            </div>

        </div>

    </section>

</section>


<!-- =========================
     EXISTING JS
========================= -->

<script src="js/bootstrap.js"></script>
<script src="js/jquery.dcjqaccordion.2.7.js"></script>
<script src="js/scripts.js"></script>
<script src="js/jquery.slimscroll.js"></script>
<script src="js/jquery.nicescroll.js"></script>
<script src="js/jquery.scrollTo.js"></script>

</body>
</html>

<?php
ob_end_flush();
?>