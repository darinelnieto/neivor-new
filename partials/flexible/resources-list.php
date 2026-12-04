<?php
$script_handle = 'resources-list-js';
wp_enqueue_script(
    $script_handle,
    get_template_directory_uri() . '/js/partials-min/resources-list.min.js',
    array('jquery'),
    null,
    true
);
/**
 * 
 * Partial Name: resources-list
 * 
 */
if ( ! defined( 'ABSPATH' ) ) {
    exit; // Exit if accessed directly.
}
$resources = get_sub_field('resources_list');
$taxonomies = $resources['taxonomi_nav'];
if(empty($taxonomies)){
    $taxonomies = get_terms(array('taxonomy' => 'resources_cat'));
}
?>
<section class="resources-list-partial-c4f913">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <?php if(!empty($resources['title'])): ?>
                    <h2 class="t-size-20 dark-color fw-700 mb-4"><?= $resources['title']; ?></h2>
                <?php endif; ?>
                <div class="resources-filters d-flex flex-column flex-lg-row align-items-lg-center gap-3 mb-5">
                    <nav class="taxonomies">
                        <ul class="taxonomy-list">
                            <li>
                                <button class="taxonomy-btn p-size-16 fw-600 active" value="get-all">Todos</button>
                            </li>
                            <?php foreach($taxonomies as $tax): ?>
                                <li class="taxonomy-item">
                                    <button class="taxonomy-btn p-size-16 fw-600" value="<?= $tax->slug; ?>">
                                        <?= $tax->name; ?>
                                    </button>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                    </nav>
                    <label class="resources-search search-pill">
                        <span class="visually-hidden">Buscar recursos</span>
                        <svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true"><path d="M7.33333 12.6667C10.2789 12.6667 12.6667 10.2789 12.6667 7.33333C12.6667 4.38781 10.2789 2 7.33333 2C4.38781 2 2 4.38781 2 7.33333C2 10.2789 4.38781 12.6667 7.33333 12.6667Z" stroke="#5A3ED9" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/><path d="M14 14L11.1 11.1" stroke="#5A3ED9" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg>
                        <input type="search" class="resources-search-input p-size-16 fw-600" placeholder="Buscar recursos" autocomplete="off">
                    </label>
                </div>
                <div class="resources-results row mb-5"></div>
                <div class="resources-pagination"></div>
            </div>
        </div>
    </div>
</section>
                    