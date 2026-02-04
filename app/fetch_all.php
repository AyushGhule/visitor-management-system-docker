<?php include 'db.php'; ?>
<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>All Visitors</title>

<style>
body{font-family:Arial;background:#f8fafc;padding:30px;}
table{width:100%;border-collapse:collapse;background:white;}
th,td{padding:10px;border:1px solid #ccc;text-align:left;}
th{background:#2563eb;color:white;}
.container{max-width:1000px;margin:auto;}
a{text-decoration:none;}
</style>
</head>

<body>
<div class="container">
<h2>All Visitors</h2>

<table>
<tr>
<th>Name</th>
<th>Mobile</th>
<th>Email</th>
<th>Contact Person</th>
<th>Reason</th>
<th>Timestamp</th>
</tr>

<?php
$stmt=$pdo->query("SELECT * FROM visitors ORDER BY timestamp DESC");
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
?>
</table>

<br>
<a href="index.php">← Back to Home</a>
</div>
</body>
</html>
