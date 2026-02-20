<?php
include("../config.php");
?>

<!DOCTYPE html>
<html lang="en-US">
  <head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Web Security</title>
    <link href="../assets/bootstrap.min.css" rel="stylesheet">
    <link href="../assets/screen.css" rel="stylesheet" type="text/css"/>
  </head>
  <body id="top"><div class="site-wrapper">
  <div class="site-wrapper-inner">
    <div class="cover-container">
      <div class="masthead clearfix">
        <div class="inner">
          
        </div>
      </div><br>
	  </div>
	  <div class="inner cover">
    <h1 class="cover-heading">Welcome to the lab environment full of sweet pastries.</h1>
        <p class="lead cover-copy">Login page</p>
            <form method="POST" action="">
        Username: <input type="text"  name="username"><br><br>
        Password: <input type="text"  name="password"><br><br>
        
        <input type="submit" value="Submit">
        </form>
<?php
  login("/customers")
?>
	</div>
  </body>
</html>