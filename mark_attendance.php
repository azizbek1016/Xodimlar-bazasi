<?php
$BOT_TOKEN = "8267737778:AAGtH70q-8_JB7ZYaNmzgl_Mukh4h0NNxXQ";
$CHAT_ID = "6816365635";
$LIMIT = 60;

$data = json_decode(file_get_contents("php://input"), true);
$id = intval($data["id"]);

$dir = "attendance";
if (!is_dir($dir)) mkdir($dir, 0777, true);

$file = "$dir/$id.json";
$now = time();

if (file_exists($file)) {
    $old = json_decode(file_get_contents($file), true);
    if ($now - $old["time"] < $LIMIT) {
        echo json_encode([
            "status" => "blocked",
            "remain" => $LIMIT - ($now - $old["time"])
        ]);
        exit;
    }
}

/* DARHOL JAVOB BERAMIZ */
echo json_encode(["status" => "ok"]);
if (function_exists('fastcgi_finish_request')) {
    fastcgi_finish_request();
}

/* TELEGRAM ORQADA YUBORILADI */
$message =
"📍 ISHGA KELDI\n\n".
"👤 {$data['name']}\n".
"📚 {$data['subject']}\n".
"🎓 {$data['experience']} yil\n".
"⏰ ".date("H:i:s");

$ch = curl_init("https://api.telegram.org/bot$BOT_TOKEN/sendMessage");
curl_setopt_array($ch, [
    CURLOPT_POST => true,
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_TIMEOUT => 5,
    CURLOPT_HTTPHEADER => ["Content-Type: application/json"],
    CURLOPT_POSTFIELDS => json_encode([
        "chat_id" => $CHAT_ID,
        "text" => $message
    ])
]);
curl_exec($ch);
curl_close($ch);

/* SAQLASH */
file_put_contents($file, json_encode(["time" => $now]));



