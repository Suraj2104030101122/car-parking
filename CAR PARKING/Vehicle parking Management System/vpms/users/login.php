<?php
session_start();
//error_reporting(0);
include('includes/dbconnection.php');
if(isset($_POST['login']))
  {
    $emailcon=$_POST['emailcont'];
    $password=md5($_POST['password']);
    $query=mysqli_query($con,"select ID,MobileNumber from tblregusers where  (Email='$emailcon' || MobileNumber='$emailcon') && Password='$password' ");
    $ret=mysqli_fetch_array($query);
    if($ret>0){
      $_SESSION['vpmsuid']=$ret['ID'];
      $_SESSION['vpmsumn']=$ret['MobileNumber'];
     header('location:dashboard.php');
    }
    else{
  
    echo "<script>alert('Invalid Details.');</script>";
    }
  }
  ?>

<!DOCTYPE html>
<html>
<head>
	<title>VPMS Sign in</title>
	<link rel="stylesheet" href="./style.css">
	<style>
		.LogoContainer{
			display: flex;
		}
		#park{
			color: #f09929;
			 font-size: 40px;
			 padding-top:10px;
			 font-weight: bold;
			 padding-left:4px;
		}
		.Text{
			color:white;
		}
	</style>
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
					<header class="header">Log in</header>
					<header class="subHeader">Welcome to <b>Parkspot!</b><span class="Text"> Please Enter your Details</span></header>
	
					<form method="post">
						<div class="inputContainer">
							<label class="label" for="emailAddress"><i class="fa-solid fa-envelope"></i><span>Email
									Address</span></label>
							<input type="text" name="emailcont" required="true" class="input"  placeholder="Registered Email or Contact Number">
						</div>
						<div class="inputContainer">
							<label class="label" for="emailAddress">
								<i class="fa-solid fa-lock"></i><span>Password</span></label>
							<input type="password" name="password" class="input"  placeholder="Enter your Password">
						</div>
						<div class="OptionsContainer">
							<div class="checkboxContainer">
								<input type="checkbox" id="RememberMe" class="checkbox"> <label for="RememberMe">Remember
									me</label>
							</div>
							<a href="forgot-password.php" class="ForgotPasswordLink">Forgot Password?</a>
						</div>
						<button class="LoginButton" type="submit" name="login">Sign in</button>
                        <button class="LoginButton" href="signup.php" ><a href="signup.php">Signup(Register yourself)</a></button>
                        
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
