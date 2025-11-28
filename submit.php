<?php
if ($_SERVER["REQUEST_METHOD"] === "POST") {
function clean($data) {
return htmlspecialchars(trim($data));
}


$name = clean($_POST['name']);
$email = clean($_POST['email']);
$phone = clean($_POST['phone']);
$dob = clean($_POST['dob']);
$address = clean($_POST['address']);
$education = clean($_POST['education']);
$skills = clean($_POST['skills']);
$statement = clean($_POST['statement']);
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Submitted Details</title>
<style>
body { font-family: Arial; background: #f6f7f9; }
.box {
width: 500px;
background: #fff;
margin: auto;
margin-top: 40px;
padding: 25px;
border-radius: 12px;
box-shadow: 0 0 10px rgba(0,0,0,0.1);
}
h2 { color: #1e3d58; }
.row { margin: 10px 0; }
.label { font-weight: bold; }
button {
margin-top: 20px;
padding: 10px 15px;
background: #1e3d58;
color: #fff;
border: none;
border-radius: 8px;
cursor: pointer;
}
button:hover { background: #14283e; }
</style>
</head>
<body>
<div class="box">
<h2>Form Submitted Successfully</h2>
<div class="row"><span class="label">Name:</span> <?php echo $name; ?></div>
<div class="row"><span class="label">Email:</span> <?php echo $email; ?></div>
<div class="row"><span class="label">Phone:</span> <?php echo $phone; ?></div>
<div class="row"><span class="label">Date of Birth:</span> <?php echo $dob; ?></div>
<div class="row"><span class="label">Address:</span> <?php echo $address; ?></div>
<div class="row"><span class="label">Education:</span> <?php echo $education; ?></div>
<div class="row"><span class="label">Skills:</span> <?php echo $skills; ?></div>
<div class="row"><span class="label">Statement:</span> <?php echo nl2br($statement); ?></div>


<button onclick="window.print()">Print</button>
</div>
</body>
</html>