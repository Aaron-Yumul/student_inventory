<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
$current = basename($_SERVER['PHP_SELF']);
?>
<nav class="navbar">
    <h2>⬡ Student Inventory</h2>

    <div class="nav-links">
        <a href="home.php"     <?php echo $current === 'home.php'     ? 'style="color:var(--text)"' : ''; ?>>Dashboard</a>
        <a href="students.php" <?php echo $current === 'students.php' ? 'style="color:var(--text)"' : ''; ?>>Fill Form</a>
        <a href="records.php"  <?php echo $current === 'records.php'  ? 'style="color:var(--text)"' : ''; ?>>Records</a>
        <a href="logout.php" class="logout">Sign out</a>
    </div>
</nav>