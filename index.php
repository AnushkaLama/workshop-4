<?php
$name = $email = $password = $confirm_password = "";
$errors = [
    'name' => '',
    'email' => '',
    'password' => '',
    'confirm_password' => '',
    'general' => ''
];
$success_message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    $name = trim($_POST["name"]);
    $email = trim($_POST["email"]);
    $password = $_POST["password"];
    $confirm_password = $_POST["confirm_password"];

    $isValid = true;

    if (empty($name)) {
        $errors['name'] = "Name is required.";
        $isValid = false;
    }

    if (empty($email)) {
        $errors['email'] = "Email is required.";
        $isValid = false;
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors['email'] = "Invalid email format.";
        $isValid = false;
    }

    if (empty($password)) {
        $errors['password'] = "Password is required.";
        $isValid = false;
    } elseif (strlen($password) < 8) {
        $errors['password'] = "Password must be at least 8 characters.";
        $isValid = false;
    } elseif (!preg_match('/[\W]/', $password)) { 
        $errors['password'] = "Password must contain at least one special character.";
        $isValid = false;
    }

    if ($password !== $confirm_password) {
        $errors['confirm_password'] = "Passwords do not match.";
        $isValid = false;
    }

    if ($isValid) {
        $file_path = 'users.json';

        if (!file_exists($file_path)) {
            file_put_contents($file_path, json_encode([]));
        }

        $json_data = file_get_contents($file_path);
        
        if ($json_data === false) {
            $errors['general'] = "Error reading the database.";
        } else {
            $users_array = json_decode($json_data, true);
            
            if (!is_array($users_array)) {
                $users_array = [];
            }

            $hashed_password = password_hash($password, PASSWORD_DEFAULT);

            $new_user = [
                'name' => $name,
                'email' => $email,
                'password' => $hashed_password,
                'registered_at' => date('Y-m-d H:i:s')
            ];

            $users_array[] = $new_user;

            $json_output = json_encode($users_array, JSON_PRETTY_PRINT);

            if (file_put_contents($file_path, $json_output)) {
                $success_message = "Registration successful! User has been saved.";
                
                $name = $email = $password = $confirm_password = "";
            } else {
                $errors['general'] = "Error writing to the database. Please check file permissions.";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Registration</title>
    <style>
@import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap');

* {
    box-sizing: border-box;
}

body {
    font-family: 'Poppins', sans-serif;
    margin: 0;
    min-height: 100vh;
    background: linear-gradient(135deg, #fbc2eb, #a6c1ee);
    display: flex;
    align-items: center;
    justify-content: center;
}

.container {
    width: 100%;
    max-width: 420px;
    background: #ffffff;
    padding: 28px;
    border-radius: 18px;
    box-shadow: 0 25px 40px rgba(0,0,0,0.15);
    animation: popIn 0.6s ease;
}

@keyframes popIn {
    from {
        transform: scale(0.9);
        opacity: 0;
    }
    to {
        transform: scale(1);
        opacity: 1;
    }
}

h2 {
    text-align: center;
    margin-bottom: 20px;
    color: #444;
    font-weight: 600;
}

.form-group {
    margin-bottom: 16px;
}

label {
    display: block;
    font-size: 0.9rem;
    margin-bottom: 6px;
    color: #555;
}

input[type="text"],
input[type="email"],
input[type="password"] {
    width: 100%;
    padding: 12px 14px;
    border-radius: 12px;
    border: 1.5px solid #ddd;
    font-size: 0.95rem;
    transition: all 0.25s ease;
}

input:focus {
    outline: none;
    border-color: #a6c1ee;
    box-shadow: 0 0 0 4px rgba(166,193,238,0.25);
}

.error {
    color: #e74c3c;
    font-size: 0.75rem;
    margin-top: 4px;
}

.success {
    background: #e6f9f0;
    color: #1e7f55;
    padding: 12px;
    border-radius: 12px;
    margin-bottom: 16px;
    text-align: center;
    font-size: 0.9rem;
}

.general-error {
    background: #fdecea;
    color: #b3392f;
    padding: 12px;
    border-radius: 12px;
    margin-bottom: 16px;
    text-align: center;
    font-size: 0.9rem;
}

button {
    width: 100%;
    padding: 12px;
    border-radius: 14px;
    border: none;
    background: linear-gradient(135deg, #ff9a9e, #fad0c4);
    color: #fff;
    font-size: 1rem;
    font-weight: 600;
    cursor: pointer;
    transition: transform 0.15s ease, box-shadow 0.15s ease;
    box-shadow: 0 10px 18px rgba(0,0,0,0.15);
}

button:hover {
    transform: translateY(-2px);
    box-shadow: 0 14px 24px rgba(0,0,0,0.2);
}

button:active {
    transform: translateY(0);
    box-shadow: 0 8px 14px rgba(0,0,0,0.15);
}
</style>

</head>
<body>

<div class="container">
    <h2>Register new account 😋</h2>

    <?php if ($success_message): ?>
        <div class="success"><?php echo $success_message; ?></div>
    <?php endif; ?>

    <?php if ($errors['general']): ?>
        <div class="general-error"><?php echo $errors['general']; ?></div>
    <?php endif; ?>

    <form action="registration.php" method="POST">
        <div class="form-group">
            <label for="name">Full Name:</label>
            <input type="text" id="name" name="name" value="<?php echo htmlspecialchars($name); ?>">
            <span class="error"><?php echo $errors['name']; ?></span>
        </div>

        <div class="form-group">
            <label for="email">Email Address:</label>
            <input type="email" id="email" name="email" value="<?php echo htmlspecialchars($email); ?>">
            <span class="error"><?php echo $errors['email']; ?></span>
        </div>

        <div class="form-group">
            <label for="password">Password:</label>
            <input type="password" id="password" name="password">
            <span class="error"><?php echo $errors['password']; ?></span>
        </div>

        <div class="form-group">
            <label for="confirm_password">Confirm Password:</label>
            <input type="password" id="confirm_password" name="confirm_password">
            <span class="error"><?php echo $errors['confirm_password']; ?></span>
        </div>

        <button type="submit">Register</button>
    </form>
</div>
