<?php
session_start();
include 'db.php';

if (!isset($_SESSION['user_id'])) {
    exit("Unauthorized");
}

$member_id = (int)($_GET['member_id'] ?? 0);
$chit_id   = (int)($_GET['chit_id'] ?? 0);

/* SAFE QUERY */
$sql = "
SELECT month, year, paid_amount, paid_date
FROM payment_history
WHERE member_id='$member_id' AND chit_id='$chit_id'
ORDER BY year DESC, month DESC
";

$res = mysqli_query($conn, $sql);

if (!$res) {
    die("Query Error: " . mysqli_error($conn));
}
?>
<!DOCTYPE html>
<html>
<head>
<title>Payment History</title>

<style>
body{
    font-family:Segoe UI, Arial;
    background:#f4f6f8;
    margin:0;
}
h2{
    text-align:center;
    margin:20px 0;
}
table{
    width:90%;
    margin:0 auto 30px;
    background:#fff;
    border-radius:14px;
    box-shadow:0 12px 30px rgba(0,0,0,.1);
    border-collapse:collapse;
    overflow:hidden;
}
th{
    background:#2d89ef;
    color:#fff;
    padding:14px;
}
td{
    padding:12px;
    text-align:center;
    border-bottom:1px solid #eee;
}
tr:hover{background:#f0f7ff}
.empty{
    text-align:center;
    padding:20px;
    color:#666;
}
</style>
</head>

<body>

<h2>Payment History</h2>

<table>
<tr>
<th>Month</th>
<th>Year</th>
<th>Amount</th>
<th>Date</th>
</tr>

<?php if(mysqli_num_rows($res)==0): ?>
<tr>
<td colspan="4" class="empty">No payment history available</td>
</tr>
<?php else: ?>
<?php while($r=mysqli_fetch_assoc($res)): ?>
<tr>
<td><?= date('F', mktime(0,0,0,$r['month'])) ?></td>
<td><?= $r['year'] ?></td>
<td>₹<?= $r['paid_amount'] ?></td>
<td><?= $r['paid_date'] ?></td>
</tr>
<?php endwhile; ?>
<?php endif; ?>

</table>

</body>
</html>
