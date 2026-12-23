<?php
session_start();

/* =========================
   LOGIN CHECK
========================= */
if (!isset($_SESSION['email'])) {
    header("Location: login.php");
    exit();
}

/* =========================
   DATABASE
========================= */
require_once 'db_connect.php';

/* =========================
   FORM SUBMIT
========================= */
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $branch_id   = intval($_POST['branch_id']);
    $material_id = intval($_POST['material_id']);
    $qty         = floatval($_POST['quantity']);
    $reason      = mysqli_real_escape_string($conn, $_POST['reason']);
    $user        = $_SESSION['email'];

    if ($qty <= 0) {
        die("Quantity must be greater than 0");
    }

    $insert = "INSERT INTO stock_adjustments
               (branch_id, material_id, quantity, reason, adjusted_by)
               VALUES
               ($branch_id, $material_id, $qty, '$reason', '$user')";

    if (mysqli_query($conn, $insert)) {

        echo "<script>
            alert('Stock Reduced Successfully');
            window.location='view_stock.php';
        </script>";

        exit();

    } else {

        echo "Error: " . mysqli_error($conn);
    }
}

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

                        <span class="phone-icon">⚠️</span>

                        <div>

                            <h2>Miscellaneous Stock</h2>

                            <p>
                                Physical Less / Reduce Stock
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

                    <!-- BRANCH -->

                    <div class="form-group">

                        <label>
                            Branch <span>*</span>
                        </label>

                        <select
                            name="branch_id"
                            required
                        >

                            <option value="">
                                Select Branch
                            </option>

                            <?php
                            $bq = mysqli_query(
                                $conn,
                                "SELECT id,name FROM branches"
                            );

                            while ($b = mysqli_fetch_assoc($bq)) {
                            ?>

                                <option value="<?= htmlspecialchars($b['id']); ?>">
                                    <?= htmlspecialchars($b['name']); ?>
                                </option>

                            <?php
                            }
                            ?>

                        </select>

                    </div>


                    <!-- MATERIAL -->

                    <div class="form-group">

                        <label>
                            Material <span>*</span>
                        </label>

                        <select
                            name="material_id"
                            required
                        >

                            <option value="">
                                Select Material
                            </option>

                            <?php
                            $mq = mysqli_query(
                                $conn,
                                "SELECT id,name FROM materials"
                            );

                            while ($m = mysqli_fetch_assoc($mq)) {
                            ?>

                                <option value="<?= htmlspecialchars($m['id']); ?>">
                                    <?= htmlspecialchars($m['name']); ?>
                                </option>

                            <?php
                            }
                            ?>

                        </select>

                    </div>


                    <!-- QUANTITY -->

                    <div class="form-group">

                        <label>
                            Quantity (Reduce) <span>*</span>
                        </label>

                        <input
                            type="number"
                            step="0.001"
                            name="quantity"
                            placeholder="Enter quantity to reduce"
                            required
                        >

                    </div>


                    <!-- REASON -->

                    <div class="form-group">

                        <label>
                            Reason
                        </label>

                        <input
                            type="text"
                            name="reason"
                            placeholder="Damage / Missing / Expired / Physical mismatch"
                        >

                    </div>


                    <!-- SUBMIT -->

                    <button
                        type="submit"
                        class="submit-btn"
                    >

                        <span>⚠️</span>

                        Reduce Stock

                    </button>


                    <!-- CANCEL -->

                    <a
                        href="stock-history-table.php"
                        class="submit-btn"
                        style="text-decoration:none; display:block; text-align:center; margin-top:10px;"
                    >
                        Cancel
                    </a>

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

<script src="js/search.js"></script>

</body>
</html>

<?php
mysqli_close($conn);
?>