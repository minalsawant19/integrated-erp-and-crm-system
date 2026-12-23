<?php
session_start();

/* =========================
   LOGIN CHECK
========================= */
if (!isset($_SESSION['email'])) {
    $_SESSION['msg'] = "You must log in first";
    header('Location: login.php');
    exit();
}

/* =========================
   LOGOUT
========================= */
if (isset($_GET['logout'])) {
    session_destroy();
    unset($_SESSION['email']);
    header('Location: login.php');
    exit();
}

/* =========================
   DATABASE
========================= */
require_once 'db_connect.php';
include 'header.php';

/* =========================
   GET COMPLAINT ID
========================= */
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    echo "<script>
        alert('Invalid complaint ID.');
        window.location.href='view-complaint-details.php';
    </script>";
    exit();
}

$complaint_id = intval($_GET['id']);

/* =========================
   FETCH COMPLAINT DETAILS
========================= */

$sql = "SELECT 
            c.Id,
            c.details,
            c.complaint_date,
            cl.cust_name,
            cl.services,
            cl.cust_phone,
            cl.cust_address,
            cl.due_date,
            cl.operator_name,
            rc.resolver_name,
            rc.resolve_date
        FROM tbl_complaints c
        JOIN tbl_client cl 
            ON c.client_id = cl.Id
        LEFT JOIN tbl_resolved_complaints rc 
            ON c.Id = rc.client_id 
            AND rc.complaint_date = c.complaint_date
        WHERE c.Id = ?
        LIMIT 1";

$stmt = $conn->prepare($sql);

if (!$stmt) {
    die("Database error: " . $conn->error);
}

$stmt->bind_param("i", $complaint_id);
$stmt->execute();

$result = $stmt->get_result();

if ($result->num_rows > 0) {

    $complaint = $result->fetch_assoc();

} else {

    echo "<script>
        alert('Complaint not found.');
        window.location.href='view-complaint-details.php';
    </script>";
    exit();
}

$stmt->close();


/* =========================
   UPDATE COMPLAINT
========================= */

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update'])) {

    $updated_details = trim($_POST['details'] ?? '');
    $updated_complaint_date = trim($_POST['complaint_date'] ?? '');

    /* Required validation */

    if ($updated_details === '' || $updated_complaint_date === '') {

        echo "<script>
            alert('Please fill all required fields.');
        </script>";

    } else {

        $updateSql = "
            UPDATE tbl_complaints 
            SET 
                details = ?,
                complaint_date = ?
            WHERE Id = ?
        ";

        $updateStmt = $conn->prepare($updateSql);

        if (!$updateStmt) {

            echo "<script>
                alert('Database error: " . addslashes($conn->error) . "');
            </script>";

        } else {

            $updateStmt->bind_param(
                "ssi",
                $updated_details,
                $updated_complaint_date,
                $complaint_id
            );

            if ($updateStmt->execute()) {

                echo "<script>
                    alert('Complaint updated successfully');
                    window.location.href='view-complaint-details.php?id={$complaint_id}';
                </script>";

                exit();

            } else {

                echo "<script>
                    alert('Update failed: " . addslashes($updateStmt->error) . "');
                </script>";
            }

            $updateStmt->close();
        }
    }
}
?>




<!-- =========================================================
     MAIN CONTENT
========================================================= -->

<section id="main-content">

    <section class="wrapper">

      <div class="reg-w3">

    <div class="refollowup-card">


                <!-- =================================================
                     HEADER
                ================================================== -->

               <div class="refollowup-header">

    <div class="refollowup-title">

        <span class="phone-icon">
            📝
        </span>

                        <div>

                            <h2>
                                Update Complaint
                            </h2>

                            <p>
                                Update complaint details
                            </p>

                        </div>

                    </div>

                </div>


                <!-- =================================================
                     FORM
                ================================================== -->

              <form
    action=""
    method="post"
    class="refollowup-form"
>

                    <!-- COMPLAINT DETAILS -->

                  <div class="form-group">

                        <label for="details">
                            Complaint Details
                            <span class="required">*</span>
                        </label>

                        <textarea
                            name="details"
                            id="details"
                            rows="5"
                            required
                            placeholder="Enter complaint details"
                        ><?= htmlspecialchars($complaint['details'] ?? ''); ?></textarea>

                    </div>


                    <!-- COMPLAINT DATE -->

                   <div class="form-group">

                        <label for="complaint_date">
                            Complaint Date
                            <span class="required">*</span>
                        </label>

                        <input
                            type="date"
                            name="complaint_date"
                            id="complaint_date"
                            value="<?= htmlspecialchars($complaint['complaint_date'] ?? ''); ?>"
                            required
                        >

                    </div>


                    <!-- BUTTONS -->

                   <div style="display: flex; gap: 12px; align-items: center; flex-wrap: nowrap;">

    <button
        type="submit"
        name="update"
        class="submit-btn"
    >
        <span>✓</span>
        Update Complaint
    </button>

    <a
        href="view-complaint-details.php?id=<?= intval($complaint['Id']); ?>"
        class="refollowup-back-btn"
    >
        <span>←</span>
        Back to Details
    </a>

</div>
                    


                </form>

            </div>

        </div>

    </section>

</section>


<!-- =========================================================
     JAVASCRIPT
========================================================= -->

<script src="js/bootstrap.js"></script>

<script src="js/jquery.dcjqaccordion.2.7.js"></script>

<script src="js/scripts.js"></script>

<script src="js/jquery.slimscroll.js"></script>

<script src="js/jquery.nicescroll.js"></script>

<script src="js/jquery.scrollTo.js"></script>


</body>
</html>

<?php
$conn->close();
?>