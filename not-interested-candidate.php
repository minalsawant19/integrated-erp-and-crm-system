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

// Handle "Not Interested" action when clicking "View" button
if (isset($_GET['id'])) {
    $Id = intval($_GET['id']);  // Ensure ID is an integer

    // Fetch the data from tbl_registration
    $sql = "SELECT * FROM tbl_registration WHERE id=$Id";
    $result = mysqli_query($conn, $sql);

    if (mysqli_num_rows($result) > 0) {
        $row = mysqli_fetch_assoc($result);

        // Transfer the data to tbl_not_interested_student
        $name = mysqli_real_escape_string($conn, $row['name']);
        $phone = mysqli_real_escape_string($conn, $row['phone']);
        $address = mysqli_real_escape_string($conn, $row['address']);
        $email = mysqli_real_escape_string($conn, $row['email']);
        $experience = mysqli_real_escape_string($conn, $row['experience']);
        $experience_description = mysqli_real_escape_string($conn, $row['experience_description']);  // Added experience_description
        $skills = mysqli_real_escape_string($conn, $row['skills']);
        $dob = mysqli_real_escape_string($conn, $row['dob']);
        $gender = mysqli_real_escape_string($conn, $row['gender']);
        $ten_th = mysqli_real_escape_string($conn, $row['ten_th'] ?? '');
        $ten_th_percentage = is_numeric($row['ten_th_percentage']) ? $row['ten_th_percentage'] : "NULL";
        $ten_th_year_of_passing = mysqli_real_escape_string($conn, $row['ten_th_year_of_passing'] ?? '');
        $twelve_th = mysqli_real_escape_string($conn, $row['twelve_th'] ?? '');
        $twelve_th_percentage = is_numeric($row['twelve_th_percentage']) ? $row['twelve_th_percentage'] : "NULL";
        $twelve_th_year_of_passing = mysqli_real_escape_string($conn, $row['twelve_th_year_of_passing'] ?? '');
        $graduation = mysqli_real_escape_string($conn, $row['graduation'] ?? '');
        $graduation_percentage = is_numeric($row['graduation_percentage']) ? $row['graduation_percentage'] : "NULL";
        $graduation_year_of_passing = mysqli_real_escape_string($conn, $row['graduation_year_of_passing'] ?? '');
        $post_graduation = mysqli_real_escape_string($conn, $row['post_graduation'] ?? '');
        $post_graduation_percentage = is_numeric($row['post_graduation_percentage']) ? $row['post_graduation_percentage'] : "NULL";
        $post_graduation_year_of_passing = mysqli_real_escape_string($conn, $row['post_graduation_year_of_passing'] ?? '');
        
        
        
        // ✅ ADD DUPLICATE CHECK HERE
    $duplicate_check_sql = "SELECT * FROM tbl_agreement WHERE name = '$name' AND phone = '$phone'";
    $duplicate_check_result = mysqli_query($conn, $duplicate_check_sql);

    if (mysqli_num_rows($duplicate_check_result) > 0) {
        echo "<script>alert('This candidate (name & phone) already exists in the agreement.'); window.location.href='view-details.php?id=$Id';</script>";
        exit();
    }
  
  
           $status = 'Not Agreed'; // Missing in your original code    
        // Insert into tbl_not_interested_student (now including experience_description and address)
        $insert_sql = "INSERT INTO tbl_agreement (
            name, phone, email, address, experience, experience_description, skills, dob, gender, 
            ten_th, ten_th_percentage, ten_th_year_of_passing,
            twelve_th, twelve_th_percentage, twelve_th_year_of_passing, graduation, graduation_percentage, 
            graduation_year_of_passing, post_graduation, post_graduation_percentage, post_graduation_year_of_passing,status
        ) VALUES (
            '$name', '$phone', '$email', '$address', '$experience', '$experience_description', '$skills', 
            '$dob', '$gender', '$ten_th',  $ten_th_percentage, '$ten_th_year_of_passing',
            '$twelve_th', $twelve_th_percentage, '$twelve_th_year_of_passing', '$graduation', 
            $graduation_percentage, '$graduation_year_of_passing', '$post_graduation', 
            $post_graduation_percentage, '$post_graduation_year_of_passing','$status'
        )";

        if (mysqli_query($conn, $insert_sql)) {
            // After inserting, delete from tbl_registration
            $delete_sql = "DELETE FROM tbl_registration WHERE id=$Id";
            if (mysqli_query($conn, $delete_sql)) {
                echo "<script>alert('Candidate marked as Not Interested and moved to not interested candidates.'); window.location.href='not-interested-candidate.php';</script>";
            } else {
                echo "Error deleting candidate from tbl_registration: " . mysqli_error($conn);
            }
        } else {
            echo "Error inserting candidate into tbl_not_interested_candidates: " . mysqli_error($conn);
        }
    } else {
        echo "No candidate found with ID $Id";
    }
}

// Update the status to "Not Agreed" where agreement_date is null
$update_status_sql = "UPDATE tbl_agreement SET status = 'Not Agreed' WHERE agreement_date IS NULL";
mysqli_query($conn, $update_status_sql);

// Fetch data from tbl_not_interested_student for display
$sql = "SELECT * FROM tbl_agreement WHERE agreement_date IS NULL ORDER BY `Id` DESC";
$result = mysqli_query($conn, $sql);
$total_count = mysqli_num_rows($result);
?>



    <!-- Main content start -->
  <section id="main-content">

    <div class="view-clients-page">

        <div class="view-clients-header">
            <div class="view-clients-title-wrap">

                <h1 class="view-clients-title">
    PCA Not Agreed Candidates
  <span style="font-size:14px; font-weight:600; margin-left:400px;">
        Total Candidates: <?= $total_count; ?>
    </span>
</h1>
              

            </div>
        </div>

        <div class="view-clients-card">
                
      

                    <!-- Search input field -->
                   <div class="view-client-search-wrap">

    <span class="view-client-search-icon">🔍</span>

    <input type="text"
           id="txt_searchall"
           class="view-client-search"
           placeholder="Search"
           onkeyup="searchTable()" />

</div>
                    <BR>
                    
                    
                   <div class="view-clients-table-wrapper">
     <table class="view-clients-table" id="candidateTable"
       style="table-layout:fixed !important;">
<thead>
    <tr>
        <th>
            Sr. No.
        </th>

        <th style="width:90px !important; min-width:90px !important; max-width:90px !important; padding:8px 4px !important;">Name</th>
<th style="width:90px !important; min-width:90px !important; max-width:90px !important; padding:8px 4px !important;">
    Mobile No.
</th>

    <th style="width:170px !important; min-width:170px !important; max-width:170px !important;">
    Email
</th>

        <th style="width:65px !important; min-width:65px !important; max-width:65px !important; padding:8px 4px !important;">
            Experience
        </th>

        <th>Skills</th>

        <th style="width:60px !important; min-width:60px !important; max-width:60px !important; padding:8px 3px !important;">
            Action
        </th>
    </tr>
</thead>
                            <tbody id="candidateTableBody">
                                <?php
                                if (mysqli_num_rows($result) > 0) {
                                    $srNo = 1;

while ($row = mysqli_fetch_assoc($result)) {
                                        ?>
                                   <tr>
    <td>
        <?= $srNo++; ?>
    </td>

    <td>
        <strong><?= htmlspecialchars($row["name"]); ?></strong>
    </td>

  <td style="width:90px !important; min-width:90px !important; max-width:90px !important; padding:8px 4px !important;">
    <?= htmlspecialchars($row["phone"]); ?>
</td>

   <td style="width:170px !important; min-width:170px !important; max-width:170px !important;">
    <?= htmlspecialchars($row["email"]); ?>
</td>
    <td style="width:65px !important; min-width:65px !important; max-width:65px !important; padding:8px 4px !important;">
        <?= htmlspecialchars($row["experience"]); ?>
    </td>

    <td>
        <?= htmlspecialchars($row["skills"]); ?>
    </td>

    <td style="width:60px !important; min-width:60px !important; max-width:60px !important; padding:8px 3px !important; text-align:center;">
        <a href="view-not-interested.php?id=<?= $row['Id']; ?>"
           class="view-client-view-btn"
           style="min-width:45px !important; padding:0 5px !important;">
            View
        </a>
    </td>
</tr>
                                        <?php
                                    }
                                } else {
                                  echo "<tr><td colspan='7' class='view-client-no-data'>No records found</td></tr>";
                                }
                                ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </section>
    </section>

    <!-- JavaScript for search functionality -->
    <script>
        // Function to search within the table rows
      function searchTable() {
    var input = document.getElementById('txt_searchall');
    var filter = input.value.toLowerCase();
    var table = document.getElementById("candidateTable");
    var rows = table.getElementsByTagName('tbody')[0].getElementsByTagName('tr');

    var serialNo = 1;

    for (var i = 0; i < rows.length; i++) {

        var td = rows[i].getElementsByTagName('td');

        // Skip "No records found" row
        if (td.length < 7) {
            continue;
        }

        var match = false;

        for (var j = 0; j < td.length; j++) {
            var txtValue = td[j].textContent || td[j].innerText;

            if (txtValue.toLowerCase().indexOf(filter) > -1) {
                match = true;
                break;
            }
        }

        if (match) {
            rows[i].style.display = "";

            // Update serial number
            td[0].innerText = serialNo;
            serialNo++;

        } else {
            rows[i].style.display = "none";
        }
    }
}
    </script>
    <script type="text/javascript">
  

</script>
    <script src="js/bootstrap.js"></script>
<script src="js/jquery.dcjqaccordion.2.7.js"></script>
<script src="js/scripts.js"></script>
<script src="js/jquery.slimscroll.js"></script>
<script src="js/jquery.nicescroll.js"></script>
<!--[if lte IE 8]><script language="javascript" type="text/javascript" src="js/flot-chart/excanvas.min.js"></script><![endif]-->
<script src="js/jquery.scrollTo.js"></script>
</body>
</html>

<?php
mysqli_close($conn);
?>