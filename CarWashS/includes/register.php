<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add New Book</title>
    <style>
        :root {
            --bg: #0f1416;
            --bg-light: #1a1d1f;
            --surface: #121416;
            --card-bg: rgba(15, 20, 22, 0.8);
            --muted: #9fb3b6;
            --accent: #3399cc;
            --accent-2: #7ad0e6;
            --text: #eaf6f8;
            --text-secondary: #b8c8cd;
            --border: rgba(255, 255, 255, 0.08);
            --border-light: rgba(255, 255, 255, 0.12);
            --success: #22c55e;
            --error: #ef4444;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', 'Helvetica Neue', Roboto, sans-serif;
            background: linear-gradient(135deg, var(--bg) 0%, #0a0e11 100%);
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            padding: 20px;
        }

        .container {
            width: 100%;
            max-width: 440px;
            animation: slideUp 0.6s ease-out;
        }

        @keyframes slideUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .register-card {
            background: var(--card-bg);
            backdrop-filter: blur(10px);
            border: 1px solid var(--border);
            border-radius: 14px;
            padding: 40px;
            box-shadow: 
                0 8px 32px rgba(0, 0, 0, 0.4),
                inset 0 1px 0 rgba(255, 255, 255, 0.05);
        }

        .header {
            margin-bottom: 36px;
            text-align: center;
        }

        .logo-text {
            font-size: 28px;
            font-weight: 800;
            background: linear-gradient(135deg, var(--accent), var(--accent-2));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            margin-bottom: 8px;
            letter-spacing: -0.5px;
        }

        .subtitle {
            font-size: 14px;
            color: var(--text-secondary);
            font-weight: 400;
        }

        h1 {
            text-align: center;
            color: var(--text);
            margin-bottom: 0;
            font-size: 24px;
            font-weight: 600;
        }

        form {
            display: flex;
            flex-direction: column;
            gap: 0;
        }

        .form-group {
            margin-bottom: 14px;
        }

        .form-group:last-of-type {
            margin-bottom: 24px;
        }

        label {
            font-size: 13px;
            color: var(--text-secondary);
            margin-bottom: 8px;
            display: block;
            font-weight: 500;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        input[type="text"],
        input[type="password"],
        input[type="username"] {
            width: 100%;
            padding: 12px 14px;
            border: 1px solid var(--border-light);
            border-radius: 8px;
            background: rgba(255, 255, 255, 0.02);
            color: var(--text);
            font-size: 15px;
            transition: all 0.25s ease;
            font-family: inherit;
        }

        input[type="text"]:hover,
        input[type="password"]:hover,
        input[type="username"]:hover {
            border-color: var(--border);
            background: rgba(255, 255, 255, 0.03);
        }

        input[type="text"]:focus,
        input[type="password"]:focus,
        input[type="username"]:focus {
            outline: none;
            border-color: var(--accent);
            background: rgba(255, 255, 255, 0.04);
            box-shadow: 0 0 0 3px rgba(51, 153, 204, 0.15);
        }

        input::placeholder {
            color: var(--muted);
            opacity: 0.6;
        }

        .button-wrapper {
            display: grid;
            gap: 12px;
        }

        input[type="submit"],
        input[type="button"] {
            padding: 12px 20px;
            font-size: 16px;
            font-weight: 600;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            transition: all 0.3s ease;
            font-family: inherit;
            text-transform: capitalize;
            letter-spacing: 0.3px;
        }

        input[type="submit"] {
            background: linear-gradient(135deg, var(--accent) 0%, var(--accent-2) 100%);
            color: white;
            box-shadow: 0 4px 12px rgba(51, 153, 204, 0.25);
        }

        input[type="submit"]:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(51, 153, 204, 0.35);
            filter: brightness(1.08);
        }

        input[type="submit"]:active {
            transform: translateY(0);
            box-shadow: 0 2px 8px rgba(51, 153, 204, 0.25);
        }

        input[type="button"] {
            background: transparent;
            border: 1.5px solid var(--accent);
            color: var(--accent);
        }

        input[type="button"]:hover {
            background: rgba(51, 153, 204, 0.08);
            border-color: var(--accent-2);
            color: var(--accent-2);
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(51, 153, 204, 0.15);
        }

        input[type="button"]:active {
            transform: translateY(0);
        }

        .message {
            padding: 12px 14px;
            border-radius: 8px;
            font-size: 14px;
            margin: 16px 0;
            animation: slideDown 0.3s ease-out;
        }

        @keyframes slideDown {
            from {
                opacity: 0;
                transform: translateY(-10px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .message.success {
            background: rgba(34, 197, 94, 0.15);
            color: var(--success);
            border: 1px solid rgba(34, 197, 94, 0.3);
        }

        .message.error {
            background: rgba(239, 68, 68, 0.15);
            color: var(--error);
            border: 1px solid rgba(239, 68, 68, 0.3);
        }

        .help-text {
            margin-top: 20px;
            text-align: center;
        }

        .help-text a {
            color: var(--accent);
            text-decoration: none;
            font-size: 13px;
            font-weight: 500;
            transition: color 0.2s ease;
        }

        .help-text a:hover {
            color: var(--accent-2);
            text-decoration: underline;
        }

        @media (max-width: 480px) {
            .register-card {
                padding: 30px;
            }

            .logo-text {
                font-size: 24px;
            }

            input[type="submit"],
            input[type="button"] {
                padding: 11px 16px;
                font-size: 15px;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="register-card">
            <div class="header">
                <div class="logo-text">The Crew Car Wash</div>
                <div class="subtitle">Create Admin Account</div>
            </div>

            <form method="post">
                <div class="form-group">
                    <label for="username">Username</label>
                    <input type="username" id="username" name="username" placeholder="Choose a username" required>
                </div>
                
                <div class="form-group">
                    <label for="password">Password</label>
                    <input type="password" id="password" name="password" placeholder="Create a password" required>
                </div>

                <div class="form-group">
                    <label for="repeat_password">Confirm Password</label>
                    <input type="password" id="repeat_password" name="repeat_password" placeholder="Confirm your password" required>
                </div>

                <div class="button-wrapper">
                    <input type="submit" name="submit_register" value="Create Account">
                    <input type="button" value="Back to Login" onclick="window.location.href='login.php'">
                </div>
            </form>

            <?php
                include("db_connect.php");

                if(isset($_POST['submit_register'])) {
                    $username = htmlentities(trim($_POST['username'] ?? ''));
                    $password = trim($_POST['password'] ?? '');
                    $repeat_password = trim($_POST['repeat_password'] ?? '');

                    if(empty($username)) {
                        echo "<p class='message error'>Username cannot be empty.</p>";
                    } elseif(empty($password) || empty($repeat_password)) {
                        echo "<p class='message error'>Password fields cannot be empty.</p>";
                    } elseif($password !== $repeat_password) {
                        echo "<p class='message error'>Password and confirmation do not match.</p>";
                    } else {
                        // Check if username already exists
                        $check_sql = "SELECT * FROM admin WHERE username = '" . mysqli_real_escape_string($conn, $username) . "'";
                        $check_result = mysqli_query($conn, $check_sql);
                        if(mysqli_num_rows($check_result) > 0) {
                            echo "<p class='message error'>Username already exists. Please choose a different username.</p>";
                        } else {
                            $password_hash = password_hash($password, PASSWORD_DEFAULT);
                            $sql = "INSERT INTO admin (`username`, `password_hash`, `role`) VALUES ('" . mysqli_real_escape_string($conn, $username) . "', '" . mysqli_real_escape_string($conn, $password_hash) . "', 'admin'); ";

                            if(mysqli_query($conn, $sql)) {
                                echo  "<script>alert('Admin account created successfully!'); window.location='login.php';</script>";
                            } else {
                                echo  "<script>alert('Registration failed: " . mysqli_error($conn) . "'); window.location='register.php'; </script>";
                            }
                        }
                    }
                    
                }
            ?>
        </div>
    </div>
</body>
</html>
