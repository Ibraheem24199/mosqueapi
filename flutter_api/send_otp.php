<?php
header("Content-Type: application/json");
include "db.php";
include "mailer.php";

$data = json_decode(file_get_contents("php://input"), true);
$email = $data['email'] ?? '';

if (!$email) {
    echo json_encode(["success" => false, "message" => "Email required"]);
    exit;
}

$otp = rand(100000, 999999);
$expires = date("Y-m-d H:i:s", strtotime("+5 minutes"));

$conn->query("DELETE FROM otps WHERE email='$email'");

$stmt = $conn->prepare("INSERT INTO otps (email, otp, expires_at) VALUES (?, ?, ?)");
$stmt->bind_param("sss", $email, $otp, $expires);
$stmt->execute();

sendOTP($email, $otp);

echo json_encode(["success" => true, "message" => "OTP sent"]);
