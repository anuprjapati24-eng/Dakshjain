<?php
defined('SITE_ROOT') || exit;
/**
 * Grid of album cards, each linking to its gallery page (gallery.php?album=…).
 * Used for dignitary profiles (meetings-dignitaries.php) and activities
 * (social-initiatives.php). Expects:
 *   $album_cards        list of albums from albums()
 *   $album_card_heading heading level of the card titles ('h3' or 'h4'); defaults to 'h3'
 *
 * A card shows the first photograph as its cover, or a placeholder until photos
 * are added. Dignitaries (albums with a 'designation') also get a round portrait,
 * a monogram unless an official 'portrait' is supplied.
 */
$album_card_heading = $album_card_heading ?? 'h3';
?>
<ul class="album-grid album-grid--count-<?= min(count($album_cards), 3) ?>">
    <?php foreach ($album_cards as $card): ?>
        <?php
        $card_cover   = $card['photos'][0] ?? null;
        $card_meta    = album_meta($card);
        $card_profile = !empty($card['designation']);
        $card_portrait = preg_match('#^assets/images/albums/[a-z0-9/_-]+\.jpg$#', $card['portrait'] ?? '') ? $card['portrait'] : '';
        ?>
        <li class="album-card<?= $card_profile ? ' album-card--profile' : '' ?> reveal">
            <div class="album-card__media">
                <?php if ($card_cover): ?>
                    <img src="<?= e($card_cover['src']) ?>-600.jpg" width="600" height="400" loading="lazy" alt="<?= e($card_cover['alt'] ?? '') ?>">
                <?php else: ?>
                    <div class="album-card__placeholder">
                        <i class="bi bi-images" aria-hidden="true"></i>
                        <span>Gallery in preparation</span>
                    </div>
                <?php endif; ?>
            </div>
            <div class="album-card__body">
                <?php if ($card_profile): ?>
                    <div class="album-card__portrait" aria-hidden="true">
                        <?php if ($card_portrait !== ''): ?>
                            <img src="<?= e($card_portrait) ?>" width="160" height="160" loading="lazy" alt="">
                        <?php else: ?>
                            <span><?= e(monogram($card['title'])) ?></span>
                        <?php endif; ?>
                    </div>
                <?php endif; ?>
                <<?= $album_card_heading ?> class="album-card__title">
                    <a class="article-card__link" href="<?= e(album_url($card)) ?>"><?= e($card['title']) ?></a>
                </<?= $album_card_heading ?>>
                <?php if ($card_profile): ?>
                    <p class="album-card__designation"><?= e($card['designation']) ?></p>
                <?php elseif (!empty($card['summary'])): ?>
                    <p class="article-card__summary"><?= e($card['summary']) ?></p>
                <?php endif; ?>
                <?php if ($card_meta): ?>
                    <p class="speech-meta album-card__meta"><?php foreach ($card_meta as $meta_part): ?><span><?= e($meta_part) ?></span><?php endforeach; ?></p>
                <?php endif; ?>
                <p class="album-card__footer">
                    <span class="album-card__count"><i class="bi bi-camera" aria-hidden="true"></i> <?= e(album_count($card)) ?></span>
                    <span class="link-arrow">View gallery <i class="bi bi-arrow-right" aria-hidden="true"></i></span>
                </p>
            </div>
        </li>
    <?php endforeach; ?>
</ul>
<?php unset($album_cards, $album_card_heading); ?>
