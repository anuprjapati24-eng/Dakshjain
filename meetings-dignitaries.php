<?php
require_once __DIR__ . '/includes/config.php';

$page_title       = 'Meetings & Dignitaries';
$page_description = 'Photographs of Daksh Jain’s meetings with the President, Vice Presidents and Prime Minister of India, Union and State Ministers, senior officials and other eminent personalities.';

$hero_eyebrow = 'Meetings & Dignitaries';
$hero_title   = 'Meetings with India’s Constitutional Authorities and Leaders.';
$hero_intro   = 'A record of Daksh Jain’s meetings with the President, the Vice Presidents and the Prime Minister of India, and with ministers, senior officials and other eminent personalities. Each dignitary has a separate photo gallery.';

/**
 * Categories in display order. Albums in content/albums.php name their category
 * by key. 'groups' lists the sub-categories shown under Ministers & Other
 * Dignitaries; add a key there to create a new one.
 */
$meeting_categories = [
    'president' => [
        'eyebrow' => 'Head of State',
        'title'   => 'President of India',
    ],
    'vice-president' => [
        'eyebrow' => 'Vice Presidents',
        'title'   => 'Vice Presidents of India',
    ],
    'prime-minister' => [
        'eyebrow' => 'Head of Government',
        'title'   => 'Prime Minister of India',
    ],
    'ministers' => [
        'eyebrow' => 'Ministers & Officials',
        'title'   => 'Ministers & Other Dignitaries',
        'intro'   => 'Meetings with Union, Cabinet and State Ministers, senior government officials and other eminent personalities.',
        'groups'  => [
            'union-ministers'   => 'Union Ministers',
            'cabinet-ministers' => 'Cabinet Ministers',
            'state-ministers'   => 'State Ministers',
            'officials'         => 'Senior Government Officials',
            'eminent'           => 'Other Eminent Personalities',
        ],
    ],
];

$meeting_albums = albums('meetings');
$in_category = fn (string $key) => array_values(array_filter($meeting_albums, fn ($album) => ($album['category'] ?? '') === $key));

$cta_heading = 'Continue Exploring';
$cta_text    = 'Read about Daksh’s public-service experience and his social initiatives.';
$cta_links   = [['Public Service', 'public-service'], ['Social Initiatives', 'social'], ['Contact', 'contact']];

require __DIR__ . '/includes/header.php';
require __DIR__ . '/includes/page-hero.php';
?>

<!-- Jump links to the categories -->
<nav class="section-jump" aria-label="Categories on this page">
    <div class="container">
        <ul class="section-jump__list">
            <?php foreach ($meeting_categories as $key => $category): ?>
                <li><a href="#<?= e($key) ?>"><?= e($category['title']) ?></a></li>
            <?php endforeach; ?>
        </ul>
    </div>
</nav>

<?php $section_index = 0; ?>
<?php foreach ($meeting_categories as $key => $category): ?>
    <?php $category_albums = $in_category($key); ?>
    <section class="section <?= $section_index++ % 2 ? 'section--tint' : 'section--paper' ?> meetings-category" id="<?= e($key) ?>" aria-labelledby="<?= e($key) ?>-heading">
        <div class="container">
            <div class="section__head reveal">
                <p class="eyebrow"><?= e($category['eyebrow']) ?></p>
                <h2 class="section__title" id="<?= e($key) ?>-heading"><?= e($category['title']) ?></h2>
                <?php if (!empty($category['intro'])): ?>
                    <p class="section__intro"><?= e($category['intro']) ?></p>
                <?php endif; ?>
            </div>

            <?php if (empty($category['groups'])): ?>
                <?php if ($category_albums): ?>
                    <?php $album_cards = $category_albums; require __DIR__ . '/includes/album-cards.php'; ?>
                <?php else: ?>
                    <p class="category__empty">Photographs will be added soon.</p>
                <?php endif; ?>
            <?php else: ?>
                <?php foreach ($category['groups'] as $group_key => $group_title): ?>
                    <?php $group_albums = array_values(array_filter($category_albums, fn ($album) => ($album['subcategory'] ?? '') === $group_key)); ?>
                    <div class="meetings-group reveal">
                        <h3 class="meetings-group__title"><?= e($group_title) ?></h3>
                        <?php if ($group_albums): ?>
                            <?php $album_cards = $group_albums; $album_card_heading = 'h4'; require __DIR__ . '/includes/album-cards.php'; ?>
                        <?php else: ?>
                            <p class="meetings-group__empty"><i class="bi bi-images" aria-hidden="true"></i> Photographs to be added.</p>
                        <?php endif; ?>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </section>
<?php endforeach; ?>

<?php
require __DIR__ . '/includes/cta.php';
require __DIR__ . '/includes/footer.php';
