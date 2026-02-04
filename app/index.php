<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Visitor Management - Sycatel</title>

<style>
body {
    margin:0;
    font-family: Arial, Helvetica, sans-serif;
    background: linear-gradient(120deg,#0f172a,#1e293b);
    color:#fff;
    display:flex;
    justify-content:center;
    align-items:center;
    height:100vh;
}

.container {
    background:#fff;
    color:#333;
    padding:40px;
    border-radius:10px;
    width:420px;
    text-align:center;
    box-shadow:0 15px 40px rgba(0,0,0,0.4);
    animation: fadeIn 0.8s ease-in-out;
}

a.button {
    display:block;
    margin:12px 0;
    padding:14px;
    text-decoration:none;
    color:white;
    background:#2563eb;
    border-radius:6px;
    font-weight:bold;
    transition:.3s;
}

a.button:hover {
    background:#1d4ed8;
    transform:translateY(-2px);
}

@keyframes fadeIn {
    from {opacity:0; transform:translateY(15px);}
    to {opacity:1; transform:translateY(0);}
}
</style>
</head>

<body>
<div class="container">
<h2>Visitor Management System</h2>
<h3>Sycatel Telecom Security</h3>

<a class="button" href="add_visitor.php">Add New Visitor</a>
<a class="button" href="fetch_all.php">View All Visitors</a>
<a class="button" href="fetch_by_reason.php">Filter Visitors</a>

</div>
</body>
</html>
