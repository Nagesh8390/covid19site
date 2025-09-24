<?php
include("db.php");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST['username'];
    $email    = $_POST['email'];
    $password = password_hash($_POST['password'], PASSWORD_BCRYPT);

    $sql = "INSERT INTO users (username,email,password) VALUES ('$username','$email','$password')";
    if ($conn->query($sql) === TRUE) {
        echo "✅ Registration successful! <a href='login.php'>Login here</a>";
        exit;
    } else {
        echo "Error: " . $conn->error;
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Register</title>
    <script>
    function validateForm() {
        let user = document.forms["regForm"]["username"].value.trim();
        let email = document.forms["regForm"]["email"].value.trim();
        let pass = document.forms["regForm"]["password"].value.trim();

        if (!/^[A-Za-z ]{3,50}$/.test(user)) {
            alert("Username must be 3–50 letters only.");
            return false;
        }
        if (!/^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[A-Za-z]{2,}$/.test(email)) {
            alert("Invalid email format.");
            return false;
        }
        if (!/^(?=.*[0-9])(?=.*[!@#$%^&*]).{8,}$/.test(pass)) {
            alert("Password must be 8+ chars with number & special char.");
            return false;
        }
        return true;
    }
    </script>
</head>
<body>
<h2>Register</h2>
<form name="regForm" method="post" onsubmit="return validateForm()">
    Username: <input type="text" name="username" required><br>
    Email: <input type="email" name="email" required><br>
    Password: <input type="password" name="password" required><br>
    <button type="submit">Register</button>
</form>
</body>
</html>
