<?php
session_start();
include 'db.php';

if (!isset($_SESSION['user_id'])) {
    exit;
}

$chit_id = (int)$_POST['chit_id'];
$member_name = trim($_POST['member_name']);

if ($member_name != '') {

    // Insert member
    mysqli_query($conn,"
        INSERT INTO chit_members (chit_id, member_name)
        VALUES ('$chit_id','".mysqli_real_escape_string($conn,$member_name)."')
    ");

    $member_id = mysqli_insert_id($conn);

    // Create 24 months of payment tracking
    $startMonth = (int)date('m');
    $startYear  = (int)date('Y');

    for ($i = 0; $i < 24; $i++) {

        $month = $startMonth + $i;
        $year  = $startYear;

        if ($month > 12) {
            $year += floor(($month - 1) / 12);
            $month = (($month - 1) % 12) + 1;
        }

        mysqli_query($conn,"
            INSERT INTO payment_history
            (chit_id, member_id, month, year, paid_amount)
            VALUES ('$chit_id','$member_id','$month','$year',0)
        ");
    }
}

header("Location: chit_view.php?chit_id=".$chit_id);
exit;
