<?php
session_start();
error_reporting(0);
include('includes/dbconnection.php');

if(isset($_POST['submit']))
  {
    $fname=$_POST['firstname'];
    $lname=$_POST['lastname'];
    $contno=$_POST['mobilenumber'];
    $email=$_POST['email'];
    $password=md5($_POST['password']);

    $ret=mysqli_query($con, "select Email from tblregusers where Email='$email' || MobileNumber='$contno'");
    $result=mysqli_fetch_array($ret);
    if($result>0){

echo '<script>alert("This email or Contact Number already associated with another account")</script>';
    }
    else{
    $query=mysqli_query($con, "insert into tblregusers(FirstName, LastName, MobileNumber, Email, Password) value('$fname', '$lname','$contno', '$email', '$password' )");
    if ($query) {
    
    echo '<script>alert("You have successfully registered")</script>';
  }
  else
    {
      echo '<script>alert("Something Went Wrong. Please try again")</script>';
    }
}
}
  ?>
<!-- partial:index.partial.html -->
<!DOCTYPE html>
<html>
<head>
	<title>Signup-page</title>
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
	<script type="text/javascript">
function checkpass()
{
if(document.signup.password.value!=document.signup.repeatpassword.value)
{
alert('Password and Repeat Password field does not match');
document.signup.repeatpassword.focus();
return false;
}
return true;
} 
</script>
<link rel="stylesheet" href="signupcss.css">
<link href="https://fonts.googleapis.com/css2?family=Jost:wght@500&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css" integrity="sha512-z3gLpd7yknf1YoNbCzqRKc4qyor8gaKU1qmn+CShxbuBusANI9QpRohGBreCFkKxLhei6S9CQXFEbbKuqLg0DA==" crossorigin="anonymous" referrerpolicy="no-referrer" />
</head>
<body>
	<div class="LoginPageContainer">
		<div class="LoginPageInnerContainer">
			<div class="ImageContianer">
				<img src="remini_-removebg-preview.png" class="GroupImage">
			</div>
			<div class="LoginFormContainer">
				<div class="LoginFormInnerContainer">
					<div class="LogoContainer">
						<img src="parking-area.png" class="logo"><div id="park"> Parkspot</div>
					</div>
					<header class="header">Sign up </header>
					<header class="subHeader">Welcome to <b>Parkspot!</b> Please Enter your Details</header>
	
					<form method="post" onsubmit="return checkpass();">
						<div class="inputContainer">
							<label class="label"  for="firstname"><i class="fa-solid fa-user"></i><span>FIRST NAME
									</span></label>
							<input type="text" class="input" name="firstname" placeholder="Your First Name..." required="true">
						</div>
                        <div class="inputContainer">
							<label class="label" for="lastname"><i class="fa-solid fa-user"></i><span>LAST NAME
									</span></label>
							<input type="text" class="input" name="lastname" placeholder="Your Last Name..." required="true">
						</div>
                        <div class="inputContainer">
							<label class="label" for="Mobile number"><i class="fa-solid fa-phone"></i><span>MOBILE NUMBER
									</span></label>
							<input type="text" class="input" name="mobilenumber" maxlength="10" pattern="[0-9]{10}" placeholder="Mobile Number" required="true">
						</div>
                        <div class="inputContainer">
							<label class="label" for="emailAddress"><i class="fa-solid fa-envelope"></i><span>EMAIL
									</span></label>
							<input type="email" class="input" name="email" placeholder="Email address" required="true">
						</div>
						<div class="inputContainer">
							<label class="label" for="Password"><i class="fa-solid fa-lock"></i>
									<span>PASSWORD</span></label>
							<input type="password" class="input" name="password" placeholder="Enter password" required="true">
						</div>
                        <div class="inputContainer">
							<label class="label" for="Password"><i class="fa-solid fa-lock"></i>
									<span>REPEAT PASSWORD</span></label>
							<input type="password" class="input" name="repeatpassword" placeholder="Enter repeat password" required="true">
						</div>
						<div class="OptionsContainer">
							<div class="checkboxContainer">
								<input type="checkbox" id="RememberMe" class="checkbox"> <label for="RememberMe">Remember
									me</label>
							</div>
							<a href="login.php" class="ForgotPasswordLink">Forgot Password?</a>
						</div>
						<button class="LoginButton" type="submit" name="submit">SIGN UP</button>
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
