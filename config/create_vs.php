<?php
session_start();

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;

function sendMail($domain,$username,$password,$plan,$due_date,$email)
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
        $mail->addAddress($email);

        $mail->isHTML(true);
        $mail->Subject = 'success';
        $mail->Body = "<h1>เธขเธดเธเธ”เธตเธ•เนเธญเธเธฃเธฑเธเธชเธนเนเธเธฃเธดเธเธฒเธฃ Web Hosting เธเธญเธเน€เธฃเธฒ!</h1>
            <p>เน€เธฃเธฒเนเธ”เนเธชเธฃเนเธฒเธเธเธทเนเธเธ—เธตเนเน€เธงเนเธเนเธเธ•เนเนเธฅเธฐเธเธฒเธเธเนเธญเธกเธนเธฅเธชเธณเธซเธฃเธฑเธเธเธธเธ“เนเธฅเนเธง</p>
            <p>เนเธ”เน€เธกเธ: $domain</p>
            <p>เธเธทเนเธญเธเธนเนเนเธเน: $username</p>
            <p>เธฃเธซเธฑเธชเธเนเธฒเธ: $password</p>
            <p>เนเธเธฅเธ: $plan</p>
            <p>เธงเธฑเธเธซเธกเธ”เธญเธฒเธขเธธ: $due_date</p>
            <p>เธเธธเธ“เธชเธฒเธกเธฒเธฃเธ–เน€เธเนเธฒเธ–เธถเธเธเธฃเธดเธเธฒเธฃเธเธญเธเธเธธเธ“เธเนเธฒเธเนเธเธเธเธงเธเธเธธเธกเธเธญเธเน€เธฃเธฒเธ—เธตเน <a href='http://$domain:444'>http://$domain:444</a></p>
            <p>เธเธญเธเธญเธเธเธธเธ“เธญเธตเธเธเธฃเธฑเนเธเธ—เธตเนเน€เธฅเธทเธญเธเนเธเนเธเธฃเธดเธเธฒเธฃ Web hosting เธเธฑเธเน€เธฃเธฒ เนเธฅเธฐเน€เธฃเธฒเธซเธงเธฑเธเธงเนเธฒเธเธธเธ“เธเธฐเธกเธตเธเธฃเธฐเธชเธเธเธฒเธฃเธ“เนเธ—เธตเนเธขเธญเธ”เน€เธขเธตเนเธขเธกเนเธเธเธฒเธฃเนเธเนเธเธฃเธดเธเธฒเธฃเธเธญเธเน€เธฃเธฒ!</p>";
        $mail->AltBody = 'This is the body in plain text for non-HTML mail clients';
        $mail->send();
        return true;
    } catch (Exception $e) {
        echo "Message could not be sent. Mailer Error: {$mail->ErrorInfo}";
    }
}

if (isset($_POST['crateVS'])) {
    $user_id = $_POST['user_id'];
    $domain = $_POST['domain'];
    $uname = $_POST['user'];
    $pword = $_POST['password'];
    $plan = $_POST['plan'];
    $set_status = 'Approved';
    $option_domain = $_POST['option_domain'];
    $date = date('Y-m-d H:i:s');
    $due_date = date('Y-m-d H:i:s', strtotime('+1 month'));


    // Set API URL
    $url = "http://localhost:444/virtual-server/remote.cgi";

    if ($option_domain == '1'){
        $data = array(
            'program' => 'create-domain',
            'domain' => $domain,
            'pass' => $pword,
            'user' => $uname,
            'plan' => $plan,
            'template' => 'TP1',
            'unix' => '',
            'dir' => '',
            'web' => '',
            'mysql' => '',
            'webmin' => '',
            'dns' => '',
            'content' => '/var/www/default/index.html'
        );
    }
    elseif ($option_domain == '2'){
        $data = array(
            'program' => 'create-domain',
            'domain' => $domain,
            'pass' => $pword,
            'user' => $uname,
            'plan' => $plan,
            'template' => 'TP1',
            'unix' => '',
            'dir' => '',
            'web' => '',
            'mysql' => '',
            'webmin' => '',
            'features-from-plan' => '',
            'content' => '/var/www/default/index.html'
        );
    }

    // Create cURL resource
    $curl = curl_init();

    // Set cURL options
    $options = array(
        CURLOPT_URL => $url,
        CURLOPT_RETURNTRANSFER => false,
        CURLOPT_CONNECTTIMEOUT => 5, 
        CURLOPT_TIMEOUT => 5, 
        CURLOPT_HTTPAUTH => CURLAUTH_BASIC,
        CURLOPT_USERPWD => (getenv("VIRTUALMIN_USER") ?: "admin") . ":" . (getenv("VIRTUALMIN_PASS") ?: ""), 
        CURLOPT_SSL_VERIFYHOST => false, // Set to true if you want to verify SSL host
        CURLOPT_SSL_VERIFYPEER => false, // Set to true if you want to verify the peer's SSL certificate
        CURLOPT_POST => true,
        CURLOPT_POSTFIELDS => http_build_query($data),
    );

    curl_setopt_array($curl, $options);

    // Execute the cURL session and get the response
    curl_exec($curl);
    curl_close($curl);
   
    require_once 'connectdb.php';
    $select = $conn->prepare("SELECT email FROM users WHERE user_id = :user_id");
    $select->bindParam(":user_id", $user_id);
    $select->execute(); 
    $dataselect = $select->fetchAll(PDO::FETCH_ASSOC);
    $email = $dataselect[0]['email'];
 
    $sql = $conn->prepare("UPDATE service_request SET status = :status ,approve_date = :approve_date ,due_date = :due_date WHERE domain = :domain");
    $sql->bindParam(":status", $set_status);
    $sql->bindParam(":domain", $domain);
    $sql->bindParam(":approve_date", $date);
    $sql->bindParam(":due_date", $due_date);
    try {
        $sql->execute();
        $_SESSION['success'] = "เธชเธฃเนเธฒเธเนเธ”เน€เธกเธเน€เธฃเธตเธขเธเธฃเนเธญเธขเนเธฅเนเธง!";
        sendMail($domain,$uname,$pword,$plan,$due_date, $email);
        header("location: ../page/admin_page/manage_vs.php");
    } catch (PDOException $e) {
        echo "Error: " . $e->getMessage();
    }
    
}
?>
    
