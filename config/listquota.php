<?php
require_once 'connectdb.php';
$virtualminUrl  = "http://localhost:444/virtual-server/remote.cgi";
$virtualminUser = getenv("VIRTUALMIN_USER") ?: "admin";
$virtualminPass = getenv("VIRTUALMIN_PASS") ?: "";

// Set up cURL session
$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, $virtualminUrl);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_HTTPAUTH, CURLAUTH_BASIC);
curl_setopt($ch, CURLOPT_USERPWD, "$virtualminUser:$virtualminPass");

// Example: List all domains
$data_option = [
    'program' => 'list-domains',
    'json' => '1',
    'multiline' => '',
];

curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($data_option));

$result = curl_exec($ch);
curl_close($ch);

$data_array = json_decode($result, true);
$data = $data_array;


$user_id = 64;
$stmp2 = $conn->query("SELECT * FROM service_request  WHERE user_id = $user_id");
$stmp2->execute();
$users = $stmp2->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">

</head>

<body>
    <div class="card shadow mb-4">
        <div class="card-header py-3 d-flex justify-content-between align-items-center">
            <h6 class="m-0 font-weight-bold text-primary">My Domain</h6>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                    <thead>
                        <tr>
                            <th scope="col">Domain</th>
                            <th scope="col">Used Quota</th>
                        </tr>
                    </thead>
                    <tbody>

                        <?php
                        if (!$users) {
                            echo "<p><td colspan='5' class='text-center'>เธเธธเธ“เธขเธฑเธเนเธกเนเธกเธต Host เธเธญเธเธเธธเธ“เนเธเนเนเธซเธกเธเธ”เธ—เธตเน Add Host เนเธ”เนเน€เธฅเธข</td></p>";
                        } else {
                            foreach ($users as $user) {
                                // เน€เธเนเธเธชเธ–เธฒเธเธฐเนเธ $listdata เนเธฅเธฐเธซเธฒ $user_quota_used
                                $user_quota_used = null;
                                $user_server_quota = null;
                                foreach ($data['data'] as $item) {
                                    if ($item['name'] === $user['domain'] && $user['status'] === 'Approve') {
                                        // เธซเธฒเธเน€เธเธญเธเนเธญเธกเธนเธฅเนเธ $listdata เนเธฅเธฐเธชเธ–เธฒเธเธฐเน€เธเนเธ 'approve'
                                        // เธเธณเธซเธเธ”เธเนเธฒ $user_quota_used เธเธฒเธเธเนเธญเธกเธนเธฅเนเธ $listdata
                                        $user_quota_used = $item['values']['server_quota_used'][0];
                                        $user_server_quota = $item['values']['server_quota'][0];
                                        break;
                                    }
                                }
                        ?>
                                <tr>
                                    <td><?php echo $user['domain']; ?></td>
                                    <td><?php echo $user_quota_used === null ? 'Null' : 'use quota: ' . $user_quota_used . '<br>' . 'disk quota: ' . $user_server_quota; ?></td>
                                </tr>

                        <?php }
                        } ?>

                    </tbody>
                </table>
            </div>
        </div>
    </div>

</body>

</html>