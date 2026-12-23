<?php

require_once __DIR__ . '/includes/auth.php';

$user    = requireUser();
$isBrand = $user['role'] === 'brand';

$allItems     = loadItems();
$allUsers     = loadUsers();
$allInterests = loadInterests();

function statusBadge(string $status): string
{
    return '<span class="badge badge-' . e(strtolower($status)) . '">' . e($status) . '</span>';
}

if ($isBrand) {
    // Listing milik brand ini (terbaru di atas)
    $myItems = array_reverse(array_filter($allItems, fn($i) => ($i['owner_id'] ?? '') === $user['id']));
    $myIds   = array_column($myItems, 'id');

    // Minat yang masuk ke listing brand ini
    $incoming = array_reverse(array_filter($allInterests, fn($in) => in_array($in['listing_id'] ?? '', $myIds, true)));

    $interestCount = [];
    foreach ($incoming as $in) {
        $interestCount[$in['listing_id']] = ($interestCount[$in['listing_id']] ?? 0) + 1;
    }

    $totalKg = 0;
    foreach ($myItems as $item) {
        if (($item['unit'] ?? 'kg') === 'kg') {
            $totalKg += (int) ($item['quantity'] ?? 0);
        }
    }
} else {
    $myInterests = array_reverse(array_filter($allInterests, fn($in) => ($in['seeker_id'] ?? '') === $user['id']));
    $availableCount = countWhere($allItems, 'status', 'Available');
}

$pageTitle = 'Dashboard — Olahin';
$bodyClass = 'dash-body';
require __DIR__ . '/includes/partials/header.php';
?>

<main class="dash">

    <div class="dash-head">
        <div>
            <span class="eyebrow"><?= e(strtoupper(ROLES[$user['role']])) ?> / DASHBOARD</span>
            <h1>Hello, <em><?= e($user['name']) ?>.</em></h1>
        </div>
        <?php if ($isBrand): ?>
            <a class="button button-dark" href="index.php#submit">List a new textile <span>↗</span></a>
        <?php else: ?>
            <a class="button button-dark" href="index.php#marketplace">Browse materials <span>↗</span></a>
        <?php endif; ?>
    </div>

    <?php if (isset($_GET['welcome'])): ?>
        <div class="alert-success"><span>✓</span><div>Your account is ready. Welcome to Olahin!</div></div>
    <?php endif; ?>

    <?php if ($isBrand): ?>
    <!-- ============ BRAND / GARMENT FACTORY ============ -->
    <div class="dash-stats">
        <article class="dash-stat dash-stat-yellow">
            <span>MATERIALS SUBMITTED</span>
            <strong><?= count($myItems) ?></strong>
        </article>
        <article class="dash-stat dash-stat-lime">
            <span>WAITING VERIFICATION</span>
            <strong><?= countWhere($myItems, 'status', 'Pending') ?></strong>
        </article>
        <article class="dash-stat dash-stat-cyan">
            <span>PUBLISHED</span>
            <strong><?= countWhere($myItems, 'status', 'Available') ?></strong>
        </article>
        <article class="dash-stat dash-stat-indigo">
            <span>DISTRIBUTED</span>
            <strong><?= countWhere($myItems, 'status', 'Distributed') ?></strong>
        </article>
    </div>

    <section class="dash-panel">
        <span class="eyebrow">SUBMISSION STATUS</span>
        <h2>My textile submissions <small><?= number_format($totalKg) ?> kg in total</small></h2>

        <div class="dash-table-wrap">
            <table class="dash-table">
                <thead>
                    <tr>
                        <th>ID</th><th>MATERIAL</th><th>QUANTITY</th><th>PATHWAY</th>
                        <th>LOCATION</th><th>INTERESTS</th><th>SUBMITTED</th><th>STATUS</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($myItems as $item): ?>
                        <tr>
                            <td><?= e($item['id']) ?></td>
                            <td><strong><?= e($item['material']) ?></strong><small><?= e($item['condition']) ?></small></td>
                            <td><?= e($item['quantity']) ?> <?= e($item['unit']) ?></td>
                            <td><?= e($item['recommendation'] ?: '-') ?></td>
                            <td><?= e($item['location']) ?></td>
                            <td><?= (int) ($interestCount[$item['id']] ?? 0) ?></td>
                            <td><?= e(substr($item['created_at'] ?? '', 0, 10)) ?></td>
                            <td><?= statusBadge($item['status'] ?? 'Pending') ?></td>
                        </tr>
                    <?php endforeach; ?>
                    <?php if (!$myItems): ?>
                        <tr><td colspan="8" class="dash-empty">No submissions yet. <a href="index.php#submit">List your first textile →</a></td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
        <p class="dash-note">New submissions stay <b>Pending</b> until an admin verifies them. Only <b>Published</b> materials appear in the marketplace.</p>
    </section>

    <section class="dash-panel">
        <span class="eyebrow">MATERIAL CONNECTION</span>
        <h2>Interest in your materials</h2>

        <div class="dash-table-wrap">
            <table class="dash-table">
                <thead>
                    <tr><th>MATERIAL</th><th>FROM</th><th>CONTACT</th><th>MESSAGE</th><th>DATE</th></tr>
                </thead>
                <tbody>
                    <?php foreach ($incoming as $in):
                        $listing = findById($allItems, $in['listing_id']);
                        $seeker  = findById($allUsers, $in['seeker_id']);
                    ?>
                        <tr>
                            <td>
                                <strong><?= e($listing['material'] ?? '-') ?></strong>
                                <small><?= e($in['listing_id']) ?></small>
                            </td>
                            <td><?= e($seeker['name'] ?? 'Unknown') ?></td>
                            <td>
                                <?= e($seeker['email'] ?? '-') ?>
                                <?php if (!empty($seeker['phone'])): ?><small><?= e($seeker['phone']) ?></small><?php endif; ?>
                            </td>
                            <td class="cell-wrap"><?= e($in['message'] ?: '—') ?></td>
                            <td><?= e(substr($in['created_at'] ?? '', 0, 10)) ?></td>
                        </tr>
                    <?php endforeach; ?>
                    <?php if (!$incoming): ?>
                        <tr><td colspan="5" class="dash-empty">No one has shown interest yet.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </section>

    <?php else: ?>
    <!-- ============ MATERIAL SEEKER ============ -->
    <div class="dash-stats dash-stats-3">
        <article class="dash-stat dash-stat-yellow">
            <span>INTERESTS SENT</span>
            <strong><?= count($myInterests) ?></strong>
        </article>
        <article class="dash-stat dash-stat-cyan">
            <span>MATERIALS AVAILABLE NOW</span>
            <strong><?= $availableCount ?></strong>
        </article>
        <article class="dash-stat dash-stat-indigo">
            <span>ACCOUNT TYPE</span>
            <strong class="dash-stat-text">Seeker</strong>
        </article>
    </div>

    <section class="dash-panel">
        <span class="eyebrow">MATERIAL CONNECTION</span>
        <h2>Materials I am interested in</h2>

        <div class="dash-table-wrap">
            <table class="dash-table">
                <thead>
                    <tr><th>MATERIAL</th><th>OWNER</th><th>QUANTITY</th><th>LOCATION</th><th>MY MESSAGE</th><th>SENT</th><th>LISTING</th></tr>
                </thead>
                <tbody>
                    <?php foreach ($myInterests as $in):
                        $listing = findById($allItems, $in['listing_id']);
                    ?>
                        <tr>
                            <td>
                                <strong><?= e($listing['material'] ?? '-') ?></strong>
                                <small><?= e($in['listing_id']) ?></small>
                            </td>
                            <td><?= e($listing['brand'] ?? '-') ?></td>
                            <td><?= e($listing['quantity'] ?? 0) ?> <?= e($listing['unit'] ?? '') ?></td>
                            <td><?= e($listing['location'] ?? '-') ?></td>
                            <td class="cell-wrap"><?= e($in['message'] ?: '—') ?></td>
                            <td><?= e(substr($in['created_at'] ?? '', 0, 10)) ?></td>
                            <td><?= $listing ? statusBadge($listing['status'] ?? '') : '—' ?></td>
                        </tr>
                    <?php endforeach; ?>
                    <?php if (!$myInterests): ?>
                        <tr><td colspan="7" class="dash-empty">You haven't sent any interest yet. <a href="index.php#marketplace">Explore materials →</a></td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
        <p class="dash-note">The material owner can see your name, email, and phone so they can contact you.</p>
    </section>
    <?php endif; ?>

</main>

<?php
require __DIR__ . '/includes/partials/footer.php';
