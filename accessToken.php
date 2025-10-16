<?php
$consumerKey = "IInAyz9EzeoGp8sGezGmahMNBHDisnf9zNq6y5XjYtbVJ27P";
$consumerSecret = "fkIcIeIcyroFS2aWgyUVWmsnunBScdu6XlijT7hGe3m8fp825leTb51GiAcxMV5h";

$access_token_url = "https://sandbox.safaricom.co.ke/oauth/v1/generate?grant_type=client_credentials";

$curl = curl_init();
curl_setopt($curl, CURLOPT_URL, $access_token_url);
curl_setopt($curl, CURLOPT_HTTPHEADER, array('Content-Type:application/json; charset=utf8'));
curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
curl_setopt($curl, CURLOPT_HEADER, false);
curl_setopt($curl, CURLOPT_USERPWD, $consumerKey . ":" . $consumerSecret);
// (optional) disable SSL verification in localhost if needed
curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, false);
curl_setopt($curl, CURLOPT_SSL_VERIFYHOST, false);

$result = curl_exec($curl);
$status = curl_getinfo($curl, CURLINFO_HTTP_CODE);

if ($result === false) {
    echo "cURL Error: " . curl_error($curl);
} else {
    echo "HTTP Status: $status<br>";
    echo "Response: $result<br>";
}
// $result = json_decode($result);
// $access_token = $response->$access_token;
// echo "Access Token: " . $access_token;
curl_close($curl);
?>
