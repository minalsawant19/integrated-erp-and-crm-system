<?php
session_start();
  if (!isset($_SESSION['email'])) {
  	$_SESSION['msg'] = "You must log in first";
  	header('location:login.php');
  }
  if (isset($_GET['logout'])) {
  	session_destroy();
  	unset($_SESSION['email']);
  	header('location:login.php');
  }
  ?>
<?php
require_once 'db_connect.php';
include 'header.php';
?>
<body>
 <!--main content start-->
     <section id="main-content">
    <div class="view-clients-page">

        <div class="view-clients-header">
            <div class="view-clients-title-wrap">
                <h1 class="view-clients-title">
                    Placed Candidate
                </h1>

                
                
            </div>
        </div>

        <div class="view-clients-card">
                
         <div class="view-client-search-wrap">
    <span class="view-client-search-icon">🔍</span>
    <input type="text"
           id="txt_searchall"
         class="view-client-search search"
           placeholder="Search">
</div>
           <BR>             
        
                  <div class="view-clients-table-wrapper">
<table class="view-clients-table" id="placed-candidate-table">
                                <thead>
                                    <tr>
                                        
                                     <th style="min-width:180px;">Name</th>
<th style="min-width:150px;">Mobile No.</th>
<th style="min-width:240px;">Email</th>
<th style="min-width:170px;">Comapany Name</th>
										<th>Position</th>
										<th>Joining Date</th>
										<th>Package</th>
										<th>Status</th>
										
                                    </tr>
                                </thead>
                                <tbody>
                                <?php
								 $Id = isset($_GET['id']);
							       $sql = "SELECT a.name, a.phone, a.email, p.company_name, p.position, p.joining_date, p.salary_package, a.status
                                FROM tbl_placement p
                                JOIN tbl_agreement a ON p.candidate_id = a.id
                                WHERE p.interview_status = 'Placed' ORDER BY Id DESC
                                
                                
                                
                                "; // Fetch only placed candidates

                        $result = mysqli_query($conn, $sql);
								if (mysqli_num_rows($result) > 0){
									
									while($row=mysqli_fetch_assoc($result)){
								 ?>
                                        <tr>
                                    <td style="min-width:180px;"><?=$row['name'];?></td>
<td style="min-width:150px;"><?=$row['phone'];?></td>
<td style="min-width:240px;"><?=$row['email'];?></td>
<td style="min-width:170px;"><?=$row['company_name'];?></td>
											<td><?=$row['position'];?></td>
											<td><?=$row['joining_date'];?></td>
											<td><?=$row['salary_package'];?></td>
											<td><?=($row['status']); ?></td>
									</tr>

                                       <?php
                                   }
                                } else {
                                    //echo "0 results";
                               }
								
                                ?>
                                </tbody>
                               </table>
                           </div>
                        </div>
                    </div>
                </div>

            </section>
 <!-- footer -->
	 <!--<div class="footer">
		<div class="wthree-copyright">
			<p>© 2017 Visitors. All rights reserved | Design by <a href="http://w3layouts.com">W3layouts</a></p>
		</div>
	</div>-->
  <!-- / footer -->
</section>

<!-- main content end -->
</section>

<script src="js/bootstrap.js"></script>
<script src="js/jquery.dcjqaccordion.2.7.js"></script>
<script src="js/scripts.js"></script>
<script src="js/jquery.slimscroll.js"></script>
<script src="js/jquery.nicescroll.js"></script>
<!--[if lte IE 8]><script language="javascript" type="text/javascript" src="js/flot-chart/excanvas.min.js"></script><![endif]-->
<script src="js/jquery.scrollTo.js"></script>
<script src="js/search.js"></script>

<script>
document
    .getElementById("txt_searchall")
    .addEventListener("input", function () {

        const searchValue = this.value.toLowerCase().trim();

        const rows = document.querySelectorAll(
            "#placed-candidate-table tbody tr"
        );

        rows.forEach(function (row) {

            const rowText = row.textContent.toLowerCase();

            row.style.display =
                rowText.includes(searchValue)
                ? ""
                : "none";
        });

    });
</script>


</body>
</html>