<?php 

require "../models/User.php";
// require "../views/login.php";

session_start();
$_SESSION['usernameErrMsg'] = "";
$_SESSION['passwordErrMsg'] = "";
$_SESSION['globalErrMsg'] = "";
$_SESSION['oldusername'] = $username;
$_SESSION['oldpassword']=$password;

if ($_SERVER['REQUEST_METHOD'] === "POST") {
	$username = htmlspecialchars($_POST['username']);
	$password = htmlspecialchars($_POST['password']);

	if (empty($username) && empty($password)) {
		$_SESSION['globalErrMsg']="Please fillup the username and password properly";
		header("Location: LoginIndexController.php");

	}

	else if (empty($username)) {
		$_SESSION['globalErrMsg']="Please fillup the username properly";
		$_SESSION['oldpassword']=$password;


		header("Location: LoginIndexController.php");
	}
	else if (empty($password)) {
		$_SESSION['globalErrMsg']="Please fillup the password properly";
		$_SESSION['oldusername']=$username;
		header("Location: LoginIndexController.php");
	}
	else {
		$isValidUser = creadentialsMatch($username, $password);
		if ($isValidUser) {
			$_SESSION['username'] = $username;
			header("Location: ../views/dashboard.php");
		}
		else {
			$_SESSION['globalErrMsg'] = "Username or password does not match";
			header("Location: LoginIndexController.php");
		}
	}
}
else {
	$_SESSION['globalErrMsg'] = "Something went wrong";
	header("Location: LoginIndexController.php");
}
?>