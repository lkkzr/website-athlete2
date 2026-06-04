<?php
session_start();
include 'db.php';

$success = '';
$error = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $login = trim($_POST['login']);
    $password = $_POST['password'];
    $role = $_POST['role'];
    
    // Проверка на пустые поля
    if (empty($login) || empty($password)) {
        $error = "Заполните все поля";
    } else {
        // Проверка, существует ли пользователь
        $check_sql = "SELECT id FROM users WHERE login = ?";
        $check_stmt = $conn->prepare($check_sql);
        $check_stmt->bind_param("s", $login);
        $check_stmt->execute();
        $check_result = $check_stmt->get_result();
        
        if ($check_result->num_rows > 0) {
            $error = "Пользователь с таким логином уже существует";
        } else {
            // Хеширование пароля
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);
            
            // Защита от SQL инъекций
            $sql = "INSERT INTO users (login, password, role) VALUES (?, ?, ?)";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("sss", $login, $hashed_password, $role);
            
            if ($stmt->execute()) {
                $success = "Регистрация успешна! Теперь вы можете войти.";
            } else {
                $error = "Ошибка: " . $conn->error;
            }
            $stmt->close();
        }
        $check_stmt->close();
    }
}
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Регистрация - Athlete</title>
    <link rel="stylesheet" href="assets/css/styles.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        /* Стили для страницы регистрации */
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
            background: linear-gradient(135deg, #F97316 0%, #FB923C 100%);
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
        
        .input-group input,
        .input-group select {
            width: 100%;
            padding: 14px 15px 14px 45px;
            border: 2px solid #E2E8F0;
            border-radius: 12px;
            font-size: 16px;
            transition: all 0.3s ease;
            background: #F8FAFC;
        }
        
        .input-group select {
            cursor: pointer;
            appearance: none;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' fill='none' viewBox='0 0 24 24' stroke='%2394A3B8'%3E%3Cpath stroke-linecap='round' stroke-linejoin='round' stroke-width='2' d='M19 9l-7 7-7-7'%3E%3C/path%3E%3C/svg%3E");
            background-repeat: no-repeat;
            background-position: right 15px center;
            background-size: 20px;
        }
        
        .input-group input:focus,
        .input-group select:focus {
            outline: none;
            border-color: #F97316;
            background: white;
            box-shadow: 0 0 0 3px rgba(249, 115, 22, 0.1);
        }
        
        .btn-submit {
            width: 100%;
            padding: 14px;
            background: linear-gradient(135deg, #F97316 0%, #FB923C 100%);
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
            box-shadow: 0 10px 20px rgba(249, 115, 22, 0.3);
            background: linear-gradient(135deg, #EA580C 0%, #F97316 100%);
        }
        
        .auth-link {
            text-align: center;
            margin-top: 25px;
            padding-top: 20px;
            border-top: 1px solid #E2E8F0;
        }
        
        .auth-link a {
            color: #F97316;
            text-decoration: none;
            font-weight: 600;
        }
        
        .auth-link a:hover {
            text-decoration: underline;
        }
        
        .success-message {
            background: #D1FAE5;
            color: #059669;
            padding: 12px;
            border-radius: 12px;
            margin-bottom: 20px;
            text-align: center;
            font-size: 14px;
            border-left: 4px solid #059669;
            display: flex;
            align-items: center;
            gap: 8px;
            justify-content: center;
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
            <a href="login.php" class="btn-auth">Войти</a>
            <a href="register.php" class="btn-auth btn-auth-primary">Регистрация</a>
        </div>
        <button id="menuToggle" class="menu-toggle" aria-label="Открыть меню">☰</button>
    </div>
</header>

<div class="auth-page">
    <div class="auth-container">
        <div class="auth-card">
            <div class="auth-header">
                <div class="auth-icon">
                    <i class="fas fa-user-plus"></i>
                </div>
                <h2>Создать аккаунт</h2>
                <p>Присоединяйтесь к клубу Athlete</p>
            </div>
            
            <?php if ($success): ?>
                <div class="success-message">
                    <i class="fas fa-check-circle"></i> <?php echo $success; ?>
                </div>
            <?php endif; ?>
            
            <?php if ($error): ?>
                <div class="error-message">
                    <i class="fas fa-exclamation-circle"></i> <?php echo $error; ?>
                </div>
            <?php endif; ?>
            
            <form method="POST">
                <div class="input-group">
                    <label>Логин</label>
                    <i class="fas fa-user"></i>
                    <input type="text" name="login" placeholder="Придумайте логин" required>
                </div>
                
                <div class="input-group">
                    <label>Пароль</label>
                    <i class="fas fa-lock"></i>
                    <input type="password" name="password" placeholder="Придумайте пароль" required>
                </div>
                
                <div class="input-group">
                    <label>Роль</label>
                    <i class="fas fa-user-tag"></i>
                    <select name="role">
                        <option value="user">Пользователь</option>
                        <option value="editor">Редактор</option>
                        <option value="admin">Администратор</option>
                    </select>
                </div>
                
                <button type="submit" class="btn-submit">
                    <i class="fas fa-check-circle"></i> Зарегистрироваться
                </button>
            </form>
            
            <div class="auth-link">
                Уже есть аккаунт?
                <a href="login.php">Войти</a>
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