<?php
include('connection.php');

$reference = $_GET['reference'];

$ch = curl_init("https://api.paystack.co/transaction/verify/$reference");
curl_setopt($ch, CURLOPT_HTTPHEADER, [
  "Authorization: Bearer sk_test_58fb5ba5150077aa3a2ab618f106102ef8367945"
]);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

$response = json_decode(curl_exec($ch));
curl_close($ch);

if ($response && $response->data->status === "success") {

    $stmt = $conn->prepare("
      UPDATE cash_donations
      SET payment_status = 'success'
      WHERE provider_reference = ?
    ");
    $stmt->bind_param("s", $reference);
    $stmt->execute();

    header("Location: donation-success.php");
} else {

    $stmt = $conn->prepare("
      UPDATE cash_donations
      SET payment_status = 'failed'
      WHERE provider_reference = ?
    ");
    $stmt->bind_param("s", $reference);
    $stmt->execute();

    header("Location: donation-failed.php");
}
exit();
