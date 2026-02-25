<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

include("connect.php");


$studentCount = 0;
$tableCheck = $conn->query("SHOW TABLES LIKE 'student_records'");
if ($tableCheck && $tableCheck->num_rows > 0) {
    $res = $conn->query("SELECT COUNT(*) AS total FROM student_records");
    if ($res) {
        $studentCount = $res->fetch_assoc()['total'];
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Home — Student Inventory</title>
<style>
    body {
        font-family: Arial, sans-serif;
        background-color: #f4f4f8;
        margin: 0;
        padding: 0;
        color: #333;
    }
body {
    font-family: Arial, sans-serif;
    margin: 0;
    padding: 0;
    color: #070707; 
    position: relative;
    min-height: 100vh;
    overflow-x: hidden;
}


body::before {
    content: "";
    position: fixed;
    inset: 0;
    background: url("PIXELPIC.jpg") center/cover no-repeat;
    filter: blur(4px) brightness(0.5);
    z-index: -1;
}
    
    .navbar {
        display: flex;
        justify-content: space-between;
        align-items: center;
        background-color: #7ebde7;
        padding: 10px 20px;
        color: #fff;
        border-bottom: 2px solid #71a1d8;
    }

    .navbar .logo {
        font-weight: bold;
        font-size: 1.3rem;
    }

    .navbar .nav-links {
        list-style: none;
        display: flex;
        gap: 20px;
        margin: 0;
        padding: 0;
    }

    .navbar .nav-links li a {
        color: #fff;
        text-decoration: none;
        font-weight: 500;
         font-size: 1.3rem;
        transition: color 0.2s;
    }

    .navbar .nav-links li a:hover {
        color: #0780f8;
    }

    @media (max-width: 600px) {
        .navbar {
            flex-direction: column;
            align-items: flex-start;
        }
        .navbar .nav-links {
            flex-direction: column;
            width: 100%;
            gap: 10px;
            margin-top: 8px;
        }
    }
    .navbar {
    display: flex;
    justify-content: space-between;
    align-items: center;
    background-color: #7ebde7;
    padding: 20px 30px;   
    color: #fff;
    border-bottom: 2px solid #71a1d8;
}

    main {
        max-width: 800px;
        margin: 40px auto;
        padding: 0 20px;
    }

    h1 {
        text-align: center;
        margin-bottom: 16px;
    }

    p {
        text-align: center;
        margin-bottom: 32px;
    }

    .btn {
        display: block;
        width: 200px;
        margin: 0 auto 40px;
        padding: 12px 0;
        text-align: center;
        background-color: #0f0fa1;
        color: #fff;
        text-decoration: none;
        border-radius: 8px;
    }

    .stats {
        display: flex;
        justify-content: space-around;
        text-align: center;
        background-color: #fff;
        padding: 24px;
        border-radius: 12px;
        box-shadow: 0 4px 10px rgba(0,0,0,0.05);
    }

    .stat-item {
        flex: 1;
    }

    .stat-item .number {
        font-size: 1.5rem;
        font-weight: bold;
        margin-bottom: 4px;
    }

    .dashboard {
        margin-top: 40px;
    }

    .stat-card {
        background-color: #fff;
        padding: 16px;
        border-radius: 12px;
        margin-bottom: 16px;
        box-shadow: 0 2px 6px rgba(0,0,0,0.05);
    }   

    .stat-card a {
        color: #111197;
        text-decoration:none;
        font-weight: bold;
    }
    .welcome-box {
    background: rgba(255, 255, 255, 0.85);
    padding: 30px;
    border-radius: 15px;
    text-align: center;
    max-width: 600px;
    margin: 40px auto;
    box-shadow: 0 8px 25px rgba(0,0,0,0.15);
}

.welcome-box h1 {
    margin-bottom: 10px;
    color: #111;
}

.welcome-box p {
    margin: 0;
    color: #333;
}
.logo {
    display: flex;
    align-items: center;
    gap: 15px;
}

.nav-logo {
    height: 80px;   
    width: auto;
}

</style>
</head>
<body>


<header>
    <nav class="navbar">
        <div class="logo">
            <img src="CMRICTHS1.jpg" alt="School Logo" class="nav-logo">
            <span>Claro M. Recto ICT High School</span>
        </div>

        <ul class="nav-links">
            <li><a href="home.php">Home</a></li>
            <li><a href="records.php">Records</a></li>
            <li><a href="students.php">Fill form</a></li>
            <li><a href="logout.php">Logout</a></li>
        </ul>
    </nav>
</header>

<main>
    <div class="welcome-box">
    <h1>Welcome, <?php echo htmlspecialchars($_SESSION['username']); ?>!</h1>
    <p>Kindly fill out the form with honesty for accurate records.</p>
</div>

    <a href="students.php" class="btn">Get Started</a>

    <div class="stats">
        <div class="stat-item">
            <div class="number"><?php echo $studentCount; ?></div>
            <div>Records</div>
        </div>
        <div class="stat-item">
            <div class="number"><?php echo date('Y'); ?></div>
            <div>School Year</div>
        </div>
        <div class="stat-item">
            <div class="number"><?php echo htmlspecialchars($_SESSION['username']); ?></div>
            <div>Logged In</div>
        </div>
    </div>

    <div class="dashboard">
        <div class="stat-card">
            Total Records: <?php echo $studentCount; ?>  
            — <a href="records.php">View All →</a>
        </div>
        <div class="stat-card">
            Today's Date: <?php echo date('M j, Y'); ?>
        </div>
        <div class="stat-card">
            Fill Out Form — <a href="students.php">Open →</a>
        </div>
    </div>
</main>

</body>
</html>
