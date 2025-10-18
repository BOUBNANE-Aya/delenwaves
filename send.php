<?php
// Replace with your real values
$botToken = "7672328637:AAEI7P7g4xv3c1tUdKLsBOH48xbkuwlmhsU";
$chatId = "5022268231";

// Collect form inputs
$name = isset($_POST['name']) ? strip_tags($_POST['name']) : "";
$senderEmail = isset($_POST['email']) ? filter_var($_POST['email'], FILTER_SANITIZE_EMAIL) : "";
$phone = isset($_POST['form_phone']) ? strip_tags($_POST['form_phone']) : "";
$subject = isset($_POST['subject']) ? strip_tags($_POST['subject']) : "";
$message = isset($_POST['message']) ? strip_tags($_POST['message']) : "";

// Format the Telegram message
$telegramMessage = "🆕 New Contact on DelenWaves:\n\n👤 Name: $name\n💼 Email: $senderEmail\n📞 Phone: $phone\n🟩 Subject: $subject\n💬 Message: $message";

// Send message to Telegram
$url = "https://api.telegram.org/bot$botToken/sendMessage";
$data = [
    'chat_id' => $chatId,
    'text' => $telegramMessage
];
$options = [
    'http' => [
        'method' => 'POST',
        'header' => "Content-Type:application/x-www-form-urlencoded\r\n",
        'content' => http_build_query($data),
    ]
];
$context = stream_context_create($options);
$result = file_get_contents($url, false, $context);

// Optional: Feedback
if ($result) {
    echo "Thank you for reaching out. We will contact you ASAP!";
} else {
    echo "error!";
}
?>
