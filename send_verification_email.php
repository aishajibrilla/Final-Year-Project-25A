nbipdlhtzsrcslmg

<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require __DIR__ . '/vendor/autoload.php';

function sendVerificationEmail($userEmail, $verificationToken) {
    $mail = new PHPMailer(true);

    try {
        // Server settings
        $mail->SMTPDebug = 2; // Enable verbose debug output
        $mail->isSMTP();
        $mail->Host = 'smtp.gmail.com';
        $mail->SMTPAuth = true;
        $mail->Username = 'webelite85@gmail.com';
        $mail->Password = 'nbipdlhtzsrcslmg';
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port = 587;

        // Recipients
        $mail->setFrom('no-reply@venturesync.com', 'VentureSync');
        $mail->addAddress($userEmail);

        // Content
        $verificationLink = "http://yourdomain.com/vsync/verify.php?token=$verificationToken";
        $mail->isHTML(true);
        $mail->Subject = 'Verify Your Email Address';
        $mail->Body = "Please click the following link to verify your email address: <a href='$verificationLink'>Verify Email</a>";

        $mail->send();
        return 'Verification link has been sent to your email.';
    } catch (Exception $e) {
        return "Message could not be sent. Mailer Error: {$mail->ErrorInfo}";
    }
}

?>
