<?php include 'db.php'; ?>
<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Filter Visitors</title>

<style>
body{font-family:Arial;background:#f1f5f9;padding:30px;}
.container{max-width:1000px;margin:auto;background:white;padding:20px;border-radius:8px;}
table{width:100%;border-collapse:collapse;margin-top:15px;}
th,td{padding:10px;border:1px solid #ccc;}
th{background:#2563eb;color:white;}
select,button{padding:10px;margin:5px 0;}
</style>
</head>

<body>
<div class="container">
<h2>Filter Visitors by Reason</h2>

<form method="post">
<select name="visit_reason">
<option value="purchasing">Purchasing</option>
<option value="enquiry">Enquiry</option>
<option value="dispute">Dispute</option>
<option value="meeting">Meeting</option>
<option value="presentation">Presentation</option>
<option value="others">Others</option>
</select>

<button name="filter">Filter</button>
</form>

<?php
if(isset($_POST['filter'])){
$stmt=$pdo->prepare("SELECT * FROM visitors WHERE visit_reason=?");
$stmt->execute([$_POST['visit_reason']]);

echo "<table>
<tr>
<th>Name</th>
<th>Mobile</th>
<th>Email</th>
<th>Contact Person</th>
<th>Reason</th>
<th>Timestamp</th>
</tr>";

while($row=$stmt->fetch()){
echo "<tr>
<td>{$row['name']}</td>
<td>{$row['mobile']}</td>
<td>{$row['email']}</td>
<td>{$row['contact_person']}</td>
<td>{$row['visit_reason']}</td>
<td>{$row['timestamp']}</td>
</tr>";
}

echo "</table>";
}
?>

<br>
<a href="index.php">← Back to Home</a>
</div>
</body>
</html>
