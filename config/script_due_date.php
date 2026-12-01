<?php
// เน€เธเธทเนเธญเธกเธ•เนเธญเธเธฒเธเธเนเธญเธกเธนเธฅ
require_once 'connectdb.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;

// เธเธณเธชเธฑเนเธ SQL PDO เธชเธณเธซเธฃเธฑเธเธ”เธถเธเธเนเธญเธกเธนเธฅเธ—เธตเนเธเธฃเธเธเธณเธซเธเธ”
$sql = "SELECT users.email, service_request.domain FROM service_request LEFT JOIN users ON service_request.user_id = users.user_id WHERE status = 'Approved' AND DATE(due_date) = CURDATE()";
$stmt = $conn->prepare($sql);
$stmt->execute();
$result = $stmt->fetchAll(PDO::FETCH_ASSOC);

// เธ–เนเธฒเธกเธตเธเนเธญเธกเธนเธฅ เนเธชเนเนเธเนเธ”เธ—เธตเนเนเธเน Virtualmin API เน€เธเธทเนเธญเธเธดเธ” Virtual Server
if ($result) {
    foreach ($result as $row) {
        $domain = $row['domain'];
        $email = $row['email'];
        $url = "http://localhost:444/virtual-server/remote.cgi";
        $data = array(
            'program' => 'disable-domain',
            'domain' => $domain,
        );
        $curl = curl_init();
        $options = array(
            CURLOPT_URL => $url,
            CURLOPT_RETURNTRANSFER => false,
            CURLOPT_HTTPAUTH => CURLAUTH_BASIC,
            CURLOPT_USERPWD => (getenv("VIRTUALMIN_USER") ?: "admin") . ":" . (getenv("VIRTUALMIN_PASS") ?: ""),
            CURLOPT_SSL_VERIFYHOST => false,
            CURLOPT_SSL_VERIFYPEER => false,
            CURLOPT_POST => true,
            CURLOPT_POSTFIELDS => http_build_query($data),
        );
        curl_setopt_array($curl, $options);
        curl_exec($curl);
        curl_close($curl);

        // เธญเธฑเธเน€เธ”เธ•เธชเธ–เธฒเธเธฐเนเธเธเธฒเธเธเนเธญเธกเธนเธฅเน€เธเนเธ 'Pending'
        $sql = "UPDATE service_request SET status = 'Disable' WHERE domain = :domain";
        $stmt = $conn->prepare($sql);
        $stmt->bindParam(':domain', $domain);
        $stmt->execute();

        // เธชเนเธเธญเธตเน€เธกเธฅเนเธเนเธเน€เธ•เธทเธญเธ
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
            $mail->addAddress($email);

            $mail->isHTML(true);
            $mail->Subject = 'Your host has been disabled';
            $mail->Body = "Your host has been disabled. <br> Domain: $domain";

            $mail->send();
            // เน€เธเธดเนเธกเธเธฒเธฃเธเธฑเธเธ—เธถเธเธซเธฃเธทเธญเนเธเนเธเน€เธ•เธทเธญเธเน€เธกเธทเนเธญเธชเนเธเธญเธตเน€เธกเธฅเธชเธณเน€เธฃเนเธ
        } catch (Exception $e) {
            // เนเธชเธ”เธเธเนเธญเธเธงเธฒเธกเธเธดเธ”เธเธฅเธฒเธ”เธซเธฃเธทเธญเน€เธเธดเนเธกเธเธฒเธฃเธเธฑเธเธ—เธถเธเธซเธฃเธทเธญเนเธเนเธเน€เธ•เธทเธญเธเธเนเธญเธเธดเธ”เธเธฅเธฒเธ”
            error_log("Email could not be sent. Mailer Error: {$mail->ErrorInfo}");
        }
    }
}
