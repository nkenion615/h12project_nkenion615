<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Search Results</title>
    <link rel="stylesheet" href="styles/main.css">
</head>
<body>
    <h1>Search Results</h1>
    <p>Najee Kenion</p>
    <p>September 18, 2025</p>

    <?php
    // Check request method
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        // Sanitize email
        $email = trim($_POST["email"]);
        $email = filter_var($email, FILTER_SANITIZE_EMAIL);

        // Connect to MySQL
        $conn = mysqli_connect("localhost", "root", "mysql", "taus_data");

        if (!$conn) {
            echo "<div class='message'>Connection failed: " . mysqli_connect_error() . "</div>";
        } else {
            // Query student table
            $sql = "SELECT firstName, lastName, email FROM tbl_student WHERE email = '$email'";
            $result = mysqli_query($conn, $sql);

            if (mysqli_num_rows($result) > 0) {
                // Match found
                $row = mysqli_fetch_assoc($result);
                echo "<div class='message'>Student Found: " . 
                     htmlspecialchars($row["firstName"]) . " " . 
                     htmlspecialchars($row["lastName"]) . " - " . 
                     htmlspecialchars($row["email"]) . "</div>";
            } else {
                // No match
                echo "<div class='message'>No student found with email: " . htmlspecialchars($email) . "</div>";
            }

            mysqli_close($conn);
        }
    }
    ?>

    <p><a href="index.php">Back to Search</a></p>
</body>
</html>
