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



<!--main content start-->
<div class="reg-w3">
<div class="w3layouts-main" style="
    margin-bottom: 25px;
    margin-top: 50px;
    padding-bottom: 30px;">
    
	<h2>Registration</h2>
			
	<form action="" method="post">
	
	   <label for="name">Name :</label>
	  <input type="text" class="ggg" id="name" name="name" placeholder="NAME" required="">
	        <label for="email">Email :</label>
			<input type="email" name="email" id="email" class="ggg" placeholder="E-MAIL" required="">

			<label for="phone">Phone :</label>
			<input maxlength="10" type="phone" id="phone" name="phone" class="ggg"  placeholder="PHONE" required="">
			
			<label for="address">Address :</label>
			<input type="text" class="ggg" id="address" name="address" placeholder="Address" >
         
                     <label for="experience">Experience :</label>        
			                <div class="ggg" id="experience"><br>
			                    <select name="experience" style="width: 385px;width: 385px;padding-top: 15px;background-color:#bf889a;border:1px solid #fff;color:#fff;height: 52px;padding-left: 15px;padding-bottom: 15px;">
			                        
			                        <option value="" selected required>Select</option>
                                    
                                    
									<option value="Fresher">Fresher</option>
									
									<option value="Experience">Experience</option>
									
								</select>
								
							</div><br>
			<label for="dob">Date Of Birth :</label>		
		<input type="date" class="ggg" id="dob" name="dob" placeholder="DateOfBirth" required="">
        
        <label for="PostGraduation_Course">Post Graduation Course :</label>
        <input type="text" class="ggg" id="PostGraduation_Course" name="PostGraduation_Course" id="date" placeholder="Post Graduation Course" required="">
     
     <label for="PostGraduation_Percentage">Post Graduation Percentage :</label>   
		<input type="text" class="ggg" id="PostGraduation_Percentage" name="PostGraduation_Percentage"  placeholder="Post Graduation Percentage" required="">
 
    <label for="PostGraduation_YrOfPassing">Post Graduation Year Of Passing :</label>
		<input type="text" class="ggg" id="PostGraduation_YrOfPassing" name="PostGraduation_YrOfPassing" placeholder="Post Graduation Year Of Passing" required="">

		
			<label for="skills">Skills :</label>
			 <input type="text" class="ggg" id="skills" name="skills" placeholder="Skills" value="">
			<div class="clearfix"></div>
				
			<input name="submit" type="submit"  class="primary-btn" value="Submit">
			<?php
	
		if(isset($_POST['submit'])){
			$name=$_POST['name'];
			$email=$_POST['email'];
			$phone=$_POST['phone'];
			$address=$_POST['address'];
			$PostGraduation_Percentage=$_POST['PostGraduation_Percentage'];
			$PostGraduation_Course=$_POST['PostGraduation_Course'];
			$PostGraduation_YrOfPassing=$_POST['PostGraduation_YrOfPassing'];
			$experience=$_POST['experience'];
			$dob = $_POST['dob'];
			$skills=$_POST['skills'];
			
		$sql="INSERT INTO tbl_registration(name,email,phone,address,PostGraduation_Percentage,PostGraduation_Course,PostGraduation_YrOfPassing,experience,dob,skills)
			VALUES('$name','$email','$phone','$address','$PostGraduation_Percentage','$PostGraduation_Course','$PostGraduation_YrOfPassing','$experience','$dob','$skills')";
			if(mysqli_query($conn,$sql)){
			?> <script>alert("Added Successfully");
			window.location.href= 'view-student.php';
			</script>
			<?php
			}else{
				echo "Error:" .$sql. "<br>" .mysqli_error($conn);
			}
		}
		mysqli_close($conn);
		?>
    </form>

</div>
 </div>
</section>

 <!-- footer -->
	<!--	  <div class="footer">
			<div class="wthree-copyright">
			  <p>© 2017 Visitors. All rights reserved | Design by <a href="http://w3layouts.com">W3layouts</a></p>
			</div>
		  </div>   -->
  <!-- / footer -->
</section>
<!--main content end-->
</section>
<script src="js/bootstrap.js"></script>
<script src="js/jquery.dcjqaccordion.2.7.js"></script>
<script src="js/scripts.js"></script>
<script src="js/jquery.slimscroll.js"></script>
<script src="js/jquery.nicescroll.js"></script>
<!--[if lte IE 8]><script language="javascript" type="text/javascript" src="js/flot-chart/excanvas.min.js"></script><![endif]-->
<script src="js/jquery.scrollTo.js"></script>
</body>
</html>
