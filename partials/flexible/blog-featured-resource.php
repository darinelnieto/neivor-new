<?php
// $script_handle = 'blog-featured-resource-js';
// wp_enqueue_script(
//     $script_handle,
//     get_template_directory_uri() . '/js/partials-min/blog-featured-resource.min.js',
//     array('jquery'),
//     null,
//     true
// );
/**
 *
 * Partial Name: blog-featured-resource
 *
 */
if ( ! defined( 'ABSPATH' ) ) {
    exit; // Exit if accessed directly.
}
$resource = get_sub_field('featured_resource');
if(!empty($resource['title'])):
?>
<section class="blog-featured-resource-partial-250d6f"
    style="background-color: <?= $resource['background'] ?: 'transparent'; ?>; padding-top: <?= $resource['padding_top'] ?? '0'; ?>px; padding-bottom: <?= $resource['padding_bottom'] ?? '0'; ?>px;">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <div class="featured-card row align-items-center mx-0" style="background-color: <?= $resource['card_background'] ?: '#F1EBFF'; ?>;">
                    <div class="col-12 col-lg-7 d-flex flex-column align-items-start gap-3 px-0">
                        <?php if(!empty($resource['badge'])): ?>
                            <span class="badge-label t-size-11 fw-700 white-color text-uppercase"><?= $resource['badge']; ?></span>
                        <?php endif; ?>
                        <h2 class="h2-size fw-800 dark-color mb-0 lh-1"><?= $resource['title']; ?></h2>
                        <?php if(!empty($resource['description'])): ?>
                            <p class="p-size-18 violeta-dark mb-0"><?= $resource['description']; ?></p>
                        <?php endif; if(!empty($resource['main_button']) || !empty($resource['secondary_link'])): ?>
                            <div class="d-flex flex-wrap align-items-center gap-3 mt-2">
                                <?php if(!empty($resource['main_button'])): ?>
                                    <a href="<?= $resource['main_button']['url']; ?>" target="<?= $resource['main_button']['target'] ?: '_self'; ?>" class="cta-violeta"><?= $resource['main_button']['title']; ?></a>
                                <?php endif; if(!empty($resource['secondary_link'])): ?>
                                    <a href="<?= $resource['secondary_link']['url']; ?>" target="<?= $resource['secondary_link']['target'] ?: '_self'; ?>" class="secondary-link violeta-color p-size-16 fw-700 text-decoration-none"><?= $resource['secondary_link']['title']; ?> &rarr;</a>
                                <?php endif; ?>
                            </div>
                        <?php endif; ?>
                    </div>
                    <?php if(!empty($resource['image'])): ?>
                        <div class="col-12 col-lg-5 mt-4 mt-lg-0 pe-0 ps-0 ps-lg-4">
                            <div class="resource-image bg-white rounded-16 overflow-hidden">
                                <?= wp_get_attachment_image($resource['image']['ID'] ?? '', 'large', false, array(
                                    'class' => 'w-100 h-100',
                                    'loading' => 'lazy',
                                    'decoding' => 'async'
                                )); ?>
                            </div>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</section>
<?php endif; ?>
