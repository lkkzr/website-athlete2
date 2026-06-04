<?php
session_start();

// Проверка прав доступа (редактор или админ)
if (!isset($_SESSION['role']) || ($_SESSION['role'] != 'editor' && $_SESSION['role'] != 'admin')) {
    header("Location: login.php");
    exit();
}

$user_name = $_SESSION['login'] ?? 'Редактор';
$user_role = $_SESSION['role'] ?? 'editor';

// Обработка отправки формы
$success_message = '';
$error_message = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $content = $_POST['content'] ?? '';
    $email = $_POST['email'] ?? '';
    
    if (!empty($content) && !empty($email)) {
        if (filter_var($email, FILTER_VALIDATE_EMAIL)) {
            // Здесь можно добавить код для сохранения в БД или отправки email
            $success_message = "Материал успешно отправлен на проверку!";
        } else {
            $error_message = "Введите корректный email адрес";
        }
    } else {
        $error_message = "Заполните все поля";
    }
}
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Панель редактора - Athlete</title>
    <link rel="stylesheet" href="assets/css/styles.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        .editor-page {
            min-height: 100vh;
            background: linear-gradient(135deg, #0F172A 0%, #1E293B 100%);
            padding: 100px 20px 60px;
        }
        
        .editor-container {
            max-width: 800px;
            margin: 0 auto;
        }
        
        /* Приветственная карточка */
        .welcome-card {
            background: linear-gradient(135deg, #F97316 0%, #FB923C 100%);
            border-radius: 20px;
            padding: 30px;
            color: white;
            margin-bottom: 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 20px;
        }
        
        .welcome-text h1 {
            font-size: 28px;
            margin-bottom: 8px;
            color: white;
        }
        
        .welcome-text p {
            opacity: 0.9;
            margin: 0;
        }
        
        .welcome-icon {
            width: 70px;
            height: 70px;
            background: rgba(255, 255, 255, 0.2);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        
        .welcome-icon i {
            font-size: 32px;
        }
        
        /* Карточка формы */
        .form-card {
            background: white;
            border-radius: 20px;
            padding: 35px;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25);
            border: 1px solid rgba(249, 115, 22, 0.2);
        }
        
        .form-card h2 {
            font-size: 22px;
            color: #0F172A;
            margin-bottom: 25px;
            display: flex;
            align-items: center;
            gap: 10px;
            padding-bottom: 15px;
            border-bottom: 2px solid #FEF3C7;
        }
        
        .form-group {
            margin-bottom: 25px;
        }
        
        .form-group label {
            display: block;
            margin-bottom: 10px;
            font-weight: 600;
            color: #334155;
            font-size: 14px;
        }
        
        .form-group label i {
            margin-right: 8px;
            color: #F97316;
        }
        
        .form-group textarea,
        .form-group input {
            width: 100%;
            padding: 14px 16px;
            border: 2px solid #E2E8F0;
            border-radius: 12px;
            font-size: 16px;
            transition: all 0.3s ease;
            background: #F8FAFC;
            font-family: inherit;
        }
        
        .form-group textarea {
            resize: vertical;
            min-height: 200px;
        }
        
        .form-group textarea:focus,
        .form-group input:focus {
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
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
        }
        
        .btn-submit:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 20px rgba(249, 115, 22, 0.3);
            background: linear-gradient(135deg, #EA580C 0%, #F97316 100%);
        }
        
        .action-buttons {
            display: flex;
            gap: 15px;
            margin-top: 20px;
        }
        
        .btn-editor {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 12px 24px;
            border-radius: 12px;
            text-decoration: none;
            font-weight: 600;
            transition: all 0.3s ease;
            flex: 1;
            justify-content: center;
        }
        
        .btn-back {
            background: #64748B;
            color: white;
        }
        
        .btn-back:hover {
            background: #475569;
            transform: translateY(-2px);
        }
        
        .btn-logout {
            background: #EF4444;
            color: white;
        }
        
        .btn-logout:hover {
            background: #DC2626;
            transform: translateY(-2px);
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
        
        .info-box {
            background: #FEF3C7;
            padding: 15px;
            border-radius: 12px;
            margin-bottom: 25px;
            display: flex;
            align-items: center;
            gap: 12px;
            border-left: 4px solid #F97316;
        }
        
        .info-box i {
            font-size: 20px;
            color: #F97316;
        }
        
        .info-box p {
            margin: 0;
            color: #92400E;
            font-size: 14px;
        }
        
        @media (max-width: 768px) {
            .form-card {
                padding: 25px;
            }
            
            .action-buttons {
                flex-direction: column;
            }
        }
        
        @media (max-width: 480px) {
            .welcome-card {
                flex-direction: column;
                text-align: center;
            }
            
            .form-card h2 {
                font-size: 18px;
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
            <span class="btn-auth" style="background: rgba(255,255,255,0.2);">
                <i class="fas fa-user-edit"></i> <?php echo htmlspecialchars($user_name); ?> (<?php echo $user_role == 'admin' ? 'Админ' : 'Редактор'; ?>)
            </span>
            <a href="logout.php" class="btn-auth">
                <i class="fas fa-sign-out-alt"></i> Выйти
            </a>
        </div>
        <button id="menuToggle" class="menu-toggle" aria-label="Открыть меню">☰</button>
    </div>
</header>

<div class="editor-page">
    <div class="editor-container">
        <!-- Приветственная карточка -->
        <div class="welcome-card">
            <div class="welcome-text">
                <h1><i class="fas fa-edit"></i> Панель редактора</h1>
                <p>Добро пожаловать в редакторскую панель клуба Athlete</p>
            </div>
            <div class="welcome-icon">
                <i class="fas fa-pen-fancy"></i>
            </div>
        </div>
        
        <!-- Карточка формы -->
        <div class="form-card">
            <h2>
                <i class="fas fa-pen-alt"></i> Создание нового материала
            </h2>
            
            <!-- Информационный блок -->
            <div class="info-box">
                <i class="fas fa-info-circle"></i>
                <p>Заполните форму ниже. После отправки материал будет отправлен на проверку администратору.</p>
            </div>
            
            <?php if ($success_message): ?>
                <div class="success-message">
                    <i class="fas fa-check-circle"></i> <?php echo $success_message; ?>
                </div>
            <?php endif; ?>
            
            <?php if ($error_message): ?>
                <div class="error-message">
                    <i class="fas fa-exclamation-circle"></i> <?php echo $error_message; ?>
                </div>
            <?php endif; ?>
            
            <form method="POST">
                <div class="form-group">
                    <label>
                        <i class="fas fa-file-alt"></i> Содержание материала
                    </label>
                    <textarea 
                        name="content" 
                        placeholder="Введите текст новости, статьи или обновления..."
                        required><?php echo htmlspecialchars($_POST['content'] ?? ''); ?></textarea>
                </div>
                
                <div class="form-group">
                    <label>
                        <i class="fas fa-envelope"></i> Email редактора
                    </label>
                    <input 
                        type="email" 
                        name="email" 
                        placeholder="example@email.com"
                        value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>"
                        required>
                </div>
                
                <button type="submit" class="btn-submit">
                    <i class="fas fa-paper-plane"></i> Отправить на проверку
                </button>
            </form>
            
            <div class="action-buttons">
                <a href="index.html" class="btn-editor btn-back">
                    <i class="fas fa-arrow-left"></i> На главную
                </a>
                <a href="logout.php" class="btn-editor btn-logout">
                    <i class="fas fa-sign-out-alt"></i> Выйти
                </a>
            </div>
        </div>
        
        <!-- Дополнительная информация для редактора -->
        <div style="margin-top: 20px; text-align: center;">
            <p style="color: #94A3B8; font-size: 12px;">
                <i class="fas fa-clock"></i> Материалы проверяются в течение 24 часов
            </p>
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
    document.getElementById('year').textContent = new Date().getFullYear();
</script>
</body>
</html>