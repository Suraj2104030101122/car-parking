<!DOCTYPE html>
<html>
<head>
	<title>Forgot-Password</title>
    <style>
        * {
    margin: 0px;
    font-family: Rubik;
}

.LoginPageContainer {
    height: 100vh;
    overflow: auto;
}

.LoginPageInnerContainer {
    display: flex;
    min-height: 100%;
}
i{
    display:inline-block;
    padding-right: 10px;
	border-radius:0%;
	font-size:18px;
	transition:.5s;
	cursor:pointer;
}
a{
    text-decoration: none;
    color: white;
}
.LoginPageInnerContainer .ImageContianer {
    width: 25%;
    background-color:#e48c11;
    min-height: 100%;
    padding: 5%;
    display: flex;
    justify-content: center;
    align-items: center;
}

.LoginPageInnerContainer .ImageContianer .GroupImage {
    width: 100%;
    display: block;
}

.LoginPageInnerContainer .LoginFormContainer {
    flex-grow: 2;
    background-color: white;
    min-height: 100%;
    padding: 5%;
    background: url(https://i.imgur.com/BKyjjFa.png) no-repeat center center fixed;
    -webkit-background-size: cover;
    -moz-background-size: cover;
    -o-background-size: cover;
    background-size: cover;
}

.LoginPageInnerContainer .LoginFormContainer .LogoContainer .logo {
    height: 60px;
    /* margin-bottom: 30px; */
}

.LoginPageInnerContainer .LoginFormContainer .header {
    font-size: 32px;
    font-weight: 500;
}

.LoginPageInnerContainer .LoginFormContainer .subHeader {
    color: #e48c11;
    margin-top: 5px;
    margin-bottom: 40px;
}
b{
    color: #5e5b56;
}

.LoginPageInnerContainer .LoginFormContainer .inputContainer {
    color: #3f3f45;
    margin: 20px 0px;
}

.LoginPageInnerContainer .LoginFormContainer .inputContainer .label {
    display: flex;
    width: 100%;
    justify-content: flex-start;
    align-items: center;
    margin-right: 7px;
    margin-bottom: 10px;
}

.LoginPageInnerContainer .LoginFormContainer .inputContainer .label .labelIcon {
    width: 20px;
    margin-right: 10px;
    display: block;
}

.LoginPageInnerContainer .LoginFormContainer .inputContainer .input {
    display: block;
    width: calc(100% - 20px);
    font-size: 15px;
    padding: 10px;
    border: 1px solid #d6d7db;
    border-radius: 5px;
    margin-top: 5px;
    outline: 0px !important;
}

.LoginPageInnerContainer .LoginFormContainer .OptionsContainer {
    display: flex;
    justify-content: space-between;
}

.LoginFormContainer {
    display: flex;
    align-items: center;
}

.LoginFormInnerContainer {
    max-width: 500px;
}

.LoginPageInnerContainer .LoginFormContainer .checkbox {
    width: 15px;
    height: 15px;
    margin: 0px;
    display: block;
    border: 1px solid #d6d7db;
}

.LoginPageInnerContainer .LoginFormContainer .checkboxContainer {
    display: flex;
    justify-content: flex-start;
    align-items: center;
}

.LoginPageInnerContainer .LoginFormContainer .checkboxContainer label {
    display: block;
    padding: 0px 5px;
    color: #9aa4ad;
}

.LoginPageInnerContainer .LoginFormContainer .ForgotPasswordLink {
    color: #e7483b;
    text-decoration: none;
}

.LoginFormContainer .LoginFormInnerContainer .LoginButton {
    margin-top: 10px;
    display: block;
    width: 100%;
    padding: 10px;
    border-radius: 20px;
    font-weight: bold;
    color: white;
    background-color: #e48c11;
    border: 0px;
    outline: 0px;
    cursor: pointer;
}

.LoginFormContainer .LoginFormInnerContainer .LoginButton:active {
    background-color: #e48c11;
}


@media only screen and (max-width: 1200px) {
    .LoginPageInnerContainer .ImageContianer {
        width: 50%;
    }
}

@media only screen and (max-width: 800px) {
    .LoginPageInnerContainer .ImageContianer {
        display: none;
    }

    .LoginFormContainer {
        justify-content: center;
    }
}
.LoginPageContainer::-webkit-scrollbar {
    width: 5px;
}

.LoginPageContainer::-webkit-scrollbar-track {
    background: #f1f1f1;
}

.LoginPageContainer::-webkit-scrollbar-thumb {
    background: #e48c11;
}

.LoginPageContainer::-webkit-scrollbar-thumb:hover {
    background: #e48c11;
}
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
     <script src="https://cdn.jsdelivr.net/npm/jquery@2.2.4/dist/jquery.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/popper.js@1.14.4/dist/umd/popper.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.1.3/dist/js/bootstrap.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/jquery-match-height@0.7.2/dist/jquery.matchHeight.min.js"></script>
    <script src="../admin/assets/js/main.js"></script>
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
					<header class="header">Forgot Page</header>
					<header class="subHeader">Welcome to <b>Parkspot!</b> <span style="color:white;">Please Enter your Details</span></header>
	
					<form>
						<div class="inputContainer">
							<label class="label" for="emailAddress"><i class="fa-solid fa-envelope"></i><span>Email
									</span></label>
							<input type="email" name="email" placeholder="Email" autofocus required="true" class="input" >
						</div>
						<div class="inputContainer">
							<label class="label" for="emailAddress">
                            <i class="fa-solid fa-phone"></i><span>Mobile Number</span></label>
							<input type="password" class="input" name="contactno" placeholder="Mobile Number" required="true">
						</div>
						<div class="OptionsContainer">
							<div class="checkboxContainer">
								
							</div>
							<a href="login.php" class="ForgotPasswordLink">Signin</a>
						</div>
						<button type="submit" name="submit" class="LoginButton">Reset</button>
					</form>
				</div>
			</div>
		</div>
	</div>
</body>
</html>