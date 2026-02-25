<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}
include("connect.php");

// Check table exists
$tableCheck = $conn->query("SHOW TABLES LIKE 'student_records'");
$tableExists = $tableCheck && $tableCheck->num_rows > 0;

$records = [];
$total   = 0;

if ($tableExists) {
    $search = trim($_GET['q'] ?? '');
    if ($search) {
        $like = "%$search%";
        $stmt = $conn->prepare("SELECT * FROM student_records WHERE last_name LIKE ? OR first_name LIKE ? OR middle_name LIKE ? ORDER BY created_at DESC");
        $stmt->bind_param("sss", $like, $like, $like);
    } else {
        $stmt = $conn->prepare("SELECT * FROM student_records ORDER BY created_at DESC");
    }
    $stmt->execute();
    $records = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    $total   = count($records);
    $stmt->close();
}

// Handle delete
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_id'])) {
    $del_id = (int)$_POST['delete_id'];
    $conn->prepare("DELETE FROM student_records WHERE id = ?")->execute([$del_id]);
    header("Location: records.php");
    exit();
}

function h($v) { return htmlspecialchars($v ?? '—'); }
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Records — Student Inventory</title>
<style>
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
    padding: 20px 30px;
    color: #fff;
    border-bottom: 2px solid #71a1d8;
}
.navbar .logo {
    display: flex;
    align-items: center;
    gap: 15px;
    font-weight: bold;
    font-size: 1.3rem;
}
.navbar .nav-logo {
    height: 60px;
    width: auto;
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
    font-size: 1rem;
    transition: color 0.2s;
}
.navbar .nav-links li a:hover {
    color: #0780f8;
}
@media (max-width:600px) {
    .navbar { flex-direction: column; align-items: flex-start; }
    .navbar .nav-links { flex-direction: column; width: 100%; gap: 10px; margin-top: 8px; }
}

.page {
    max-width: 900px;
    margin: 40px auto;
    padding: 0 20px;
}

.search-new {
    display: flex;
    justify-content: space-between;
    flex-wrap: wrap;
    gap: 10px;
    margin-bottom: 20px;
}
.search-new form {
    flex: 1;
    max-width: 300px;
    display: flex;
    gap: 6px;
}
.search-new input {
    padding: 8px 10px;
    border-radius: 8px;
    border: 1px solid #ccc;
    flex:1;
}
.search-new button {
    padding: 8px 12px;
    border-radius: 8px;
    border: none;
    background-color: #0f0fa1;
    color: #fff;
    cursor: pointer;
}
.btn-new {
    padding: 8px 14px;
    background-color: #0f0fa1;
    color: #fff;
    border-radius: 8px;
    text-decoration: none;
    display: inline-block;
}

.records-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill,minmax(280px,1fr));
    gap: 16px;
}
.record-card {
    background-color: rgba(255,255,255,0.85);
    border-radius: 12px;
    padding: 16px;
    box-shadow: 0 4px 12px rgba(0,0,0,0.1);
}
.card-head {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 10px;
}
.card-avatar {
    width: 50px;
    height: 50px;
    border-radius: 10px;
    background-color: #7ebde7;
    color: #fff;
    display: flex;
    justify-content: center;
    align-items: center;
    font-weight: bold;
    margin-right: 10px;
}
.card-name { font-weight: bold; }
.card-sub { font-size: 0.85rem; color: #333; }
.card-actions {
    display: flex;
    gap: 6px;
}
.btn-view {
    flex: 1;
    text-align: center;
    padding: 6px 0;
    background-color: #7ebde7;
    color: #fff;
    border-radius: 8px;
    text-decoration: none;
}
.btn-view:hover { background-color: #0780f8; }
.btn-del {
    padding: 6px 10px;
    border-radius: 8px;
    background-color: #f8d7da;
    color: #721c24;
    border: none;
    cursor: pointer;
}
.btn-del:hover { background-color: #f5c6cb; }

.empty {
    text-align: center;
    padding: 40px 20px;
    background-color: rgba(255,255,255,0.85);
    border-radius: 12px;
    box-shadow: 0 4px 12px rgba(0,0,0,0.1);
}
.empty .icon { font-size: 2.5rem; margin-bottom: 12px; }
.empty h3 { margin-bottom: 6px; }
.empty p { margin-bottom: 12px; }

@media (max-width:600px) {
    .records-grid { grid-template-columns: 1fr; }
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

<div class="page">
    <div class="search-new">
        <form method="GET">
            <input type="text" name="q" placeholder="Search by name…" value="<?php echo htmlspecialchars($_GET['q'] ?? ''); ?>">
            <button type="submit">Search</button>
        </form>
        <a href="students.php" class="btn-new">+ New Record</a>
    </div>

    <?php if (!$tableExists || empty($records)): ?>
    <div class="empty">
        <div class="icon">📋</div>
        <h3><?php echo !$tableExists ? 'No records yet' : (isset($_GET['q']) ? 'No results found' : 'No records yet'); ?></h3>
        <p><?php echo isset($_GET['q']) && $_GET['q'] ? 'Try a different search term.' : 'Fill out the form to add the first student record.'; ?></p>
        <a href="students.php" class="btn-new">+ Add First Record</a>
    </div>
    <?php else: ?>
    <div class="records-grid">
        <?php foreach ($records as $rec): ?>
        <?php $fullname = trim($rec['last_name'] . ', ' . $rec['first_name'] . ' ' . $rec['middle_name']); ?>
        <div class="record-card">
            <div class="card-head">
                <div style="display:flex;align-items:center;flex:1;">
                    <div class="card-avatar"><?php echo strtoupper(substr($rec['first_name'],0,1) . substr($rec['last_name'],0,1)); ?></div>
                    <div>
                        <div class="card-name"><?php echo htmlspecialchars($fullname); ?></div>
                        <div class="card-sub"><?php echo htmlspecialchars($rec['citizenship'] ?: '—'); ?> · Age <?php echo htmlspecialchars($rec['age'] ?: '—'); ?></div>
                    </div>
                </div>
            </div>
            <div class="card-actions">
                <a href="view_student.php?id=<?php echo $rec['id']; ?>" class="btn-view">View</a>
                <form method="POST" onsubmit="return confirm('Delete this record?')">
                    <input type="hidden" name="delete_id" value="<?php echo $rec['id']; ?>">
                    <button type="submit" class="btn-del">🗑</button>
                </form>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
    <?php endif; ?>
</div>

</body>
</html>