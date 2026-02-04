<?php include 'db.php'; ?>
<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Add Visitor</title>

<style>
body {font-family:Arial; background:#f1f5f9; padding:30px;}
.container {max-width:600px; margin:auto; background:white; padding:25px; border-radius:8px; box-shadow:0 10px 25px rgba(0,0,0,0.1);}
input,select {width:100%; padding:10px; margin:8px 0;}
button {background:#2563eb; color:white; padding:12px; border:none; width:100%; cursor:pointer;}
button:hover {background:#1e40af;}
a {text-decoration:none;}
.success {color:green;}
</style>
</head>

<body>
<div class="container">
<h2>Add Visitor</h2>

<form method="post">
<input type="text" name="name" placeholder="Visitor Name" required>
<input type="text" name="mobile" placeholder="Mobile Number" required>
<input type="email" name="email" placeholder="Email">
<input type="text" name="contact_person" placeholder="Contact Person">

<select name="visit_reason">
<option value="purchasing">Purchasing</option>
<option value="enquiry">Enquiry</option>
<option value="dispute">Dispute</option>
<option value="meeting">Meeting</option>
<option value="presentation">Presentation</option>
<option value="others">Others</option>
</select>

<button name="submit">Add Visitor</button>
</form>

<br>
<a href="index.php">← Back to Home</a>

<?php
if (isset($_POST['submit'])) {
    $stmt = $pdo->prepare("INSERT INTO visitors (name,mobile,email,contact_person,visit_reason,timestamp) VALUES (?,?,?,?,?,?)");
    $stmt->execute([
        $_POST['name'],
        $_POST['mobile'],
        $_POST['email'],
        $_POST['contact_person'],
        $_POST['visit_reason'],
        date('Y-m-d H:i:s')
    ]);
    echo "<p class='success'>Visitor added successfully!</p>";
}
?>
</div>
</body>
</html>
