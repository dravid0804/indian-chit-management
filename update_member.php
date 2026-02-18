<?php
include 'db.php';

$id = (int)$_POST['id'];
$name = mysqli_real_escape_string($conn, $_POST['name']);

mysqli_query($conn,"
    UPDATE chit_members 
    SET member_name='$name'
    WHERE id='$id'
");
