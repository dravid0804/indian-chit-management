<?php
include 'db.php';
$id = (int)$_POST['id'];

mysqli_query($conn,"DELETE FROM payment_history WHERE chit_id=$id");
mysqli_query($conn,"DELETE FROM chit_members WHERE chit_id=$id");
mysqli_query($conn,"DELETE FROM chits WHERE id=$id");
