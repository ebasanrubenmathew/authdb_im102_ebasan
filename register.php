<?php
include 'config.php';

$errors = [];
$success = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $username = trim($_POST["username"]);
    $email = trim($_POST["email"]);
    $password = $_POST["password"];
    $confirm_password = $_POST["confirm_password"];

    // Empty field validation
    if (
        empty($username) ||
        empty($email) ||
        empty($password) ||
        empty($confirm_password)
    ) { 
        $errors[] = "All fields are required.";
    }

    // Username length
    if (strlen($username) < 3) {
        $errors[] = "Username must be at least 3 characters.";
    }

    // Email validation
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Invalid email format.";
    }

    
    if (strlen($password) < 6) {
        $errors[] = "Password must be at least 6 characters.";
    }

   
    if ($password !== $confirm_password) {
        $errors[] = "Passwords do not match.";
    }

   
    $check = $conn->prepare(
        "SELECT id FROM users WHERE username = ? OR email = ?"
    );
    $check->bind_param("ss", $username, $email);
    $check->execute();
    $result = $check->get_result();

    if ($result->num_rows > 0) {
        $errors[] = "Username or email already exists.";
    }

  
    if (empty($errors)) {

        $password_hash = password_hash( $password, PASSWORD_DEFAULT);

        $insert = $conn->prepare(
            "INSERT INTO users
            (username, email, password_hash)
            VALUES (?, ?, ?)"
        );

        $insert->bind_param(
            "sss",
            $username,
            $email,
            $password_hash
        );

        if ($insert->execute()) {
            $success = "Registration successful!";
        } else {
            $errors[] = "Failed to register user.";
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>User Registration</title>
    <link rel="stylesheet" href="style.css">
</head>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>User Registration</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h1>User Registration</h1>

        <?php
        if (!empty($errors)) {
            echo "<div class='error-box'>";
            echo "<strong>Please fix the following:</strong>";
            echo "<ul>";
            foreach ($errors as $error) {
                echo "<li>" . htmlspecialchars($error) . "</li>";
            }
            echo "</ul>";
            echo "</div>";
        }

        if (!empty($success)) {
            echo "<div class='success-box'>" . htmlspecialchars($success) . "</div>";
        }
        ?>

        <form method="POST">
            <label>Username</label>
            <input 
                type="text" 
                name="username" 
                value="<?php echo isset($username) ? htmlspecialchars($username) : ''; ?>"
                required
            >

            <label>Email</label>
            <input 
                type="email" 
                name="email" 
                value="<?php echo isset($email) ? htmlspecialchars($email) : ''; ?>"
                required
            >

            <label>Password</label>
            <input 
                type="password" 
                name="password"
                required
            >

            <label>Confirm Password</label>
            <input 
                type="password" 
                name="confirm_password"
                required
            >

            <button type="submit">Register</button>
        </form>
    </div>
</body>
</html>
</html>