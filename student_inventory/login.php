<?php
session_start();

if (isset($_SESSION['user_id'])) {
    header("Location: home.php");
    exit();
}

include("connect.php");
$error = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if (empty($username) || empty($password)) {
        $error = 'Please fill in all fields.';
    } else {
        $stmt = $conn->prepare("SELECT id, username, password FROM users WHERE username = ? OR email = ? LIMIT 1");
        $stmt->bind_param("ss", $username, $username);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows === 1) {
            $user = $result->fetch_assoc();

            if (password_verify($password, $user['password'])) {
                session_regenerate_id(true);
                $_SESSION['user_id']  = $user['id'];
                $_SESSION['username'] = $user['username'];
                header("Location: home.php");
                exit();
            } else {
                $error = 'Invalid username or password.';
            }
        } else {
            $error = 'Invalid username or password.';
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
<title>Login — Student Inventory</title>
<style>
    body {
        font-family: Arial, sans-serif;
        margin: 0;
        height: 100vh;
        display: flex;
        justify-content: center;
        align-items: center;

        
        background: url('CMRICTHS1.jpg') no-repeat center center fixed;
        background-size: cover;
        position: relative;
    }

    
    body::before {
        content: "";
        position: absolute;
        top: 0; left: 0;
        width: 100%; height: 100%;
        background: inherit;
        filter: blur(8px);
        z-index: -1;
    }

    .login-box {
        position: relative;
        z-index: 1;
        background: transparent; 
        border-radius: 8px;
        box-shadow: 0 4px 12px rgba(0,0,0,0.2); 
        width: 100%;
        max-width: 350px;
        text-align: center;
        color: #ffffff; 
    }

    h2 {
        margin-bottom: 15px;
        color: #ffffff;
    }

    p.subtitle {
        font-size: 0.9rem;
        color: #dddddd;
        margin-bottom: 20px;
    }

    .alert {
        background: rgba(255, 0, 0, 0.2);
        color: #ffdddd;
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

    input[type="text"], input[type="password"] {
        padding: 10px;
        border: 1px solid rgba(255,255,255,0.5);
        border-radius: 5px;
        font-size: 0.95rem;
        width: 100%;
        box-sizing: border-box;
        
        color: #ffffff;
    }

    input::placeholder {
        color: #cccccc;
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
        color: #ffffff;
    }

    a {
        color: #00ffff;
        text-decoration: none;
    }

    a:hover {
        text-decoration: underline;
    }
</style>
</head>
<body>

<div class="login-box">
    <h2>Student Inventory Login</h2>
    <p class="subtitle">Sign in to your account</p>

    <?php if ($error): ?>
        <div class="alert"><?php echo htmlspecialchars($error); ?></div>
    <?php endif; ?>

    <form method="POST" autocomplete="on">
        <input
            type="text"
            name="username"
            placeholder="Username or Email"
            value="<?php echo htmlspecialchars($_POST['username'] ?? ''); ?>"
            required
        >
        <input
            type="password"
            name="password"
            placeholder="Password"
            required
        >
        <button type="submit">Sign In</button>
    </form>

    <p>Don't have an account? <a href="register.php">Register here</a></p>
</div>

</body>
</html>