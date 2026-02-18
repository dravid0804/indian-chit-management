<?php
include 'db.php';
$data = json_decode(file_get_contents("php://input"), true);

if($data['action']=='update'){
    mysqli_query($conn,"
        UPDATE chit_members
        SET member_name='".mysqli_real_escape_string($conn,$data['name'])."'
        WHERE id='{$data['id']}'
    ");
}

if($data['action']=='add'){
    mysqli_query($conn,"
        INSERT INTO chit_members (chit_id, member_name)
        VALUES ('{$data['chit_id']}',
        '".mysqli_real_escape_string($conn,$data['name'])."')
    ");
}

if($data['action']=='delete'){
    mysqli_query($conn,"
        UPDATE chit_members SET is_active=0 WHERE id='{$data['id']}'
    ");
}
