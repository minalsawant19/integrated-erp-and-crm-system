<?php 
session_start(); 

if (!isset($_SESSION['email'])) { 
    $_SESSION['msg'] = "You must log in first"; 
    header('location:login.php'); 
    exit(); 
} 

if (isset($_GET['logout'])) { 
    session_destroy(); 
    unset($_SESSION['email']); 
    header('location:login.php'); 
    exit(); 
} 

require_once 'db_connect.php'; 
include 'header.php'; 

if (isset($_GET['id']) && isset($_GET['status'])) { 
    $interview_id = intval($_GET['id']); 
    $status = mysqli_real_escape_string($conn, $_GET['status']); 

    // If the status is "Rejected", show rejection reason form 
    if ($status == 'Rejected') { 

        // Check if the form has been submitted
        if ($_SERVER['REQUEST_METHOD'] == 'POST') { 

            $rejection_reason = mysqli_real_escape_string(
                $conn, 
                $_POST['rejection_reason']
            ); 

            // Update interview status and rejection reason
            $sql = "UPDATE tbl_placement  
                    SET interview_status = 'Rejected', 
                        rejection_reason = '$rejection_reason'  
                    WHERE interview_id = $interview_id"; 

            if (mysqli_query($conn, $sql)) { 

                echo "<script>
                    alert('Candidate rejected successfully.'); 
                    window.location.href='view-interview-schedule-student.php';
                </script>"; 

            } else { 

                echo "Error rejecting interview: " . mysqli_error($conn); 

            } 
        } 

    } else { 

        // For other statuses
        $sql = "UPDATE tbl_placement 
                SET interview_status = '$status' 
                WHERE interview_id = $interview_id"; 

        if (mysqli_query($conn, $sql)) { 

            echo "<script>
                alert('Status updated successfully.'); 
                window.location.href='view-interview-schedule-student.php';
            </script>"; 

        } else { 

            echo "Error updating status: " . mysqli_error($conn); 

        } 
    } 
} 

mysqli_close($conn); 
?>


<?php if (isset($status) && $status == 'Rejected'): ?>

<section id="main-content">
    <section class="wrapper">

        <div class="reg-w3">

            <div class="refollowup-card">

                <!-- HEADER -->
                <div class="refollowup-header">

                    <div class="refollowup-title">

                        <span class="phone-icon">📞</span>

                        <div>
                            <h2>Reject Candidate</h2>
                            <p>Provide the reason for rejecting this candidate</p>
                        </div>

                    </div>

                </div>


                <!-- FORM -->
                <form action="" method="post" class="refollowup-form">

                    <div class="form-row">

                        <div class="form-group full-width">

                            <label for="rejection_reason">
                                Rejection Reason
                            </label>

                            <textarea
                                id="rejection_reason"
                                name="rejection_reason"
                                placeholder="Enter rejection reason"
                                required
                            ></textarea>

                        </div>

                    </div>


                    <div class="form-row">

                        <div class="form-group full-width">

                            <button
                                name="submit"
                                type="submit"
                                class="submit-btn"
                            >
                                ❌ Reject Candidate
                            </button>

                        </div>

                    </div>

                </form>

            </div>

        </div>

    </section>
</section>

<?php endif; ?>