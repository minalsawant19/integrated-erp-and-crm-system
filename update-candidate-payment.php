<?php
session_start();
ob_start();

// Ensure user is logged in
if (!isset($_SESSION['email'])) {
    $_SESSION['msg'] = "You must log in first";
    header('Location: login.php');
    exit();
}

// Include your DB connection and header
require_once 'db_connect.php';
include 'header.php';


// Validate payment ID
if (!isset($_GET['payment_id']) || !is_numeric($_GET['payment_id'])) {
    die("Invalid payment ID.");
}

$payment_id = (int)$_GET['payment_id'];

// Fetch payment details
$sql = "SELECT p.*, a.name, a.Id as candidate_id
        FROM tbl_payment p
        JOIN tbl_agreement a ON p.client_Id = a.Id
        WHERE p.Id = ?";
$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "i", $payment_id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);

if (mysqli_num_rows($result) === 0) {
    die("Payment not found.");
}

$payment = mysqli_fetch_assoc($result);
$candidate_id = $payment['candidate_id'];

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $paid_amount = isset($_POST['paid_amount']) ? (float)$_POST['paid_amount'] : 0;
    $payment_date = $_POST['payment_date'];
    $payment_gateway = $_POST['payment_gateway'];
    $status = $_POST['status'];
    $remark = $_POST['remark'];

    $update_sql = "UPDATE tbl_payment 
                   SET paid_amount = ?, payment_date = ?, payment_gateway = ?, status = ?, remark = ?
                   WHERE Id = ?";
    $stmt = mysqli_prepare($conn, $update_sql);
    mysqli_stmt_bind_param($stmt, "dssssi", $paid_amount, $payment_date, $payment_gateway, $status, $remark, $payment_id);

    if (mysqli_stmt_execute($stmt)) {
        $_SESSION['success'] = "Candidate payment updated successfully.";
        header("Location: view-candidate-details.php?id=" . $candidate_id);
        exit();
    } else {
        echo "Error updating payment: " . mysqli_error($conn);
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
        <h2>Update Payment for <?= htmlspecialchars($payment['name']) ?></h2>
            <div class="form-group">
                <label>Paid Amount</label>
                <input type="number" step="0.01" name="paid_amount" class="form-control"
                       value="<?= htmlspecialchars($payment['paid_amount']); ?>" required>
            </div>
            <div class="form-group">
                <label>Payment Date</label>
                <input type="date" name="payment_date" class="form-control"
                       value="<?= htmlspecialchars($payment['payment_date']); ?>">
            </div>
            <div class="form-group">
                <label>Payment Gateway</label>
                <input type="text" name="payment_gateway" class="form-control"
                       value="<?= htmlspecialchars($payment['payment_gateway']); ?>">
            </div>
            <div class="form-group">
                <label>Status</label>
                <select name="status" class="form-control">
                    <?php
                    // possible statuses, adapt to your table’s enum
                    $statuses = ['active', 'defaulted', 'pending', 'paid']; 
                    foreach ($statuses as $st) {
                        $sel = ($payment['status'] === $st) ? 'selected' : '';
                        echo "<option value=\"" . htmlspecialchars($st) . "\" $sel>" . ucfirst($st) . "</option>";
                    }
                    ?>
                </select>
            </div>
            <button type="submit" class="btn btn-primary">Update Payment</button>
            <a href="view_candidate_payments.php?client_Id=<?= urlencode($client_Id); ?>" class="btn btn-secondary">Cancel</a>
        </form>
    </div>
    </div>
    <script src="js/bootstrap.js"></script>
    <script src="js/jquery.dcjqaccordion.2.7.js"></script>
    <script src="js/scripts.js"></script>
    <script src="js/jquery.slimscroll.js"></script>
    <script src="js/jquery.nicescroll.js"></script>
    <script src="js/jquery.scrollTo.js"></script>
</body>
</html>

<?php
// End output buffering
ob_end_flush();
?>
