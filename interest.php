<?php

require_once __DIR__ . '/includes/auth.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('index.php#marketplace');
}

verifyCsrf();

$user      = requireUser('seeker', 'index.php#marketplace');
$listingId = clean($_POST['listing_id'] ?? '');
$message   = mb_substr(clean($_POST['message'] ?? ''), 0, 300);

$listing = findById(loadItems(), $listingId);

if (!$listing || ($listing['status'] ?? '') !== 'Available') {
    redirect('index.php?notice=interest_error#marketplace');
}

$duplicate = false;

updateInterests(function (array $interests) use ($user, $listingId, $message, &$duplicate) {
    foreach ($interests as $in) {
        if (($in['listing_id'] ?? '') === $listingId && ($in['seeker_id'] ?? '') === $user['id']) {
            $duplicate = true;
            return $interests;
        }
    }

    $interests[] = [
        'id'         => generateId($interests, 'IN-'),
        'listing_id' => $listingId,
        'seeker_id'  => $user['id'],
        'message'    => $message,
        'status'     => 'Sent',
        'created_at' => date('Y-m-d H:i:s'),
    ];

    return $interests;
});

redirect('index.php?notice=' . ($duplicate ? 'interest_exists' : 'interest_sent') . '#marketplace');
