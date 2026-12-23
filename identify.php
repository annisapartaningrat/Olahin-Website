<?php

require_once __DIR__ . '/includes/auth.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    jsonResponse(['ok' => false, 'reason' => 'method'], 405);
}

if (!currentUser() || currentUser()['role'] !== 'brand') {
    jsonResponse(['ok' => false, 'reason' => 'auth'], 401);
}

verifyCsrf(true);

$image = isset($_FILES['photo']) ? validateImageUpload($_FILES['photo']) : null;
if (!$image) {
    jsonResponse(['ok' => false, 'reason' => 'invalid_image'], 422);
}

if (AI_API_KEY === '' || !function_exists('curl_init')) {
    jsonResponse(['ok' => false, 'reason' => 'not_configured']);
}

/** Panggil Claude API dengan foto, kembalikan teks jawaban atau null. */
function askClaude(string $base64, string $mime): ?string
{
    $prompt = 'You are a textile sorting expert. Look at this photo of leftover fabric and identify '
        . 'the dominant material and its condition. Reply with ONLY a JSON object, no other text: '
        . '{"material": one of ' . json_encode(MATERIALS) . ', '
        . '"condition": one of ' . json_encode(array_keys(CONDITIONS)) . ' '
        . '(Excellent = like new, Good = minor defects, Fair = usable with work, Worn = damaged/scraps), '
        . '"confidence": integer 0-100, '
        . '"notes": one short sentence in Indonesian explaining what you see}.';

    $payload = [
        'model'      => AI_MODEL,
        'max_tokens' => 300,
        'messages'   => [[
            'role'    => 'user',
            'content' => [
                ['type' => 'image', 'source' => ['type' => 'base64', 'media_type' => $mime, 'data' => $base64]],
                ['type' => 'text', 'text' => $prompt],
            ],
        ]],
    ];

    $ch = curl_init('https://api.anthropic.com/v1/messages');
    curl_setopt_array($ch, [
        CURLOPT_POST           => true,
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_TIMEOUT        => AI_TIMEOUT,
        CURLOPT_HTTPHEADER     => [
            'content-type: application/json',
            'x-api-key: ' . AI_API_KEY,
            'anthropic-version: 2023-06-01',
        ],
        CURLOPT_POSTFIELDS     => json_encode($payload),
    ]);

    $response = curl_exec($ch);
    $status   = curl_getinfo($ch, CURLINFO_HTTP_CODE);

    if ($response === false || $status !== 200) {
        return null;
    }

    $data = json_decode($response, true);
    return $data['content'][0]['text'] ?? null;
}

$base64 = base64_encode(file_get_contents($_FILES['photo']['tmp_name']));
$answer = askClaude($base64, $image['mime']);

if ($answer === null) {
    jsonResponse(['ok' => false, 'reason' => 'api_error']);
}

// Ambil objek JSON dari jawaban (buang pagar ```json kalau ada)
preg_match('/\{.*\}/s', $answer, $match);
$result = json_decode($match[0] ?? '', true);

$material  = $result['material'] ?? '';
$condition = $result['condition'] ?? '';

// Jawaban AI wajib cocok dengan pilihan yang ada di form
if (!in_array($material, MATERIALS, true) || !isset(CONDITIONS[$condition])) {
    jsonResponse(['ok' => false, 'reason' => 'unrecognized']);
}

jsonResponse([
    'ok'         => true,
    'mode'       => 'ai',
    'material'   => $material,
    'condition'  => $condition,
    'confidence' => max(0, min(100, (int) ($result['confidence'] ?? 0))),
    'notes'      => mb_substr(clean($result['notes'] ?? ''), 0, 200),
]);
