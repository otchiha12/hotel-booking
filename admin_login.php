<?php
session_start();

$error = '';
$admin_password = 'admin123'; // Change this to your own password

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $password = trim((string)($_POST['password'] ?? ''));
    
    if ($password === $admin_password) {
        $_SESSION['admin_logged_in'] = true;
        header('Location: admin.php');
        exit;
    } else {
        $error = 'Mot de passe incorrect.';
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        * { box-sizing: border-box; }
        body {
            margin: 0;
            font-family: 'Inter', sans-serif;
            background: linear-gradient(135deg, #173f3b 0%, #102b2a 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 100vh;
        }
        .login-container {
            background: white;
            border-radius: 16px;
            padding: 2rem;
            box-shadow: 0 20px 60px rgba(0,0,0,.3);
            width: min(90%, 360px);
        }
        .login-container h1 {
            margin: 0 0 1.5rem;
            font-size: 1.5rem;
            color: #173f3b;
            text-align: center;
        }
        .login-container form { display: grid; gap: 1rem; }
        .login-container label { display: flex; flex-direction: column; gap: .4rem; font-size: .9rem; color: #6b7280; }
        .login-container input {
            border: 1px solid #e2ddd0;
            border-radius: 8px;
            padding: .8rem;
            font-size: .95rem;
            outline: none;
        }
        .login-container input:focus { border-color: #b68a43; }
        .login-container button {
            background: #173f3b;
            color: white;
            border: none;
            border-radius: 8px;
            padding: .8rem;
            font-weight: 600;
            cursor: pointer;
            font-size: .95rem;
        }
        .login-container button:hover { background: #0f2926; }
        .error {
            background: #fff2f2;
            color: #b42318;
            border: 1px solid #fecaca;
            border-radius: 8px;
            padding: .8rem;
            margin-bottom: 1rem;
            font-size: .9rem;
        }
    </style>
</head>
<body>
    <div class="login-container">
        <h1>Admin Login</h1>
        <?php if ($error !== ''): ?>
            <div class="error"><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></div>
        <?php endif; ?>
        <form method="post">
            <label>
                <span>Mot de passe</span>
                <input type="password" name="password" required autofocus>
            </label>
            <button type="submit">Se connecter</button>
        </form>
    </div>
</body>
</html>
