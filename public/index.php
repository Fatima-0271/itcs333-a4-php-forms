<?php
error_reporting(E_ALL);
require_once '../src/validate.php';

$name = "";
$email = "";
$message = "";
$errors = [];

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = isset($_POST["name"]) ? trim($_POST["name"]) : "";
    $email = isset($_POST["email"]) ? trim($_POST["email"]) : "";
    $message = isset($_POST["message"]) ? trim($_POST["message"]) : "";

    if (!validate_required($name)) {
        $errors["name"] = "Name is required.";
    } else if (!validate_length($name, 2, 60)) {
        $errors["name"] = "Name is too short or too long (must be 2 to 60 characters).";
    }

    if (!validate_required($email)) {
        $errors["email"] = "Email is required.";
    } else if (!validate_email($email)) {
        $errors["email"] = "Invalid email address.";
    }

    if (!validate_required($message)) {
        $errors["message"] = "Message is required.";
    } else if (!validate_length($message, 10, 1000)) {
        $errors["message"] = "Message is too short or too long (must be 10 to 1000 characters).";
    }

    if (empty($errors)) {
        header("Location: index.php?success=1", true, 303);
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>Contact Us</title>
</head>
<body>
  <h1>Contact Us</h1>
<?php
if (isset($_GET["success"])) {
    echo "<p>Thank you! Your message was sent.</p>";
} else {
?>
<form method="POST" action="index.php">
    <p>
        Name:<br>
        <input type="text" name="name" value="<?php echo htmlspecialchars($name); ?>">
        <?php
        if (isset($errors["name"])) {
            echo "<br>" . htmlspecialchars($errors["name"]);
        }
        ?>
    </p>
    <p>
        Email:<br>
        <input type="text" name="email" value="<?php echo htmlspecialchars($email); ?>">
        <?php
        if (isset($errors["email"])) {
            echo "<br>" . htmlspecialchars($errors["email"]);
        }
        ?>
    </p>
    <p>
        Message:<br>
        <textarea name="message" rows="5" cols="40"><?php echo htmlspecialchars($message); ?></textarea>
        <?php
        if (isset($errors["message"])) {
            echo "<br>" . htmlspecialchars($errors["message"]);
        }
        ?>
    </p>
    <input type="submit" value="Submit">
</form>
<?php
}
?>
</body>
</html>
