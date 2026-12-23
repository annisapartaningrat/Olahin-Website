<?php
require_once __DIR__ . '/includes/auth.php';

$user     = currentUser();
$isBrand  = $user && $user['role'] === 'brand';
$isSeeker = $user && $user['role'] === 'seeker';

$items = loadItems();

$publicItems = array_filter($items, fn($item) => ($item['status'] ?? '') === 'Available');

$totalKg = 0;
foreach ($publicItems as $item) {
    if (($item['unit'] ?? 'kg') === 'kg') {
        $totalKg += (int) ($item['quantity'] ?? 0);
    }
}

$availableCount = count($publicItems);
$opportunities  = count(array_filter($publicItems, fn($item) => in_array($item['recommendation'] ?? '', PATHWAYS, true)));

$locations = array_values(array_unique(array_filter(array_column($publicItems, 'location'))));
sort($locations, SORT_NATURAL | SORT_FLAG_CASE);

$interestedIds = [];
if ($isSeeker) {
    foreach (loadInterests() as $in) {
        if (($in['seeker_id'] ?? '') === $user['id']) {
            $interestedIds[] = $in['listing_id'];
        }
    }
}


$success  = ($_GET['saved'] ?? '') === '1';
$hasError = isset($_GET['error']);

$notices = [
    'interest_sent'   => ['alert-success', 'Your interest has been sent. The owner can now contact you.'],
    'interest_exists' => ['alert-error', 'You have already sent interest for this material.'],
    'interest_error'  => ['alert-error', 'This material is no longer available.'],
];
$notice = $notices[$_GET['notice'] ?? ''] ?? null;

$pageTitle = 'Olahin — Give textiles another life';
$bodyClass = 'home';
require __DIR__ . '/includes/partials/header.php';
?>

<main>

    <section class="hero" id="home">
        <div class="hero-copy">
            <div class="eyebrow"><span class="pulse"></span> CIRCULAR FASHION, MADE PRACTICAL</div>
            <h1>Waste less.<br><em>Wear more</em><span class="period">.</span></h1>
            <p class="hero-lead">
                Give leftover textiles a second life. Olahin connects fashion brands and garment factories
                with people who can reuse, upcycle, or recycle their materials.
            </p>

            <div class="hero-actions">
                <a class="button button-dark" href="#submit">Find a new purpose <span>↗</span></a>
                <a class="text-link" href="#marketplace">Explore materials <span>→</span></a>
            </div>

            <div class="hero-note">
                <span class="note-icon">✳</span>
                <span>Built around <strong>SDG 12</strong> — Responsible Consumption and Production</span>
            </div>
        </div>

        <div class="hero-art">
            <div class="art-orbit orbit-one"></div>
            <div class="art-orbit orbit-two"></div>

            <div class="fabric-card fabric-back"><span>RE:USE</span></div>
            <div class="fabric-card fabric-front">
                <div class="fabric-stitch"></div>
                <div class="fabric-symbol">↗</div>
                <span class="fabric-label">MATERIAL<br>MATTERS</span>
            </div>

            <div class="floating-tag tag-top"><span class="tag-dot"></span> Circular by design</div>
            <div class="floating-tag tag-bottom"><span>✳</span> Every scrap has potential</div>
            <div class="art-caption">01 / A BETTER MATERIAL LOOP</div>
        </div>
    </section>

    <section class="impact-strip" id="impact">
        <div class="strip-intro">
            <span class="mini-label">THE LOOP SO FAR</span>
            <strong>Small materials.<br>Meaningful change.</strong>
        </div>

        <div class="stat">
            <strong><?= number_format($totalKg) ?><small> kg</small></strong>
            <span>Textile available</span>
        </div>
        <div class="stat">
            <strong><?= number_format($availableCount) ?></strong>
            <span>Available listings</span>
        </div>
        <div class="stat">
            <strong><?= number_format($opportunities) ?></strong>
            <span>Material opportunities</span>
        </div>
        <div class="stat stat-sdg">
            <span class="sdg-number">12</span>
            <span><b>Responsible</b><br>consumption &amp; production</span>
        </div>
    </section>

    <section class="section about-section" id="about">
        <div class="section-heading">
            <div>
                <span class="eyebrow">ABOUT OLAHIN</span>
                <h2>Textile waste is a <em>design flaw,</em><br>not a fate.</h2>
            </div>
            <p>Our goal: make leftover textiles visible, traceable, and easy to pass on to the people who can use them.</p>
        </div>

        <div class="about-grid">
            <article class="about-card about-problem">
                <span class="mini-label">THE PROBLEM</span>
                <h3>Usable fabric ends up as waste</h3>
                <ul>
                    <li>Cutting scraps and overstock from fashion production are often dumped, burned, or sold off as mixed waste.</li>
                    <li>Materials are rarely sorted or described, so makers and recyclers can't tell what is usable.</li>
                    <li>There is no simple channel between the factories that have leftovers and the people who need them.</li>
                </ul>
            </article>

            <article class="about-card about-solution">
                <span class="mini-label">OUR SOLUTION</span>
                <h3>A marketplace for second-life textiles</h3>
                <ul>
                    <li>Brands and garment factories list leftovers with a photo, type, condition, quantity, and location.</li>
                    <li>AI helps identify the material and suggests the best path: <b>reuse</b>, <b>upcycle</b>, or <b>recycle</b>.</li>
                    <li>Admin-verified listings appear in the marketplace where designers, makers, and recyclers can connect directly.</li>
                </ul>
            </article>
        </div>
    </section>

    <section class="section process-section" id="how">
        <div class="section-heading">
            <div>
                <span class="eyebrow">A SIMPLE, CIRCULAR PROCESS</span>
                <h2>From leftover to <em>valuable.</em></h2>
            </div>
            <p>One platform to make textile waste visible, actionable, and useful again.</p>
        </div>

        <div class="process-grid">
            <article class="process-card">
                <span class="step-number">01</span>
                <div class="process-icon icon-upload">↑</div>
                <h3>Share your material</h3>
                <p>Create a brand account, upload a photo, and add basic details about the leftover textile from your production process.</p>
                <span class="process-line"></span>
            </article>

            <article class="process-card">
                <span class="step-number">02</span>
                <div class="process-icon icon-scan">⌕</div>
                <h3>Get smart guidance</h3>
                <p>AI identifies the material and condition from your photo and suggests a pathway: reuse, upcycle, or recycle.</p>
                <span class="process-line"></span>
            </article>

            <article class="process-card">
                <span class="step-number">03</span>
                <div class="process-icon icon-connect">↗</div>
                <h3>Find its next owner</h3>
                <p>After admin verification, designers, makers, recyclers, and businesses can send their interest to you.</p>
                <span class="process-line"></span>
            </article>
        </div>
    </section>

    <section class="submit-section" id="submit">
        <div class="submit-intro">
            <span class="eyebrow eyebrow-light">TEXTILE INTAKE STUDIO</span>
            <h2>Let's find a<br><em>second life</em><br>for your fabric.</h2>
            <p>Tell us what you have. Upload a photo and our assistant will identify the material and suggest a possible next step.</p>

            <div class="intake-tip">
                <span>✳</span>
                <div>
                    <strong>Good to know</strong><br>
                    Clean, dry, and clearly sorted textiles are easier to reuse or process.
                </div>
            </div>

            <div class="submit-decoration">LOOP<br>IT<br>FORWARD.</div>
        </div>

        <div class="form-panel">
        <?php if (!$isBrand): ?>

            <!-- Form hanya untuk akun brand / garment factory -->
            <div class="gate-box">
                <span class="mini-label">BRAND &amp; FACTORY ACCOUNTS</span>
                <?php if ($isSeeker): ?>
                    <h3>Listing is for brand accounts</h3>
                    <p>You're signed in as a <b>material seeker</b>. Browse the marketplace to find materials and send your interest.</p>
                    <a class="button button-submit" href="#marketplace">Browse materials <span>↓</span></a>
                <?php else: ?>
                    <h3>Sign in to list your textile</h3>
                    <p>Create a free brand or garment factory account to submit leftover textiles and track their verification status.</p>
                    <div class="gate-actions">
                        <a class="button button-submit" href="register.php">Register <span>↗</span></a>
                        <a class="button button-outline" href="login.php?next=<?= urlencode('index.php#submit') ?>">Sign in</a>
                    </div>
                <?php endif; ?>
            </div>

        <?php else: ?>

            <?php if ($success): ?>
                <div class="alert-success">
                    <span>✓</span>
                    <div>
                        <strong>Your textile has been submitted!</strong><br>
                        It will appear in the marketplace once our admin has verified it.
                        Track the status in your <a href="dashboard.php">dashboard</a>.
                    </div>
                </div>
            <?php endif; ?>

            <?php if ($hasError): ?>
                <div class="alert-error">There was a problem saving your listing. Please check the form and try again.</div>
            <?php endif; ?>

            <div class="form-heading">
                <div>
                    <span class="mini-label">01 — MATERIAL DETAILS</span>
                    <h3>List a textile</h3>
                </div>
                <span class="required-note">* Required fields</span>
            </div>

            <form action="save_waste.php" method="POST" enctype="multipart/form-data" id="textileForm">
                <?= csrfField() ?>

                <div class="field-grid">
                    <label class="field">
                        <span>Brand / factory name</span>
                        <input type="text" value="<?= e($user['name']) ?>" readonly>
                    </label>

                    <label class="field">
                        <span>Material type *</span>
                        <select name="material" id="material" required>
                            <option value="">Choose material</option>
                            <?php foreach (MATERIALS as $option): ?>
                                <option><?= e($option) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </label>

                    <label class="field">
                        <span>Condition *</span>
                        <select name="condition" id="condition" required>
                            <option value="">Choose condition</option>
                            <?php foreach (CONDITIONS as $value => $label): ?>
                                <option value="<?= e($value) ?>"><?= e($label) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </label>

                    <label class="field">
                        <span>Quantity *</span>
                        <div class="quantity-input">
                            <input type="number" name="quantity" min="<?= MIN_QUANTITY ?>" max="<?= MAX_QUANTITY ?>" placeholder="e.g. 25" required>
                            <select name="unit" aria-label="Quantity unit">
                                <?php foreach (UNITS as $unit): ?>
                                    <option><?= e($unit) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </label>

                    <label class="field">
                        <span>Color / dominant pattern</span>
                        <input type="text" name="color" placeholder="e.g. Navy, floral">
                    </label>

                    <label class="field">
                        <span>Pickup location *</span>
                        <input type="text" name="location" placeholder="City / area" required maxlength="100">
                    </label>
                </div>

                <label class="field field-full">
                    <span>Short description</span>
                    <textarea name="description" rows="3" maxlength="500" placeholder="Where did the material come from? Any special details?"></textarea>
                </label>

                <div class="field field-full">
                    <span>Material photo <small>(JPG, PNG or WEBP · max 3 MB)</small></span>
                    <label class="upload-box" for="photoInput" id="uploadBox">
                        <input type="file" name="photo" id="photoInput" accept="image/png,image/jpeg,image/webp">
                        <span class="upload-symbol">↑</span>
                        <span class="upload-text">
                            <strong>Drop a photo here or browse</strong>
                            <small>Clear photos help potential partners understand your material.</small>
                        </span>
                        <img src="" alt="Selected textile preview" id="photoPreview">
                    </label>

                    <!-- AI Textile Identification -->
                    <div class="identify-row">
                        <button type="button" class="button button-ai" id="identifyBtn" data-csrf="<?= e(csrfToken()) ?>" disabled>
                            Identify material from photo <span>✳</span>
                        </button>
                        <small>AI reads the photo and fills in material type &amp; condition for you.</small>
                    </div>
                    <div class="identify-result" id="identifyResult" aria-live="polite" hidden></div>
                </div>

                <!-- AI Recommendation -->
                <div class="ai-panel">
                    <div class="ai-panel-head">
                        <span class="ai-spark">✳</span>
                        <div>
                            <strong>Olahin material assistant</strong>
                            <small>Prototype recommendation · not a certified assessment</small>
                        </div>
                        <span class="ai-badge">AI GUIDE</span>
                    </div>

                    <p>Choose your material and condition (or identify them from the photo), then run a quick assessment to see a suggested pathway.</p>
                    <button type="button" class="button button-ai" id="analyzeBtn">Analyze material <span>✳</span></button>

                    <div class="analysis-result" id="analysisResult" aria-live="polite" hidden>
                        <div class="result-top">
                            <span class="result-check">✓</span>
                            <div>
                                <small>SUGGESTED PATHWAY</small>
                                <strong id="recommendationText">Reuse</strong>
                            </div>
                        </div>
                        <p id="recommendationReason"></p>
                        <div class="result-chips" id="resultChips"></div>
                    </div>
                </div>

                <input type="hidden" name="recommendation" id="recommendationInput" value="">

                <button class="button button-submit" type="submit">Submit for verification <span>↗</span></button>
                <p class="privacy-note">By submitting, you agree that the listing details can be shown to potential material partners once verified.</p>
            </form>

        <?php endif; ?>
        </div>
    </section>

    <section class="section marketplace-section" id="marketplace">
        <div class="section-heading market-heading">
            <div>
                <span class="eyebrow">THE MATERIAL MARKETPLACE</span>
                <h2>Good fabric deserves<br><em>another chapter.</em></h2>
            </div>

            <div class="market-tools">
                <label class="search-box">
                    <span>⌕</span>
                    <input type="search" id="searchInput" placeholder="Search material or location..." aria-label="Search listings">
                </label>
                <select id="pathFilter" aria-label="Filter by recommendation">
                    <option value="all">All pathways</option>
                    <?php foreach (PATHWAYS as $path): ?>
                        <option><?= e($path) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
        </div>

        <div class="filter-bar" id="filterBar">
            <select id="materialFilter" aria-label="Filter by material">
                <option value="">All materials</option>
                <?php foreach (MATERIALS as $option): ?>
                    <option><?= e($option) ?></option>
                <?php endforeach; ?>
            </select>

            <select id="conditionFilter" aria-label="Filter by condition">
                <option value="">All conditions</option>
                <?php foreach (CONDITIONS as $value => $label): ?>
                    <option value="<?= e($value) ?>"><?= e($label) ?></option>
                <?php endforeach; ?>
            </select>

            <select id="locationFilter" aria-label="Filter by location">
                <option value="">All locations</option>
                <?php foreach ($locations as $loc): ?>
                    <option><?= e($loc) ?></option>
                <?php endforeach; ?>
            </select>

            <input type="number" id="minQtyFilter" min="0" placeholder="Min. quantity" aria-label="Minimum quantity">
            <button type="button" class="filter-reset" id="resetFilters">Reset</button>
        </div>

        <?php if ($notice): ?>
            <div class="<?= e($notice[0]) ?> market-notice"><?= e($notice[1]) ?></div>
        <?php endif; ?>

        <div class="listing-count">
            <span id="listingCount"><?= count($publicItems) ?> MATERIALS</span>
            <span>Find a material. Make something meaningful.</span>
        </div>

        <div class="listing-grid" id="listingGrid">
            <?php foreach ($publicItems as $item):
                $material    = $item['material'] ?? '';
                $location    = $item['location'] ?? '';
                $brand       = $item['brand'] ?? '';
                $description = $item['description'] ?? '';
                $path        = $item['recommendation'] ?? '';
                $searchText  = strtolower("$brand $material $location $description");
                $placeholder = strtolower(str_replace(' ', '-', $material ?: 'fabric'));
            ?>
                <article class="listing-card"
                         data-material="<?= e(strtolower($material)) ?>"
                         data-condition="<?= e($item['condition'] ?? '') ?>"
                         data-location="<?= e(strtolower($location)) ?>"
                         data-quantity="<?= e((int) ($item['quantity'] ?? 0)) ?>"
                         data-path="<?= e($path) ?>"
                         data-search="<?= e($searchText) ?>">

                    <div class="listing-image">
                        <?php if (!empty($item['image'])): ?>
                            <img src="<?= e($item['image']) ?>" alt="Textile from <?= e($brand) ?>">
                        <?php else: ?>
                            <div class="fabric-placeholder placeholder-<?= e($placeholder) ?>">
                                <span><?= e(strtoupper(substr($material ?: 'T', 0, 1))) ?></span>
                                <small>SECOND LIFE MATERIAL</small>
                            </div>
                        <?php endif; ?>

                        <span class="path-tag tag-<?= e(strtolower($path ?: 'reuse')) ?>">
                            <?= e($path ?: 'Review') ?>
                        </span>
                    </div>

                    <div class="listing-info">
                        <div class="listing-meta">
                            <span><?= e($item['id'] ?? '') ?></span>
                            <span><?= e($location) ?></span>
                        </div>

                        <h3><?= e($material) ?> <span>· <?= e($item['condition'] ?? '') ?></span></h3>
                        <p><?= e($description ?: 'Available textile material looking for its next purpose.') ?></p>

                        <div class="listing-footer">
                            <strong><?= e($item['quantity'] ?? 0) ?> <?= e($item['unit'] ?? 'kg') ?></strong>

                            <?php if ($isSeeker && in_array($item['id'], $interestedIds, true)): ?>
                                <span class="interest-btn is-sent">Interest sent ✓</span>
                            <?php elseif ($isSeeker): ?>
                                <button type="button" class="interest-btn"
                                        data-listing="<?= e($item['id']) ?>"
                                        data-brand="<?= e($brand) ?>"
                                        data-material="<?= e($material) ?>">
                                    I'm interested <span>↗</span>
                                </button>
                            <?php elseif ($isBrand): ?>
                                <button type="button" class="interest-btn" data-deny="Brand accounts can't send interest. Sign in as a material seeker to connect.">
                                    I'm interested <span>↗</span>
                                </button>
                            <?php else: ?>
                                <a class="interest-btn" href="login.php?next=<?= urlencode('index.php#marketplace') ?>">
                                    Sign in to connect <span>↗</span>
                                </a>
                            <?php endif; ?>
                        </div>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>

        <div class="empty-state" id="emptyState" hidden>
            <span>⌕</span>
            <h3>No materials found</h3>
            <p>Try another keyword or loosen the filters.</p>
        </div>
    </section>

    <!-- ===================== CLOSING CTA ===================== -->
    <section class="closing-cta">
        <div>
            <span class="eyebrow eyebrow-light">MAKE THE LOOP CIRCULAR</span>
            <h2>Don't throw away<br><em>what can begin again.</em></h2>
        </div>
        <a class="button button-light" href="<?= $user ? '#submit' : 'register.php' ?>">List your leftover textiles <span>↗</span></a>
        <div class="closing-mark">L<span>↗</span></div>
    </section>

</main>

<?php if ($isSeeker): ?>
<!-- Dialog: ajukan minat (Material Connection) -->
<dialog class="interest-dialog" id="interestDialog">
    <form method="POST" action="interest.php">
        <?= csrfField() ?>
        <input type="hidden" name="listing_id" id="interestListing">

        <span class="mini-label">MATERIAL CONNECTION</span>
        <h3 id="interestTitle">Send your interest</h3>
        <p>The owner will see your name, email, and phone so they can reach out.</p>

        <label class="field">
            <span>Message to the owner <small>(optional)</small></span>
            <textarea name="message" rows="3" maxlength="300" placeholder="What will you use it for? How much do you need?"></textarea>
        </label>

        <div class="dialog-actions">
            <button type="button" class="button button-outline" id="interestCancel">Cancel</button>
            <button type="submit" class="button button-submit">Send interest <span>↗</span></button>
        </div>
    </form>
</dialog>
<?php endif; ?>

<?php
$pageScripts = ['assets/js/app.js'];
require __DIR__ . '/includes/partials/footer.php';
