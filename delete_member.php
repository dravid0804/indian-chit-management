<?php
session_start();
include 'db.php';

if(!isset($_SESSION['user_id'])) exit;

$id = (int)$_GET['id'];
$chit_id = (int)$_GET['chit_id'];

mysqli_query($conn,"DELETE FROM payment_history WHERE member_id='$id'");
mysqli_query($conn,"DELETE FROM chit_members WHERE id='$id'");

header("Location: chit_view.php?chit_id=".$chit_id);
