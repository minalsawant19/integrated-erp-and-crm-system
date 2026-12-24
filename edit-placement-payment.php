<?php
session_start();

if (!isset($_SESSION['email'])) {
    header('location:login.php');
    exit();
}

require_once 'db_connect.php';

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    die("Invalid candidate ID");
}

$candidate_id = (int)$_GET['id'];


$redirect_from = $_GET['from'] ?? 'agreement';

$associate_id = isset($_GET['associate_id'])
    ? (int)$_GET['associate_id']
    : 0;

if ($redirect_from === 'associate' && $associate_id > 0) {

    $back_url = 'view-associate-details.php?id=' . $associate_id;

} else {

    $redirect_from = 'agreement';
    $back_url = 'view-agreement-details.php?id=' . $candidate_id;
}

$message = "";

// FETCH PLACEMENT
$sql = "SELECT * FROM tbl_placement
        WHERE candidate_id = ?
        AND interview_status = 'Placed'
        ORDER BY interview_id DESC
        LIMIT 1";

$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "i", $candidate_id);
mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);

if (!$placement = mysqli_fetch_assoc($result)) {
    die("Placement record not found");
}

$interview_id = (int)$placement['interview_id'];

// FETCH PAYMENT RECORDS
$payment_sql = "SELECT * FROM tbl_payment
                WHERE client_Id = ?
                AND interview_id = ?
                AND status != 'defaulted'";

$stmt2 = mysqli_prepare($conn, $payment_sql);
mysqli_stmt_bind_param($stmt2, "ii", $candidate_id, $interview_id);
mysqli_stmt_execute($stmt2);

$payment_result = mysqli_stmt_get_result($stmt2);

$payments = [];

while ($payment = mysqli_fetch_assoc($payment_result)) {
    $payments[$payment['payment_type']] = $payment;
}

// BASE AMOUNT
$company_base = (float)$placement['company_pay_amount'];
$candidate_base = (float)$placement['candidate_pay_amount'];

// CHECK GST
$company_gst_checked =
    (float)$placement['company_gst_amount'] > 0;

$candidate_gst_checked =
    (float)$placement['candidate_gst_amount'] > 0;


// SAVE FORM
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $salary = $_POST['salary_package'];
    $joining_date = $_POST['joining_date'];
    $payment_type = $_POST['payment_type'];

    $company_base = (float)($_POST['company_pay_amount'] ?? 0);
    $candidate_base = (float)($_POST['candidate_pay_amount'] ?? 0);

    $company_gst_checked = isset($_POST['company_gst_applicable']);
    $candidate_gst_checked = isset($_POST['candidate_gst_applicable']);

    $company_gst = $company_gst_checked
        ? round($company_base * 0.18, 2)
        : 0;

    $candidate_gst = $candidate_gst_checked
        ? round($candidate_base * 0.18, 2)
        : 0;

    $company_total = $company_base + $company_gst;
    $candidate_total = $candidate_base + $candidate_gst;

    mysqli_begin_transaction($conn);

    try {

        // UPDATE PLACEMENT
        $update = mysqli_prepare($conn, "
            UPDATE tbl_placement SET
                salary_package = ?,
                joining_date = ?,
                payment_type = ?,
                company_pay_amount = ?,
                company_gst_amount = ?,
                candidate_pay_amount = ?,
                candidate_gst_amount = ?
            WHERE interview_id = ?
        ");

        mysqli_stmt_bind_param(
            $update,
            "sssddddi",
            $salary,
            $joining_date,
            $payment_type,
            $company_base,
            $company_gst,
            $candidate_base,
            $candidate_gst,
            $interview_id
        );

        if (!mysqli_stmt_execute($update)) {
            throw new Exception(mysqli_error($conn));
        }

        // UPDATE OR INSERT PAYMENT
        $payment_types = [
            'Company Pay' => [
                'enabled' => in_array($payment_type, ['Company Pay', 'Both Pay']),
                'total' => $company_total,
                'date' => $_POST['company_pay_date'] ?? null
            ],
            'Candidate Pay' => [
                'enabled' => in_array($payment_type, ['Candidate Pay', 'Both Pay']),
                'total' => $candidate_total,
                'date' => $_POST['candidate_pay_date'] ?? null
            ]
        ];

        foreach ($payment_types as $type => $data) {

           if (!$data['enabled']) {
    continue;
}

if ($data['total'] <= 0) {
    throw new Exception("$type amount must be greater than zero");
}

$check = mysqli_prepare($conn, "
    SELECT Id, paid_amount, tds_amount, tds_paid
    FROM tbl_payment
    WHERE client_Id = ?
    AND interview_id = ?
    AND payment_type = ?
    AND status != 'defaulted'
    ORDER BY Id ASC
");

mysqli_stmt_bind_param(
    $check,
    "iis",
    $candidate_id,
    $interview_id,
    $type
);

mysqli_stmt_execute($check);

$existing = mysqli_stmt_get_result($check);

if (mysqli_num_rows($existing) > 0) {

    // Update ALL matching payment records
    while ($old = mysqli_fetch_assoc($existing)) {

        $payment_id = (int)$old['Id'];

        $paid = (float)$old['paid_amount'];
        $tds = (float)$old['tds_amount'];
        $tds_paid = (int)$old['tds_paid'];

        $tds_deduct = ($tds_paid == 0) ? $tds : 0;

        $new_due = max(
            $data['total'] - $paid - $tds_deduct,
            0
        );

        $update_payment = mysqli_prepare($conn, "
            UPDATE tbl_payment
            SET
                total_amount = ?,
                due_amount = ?,
                due_date = ?
            WHERE Id = ?
        ");

        mysqli_stmt_bind_param(
            $update_payment,
            "ddsi",
            $data['total'],
            $new_due,
            $data['date'],
            $payment_id
        );

        if (!mysqli_stmt_execute($update_payment)) {
            throw new Exception(mysqli_error($conn));
        }
    }

} else {

    // Insert if no payment exists

    $insert = mysqli_prepare($conn, "
        INSERT INTO tbl_payment
        (
            client_Id,
            interview_id,
            payment_type,
            total_amount,
            paid_amount,
            due_amount,
            due_date,
            status
        )
        VALUES (?, ?, ?, ?, 0, ?, ?, 'active')
    ");

    mysqli_stmt_bind_param(
        $insert,
        "iisdds",
        $candidate_id,
        $interview_id,
        $type,
        $data['total'],
        $data['total'],
        $data['date']
    );

    if (!mysqli_stmt_execute($insert)) {
        throw new Exception(mysqli_error($conn));
    }
}
        }

        mysqli_commit($conn);

        echo "<script>
            alert('Placement and payment details updated successfully');
            window.location.href = " . json_encode($back_url) . ";
        </script>";
        exit();

    } catch (Exception $e) {

        mysqli_rollback($conn);

        $message = $e->getMessage();
    }
}

// Refresh existing values for displaying the form
$company_pay_date = $payments['Company Pay']['due_date'] ?? '';
$candidate_pay_date = $payments['Candidate Pay']['due_date'] ?? '';

include 'header.php';
?>


<section id="main-consultancy-content">
<section class="out-wrapper">

<div class="inner-wrapper">

    <div class="universal-form">

        <!-- HEADER -->
        <div class="con-form-header">

            <div class="form-title">

                <span class="con-form-header-icon">✏️</span>

                <div>
                    <h2>Edit Placement & Payment Details</h2>
                    <p>Update placement and payment information</p>
                </div>

            </div>

        </div>

        <?php if ($message): ?>
            <div class="alert alert-danger">
                <?= htmlspecialchars($message); ?>
            </div>
        <?php endif; ?>

        <!-- FORM -->
        <form method="POST" class="con-actual-form">

            <!-- PLACEMENT DETAILS -->
            <h3>Placement Information</h3>

            <div class="con-actual-form-row">

                <div class="con-actual-form-group">
                    <label>Salary Package</label>

                    <input type="text"
                           name="salary_package"
                           value="<?= htmlspecialchars($placement['salary_package']); ?>"
                           required>
                </div>

                <div class="con-actual-form-group">
                    <label>Joining Date</label>

                    <input type="date"
                           name="joining_date"
                           value="<?= htmlspecialchars($placement['joining_date']); ?>"
                           required>
                </div>

                <div class="con-actual-form-group">
                    <label>Payment Type</label>

                    <select name="payment_type"
                            id="payment_type"
                            required>

                        <option value="Company Pay"
                            <?= $placement['payment_type'] == 'Company Pay' ? 'selected' : ''; ?>>
                            Company Pay
                        </option>

                        <option value="Candidate Pay"
                            <?= $placement['payment_type'] == 'Candidate Pay' ? 'selected' : ''; ?>>
                            Candidate Pay
                        </option>

                        <option value="Both Pay"
                            <?= $placement['payment_type'] == 'Both Pay' ? 'selected' : ''; ?>>
                            Both Pay
                        </option>

                    </select>
                </div>

            </div>


            <!-- COMPANY PAYMENT -->
            <div id="company_fields">

                <h3>Company Payment Details</h3>

                <div class="con-actual-form-row">

                    <div class="con-actual-form-group">
                        <label>Company Base Amount (₹)</label>

                        <input type="text"
                               step="0.01"
                               min="0"
                               name="company_pay_amount"
                               id="company_amount"
                               value="<?= $company_base; ?>">
                    </div>

                    <div class="con-actual-form-group">
                        <label>Company Payment Due Date</label>

                        <input type="date"
                               name="company_pay_date"
                               value="<?= htmlspecialchars($company_pay_date); ?>">
                    </div>

                    <div class="con-actual-form-group">
                        <label>Apply GST 18%</label>

                        <label>
                            <input type="checkbox"
                                   name="company_gst_applicable"
                                   id="company_gst"
                                   <?= $company_gst_checked ? 'checked' : ''; ?>>
                            Apply GST
                        </label>
                    </div>

                </div>

                <div class="con-actual-form-row">

                    <div class="con-actual-form-group">
                        <label>GST Amount</label>
                        <input type="text"
                               id="company_gst_value"
                               value="0.00"
                               readonly>
                    </div>

                    <div class="con-actual-form-group">
                        <label>Total Company Amount</label>
                        <input type="text"
                               id="company_total"
                               value="0.00"
                               readonly>
                    </div>

                </div>

            </div>


            <!-- CANDIDATE PAYMENT -->
            <div id="candidate_fields">

                <h3>Candidate Payment Details</h3>

                <div class="con-actual-form-row">

                    <div class="con-actual-form-group">
                        <label>Candidate Base Amount (₹)</label>

                        <input type="text"
                               step="0.01"
                               min="0"
                               name="candidate_pay_amount"
                               id="candidate_amount"
                               value="<?= $candidate_base; ?>">
                    </div>

                    <div class="con-actual-form-group">
                        <label>Candidate Payment Due Date</label>

                        <input type="date"
                               name="candidate_pay_date"
                               value="<?= htmlspecialchars($candidate_pay_date); ?>">
                    </div>

                    <div class="con-actual-form-group">
                        <label>Apply GST 18%</label>

                        <label>
                            <input type="checkbox"
                                   name="candidate_gst_applicable"
                                   id="candidate_gst"
                                   <?= $candidate_gst_checked ? 'checked' : ''; ?>>
                            Apply GST
                        </label>
                    </div>

                </div>

                <div class="on-actual-form-row">

                    <div class="con-actual-form-group">
                        <label>GST Amount</label>

                        <input type="text"
                               id="candidate_gst_value"
                               value="0.00"
                               readonly>
                    </div>

                    <div class="con-actual-form-group">
                        <label>Total Candidate Amount</label>

                        <input type="text"
                               id="candidate_total"
                               value="0.00"
                               readonly>
                    </div>

                </div>

            </div>


            <!-- BUTTONS -->
             <div class="associate-form-actions"> 
            <button type="submit"
                    class="form-submit-btn">
                <span>✏️</span>
                Update Payment
            </button>

            <a href="view-agreement-details.php?id=<?= $candidate_id; ?>"
               class="associate-form-cancel">
                Cancel
            </a>
        </form>
    </div>
</div>
</section>
</section>


<script>


function calculate() {

    let company = parseFloat(
        document.getElementById('company_amount').value
    ) || 0;

    let candidate = parseFloat(
        document.getElementById('candidate_amount').value
    ) || 0;

    // Company GST
    let cgst = document.getElementById('company_gst').checked
        ? company * 0.18 : 0;

    let companyTotal = company + cgst;

    document.getElementById('company_gst_value').value =
        cgst.toFixed(2);

    document.getElementById('company_total').value =
        companyTotal.toFixed(2);


    // Candidate GST
    let candgst = document.getElementById('candidate_gst').checked
        ? candidate * 0.18 : 0;

    let candidateTotal = candidate + candgst;

    document.getElementById('candidate_gst_value').value =
        candgst.toFixed(2);

    document.getElementById('candidate_total').value =
        candidateTotal.toFixed(2);
}


function toggleFields() {

    let type = document.getElementById('payment_type').value;

    document.getElementById('company_fields').style.display =
        ['Company Pay', 'Both Pay'].includes(type) ? 'block' : 'none';

    document.getElementById('candidate_fields').style.display =
        ['Candidate Pay', 'Both Pay'].includes(type) ? 'block' : 'none';
}

document.getElementById('company_amount').addEventListener('input', calculate);
document.getElementById('candidate_amount').addEventListener('input', calculate);
document.getElementById('company_gst').addEventListener('change', calculate);
document.getElementById('candidate_gst').addEventListener('change', calculate);
document.getElementById('payment_type').addEventListener('change', toggleFields);

calculate();
toggleFields();

</script>
</body>
</html>
