<?php

$nameErr = $emailErr = $passErr = $confirmErr = "";
$successMsg = "";
$name = $email = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    if (empty($_POST["name"])) {
        $nameErr = "Name is required";
    } else {
        $name = htmlspecialchars($_POST["name"]);
    }

    // Email validation
    if (empty($_POST["email"])) {
        $emailErr = "Email is required";
    } else {
        $email = htmlspecialchars($_POST["email"]);
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $emailErr = "Invalid email format";
        }
    }


    if (empty($_POST["password"])) {
        $passErr = "Password is required";
    } else {
        $password = $_POST["password"];

        // Check strength (minimum 6 chars + 1 special character)
        if (strlen($password) < 6 || !preg_match('/[!@#$%^&*]/', $password)) {
            $passErr = "Password must be at least 6 characters long and include a special character.";
        }
    }

    // Confirm password validation
    if (empty($_POST["confirm_password"])) {
        $confirmErr = "Confirm password is required";
    } else {
        $confirm_password = $_POST["confirm_password"];

        if ($confirm_password !== $password) {
            $confirmErr = "Passwords do not match";
        }
    }

    // If NO errors → process data
    if ($nameErr == "" && $emailErr == "" && $passErr == "" && $confirmErr == "") {

        // ----------- STEP 3: READ JSON FILE ------------ //
        $file = "users.json";

        if (!file_exists($file)) {
            $errorMsg = "JSON file not found.";
        } else {
            $jsonData = file_get_contents($file);
            $users = json_decode($jsonData, true);

            if (!is_array($users)) {
                $users = [];
            }

            // ----------- STEP 4: HASH PASSWORD ------------ //
            $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

            // ----------- STEP 5: CREATE NEW USER ------------ //
            $newUser = [
                "name" => $name,
                "email" => $email,
                "password" => $hashedPassword
            ];

            // Add user to array
            $users[] = $newUser;

            // ----------- STEP 6: WRITE BACK TO JSON ------------ //
            if (file_put_contents($file, json_encode($users, JSON_PRETTY_PRINT))) {
                $successMsg = "Registration successful!";
            } else {
                $errorMsg = "Error writing to JSON file.";
            }
        }
    }
}
?>



<!DOCTYPE html>
<html>
<head>
    <title>User Registration</title>
    <style>
body {
    margin: 0;
    height: 100vh;
    display: flex;
    justify-content: center;
    align-items: center;
    font-family: "Segoe UI", Arial, sans-serif;
    background: #f4f6f8;
}

.form-box {
    width: 320px;
    padding: 25px;
    background: #ffffff;
    border-radius: 12px;
    box-shadow: 0 12px 25px rgba(0, 0, 0, 0.12);
    text-align: center;
}

label {
    font-weight: 600;
    display: block;
    text-align: left;
    margin-bottom: 6px;
    color: #333;
}

input {
    width: 100%;
    padding: 10px;
    margin-bottom: 14px;
    border: 1px solid #ccc;
    border-radius: 6px;
    box-sizing: border-box;
}

input:focus {
    border-color: #4f46e5;
    outline: none;
}

button {
    width: 100%;
    padding: 11px;
    background: #4f46e5;
    color: #fff;
    border: none;
    border-radius: 6px;
    font-size: 15px;
    cursor: pointer;
}

button:hover {
    background: #4338ca;
}

.error {
    color: #dc2626;
    font-size: 13px;
}

.success {
    color: #16a34a;
    font-size: 14px;
    margin-bottom: 10px;
}

    </style>
</head>
<body>
<div class="form-box">

    <?php if ($successMsg) echo "<p class='success'>$successMsg</p>"; ?>
    <?php if (!empty($errorMsg)) echo "<p class='error'>$errorMsg</p>"; ?>

    <h2>User Registration</h2>

    <form method="POST" action="">
        <label>Name:</label>
        <input type="text" name="name" value="<?php echo $name; ?>">
        <span class="error"><?php echo $nameErr; ?></span>

        <label>Email:</label>
        <input type="text" name="email" value="<?php echo $email; ?>">
        <span class="error"><?php echo $emailErr; ?></span>

        <label>Password:</label>
        <input type="password" name="password">
        <span class="error"><?php echo $passErr; ?></span>

        <label>Confirm Password:</label>
        <input type="password" name="confirm_password">
        <span class="error"><?php echo $confirmErr; ?></span>

        <button type="submit">Register</button>
    </form>

</div>

</body>
</html>