<?php
session_start();
include 'db.php';

// Проверка прав доступа
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("Location: login.php");
    exit();
}

// Получение списка пользователей (без created_at)
$sql = "SELECT id, login, role FROM users ORDER BY id";
$result = $conn->query($sql);

// Получение статистики
$stats_sql = "SELECT 
    (SELECT COUNT(*) FROM users) as total_users,
    (SELECT COUNT(*) FROM users WHERE role = 'admin') as total_admins,
    (SELECT COUNT(*) FROM users WHERE role = 'editor') as total_editors,
    (SELECT COUNT(*) FROM users WHERE role = 'user') as total_users_role";
$stats_result = $conn->query($stats_sql);
$stats = $stats_result->fetch_assoc();

// Обработка удаления пользователя
if (isset($_GET['delete']) && is_numeric($_GET['delete'])) {
    $delete_id = $_GET['delete'];
    // Не даем удалить самого себя
    if ($delete_id != ($_SESSION['user_id'] ?? 0)) {
        $delete_sql = "DELETE FROM users WHERE id = ?";
        $delete_stmt = $conn->prepare($delete_sql);
        $delete_stmt->bind_param("i", $delete_id);
        $delete_stmt->execute();
        $delete_stmt->close();
        header("Location: admin.php");
        exit();
    }
}
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Панель администратора - Athlete</title>
    <link rel="stylesheet" href="assets/css/styles.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        .admin-page {
            min-height: 100vh;
            background: linear-gradient(135deg, #0F172A 0%, #1E293B 100%);
            padding: 100px 20px 60px;
        }
        
        .admin-container {
            max-width: 1200px;
            margin: 0 auto;
        }
        
        .welcome-card {
            background: linear-gradient(135deg, #0EA5E9 0%, #38BDF8 100%);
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
        
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }
        
        .stat-card {
            background: white;
            border-radius: 16px;
            padding: 25px;
            text-align: center;
            transition: all 0.3s ease;
            border: 1px solid #E2E8F0;
        }
        
        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
        }
        
        .stat-icon {
            width: 60px;
            height: 60px;
            background: linear-gradient(135deg, #F0F9FF 0%, #E0F2FE 100%);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 15px;
        }
        
        .stat-icon i {
            font-size: 24px;
            color: #0EA5E9;
        }
        
        .stat-number {
            font-size: 32px;
            font-weight: 800;
            color: #0F172A;
            margin-bottom: 5px;
        }
        
        .stat-label {
            color: #64748B;
            font-size: 14px;
        }
        
        .users-table-container {
            background: white;
            border-radius: 20px;
            padding: 25px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.05);
        }
        
        .users-table-container h2 {
            font-size: 22px;
            color: #0F172A;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .users-table {
            width: 100%;
            border-collapse: collapse;
        }
        
        .users-table th,
        .users-table td {
            padding: 15px;
            text-align: left;
            border-bottom: 1px solid #E2E8F0;
        }
        
        .users-table th {
            background: #F8FAFC;
            font-weight: 600;
            color: #0F172A;
        }
        
        .users-table tr:hover {
            background: #F8FAFC;
        }
        
        .role-badge {
            display: inline-block;
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
        }
        
        .role-admin {
            background: #FEE2E2;
            color: #DC2626;
        }
        
        .role-editor {
            background: #FEF3C7;
            color: #D97706;
        }
        
        .role-user {
            background: #D1FAE5;
            color: #059669;
        }
        
        .delete-btn {
            color: #DC2626;
            text-decoration: none;
            padding: 5px 10px;
            border-radius: 6px;
            transition: all 0.3s ease;
            display: inline-flex;
            align-items: center;
            gap: 5px;
        }
        
        .delete-btn:hover {
            background: #FEE2E2;
        }
        
        .empty-state {
            text-align: center;
            padding: 40px;
            color: #64748B;
        }
        
        .action-buttons {
            display: flex;
            gap: 15px;
            margin-top: 20px;
            justify-content: center;
        }
        
        .btn-admin {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 12px 24px;
            border-radius: 12px;
            text-decoration: none;
            font-weight: 600;
            transition: all 0.3s ease;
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
        
        @media (max-width: 768px) {
            .stats-grid {
                grid-template-columns: repeat(2, 1fr);
            }
            
            .users-table {
                display: block;
                overflow-x: auto;
            }
            
            .welcome-card {
                flex-direction: column;
                text-align: center;
            }
        }
        
        @media (max-width: 480px) {
            .stats-grid {
                grid-template-columns: 1fr;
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
                <i class="fas fa-user-shield"></i> Админ: <?php echo htmlspecialchars($_SESSION['login'] ?? 'Admin'); ?>
            </span>
            <a href="logout.php" class="btn-auth">
                <i class="fas fa-sign-out-alt"></i> Выйти
            </a>
        </div>
        <button id="menuToggle" class="menu-toggle" aria-label="Открыть меню">☰</button>
    </div>
</header>

<div class="admin-page">
    <div class="admin-container">
        <div class="welcome-card">
            <div class="welcome-text">
                <h1><i class="fas fa-tachometer-alt"></i> Панель управления</h1>
                <p>Добро пожаловать в административную панель клуба Athlete</p>
            </div>
            <div class="welcome-icon">
                <i class="fas fa-crown"></i>
            </div>
        </div>
        
        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-icon">
                    <i class="fas fa-users"></i>
                </div>
                <div class="stat-number"><?php echo $stats['total_users'] ?? 0; ?></div>
                <div class="stat-label">Всего пользователей</div>
            </div>
            <div class="stat-card">
                <div class="stat-icon">
                    <i class="fas fa-user-shield"></i>
                </div>
                <div class="stat-number"><?php echo $stats['total_admins'] ?? 0; ?></div>
                <div class="stat-label">Администраторов</div>
            </div>
            <div class="stat-card">
                <div class="stat-icon">
                    <i class="fas fa-user-edit"></i>
                </div>
                <div class="stat-number"><?php echo $stats['total_editors'] ?? 0; ?></div>
                <div class="stat-label">Редакторов</div>
            </div>
            <div class="stat-card">
                <div class="stat-icon">
                    <i class="fas fa-user"></i>
                </div>
                <div class="stat-number"><?php echo $stats['total_users_role'] ?? 0; ?></div>
                <div class="stat-label">Пользователей</div>
            </div>
        </div>
        
        <div class="users-table-container">
            <h2>
                <i class="fas fa-list"></i> Список пользователей
            </h2>
            
            <table class="users-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Логин</th>
                        <th>Роль</th>
                        <th>Действия</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ($result && $result->num_rows > 0): ?>
                        <?php while($row = $result->fetch_assoc()): ?>
                            <tr>
                                <td><?php echo $row['id']; ?></td>
                                <td><?php echo htmlspecialchars($row['login']); ?></td>
                                <td>
                                    <span class="role-badge role-<?php echo $row['role']; ?>">
                                        <?php
                                        switch($row['role']) {
                                            case 'admin': echo 'Администратор'; break;
                                            case 'editor': echo 'Редактор'; break;
                                            default: echo 'Пользователь';
                                        }
                                        ?>
                                    </span>
                                </td>
                                <td>
                                    <?php if ($row['id'] != ($_SESSION['user_id'] ?? 0)): ?>
                                        <a href="?delete=<?php echo $row['id']; ?>" 
                                           class="delete-btn" 
                                           onclick="return confirm('Удалить пользователя <?php echo htmlspecialchars($row['login']); ?>?')">
                                            <i class="fas fa-trash"></i> Удалить
                                        </a>
                                    <?php else: ?>
                                        <span style="color: #94A3B8;">
                                            <i class="fas fa-user-check"></i> Это вы
                                        </span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="4" class="empty-state">
                                <i class="fas fa-inbox"></i> Пользователей пока нет
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
            
            <div class="action-buttons">
                <a href="index.html" class="btn-admin btn-back">
                    <i class="fas fa-arrow-left"></i> На главную
                </a>
                <a href="logout.php" class="btn-admin btn-logout">
                    <i class="fas fa-sign-out-alt"></i> Выйти
                </a>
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
    document.getElementById('year').textContent = new Date().getFullYear();
</script>
</body>
</html>