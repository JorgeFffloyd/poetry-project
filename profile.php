<?php
require_once __DIR__ . '/backend/Model.php';
require_once __DIR__ . '/backend/Auth.php';

$model = new Model();
$auth = new Auth($model);

$user = $auth->authenticate();
$userId = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$isOwner = $user && $user['id'] == $userId;

if (!$userId) {
    if ($user) {
        header('Location: /profile.php?id=' . $user['id']);
        exit();
    }
    header('Location: /index.html');
    exit();
}

$profileUser = $model->getUserById($userId);
if (!$profileUser) {
    die('Пользователь не найден');
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Профиль пользователя</title>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@300;400;500;600;700&family=Open+Sans:wght@300;400;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="css/style.css">
    <style>
        .profile-container { max-width: 800px; margin: 4rem auto; padding: 3rem; background: white; border-radius: 20px; box-shadow: 0 20px 60px rgba(0,0,0,0.1); }
        .profile-header { text-align: center; margin-bottom: 3rem; }
        .profile-avatar { width: 100px; height: 100px; border-radius: 50%; background: linear-gradient(45deg, #5d4037, #d7ccc8); display: flex; align-items: center; justify-content: center; margin: 0 auto 1rem; font-size: 3rem; color: white; }
        .profile-login { color: #bdbdbd; font-size: 1.1rem; }
        .profile-field { margin-bottom: 1.5rem; }
        .profile-field label { font-weight: 600; display: block; margin-bottom: 0.5rem; }
        .profile-field .value { padding: 0.8rem 1.2rem; background: #f5f5f5; border-radius: 8px; }
        .profile-field input, .profile-field textarea { width: 100%; padding: 0.8rem 1.2rem; border: 2px solid #e0e0e0; border-radius: 8px; font-family: 'Open Sans', sans-serif; font-size: 1rem; }
        .profile-field input:focus, .profile-field textarea:focus { border-color: #d7ccc8; outline: none; }
        .profile-field textarea { min-height: 120px; resize: vertical; }
        .profile-actions { display: flex; gap: 1rem; margin-top: 2rem; flex-wrap: wrap; }
        .profile-actions button { padding: 0.8rem 2rem; border: none; border-radius: 8px; font-weight: 600; cursor: pointer; font-family: 'Open Sans', sans-serif; }
        .btn-save { background: #4caf50; color: white; }
        .btn-save:hover { transform: translateY(-2px); }
        .btn-cancel { background: #f5f5f5; color: #333; text-decoration: none; padding: 0.8rem 2rem; border-radius: 8px; display: inline-block; }
        .profile-message { margin-top: 1.5rem; padding: 1rem; border-radius: 8px; display: none; }
        .profile-message.success { display: block; background: #e8f5e9; color: #2e7d32; border: 1px solid #4caf50; }
        .profile-message.error { display: block; background: #ffebee; color: #c62828; border: 1px solid #f44336; }
        .back-link { display: inline-block; margin-top: 2rem; color: #5d4037; text-decoration: none; font-weight: 600; }
        .back-link:hover { text-decoration: underline; }
        .poem-text { white-space: pre-wrap; line-height: 1.8; font-style: italic; }
        .auth-info { background: #e3f2fd; padding: 1rem; border-radius: 8px; margin-bottom: 2rem; text-align: center; }
        .auth-info .logout-btn { background: none; border: none; color: #1565c0; cursor: pointer; font-weight: 600; text-decoration: underline; }
        .login-form { max-width: 400px; margin: 2rem auto; padding: 2rem; background: #f9f9f9; border-radius: 12px; }
        .login-form input { width: 100%; padding: 0.8rem 1.2rem; margin-bottom: 1rem; border: 2px solid #e0e0e0; border-radius: 8px; }
        .login-form button { width: 100%; padding: 0.8rem; background: #5d4037; color: white; border: none; border-radius: 8px; font-weight: 600; cursor: pointer; }
        .checkbox-group { display: flex; align-items: center; gap: 12px; }
        .checkbox-group input { width: auto; }
        @media (max-width: 768px) {
            .profile-container { padding: 1.5rem; margin: 2rem 1rem; }
            .profile-actions { flex-direction: column; }
            .profile-actions button, .btn-cancel { width: 100%; text-align: center; }
        }
    </style>
</head>
<body>
    <nav class="nav">
        <div class="nav-container">
            <a href="/" class="logo">
                <i class="fas fa-feather-alt"></i>
                <span>Поэтический сборник</span>
            </a>
            <ul class="nav-menu">
                <li><a href="/#home">Главная</a></li>
                <li><a href="/#gallery">Галерея</a></li>
                <li><a href="/#collections">Сборники</a></li>
                <li><a href="/#contact">Предложить стих</a></li>
                <?php if ($user): ?>
                    <li><a href="/profile.php?id=<?= $user['id'] ?>" style="color: #5d4037;">
                        <i class="fas fa-user"></i> <?= htmlspecialchars($user['name']) ?>
                    </a></li>
                <?php endif; ?>
            </ul>
        </div>
    </nav>

    <main class="main">
        <div class="profile-container">
            <div class="profile-header">
                <div class="profile-avatar"><i class="fas fa-user"></i></div>
                <h1><?= htmlspecialchars($profileUser['name']) ?></h1>
                <p class="profile-login">@<?= htmlspecialchars($profileUser['login']) ?></p>
                <p style="color: #bdbdbd; font-size: 0.9rem;">
                    Регистрация: <?= date('d.m.Y H:i', strtotime($profileUser['created_at'])) ?>
                </p>
            </div>

            <?php if ($isOwner): ?>
                <div class="auth-info">
                    <i class="fas fa-check-circle" style="color: #4caf50;"></i>
                    Вы авторизованы как <strong><?= htmlspecialchars($user['name']) ?></strong>
                    <form method="POST" style="display: inline;">
                        <button type="submit" name="logout" class="logout-btn">(Выйти)</button>
                    </form>
                </div>
            <?php elseif ($user): ?>
                <div class="auth-info">
                    <i class="fas fa-info-circle" style="color: #2196f3;"></i>
                    Вы авторизованы как <strong><?= htmlspecialchars($user['name']) ?></strong>, но просматриваете профиль другого пользователя
                </div>
            <?php endif; ?>

            <?php if ($isOwner): ?>
                <form id="profileForm" method="POST" action="backend/index.php?action=user&id=<?= $userId ?>">
                    <input type="hidden" name="_method" value="PUT">
                    
                    <div class="profile-field">
                        <label for="name">Имя</label>
                        <input type="text" id="name" name="name" value="<?= htmlspecialchars($profileUser['name']) ?>" required>
                    </div>
                    
                    <div class="profile-field">
                        <label for="email">Email</label>
                        <input type="email" id="email" name="email" value="<?= htmlspecialchars($profileUser['email']) ?>" required>
                    </div>
                    
                    <div class="profile-field">
                        <label for="title">Название стихотворения</label>
                        <input type="text" id="title" name="title" value="<?= htmlspecialchars($profileUser['title']) ?>">
                    </div>
                    
                    <div class="profile-field">
                        <label for="poem">Текст стихотворения</label>
                        <textarea id="poem" name="poem" required><?= htmlspecialchars($profileUser['poem']) ?></textarea>
                    </div>
                    
                    <div class="profile-field">
                        <label for="period">Период поэзии</label>
                        <select id="period" name="period">
                            <option value="">Выберите период</option>
                            <option value="golden" <?= $profileUser['period'] === 'golden' ? 'selected' : '' ?>>Золотой век</option>
                            <option value="silver" <?= $profileUser['period'] === 'silver' ? 'selected' : '' ?>>Серебряный век</option>
                            <option value="modern" <?= $profileUser['period'] === 'modern' ? 'selected' : '' ?>>Современная поэзия</option>
                            <option value="experimental" <?= $profileUser['period'] === 'experimental' ? 'selected' : '' ?>>Экспериментальная</option>
                        </select>
                    </div>
                    
                    <div class="profile-field checkbox-group">
                        <input type="checkbox" id="newsletter" name="newsletter" value="1" <?= $profileUser['newsletter'] ? 'checked' : '' ?>>
                        <label for="newsletter">Подписан на новости</label>
                    </div>
                    
                    <div class="profile-actions">
                        <button type="submit" class="btn-save">
                            <i class="fas fa-save"></i> Сохранить изменения
                        </button>
                        <a href="/profile.php?id=<?= $userId ?>" class="btn-cancel">Отмена</a>
                    </div>
                </form>
                <div id="profileMessage" class="profile-message"></div>

            <?php else: ?>
                <div class="profile-field">
                    <label>Email</label>
                    <div class="value"><?= htmlspecialchars($profileUser['email']) ?></div>
                </div>
                
                <?php if ($profileUser['title']): ?>
                <div class="profile-field">
                    <label>Название стихотворения</label>
                    <div class="value"><?= htmlspecialchars($profileUser['title']) ?></div>
                </div>
                <?php endif; ?>
                
                <div class="profile-field">
                    <label>Стихотворение</label>
                    <div class="value poem-text"><?= nl2br(htmlspecialchars($profileUser['poem'])) ?></div>
                </div>
                
                <?php if ($profileUser['period']): ?>
                <div class="profile-field">
                    <label>Период</label>
                    <div class="value">
                        <?php
                        $periods = ['golden' => 'Золотой век', 'silver' => 'Серебряный век', 'modern' => 'Современная поэзия', 'experimental' => 'Экспериментальная'];
                        echo $periods[$profileUser['period']] ?? $profileUser['period'];
                        ?>
                    </div>
                </div>
                <?php endif; ?>
                
                <?php if (!$user): ?>
                    <div style="margin-top: 2rem; padding: 1.5rem; background: #f5f5f5; border-radius: 12px; text-align: center;">
                        <p style="margin-bottom: 1rem;">Чтобы редактировать этот профиль, войдите в свою учётную запись.</p>
                        <div class="login-form">
                            <h3 style="margin-bottom: 1rem;">Вход в профиль</h3>
                            <form method="POST" action="backend/index.php?action=login">
                                <input type="text" name="login" placeholder="Логин" required>
                                <input type="password" name="password" placeholder="Пароль" required>
                                <button type="submit">Войти</button>
                            </form>
                            <p style="margin-top: 1rem; font-size: 0.9rem; color: #bdbdbd;">
                                Не зарегистрированы? <a href="/#contact" style="color: #5d4037;">Отправьте стихотворение</a>
                            </p>
                        </div>
                    </div>
                <?php endif; ?>
            <?php endif; ?>

            <a href="/" class="back-link"><i class="fas fa-arrow-left"></i> Вернуться на главную</a>
        </div>
    </main>

    <script>
    document.addEventListener('DOMContentLoaded', function() {
        const form = document.getElementById('profileForm');
        const message = document.getElementById('profileMessage');
        
        if (form) {
            form.addEventListener('submit', async function(e) {
                e.preventDefault();
                message.className = 'profile-message';
                message.style.display = 'none';
                
                const formData = new FormData(form);
                const data = {};
                formData.forEach((value, key) => {
                    if (key !== '_method') {
                        data[key] = value === 'on' ? true : value;
                    }
                });
                
                const login = localStorage.getItem('userLogin');
                const password = localStorage.getItem('userPassword');
                
                try {
                    const response = await fetch(form.action, {
                        method: 'PUT',
                        headers: {
                            'Content-Type': 'application/json',
                            'Authorization': 'Basic ' + btoa(login + ':' + password)
                        },
                        body: JSON.stringify(data)
                    });
                    
                    const result = await response.json();
                    
                    if (response.ok) {
                        message.textContent = '✅ ' + result.message;
                        message.className = 'profile-message success';
                        message.style.display = 'block';
                        setTimeout(() => location.reload(), 1500);
                    } else {
                        if (result.errors) {
                            message.textContent = '❌ ' + Object.values(result.errors).join(', ');
                        } else {
                            message.textContent = '❌ ' + (result.error || 'Ошибка обновления');
                        }
                        message.className = 'profile-message error';
                        message.style.display = 'block';
                    }
                } catch (error) {
                    message.textContent = '❌ Ошибка соединения с сервером';
                    message.className = 'profile-message error';
                    message.style.display = 'block';
                }
            });
        }
        
        document.querySelectorAll('[name="logout"]').forEach(btn => {
            btn.addEventListener('click', function(e) {
                localStorage.removeItem('userLogin');
                localStorage.removeItem('userPassword');
                localStorage.removeItem('userName');
                window.location.href = '/';
            });
        });
    });
    </script>
</body>
</html>