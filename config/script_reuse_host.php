<?php
session_start();
require_once 'connectdb.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;

function sendMail()
{
    require_once "PHPMailer.php";
    require_once "SMTP.php";
    require_once "Exception.php";

    $mail = new PHPMailer(true);

    try {
        $mail->SMTPDebug = 0;
        $mail->isSMTP();
        $mail->Host       = 'smtp.gmail.com';
        $mail->SMTPAuth   = true;
        $mail->Username   = (getenv('SMTP_USERNAME') ?: 'your-email@example.com');
        $mail->Password   = (getenv('SMTP_PASSWORD') ?: '');
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port       = 587;

        $mail->setFrom((getenv('SMTP_USERNAME') ?: 'your-email@example.com'), 'jeedhosting');
        $mail->addAddress((getenv('SMTP_USERNAME') ?: 'your-email@example.com'));
        $mail->Subject = 'Reuse Host';
        $mail->Body = "User Request Reuse Host";
        $mail->send();
        return true;
    } catch (Exception $e) {
        echo "Message could not be sent. Mailer Error: {$mail->ErrorInfo}";
    }
}

if (isset($_POST['reuse'])) {
    $domain = $_POST['domain'];
    $status = 'Reuse';
    try {
         // เธญเธฑเธเน€เธ”เธ•เธชเธ–เธฒเธเธฐเนเธเธเธฒเธเธเนเธญเธกเธนเธฅเน€เธเนเธ 'Reuse'
        $stmt = $conn->prepare("UPDATE service_request SET status = :status WHERE domain = :domain");
        $stmt->bindParam(':status', $status);
        $stmt->bindParam(':domain', $domain);
        $stmt->execute();
        sendMail();
        $_SESSION['success'] = 'เธชเนเธเธเธณเธเธญเน€เธเธดเธ”เนเธเนเธเธฒเธhostเธญเธตเธเธเธฃเธฑเนเธเน€เธฃเธตเธขเธเธฃเนเธญเธขเนเธฅเนเธงเธฃเธญเธเธฒเธฃเธ•เธฃเธงเธเธชเธญเธ';
        header('location: ../page/user_page.php');
       
    } catch (PDOException $e) {
        echo "Error: " . $e->getMessage();
    }
}
