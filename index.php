<?php
// =============================================
// IntelConnect Pro - Login Direto ao Banco
// =============================================

// Iniciar sessão
session_start();

// Configuração do banco de dados
$db_host = '127.0.0.1';
$db_port = '3306';
$db_name = 'intelconnect_pro';
$db_user = 'admin@intelconnect.com';
$db_pass = 'admin@123';

// Mensagem de erro
$error = '';

// Processar login
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['login'])) {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    
    if (empty($email) || empty($password)) {
        $error = 'Preencha todos os campos.';
    } else {
        try {
            // Conectar ao banco
            $pdo = new PDO(
                "mysql:host=$db_host;port=$db_port;dbname=$db_name;charset=utf8mb4",
                $db_user,
                $db_pass,
                [
                    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                ]
            );
            
            // Buscar usuário
            $stmt = $pdo->prepare("SELECT * FROM users WHERE email = :email LIMIT 1");
            $stmt->execute(['email' => $email]);
            $user = $stmt->fetch();
            
            // Verificar senha
            if ($user && password_verify($password, $user['password'])) {
                // Login bem-sucedido
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['user_name'] = $user['name'];
                $_SESSION['user_email'] = $user['email'];
                $_SESSION['user_role'] = $user['role'];
                $_SESSION['logged_in'] = true;
                
                // Redirecionar para o dashboard
                header('Location: dashboard.php');
                exit;
            } else {
                $error = 'E-mail ou senha incorretos.';
            }
        } catch (PDOException $e) {
            $error = 'Erro ao conectar ao banco de dados: ' . $e->getMessage();
        }
    }
}

// Se já estiver logado, redirecionar
if (isset($_SESSION['logged_in']) && $_SESSION['logged_in'] === true) {
    header('Location: dashboard.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>IntelConnect Pro - Login</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #1A1A2E 0%, #0054A6 50%, #00A650 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }

        .container {
            width: 100%;
            max-width: 440px;
        }

        .logo-area {
            text-align: center;
            margin-bottom: 30px;
        }

        .logo-circle {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 80px;
            height: 80px;
            background: white;
            border-radius: 50%;
            margin-bottom: 15px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.3);
        }

        .logo-circle svg {
            width: 40px;
            height: 40px;
            fill: #FF6B00;
        }

        .logo-area h1 {
            font-size: 36px;
            color: white;
            font-weight: 800;
        }

        .logo-area h1 span {
            color: #FF6B00;
        }

        .logo-area p {
            color: #cbd5e1;
            margin-top: 5px;
            font-size: 14px;
        }

        .login-card {
            background: rgba(255, 255, 255, 0.97);
            border-radius: 16px;
            padding: 35px 30px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.4);
        }

        .login-card h2 {
            font-size: 22px;
            color: #1A1A2E;
            margin-bottom: 25px;
            text-align: center;
        }

        .error-message {
            background: #fef2f2;
            border: 1px solid #fecaca;
            color: #dc2626;
            padding: 12px 16px;
            border-radius: 10px;
            margin-bottom: 20px;
            font-size: 14px;
            display: <?php echo empty($error) ? 'none' : 'block'; ?>;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            font-size: 14px;
            font-weight: 600;
            color: #374151;
            margin-bottom: 8px;
        }

        .form-group .input-wrapper {
            position: relative;
        }

        .form-group .input-icon {
            position: absolute;
            left: 14px;
            top: 50%;
            transform: translateY(-50%);
            width: 18px;
            height: 18px;
            color: #9ca3af;
        }

        .form-group input {
            width: 100%;
            padding: 14px 14px 14px 42px;
            border: 2px solid #e5e7eb;
            border-radius: 10px;
            font-size: 15px;
            transition: all 0.2s;
            outline: none;
            color: #1f2937;
        }

        .form-group input:focus {
            border-color: #0054A6;
            box-shadow: 0 0 0 4px rgba(0, 84, 166, 0.1);
        }

        .form-group input::placeholder {
            color: #9ca3af;
        }

        .remember-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 25px;
        }

        .remember-row label {
            display: flex;
            align-items: center;
            font-size: 14px;
            color: #6b7280;
            cursor: pointer;
        }

        .remember-row input[type="checkbox"] {
            width: 16px;
            height: 16px;
            margin-right: 8px;
            accent-color: #0054A6;
        }

        .forgot-link {
            font-size: 14px;
            color: #0054A6;
            text-decoration: none;
            font-weight: 500;
        }

        .forgot-link:hover {
            color: #FF6B00;
        }

        .btn-login {
            width: 100%;
            padding: 15px;
            background: #0054A6;
            color: white;
            border: none;
            border-radius: 10px;
            font-size: 16px;
            font-weight: 700;
            cursor: pointer;
            transition: all 0.2s;
            margin-bottom: 25px;
        }

        .btn-login:hover {
            background: #004080;
            transform: translateY(-1px);
            box-shadow: 0 8px 25px rgba(0, 84, 166, 0.4);
        }

        .btn-login:active {
            transform: translateY(0);
        }

        .divider {
            display: flex;
            align-items: center;
            text-align: center;
            margin-bottom: 25px;
            color: #9ca3af;
            font-size: 13px;
        }

        .divider::before,
        .divider::after {
            content: '';
            flex: 1;
            border-bottom: 1px solid #e5e7eb;
        }

        .divider span {
            padding: 0 15px;
        }

        .social-buttons {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 12px;
            margin-bottom: 25px;
        }

        .social-btn {
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 12px;
            border: 2px solid #e5e7eb;
            border-radius: 10px;
            background: white;
            cursor: pointer;
            font-size: 14px;
            font-weight: 500;
            color: #374151;
            transition: all 0.2s;
        }

        .social-btn:hover {
            background: #f9fafb;
            border-color: #d1d5db;
        }

        .social-btn svg {
            width: 18px;
            height: 18px;
            margin-right: 8px;
        }

        .register-link {
            text-align: center;
            font-size: 14px;
            color: #6b7280;
        }

        .register-link a {
            color: #0054A6;
            text-decoration: none;
            font-weight: 600;
        }

        .register-link a:hover {
            color: #FF6B00;
        }

        .footer-text {
            text-align: center;
            color: rgba(255, 255, 255, 0.5);
            font-size: 12px;
            margin-top: 25px;
        }

        /* Responsivo */
        @media (max-width: 480px) {
            .login-card {
                padding: 25px 20px;
            }
            .logo-area h1 {
                font-size: 28px;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <!-- Logo -->
        <div class="logo-area">
            <div class="logo-circle">
                <svg viewBox="0 0 24 24">
                    <path d="M13 2L3 14h6l-1 8 10-12h-6l1-8z"/>
                </svg>
            </div>
            <h1>Intel<span>Connect</span> Pro</h1>
            <p>A maior rede de técnicos Intelbras do Brasil</p>
        </div>

        <!-- Card de Login -->
        <div class="login-card">
            <h2>Acesse sua conta</h2>

            <!-- Mensagem de erro -->
            <div class="error-message">
                <?php echo htmlspecialchars($error); ?>
            </div>

            <!-- Formulário -->
            <form method="POST" action="">
                <div class="form-group">
                    <label for="email">E-mail</label>
                    <div class="input-wrapper">
                        <svg class="input-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/>
                            <polyline points="22,6 12,13 2,6"/>
                        </svg>
                        <input 
                            type="email" 
                            id="email" 
                            name="email" 
                            placeholder="seu@email.com"
                            value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>"
                            required
                            autofocus
                        >
                    </div>
                </div>

                <div class="form-group">
                    <label for="password">Senha</label>
                    <div class="input-wrapper">
                        <svg class="input-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <rect x="3" y="11" width="18" height="11" rx="2" ry="2"/>
                            <path d="M7 11V7a5 5 0 0 1 10 0v4"/>
                        </svg>
                        <input 
                            type="password" 
                            id="password" 
                            name="password" 
                            placeholder="••••••••"
                            required
                        >
                    </div>
                </div>

                <div class="remember-row">
                    <label>
                        <input type="checkbox" name="remember">
                        Lembrar-me
                    </label>
                    <a href="#" class="forgot-link">Esqueceu a senha?</a>
                </div>

                <button type="submit" name="login" class="btn-login">
                    Entrar
                </button>
            </form>

            <div class="divider">
                <span>ou continue com</span>
            </div>

            <div class="social-buttons">
                <button class="social-btn" onclick="alert('Login com Google em breve!')">
                    <svg viewBox="0 0 24 24"><path fill="#EA4335" d="M5.266 9.765A7.077 7.077 0 0 1 12 4.909c1.69 0 3.218.6 4.418 1.582L19.91 3C17.782 1.145 15.055 0 12 0 7.27 0 3.198 2.698 1.24 6.65l4.026 3.115Z"/><path fill="#34A853" d="M16.04 18.013c-1.09.703-2.474 1.078-4.04 1.078a7.077 7.077 0 0 1-6.723-4.823l-4.04 3.067A11.965 11.965 0 0 0 12 24c2.933 0 5.735-1.043 7.834-3l-3.794-2.987Z"/><path fill="#4A90D9" d="M23.49 12.273c0-.618-.057-1.273-.157-1.91H12v3.872h6.56a5.914 5.914 0 0 1-2.52 3.788l3.794 2.987C21.92 18.835 23.49 15.71 23.49 12.273Z"/><path fill="#FBBC05" d="M5.277 14.268A7.077 7.077 0 0 1 4.909 12c0-.782.125-1.533.358-2.235L1.24 6.65A11.965 11.965 0 0 0 0 12c0 1.92.445 3.73 1.237 5.335l4.04-3.067Z"/></svg>
                    Google
                </button>
                <button class="social-btn" onclick="alert('Login com Microsoft em breve!')">
                    <svg viewBox="0 0 24 24"><rect x="1" y="1" width="9" height="9" fill="#F25022"/><rect x="1" y="12" width="9" height="9" fill="#7FBA00"/><rect x="12" y="1" width="9" height="9" fill="#00A4EF"/><rect x="12" y="12" width="9" height="9" fill="#FFB900"/></svg>
                    Microsoft
                </button>
            </div>

            <p class="register-link">
                Não tem uma conta? <a href="register.php">Cadastre-se gratuitamente</a>
            </p>
        </div>

        <p class="footer-text">
            &copy; <?php echo date('Y'); ?> IntelConnect Pro. Todos os direitos reservados.
        </p>
    </div>
</body>
</html>