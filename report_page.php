<?php

include 'database/config.php';

$result=mysqli_query($conn,

"SELECT
MONTHNAME(date) month,
SUM(CASE WHEN type='Income' THEN amount ELSE 0 END) income,
SUM(CASE WHEN type='Expense' THEN amount ELSE 0 END) expense

FROM transactions

GROUP BY MONTH(date)");

while($row=mysqli_fetch_assoc($result)){

echo $row['month'];

echo " Income: ".$row['income'];

echo " Expense: ".$row['expense'];

echo "<br>";

}