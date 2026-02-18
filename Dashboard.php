<?php
session_start();
include 'db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$result = mysqli_query($conn, "SELECT * FROM chits ORDER BY id DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Chit Management</title>

<style>
/* ===== RESET ===== */
*{box-sizing:border-box}

/* ===== GLOBAL ===== */
body{
    font-family: "Segoe UI", Arial, sans-serif;
    background:#f2f5f9;
    margin:0;
    overflow-x:hidden;
}

/* ===== HEADER ===== */
header{
    background:linear-gradient(90deg,#2d89ef,#1b5fc9);
    color:#fff;
    padding:14px 18px;
    display:flex;
    align-items:center;
    position:fixed;
    width:100%;
    top:0;
    z-index:1000;
}
.menu-btn{
    font-size:22px;
    cursor:pointer;
}
.header-title{
    flex:1;
    text-align:center;
    font-size:22px;
    font-weight:600;
    letter-spacing:1px;
}

/* ===== SIDEBAR ===== */
.sidebar{
    position:fixed;
    top:0; left:-260px;
    width:260px;
    height:100%;
    background:#1f2937;
    color:#fff;
    padding-top:60px;
    transition:0.35s ease;
    z-index:1200;
}
.sidebar.show{ left:0 }

.sidebar a{
    display:block;
    padding:14px 22px;
    color:#e5e7eb;
    text-decoration:none;
    font-size:15px;
}
.sidebar a:hover{
    background:#374151;
}

/* CLOSE BUTTON */
.close-btn{
    position:absolute;
    top:12px;
    left:12px;
    background:#dc3545;
    color:#fff;
    border:none;
    width:32px;
    height:32px;
    border-radius:6px;
    font-size:18px;
    cursor:pointer;
}

/* ===== OVERLAY ===== */
.overlay{
    position:fixed;
    top:0; left:0;
    width:100%; height:100%;
    background:rgba(0,0,0,0.35);
    display:none;
    z-index:1100;
}
.overlay.show{display:block}

/* ===== CONTENT SHIFT ===== */
.main{
    padding:100px 22px 30px;
    transition:0.35s ease;
}
.main.shift{
    margin-left:260px;
}

/* ===== GRID ===== */
.card-grid{
    display:grid;
    grid-template-columns:repeat(auto-fill,minmax(240px,1fr));
    gap:22px;
}

/* ===== CARD ===== */
.chit-card{
    background:#fff;
    border-radius:14px;
    padding:18px;
    position:relative;
    box-shadow:0 10px 25px rgba(0,0,0,.08);
    transition:.25s;
}
.chit-card:hover{
    transform:translateY(-4px);
}

/* ===== DELETE BUTTON ===== */
.del-chit{
    position:absolute;
    top:12px;
    right:12px;
    background:linear-gradient(#ff4d4d,#c82333);
    color:#fff;
    border:none;
    width:34px;
    height:34px;
    border-radius:6px;
    cursor:pointer;
    font-size:15px;
    box-shadow:0 4px 8px rgba(0,0,0,.25);
}
.del-chit:hover{
    background:linear-gradient(#ff6b6b,#dc3545);
}

/* ===== TEXT ===== */
.chit-title{
    font-size:17px;
    font-weight:600;
    margin-bottom:10px;
    color:#111827;
}
.chit-info{
    font-size:14px;
    color:#374151;
    margin-bottom:5px;
}

/* ===== OPEN BUTTON ===== */
.open-btn{
    display:block;
    margin-top:14px;
    background:linear-gradient(#28a745,#1e7e34);
    color:#fff;
    text-align:center;
    padding:10px;
    border-radius:8px;
    text-decoration:none;
    font-weight:500;
}
.open-btn:hover{
    opacity:.9;
}

/* ===== ADD CARD ===== */
.add-card{
    background:#f9fafb;
    border:2px dashed #9ca3af;
    border-radius:14px;
    display:flex;
    align-items:center;
    justify-content:center;
    font-size:46px;
    cursor:pointer;
    color:#6b7280;
    transition:.25s;
}
.add-card:hover{
    background:#eef2f7;
}
</style>
</head>

<body>

<!-- SIDEBAR -->
<div class="sidebar" id="sidebar">
    <button class="close-btn" onclick="toggleMenu()">✕</button>
    <a href="dashboard.php">Dashboard</a>
    <a href="create_chit.php">Create Chit</a>
    <a href="logout.php">Logout</a>
</div>

<div class="overlay" id="overlay" onclick="toggleMenu()"></div>

<!-- HEADER -->
<header>
    <div class="menu-btn" onclick="toggleMenu()">☰</div>
    <div class="header-title">CHIT MANAGEMENT</div>
</header>

<!-- MAIN -->
<div class="main" id="main">
    <div class="card-grid">

        <?php while($row=mysqli_fetch_assoc($result)): ?>
        <div class="chit-card">
            <button class="del-chit" onclick="deleteChit(<?= $row['id'] ?>)">🗑</button>

            <div class="chit-title"><?= htmlspecialchars($row['chit_name']) ?></div>
            <div class="chit-info"><b>Chit Value:</b> ₹<?= number_format($row['chit_value']) ?></div>
            <div class="chit-info"><b>Monthly:</b> ₹<?= number_format($row['monthly_amount']) ?></div>
            <div class="chit-info"><b>Members:</b> <?= $row['total_members'] ?></div>

            <a class="open-btn" href="chit_view.php?chit_id=<?= $row['id'] ?>">Open Chit</a>
        </div>
        <?php endwhile; ?>

        <div class="add-card" onclick="location.href='create_chit.php'">+</div>
    </div>
</div>

<script>
function toggleMenu(){
    document.getElementById('sidebar').classList.toggle('show');
    document.getElementById('overlay').classList.toggle('show');
    document.getElementById('main').classList.toggle('shift');
}

function deleteChit(id){
    if(!confirm("Delete this chit group?\nAll members & payments will be removed.")) return;
    fetch('delete_chit.php',{
        method:'POST',
        headers:{'Content-Type':'application/x-www-form-urlencoded'},
        body:'id='+id
    }).then(()=>location.reload());
}
</script>

</body>
</html>
