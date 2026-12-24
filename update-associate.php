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

require_once 'db_connect.php';
include 'header.php';

if (isset($_GET['id'])) {
    $id = mysqli_real_escape_string($conn, $_GET['id']);

    // Fetch associate details
    $sql = "SELECT * FROM tbl_associate WHERE Id = $id";
    $result = mysqli_query($conn, $sql);

    if (mysqli_num_rows($result) > 0) {
        $row = mysqli_fetch_assoc($result);

        // Pre-fill form values
        $company_name = $row['company_name'];
        $location = $row['location'];
        $working_domain = $row['working_domain'];
        $working_technology = $row['working_technology'];
        $no_of_employee = $row['no_of_employee'];
        $contact_person = $row['contact_person'];
        $phone = $row['phone'];
        $email = $row['email'];
        $manager_name  = $row['manager_name'] ?? '';
        $manager_phone = $row['manager_phone'] ?? '';
        $manager_email = $row['manager_email'] ?? '';
        $pay_package_fresher = $row['pay_package_fresher'];
        $pay_package_experienced = $row['pay_package_experienced'];
        $sla_agreed = $row['sla_agreed'];
        $pay_for_fresher = $row['pay_for_fresher'];
        $pay_for_experienced = $row['pay_for_experienced'];
        $gst_number = $row['gst_number'] ?? '';
        $shipping_address = $row['shipping_address'] ?? '';
        $invoice_send_text = $row['invoice_send_text'] ?? '';
        $sla_document = $row['sla_document'] ?? '';

        // Auto-generate invoice_number if not set
        if (!empty($row['invoice_number'])) {
            $invoice_number = $row['invoice_number'];
        } else {
            $max1 = 0;
            $max2 = 0;

            $q1 = mysqli_query($conn, "SELECT MAX(CAST(gst_invoice_no AS UNSIGNED)) AS max_no FROM tbl_client WHERE gst_invoice_no REGEXP '^[0-9]+$'");
            if ($q1 && mysqli_num_rows($q1) > 0) {
                $max1 = (int)mysqli_fetch_assoc($q1)['max_no'];
            }

            $q2 = mysqli_query($conn, "SELECT MAX(CAST(invoice_number AS UNSIGNED)) AS max_no FROM tbl_gst_invoice WHERE invoice_number REGEXP '^[0-9]+$'");
            if ($q2 && mysqli_num_rows($q2) > 0) {
                $max2 = (int)mysqli_fetch_assoc($q2)['max_no'];
            }

            $invoice_number = max($max1, $max2) + 1;
        }

    } else {
        echo "No associate found with the given ID.";
        exit();
    }
} else {
    echo "ID parameter is missing.";
    exit();
}
?>


<body>
<!-- Main content start -->
<section id="main-consultancy-content">
    <section class="out-wrapper">
        <div class="inner-wrapper">
            <div class="universal-form">
                <div class="con-form-header">
                    <div class="form-title">
                        <span class="con-form-header-icon" aria-hidden="true"><i class="fa fa-building-o"></i></span>
                        <div>
                            <h2>Update Associate</h2>
                            <p>Edit associate company details</p>
                        </div>
                    </div>
                </div>

                <form action="" method="post" class="con-actual-form" enctype="multipart/form-data">
                    <input type="hidden" name="id" value="<?= htmlspecialchars($id); ?>">

                    <div class="con-actual-form-group">
                        <label for="company_name">Company Name <span>*</span></label>
                        <input id="company_name" type="text" name="company_name" required value="<?= htmlspecialchars($company_name); ?>">
                    </div>
                    <div class="con-actual-form-group">
                        <label for="location">Location <span>*</span></label>
                        <input id="location" type="text" name="location" required value="<?= htmlspecialchars($location); ?>">
                    </div>
                    <div class="con-actual-form-row">
                        <div class="con-actual-form-group">
                            <label for="working_domain">Working Domain <span>*</span></label>
                            <input id="working_domain" type="text" name="working_domain" required value="<?= htmlspecialchars($working_domain); ?>">
                        </div>
                        <div class="con-actual-form-group">
                            <label for="working_technology">Working Technology <span>*</span></label>
                            <input id="working_technology" type="text" name="working_technology" required value="<?= htmlspecialchars($working_technology); ?>">
                        </div>
                    </div>
                    <div class="con-actual-form-row">
                        <div class="con-actual-form-group">
                            <label for="no_of_employee">No. of Employee <span>*</span></label>
                            <input id="no_of_employee" type="text" name="no_of_employee" required value="<?= htmlspecialchars($no_of_employee); ?>">
                        </div>
                        <div class="con-actual-form-group">
                            <label for="contact_person">Contact Person <span>*</span></label>
                            <input id="contact_person" type="text" name="contact_person" required value="<?= htmlspecialchars($contact_person); ?>">
                        </div>
                    </div>
                    <div class="con-actual-form-row">
                        <div class="con-actual-form-group">
                            <label for="phone">Mobile Number <span>*</span></label>
                            <input id="phone" type="text" maxlength="10" name="phone" required value="<?= htmlspecialchars($phone); ?>">
                        </div>
                        <div class="con-actual-form-group">
                            <label for="email">Email <span>*</span></label>
                            <input id="email" type="text" name="email" required value="<?= htmlspecialchars($email); ?>">
                        </div>
                    </div>
                    <div class="con-actual-form-row">
                        <div class="con-actual-form-group">
                            <label for="manager_name">Manager Name</label>
                            <input id="manager_name" type="text" name="manager_name" value="<?= htmlspecialchars($manager_name); ?>">
                        </div>
                        <div class="con-actual-form-group">
                            <label for="manager_phone">Manager Phone</label>
                            <input id="manager_phone" type="text" name="manager_phone" maxlength="10" value="<?= htmlspecialchars($manager_phone); ?>">
                        </div>
                    </div>
                    <div class="con-actual-form-group">
                        <label for="manager_email">Manager Email</label>
                        <input id="manager_email" type="text" name="manager_email" value="<?= htmlspecialchars($manager_email); ?>">
                    </div>
                    <div class="con-actual-form-row">
                        <div class="con-actual-form-group">
                            <label for="pay_package_fresher">Pay Package Fresher <span>*</span></label>
                            <input id="pay_package_fresher" type="text" name="pay_package_fresher" required value="<?= htmlspecialchars($pay_package_fresher); ?>">
                        </div>
                        <div class="con-actual-form-group">
                            <label for="pay_package_experienced">Pay Package Experienced <span>*</span></label>
                            <input id="pay_package_experienced" type="text" name="pay_package_experienced" required value="<?= htmlspecialchars($pay_package_experienced); ?>">
                        </div>
                    </div>
                    <div class="con-actual-form-group">
                        <label for="sla_agreed">SLA Agreed <span>*</span></label>
                        <select id="sla_agreed" name="sla_agreed" required>
                            <option value="YES" <?= ($sla_agreed == 'YES') ? 'selected' : ''; ?>>Yes</option>
                            <option value="NO" <?= ($sla_agreed == 'NO') ? 'selected' : ''; ?>>No</option>
                        </select>
                    </div>
                    <div class="con-actual-form-group">
                        <label for="sla_document">Upload SLA Document</label>
                        <input id="sla_document" type="file" name="sla_document" accept=".pdf,.doc,.docx,.jpg,.png">
                        <?php if (!empty($sla_document)) { ?>
                            <small>Current File: <a href="uploads/sla/<?= htmlspecialchars($sla_document); ?>" target="_blank">View SLA</a></small>
                        <?php } ?>
                    </div>
                    <div class="con-actual-form-row">
                        <div class="con-actual-form-group">
                            <label for="pay_for_fresher">Pay for Fresher <span>*</span></label>
                            <input id="pay_for_fresher" type="text" name="pay_for_fresher" required value="<?= htmlspecialchars($pay_for_fresher); ?>">
                        </div>
                        <div class="con-actual-form-group">
                            <label for="pay_for_experienced">Pay for Experienced <span>*</span></label>
                            <input id="pay_for_experienced" type="text" name="pay_for_experienced" required value="<?= htmlspecialchars($pay_for_experienced); ?>">
                        </div>
                    </div>
                    <div class="con-actual-form-row">
                        <div class="con-actual-form-group">
                            <label for="gst_number">GST Number</label>
                            <input id="gst_number" type="text" name="gst_number" value="<?= htmlspecialchars($gst_number); ?>">
                        </div>
                        <div class="con-actual-form-group">
                            <label for="shipping_address">Shipping Address</label>
                            <input id="shipping_address" type="text" name="shipping_address" value="<?= htmlspecialchars($shipping_address); ?>">
                        </div>
                    </div>
                    <div class="con-actual-form-group">
                        <label for="invoice_number">Invoice Number</label>
                        <input id="invoice_number" type="text" name="invoice_number" value="<?= htmlspecialchars($invoice_number); ?>" readonly>
                    </div>
                    <div class="con-actual-form-group">
                        <label for="invoice_send_text">Invoice Send Text</label>
                        <textarea id="invoice_send_text" name="invoice_send_text" rows="3"><?= htmlspecialchars($invoice_send_text) ?></textarea>
                    </div>
                    <div class="associate-form-actions">
                        <a class="associate-form-cancel" href="view-associate-details.php?id=<?= rawurlencode((string) $id); ?>">
                            <i class="fa fa-times" aria-hidden="true"></i> Cancel
                        </a>
                        <button type="submit" name="update" class="form-submit-btn">
                            <span aria-hidden="true"><i class="fa fa-check"></i></span> Update Details
                        </button>
                    </div>
                </form>

    <?php
    if (isset($_POST['update'])) {
        $id = mysqli_real_escape_string($conn, $_POST['id']);
        $company_name = mysqli_real_escape_string($conn, $_POST['company_name']);
        $location = mysqli_real_escape_string($conn, $_POST['location']);
        $working_domain = mysqli_real_escape_string($conn, $_POST['working_domain']);
        $working_technology = mysqli_real_escape_string($conn, $_POST['working_technology']);
        $no_of_employee = mysqli_real_escape_string($conn, $_POST['no_of_employee']);
        $contact_person = mysqli_real_escape_string($conn, $_POST['contact_person']);
        $phone = mysqli_real_escape_string($conn, $_POST['phone']);
        $email = mysqli_real_escape_string($conn, $_POST['email']);
        $manager_name  = mysqli_real_escape_string($conn, $_POST['manager_name']);
        $manager_phone = mysqli_real_escape_string($conn, $_POST['manager_phone']);
        $manager_email = mysqli_real_escape_string($conn, $_POST['manager_email']);
        $pay_package_fresher = mysqli_real_escape_string($conn, $_POST['pay_package_fresher']);
        $pay_package_experienced = mysqli_real_escape_string($conn, $_POST['pay_package_experienced']);
        $sla_agreed = mysqli_real_escape_string($conn, $_POST['sla_agreed']);
        $pay_for_fresher = mysqli_real_escape_string($conn, $_POST['pay_for_fresher']);
        $pay_for_experienced = mysqli_real_escape_string($conn, $_POST['pay_for_experienced']);
        $gst_number = mysqli_real_escape_string($conn, $_POST['gst_number']);
        $shipping_address = mysqli_real_escape_string($conn, $_POST['shipping_address']);
        $invoice_number = mysqli_real_escape_string($conn, $_POST['invoice_number']);
        $invoice_send_text = mysqli_real_escape_string($conn, $_POST['invoice_send_text']);
        $sla_document_name = $sla_document; // old file keep by default
        
        if (!empty($_FILES['sla_document']['name'])) {

            $allowed_ext = ['pdf','doc','docx','jpg','png'];
            $file_ext = strtolower(pathinfo($_FILES['sla_document']['name'], PATHINFO_EXTENSION));

            if (in_array($file_ext, $allowed_ext)) {

                $sla_document_name = 'SLA_' . $id . '_' . time() . '.' . $file_ext;
                move_uploaded_file(
                    $_FILES['sla_document']['tmp_name'],
                    'uploads/sla/' . $sla_document_name
                );

            } else {
                echo "<script>alert('Invalid SLA file type');</script>";
            }
        }

        $sql = "UPDATE tbl_associate SET 
            company_name = '$company_name',
            location = '$location',
            working_domain = '$working_domain',
            working_technology = '$working_technology',
            no_of_employee = '$no_of_employee',
            contact_person = '$contact_person',
            phone = '$phone',
            email = '$email',
            manager_name = '$manager_name',
            manager_phone = '$manager_phone',
            manager_email = '$manager_email',
            pay_package_fresher = '$pay_package_fresher',
            pay_package_experienced = '$pay_package_experienced',
            sla_agreed = '$sla_agreed',
            pay_for_fresher = '$pay_for_fresher',
            pay_for_experienced = '$pay_for_experienced',
            gst_number = '$gst_number',
            shipping_address = '$shipping_address',
            invoice_number = '$invoice_number',
            invoice_send_text='$invoice_send_text',
            sla_document='$sla_document_name'
            WHERE Id = $id";

        if (mysqli_query($conn, $sql)) {
            echo "<script>alert('Updated Successfully'); window.location.href='view-associate.php';</script>";
        } else {
            echo "Error: " . mysqli_error($conn);
        }
    }
    ?>
            </div>
        </div>
    </section>
</section>

<!--<?php include 'footer.php'; ?>-->

<script src="js/bootstrap.js"></script>
<script src="js/jquery.dcjqaccordion.2.7.js"></script>
<script src="js/scripts.js"></script>
<script src="js/jquery.slimscroll.js"></script>
<script src="js/jquery.nicescroll.js"></script>
<script src="js/jquery.scrollTo.js"></script>
</body>
</html>