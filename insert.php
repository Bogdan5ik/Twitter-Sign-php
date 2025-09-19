<?php
    $con = mysqli_connect("127.0.0.1", "root", "", "twitter");
    $insert = "INSERT INTO sign (name, number) VALUES ('{$_GET['name']}', '{$_GET['number']}')";
    $result_insert = mysqli_query($con, $insert);
    header("Location: /index.php");
    exit;
?>