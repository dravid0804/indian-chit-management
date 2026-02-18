<?php
session_start();
include 'db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name = $_POST['name'];
    $value = $_POST['value'];
    $monthly = $_POST['monthly'];
    $members = $_POST['members'];
    $months = $_POST['months'];
    $start = $_POST['start'];

    mysqli_query($conn, "INSERT INTO chits
        (chit_name, chit_value, monthly_amount, total_members, duration_months, start_date)
        VALUES ('$name','$value','$monthly','$members','$months','$start')");

    header("Location: dashboard.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Create Chit | Chit Management</title>

<link rel="stylesheet" href="css/style.css">

<style>
/* ===== HEADER ===== */
header{
    background:linear-gradient(90deg,#2d89ef,#1b5fc9);
    color:#fff;
    padding:14px 18px;
    display:flex;
    align-items:center;
    position:fixed;
    top:0;
    width:100%;
    z-index:1000;
}
.menu-btn{
    font-size:22px;
    cursor:pointer;
}
.header-title{
    flex:1;
    text-align:center;
    font-size:20px;
    font-weight:600;
}

/* ===== SIDEBAR ===== */
.sidebar{
    position:fixed;top:0;left:-260px;
    width:260px;height:100%;
    background:#1f2937;
    padding-top:60px;
    transition:.35s ease;
    z-index:1200;
}
.sidebar.show{left:0}
.sidebar a{
    display:block;padding:14px 22px;
    color:#e5e7eb;text-decoration:none
}
.sidebar a:hover{background:#374151}

/* ===== CLOSE BUTTON — RED SQUARE, NO BLUE HOVER ===== */
.close-btn {
    position: absolute;
    top: 12px;
    left: 12px;
    width: 32px;
    height: 32px;
    border-radius: 6px;
    border: none;
    background: #dc3545;
    color: #fff;
    font-size: 18px;
    font-weight: bold;
    cursor: pointer;
    
    display: flex;
    align-items: center;
    justify-content: center;

    /* Remove browser default effects */
    outline: none;
    -webkit-appearance: none;
    -moz-appearance: none;
    appearance: none;
    -webkit-tap-highlight-color: transparent;

    transition: transform 0.2s ease, box-shadow 0.2s ease;
}
/* keep SAME color on hover */ .close-btn:hover{ background:linear-gradient(135deg,#ff4b5c,#c82333); transform:rotate(90deg) scale(1.08); box-shadow:0 6px 14px rgba(0,0,0,.45); } /* keep SAME color on click */ .close-btn:active{ background:linear-gradient(135deg,#ff4b5c,#c82333); transform:scale(.95); } /* remove focus blue ring */ .close-btn:focus{ outline:none; box-shadow:0 4px 10px rgba(0,0,0,.35); }
/* Hover effect: slightly increase size, no color change */
.close-btn:hover {
    transform: scale(1.1);
    box-shadow: 0 4px 8px rgba(0, 0, 0, 0.3);
}

/* Active effect */
.close-btn:active {
    transform: scale(0.95);
}

/* Focus: no outline */
.close-btn:focus {
    outline: none;
    box-shadow: none;
}

.close-btn{
    position:absolute;top:12px;left:12px;
    background:#dc3545;color:#fff;
    border:none;width:32px;height:32px;
    border-radius:6px;cursor:pointer
}

/* ===== OVERLAY ===== */
.overlay{
    position:fixed;
    top:0;
    left:0;
    width:100%;
    height:100%;
    background:rgba(0,0,0,.4);
    display:none;
    z-index:1100;
}
.overlay.show{
    display:block;
}

/* ===== MAIN ===== */
main{
    padding-top:90px;
    transition:.35s ease;
}
main.shift{
    margin-left:260px;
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

<!-- MAIN CONTENT -->
<main id="main">
    <div class="container">
        <h2>Create Chit Group</h2>

        <form method="post">
            <input type="text" name="name" placeholder="Chit Name (e.g. 5 Lakh Chit)" required>
            <input type="number" name="value" placeholder="Total Chit Value (₹)" required>
            <input type="number" name="monthly" placeholder="Monthly Contribution (₹)" required>
            <input type="number" name="members" placeholder="Total Members" required>
            <input type="number" name="months" placeholder="Duration (Months)" required>
            <input type="date" name="start" required>

            <button type="submit">Create Chit</button>
        </form>
    </div>
</main>

<script>
function toggleMenu(){
    document.getElementById('sidebar').classList.toggle('show');
    document.getElementById('overlay').classList.toggle('show');
    document.getElementById('main').classList.toggle('shift');
}
</script>

</body>
</html>
