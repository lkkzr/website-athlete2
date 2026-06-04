<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
session_start();
include 'db.php';

$error = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $login = trim($_POST['login']);
    $password = $_POST['password'];
    
    if (empty($login) || empty($password)) {
        $error = "Заполните все поля";
    } else {
        // Защита от SQL инъекций
        $sql = "SELECT * FROM users WHERE login = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("s", $login);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result->num_rows > 0) {
            $user = $result->fetch_assoc();
            
            if (password_verify($password, $user['password'])) {
                $_SESSION['login'] = $user['login'];
                $_SESSION['role'] = $user['role'];
                $_SESSION['user_id'] = $user['id'];
                
                if ($user['role'] == 'admin') {
                    header("Location: admin.php");
                    exit();
                } else {
                    header("Location: editor.php");
                    exit();
                }
            } else {
                $error = "Неверный пароль";
            }
        } else {
            $error = "Пользователь не найден";
        }
        $stmt->close();
    }
}
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Вход - Athlete</title>
    <link rel="stylesheet" href="assets/css/styles.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        /* Стили для страницы входа */
        .auth-page {
            min-height: 100vh;
            background: linear-gradient(135deg, #0F172A 0%, #1E293B 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 100px 20px 60px;
        }
        
        .auth-container {
            max-width: 450px;
            width: 100%;
        }
        
        .auth-card {
            background: white;
            border-radius: 20px;
            padding: 40px;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25);
            border: 1px solid rgba(14, 165, 233, 0.2);
        }
        
        .auth-header {
            text-align: center;
            margin-bottom: 35px;
        }
        
        .auth-header h2 {
            font-size: 28px;
            color: #0F172A;
            margin-bottom: 8px;
        }
        
        .auth-header p {
            color: #64748B;
            font-size: 14px;
        }
        
        .auth-icon {
            width: 70px;
            height: 70px;
            background: linear-gradient(135deg, #0EA5E9 0%, #38BDF8 100%);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 20px;
        }
        
        .auth-icon i {
            font-size: 32px;
            color: white;
        }
        
        .input-group {
            margin-bottom: 20px;
            position: relative;
        }
        
        .input-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
            color: #334155;
            font-size: 14px;
        }
        
        .input-group i {
            position: absolute;
            left: 15px;
            bottom: 14px;
            color: #94A3B8;
            font-size: 16px;
        }
        
        .input-group input {
            width: 100%;
            padding: 14px 15px 14px 45px;
            border: 2px solid #E2E8F0;
            border-radius: 12px;
            font-size: 16px;
            transition: all 0.3s ease;
            background: #F8FAFC;
        }
        
        .input-group input:focus {
            outline: none;
            border-color: #0EA5E9;
            background: white;
            box-shadow: 0 0 0 3px rgba(14, 165, 233, 0.1);
        }
        
        .btn-submit {
            width: 100%;
            padding: 14px;
            background: linear-gradient(135deg, #0EA5E9 0%, #38BDF8 100%);
            color: white;
            border: none;
            border-radius: 12px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            margin-top: 10px;
        }
        
        .btn-submit:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 20px rgba(14, 165, 233, 0.3);
            background: linear-gradient(135deg, #0284C7 0%, #0EA5E9 100%);
        }
        
        .auth-link {
            text-align: center;
            margin-top: 25px;
            padding-top: 20px;
            border-top: 1px solid #E2E8F0;
        }
        
        .auth-link a {
            color: #0EA5E9;
            text-decoration: none;
            font-weight: 600;
        }
        
        .auth-link a:hover {
            text-decoration: underline;
        }
        
        .error-message {
            background: #FEE2E2;
            color: #DC2626;
            padding: 12px;
            border-radius: 12px;
            margin-bottom: 20px;
            text-align: center;
            font-size: 14px;
            border-left: 4px solid #DC2626;
            display: flex;
            align-items: center;
            gap: 8px;
            justify-content: center;
        }
        
        @media (max-width: 480px) {
            .auth-card {
                padding: 25px;
            }
            
            .auth-header h2 {
                font-size: 24px;
            }
        }
    </style>
</head>
<body>

<header class="site-header">
    <div class="container">
        <a class="logo" href="index.html">Athlete</a>
        <nav class="main-nav">
            <a href="services.html">Услуги</a>
            <a href="about.html">О клубе</a>
            <a href="contacts.html">Контакты</a>
        </nav>
        <div class="auth-buttons-header">
            <a href="login.php" class="btn-auth btn-auth-primary">Войти</a>
            <a href="register.php" class="btn-auth">Регистрация</a>
        </div>
        <button id="menuToggle" class="menu-toggle" aria-label="Открыть меню">☰</button>
    </div>
</header>

<div class="auth-page">
    <div class="auth-container">
        <div class="auth-card">
            <div class="auth-header">
                <div class="auth-icon">
                    <i class="fas fa-dumbbell"></i>
                </div>
                <h2>Добро пожаловать!</h2>
                <p>Войдите в свой аккаунт Athlete</p>
            </div>
            
            <?php if ($error): ?>
                <div class="error-message">
                    <i class="fas fa-exclamation-circle"></i> <?php echo $error; ?>
                </div>
            <?php endif; ?>
            
            <form method="POST">
                <div class="input-group">
                    <label>Логин или Email</label>
                    <i class="fas fa-user"></i>
                    <input type="text" name="login" placeholder="Введите ваш логин" required>
                </div>
                
                <div class="input-group">
                    <label>Пароль</label>
                    <i class="fas fa-lock"></i>
                    <input type="password" name="password" placeholder="Введите пароль" required>
                </div>
                
                <button type="submit" class="btn-submit">
                    <i class="fas fa-sign-in-alt"></i> Войти
                </button>
            </form>
            
            <div class="auth-link">
                Нет аккаунта?
                <a href="register.php">Зарегистрироваться</a>
            </div>
        </div>
    </div>
</div>

<footer class="site-footer">
    <div class="container">
        <p>© <span id="year"></span> Athlete — все права защищены.</p>
    </div>
</footer>

<script src="assets/js/main.js"></script>
<script>
    // Обновление года в футере
    document.getElementById('year').textContent = new Date().getFullYear();
</script>
</body>
</html>