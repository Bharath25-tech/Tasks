<?php
session_start();
include 'db.php';

$message = "";

if (isset($_POST['register'])) {

    $username = trim($_POST['username']);
    $email    = trim($_POST['email']);
    $password = $_POST['password'];

    // Strong password regex
    $pattern = "/^(?=.*[A-Z])(?=.*[a-z])(?=.*\d)(?=.*[@$!%*#?&]).{8,}$/";

    if (!preg_match($pattern, $password)) {
        $message = "<div class='error'>
        Password must be at least 8 characters and include uppercase, lowercase, number & special character.
        </div>";
    } else {

        // Check if email already exists
        $check = $conn->prepare("SELECT id FROM users WHERE email = ?");
        $check->bind_param("s", $email);
        $check->execute();
        $check->store_result();

        if ($check->num_rows > 0) {
            $message = "<div class='error'>Email already registered. Please login.</div>";
        } else {

            $hashed = password_hash($password, PASSWORD_DEFAULT);

            $sql = "INSERT INTO users (username, email, password) VALUES (?, ?, ?)";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("sss", $username, $email, $hashed);

            if ($stmt->execute()) {
                // Auto login after registration
                $_SESSION['username'] = $username;
                header("Location: dashboard.php");
                exit();
            } else {
                $message = "<div class='error'>Something went wrong. Try again.</div>";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Register</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">
    <h2>Register</h2>

    <?= $message ?>

    <form method="POST" onsubmit="return validatePassword()">
        <input type="text" name="username" placeholder="Username" required>
        <input type="email" name="email" placeholder="Email" required>
        <input type="password" id="password" name="password" placeholder="Password" required>
        <button name="register">Register</button>
    </form>

    <p><a href="login.php">Already have an account?</a></p>
</div>

<script>
function validatePassword() {
    const pwd = document.getElementById("password").value;
    const regex = /^(?=.*[A-Z])(?=.*[a-z])(?=.*\d)(?=.*[@$!%*#?&]).{8,}$/;

    if (!regex.test(pwd)) {
        alert("Password must contain uppercase, lowercase, number & special character and be at least 8 characters long.");
        return false;
    }
    return true;
}
</script>

</body>
</html>
