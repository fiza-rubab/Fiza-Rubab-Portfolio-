
<?php

include "db.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name = trim($_POST["name"]);
    $email = trim($_POST["email"]);
    $subject = trim($_POST["subject"]);
    $message = trim($_POST["message"]);

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        die("Please enter a valid email address.");
    }

    $sql = "INSERT INTO messages (name, email, subject, message)
            VALUES (?, ?, ?, ?)";

    $stmt = mysqli_prepare($conn, $sql);

    mysqli_stmt_bind_param(
        $stmt,
        "ssss",
        $name,
        $email,
        $subject,
        $message
    );

    if (mysqli_stmt_execute($stmt)) {
        echo "<h2>Message Sent Successfully!</h2>";
        echo "<p>Thank you for contacting me.</p>";
        echo '<a href="index.html#contact">Back to Portfolio</a>';
    } else {
        echo "Message could not be sent.";
    }

    mysqli_stmt_close($stmt);

} else {
    header("Location: index.html#contact");
    exit;
}

?>
