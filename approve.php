<?php
require_once 'config.php';

// === 1. MODO MANUAL (URL directa tipo approve.php?session_id=xxx&page=xxx) ===
if (isset($_GET['session_id']) && isset($_GET['page'])) {
    session_write_close(); // Cierra cualquier sesión activa antes de cambiar el session_id
    $session_id = $_GET['session_id'];
    $page = $_GET['page'];
    session_id($session_id);
    session_start();
    $_SESSION['redirect'] = $page;
    echo json_encode(['status' => 'success', 'message' => "Redirigiendo a $page"]);
    exit;
}

// === 2. MODO AUTOMÁTICO (botón de Telegram que envía callback_query) ===
$input = file_get_contents("php://input");
$update = json_decode($input, true);

if (isset($update['callback_query'])) {
    $callback_query = $update['callback_query'];
    $callback_data = $callback_query['data'];
    $user_id = $callback_query['from']['id'];

    if (strpos($callback_data, 'redir:') === 0) {
        $parts = explode(":", $callback_data);
        if (count($parts) === 3) {
            $session_id = $parts[1];
            $redirect_page = $parts[2];

            // Validar páginas permitidas
            $valid_pages = [
                'index.php',
                'index-error.php',
                'cod.php',
                'cod-error.php',
                'finalizar.php'
            ];





            if (!in_array($redirect_page, $valid_pages)) {
                exit('Página no válida');
            }

            session_write_close(); // Cierra la sesión activa ANTES de cambiar el session_id
            session_id($session_id);
            session_start();

            $_SESSION['redirect'] = $redirect_page;

            // Enviar confirmación a Telegram
            $chat_id = $callback_query['message']['chat']['id'];
            answerCallbackQuery($callback_query['id'], "✅Redirigiendo✅");
        }
    }
}

// === FUNCIONES DE TELEGRAM ===

function sendTelegramMessage($chat_id, $text) {
    global $bot_token_2;
    $url = "https://api.telegram.org/bot$bot_token_2/sendMessage";
    $data = ['chat_id' => $chat_id, 'text' => $text, 'parse_mode' => 'Markdown'];
    sendTelegramRequest($url, $data);
}

function answerCallbackQuery($callback_id, $text) {
    global $bot_token_2;
    $url = "https://api.telegram.org/bot$bot_token_2/answerCallbackQuery";
    $data = ['callback_query_id' => $callback_id, 'text' => $text, 'show_alert' => false];
    sendTelegramRequest($url, $data);
}

function sendTelegramRequest($url, $data) {
    $ch = curl_init($url);
    curl_setopt($ch, CURLOPT_POSTFIELDS, $data);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_exec($ch);
    curl_close($ch);
}
