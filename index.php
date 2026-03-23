<?php 
  session_start(); 

  if (!isset($_SESSION['username'])) {
  	$_SESSION['msg'] = "You must log in first";
  	header('location: login.html');
  }
  if (isset($_GET['logout'])) {
  	session_destroy();
  	unset($_SESSION['username']);
  	header("location: login.html");
  }
?>
<!DOCTYPE html>
<html>
<head>
	<title>Home</title>
	<link rel="stylesheet" type="text/css" href="style.css">
  <link rel="login" type="text" href="login.html">
</head>
<style>
 * {
  margin: 0px;
  padding: 0px;
}
button{
	background:white;
}
body {
  font-size: 120%;
  background: #F8F8FF;
  background-image: url(background.jpg);
  background-position: center;
  background-size:cover;
}

.header {
  width: 30%;
  margin: 50px auto 0px;
  color: black;
  background: transparent;
  text-align: center;
  border: 10px solid black;
  border-bottom: none;
  border-radius: 10px 10px 0px 0px;
  padding: 20px;
  background-image: url(.jpg);
}
form, .content {
  width: 30%;
  margin: 0px auto;
  padding: 20px;
  border: 10px solid black;
  background: transparent;
  border-radius: 0px 0px 10px 10px;
  position: center;
}
.input-group {
  margin: 10px 0px 10px 0px;
}
.input-group label {
  display: block;
  text-align: left;
  margin: 3px;
}
.input-group input {
  height: 30px;
  width: 93%;
  padding: 5px 10px;
  font-size: 16px;
  border-radius: 5px;
  border: 1px solid gray;
}
.btn {
  padding: 10px;
  font-size: 15px;
  color: white;
  background: #5F9EA0;
  border: none;
  border-radius: 5px;
}
.error {
  width: 92%; 
  margin: 0px auto; 
  padding: 10px; 
  border: 1px solid #a94442; 
  color: #a94442; 
  background: #f2dede; 
  border-radius: 5px; 
  text-align: left;
}
.success {
  color: #3c763d; 
  background-image: url(); 
  border: 1px solid #3c763d;
  margin-bottom: 20px;
}	
button{
  padding: 20px;
  border-radius: 20px;
}
</style>	
<body>
<div class="content">
  	<!-- notification message -->
  	<?php if (isset($_SESSION['success'])) : ?>
      <div class="error success" >
      	<h3>
          <?php 
          	echo $_SESSION['success']; 
          	unset($_SESSION['success']);
          ?>
      	</h3>
      </div>
  	<?php endif ?>

    <!-- logged in user information -->
    <?php  if (isset($_SESSION['username'])) : ?>
    	<p>Welcome to our website    <strong><?php echo $_SESSION['username']; ?></strong></p>
		<button><a href="index.html"><b>homepage</b></a></button>
    	<p> <a href="index.php?logout='1'" style="color: red;">logout</a> </p>
    <?php endif ?>
</div>

</body>
</html>