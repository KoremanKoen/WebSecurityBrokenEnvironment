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
        <p class="lead cover-copy">Get all the information about our beloved bakers!</p>
            <form method="POST" action="">
        Search customer: <input type="text"  name="search">
        <input type="submit" value="Submit">
        </form>
<?php
  if (isset($_POST["search"])) 
  {
    echo "You searched for: '" . $_POST["search"] . "'";
  // Create connection
  $conn = new mysqli($db_server, $db_username, $db_password, $db_name);
  // Check connection
  if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
  }
			$sql = "SELECT * FROM Customers WHERE name = '" . $_POST["search"] . "'";
	}
	
    $result = $conn->query($sql);
    if ($result->num_rows > 0) {
      echo "<ul>";
      while ($row = $result->fetch_assoc()) {
        $data = "<li>Info: " . $row["name"] . " - " . $row["email"] . "</li>";
        echo $data;
      }
      echo "</ul>";
    }
    else{
      echo "No result!";
    }
?>
	</div>
  </body>
</html>