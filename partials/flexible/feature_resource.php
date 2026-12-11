<?php
// $script_handle = 'feature_resource-js';
// wp_enqueue_script(
//     $script_handle,
//     get_template_directory_uri() . '/js/partials-min/feature_resource.min.js',
//     array('jquery'),
//     null,
//     true
// );
/**
 *
 * Partial Name: feature_resource
 *
 */
if ( ! defined( 'ABSPATH' ) ) {
    exit; // Exit if accessed directly.
}
$feature = get_sub_field('feature_resource');
if(!empty($feature['resources'])):
?>
<section class="feature-resource-partial-46e81a">
    <div class="container">
        <div class="row align-items-center mb-4">
            <div class="col-12 col-md-8">
                <?php if(!empty($feature['title'])): ?>
                    <h2 class="h2-size fw-800 dark-color mb-0 lh-1"><?= $feature['title']; ?></h2>
                <?php endif; ?>
            </div>
            <?php if(!empty($feature['cta']['cta_link'])): ?>
                <div class="col-12 col-md-4 text-md-end mt-3 mt-md-0">
                    <a href="<?= $feature['cta']['cta_link']['url']; ?>" target="<?= $feature['cta']['cta_link']['target'] ?: '_self'; ?>" class="cta-link violeta-color p-size-16 fw-700 text-decoration-none">
                        <?= $feature['cta']['cta_text'] ?: $feature['cta']['cta_link']['title']; ?> →
                    </a>
                </div>
            <?php endif; ?>
        </div>
        <div class="row">
            <?php foreach($feature['resources'] as $item): if(empty($item['resource'])) continue; ?>
                <div class="col-12 col-md-6 col-lg-4 mb-4">
                    <article class="resource-card bg-white rounded-16 overflow-hidden h-100 d-flex flex-column">
                        <div class="resource-image position-relative">
                            <?= get_the_post_thumbnail($item['resource'], 'large', array(
                                'class' => 'w-100 h-100',
                                'loading' => 'lazy',
                                'decoding' => 'async',
                                'alt' => get_the_title($item['resource'])
                            )); ?>
                            <?php if(!empty($item['badge'])): ?>
                                <span class="resource-badge position-absolute t-size-12 fw-700 dark-color"><?= $item['badge']; ?></span>
                            <?php endif; ?>
                        </div>
                        <div class="d-flex align-items-center justify-content-between gap-3 p-24 mt-auto">
                            <span class="t-size-14 fw-500 gray-color"><?= get_field('download_label', $item['resource']); ?></span>
                            <a href="<?= get_permalink($item['resource']); ?>" class="cta-violeta">Descargar gratis</a>
                        </div>
                    </article>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php endif; ?>
