<?php
include 'database/config.php';

$totalIncome = mysqli_fetch_assoc(mysqli_query($conn,
"SELECT SUM(amount) total FROM transactions WHERE type='Income'"))['total'];

$totalExpense = mysqli_fetch_assoc(mysqli_query($conn,
"SELECT SUM(amount) total FROM transactions WHERE type='Expense'"))['total'];

$balance = $totalIncome - $totalExpense;

$result = mysqli_query($conn,
"SELECT * FROM transactions ORDER BY date DESC");
?>

<!DOCTYPE html>

<html>

<head>

<title>Money Tracker</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body>

<div class="container mt-4">

<h2>Money Tracker</h2>

<div class="row">

<div class="col">
<div class="card bg-success text-white">
<div class="card-body">
Income
<h3>₱<?=number_format($totalIncome,2)?></h3>
</div>
</div>
</div>

<div class="col">
<div class="card bg-danger text-white">
<div class="card-body">
Expense
<h3>₱<?=number_format($totalExpense,2)?></h3>
</div>
</div>
</div>

<div class="col">
<div class="card bg-primary text-white">
<div class="card-body">
Balance
<h3>₱<?=number_format($balance,2)?></h3>
</div>
</div>
</div>

</div>

<br>

<a href="add_transaction.php" class="btn btn-success">
Add Transaction
</a>

<table class="table table-bordered mt-3">

<tr>

<th>Date</th>
<th>Type</th>
<th>Category</th>
<th>Amount</th>
<th>Description</th>
<th>Action</th>

</tr>

<?php while($row=mysqli_fetch_assoc($result)){ ?>

<tr>

<td><?=$row['date']?></td>
<td><?=$row['type']?></td>
<td><?=$row['category']?></td>
<td>₱<?=$row['amount']?></td>
<td><?=$row['description']?></td>

<td>

<a href="edit_transaction.php?id=<?=$row['id']?>" class="btn btn-warning btn-sm">Edit</a>

<a href="delete_transaction.php?id=<?=$row['id']?>" class="btn btn-danger btn-sm">Delete</a>

</td>

</tr>

<?php } ?>

</table>

</div>

</body>

</html>