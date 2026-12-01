<?php

session_start();
require_once "connectdb.php";
if (isset($_SESSION['user_login'])) {
    $user_id = $_SESSION['user_login'];
}

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;

function sendMail()
{
    require_once "../PHPMailer/PHPMailer.php";
    require_once "../PHPMailer/SMTP.php";
    require_once "../PHPMailer/Exception.php";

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

        $mail->isHTML(true);
        $mail->Subject = 'User Request';
        $mail->Body = "have a request";
        
        $mail->send();
        return true;
    } catch (Exception $e) {
        echo "Message could not be sent. Mailer Error: {$mail->ErrorInfo}";
    }
}


if (isset($_POST['submitaddserver'])) {
    // เธ•เธฃเธงเธเธชเธญเธ Option เธ—เธตเนเธเธนเนเนเธเนเน€เธฅเธทเธญเธ
    $option = $_POST['inlineRadioOptions'];

    $username = $_POST['username'];
    $password = $_POST['password'];
    $plans = $_POST['plans'];
    $objectives = $_POST['objectives'];
    $about = $_POST['about'];

    if ($option === '1') {
        // เธเธนเนเนเธเนเน€เธฅเธทเธญเธเนเธเน Domain เธเธญเธเน€เธฃเธฒ
        $domain = $_POST['subdomain'] . ".jeedhost.com";
    } elseif ($option === '2') {
        // เธเธนเนเนเธเนเน€เธฅเธทเธญเธเธกเธต Domain เธญเธขเธนเนเนเธฅเนเธง
        $domain = $_POST['domain_name']; // เนเธเน Domain เธ—เธตเนเธเธนเนเนเธเนเธเธฃเธญเธ
    }
    try {
        $check_domain = $conn->prepare("SELECT domain,username FROM service_request  WHERE domain = :domain or username = :username");
        $check_domain->bindParam(":domain", $domain);
        $check_domain->bindParam(":username", $username);
        $check_domain->execute();
        $row_request = $check_domain->fetch(PDO::FETCH_ASSOC);

        if ($row_request && $row_request['domain'] == $domain) {
            $_SESSION['warning'] = "เธกเธตdomainเธเธตเนเธญเธขเธนเนเนเธเธฃเธฐเธเธเนเธฅเนเธง";
            header("location: ../page/user_page.php");
        } else if ($row_request && $row_request['username'] == $username) {
            $_SESSION['warning'] = "เธกเธตusernameเธเธตเนเธญเธขเธนเนเนเธเธฃเธฐเธเธเนเธฅเนเธง";
            header("location: ../page/user_page.php");
        } else if (!isset($_SESSION['error'])) {
            $date = date("Y-m-d H:i:s");
            $sql = $conn->prepare("INSERT INTO service_request(user_id, domain, username, password, plan, option_domain, objective, about, request_date) 
                                            VALUES(:user_id, :domain, :username, :password, :plan, :option_domain, :objective, :about, :request_date)");

            $sql->bindParam(":user_id", $user_id);
            $sql->bindParam(":domain", $domain);
            $sql->bindParam(":username", $username);
            $sql->bindParam(":password", $password);
            $sql->bindParam(":plan", $plans);
            $sql->bindParam(":option_domain",$option);
            $sql->bindParam(":objective", $objectives);
            $sql->bindParam(":about", $about);
            $sql->bindParam(":request_date", $date);
            $sql->execute();
            sendMail();
            $_SESSION['success'] = "เธฃเนเธญเธเธเธญเน€เธฃเธตเธขเธเธฃเนเธญเธขเนเธฅเนเธง! เธฃเธญเธ”เธณเน€เธเธดเธเธเธฒเธฃ";
            header("location: ../page/user_page.php");
        } else {
            $_SESSION['error'] = "เธกเธตเธเธฒเธเธญเธขเนเธฒเธเธเธดเธ”เธเธฅเธฒเธ”";
            header("location: ../page/user_page.php");
        }
    } catch (PDOException $e) {
        echo $e->getMessage();
    }
}
