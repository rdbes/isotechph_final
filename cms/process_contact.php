<?php

require_once __DIR__ . '/database/db.php';
require_once __DIR__ . '/../partials/helpers.php';

require_once __DIR__ . '/../vendor/autoload.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!db_is_connected()) {
        header('Location: ../contact.php?error=1');
        exit;
    }

    $name    = trim($_POST['name'] ?? '');
    $email   = trim($_POST['email'] ?? '');
    $subject = trim($_POST['subject'] ?? '');
    $msg     = trim($_POST['message'] ?? '');

    if ($name === '' || $email === '' || $subject === '' || $msg === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        header('Location: ../contact.php?error=1');
        exit;
    }

    $stmt = $conn->prepare("INSERT INTO contact_submissions (name, email, subject, message) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("ssss", $name, $email, $subject, $msg);

    if ($stmt->execute()) {
        $mail = new PHPMailer(true);

        try {
            $mail->isSMTP();
            $mail->Host       = env_config('MAIL_HOST') ?: 'sandbox.smtp.mailtrap.io';
            $mail->SMTPAuth   = true;
            $mail->Username   = env_config('MAIL_USERNAME') ?: 'faf923047de521';
            $mail->Password   = env_config('MAIL_PASSWORD') ?: '9bc208ae0629b6';
            $mail->Port       = (int)(env_config('MAIL_PORT') ?: '2525');
            
            $mail->setFrom(env_config('MAIL_FROM') ?: 'consult@isotechph.com', 'ISOTECHPH Consulting');
            $mail->addAddress($email, $name);

            $safe_name = htmlspecialchars($name, ENT_QUOTES, 'UTF-8');
            $safe_subject = htmlspecialchars($subject, ENT_QUOTES, 'UTF-8');

            $mail->isHTML(true);
            $mail->Subject = "Confirmation: Your ISO Inquiry ($safe_subject)";
            $mail->Body    = "
                <div style='font-family: sans-serif; max-width: 600px; border: 1px solid #e2e8f0; padding: 30px; border-radius: 12px;'>
                    <h2 style='color: #1d4ed8; margin-top: 0;'>Thank you, $safe_name!</h2>
                    <p style='font-size: 16px; line-height: 1.6; color: #334155;'>
                        We have successfully received your message regarding <strong>$safe_subject</strong>.
                    </p>
                    <p style='font-size: 16px; line-height: 1.6; color: #334155;'>
                        Our lead auditors are currently reviewing your inquiry and will get back to you within 24 business hours.
                    </p>
                    <div style='margin-top: 30px; padding-top: 20px; border-top: 1px solid #f1f5f9; font-size: 12px; color: #94a3b8;'>
                        <strong>ISOTECHPH Consulting</strong><br>
                        Quality | Compliance | Integrity<br>
                        <em>Visit us at <a href='https://isotechph.com' style='color: #3b82f6;'>www.isotechph.com</a></em>
                    </div>
                </div>
            ";

            $mail->send();
            header('Location: ../contact.php?success=1');
            exit;

        } catch (Exception $e) {
            header('Location: ../contact.php?success=1&mail_notice=sent_to_db_only');
            exit;
        }
    } else {
        header('Location: ../contact.php?error=1');
        exit;
    }
    
    $stmt->close();
}

mysqli_close($conn);
exit;
