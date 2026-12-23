<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
session_start();
ob_start();

if (!isset($_SESSION['email'])) {
    header('Location: login.php');
    exit();
}

require_once 'db_connect.php';
include 'header.php';

if (!isset($_GET['id'])) {
    die("Invalid request: ID missing.");
}

$id = intval($_GET['id']);

$query = "SELECT * FROM tbl_agreement WHERE Id = $id";
$result = mysqli_query($conn, $query);

if (!$result || mysqli_num_rows($result) == 0) {
    die("Record not found.");
}

$data = mysqli_fetch_assoc($result);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $fields = [
        'name',
        'email',
        'phone',
        'dob',
        'agreement_date',
        'gender',
        'ten_th',
        'ten_th_percentage',
        'ten_th_year_of_passing',
        'twelve_th',
        'twelve_th_percentage',
        'twelve_th_year_of_passing',
        'graduation',
        'graduation_percentage',
        'graduation_year_of_passing',
        'post_graduation',
        'post_graduation_percentage',
        'post_graduation_year_of_passing',
        'address',
        'shipping_address',
        'gst_number',
        'experience',
        'skills',
        'experience_description',
        'status'
    ];

     $updates = [];

    $decimalFields = [
        'ten_th_percentage',
        'twelve_th_percentage',
        'graduation_percentage',
        'post_graduation_percentage'
    ];

    $status = $_POST['status'] ?? '';

    // Validate agreement status
    $allowedStatuses = [
        'Agreed',
        'Not Agreed',
        'Blacklisted'
    ];

    if (!in_array($status, $allowedStatuses, true)) {
        die("Invalid agreement status.");
    }

    // DOB is NOT NULL in the database
    $dob = trim($_POST['dob'] ?? '');

    if ($dob === '') {
        die("Date of Birth is required.");
    }

    // Validate percentage fields before updating
    foreach ($decimalFields as $field) {

        $percentage = trim($_POST[$field] ?? '');

        if ($percentage !== '') {

            if (
                !is_numeric($percentage) ||
                (float)$percentage < 0 ||
                (float)$percentage > 100
            ) {
                die(
                    "Invalid percentage for " .
                    htmlspecialchars($field, ENT_QUOTES, 'UTF-8')
                );
            }
        }
    }

    foreach ($fields as $field) {

        $value = trim($_POST[$field] ?? '');

        /*
        |--------------------------------------------------------------------------
        | AGREEMENT DATE
        |--------------------------------------------------------------------------
        */
        if ($field === 'agreement_date') {

            if ($status === 'Agreed' && $value !== '') {

                $value = mysqli_real_escape_string($conn, $value);
                $updates[] = "agreement_date = '$value'";

            } else {

                $updates[] = "agreement_date = NULL";
            }

            continue;
        }

        /*
        |--------------------------------------------------------------------------
        | PERCENTAGE FIELDS
        |--------------------------------------------------------------------------
        */
        if (in_array($field, $decimalFields, true)) {

            if ($value === '') {

                // Blank percentage will be stored as SQL NULL
                $updates[] = "$field = NULL";

            } else {

                // Save a valid numeric percentage
                $updates[] = "$field = " . (float)$value;
            }

            continue;
        }

        /*
        |--------------------------------------------------------------------------
        | OPTIONAL FIELDS THAT ALLOW NULL
        |--------------------------------------------------------------------------
        */
        if (
            in_array($field, ['shipping_address', 'gst_number'], true)
            && $value === ''
        ) {
            $updates[] = "$field = NULL";
            continue;
        }

        /*
        |--------------------------------------------------------------------------
        | OTHER FIELDS
        |--------------------------------------------------------------------------
        */
        $value = mysqli_real_escape_string($conn, $value);

        $updates[] = "$field = '$value'";
    }

    $update_sql = "UPDATE tbl_agreement SET "
                . implode(', ', $updates)
                . " WHERE Id = $id";

    if (mysqli_query($conn, $update_sql)) {

        header("Location: view-agreement-student.php");
        exit();

    } else {

        echo "Update failed: " .
             htmlspecialchars(mysqli_error($conn), ENT_QUOTES, 'UTF-8');
    }
}
?>

<body>

<section id="main-content">
<section class="wrapper">

<div class="reg-w3">

    <div class="refollowup-card">

        <!-- Header -->
        <div class="refollowup-header">

            <div class="refollowup-title">

                <span class="phone-icon">✏️</span>

                <div>
                    <h2>Edit Student Agreement</h2>
                    <p>Update student agreement details</p>
                </div>

            </div>

        </div>

        <!-- Form -->
        <form method="post" class="refollowup-form">

            <!-- Personal Information -->
            <h3>Personal Information</h3>

            <div class="form-row">

                <div class="form-group">
                    <label>Name</label>

                    <input type="text"
                           name="name"
                           value="<?= htmlspecialchars($data['name']) ?>"
                           required>
                </div>

                <div class="form-group">
                    <label>Email</label>

                    <input type="email"
                           name="email"
                           value="<?= htmlspecialchars($data['email']) ?>"
                           required>
                </div>

                <div class="form-group">
                    <label>Phone</label>

                    <input type="text"
                           name="phone"
                           value="<?= htmlspecialchars($data['phone']) ?>"
                           required>
                </div>

                <div class="form-group">
                    <label>Date of Birth</label>

                    <input type="date"
                           name="dob"
                           value="<?= htmlspecialchars($data['dob']) ?>">
                </div>

                <div class="form-group">
                    <label>Agreement Date</label>

                    <input type="date"
       name="agreement_date"
       id="agreement_date"
       value="<?= htmlspecialchars($data['agreement_date'] ?? '') ?>"
       <?= ($data['status'] ?? '') !== 'Agreed' ? 'disabled' : '' ?>>
                </div>

                <div class="form-group">
                    <label>Gender</label>

                    <select name="gender">

                        <option value="Male"
                            <?= $data['gender'] === 'Male' ? 'selected' : '' ?>>
                            Male
                        </option>

                        <option value="Female"
                            <?= $data['gender'] === 'Female' ? 'selected' : '' ?>>
                            Female
                        </option>

                        <option value="Other"
                            <?= $data['gender'] === 'Other' ? 'selected' : '' ?>>
                            Other
                        </option>

                    </select>
                </div>

            </div>


            <!-- 10th Details -->
            <h3>10th Details</h3>

            <div class="form-row">

                <div class="form-group">

                    <label>Board</label>

                    <input type="text"
                           name="ten_th"
                           value="<?= htmlspecialchars($data['ten_th']) ?>">
                </div>

                <div class="form-group">

                    <label>Percentage</label>

                    <input type="number"
                           step="0.01"
                           name="ten_th_percentage"
                           value="<?= htmlspecialchars($data['ten_th_percentage']) ?>">
                </div>

                <div class="form-group">

                    <label>Year of Passing</label>

                    <input type="text"
                           name="ten_th_year_of_passing"
                           value="<?= htmlspecialchars($data['ten_th_year_of_passing']) ?>">
                </div>

            </div>


            <!-- 12th Details -->
            <h3>12th Details</h3>

            <div class="form-row">

                <div class="form-group">

                    <label>Board</label>

                    <input type="text"
                           name="twelve_th"
                           value="<?= htmlspecialchars($data['twelve_th']) ?>">
                </div>

                <div class="form-group">

                    <label>Percentage</label>

                    <input type="number"
                           step="0.01"
                           name="twelve_th_percentage"
                           value="<?= htmlspecialchars($data['twelve_th_percentage']) ?>">
                </div>

                <div class="form-group">

                    <label>Year of Passing</label>

                    <input type="text"
                           name="twelve_th_year_of_passing"
                           value="<?= htmlspecialchars($data['twelve_th_year_of_passing']) ?>">
                </div>

            </div>


            <!-- Graduation -->
            <h3>Graduation</h3>

            <div class="form-row">

                <div class="form-group">

                    <label>Degree</label>

                    <input type="text"
                           name="graduation"
                           value="<?= htmlspecialchars($data['graduation']) ?>">
                </div>

                <div class="form-group">

                    <label>Percentage</label>

                    <input type="number"
                           step="0.01"
                           name="graduation_percentage"
                           value="<?= htmlspecialchars($data['graduation_percentage']) ?>">
                </div>

                <div class="form-group">

                    <label>Year of Passing</label>

                    <input type="text"
                           name="graduation_year_of_passing"
                           value="<?= htmlspecialchars($data['graduation_year_of_passing']) ?>">
                </div>

            </div>


            <!-- Post Graduation -->
            <h3>Post Graduation</h3>

            <div class="form-row">

                <div class="form-group">

                    <label>Degree</label>

                    <input type="text"
                           name="post_graduation"
                           value="<?= htmlspecialchars($data['post_graduation']) ?>">
                </div>

                <div class="form-group">

                    <label>Percentage</label>

                    <input type="number"
                           step="0.01"
                           name="post_graduation_percentage"
                           value="<?= htmlspecialchars($data['post_graduation_percentage']) ?>">
                </div>

                <div class="form-group">

                    <label>Year of Passing</label>

                    <input type="text"
                           name="post_graduation_year_of_passing"
                           value="<?= htmlspecialchars($data['post_graduation_year_of_passing']) ?>">
                </div>

            </div>


            <!-- Experience & Skills -->
            <h3>Experience & Skills</h3>

            <div class="form-row">

                <div class="form-group">

                    <label>Experience</label>

                    <input type="text"
                           name="experience"
                           value="<?= htmlspecialchars($data['experience']) ?>">
                </div>

                <div class="form-group">

                    <label>Experience Description</label>

                    <textarea name="experience_description"
                              rows="1"><?= htmlspecialchars($data['experience_description']) ?></textarea>
                </div>

                <div class="form-group">

                    <label>Skills</label>

                    <textarea name="skills"
                              rows="3"><?= htmlspecialchars($data['skills']) ?></textarea>
                </div>

            </div>


            <!-- Address & Other Details -->
            <h3>Address & Other Details</h3>

            <div class="form-row">

                <div class="form-group">

                    <label>Address</label>

                    <textarea name="address"
                              rows="2"><?= htmlspecialchars($data['address']) ?></textarea>
                </div>

                <div class="form-group">

                    <label>Shipping Address</label>

                    <input type="text"
                           name="shipping_address"
                           value="<?= htmlspecialchars($data['shipping_address']) ?>">
                </div>

                <div class="form-group">

                    <label>GST Number</label>

                    <input type="text"
                           name="gst_number"
                           value="<?= htmlspecialchars($data['gst_number']) ?>">
                </div>

                <div class="form-group">

                    <label>Agreement Status</label>

                    <select name="status" id="agreement_status">

                        <option value="Agreed"
                            <?= $data['status'] === 'Agreed' ? 'selected' : '' ?>>
                            Agreed
                        </option>

                        <option value="Not Agreed"
                            <?= $data['status'] === 'Not Agreed' ? 'selected' : '' ?>>
                            Not Agreed
                        </option>

                    </select>

                </div>

            </div>


            <!-- Submit -->
            <button name="submit"
                    type="submit"
                    class="submit-btn">

                <span>✏️</span>
                Update

            </button>

        </form>

    </div>

</div>

</section>
</section>
<!-- =========================================================
     AGREEMENT DATE JAVASCRIPT
========================================================= -->

<script>

function toggleAgreementDate() {

    const status =
        document.getElementById(
            'agreement_status'
        );

    const agreementDate =
        document.getElementById(
            'agreement_date'
        );


    if (!status || !agreementDate) {
        return;
    }


    if (status.value === 'Agreed') {

        agreementDate.disabled = false;
        agreementDate.required = true;

    } else {

        agreementDate.value = '';
        agreementDate.disabled = true;
        agreementDate.required = false;
    }
}


document.addEventListener(
    'DOMContentLoaded',
    function () {

        const status =
            document.getElementById(
                'agreement_status'
            );


        if (status) {

            status.addEventListener(
                'change',
                toggleAgreementDate
            );

            toggleAgreementDate();
        }

    }
);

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

<?php ob_end_flush(); ?>