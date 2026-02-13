<?php
// Database connection settings
$db_server = "localhost";
$db_username = "lab3user";
$db_password = "AlwaysKoenK_NR1!";
$db_name = "Bakery";
    
// Create connection
$conn = new mysqli($db_server, $db_username, $db_password, $db_name);
// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

function login($destination)
{
    global $conn;
    $sql = "SELECT * FROM Users WHERE username = \"" . $_POST["username"] . "\" AND (password = \"" . $_POST["password"] . "\")";
    $result = $conn->query($sql);
	//echo $sql . '<br><br>';
	if ($result->num_rows > 0) {
        session_start();
        $sessionID = session_id();
        while($row = $result->fetch_assoc()) {
            $user = $row["username"];
            $_SESSION["username"] = $user;
        }
        $header = "Location: " . $destination;
        header($header);
    }
    else
	{
	echo "Error: Can't log in.";
	}
    $conn->close();
}

function getProducts()
{
    global $conn;
    $sql = "SELECT * FROM Products";
    $result = $conn->query($sql);
	if ($result->num_rows > 0) {
        return $result;
    }
    return null;
}

function getProduct($id)
{
    global $conn;
    $sql = "SELECT * FROM Products where id = " . $id;
    $result = $conn->query($sql);
	if ($result->num_rows > 0) {
        return $result;
    }
    return null;
}

?>