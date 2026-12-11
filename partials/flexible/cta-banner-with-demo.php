<?php
// $script_handle = 'cta-banner-with-demo-js';
// wp_enqueue_script(
//     $script_handle,
//     get_template_directory_uri() . '/js/partials-min/cta-banner-with-demo.min.js',
//     array('jquery'),
//     null,
//     true
// );
/**
 *
 * Partial Name: cta-banner-with-demo
 * Clone of home_v2_cta_banner with an optional secondary link ("o agenda una demo").
 *
 */
if ( ! defined( 'ABSPATH' ) ) {
    exit; // Exit if accessed directly.
}
$cta = get_sub_field('cta_banner');
if(!empty($cta['title'])):
?>
<section class="cta-banner-with-demo-partial-d04b07"
    style="background-color: <?= $cta['background'] ?: 'transparent'; ?>; padding-top: <?= $cta['padding_top'] ?? '0'; ?>px; padding-bottom: <?= $cta['padding_bottom'] ?? '0'; ?>px;">
    <div class="container">
        <div class="cta-card d-flex flex-column align-items-center text-center">
            <?php if(!empty($cta['eyebrow'])): ?>
                <p class="eyebrow fw-700 text-uppercase mb-0"><?= $cta['eyebrow']; ?></p>
            <?php endif; ?>
            <h2 class="title fw-800 white-color mb-0"><?= $cta['title']; ?></h2>
            <?php if(!empty($cta['subtitle'])): ?>
                <p class="subtitle p-size-18 mb-0"><?= $cta['subtitle']; ?></p>
            <?php endif; if(!empty($cta['button']) || (!empty($cta['show_secondary_link']) && !empty($cta['secondary_link']))): ?>
                <div class="actions d-flex flex-column flex-md-row align-items-center">
                    <?php if(!empty($cta['button'])): ?>
                        <a href="<?= $cta['button']['url']; ?>" target="<?= $cta['button']['target'] ?: '_self'; ?>" class="main-btn fw-700 p-size-16 text-decoration-none"><?= $cta['button']['title']; ?></a>
                    <?php endif; if(!empty($cta['show_secondary_link']) && !empty($cta['secondary_link'])): ?>
                        <a href="<?= $cta['secondary_link']['url']; ?>" target="<?= $cta['secondary_link']['target'] ?: '_self'; ?>" class="secondary-link fw-600 p-size-16 white-color text-decoration-none hv-pueple-color-pr"><?= $cta['secondary_link']['title']; ?> &rarr;</a>
                    <?php endif; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>
</section>
<?php endif; ?>
