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
    header('location:login.php');
    exit();
}

/* =========================
   DATABASE
========================= */
require_once 'db_connect.php';
include 'header.php';

$error = '';

/* =========================
   ADD TRAINER
========================= */
if (isset($_POST['submit'])) {

    $name       = mysqli_real_escape_string($conn, trim($_POST['name'] ?? ''));
    $phone      = mysqli_real_escape_string($conn, trim($_POST['phone'] ?? ''));
    $email      = mysqli_real_escape_string($conn, trim($_POST['email'] ?? ''));
    $address    = mysqli_real_escape_string($conn, trim($_POST['address'] ?? ''));
    $education  = mysqli_real_escape_string($conn, trim($_POST['education'] ?? ''));
    $expertise  = mysqli_real_escape_string($conn, trim($_POST['expertise'] ?? ''));
    $experience = mysqli_real_escape_string($conn, trim($_POST['experience'] ?? ''));

    if (
        empty($name) ||
        empty($phone) ||
        empty($email) ||
        empty($address) ||
        empty($education) ||
        empty($expertise) ||
        empty($experience)
    ) {

        $error = "Please fill all required fields.";

    } else {

        $sql = "INSERT INTO tbl_trainers
                (name, phone, email, address, education, expertise, experience)
                VALUES
                ('$name', '$phone', '$email', '$address', '$education', '$expertise', '$experience')";

        if (mysqli_query($conn, $sql)) {
            echo "<script>
                    alert('Added Successfully');
                    window.location.href='view-trainers.php';
                  </script>";
            exit();
        } else {
            $error = "Error: " . mysqli_error($conn);
        }
    }
}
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

                        <span class="phone-icon">👨‍🏫</span>

                        <div>

                            <h2>Add Trainers</h2>

                            <p>
                                Add new trainer details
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


                    <!-- ERROR -->

                    <?php if (!empty($error)): ?>

                        <div class="alert alert-danger text-center">

                            <?= htmlspecialchars($error); ?>

                        </div>

                    <?php endif; ?>


                    <!-- TRAINER NAME -->

                    <div class="form-group">

                        <label>
                            Trainer Name <span>*</span>
                        </label>

                        <input
                            type="text"
                            name="name"
                            placeholder="Trainer Name"
                            value="<?= htmlspecialchars($_POST['name'] ?? ''); ?>"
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
                                value="<?= htmlspecialchars($_POST['phone'] ?? ''); ?>"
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
                                value="<?= htmlspecialchars($_POST['email'] ?? ''); ?>"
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
                            value="<?= htmlspecialchars($_POST['address'] ?? ''); ?>"
                            required
                        >

                    </div>


                    <!-- EDUCATION + EXPERTISE -->

                    <div class="form-row">


                        <!-- EDUCATION -->

                        <div class="form-group">

                            <label>
                                Education <span>*</span>
                            </label>

                            <input
                                type="text"
                                name="education"
                                placeholder="Education"
                                value="<?= htmlspecialchars($_POST['education'] ?? ''); ?>"
                                required
                            >

                        </div>


                        <!-- EXPERTISE -->

                        <div class="form-group">

                            <label>
                                Expertise <span>*</span>
                            </label>

                            <input
                                type="text"
                                name="expertise"
                                placeholder="Expertise"
                                value="<?= htmlspecialchars($_POST['expertise'] ?? ''); ?>"
                                required
                            >

                        </div>

                    </div>


                    <!-- EXPERIENCE -->

                    <div class="form-group">

                        <label>
                            Experience <span>*</span>
                        </label>

                        <input
                            type="text"
                            name="experience"
                            placeholder="Experience"
                            value="<?= htmlspecialchars($_POST['experience'] ?? ''); ?>"
                            required
                        >

                    </div>


                    <!-- SUBMIT -->

                    <button
                        type="submit"
                        name="submit"
                        class="submit-btn"
                    >

                        <span>➕</span>

                        Add Trainer

                    </button>


                </form>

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
?>