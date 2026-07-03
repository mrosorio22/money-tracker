<?php

include 'database/config.php';

if(isset($_POST['save'])){

$type=$_POST['type'];
$category=$_POST['category'];
$amount=$_POST['amount'];
$description=$_POST['description'];
$date=$_POST['date'];

mysqli_query($conn,
"INSERT INTO transactions(type,category,amount,description,date)
VALUES('$type','$category','$amount','$description','$date')");

header("Location: dashboard.php");

}

?>

<form method="POST">

<select name="type">

<option>Income</option>
<option>Expense</option>

</select>

<input type="text" name="category" placeholder="Category">

<input type="number" step="0.01" name="amount">

<input type="text" name="description">

<input type="date" name="date">

<button name="save">
Save
</button>

</form>