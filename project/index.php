<?php
$server = "localhost";
$username = "root";
$password = "";
$database = "php1";

$con = mysqli_connect($server, $username, $password, $database);
if (!$con) {
    die("Connection failed: " . mysqli_connect_error());
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $name = $_POST['name'] ?? '';
    $email = $_POST['email'] ?? '';
    $contact = $_POST['contact'] ?? $_POST['contect'] ?? '';
    $message = $_POST['message'] ?? '';

    $stmt = $con->prepare("INSERT INTO triip (Name, Email, Contact, message, datee) VALUES (?, ?, ?, ?, current_timestamp())");
    $stmt->bind_param("ssss", $name, $email, $contact, $message);

    if ($stmt->execute()) {
        echo "Record inserted successfully";
    } else {
        echo "Error: " . $stmt->error;
    }

    $stmt->close();
}
?>