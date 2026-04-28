<?php
$name = $email = $username = $age = $gender = $course = "";
$error = [];

if (isset($_POST['register'])) {

    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $username = trim($_POST['username']);
    $password = $_POST['password'];
    $confirmPassword = $_POST['confirmPassword'];
    $age = $_POST['age'];
    $gender = isset($_POST['gender']) ? $_POST['gender'] : "";
    $course = $_POST['course'];
    $terms = isset($_POST['terms']);

    
    if (empty($name) || empty($email) || empty($username) || empty($password) || empty($confirmPassword) || empty($age) || empty($gender) || empty($course)) {
        $error[] = "All fields are required!";
    }

    if (!preg_match("/^[a-zA-Z ]*$/", $name)) {
        $error[] = "Name must contain only letters and spaces!";
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error[] = "Invalid email format!";
    }

    if (strlen($username) < 5) {
        $error[] = "Username must be at least 5 characters!";
    }

    if (strlen($password) < 6) {
        $error[] = "Password must be at least 6 characters!";
    }

    if ($password !== $confirmPassword) {
        $error[] = "Passwords do not match!";
    }

    if ($age < 18) {
        $error[] = "Age must be 18 or above!";
    }

    if (empty($gender)) {
        $error[] = "Please select gender!";
    }

    if ($course == "") {
        $error[] = "Please select a course!";
    }

    if (!$terms) {
        $error[] = "You must accept Terms & Conditions!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Registration Form</title>
    <style>
        body { font-family: Arial; margin: 40px; }
        input, select { padding: 8px; margin: 5px 0; width: 300px; }
        .error { color: red; }
        .success { color: green; font-weight: bold; }
    </style>
</head>
<body>

<h2>Student Registration Form</h2>

<?php

if (!empty($error)) {
    foreach ($error as $e) {
        echo "<p class='error'>$e</p>";
    }
}


if (isset($_POST['register']) && empty($error)) {
    echo "<p class='success'>Registration Successful!</p>";
    echo "<h3>Submitted Details:</h3>";
    echo "Name: $name <br>";
    echo "Email: $email <br>";
    echo "Username: $username <br>";
    echo "Age: $age <br>";
    echo "Gender: $gender <br>";
    echo "Course: $course <br>";
}
?>


<?php if (!(isset($_POST['register']) && empty($error))) { ?>

<form method="POST">

    <input type="text" name="name" placeholder="Full Name" value="<?php echo $name; ?>"><br>

    <input type="text" name="email" placeholder="Email" value="<?php echo $email; ?>"><br>

    <input type="text" name="username" placeholder="Username" value="<?php echo $username; ?>"><br>

    <input type="password" name="password" placeholder="Password"><br>

    <input type="password" name="confirmPassword" placeholder="Confirm Password"><br>

    <input type="number" name="age" placeholder="Age" value="<?php echo $age; ?>"><br>

    Gender:
    <input type="radio" name="gender" value="Male" <?php if($gender=="Male") echo "checked"; ?>> Male
    <input type="radio" name="gender" value="Female" <?php if($gender=="Female") echo "checked"; ?>> Female
    <br><br>

    Course:
    <select name="course">
        <option value="">Select Course</option>
        <option value="CSE" <?php if($course=="CSE") echo "selected"; ?>>CSE</option>
        <option value="EEE" <?php if($course=="EEE") echo "selected"; ?>>EEE</option>
        <option value="BBA" <?php if($course=="BBA") echo "selected"; ?>>BBA</option>
    </select><br><br>

    <input type="checkbox" name="terms" <?php if(isset($_POST['terms'])) echo "checked"; ?>> I agree to Terms & Conditions <br><br>

    <input type="submit" name="register" value="Register">

</form>

<?php } ?>

</body>
</html>