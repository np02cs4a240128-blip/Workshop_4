<?php
// Initialize variables
$name = $email = $password = $confirm_password = "";
$name_err = $email_err = $password_err = $confirm_password_err = $success_msg = "";

// Handle form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Validate Name
    if (empty($_POST["name"])) {
        $name_err = "Name is required";
    } elseif (!preg_match("/^[a-zA-Z ]+$/", $_POST["name"])) {
        $name_err = "Name can only contain letters and spaces";
    } else {
        $name = htmlspecialchars($_POST["name"]);
    }

    // Validate Email
    if (empty($_POST["email"])) {
        $email_err = "Email is required";
    } elseif (!filter_var($_POST["email"], FILTER_VALIDATE_EMAIL)) {
        $email_err = "Invalid email format";
    } else {
        $email = htmlspecialchars($_POST["email"]);
    }

    // Validate Password
    if (empty($_POST["password"])) {
        $password_err = "Password is required";
    } else {
        $password = $_POST["password"];
        $pattern = "/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[@$!%*?&]).{8,}$/";
        if (!preg_match($pattern, $password)) {
            $password_err = "Password must be at least 8 characters, include uppercase, lowercase, number, and special character";
        }
    }

    // Validate Confirm Password
    if (empty($_POST["confirm_password"])) {
        $confirm_password_err = "Please confirm your password";
    } elseif ($_POST["confirm_password"] !== $password) {
        $confirm_password_err = "Passwords do not match";
    } else {
        $confirm_password = $_POST["confirm_password"];
    }

    // Save data if no errors
    if (empty($name_err) && empty($email_err) && empty($password_err) && empty($confirm_password_err)) {
        $user_data = [
            "name" => $name,
            "email" => $email,
            "password" => password_hash($password, PASSWORD_DEFAULT)
        ];

        $file = 'users.json';
        if (!file_exists($file)) {
            file_put_contents($file, json_encode([])); // Create file if it doesn't exist
        }

        $current_data = json_decode(file_get_contents($file), true);
        if (!is_array($current_data)) $current_data = [];
        $current_data[] = $user_data;
        file_put_contents($file, json_encode($current_data, JSON_PRETTY_PRINT));

        $success_msg = "Registration successful!";
        $name = $email = $password = $confirm_password = "";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Registration Form</title>
<style>
* { box-sizing: border-box; margin: 0; padding: 0; }
body { font-family: Arial, sans-serif; background: #f0f2f5; display: flex; justify-content: center; align-items: center; min-height: 100vh; }

.container { background: #fff; padding: 30px 25px; border-radius: 12px; width: 400px; box-shadow: 0 10px 20px rgba(0,0,0,0.2); }
h2 { text-align: center; margin-bottom: 25px; color: #333; }
.form-group { position: relative; margin-bottom: 20px; }
.form-group input { width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 8px; outline: none; }
.form-group input:focus { border-color: #007bff; }
.form-group label { position: absolute; top: 10px; left: 12px; background: #fff; padding: 0 5px; color: #aaa; pointer-events: none; transition: 0.3s; }
.form-group input:focus + label,
.form-group input:not(:placeholder-shown) + label { top: -10px; left: 10px; font-size: 12px; color: #007bff; }
.error { color: red; font-size: 0.85em; margin-top: 5px; }
.success { color: green; text-align: center; margin-bottom: 10px; }
input[type=submit] { width: 100%; padding: 12px; border: none; border-radius: 8px; background: #007bff; color: #fff; font-size: 16px; cursor: pointer; }
input[type=submit]:hover { background: #0056b3; }
.show-password { display: flex; align-items: center; font-size: 0.9em; margin-bottom: 15px; cursor: pointer; }
.show-password input { margin-right: 8px; }
</style>
</head>
<body>

<div class="container">
<h2>Register</h2>
<?php if(!empty($success_msg)) echo "<p class='success'>$success_msg</p>"; ?>
<form method="post" action="">
    <div class="form-group">
        <input type="text" name="name" id="name" placeholder=" " value="<?php echo $name; ?>">
        <label for="name">Name</label>
        <span class="error"><?php echo $name_err; ?></span>
    </div>
    <div class="form-group">
        <input type="email" name="email" id="email" placeholder=" " value="<?php echo $email; ?>">
        <label for="email">Email</label>
        <span class="error"><?php echo $email_err; ?></span>
    </div>
    <div class="form-group">
        <input type="password" name="password" id="password" placeholder=" ">
        <label for="password">Password</label>
        <span class="error"><?php echo $password_err; ?></span>
    </div>
    <div class="form-group">
        <input type="password" name="confirm_password" id="confirm_password" placeholder=" ">
        <label for="confirm_password">Confirm Password</label>
        <span class="error"><?php echo $confirm_password_err; ?></span>
    </div>
    <label class="show-password">
        <input type="checkbox" id="togglePassword"> Show Passwords
    </label>
    <input type="submit" value="Register">
</form>
</div>

<script>
const togglePassword = document.getElementById('togglePassword');
const password = document.getElementById('password');
const confirmPassword = document.getElementById('confirm_password');
togglePassword.addEventListener('change', function() {
    const type = this.checked ? 'text' : 'password';
    password.type = type;
    confirmPassword.type = type;
});
</script>

</body>
</html>
