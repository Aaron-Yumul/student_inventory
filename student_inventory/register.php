<?php
session_start();

// Redirect if already logged in
if (isset($_SESSION['user_id'])) {
    header("Location: home.php");
    exit();
}

include("connect.php");
$error = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email    = trim($_POST['email'] ?? '');
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm  = $_POST['confirm'] ?? '';

    if (empty($email) || empty($username) || empty($password) || empty($confirm)) {
        $error = 'Please fill in all fields.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Please enter a valid email.';
    } elseif (strlen($username) < 3 || strlen($username) > 30) {
        $error = 'Username must be 3–30 characters.';
    } elseif (!preg_match('/^[a-zA-Z0-9_]+$/', $username)) {
        $error = 'Username can only have letters, numbers, underscores.';
    } elseif (strlen($password) < 8) {
        $error = 'Password must be at least 8 characters.';
    } elseif ($password !== $confirm) {
        $error = 'Passwords do not match.';
    } else {
        $stmt = $conn->prepare("SELECT id FROM users WHERE email = ? OR username = ? LIMIT 1");
        $stmt->bind_param("ss", $email, $username);
        $stmt->execute();
        $stmt->store_result();

        if ($stmt->num_rows > 0) {
            $error = 'Email or username is already taken.';
        } else {
            $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
            $ins = $conn->prepare("INSERT INTO users (email, username, password) VALUES (?, ?, ?)");
            $ins->bind_param("sss", $email, $username, $hashedPassword);
            if ($ins->execute()) {
                header("Location: login.php?registered=1");
                exit();
            } else {
                $error = 'Registration failed. Try again.';
            }
            $ins->close();
        }
        $stmt->close();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Register — Student Inventory</title>
<style>
    body {
        font-family: Arial, sans-serif;
        background-color: #f7f7f7;
        display: flex;
        justify-content: center;
        align-items: center;
        height: 100vh;
        margin: 0;
    }
    body {
        font-family: Arial, sans-serif;
        margin: 0;
        height: 100vh;
        display: flex;
        justify-content: center;
        align-items: center;

        /* Background image */
        background: url('CMRICTHS1.jpg') no-repeat center center fixed;
        background-size: cover;
        position: relative;
    }

    /* Blur effect */
    body::before {
        content: "";
        position: absolute;
        top: 0; left: 0;
        width: 100%; height: 100%;
        background: inherit;
        filter: blur(8px);
        z-index: -1;
    }

    .register-box {
        position: relative;
        z-index: 1;
        background: transparent; /* fully invisible */
        padding: 30px 25px;
        border-radius: 8px;
        box-shadow: 0 4px 12px rgba(36, 26, 94, 0.2); /* subtle shadow for readability */
        width: 100%;
        max-width: 350px;
        text-align: center;
        color: #ffffff; /* white text on blurred background */
    }
    h2 {
        margin-bottom: 15px;
        color: #030b38;
    }

    p.subtitle {
        font-size: 0.9rem;
        color: #0f163d;
        margin-bottom: 20px;
    }

    .alert {
        background: #ffe6e6;
        color: #900;
        padding: 8px 12px;
        border-radius: 5px;
        margin-bottom: 15px;
        font-size: 0.9rem;
    }

    form {
        display: flex;
        flex-direction: column;
        gap: 12px;
    }

    input[type="text"], input[type="email"], input[type="password"] {
        padding: 10px;
        border: 1px solid #ccc;
        border-radius: 5px;
        font-size: 0.95rem;
        width: 100%;
        box-sizing: border-box;
    }

    button {
        padding: 10px;
        border: none;
        background: #007BFF;
        color: #fff;
        font-size: 1rem;
        border-radius: 5px;
        cursor: pointer;
        transition: background 0.2s;
    }

    button:hover {
        background: #0056b3;
    }

    p {
        margin-top: 15px;
        font-size: 0.9rem;
        color: #030031;
    }

    a {
        color: #007BFF;
        text-decoration: none;
    }

    a:hover {
        text-decoration: underline;
    }
</style>
</head>
<body>

<div class="register-box">
    <h2>Create Account</h2>
    <p class="subtitle">Join the Student Inventory System.</p>

    <?php if ($error): ?>
        <div class="alert"><?php echo htmlspecialchars($error); ?></div>
    <?php endif; ?>

    <form method="POST" autocomplete="on">
        <input
            type="email"
            name="email"
            placeholder="you@example.com"
            value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>"
            required
        >
        <input
            type="text"
            name="username"
            placeholder="Username"
            value="<?php echo htmlspecialchars($_POST['username'] ?? ''); ?>"
            required
        >
        <input
            type="password"
            name="password"
            placeholder="Min. 8 characters"
            required
        >
        <input
            type="password"
            name="confirm"
            placeholder="Confirm password"
            required
        >
        <button type="submit">Create Account</button>
    </form>

    <p>Already have an account? <a href="login.php">Sign in</a></p>
</div>

</body>
</html>