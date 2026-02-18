<?php
include 'db.php';

$chit_id   = $_POST['chit_id'];
$member_id = $_POST['member_id'];
$month     = $_POST['month'];
$year      = $_POST['year'];
$paid_now  = (int)$_POST['amount_paid'];

/* Insert history entry */
if ($paid_now > 0) {
    mysqli_query($conn, "
        INSERT INTO payment_history 
        (chit_id, member_id, month, year, paid_amount)
        VALUES ('$chit_id','$member_id','$month','$year','$paid_now')
    ");
}

/* Calculate total paid */
$r = mysqli_fetch_assoc(mysqli_query($conn, "
    SELECT SUM(paid_amount) AS total_paid
    FROM payment_history
    WHERE chit_id='$chit_id'
    AND member_id='$member_id'
    AND month='$month'
    AND year='$year'
"));

$totalPaid = $r['total_paid'] ?? 0;

/* Monthly amount */
$c = mysqli_fetch_assoc(mysqli_query($conn,"
    SELECT monthly_amount FROM chits WHERE id='$chit_id'
"));

$totalAmount = $c['monthly_amount'];
$remaining = $totalAmount - $totalPaid;

/* Upsert member_monthly */
mysqli_query($conn, "
    INSERT INTO member_monthly
    (chit_id, member_id, month, year, total_amount, amount_paid, amount_remaining)
    VALUES
    ('$chit_id','$member_id','$month','$year','$totalAmount','$totalPaid','$remaining')
    ON DUPLICATE KEY UPDATE
    amount_paid='$totalPaid',
    amount_remaining='$remaining'
");

header("Location: chit_view.php?chit_id=$chit_id&month=$month&year=$year");
