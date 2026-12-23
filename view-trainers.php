<?php
session_start();
if (!isset($_SESSION['email']) || !isset($_SESSION['role'])) {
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
?>

<body>
    <!-- Main content start -->
    <section id="main-content">
        <section class="wrapper">
            <div class="table-agile-info">
                <div class="panel panel-default">

                    <input type="text" id="txt_searchall" class="form-control search" placeholder="Search">

                    <div class="panel-heading">
                        View Trainers
                    </div>

                    <div class="table-responsive">
                        <table class="table" ui-jq="footable" ui-options='{
                            "paging": {
                                "enabled": true
                            },
                            "filtering": {
                                "enabled": true
                            },
                            "sorting": {
                                "enabled": true
                            }}'>
                            <thead>
                                <tr>
                                    <th>Name</th>
                                    <th>Phone</th>
                                    <th>Email</th>
                                    <th>Address</th>
                                    <th>Education</th>
                                    <th>Expertise</th>
                                    <th>Experience</th>
                                    <th>Batch Count</th>
                                    
                                </tr>
                            </thead>
                            <tbody>
                            <?php
                            // Get the logged-in user's email from session
                            $logged_in_email = $_SESSION['email'];

                            // SQL query to fetch trainer details along with batch count and batch names
                            $sql = "SELECT t.Id AS trainer_id, t.name, t.phone, t.email, t.address, t.education, t.expertise, t.experience,
                                    COUNT(b.Id) AS batch_count, GROUP_CONCAT(b.batch_name SEPARATOR ', ') AS batch_names
                                    FROM tbl_trainers t
                                    LEFT JOIN tbl_batches b ON t.Id = b.trainer_id
                                    WHERE t.email = '$logged_in_email'  -- Filter based on logged-in user email
                                    GROUP BY t.Id
                                    ORDER BY t.Id DESC";

                            $result = mysqli_query($conn, $sql);

                            if (mysqli_num_rows($result) > 0) {
                                // Output data of each row
                                while ($row = mysqli_fetch_assoc($result)) {
                                    ?>
                                    <tr>
                                        <td><?= $row["name"]; ?></td>
                                        <td><?= $row["phone"]; ?></td>
                                        <td><?= $row["email"]; ?></td>
                                        <td><?= $row["address"]; ?></td>
                                        <td><?= $row["education"]; ?></td>
                                        <td><?= $row["expertise"]; ?></td>
                                        <td><?= $row["experience"]; ?></td>
                                        <td><?= $row["batch_count"]; ?></td> <!-- Show batch count -->

                                        
                                    </tr>
                                    <?php
                                }
                            } else {
                                echo "<tr><td colspan='10'>No trainers found</td></tr>";
                            }
                            ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

        </section>
        <!-- Footer -->
        <!--<div class="footer">
            <div class="wthree-copyright">
                <p>© 2017 Visitors. All rights reserved | Design by <a href="http://w3layouts.com">W3layouts</a></p>
            </div>
        </div>-->
        <!-- / Footer -->
    </section>

    <!-- Main content end -->
</section>

<script src="js/bootstrap.js"></script>
<script src="js/jquery.dcjqaccordion.2.7.js"></script>
<script src="js/scripts.js"></script>
<script src="js/jquery.slimscroll.js"></script>
<script src="js/jquery.nicescroll.js"></script>
<script src="js/jquery.scrollTo.js"></script>
<script src="js/search.js"></script>
</body>
</html>
