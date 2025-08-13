<?php
session_start();
include 'db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $role = mysqli_real_escape_string($conn, $_POST['role']);

    $query = "INSERT INTO users (username, email, password, role, status) VALUES ('$username', '$email', '$password', '$role', 'offline')";
    
    if (mysqli_query($conn, $query)) {
        $user_id = mysqli_insert_id($conn);
        
        if ($role === 'admin') {
            // Insert into admin requests table
            $request_query = "INSERT INTO admin_requests (user_id, username, email) VALUES ('$user_id', '$username', '$email')";
            mysqli_query($conn, $request_query);
            
            // Set session as pending admin
            $_SESSION['pending_admin'] = true;
            $_SESSION['user_id'] = $user_id;
            header('Location: pending_admin.php');
            exit();
        } else {
            // Regular user flow
            $_SESSION['user_id'] = $user_id;
            $_SESSION['role'] = $role;
            header('Location: uplan.php?id='.$user_id);
            exit();
        }
    } else {
        $error = "Error: " . mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Register | Webrise</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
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
        
        .register-side {
            flex: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            background: white;
        }
        
        .register-container {
            background: linear-gradient(rgba(26, 62, 114, 0.9), rgba(26, 62, 114, 0.9));
            padding: 30px;
            border-radius: 10px;
            width: 100%;
            max-width: 450px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.3);
        }
        
        .btn-primary {
            background-color: white;
            color: #1a3e72;
            border: none;
            font-weight: 600;
        }
        
        .btn-primary:hover {
            background-color: #f0f0f0;
            color: #0d2b57;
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
        
        select.form-control {
            background-color: rgba(255, 255, 255, 0.9);
            color: #333;
        }
        
        @media (max-width: 768px) {
            .split-container {
                flex-direction: column;
            }
            
            .image-side {
                display: none;
            }
            
            .register-side {
                background: linear-gradient(rgba(26, 62, 114, 0.9), rgba(26, 62, 114, 0.9)), url('images/coach.png') no-repeat center center;
                background-size: contain;
            }
            
            .register-container {
                background: linear-gradient(rgba(26, 62, 114, 0.9), rgba(26, 62, 114, 0.9)) !important;
                margin-top: 127px;
                width: 81%;
            }
        }
    </style>
</head>
<body>
    <div class="split-container">
        <div class="image-side">
            <div class="image-content">
                <i class="uil uil-dumbbell"></i>
                <h2>C.Mostafa Khalil</h2>
                <p>Join our fitness community. Start your journey today.</p>
            </div>
        </div>
        
        <div class="register-side">
            <div class="register-container animate__animated animate__fadeIn">
                <h2 class="text-center mb-4" style="color: white;">Register</h2>
                
                <?php if (isset($error)): ?>
                    <div class="alert alert-danger"><?php echo htmlspecialchars($error); ?></div>
                <?php endif; ?>
                
                <form method="POST">
                    <div class="form-group">
                        <label for="username">Username</label>
                        <input type="text" class="form-control" name="username" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="email">Email</label>
                        <input type="email" class="form-control" name="email" required>
                    </div>
                    
                    <div class="form-group position-relative">
                        <label for="password">Password</label>
                        <input type="password" class="form-control" name="password" id="password" required>
                        <i class="uil uil-eye password-toggle" id="togglePassword"></i>
                    </div>
                    
                    <div class="form-group">
                        <label for="role">Role</label>
                        <select name="role" class="form-control" required>
                            <option value="admin">Admin</option>
                            <option value="client" selected>Client</option>
                        </select>
                    </div>
                    
                    <button type="submit" class="btn btn-primary btn-block">Register</button>
                    
                    <p class="text-center mt-3" style="color: white;">
                        Already have an account? <a href="login.php">Login</a>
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
</body>
</html>