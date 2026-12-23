<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);

ob_start();
session_start();

if (!isset($_SESSION['email'])) {
    $_SESSION['msg'] = "You must log in first";
    header('location: login.php');
    exit();
}

require_once 'db_connect.php';
include 'header.php';


// Get client_id from query string
$client_id = isset($_GET['id']) ? intval($_GET['id']) : 0;

if ($client_id <= 0) {
    echo "Invalid client ID.";
    exit();
}


// Fetch client details for editing
$sql = "SELECT * FROM tbl_client WHERE Id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $client_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    $client = $result->fetch_assoc();
} else {
    echo "Client not found.";
    exit();
}


/* =========================================
   FORMAT TERMS
========================================= */

function formatTermsForTextarea($terms) {

    $termsArray = preg_split('/\.\s+|\n/', $terms);

    $formatted = '';

    foreach ($termsArray as $term) {

        $trimmed = trim($term);

        if (!empty($trimmed)) {
            $formatted .= $trimmed . "\n";
        }
    }

    return trim($formatted);
}


/* =========================================
   DECIMAL HELPER
========================================= */

function getDecimal($postArray, $key, $default = 0) {

    return isset($postArray[$key]) && is_numeric($postArray[$key])
        ? floatval($postArray[$key])
        : $default;
}


/* =========================================
   HANDLE FORM SUBMISSION
========================================= */

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Get form values

    $services = $_POST['services'];
    $warranty = $_POST['warranty'];
    $cust_name = $_POST['cust_name'];
    $cust_phone = $_POST['cust_phone'];

    $cust_email = !empty($_POST['cust_email'])
        ? $_POST['cust_email']
        : null;

    $cust_address = $_POST['cust_address'];

    $total_amount = getDecimal(
        $_POST,
        'total_amount',
        0
    );

    $source = $_POST['source'];
    $due_date = $_POST['due_date'];
    $operator_name = $_POST['operator_name'];
    $pest_covered = $_POST['pest_covered'];
    $other_information = $_POST['other_information'];
    $invoice_no = $_POST['invoice_no'];
    $branch = $_POST['branch'];


    // GST related inputs

    $cgst = getDecimal(
        $_POST,
        'cgst',
        0
    );

    $sgst = getDecimal(
        $_POST,
        'sgst',
        0
    );

    $gst_total = getDecimal(
        $_POST,
        'gst_total',
        0
    );

    $final_amount = getDecimal(
        $_POST,
        'final_amount',
        $total_amount
    );

    $gst_number = $_POST['gst_number'] ?? null;

    $gst_invoice_no = $_POST['gst_invoice_no'] ?? null;

    $shipping_address = $_POST['shipping_address'] ?? null;


    /* =========================================
       AUTO GST INVOICE NUMBER
    ========================================= */

    if (
        (floatval($cgst) > 0 || floatval($sgst) > 0)
        &&
        (
            empty($gst_invoice_no)
            ||
            !ctype_digit($gst_invoice_no)
        )
    ) {

        $result = $conn->query(
            "SELECT MAX(CAST(gst_invoice_no AS UNSIGNED)) AS max_no
             FROM tbl_client
             WHERE gst_invoice_no REGEXP '^[0-9]+$'"
        );

        if ($result && $row = $result->fetch_assoc()) {

            $max_no = intval($row['max_no']);

            $next_no =
                $max_no > 0
                ? $max_no + 1
                : 175;

        } else {

            $next_no = 175;
        }

        $gst_invoice_no = strval($next_no);
    }


    /* =========================================
       UPDATE CLIENT
    ========================================= */

    $sql = "UPDATE tbl_client SET
        services = ?,
        warranty = ?,
        cust_name = ?,
        cust_phone = ?,
        cust_email = ?,
        cust_address = ?,
        total_amount = ?,
        source = ?,
        due_date = ?,
        operator_name = ?,
        pest_covered = ?,
        other_information = ?,
        invoice_no = ?,
        branch = ?,
        cgst = ?,
        sgst = ?,
        gst_total = ?,
        final_amount = ?,
        gst_number = ?,
        gst_invoice_no = ?,
        shipping_address = ?
        WHERE Id = ?";


    $stmt = $conn->prepare($sql);

    $stmt->bind_param(
        "ssssssssssssssddddsssi",
        $services,
        $warranty,
        $cust_name,
        $cust_phone,
        $cust_email,
        $cust_address,
        $total_amount,
        $source,
        $due_date,
        $operator_name,
        $pest_covered,
        $other_information,
        $invoice_no,
        $branch,
        $cgst,
        $sgst,
        $gst_total,
        $final_amount,
        $gst_number,
        $gst_invoice_no,
        $shipping_address,
        $client_id
    );


    if ($stmt->execute()) {


        /* =========================================
           CHECK PAYMENT RECORD
        ========================================= */

        $sql_payment_check =
            "SELECT *
             FROM tbl_payment
             WHERE client_id = ?";


        $stmt_payment_check =
            $conn->prepare($sql_payment_check);


        $stmt_payment_check->bind_param(
            "i",
            $client_id
        );


        $stmt_payment_check->execute();


        $payment_result =
            $stmt_payment_check->get_result();


        /* =========================================
           UPDATE PAYMENT
        ========================================= */

        if ($payment_result->num_rows > 0) {

            $sql_payment =
                "UPDATE tbl_payment
                 SET total_amount = ?,
                     due_date = ?
                 WHERE client_id = ?";


            $stmt_payment =
                $conn->prepare($sql_payment);


            $stmt_payment->bind_param(
                "dss",
                $final_amount,
                $due_date,
                $client_id
            );

        }

        /* =========================================
           INSERT PAYMENT
        ========================================= */

        else {

            $sql_payment =
                "INSERT INTO tbl_payment
                 (client_id, total_amount, due_date)
                 VALUES (?, ?, ?)";


            $stmt_payment =
                $conn->prepare($sql_payment);


            $stmt_payment->bind_param(
                "sds",
                $client_id,
                $final_amount,
                $due_date
            );
        } 


        if ($stmt_payment->execute()) {

            echo "<script>
                alert('Updated Successfully');
                window.location.href='view-allclient-details.php?client_id="
                . $client_id .
                "';
            </script>";

            exit();

        } else {

            echo "Error updating payment: "
                . $stmt_payment->error;
        }

    }
    else {

        echo "Error updating client: "
            . $stmt->error;
    }
}

?>


<!-- =========================================
     MINIMAL FUNCTIONAL CSS ONLY
     
     MAIN DESIGN IS FROM YOUR
     REFERENCE CSS
========================================= -->

<style>

.hidden {
    display: none !important;
}

.gst-field {
    transition: all 0.3s ease;
}

#apply_gst {
    width: auto;
    margin-right: 4px;
}

</style>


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

                        <span class="phone-icon">✏️</span>

                        <div>

                            <h2>Update Client</h2>

                            <p>
                                Update client details
                            </p>

                        </div>

                    </div>

                </div>


                <!-- =================================
                     FORM
                ================================== -->

                <form
                    class="refollowup-form"
                    method="post"
                    action=""
                >

                    <div class="form-row">


                        <!-- =================================
                             INVOICE NO
                        ================================== -->

                        <div class="form-group">

                            <label for="invoice_no">
                                Invoice No
                            </label>

                            <input
                                type="text"
                                id="invoice_no"
                                name="invoice_no"
                                value="<?= htmlspecialchars($client['invoice_no']); ?>"
                                required
                            >

                        </div>


                        <!-- =================================
                             BRANCH
                        ================================== -->

                        <div class="form-group">

                            <label for="branch">
                                Branch
                            </label>

                            <select
                                id="branch"
                                name="branch"
                                required
                            >

                                <option value="">
                                    Select Branch
                                </option>

                                <option
                                    value="Bhandara"
                                    <?= $client['branch'] == 'Bhandara' ? 'selected' : '' ?>
                                >
                                    Bhandara
                                </option>

                                <option
                                    value="Bramhapuri"
                                    <?= $client['branch'] == 'Bramhapuri' ? 'selected' : '' ?>
                                >
                                    Bramhapuri
                                </option>

                                <option
                                    value="Nagpur"
                                    <?= $client['branch'] == 'Nagpur' ? 'selected' : '' ?>
                                >
                                    Nagpur
                                </option>

                                <option
                                    value="Chandrapur"
                                    <?= $client['branch'] == 'Chandrapur' ? 'selected' : '' ?>
                                >
                                    Chandrapur
                                </option>

                            </select>

                        </div>


                        <!-- =================================
                             SERVICE
                        ================================== -->

                        <div class="form-group">

                            <label for="services">
                                Service
                            </label>

                            <input
                                type="text"
                                id="services"
                                name="services"
                                value="<?= htmlspecialchars($client['services']); ?>"
                                required
                            >

                        </div>


                        <!-- =================================
                             WARRANTY
                        ================================== -->

                        <div class="form-group">

                            <label for="warranty">
                                Warranty
                            </label>

                            <input
                                type="text"
                                id="warranty"
                                name="warranty"
                                value="<?= htmlspecialchars($client['warranty']); ?>"
                                required
                            >

                        </div>


                        <!-- =================================
                             PEST COVERED
                        ================================== -->

                        <div class="form-group">

                            <label for="pest_covered">
                                Pest Covered
                            </label>

                            <input
                                type="text"
                                id="pest_covered"
                                name="pest_covered"
                                value="<?= htmlspecialchars($client['pest_covered']); ?>"
                            >

                        </div>


                        <!-- =================================
                             SERVICE TERMS
                        ================================== -->

                        <div class="form-group full-width">

                            <label for="other_information">
                                Service Terms and Conditions
                            </label>

                            <textarea
                                id="other_information"
                                name="other_information"
                                rows="4"
                                maxlength="500"
                            ><?= htmlspecialchars($client['other_information']); ?></textarea>

                        </div>


                        <!-- =================================
                             CUSTOMER NAME
                        ================================== -->

                        <div class="form-group">

                            <label for="cust_name">
                                Customer Name
                            </label>

                            <input
                                type="text"
                                id="cust_name"
                                name="cust_name"
                                value="<?= htmlspecialchars($client['cust_name']); ?>"
                                required
                            >

                        </div>


                        <!-- =================================
                             PHONE
                        ================================== -->

                        <div class="form-group">

                            <label for="cust_phone">
                                Phone
                            </label>

                            <input
                                type="text"
                                id="cust_phone"
                                name="cust_phone"
                                value="<?= htmlspecialchars($client['cust_phone']); ?>"
                                required
                            >

                        </div>


                        <!-- =================================
                             EMAIL
                        ================================== -->

                        <div class="form-group">

                            <label for="cust_email">
                                Email
                            </label>

                            <input
                                type="email"
                                id="cust_email"
                                name="cust_email"
                                value="<?= htmlspecialchars($client['cust_email'] ?? ''); ?>"
                            >

                        </div>


                        <!-- =================================
                             ADDRESS
                        ================================== -->

                        <div class="form-group">

                            <label for="cust_address">
                                Address
                            </label>

                            <input
                                type="text"
                                id="cust_address"
                                name="cust_address"
                                value="<?= htmlspecialchars($client['cust_address']); ?>"
                                required
                            >

                        </div>


                        <!-- =================================
                             APPLY GST
                        ================================== -->

                        <div class="form-group full-width">

                            <label
                                style="
                                    display:flex;
                                    align-items:center;
                                    gap:8px;
                                "
                            >

                                <input
                                    type="checkbox"
                                    id="apply_gst"
                                    <?= (
                                        ($client['cgst'] ?? 0) > 0 ||
                                        ($client['sgst'] ?? 0) > 0
                                    ) ? 'checked' : '' ?>
                                >

                                Apply GST
                                (9% CGST + 9% SGST)

                            </label>

                        </div>


                        <!-- =================================
                             AMOUNT WITHOUT GST
                        ================================== -->

                        <div class="form-group">

                            <label for="total_amount">
                                Amount (Without GST)
                            </label>

                            <input
                                type="text"
                                step="0.01"
                                id="total_amount"
                                name="total_amount"
                                value="<?= htmlspecialchars($client['total_amount']); ?>"
                                required
                            >

                        </div>


                        <!-- =================================
                             CGST
                        ================================== -->

                        <div class="form-group gst-field hidden">

                            <label for="cgst">
                                CGST (9%)
                            </label>

                            <input
                                type="text"
                                id="cgst"
                                name="cgst"
                                value="<?= htmlspecialchars($client['cgst'] ?? 0); ?>"
                                readonly
                            >

                        </div>


                        <!-- =================================
                             SGST
                        ================================== -->

                        <div class="form-group gst-field hidden">

                            <label for="sgst">
                                SGST (9%)
                            </label>

                            <input
                                type="text"
                                id="sgst"
                                name="sgst"
                                value="<?= htmlspecialchars($client['sgst'] ?? 0); ?>"
                                readonly
                            >

                        </div>


                        <!-- =================================
                             TOTAL GST
                        ================================== -->

                        <div class="form-group gst-field hidden">

                            <label for="gst_total">
                                Total GST (18%)
                            </label>

                            <input
                                type="text"
                                id="gst_total"
                                name="gst_total"
                                value="<?= htmlspecialchars($client['gst_total'] ?? 0); ?>"
                                readonly
                            >

                        </div>


                        <!-- =================================
                             FINAL AMOUNT
                        ================================== -->

                        <div class="form-group">

                            <label for="final_amount">
                                Final Amount
                            </label>

                            <input
                                type="text"
                                id="final_amount"
                                name="final_amount"
                                value="<?= htmlspecialchars($client['total_amount']); ?>"
                                readonly
                            >

                        </div>


                        <!-- =================================
                             GST NUMBER
                        ================================== -->

                        <div class="form-group gst-field hidden">

                            <label for="gst_number">
                                Customer GST Number
                            </label>

                            <input
                                type="text"
                                id="gst_number"
                                name="gst_number"
                                value="<?= htmlspecialchars($client['gst_number'] ?? '') ?>"
                            >

                        </div>


                        <!-- =================================
                             SHIPPING ADDRESS
                        ================================== -->

                        <div class="form-group gst-field hidden">

                            <label for="shipping_address">
                                Shipping Address
                            </label>

                            <input
                                type="text"
                                id="shipping_address"
                                name="shipping_address"
                                value="<?= htmlspecialchars($client['shipping_address'] ?? '') ?>"
                            >

                        </div>


                        <!-- =================================
                             SOURCE
                        ================================== -->

                        <?php

                        $sources = [
                            'Old Customer',
                            'Customer Reference',
                            'BNI',
                            'Whatsapp',
                            'Brochure',
                            'Banner',
                            'JD',
                            'Architect'
                        ];

                        $currentSource =
                            htmlspecialchars($client['source']);

                        $isCustom =
                            !in_array($currentSource, $sources);

                        ?>

                        <div class="form-group">

                            <label for="source">
                                Source
                            </label>


                            <select
                                id="source"
                                name="source_select"
                                <?= $isCustom ? 'class="hidden"' : '' ?>
                                required
                            >

                                <option value="">
                                    Select Source
                                </option>

                                <?php foreach ($sources as $src): ?>

                                    <option
                                        value="<?= $src ?>"
                                        <?= $currentSource == $src ? 'selected' : '' ?>
                                    >
                                        <?= $src ?>
                                    </option>

                                <?php endforeach; ?>


                                <option
                                    value="Other"
                                    <?= $isCustom ? 'selected' : '' ?>
                                >
                                    Other
                                </option>

                            </select>


                            <input
                                type="text"
                                id="source_other"
                                name="source_other"
                                class="<?= $isCustom ? '' : 'hidden' ?>"
                                placeholder="Please specify other source"
                                value="<?= $isCustom ? $currentSource : '' ?>"
                                <?= $isCustom ? 'required' : '' ?>
                            >


                            <input
                                type="hidden"
                                id="final_source"
                                name="source"
                                value="<?= $currentSource ?>"
                                required
                            >

                        </div>


                        <!-- =================================
                             SERVICE DATE
                        ================================== -->

                        <div class="form-group">

                            <label for="due_date">
                                Service Date
                            </label>

                            <input
                                type="date"
                                id="due_date"
                                name="due_date"
                                value="<?= htmlspecialchars($client['due_date']); ?>"
                                required
                            >

                        </div>


                        <!-- =================================
                             OPERATOR NAME
                        ================================== -->

                        <div class="form-group">

                            <label for="operator_name">
                                Operator Name
                            </label>

                            <input
                                type="text"
                                id="operator_name"
                                name="operator_name"
                                value="<?= htmlspecialchars($client['operator_name']); ?>"
                            >

                        </div>


                        <!-- =================================
                             UPDATE BUTTON
                        ================================== -->

                        <div class="form-group full-width">

                            <button
                                type="submit"
                                class="submit-btn"
                            >
                                ✏️ Update
                            </button>

                        </div>


                    </div>

                </form>

            </div>

        </div>

    </section>

</section>


<!-- =========================================
     JAVASCRIPT
========================================= -->

<script>

/* =========================================
   GST CALCULATION
========================================= */

function calculateGST() {

    const total =
        parseFloat(
            document.getElementById('total_amount').value
        ) || 0;


    const applyGST =
        document.getElementById('apply_gst').checked;


    if (applyGST) {

        const cgst =
            total * 0.09;

        const sgst =
            total * 0.09;

        const gstTotal =
            cgst + sgst;

        const finalAmount =
            total + gstTotal;


        document.getElementById('cgst').value =
            cgst.toFixed(2);


        document.getElementById('sgst').value =
            sgst.toFixed(2);


        document.getElementById('gst_total').value =
            gstTotal.toFixed(2);


        document.getElementById('final_amount').value =
            finalAmount.toFixed(2);


        /*
         * Show GST fields
         */

        document
            .querySelectorAll('.gst-field')
            .forEach(function(el) {

                el.classList.remove('hidden');

            });

    }

    else {

        document.getElementById('cgst').value = '';

        document.getElementById('sgst').value = '';

        document.getElementById('gst_total').value = '';

        document.getElementById('final_amount').value =
            total.toFixed(2);


        /*
         * Hide GST fields
         */

        document
            .querySelectorAll('.gst-field')
            .forEach(function(el) {

                el.classList.add('hidden');

            });

    }

}


/* =========================================
   GST EVENTS
========================================= */

document
    .getElementById('apply_gst')
    .addEventListener(
        'change',
        calculateGST
    );


document
    .getElementById('total_amount')
    .addEventListener(
        'input',
        calculateGST
    );


/* =========================================
   PAGE LOAD GST
========================================= */

window.onload = function() {

    const cgstVal =
        parseFloat(
            document.getElementById('cgst').value
        ) || 0;


    const sgstVal =
        parseFloat(
            document.getElementById('sgst').value
        ) || 0;


    if (
        cgstVal > 0 ||
        sgstVal > 0
    ) {

        document
            .getElementById('apply_gst')
            .checked = true;

    }

    else {

        document
            .getElementById('apply_gst')
            .checked = false;

    }


    calculateGST();

};


/* =========================================
   SOURCE
========================================= */

const sourceSelect =
    document.getElementById('source');


const sourceInput =
    document.getElementById('source_other');


const finalSource =
    document.getElementById('final_source');


sourceSelect?.addEventListener(
    'change',
    function () {

        if (this.value === 'Other') {

            this.classList.add('hidden');

            sourceInput.classList.remove('hidden');

            sourceInput.required = true;

            sourceInput.focus();

            finalSource.value = '';

        }

        else {

            finalSource.value =
                this.value;

        }

    }
);


/* =========================================
   OTHER SOURCE INPUT
========================================= */

sourceInput?.addEventListener(
    'input',
    function () {

        finalSource.value =
            this.value.trim();


        if (
            this.value.trim() === ''
        ) {

            sourceInput.classList.add(
                'hidden'
            );

            sourceInput.required = false;

            sourceSelect.classList.remove(
                'hidden'
            );

            sourceSelect.value = '';

            finalSource.value = '';

        }

    }
);


/* =========================================
   SOURCE ON PAGE LOAD
========================================= */

window.addEventListener(
    'load',
    function () {

        if (
            !sourceSelect.classList.contains(
                'hidden'
            )
        ) {

            finalSource.value =
                sourceSelect.value;

        }

        else {

            finalSource.value =
                sourceInput.value.trim();

        }

    }
);


/* =========================================
   SOURCE ON PAGE LOAD - SECOND CHECK
========================================= */

window.addEventListener(
    'load',
    function () {

        if (
            !sourceSelect.classList.contains(
                'hidden'
            )
        ) {

            finalSource.value =
                sourceSelect.value;

        }

        else {

            finalSource.value =
                sourceInput.value.trim();

        }

    }
);


/* =========================================
   SERVICE TERMS AUTO NUMBERING
========================================= */

const textarea =
    document.getElementById(
        'other_information'
    );


/*
 * First focus
 */

textarea.addEventListener(
    'focus',
    function () {

        if (
            this.value.trim() === ''
        ) {

            this.value = '1. ';

        }

    }
);


/*
 * Enter key
 */

textarea.addEventListener(
    'keydown',
    function(e) {

        if (e.key === 'Enter') {

            e.preventDefault();


            const selectionStart =
                textarea.selectionStart;


            const value =
                textarea.value;


            /*
             * Split text into lines
             */

            let lines =
                value.split('\n');


            /*
             * Current line
             */

            let charCount = 0;

            let currentLineIndex = 0;

            let offsetInLine = 0;


            for (
                let i = 0;
                i < lines.length;
                i++
            ) {

                if (
                    selectionStart <=
                    charCount + lines[i].length
                ) {

                    currentLineIndex = i;

                    offsetInLine =
                        selectionStart -
                        charCount;

                    break;

                }


                charCount +=
                    lines[i].length + 1;

            }


            /*
             * Remove existing numbering
             */

            let cleanLines =
                lines.map(
                    line =>
                        line.replace(
                            /^\d+\.\s*/,
                            ''
                        )
                );


            /*
             * Current line
             */

            const currentLine =
                cleanLines[currentLineIndex];


            const lineStart =
                currentLine.slice(
                    0,
                    offsetInLine
                );


            const lineEnd =
                currentLine.slice(
                    offsetInLine
                );


            /*
             * Split current line
             */

            cleanLines[currentLineIndex] =
                lineStart;


            cleanLines.splice(
                currentLineIndex + 1,
                0,
                lineEnd
            );


            /*
             * Renumber
             */

            const numberedLines =
                cleanLines.map(
                    (line, index) =>
                        (index + 1) +
                        '. ' +
                        line
                );


            /*
             * Rebuild textarea
             */

            textarea.value =
                numberedLines.join('\n');


            /*
             * Cursor position
             */

            let cursorPos = 0;


            for (
                let i = 0;
                i <= currentLineIndex + 1;
                i++
            ) {

                cursorPos +=
                    numberedLines[i].length + 1;

            }


            cursorPos -=
                (
                    numberedLines[
                        currentLineIndex + 1
                    ].length -
                    cleanLines[
                        currentLineIndex + 1
                    ].length -
                    2
                );


            /*
             * Set cursor
             */

            textarea.selectionStart =
                textarea.selectionEnd =
                cursorPos;

        }

    }
);

</script>


<!-- =========================================
     OTHER SCRIPTS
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
ob_end_flush();
?>

