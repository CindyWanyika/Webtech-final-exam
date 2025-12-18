<?php
include('connection.php');

$amount = $_POST['amount'];
$email = $_POST['email'];
$campaign_id = !empty($_POST['campaign_id']) ? $_POST['campaign_id'] : null;

$reference = uniqid("don_");
$currency = "KES";
$provider = "paystack";


$stmt = $conn->prepare("
  INSERT INTO cash_donations
  (campaign_id, amount, currency, payment_provider, provider_reference, payment_status, receipt_email)
  VALUES (?, ?, ?, ?, ?, 'pending', ?)
");

$stmt->bind_param("idssss", $campaign_id, $amount, $currency, $provider, $reference, $email);
$stmt->execute();

$amount_ps = $amount * 100;

$callback_url = "http://169.239.251.102:341/~cindy.kilonzo/uploads/IndividualProject/verify.php";

$payload = [
  "email" => $email,
  "amount" => $amount_ps,
  "currency" => "KES",
  "reference" => $reference,
  "callback_url" => $callback_url
];

$ch = curl_init("https://api.paystack.co/transaction/initialize");
curl_setopt($ch, CURLOPT_HTTPHEADER, [
  "Authorization: Bearer sk_test_58fb5ba5150077aa3a2ab618f106102ef8367945",
  "Content-Type: application/json"
]);
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($payload));
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

$response = curl_exec($ch);

if ($response === false) {
    die('Curl error: ' . curl_error($ch));
}

$result = json_decode($response);

curl_close($ch);

if (!$result || $result->status !== true) {
    die('Paystack error: ' . ($result->message ?? 'Unknown error'));
}

header("Location: " . $result->data->authorization_url);
exit();

?>