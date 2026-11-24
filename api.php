<?php
declare(strict_types=1);

header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store');

function respond(int $status, array $data): never {
    http_response_code($status);
    echo json_encode($data, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    respond(405, ['error' => 'Use POST for concierge actions.']);
}

$input = json_decode(file_get_contents('php://input') ?: '', true);
if (!is_array($input)) respond(400, ['error' => 'Invalid request.']);

$property = [
    'name' => 'Riad Olive',
    'address' => 'Medina, Marrakech, Morocco',
    'wifiName' => 'Idylli-Guest',
    'wifiPassword' => 'Ask your host for the current password',
    'checkin' => 'Check-in is from 3:00 PM. Please message your host for arrival instructions.',
    'checkout' => 'Checkout is by 11:00 AM. Please leave the keys on the entry table.',
    'towels' => 'Extra towels are in the linen cupboard in the hallway.',
    'parking' => 'Public parking is available near Bab Doukkala, a short walk from the riad.',
    'ac' => 'Use the remote beside the bed. Select Cool mode and set it to 24°C.',
    'water' => 'The water heater switch is in the bathroom cabinet. Allow about 20 minutes to heat.',
    'emergency' => 'For immediate danger in Morocco, call Police at 19 or Civil Protection at 15.'
];

$action = $input['action'] ?? '';
$message = trim((string)($input['message'] ?? ''));
$sessionId = preg_replace('/[^a-zA-Z0-9_-]/', '', (string)($input['sessionId'] ?? ''));
if ($sessionId === '') $sessionId = bin2hex(random_bytes(12));

if ($action === 'chat') {
    if ($message === '') respond(400, ['error' => 'Write a message first.']);
    $text = strtolower($message);

    if (preg_match('/fire|smoke|emergency|danger|medical|injur|electrical/', $text)) {
        $ticket = save_request($property['name'], $sessionId, 'Urgent', $message, 'Urgent');
        respond(200, ['sessionId' => $sessionId, 'ticketId' => $ticket['id'], 'escalated' => true,
            'reply' => $property['emergency'] . ' Your report has been saved in this demo; if anyone is in immediate danger, call now.']);
    }

    if (preg_match('/human|person|staff|support|manager|maintenance|broken|not working|leak|damage|missing|request/', $text)) {
        $ticket = save_request($property['name'], $sessionId, 'Guest assistance', $message, 'High');
        respond(200, ['sessionId' => $sessionId, 'ticketId' => $ticket['id'], 'escalated' => true,
            'reply' => 'I’ve saved this as a demo request for the Idylli Homes team. This preview does not send a notification or contact staff.']);
    }

    $answers = [
        ['wifi|wi-fi|internet|password', "Wi-Fi name: {$property['wifiName']}. Password: {$property['wifiPassword']}"],
        ['check.?in|arrival', $property['checkin']],
        ['check.?out|leave|departure', $property['checkout']],
        ['towel|linen', $property['towels']],
        ['parking|park|car', $property['parking']],
        ['air.?condition|\bac\b|cooling', $property['ac']],
        ['hot water|water heater|boiler', $property['water']],
        ['address|location|where is', $property['address']],
    ];
    foreach ($answers as [$pattern, $answer]) {
        if (preg_match('/' . $pattern . '/u', $text)) respond(200, ['sessionId' => $sessionId, 'reply' => $answer]);
    }
    respond(200, ['sessionId' => $sessionId, 'reply' => "I don’t have that detail for {$property['name']}, and I don’t want to guess. Ask me to contact the team and I can save a demo request."]);
}

if ($action === 'ticket') {
    if ($message === '') respond(400, ['error' => 'Please describe what you need.']);
    $category = trim((string)($input['category'] ?? 'Guest assistance'));
    $ticket = save_request($property['name'], $sessionId, $category, $message, 'Normal');
    respond(201, ['sessionId' => $sessionId, 'ticketId' => $ticket['id'], 'reply' => 'Your request has been saved in this demo. No notification has been sent to staff.']);
}

respond(400, ['error' => 'Unknown concierge action.']);

function save_request(string $propertyName, string $sessionId, string $category, string $description, string $priority): array {
    $directory = __DIR__ . '/data';
    if (!is_dir($directory) && !mkdir($directory, 0775, true) && !is_dir($directory)) {
        respond(500, ['error' => 'Could not prepare the demo request log.']);
    }
    $file = $directory . '/requests.json';
    $handle = fopen($file, 'c+');
    if (!$handle) respond(500, ['error' => 'Could not open the demo request log.']);
    flock($handle, LOCK_EX);
    $raw = stream_get_contents($handle);
    $requests = json_decode($raw ?: '[]', true);
    if (!is_array($requests)) $requests = [];
    $ticket = [
        'id' => bin2hex(random_bytes(8)), 'propertyName' => $propertyName,
        'sessionId' => $sessionId, 'category' => $category,
        'description' => $description, 'priority' => $priority,
        'status' => 'Pending', 'createdAt' => gmdate(DATE_ATOM),
    ];
    $requests[] = $ticket;
    rewind($handle);
    ftruncate($handle, 0);
    fwrite($handle, json_encode($requests, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES));
    fflush($handle);
    flock($handle, LOCK_UN);
    fclose($handle);
    return $ticket;
}
