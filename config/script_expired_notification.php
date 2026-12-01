<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;
use PHPMailer\PHPMailer\SMTP;
require_once "connectdb.php";
require_once "PHPMailer.php";
require_once "Exception.php";
require_once "SMTP.php";

$sql = "SELECT users.email, service_request.domain, service_request.due_date FROM service_request INNER JOIN users ON service_request.user_id = users.user_id WHERE status = 'Approved'";
$stmt = $conn->prepare($sql);
$stmt->execute();
$result = $stmt->fetchAll(PDO::FETCH_ASSOC);

// เธชเนเธ email เน€เธเธทเนเธญเธเนเธ เธเธทเธญ เธ–เนเธฒเธกเธตเธเนเธญเธกเธนเธฅเนเธ”เน€เธกเธเธ—เธตเนเนเธเธฅเนเธซเธกเธ”เธญเธฒเธขเธธ เธเนเธญเธ 10 เธเธฒเธ—เธต เนเธซเนเธชเนเธ email เนเธเธขเธฑเธเธเธนเนเนเธเนเธเธฒเธ 
if ($result) {
    foreach ($result as $row) {
        $email = $row['email'];
        $domain = $row['domain'];
        $due_date = $row['due_date'];
        $date = date('Y-m-d', strtotime('-10 day', strtotime($due_date)));
        
        date_default_timezone_set('Asia/Bangkok');
        $currentDateTime = date('Y-m-d');
        echo $currentDateTime;

        if ($date == $currentDateTime) {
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
                $mail->addAddress($email);

                $mail->isHTML(true);
                $mail->Subject = 'Your domain is about to expire';
                $mail->Body = "เนเธ”เน€เธกเธเธเธญเธเธเธธเธ“เธเธณเธฅเธฑเธเธเธฐเธซเธกเธ”เธญเธฒเธขเธธเนเธเน€เธฃเนเธงเธเธตเนเน . <br> Domain: $domain <br> เธงเธฑเธเธซเธกเธ”เธญเธฒเธขเธธ: $due_date" ;

                $mail->send();
                echo 'Message has been sent';
                // เน€เธเธดเนเธกเธเธฒเธฃเธเธฑเธเธ—เธถเธเธซเธฃเธทเธญเนเธเนเธเน€เธ•เธทเธญเธเน€เธกเธทเนเธญเธชเนเธเธญเธตเน€เธกเธฅเธชเธณเน€เธฃเนเธ
            } catch (Exception $e) {
                // เนเธชเธ”เธเธเนเธญเธเธงเธฒเธกเธเธดเธ”เธเธฅเธฒเธ”เธซเธฃเธทเธญเน€เธเธดเนเธกเธเธฒเธฃเธเธฑเธเธ—เธถเธเธซเธฃเธทเธญเนเธเนเธเน€เธ•เธทเธญเธเธเนเธญเธเธดเธ”เธเธฅเธฒเธ”
                error_log("Email could not be sent. Mailer Error: {$mail->ErrorInfo}");
            }
        }
    }
}
?>
