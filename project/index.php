<?php
$server = "localhost";
$username = "root";
$password = "";
$database = "php1";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $name = $_POST['name'] ?? '';
    $email = $_POST['email'] ?? '';
    $contact = $_POST['contact'] ?? '';
    $message = $_POST['message'] ?? '';

    $con = mysqli_connect($server, $username, $password, $database);

    if ($con) {
        $stmt = $con->prepare("INSERT INTO triip (Name, Email, Contact, message, datee) VALUES (?, ?, ?, ?, current_timestamp())");
        if ($stmt) {
            $stmt->bind_param("ssss", $name, $email, $contact, $message);
            if ($stmt->execute()) {
                echo "<h2>Form submitted successfully.</h2>";
            } else {
                echo "<h2>Submission failed.</h2><p>" . htmlspecialchars($stmt->error) . "</p>";
            }
            $stmt->close();
        } else {
            echo "<h2>Submission failed.</h2><p>Database table is not ready yet.</p>";
        }
        mysqli_close($con);
    } else {
        echo "<h2>Submission received.</h2><p>The database is not configured yet, so the record could not be saved.</p>";
    }
} else {
    echo <<<HTML
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Travel page</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="cont">
        <h2>Welcome to naughtyworld</h2>
        <p>WELCOME BRO</p>
        <form action="index.php" method="post">
            <label for="name">Name:</label>
            <input type="text" id="name" name="name">
            <br>
            <label for="email">Email:</label>
            <input type="email" id="email" name="email">
            <br>
            <label for="contact">Contact:</label>
            <input type="text" id="contact" name="contact">
            <br>
            <label for="desc">Message:</label>
            <textarea id="desc" name="message" rows="4" cols="50" placeholder="Enter your message here"></textarea>
            <br>
            <button type="reset">Reset</button>
            <br>
            <input type="submit" value="Submit">
        </form>
    </div>
    <script src="script.js"></script>
</body>
</html>
HTML;
}
?>