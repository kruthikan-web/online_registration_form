<?php
// Allow only form submissions
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: index.html");
    exit;
}

// Function to clean the input (protects against malicious HTML/script)
function clean($data) {
    return htmlspecialchars(trim($data));
}

$name    = clean($_POST["name"] ?? "");
$email   = clean($_POST["email"] ?? "");
$phone   = clean($_POST["phone"] ?? "");
$dob     = clean($_POST["dob"] ?? "");
$gender  = clean($_POST["gender"] ?? "");
$course  = clean($_POST["course"] ?? "");
$address = clean($_POST["address"] ?? "");

// Skills come as an array; join them with commas
$skills = isset($_POST["skills"]) ? implode(", ", array_map("clean", $_POST["skills"])) : "None";
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Registration Successful</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <div class="container">
    <h1>Registration Details</h1>
    <p class="success">Registration submitted successfully!</p>

    <table>
      <tr><th>Full Name</th><td><?php echo $name; ?></td></tr>
      <tr><th>Email</th><td><?php echo $email; ?></td></tr>
      <tr><th>Phone</th><td><?php echo $phone; ?></td></tr>
      <tr><th>Date of Birth</th><td><?php echo $dob; ?></td></tr>
      <tr><th>Gender</th><td><?php echo $gender; ?></td></tr>
      <tr><th>Course</th><td><?php echo $course; ?></td></tr>
      <tr><th>Skills</th><td><?php echo $skills; ?></td></tr>
      <tr><th>Address</th><td><?php echo nl2br($address); ?></td></tr>
    </table>

    <a class="back" href="index.html">&laquo; Back to Form</a>
  </div>
</body>
</html>