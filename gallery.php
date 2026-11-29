<?php
require_once __DIR__ . '/includes/config.php';

/**
 * Photo gallery of one album from content/albums.php: gallery.php?album=…
 * Thumbnails open the full-size photograph in a viewer (main.js); without
 * JavaScript they link to the image itself.
 */
$slug  = is_string($_GET['album'] ?? null) ? $_GET['album'] : '';
$album = $slug !== '' ? find_album($slug) : null;

// The gallery belongs to the page its album is listed on.
$album_parent = ($album['group'] ?? '') === 'social' ? 'social' : 'meetings';
$pages['gallery']['parent'] = $album_parent;

if ($album === null) {
    http_response_code(404);
    $page_title       = 'Gallery Not Found';
    $page_description = 'The requested photo gallery could not be found.';
    $page_noindex     = true;
} else {
    $page_title       = $album['title'] . ($album_parent === 'meetings' ? ' — Meetings & Dignitaries' : ' — Social Initiatives');
    $page_description = $album['summary'] ?? ('Photographs of Daksh Jain’s meeting with ' . $album['title'] . ', ' . ($album['designation'] ?? '') . '.');
    $page_canonical   = album_url($album);
    if ($album['photos']) {
        $page_image = $album['photos'][0]['src'] . '-1600.jpg';
    }
    // An album without photos is a placeholder; keep it out of search results until filled.
    $page_noindex = !$album['photos'];
    $album_meta   = album_meta($album);

    $siblings = array_values(array_filter(albums($album['group']), fn ($other) => $other['slug'] !== $album['slug']));
}

$cta_heading = 'Continue Exploring';
$cta_text    = 'See more of Daksh’s meetings and social initiatives.';
$cta_links   = [['Meetings & Dignitaries', 'meetings'], ['Social Initiatives', 'social'], ['Public Service', 'public-service']];

require __DIR__ . '/includes/header.php';
?>

<?php if ($album === null): ?>
<section class="page-hero" aria-labelledby="page-heading">
    <div class="container">
        <p class="eyebrow">Photo Gallery</p>
        <h1 class="page-hero__title" id="page-heading">Gallery Not Found</h1>
        <p class="page-hero__lead">The gallery you are looking for is not available. It may have been moved or the link may be incomplete.</p>
        <a class="link-arrow" href="<?= e(page_url('meetings')) ?>">Meetings &amp; Dignitaries <i class="bi bi-arrow-right" aria-hidden="true"></i></a>
    </div>
</section>
<?php else: ?>
<section class="page-hero gallery-hero" aria-labelledby="page-heading">
    <div class="container">
        <a class="article-back" href="<?= e(page_url($album_parent)) ?><?= $album_parent === 'meetings' ? '#' . e($album['category'] ?? '') : '#activities' ?>"><i class="bi bi-arrow-left" aria-hidden="true"></i> <?= e($pages[$album_parent]['label']) ?></a>
        <h1 class="article-hero__title" id="page-heading"><?= e($album['title']) ?></h1>
        <?php if (!empty($album['designation'])): ?>
            <p class="article-hero__subtitle"><?= e($album['designation']) ?></p>
        <?php endif; ?>
        <?php if (!empty($album['summary'])): ?>
            <p class="page-hero__lead"><?= e($album['summary']) ?></p>
        <?php endif; ?>
        <p class="speech-meta gallery-hero__meta">
            <?php foreach ($album_meta as $meta_part): ?><span><?= e($meta_part) ?></span><?php endforeach; ?><span><?= e(album_count($album)) ?></span>
        </p>
    </div>
</section>

<section class="section section--paper gallery-page" aria-label="Photographs">
    <div class="container">
        <?php if (!empty($album['note'])): ?>
            <p class="note gallery-page__note"><?= e($album['note']) ?></p>
        <?php endif; ?>

        <?php foreach ($album['links'] ?? [] as $album_link): ?>
            <?php if (preg_match('#^https://#i', $album_link['url'] ?? '')): ?>
                <p class="note gallery-page__note gallery-page__link">
                    <?= e($album_link['text'] ?? '') ?>
                    <a class="link-arrow" href="<?= e($album_link['url']) ?>" target="_blank" rel="noopener noreferrer"><?= e($album_link['label'] ?? 'View post') ?> <i class="bi bi-box-arrow-up-right" aria-hidden="true"></i></a>
                </p>
            <?php endif; ?>
        <?php endforeach; ?>

        <?php if ($album['photos']): ?>
            <?php
            // Photographs first, then press clippings ('document') under their own heading, shown whole.
            $photo_sets = array_values(array_filter([
                ['title' => '', 'items' => array_values(array_filter($album['photos'], fn ($p) => empty($p['document'])))],
                ['title' => 'Press Reports', 'items' => array_values(array_filter($album['photos'], fn ($p) => !empty($p['document'])))],
            ], fn ($set) => $set['items']));
            $photo_first = true;
            ?>
            <div data-lightbox-group>
                <?php foreach ($photo_sets as $set): ?>
                    <?php if ($set['title'] !== '' && count($photo_sets) > 1): ?>
                        <h2 class="gallery-page__subtitle"><?= e($set['title']) ?></h2>
                    <?php endif; ?>
                    <ul class="photo-grid photo-grid--count-<?= min(count($set['items']), 3) ?><?= $set['title'] !== '' ? ' photo-grid--documents' : '' ?>">
                        <?php foreach ($set['items'] as $photo): ?>
                            <li class="photo-grid__item">
                                <figure>
                                    <a class="photo-grid__link" href="<?= e($photo['src']) ?>-1600.jpg" data-lightbox data-caption="<?= e($photo['caption'] ?? '') ?>">
                                        <img src="<?= e($photo['src']) ?>-600.jpg" width="600" height="400"
                                             <?= $photo_first ? 'fetchpriority="high"' : 'loading="lazy"' ?>
                                             alt="<?= e($photo['alt'] ?? '') ?>">
                                        <span class="photo-grid__zoom" aria-hidden="true"><i class="bi bi-arrows-angle-expand"></i></span>
                                    </a>
                                    <?php if (!empty($photo['caption'])): ?>
                                        <figcaption class="photo-grid__caption"><?= e($photo['caption']) ?></figcaption>
                                    <?php endif; ?>
                                </figure>
                            </li>
                            <?php $photo_first = false; ?>
                        <?php endforeach; ?>
                    </ul>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <div class="gallery-empty">
                <?php if (!empty($album['designation'])): ?>
                    <span class="gallery-empty__monogram" aria-hidden="true"><?= e(monogram($album['title'])) ?></span>
                <?php else: ?>
                    <i class="bi bi-images" aria-hidden="true"></i>
                <?php endif; ?>
                <p class="gallery-empty__title">Photographs to be added</p>
                <p class="gallery-empty__text">Photographs of this meeting will be published here once they are available.</p>
            </div>
        <?php endif; ?>

        <?php if ($siblings): ?>
            <nav class="gallery-more" aria-labelledby="gallery-more-heading">
                <h2 class="gallery-more__title" id="gallery-more-heading">Other Galleries</h2>
                <ul class="link-list">
                    <?php foreach ($siblings as $other): ?>
                        <li>
                            <a href="<?= e(album_url($other)) ?>">
                                <span>
                                    <span class="link-list__title"><?= e($other['title']) ?></span>
                                    <span class="link-list__text"><?= e($other['designation'] ?? album_count($other)) ?></span>
                                </span>
                                <i class="bi bi-arrow-right" aria-hidden="true"></i>
                            </a>
                        </li>
                    <?php endforeach; ?>
                </ul>
            </nav>
        <?php endif; ?>
    </div>
</section>
<?php endif; ?>

<?php
require __DIR__ . '/includes/cta.php';
require __DIR__ . '/includes/footer.php';
