<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Verifica se o usuário está logado
if (!isset($_SESSION['usuario_nome'])) {
    header("Location: login.php");
    exit();
}

// Configuração do Timeout: 3 minutos = 180 segundos
$tempo_maximo = 180; 

if (isset($_SESSION['ultimo_clique'])) {
    $tempo_inativo = time() - $_SESSION['ultimo_clique'];
    
    if ($tempo_inativo > $tempo_maximo) {
        // Sessão expirou, limpa e redireciona
        session_unset();
        session_destroy();
        header("Location: login.php?erro=sessao_expirada");
        exit();
    }
}

// Atualiza o timestamp do último clique/movimento de página
$_SESSION['ultimo_clique'] = time();

// Função para renderizar a barra de navegação comum das páginas da NASA
function renderizarNavegacao() {
    echo '
    <nav class="nasa-nav">
        <div class="logo">🚀 NASA Control Panel</div>
        <div class="links">
            <a href="astronautas.php">👩‍🚀 Crew Members</a>
            <a href="marte.php">🔴 Mars Rover</a>
            <a href="telescopio.php">🌌 James Webb</a>
            <a href="logout.php" class="btn-logout">Abort Mission (Logout)</a>
        </div>
    </nav>
    <div class="user-info">
        Astronaut: <strong>' . $_SESSION['usuario_nome'] . '</strong> | 
        Launch Time: <strong>' . $_SESSION['login_time'] . '</strong>
    </div>';
}

// CSS Compartilhado para o Tema Espacial
function renderizarCSS() {
    echo '
    <style>
        :root {
            --space-bg: #0b3c5d;
            --space-dark: #020813;
            --nasa-blue: #0b3d91;
            --nasa-red: #fc3d21;
            --text-light: #f1f1f1;
            --card-bg: rgba(255, 255, 255, 0.05);
        }
        body {
            font-family: "Segoe UI", Tahoma, Geneva, Verdana, sans-serif;
            background: radial-gradient(circle at bottom, var(--space-bg) 0%, var(--space-dark) 100%);
            color: var(--text-light);
            margin: 0;
            padding: 0;
            min-height: 100vh;
        }
        .nasa-nav {
            background-color: rgba(2, 8, 19, 0.85);
            padding: 15px 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 2px solid var(--nasa-blue);
            backdrop-filter: blur(10px);
        }
        .logo {
            font-size: 1.4rem;
            font-weight: bold;
            letter-spacing: 2px;
            color: var(--text-light);
        }
        .links a {
            color: #b0c4de;
            text-decoration: none;
            margin-left: 20px;
            font-weight: 500;
            transition: 0.3s;
        }
        .links a:hover {
            color: var(--nasa-red);
        }
        .links .btn-logout {
            background: var(--nasa-red);
            color: white;
            padding: 8px 15px;
            border-radius: 4px;
        }
        .links .btn-logout:hover {
            background: #b32a15;
            color: white;
        }
        .user-info {
            background: rgba(11, 61, 145, 0.3);
            text-align: center;
            padding: 8px;
            font-size: 0.9rem;
            border-bottom: 1px solid rgba(255,255,255,0.1);
        }
        .container {
            max-width: 900px;
            margin: 40px auto;
            padding: 30px;
            background: var(--card-bg);
            border-radius: 12px;
            box-shadow: 0 8px 32px 0 rgba(0, 0, 0, 0.37);
            backdrop-filter: blur(4px);
            border: 1px solid rgba(255, 255, 255, 0.1);
        }
        h1 { color: #ffffff; border-bottom: 1px solid var(--nasa-blue); padding-bottom: 10px; }
        p { line-height: 1.6; color: #d1d5db; }
        .alert { background: rgba(252, 61, 33, 0.2); border: 1px solid var(--nasa-red); padding: 10px; border-radius: 5px; text-align: center; margin-bottom: 15px;}
    </style>';
}
?>