<?php
session_start();
ob_start();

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


// 1. Validate and sanitize the candidate ID
if (!isset($_GET['id']) || empty($_GET['id'])) {
    echo "Candidate ID not provided.";
    exit();
}

$candidate_id = (int)$_GET['id'];

// 2. Fetch payment data and associate ID 
$query = "SELECT 
            p.*, 
            a.name AS candidate_name, 
            ass.Id AS associate_id 
          FROM tbl_placement p 
          JOIN tbl_agreement a ON p.candidate_id = a.id 
          JOIN tbl_associate ass ON p.company_name = ass.company_name 
          WHERE p.candidate_id = ? 
          LIMIT 1";

$stmt = mysqli_prepare($conn, $query);
mysqli_stmt_bind_param($stmt, "i", $candidate_id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);

if (mysqli_num_rows($result) === 0) {
    echo "No payment record found for the candidate.";
    exit();
}

$row = mysqli_fetch_assoc($result);
$associate_id = $row['associate_id'];

// 3. Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $pay_amount = isset($_POST['company_pay_amount']) ? (float)$_POST['company_pay_amount'] : 0;
    $gst_amount = isset($_POST['company_gst_amount']) ? (float)$_POST['company_gst_amount'] : 0;
    $pay_date = isset($_POST['company_pay_date']) ? trim($_POST['company_pay_date']) : null;
    $pay_remark = isset($_POST['pay_remark']) ? trim($_POST['pay_remark']) : null;
    $pay_date = $pay_date !== '' ? $pay_date : null;

    $update_query = "UPDATE tbl_placement 
                     SET company_pay_amount = ?, company_gst_amount = ?, company_pay_date = ?, pay_remark = ?
                     WHERE candidate_id = ?";
    $update_stmt = mysqli_prepare($conn, $update_query);
    mysqli_stmt_bind_param($update_stmt, "ddssi", $pay_amount, $gst_amount, $pay_date, $pay_remark, $candidate_id);

    if (mysqli_stmt_execute($update_stmt)) {
          // ✅ 4b. Update total_amount in tbl_payment
        $total_amount = $pay_amount + $gst_amount;
        $client_id_str = (string)$candidate_id;

        $update_payment_query = "UPDATE tbl_payment 
                                 SET total_amount = ?
                                 WHERE client_Id = ?";
        $update_payment_stmt = mysqli_prepare($conn, $update_payment_query);
        mysqli_stmt_bind_param($update_payment_stmt, "ds", $total_amount, $client_id_str);
        mysqli_stmt_execute($update_payment_stmt);


        $_SESSION['success'] = "Payment updated successfully.";
        header("Location: view-associate-details.php?id=" . $associate_id);
        exit();
    } else {
        echo "Failed to update payment.";
        error_log("Update error: " . mysqli_error($conn));
    }
}
?>

<style>
  .form-glass {
    background: rgba(255, 255, 255, 0.85);
    backdrop-filter: blur(12px);
    -webkit-backdrop-filter: blur(12px);
    box-shadow: 0 8px 24px rgba(0, 0, 0, 0.2);
    border-radius: 20px;
    padding: 40px 30px;
    width: 100%;
    max-width: 600px;
    margin: 50px auto;
    box-sizing: border-box;
  }

  .form-glass h2 {
    text-align: center;
    margin-bottom: 30px;
    color: #8b5c7e;
    font-size: 29px;
    letter-spacing: 2px;
    text-transform: uppercase;
  }

  .form-row {
    display: flex;
    flex-wrap: wrap;
    gap: 10px;
  }

  .form-group {
    flex: 1 1 100%;
    display: flex;
    flex-direction: column;
  }

  .form-group.full-width {
    margin-top: 0;
    margin-bottom: 0;
  }

  label {
    font-size: 14px;
    color: #333;
    margin-bottom: 6px;
  }

  input, select {
    padding: 12px;
    border-radius: 10px;
    border: 1px solid #8b5c7e;
    background: #fff;
    font-size: 14px;
    transition: border 0.3s ease;
  }

  input:focus, select:focus {
    border-color: #f0bcb4;
    outline: none;
  }

  input[type="submit"] {
    background: #007bff;
    color: white;
    border: none;
    font-size: 16px;
    margin-top: 25px;
    padding: 14px;
    cursor: pointer;
    border-radius: 10px;
    transition: background 0.3s ease;
  }

  input[type="submit"]:hover {
    background: #0056b3;
  }

  

  .w3layouts-main{
    margin-bottom: 25px;
     margin-top:0 !important; 
     padding-bottom: 30px; 
     font-size: 14px;
      width: 600px; 
      margin-left:450px; 
      background: none;
  }

  @media (max-width: 768px) {
  .w3layouts-main {
    margin-left: 0 !important;
    width: 100% !important;
    padding-left: 15px !important;
    padding-right: 15px !important;
    box-sizing: border-box;
  }
  .form-group {
    flex: 1 1 48%;
    display: flex;
    flex-direction: column;
  }

  .form-group.full-width {
    flex: 1 1 100%;
  }
}

</style>

<body>
    <div id="reg-w3">
  <div class="w3layouts-main">
    <form method="POST" action="" class="form-glass">
        <h2>Update Payment for <?= htmlspecialchars($row['candidate_name']); ?></h2> 
        <div class="form-row">
        <div class="form-group">
            <label>Company Pay Amount</label>
            <?php
    $prefill_amount = isset($_GET['amount']) ? (float)$_GET['amount'] : (float)$row['company_pay_amount'];
?>
<input type="number" step="0.01" name="company_pay_amount" id="pay_amount" class="form-control" value="<?= number_format($prefill_amount, 2, '.', ''); ?>" required>


        </div>
        <?php
        $gst_selected = ((float)$row['company_gst_amount'] > 0) ? 'with_gst' : 'no_gst';
        ?>

        <div class="form-group">
            <label>GST Type</label>
            <select id="gst_type" class="form-control">
                <option value="with_gst" <?= $gst_selected === 'with_gst' ? 'selected' : '' ?>>With GST (18%)</option>
                <option value="no_gst" <?= $gst_selected === 'no_gst' ? 'selected' : '' ?>>No GST</option>
            </select>
        </div>

        <div class="form-group">
            <label>Company GST Amount</label>
            <?php
    $prefill_gst = isset($_GET['gst']) ? (float)$_GET['gst'] : (float)$row['company_gst_amount'];
?>
<input type="number" step="0.01" name="company_gst_amount" id="gst_amount" class="form-control"
       value="<?= number_format($prefill_gst, 2, '.', ''); ?>" readonly>

        </div>
        <div class="form-group">
            <label>Company Pay Date</label>
            <input type="date" name="company_pay_date" class="form-control" value="<?= htmlspecialchars($row['company_pay_date']); ?>" required>
        </div>
        <div class="form-group">
            <label>Remark</label>
            <textarea name="pay_remark" class="form-control"><?= htmlspecialchars($row['pay_remark']); ?></textarea>
        </div>
          </div>
          <div class="form-group full-width">
        <button type="submit" class="btn btn-success">Update Payment</button>
        <a href="view-associate-details.php?id=<?= $associate_id; ?>"></a>
    </form>
</div>
</div>
<script>
document.addEventListener('DOMContentLoaded', function () {
    const gstType = document.getElementById('gst_type');
    const gstAmountInput = document.getElementById('gst_amount');
    const payAmountInput = document.getElementById('pay_amount');

    function calculateGST() {
        const payAmount = parseFloat(payAmountInput.value) || 0;
        const gstOption = gstType.value;

        if (gstOption === 'with_gst') {
            const gst = (payAmount * 0.18).toFixed(2);
            gstAmountInput.value = gst;
        } else {
            gstAmountInput.value = '0.00';
        }
    }

    gstType.addEventListener('change', calculateGST);
    payAmountInput.addEventListener('input', calculateGST);
    calculateGST(); // Initial calculation
});
</script>
<script src="js/bootstrap.js"></script>
    <script src="js/jquery.dcjqaccordion.2.7.js"></script>
    <script src="js/scripts.js"></script>
    <script src="js/jquery.slimscroll.js"></script>
    <script src="js/jquery.nicescroll.js"></script>
    <script src="js/jquery.scrollTo.js"></script>
</body>
</html>
<?php ob_end_flush(); ?>
