<?php
require_once '../includes/db.php';
session_start();

$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $username = trim($_POST['username']);
  $email = trim($_POST['email']);
  $password = $_POST['password'];

  // Проверка корректности
  if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $message = "Введите корректный email.";
  } elseif (preg_match('/[А-Яа-яЁё]/u', $email) || preg_match('/[А-Яа-яЁё]/u', $password)) {
    $message = "Email и пароль не должны содержать русские буквы.";
  } elseif (strlen($password) < 6) {
    $message = "Пароль должен содержать минимум 6 символов.";
  } else {
    $hash = password_hash($password, PASSWORD_DEFAULT);
    $stmt = $pdo->prepare("INSERT INTO users (username, email, password) VALUES (?, ?, ?)");
    try {
      $stmt->execute([$username, $email, $hash]);
      $message = "✅ Регистрация успешна! Теперь можно войти.";
    } catch (PDOException $e) {
      $message = "❌ Ошибка: возможно, такой email уже зарегистрирован.";
    }
  }
}
?>
<!DOCTYPE html>
<html lang="ru">

<head>
  <meta charset="UTF-8">
  <title>Регистрация | TeNNine</title>
  <link rel="icon" href="/img/core-img/favicon.ico">
  <link rel="stylesheet" href="../css/auth.css">
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>

<body>
  <!-- 🎬 Видео фон -->
  <video autoplay muted loop id="bg-video">
    <source src="/video/bg.mp4" type="video/mp4">
  </video>
  <div class="overlay"></div>

  <div class="auth-container">
    <div class="auth-box">
      <h2><i class="fa fa-user-plus"></i> Регистрация</h2>

      <form method="POST" id="registerForm" onsubmit="return validateForm()">
        <div class="input-group">
          <i class="fa fa-user"></i>
          <input type="text" name="username" placeholder="Имя пользователя" required>
        </div>

        <div class="input-group">
          <i class="fa fa-envelope"></i>
          <input type="email" name="email" id="email" placeholder="Email" required
            pattern="^[a-zA-Z0-9._%+\-]+@[a-zA-Z0-9.\-]+\.[a-zA-Z]{2,}$"
            title="Введите корректный email (только латиница)">
        </div>

        <div class="input-group password-group">
          <i class="fa fa-lock"></i>
          <input type="password" name="password" id="password" placeholder="Пароль" required
            pattern="^[a-zA-Z0-9._\-@]{6,}$"
            title="Пароль должен содержать только латинские буквы и цифры (минимум 6 символов)">
          <span class="toggle-password" id="togglePassword">
            <i class="fa fa-eye-slash"></i>
          </span>
        </div>

        <button type="submit" class="auth-btn">Создать аккаунт</button>
      </form>

      <p class="error-popup <?= $message ? 'show' : '' ?>"><?= htmlspecialchars($message) ?></p>

      <div class="auth-links">
        <a href="login.php" class="back-link">Уже есть аккаунт?</a>
        <a href="../index.php" class="back-link">
          <i class="fa fa-arrow-left"></i> На главную
        </a>
      </div>
    </div>
  </div>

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
    // 👁 Показать / скрыть пароль
    document.addEventListener("DOMContentLoaded", () => {
      const toggle = document.getElementById("togglePassword");
      const input = document.getElementById("password");
      toggle.addEventListener("click", () => {
        const isHidden = input.type === "password";
        input.type = isHidden ? "text" : "password";
        toggle.querySelector("i").classList.toggle("fa-eye");
        toggle.querySelector("i").classList.toggle("fa-eye-slash");
      });
    });

    // 🧩 Валидация формы
    function validateForm() {
      const email = document.getElementById("email").value;
      const password = document.getElementById("password").value;
      const rus = /[А-Яа-яЁё]/;

      if (rus.test(email) || rus.test(password)) {
        alert("Email и пароль не должны содержать русские буквы!");
        return false;
      }
      if (password.length < 6) {
        alert("Пароль должен быть не менее 6 символов!");
        return false;
      }
      return true;
    }
  </script>
</body>

</html>