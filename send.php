<?php
$bot_token = "MTM4NDU3NTU4MjQ5ODQ1NTY0Mg.GZnT9n.Ttvn_jwOTUc6C0kudKl5ltjNa-ziVBoxkKdMao";
$channel_id = "1404644829056602144";

$name    = $_POST['name'] ?? 'غير محدد';
$email   = $_POST['email'] ?? 'غير محدد';
$product = $_POST['product'] ?? 'غير محدد';

$message = "**طلب جديد 🎉**\n".
           "📦 المنتج: $product\n".
           "👤 الاسم: $name\n".
           "📧 الإيميل: $email";

$url = "https://discord.com/api/v10/channels/$channel_id/messages";

$data = ["content" => $message];

$ch = curl_init($url);
curl_setopt($ch, CURLOPT_HTTPHEADER, [
    "Authorization: Bot $bot_token",
    "Content-Type: application/json"
]);
curl_setopt($ch, CURLOPT_POST, 1);
curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data, JSON_UNESCAPED_UNICODE));
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
$response = curl_exec($ch);
curl_close($ch);

echo "✅ تم إرسال الطلب عبر البوت";
?>
