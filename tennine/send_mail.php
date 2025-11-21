<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require __DIR__ . '/phpmailer/src/Exception.php';
require __DIR__ . '/phpmailer/src/PHPMailer.php';
require __DIR__ . '/phpmailer/src/SMTP.php';

header('Content-Type: application/json; charset=UTF-8');

$response = ['status' => 'error', 'message' => 'Неизвестная ошибка'];

if (!empty($_POST['name']) && !empty($_POST['email']) && !empty($_POST['subject']) && !empty($_POST['message'])) {
    $name = htmlspecialchars(trim($_POST['name']));
    $email = htmlspecialchars(trim($_POST['email']));
    $subject = htmlspecialchars(trim($_POST['subject']));
    $message = htmlspecialchars(trim($_POST['message']));

    $mail = new PHPMailer(true);

    try {
        // Настройки SMTP для Яндекс
        $mail->isSMTP();
        $mail->Host = 'smtp.yandex.ru';
        $mail->SMTPAuth = true;
        $mail->Username = 'cupportTeNNine@yandex.ru';
        $mail->Password = 'mvorxmwxtepryxhj'; // пароль приложения
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;
        $mail->Port = 465;

        // Отправитель и получатель
        $mail->setFrom('cupportTeNNine@yandex.ru', 'TeNNine');
        $mail->addAddress('cupportTeNNine@yandex.ru'); // ← замени на не-Яндекс

        // Письмо
        $mail->isHTML(true);
        $mail->Subject = "Новое сообщение с сайта TeNNine: $subject";
        $mail->Body = "
            <h3>Новое сообщение с сайта TeNNine</h3>
            <p><b>Имя:</b> $name</p>
            <p><b>Email:</b> $email</p>
            <p><b>Тема:</b> $subject</p>
            <p><b>Сообщение:</b><br>$message</p>
            <hr>
            <small>Отправлено автоматически с сайта TeNNine</small>
        ";

        if ($mail->send()) {
            $response = ['status' => 'success', 'message' => '✅ Сообщение успешно отправлено!'];
        } else {
            $response = ['status' => 'error', 'message' => '⚠ Не удалось отправить письмо.'];
        }
    } catch (Exception $e) {
        $response = ['status' => 'error', 'message' => 'Mailer Error: ' . $mail->ErrorInfo];
    }
} else {
    $response = ['status' => 'error', 'message' => '❌ Заполните все поля формы.'];
}

echo json_encode($response, JSON_UNESCAPED_UNICODE);