<?php

include 'database/config.php';

$id=$_GET['id'];

mysqli_query($conn,
"DELETE FROM transactions WHERE id='$id'");

header("Location: dashboard.php");