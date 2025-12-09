<?php
session_start();
error_reporting(0);
include('includes/dbconnection.php');

if(isset($_POST['login']))
  {
    $adminuser=$_POST['username'];
    $password=md5($_POST['password']);
    $query=mysqli_query($con,"select ID from tbladmin where  UserName='$adminuser' && Password='$password' ");
    $ret=mysqli_fetch_array($query);
    if($ret>0){
      $_SESSION['vpmsaid']=$ret['ID'];
     header('location:dashboard.php');
    }
    else{
  
     echo "<script>alert('Invalid Details.');</script>";
    }
  }
  ?>

<!-- partial:index.partial.html -->
<!DOCTYPE html>
<html>
<head>
	<title>Admin Sign in</title>
	<link rel="stylesheet" href="./style.css">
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
					<header class="header"> Admin Log in</header>
					<header class="subHeader">Welcome to <b>Parkspot!</b> <span style ="color:white";>Please Enter your Details</span></header>
	
					<form method="post">
						<div class="inputContainer">
							<label class="label" for="emailAddress"><i class="fa-solid fa-envelope"></i><span>Email
									Address</span></label>
							<input class="input"  type="text" placeholder="Username" required="true" name="username">
						</div>
						<div class="inputContainer">
							<label class="label" for="emailAddress">
								<i class="fa-solid fa-lock"></i><span>Password</span></label>
							<input type="password" class="input"  name="password" placeholder="Password" required="true">
						</div>
						<div class="OptionsContainer">
							<div class="checkboxContainer">
								<input type="checkbox" id="RememberMe" class="checkbox"> <label for="RememberMe">Remember
									me</label>
							</div>
							<a href="forgot-password.php" class="ForgotPasswordLink">Forgot Password?</a>
						</div>
						<button class="LoginButton" type="submit" name="login">Sign in</button>
                        
                        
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
