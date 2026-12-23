<?php
require_once __DIR__ . '/includes/auth.php';

function redirectError(): void
{
    redirect('index.php?error=1#submit');
}

function handlePhotoUpload(): string
{
    if (!isset($_FILES['photo']) || $_FILES['photo']['error'] === UPLOAD_ERR_NO_FILE) {
        return '';
    }

    $image = validateImageUpload($_FILES['photo']);
    if (!$image) {
        redirectError();
    }

    ensureDir(UPLOAD_DIR);

    $fileName = 'textile_' . bin2hex(random_bytes(8)) . '.' . $image['ext'];

    if (!move_uploaded_file($_FILES['photo']['tmp_name'], UPLOAD_DIR . '/' . $fileName)) {
        redirectError();
    }

    return 'uploads/' . $fileName;
}


if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('index.php#submit');
}

$user = requireUser('brand', 'index.php#submit');
verifyCsrf();


$material       = clean($_POST['material'] ?? '');
$condition      = clean($_POST['condition'] ?? '');
$quantity       = filter_var($_POST['quantity'] ?? null, FILTER_VALIDATE_INT);
$unit           = clean($_POST['unit'] ?? 'kg');
$color          = clean($_POST['color'] ?? '');
$location       = clean($_POST['location'] ?? '');
$description    = clean($_POST['description'] ?? '');
$recommendation = clean($_POST['recommendation'] ?? '');

$isValid =
    $location !== ''
    && in_array($material, MATERIALS, true)
    && isset(CONDITIONS[$condition])
    && in_array($unit, UNITS, true)
    && in_array($recommendation, PATHWAYS, true)
    && $quantity !== false
    && $quantity >= MIN_QUANTITY
    && $quantity <= MAX_QUANTITY;

if (!$isValid) {
    redirectError();
}


$imagePath = handlePhotoUpload();

$saved = updateItems(function (array $items) use (
    $user, $material, $condition, $quantity, $unit,
    $color, $location, $description, $recommendation, $imagePath
) {
    $items[] = [
        'id'             => generateId($items, 'LL-'),
        'owner_id'       => $user['id'],
        'brand'          => $user['name'],
        'material'       => $material,
        'condition'      => $condition,
        'quantity'       => $quantity,
        'unit'           => $unit,
        'color'          => $color,
        'location'       => $location,
        'recommendation' => $recommendation,
        'description'    => $description,
        'status'         => 'Pending',
        'image'          => $imagePath,
        'created_at'     => date('Y-m-d H:i:s'),
    ];

    return $items;
});

if (!$saved) {
    redirectError();
}

redirect('index.php?saved=1#submit');
