<?php
session_start();

// Se já estiver logado, joga para a primeira página interna
if (isset($_SESSION['usuario_nome'])) {
    header("Location: astronautas.php");
    exit();
}

$erro = "";

// Processa o formulário POST
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = isset($_POST['email']) ? $_POST['email'] : '';
$senha = isset($_POST['senha']) ? $_POST['senha'] : '';

    // Credenciais pré-definidas
    $email_correto = "new@nasa.gov";
    $senha_correta = "apollo11";

    if ($email === $email_correto && $senha === $senha_correta) {
        // Define as variáveis de sessão exigidas
        $_SESSION['usuario_nome'] = "Commander Houston";
        $_SESSION['login_time'] = date('Y-m-d H:i:s');
        $_SESSION['ultimo_clique'] = time(); // Para o controle dos 3 minutos

        header("Location: astronautas.php");
        exit();
    } else {
        $erro = "Invalid Credentials. Access Denied.";
    }
}

// Verifica se veio de uma expiração de sessão
if (isset($_GET['erro']) && $_GET['erro'] == 'sessao_expirada') {
    $erro = "Session expired due to 3 minutes of inactivity.";
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>NASA - Mission Login</title>
    <style>
        body {
            font-family: 'Segoe UI', sans-serif;
            background: radial-gradient(circle, #0b3c5d 0%, #020813 100%);
            color: white;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
        }
        .login-box {
            background: rgba(255, 255, 255, 0.06);
            padding: 40px;
            border-radius: 8px;
            box-shadow: 0 4px 30px rgba(0, 0, 0, 0.5);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.1);
            width: 320px;
        }
        h2 { text-align: center; margin-bottom: 24px; color: #fc3d21; letter-spacing: 1px; }
        .input-group { margin-bottom: 20px; }
        .input-group label { display: block; margin-bottom: 8px; font-size: 0.9rem; color: #b0c4de;}
        .input-group input { width: 100%; padding: 10px; border-radius: 4px; border: 1px solid #0b3d91; background: #020813; color: white; box-sizing: border-box; }
        .btn-login { width: 100%; padding: 12px; background: #0b3d91; border: none; color: white; font-weight: bold; border-radius: 4px; cursor: pointer; transition: 0.3s; }
        .btn-login:hover { background: #fc3d21; }
        .error-msg { background: rgba(252, 61, 33, 0.2); color: #ff8888; padding: 10px; border-radius: 4px; font-size: 0.85rem; text-align: center; margin-bottom: 15px; border: 1px solid #fc3d21;}
    </style>
</head>
<body>

<div class="login-box">
    <h2>NASA GETAWAY</h2>
    
    <?php if (!empty($erro)): ?>
        <div class="error-msg"><?php echo $erro; ?></div>
    <?php endif; ?>

    <form action="login.php" method="POST">
        <div class="input-group">
            <label>Sub-space Email</label>
            <input type="email" name="email" required placeholder="houston@nasa.gov">
        </div>
        <div class="input-group">
            <label>Security Key</label>
            <input type="password" name="senha" required placeholder="••••••••">
        </div>
        <button type="submit" class="btn-login">INITIATE LAUNCH</button>
    </form>
</div>

</body>
</html>