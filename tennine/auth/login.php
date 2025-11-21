<?php
require_once '../includes/db.php';
session_start();

$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $message = "Введите корректный email.";
    } elseif (preg_match('/[А-Яа-яЁё]/u', $email) || preg_match('/[А-Яа-яЁё]/u', $password)) {
        $message = "Email и пароль не должны содержать русские буквы.";
    } else {
        $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
        $stmt->execute([$email]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($user && password_verify($password, $user['password'])) {
            $_SESSION['user'] = $user;
            $_SESSION['welcome'] = "Добро пожаловать, " . htmlspecialchars($user['username']) . "!";
            header("Location: /index.php");
            exit();
        } else {
            $message = "Неверный email или пароль.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="ru">

<head>
    <meta charset="UTF-8">
    <title>Авторизация | TeNNine</title>
    <link rel="icon" href="/img/core-img/favicon.ico">
    <link rel="stylesheet" href="../css/auth.css">
    <link href="https://fonts.googleapis.com/css2?family=Rubik:wght@400;500;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>

<body>

    <!-- ======= Видеофон ======= -->
    <video autoplay muted loop id="bg-video">
        <source src="/video/bg.mp4" type="video/mp4">
    </video>
    <div class="overlay"></div>

    <!-- ======= Контейнер авторизации ======= -->
    <div class="auth-container">
        <div class="auth-box">
            <div class="auth-icon">
                <i class="fa-solid fa-user-lock"></i>
            </div>
            <h2>Вход в аккаунт</h2>

            <form method="POST">
                <!-- Email -->
                <div class="input-group">
                    <i class="fa-solid fa-envelope"></i>
                    <input type="email" name="email" placeholder="Email" required
                        pattern="^[a-zA-Z0-9._%+\-]+@[a-zA-Z0-9.\-]+\.[a-zA-Z]{2,}$"
                        title="Введите корректный email (только латиница)" autocomplete="email">
                </div>

                <!-- Пароль -->
                <div class="input-group password-group">
                    <i class="fa-solid fa-lock"></i>
                    <input type="password" name="password" id="loginPassword" placeholder="Пароль" required
                        pattern="^[a-zA-Z0-9._\-@]{6,}$"
                        title="Пароль должен содержать только латинские буквы и цифры (минимум 6 символов)"
                        autocomplete="current-password">
                    <span class="toggle-password" id="toggleLoginPassword">
                        <i class="fa fa-eye-slash"></i>
                    </span>
                </div>

                <button type="submit" class="auth-btn">Войти</button>
            </form>

            <p class="message"><?= htmlspecialchars($message) ?></p>

            <div class="auth-links">
                <a href="register.php" class="back-link">Регистрация</a>
                <a href="../index.php" class="back-link">
                    <i class="fa fa-arrow-left"></i> На главную
                </a>
            </div>
        </div>
    </div>

    <div data-us-project="LEkJVIqg4vg2kxUkMFTG" style="width:1440px; height: 900px"></div>
    <script
        type="text/javascript">!function () { if (!window.UnicornStudio) { window.UnicornStudio = { isInitialized: !1 }; var i = document.createElement("script"); i.src = "https://cdn.jsdelivr.net/gh/hiunicornstudio/unicornstudio.js@v1.4.35/dist/unicornStudio.umd.js", i.onload = function () { window.UnicornStudio.isInitialized || (UnicornStudio.init(), window.UnicornStudio.isInitialized = !0) }, (document.head || document.body).appendChild(i) } }();</script>

    <script>
        document.addEventListener("DOMContentLoaded", () => {
            const form = document.querySelector("form");

            if (form) {
                form.addEventListener("submit", () => {
                    document.body.classList.add("show-loader");
                });
            }
        });
    </script>

    <script>
        // === Глаз для показа/скрытия пароля ===
        document.addEventListener("DOMContentLoaded", () => {
            const toggle = document.getElementById("toggleLoginPassword");
            const input = document.getElementById("loginPassword");

            toggle.addEventListener("click", () => {
                const isHidden = input.type === "password";
                input.type = isHidden ? "text" : "password";
                toggle.querySelector("i").classList.toggle("fa-eye");
                toggle.querySelector("i").classList.toggle("fa-eye-slash");
            });
        });
    </script>
</body>

</html>