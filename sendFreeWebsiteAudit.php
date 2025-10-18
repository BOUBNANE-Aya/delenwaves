
<?php
// Replace with your real values
$botToken = "7672328637:AAEI7P7g4xv3c1tUdKLsBOH48xbkuwlmhsU";
$chatId = "5022268231";

// Collect form inputs
$website = isset($_POST['websiteUrl']) ? strip_tags($_POST['websiteUrl']) : "";

// Format the Telegram message
$telegramMessage = "🆕 New Website Audit from DelenWaves:\n\n👤 Website: $website";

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
