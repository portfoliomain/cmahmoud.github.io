<?php
session_start();
require_once 'db.php';

// Set timezone to Cairo
date_default_timezone_set('Africa/Cairo');

if (isset($_SESSION['user_id'])) {
    header("Location: " . ($_SESSION['role'] === 'admin' ? 'plans-.php' : 'uplan-.php'));
    exit();
}

// Check for remember token
if (!empty($_COOKIE['remember_token'])) {
    $token = $_COOKIE['remember_token'];
    $parts = explode(':', $token);
    
    if (count($parts) === 2) {
        $stmt = $conn->prepare("SELECT user_id FROM auth WHERE selector = ? AND expires > NOW()");
        $stmt->bind_param("s", $parts[0]);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result->num_rows === 1) {
            $token_data = $result->fetch_assoc();
            $user_id = $token_data['user_id'];
            
            // Check if user is locked using new system
            $lock_check = $conn->prepare("SELECT locked, locked_on FROM users WHERE id = ?");
            $lock_check->bind_param("i", $user_id);
            $lock_check->execute();
            $lock_result = $lock_check->get_result();
            
            if ($lock_row = $lock_result->fetch_assoc()) {
                if ($lock_row['locked'] === 'Yes') {
                    $lock_time = date('M j, Y g:i A', strtotime($lock_row['locked_on']));
                    setcookie('remember_token', '', time() - 3600, '/');
                    header("Location: login.php?error=Your account is locked (locked on $lock_time)");
                    exit();
                }
            }
            
            // Proceed with login
            $_SESSION['user_id'] = $user_id;
            $user_stmt = $conn->prepare("SELECT role FROM users WHERE id = ?");
            $user_stmt->bind_param("i", $user_id);
            $user_stmt->execute();
            $user_result = $user_stmt->get_result();
            
            if ($user_result->num_rows === 1) {
                $user = $user_result->fetch_assoc();
                $_SESSION['role'] = $user['role'];
                $conn->query("UPDATE users SET state = 'online' WHERE id = $user_id");
                header("Location: " . ($user['role'] === 'admin' ? 'plans-.php' : 'uplan-.php'));
                exit();
            }
        }
    }
}

// Handle form login
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    
    $stmt = $conn->prepare("SELECT id, password, role FROM users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows === 1) {
        $user = $result->fetch_assoc();
        
        // Check if user is locked using new system
        $lock_check = $conn->prepare("SELECT locked, locked_on FROM users WHERE id = ?");
        $lock_check->bind_param("i", $user['id']);
        $lock_check->execute();
        $lock_result = $lock_check->get_result();
        
        if ($lock_row = $lock_result->fetch_assoc()) {
            if ($lock_row['locked'] === 'Yes') {
                $lock_time = date('M j, Y g:i A', strtotime($lock_row['locked_on']));
                $error = "Your account is locked (locked on $lock_time)";
            }
        }
        
        if (!isset($error) && password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['role'] = $user['role'];
            $conn->query("UPDATE users SET state = 'online' WHERE id = {$user['id']}");
            
            if (isset($_POST['remember'])) {
                $selector = bin2hex(random_bytes(12));
                $validator = bin2hex(random_bytes(32));
                $hashed_validator = password_hash($validator, PASSWORD_DEFAULT);
                $expires = date('Y-m-d H:i:s', time() + 30 * 24 * 60 * 60);
                
                $conn->query("DELETE FROM auth WHERE user_id = {$user['id']}");
                $conn->query("INSERT INTO auth (selector, hashed_validator, user_id, expires) VALUES ('$selector', '$hashed_validator', {$user['id']}, '$expires')");
                setcookie('remember_token', "$selector:$validator", time() + 30 * 24 * 60 * 60, '/', '', false, true);
            }
            
            header("Location: " . ($user['role'] === 'admin' ? 'plans-.php' : 'uplan-.php'));
            exit();
        } else {
            $error = $error ?? "Invalid email or password";
        }
    } else {
        $error = "Invalid email or password";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Login | Webrise</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="manifest" href="/manifest.json">
<meta name="theme-color" content="#2196f3">

    <link rel="stylesheet" href="https://unicons.iconscout.com/release/v4.0.0/css/line.css">
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css">
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            margin: 0;
            padding: 0;
            height: 100vh;
            display: flex;
            overflow: hidden;
        }
        
        .split-container {
            display: flex;
            width: 100%;
            height: 100%;
        }
        
        .image-side {
            flex: 1;
            background: url('images/coach.png') no-repeat center center;
            background-size: contain;
            position: relative;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        
        .image-side::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(26, 62, 114, 0.7);
        }
        
        .image-content {
            position: relative;
            z-index: 1;
            color: white;
            text-align: center;
            padding: 20px;
        }
        
        .image-content i {
            font-size: 40px;
            margin-bottom: 15px;
        }
        
        .image-content h2 {
            font-size: 2.5rem;
            margin-bottom: 10px;
        }
        
        .login-side {
            flex: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            background: white;
        }
        
        .login-container {
            background: linear-gradient(rgba(26, 62, 114, 0.9), rgba(26, 62, 114, 0.9));
            padding: 30px;
            border-radius: 10px;
            width: 100%;
            max-width: 450px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.3);
        }
        
        .btn-primary {
            background-color: #1a3e72;
            border: none;
        }
        
        .btn-primary:hover {
            background-color: #0d2b57;
        }
        
        .form-control:focus {
            box-shadow: 0 0 0 0.2rem rgba(26, 62, 114, 0.25);
            border-color: #1a3e72;
        }
        
        .password-toggle {
            position: absolute;
            right: 15px;
            top: 40%;
            cursor: pointer;
            color: white;
        }
        
        .remember-me {
            display: flex;
            align-items: center;
            color: white;
        }
        
        .remember-me input {
            margin-right: 8px;
        }
        
        .form-group label {
            color: white;
        }
        
        .text-center a {
            color: #a3c1ff;
        }
        
        .text-center a:hover {
            color: #ffffff;
            text-decoration: none;
        }
        
        @media (max-width: 768px) {
            .split-container {
                flex-direction: column;
            }
            
            .image-side {
                display: none;
            }
            
            .login-side {
                background: linear-gradient(rgba(26, 62, 114, 0.9), rgba(26, 62, 114, 0.9)), url('images/coach.png') no-repeat center center ;
                background-size: contain;
            }
        }
    </style>
</head>
<body>
    <div class="split-container">
        <div class="image-side">
            <div class="image-content">
                <i class="uil uil-dumbbell"></i>
                <h2>C.Mahmoud Khalil</h2>
                <p>Access your personal training dashboard. Let's build your body plan.</p>
            </div>
        </div>
        
<div class="login-side">
    <div class="login-container animate__animated animate__fadeIn">
        <div style="display: flex; justify-content: center; margin-bottom: 20px;">
            <div style="
                width: 150px;
                height: 150px;
                border-radius: 50%;
                background: white;
                display: flex;
                align-items: center;
                justify-content: center;
                overflow: hidden;
                border: 3px solid white;
                box-shadow: 0 2px 10px rgba(0,0,0,0.2);
            ">
                <img src="images/mklogo.png" alt="Logo" style="
                    width: 100%;
                    height: 100%;
                    object-fit: contain;
                    padding: 10px;
                ">
            </div>
        </div>
        <?php if (isset($error)): ?>
            <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>
                <form method="POST" action="">
                    <div class="form-group">
                        <label>Email address</label>
                        <input type="email" name="email" class="form-control" placeholder="Enter email" required>
                    </div>

                    <div class="form-group position-relative">
                        <label>Password</label>
                        <input type="password" name="password" id="password" class="form-control" placeholder="Enter password" required>
                        <i class="uil uil-eye password-toggle" id="togglePassword"></i>
                    </div>

                    <div class="form-group remember-me">
                        <input type="checkbox" name="remember" id="remember">
                        <label for="remember">Remember me</label>
                    </div>

                    <button type="submit" class="btn btn-primary btn-block" style="background-color: white;
    color: #007bff;
    font-weight: 600;
    margin-bottom: 29px;">Login</button>

                    <p class="text-center mt-3" style="color:white">
                        Don't have an account? <a href="register.php">Register</a>
                    </p>
                </form>
            </div>
        </div>
    </div>

    <script>
        const toggle = document.querySelector('#togglePassword');
        const password = document.querySelector('#password');

        toggle.addEventListener('click', () => {
            const type = password.getAttribute('type') === 'password' ? 'text' : 'password';
            password.setAttribute('type', type);
            toggle.classList.toggle('uil-eye-slash');
        });
    </script>
    
    <style>
            @media (max-width: 768px) {

    .login-container {
        background: linear-gradient(rgba(26, 62, 114, 0.9), rgba(26, 62, 114, 0.9)) !important;
        margin-top: 127px;
        width: 81%;
    }
                   
                .login-side {
        background-image: url(images/mostafa.jpg);
        background-size: cover;
        background-repeat: no-repeat;
        background-position: center center;
    }
}
    </style>
</body>
</html>