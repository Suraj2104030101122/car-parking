<?php
session_start();
error_reporting(0);
include('includes/dbconnection.php');

if(isset($_POST['submit']))
  {
    $contactno=$_POST['contactno'];
    $email=$_POST['email'];

        $query=mysqli_query($con,"select ID from tbladmin where  Email='$email' and MobileNumber='$contactno' ");
    $ret=mysqli_fetch_array($query);
    if($ret>0){
      $_SESSION['contactno']=$contactno;
      $_SESSION['email']=$email;
     header('location:reset-password.php');
    }
    else{
  
      echo "<script>alert('Invalid Details. Please try again.');</script>";
    }
  }
  ?>

<!-- partial:index.partial.html -->
<!DOCTYPE html>
<html>
<head>
	<title>forgot-password</title>
	<style>
		.LogoContainer{
			display: flex;
		}
		#park{
			color: #f09929;
			 font-size: 40px;
			 padding-top:10px;
			 padding-left:4px;
			 font-weight: bold;
		}
	</style>
	<link rel="stylesheet" href="./style.css">
	<link rel="stylesheet" type="text/css" href="slide navbar style.css">
<link href="https://fonts.googleapis.com/css2?family=Jost:wght@500&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css" integrity="sha512-z3gLpd7yknf1YoNbCzqRKc4qyor8gaKU1qmn+CShxbuBusANI9QpRohGBreCFkKxLhei6S9CQXFEbbKuqLg0DA==" crossorigin="anonymous" referrerpolicy="no-referrer" />
</head>
<body>
	<div class="LoginPageContainer">
		<div class="LoginPageInnerContainer">
			<div class="ImageContianer">
				<img src="parking-area.png" class="GroupImage">
			</div>
			<div class="LoginFormContainer">
				<div class="LoginFormInnerContainer">
					<div class="LogoContainer">
						<img src="parking-area.png" class="logo"><div id="park"> Parkspot</div>
					</div>
					<header class="header">forgot-password</header>
					<header class="subHeader">Welcome to <b>Parkspot!</b> <span style ="color:white";>Please Enter your Details</span></header>
	
					<form method="post">
						<div class="inputContainer">
							<label class="label" for="emailAddress"><i class="fa-solid fa-envelope"></i><span>Email
									Address</span></label>
							<input  type="text" name="email" placeholder="Email" autofocus required="true" class="input" >
						</div>
						<div class="inputContainer">
							<label class="label" for="emailAddress">
							<i class="fa-solid fa-phone"></i><span>Mobile Number</span></label>
							<input type="text"  class="input" name="contactno" placeholder="Mobile Number" required="true">
						</div>
						<div class="OptionsContainer">
							<div class="checkboxContainer">
								
							</div>
							<a href="index.php" class="ForgotPasswordLink">signin</a>
						</div>
						<button class="LoginButton" type="submit" name="login">Reset</button>

                        
                        </div>
					</form>
				</div>
			</div>
		</div>
	</div>
</body>
</html>
<!-- partial -->
  
</body>
</html>
