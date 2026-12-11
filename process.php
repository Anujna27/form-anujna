<?php
function clean($value) {
    return htmlspecialchars(trim((string) $value), ENT_QUOTES, "UTF-8");
}
$isPost = ($_SERVER["REQUEST_METHOD"] === "POST");
$errors = [];
$fullname = "";
$dob = "";
$gender = "";
$email = "";
$mobile = "";
$course = "";
$year = "";
$address = "";
$hobbiesDisplay = "None selected";
if ($isPost) {
    $fullname = trim($_POST["fullname"] ?? "");
    $dob      = trim($_POST["dob"] ?? "");
    $gender   = trim($_POST["gender"] ?? "");
    $email    = trim($_POST["email"] ?? "");
    $mobile   = trim($_POST["mobile"] ?? "");
    $course   = trim($_POST["course"] ?? "");
    $year     = trim($_POST["year"] ?? "");
    $address  = trim($_POST["address"] ?? "");
    $hobbies  = $_POST["hobbies"] ?? [];
    if ($fullname === "") $errors[] = "Full Name is required.";
    if ($dob === "")      $errors[] = "Date of Birth is required.";
    if ($gender === "")   $errors[] = "Gender is required.";
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = "A valid Email Address is required.";
    if (!preg_match("/^[0-9]{10}$/", $mobile))     $errors[] = "A valid 10-digit Mobile Number is required.";
    if ($course === "")   $errors[] = "Course is required.";
    if ($year === "")     $errors[] = "Year of Study is required.";
    if ($address === "")  $errors[] = "Address is required.";
    if (is_array($hobbies) && count($hobbies) > 0) {
        $safeHobbies = array_map("clean", $hobbies);
        $hobbiesDisplay = implode(", ", $safeHobbies);
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Registration Result</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <main class="container">
    <header>
      <h1>Registration Result</h1>
    </header>
    <?php if (!$isPost): ?>
      <div class="notice error">
        No form data was submitted. Please fill out the registration form first.
      </div>
      <a href="index.html" class="btn-link btn-primary">Go to Registration Form</a>
    <?php elseif (count($errors) > 0): ?>
      <div class="notice error">
        <strong>Submission failed due to the following errors:</strong>
        <ul>
          <?php foreach ($errors as $err): ?>
            <li><?php echo clean($err); ?></li>
          <?php endforeach; ?>
        </ul>
      </div>
      <a href="index.html" class="btn-link btn-primary">Back to Form</a>
    <?php else: ?>
      <div class="notice success">
        Registration submitted successfully. Here are the recorded details:
      </div>
      <table>
        <tbody>
          <tr>
            <th scope="row">Full Name</th>
            <td><?php echo clean($fullname); ?></td>
          </tr>
          <tr>
            <th scope="row">Date of Birth</th>
            <td><?php echo clean($dob); ?></td>
          </tr>
          <tr>
            <th scope="row">Gender</th>
            <td><?php echo clean($gender); ?></td>
          </tr>
          <tr>
            <th scope="row">Email Address</th>
            <td><?php echo clean($email); ?></td>
          </tr>
          <tr>
            <th scope="row">Mobile Number</th>
            <td><?php echo clean($mobile); ?></td>
          </tr>
          <tr>
            <th scope="row">Course</th>
            <td><?php echo clean($course); ?></td>
          </tr>
          <tr>
            <th scope="row">Year of Study</th>
            <td><?php echo clean($year); ?></td>
          </tr>
          <tr>
            <th scope="row">Address</th>
            <td><?php echo nl2br(clean($address)); ?></td>
          </tr>
          <tr>
            <th scope="row">Hobbies</th>
            <td><?php echo $hobbiesDisplay; ?></td>
          </tr>
        </tbody>
      </table>
      <a href="index.html" class="btn-link btn-secondary">Register Another Student</a>
    <?php endif; ?>
  </main>
</body>
</html>
