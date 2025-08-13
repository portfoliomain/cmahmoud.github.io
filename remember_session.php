<?php
session_start();
include 'db.php';

function handleRememberMe($conn) {
    if (!empty($_COOKIE['remember_token']) && empty($_SESSION['user_id'])) {
        try {
            $token = $_COOKIE['remember_token'];
            list($selector, $validator) = explode(':', $token);

            $query = "SELECT * FROM auth_tokens WHERE selector = ? AND expires >= NOW()";
            $stmt = $conn->prepare($query);
            $stmt->bind_param("s", $selector);
            $stmt->execute();
            $result = $stmt->get_result();

            if ($result->num_rows === 1) {
                $token_data = $result->fetch_assoc();

                if (password_verify($validator, $token_data['hashed_validator'])) {
                    $user_query = "SELECT * FROM users WHERE id = ?";
                    $user_stmt = $conn->prepare($user_query);
                    $user_stmt->bind_param("i", $token_data['user_id']);
                    $user_stmt->execute();
                    $user_result = $user_stmt->get_result();
                    $user = $user_result->fetch_assoc();

                    if ($user) {
                        $_SESSION['user_id'] = $user['id'];
                        $_SESSION['role'] = $user['role'];
                        $update = $conn->prepare("UPDATE users SET state = 'online' WHERE id = ?");
                        $update->bind_param("i", $user['id']);
                        $update->execute();
                        $update->close();
                        return true;
                    }
                }
            }

            // Invalid token - clear it
            setcookie('remember_token', '', time() - 3600, '/');
            unset($_COOKIE['remember_token']);
        } catch (Exception $e) {
            error_log("Remember me error: " . $e->getMessage());
        }
    }
    return false;
}

// Call this function at the start of every protected page
function checkPersistentSession($conn) {
    if (empty($_SESSION['user_id'])) {
        return handleRememberMe($conn);
    }
    return true;
}
?>