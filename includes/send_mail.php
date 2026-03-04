<?php
// includes/send_mail.php

// DÙNG __DIR__ ĐỂ FIX LỖI ĐƯỜNG DẪN TUYỆT ĐỐI
require_once __DIR__ . '/PHPMailer/Exception.php';
require_once __DIR__ . '/PHPMailer/PHPMailer.php';
require_once __DIR__ . '/PHPMailer/SMTP.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;

function sendEmail($to, $subject, $content) {
    // ... (Phần config giữ nguyên như bạn gửi) ...
    $mail_config = [
        'host' => 'smtp.gmail.com',
        'username' => 'thanhvo00616@gmail.com', 
        'password' => 'xtdc sghf hrvt uxec', 
        'port' => 587,
        'from_name' => 'YOYO Store Support'
    ];
    
    // ... (Phần logic gửi mail giữ nguyên) ...
    $mail = new PHPMailer(true);
    try {
        $mail->isSMTP();
        $mail->Host       = $mail_config['host'];
        $mail->SMTPAuth   = true;
        $mail->Username   = $mail_config['username'];
        $mail->Password   = $mail_config['password'];
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port       = $mail_config['port'];
        $mail->CharSet    = 'UTF-8';

        $mail->setFrom($mail_config['username'], $mail_config['from_name']);
        $mail->addAddress($to); 

        $mail->isHTML(true);
        $mail->Subject = $subject;
        $mail->Body    = $content;
        $mail->AltBody = strip_tags($content);

        $mail->send();
        return true;
    } catch (Exception $e) {
        error_log("Mailer Error: {$mail->ErrorInfo}");
        return false;
    }
}