<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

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


/* =========================================================
   FORM SUBMIT
========================================================= */

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submit'])) {

    $company_name = trim($_POST['company_name'] ?? '');
    $location = trim($_POST['location'] ?? '');
    $position_level = trim($_POST['position_level'] ?? '');
    $no_of_positions = (int)($_POST['no_of_positions'] ?? 0);
    $job_profile = trim($_POST['job_profile'] ?? '');
    $job_description = trim($_POST['job_description'] ?? '');
    $skills_required = trim($_POST['skills_required'] ?? '');
    $education = trim($_POST['education'] ?? '');
    $open_date = trim($_POST['open_date'] ?? '');

    /*
     * years_of_experience database me TEXT hai.
     * Fresher ke case me empty string save hogi.
     */
    $years_of_experience = trim($_POST['years_of_experience'] ?? '');


    /* =====================================================
       VALIDATION
    ===================================================== */

    if (
        $company_name === '' ||
        $location === '' ||
        $position_level === '' ||
        $no_of_positions < 1 ||
        $job_profile === '' ||
        $job_description === '' ||
        $skills_required === '' ||
        $education === '' ||
        $open_date === ''
    ) {
        die("Please fill all required fields.");
    }


    /*
     * Experienced select kiya hai to experience required
     */
    if ($position_level === 'Experienced' && $years_of_experience === '') {
        die("Please enter years of experience.");
    }


    /*
     * Fresher ke case me experience empty rahega
     */
    if ($position_level === 'Fresher') {
        $years_of_experience = '';
    }


    /* =====================================================
       INSERT QUERY
    ===================================================== */

    $sql = "INSERT INTO tbl_requirement
            (
                company_name,
                location,
                position_level,
                no_of_positions,
                job_profile,
                job_description,
                skills_required,
                education,
                open_date,
                years_of_experience
            )
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";


    $stmt = mysqli_prepare($conn, $sql);


    if (!$stmt) {
        die("SQL Prepare Error: " . mysqli_error($conn));
    }


    /*
     * Types:
     *
     * company_name       = s
     * location           = s
     * position_level     = s
     * no_of_positions    = i
     * job_profile        = s
     * job_description    = s
     * skills_required    = s
     * education          = s
     * open_date          = s
     * experience         = s
     */

    mysqli_stmt_bind_param(
        $stmt,
        "sssissssss",
        $company_name,
        $location,
        $position_level,
        $no_of_positions,
        $job_profile,
        $job_description,
        $skills_required,
        $education,
        $open_date,
        $years_of_experience
    );


    /* =====================================================
       EXECUTE QUERY
    ===================================================== */

    if (mysqli_stmt_execute($stmt)) {

        mysqli_stmt_close($stmt);
        mysqli_close($conn);

        /*
         * Direct PHP redirect
         */
        header('Location: view-requirement.php');
        exit();

    } else {

        $error = mysqli_stmt_error($stmt);

        mysqli_stmt_close($stmt);
        mysqli_close($conn);

        die("Insert Error: " . $error);
    }
}


include 'header.php';

?>

<!-- =========================================================
     MAIN CONTENT START
========================================================= -->

<section id="main-consultancy-content">

    <section class="out-wrapper">

        <div class="inner-wrapper">

            <div class="universal-form">


                <!-- =================================================
                     HEADER
                ================================================== -->

                <div class="con-form-header">

                    <div class="form-title">

                        <span class="con-form-header-icon">💼</span>

                        <div>
                            <h2>Requirements</h2>
                            <p>Add new job requirement details</p>
                        </div>
                    </div>
                </div>

                <!-- =================================================
                     FORM
                ================================================== -->

                <form
                    action=""
                    method="post"
                    class="con-actual-form"
                >


                    <!-- Company Name + Location -->

                    <div class="con-actual-form-row">

                        <div class="con-actual-form-group">
                            <label>Company Name</label>
                            <input
                                type="text"
                                name="company_name"
                                placeholder="COMPANY NAME"
                                required
                                value=""
                            >
                        </div>


                        <div class="con-actual-form-group">
                            <label>Location</label>
                            <input
                                type="text"
                                name="location"
                                placeholder="Location"
                                required
                                value=""
                            >
                        </div>

                    </div>



                    <!-- Position Level + Experience -->

                    <div class="con-actual-form-row">


                        <div class="con-actual-form-group">

                            <label>Position Level</label>

                            <select
                                id="position_level"
                                name="position_level"
                                required
                            >

                                <option value="">
                                    Select Position Level
                                </option>

                                <option value="Fresher">
                                    Fresher
                                </option>

                                <option value="Experienced">
                                    Experienced
                                </option>

                            </select>

                        </div>



                        <div
                            class="con-actual-form-group"
                            id="experience-container"
                            style="display:none;"
                        >

                            <label>Years of Experience</label>

                            <input
                                type="text"
                                name="years_of_experience"
                                id="years_of_experience"
                                placeholder="YEARS OF EXPERIENCE"
                                value=""
                            >

                        </div>


                    </div>



                    <!-- Number of Positions + Job Profile -->

                    <div class="con-actual-form-row">


                        <div class="con-actual-form-group">

                            <label>Number of Positions</label>

                            <input
                                type="number"
                                name="no_of_positions"
                                placeholder="NUMBER OF POSITIONS"
                                required
                                min="1"
                                value=""
                            >

                        </div>



                        <div class="con-actual-form-group">

                            <label>Job Profile</label>

                            <input
                                type="text"
                                name="job_profile"
                                placeholder="JOB PROFILE"
                                required
                                value=""
                            >

                        </div>


                    </div>



                    <!-- Job Description -->

                    

                        <div class="con-actual-form-group full-width">

                            <label>Job Description</label>

                            <textarea
                                name="job_description"
                                placeholder="JOB DESCRIPTION"
                                required
                                rows="5"
                            ></textarea>

                        </div>

                    



                    <!-- Skills + Education -->

                    <div class="con-actual-form-row">


                        <div class="con-actual-form-group">

                            <label>Education</label>

                            <input
                                type="text"
                                name="education"
                                placeholder="Education"
                                required
                                value=""
                            >

                        </div>


                    



                    <!-- Open Date -->

                    

                        <div class="con-actual-form-group">

                            <label>Open Date</label>

                            <input
                                type="date"
                                name="open_date"
                                required
                            >

                        </div>

                    </div>

                     <div class="con-actual-form-group">

                            <label>Skills Required</label>

                            <input
                                type="text"
                                name="skills_required"
                                placeholder="SKILLS REQUIRED"
                                required
                                value=""
                            >

                        </div>

                    <button
                        type="submit"
                        name="submit"
                        class="form-submit-btn"
                    >

                        <span aria-hidden="true"><i class="fa fa-plus"></i></span>
                        Add Requirement
                    </button>
                </form>
            </div>
        </div>
    </section>
</section>

<!-- =========================================================
     MAIN CONTENT END
========================================================= -->



<!-- =========================================================
     EXISTING JS
========================================================= -->

<script src="js/bootstrap.js"></script>

<script src="js/jquery.dcjqaccordion.2.7.js"></script>

<script src="js/scripts.js"></script>

<script src="js/jquery.slimscroll.js"></script>

<script src="js/jquery.nicescroll.js"></script>


<!--[if lte IE 8]>

<script
    language="javascript"
    type="text/javascript"
    src="js/flot-chart/excanvas.min.js">
</script>

<![endif]-->


<script src="js/jquery.scrollTo.js"></script>



<!-- =========================================================
     POSITION LEVEL JS
========================================================= -->

<script>

document.addEventListener('DOMContentLoaded', function () {

    var positionLevel =
        document.getElementById('position_level');

    var experienceContainer =
        document.getElementById('experience-container');

    var experienceInput =
        document.getElementById('years_of_experience');


    positionLevel.addEventListener('change', function () {

        if (this.value === 'Experienced') {

            experienceContainer.style.display = 'block';

            experienceInput.required = true;

        } else {

            experienceContainer.style.display = 'none';

            experienceInput.required = false;

            experienceInput.value = '';

        }

    });

});

</script>


</body>
</html>
