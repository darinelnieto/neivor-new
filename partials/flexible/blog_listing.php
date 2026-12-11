<?php
$script_handle = "flexible-blog_listing-js";
wp_enqueue_script(
    $script_handle,
    get_template_directory_uri() . "/js/partials-min/flexible-blog_listing.min.js",
    array("jquery"),
    null,
    true
);
/**
 * Partial Name: blog_listing
 */
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}
$blog_listing = get_sub_field('blog_listing_content');
$source_type = $blog_listing['source_type'] ?? 'blogs';
$taxonomy = 'blog_cat';
$term_id = intval($blog_listing['blog_catregory'] ?? 0);

if ($source_type === 'success_stories') {
    $taxonomy = $blog_listing['success_taxonomy'] ?? 'success_cat';
    if ($taxonomy === 'size_cat') {
        $term_id = intval($blog_listing['size_catregory'] ?? 0);
    } elseif ($taxonomy === 'segment_cat') {
        $term_id = intval($blog_listing['segment_catregory'] ?? 0);
    } elseif ($taxonomy === 'zone_cat') {
        $term_id = intval($blog_listing['zone_catregory'] ?? 0);
    } else {
        $taxonomy = 'success_cat';
        $term_id = intval($blog_listing['success_catregory'] ?? 0);
    }
}
?>
<section
    class="blog-listing-partial-097a45"
    data-post-type="<?= esc_attr($source_type); ?>"
    data-taxonomy="<?= esc_attr($taxonomy); ?>"
    data-term-id="<?= esc_attr($term_id); ?>"
    data-pagination="<?= !empty($blog_listing['show_pagination']) ? 'true' : 'false'; ?>"
>
    <div class="container">
        <div class="row">
            <div class="blog-listing-decoration">
                <svg width="75" height="324" viewBox="0 0 75 324" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path fill-rule="evenodd" clip-rule="evenodd" d="M6.2288 12.4576C9.66887 12.4576 12.4576 9.66887 12.4576 6.2288C12.4576 2.78873 9.66887 0 6.2288 0C2.78873 0 0 2.78873 0 6.2288C0 9.66887 2.78873 12.4576 6.2288 12.4576ZM6.2288 74.7456C9.66887 74.7456 12.4576 71.9568 12.4576 68.5168C12.4576 65.0767 9.66887 62.288 6.2288 62.288C2.78873 62.288 0 65.0767 0 68.5168C0 71.9568 2.78873 74.7456 6.2288 74.7456ZM12.4576 130.805C12.4576 134.245 9.66887 137.034 6.2288 137.034C2.78873 137.034 0 134.245 0 130.805C0 127.365 2.78873 124.576 6.2288 124.576C9.66887 124.576 12.4576 127.365 12.4576 130.805ZM6.2288 199.321C9.66887 199.321 12.4576 196.533 12.4576 193.093C12.4576 189.653 9.66887 186.864 6.2288 186.864C2.78873 186.864 0 189.653 0 193.093C0 196.533 2.78873 199.321 6.2288 199.321ZM12.4576 255.381C12.4576 258.821 9.66887 261.609 6.2288 261.609C2.78873 261.609 0 258.821 0 255.381C0 251.941 2.78873 249.152 6.2288 249.152C9.66887 249.152 12.4576 251.941 12.4576 255.381ZM6.2288 323.897C9.66887 323.897 12.4576 321.109 12.4576 317.669C12.4576 314.229 9.66887 311.44 6.2288 311.44C2.78873 311.44 0 314.229 0 317.669C0 321.109 2.78873 323.897 6.2288 323.897ZM74.7456 6.2288C74.7456 9.66887 71.9568 12.4576 68.5168 12.4576C65.0767 12.4576 62.288 9.66887 62.288 6.2288C62.288 2.78873 65.0767 0 68.5168 0C71.9568 0 74.7456 2.78873 74.7456 6.2288ZM68.5168 74.7456C71.9568 74.7456 74.7456 71.9568 74.7456 68.5168C74.7456 65.0767 71.9568 62.288 68.5168 62.288C65.0767 62.288 62.288 65.0767 62.288 68.5168C62.288 71.9568 65.0767 74.7456 68.5168 74.7456ZM74.7456 130.805C74.7456 134.245 71.9568 137.034 68.5168 137.034C65.0767 137.034 62.288 134.245 62.288 130.805C62.288 127.365 65.0767 124.576 68.5168 124.576C71.9568 124.576 74.7456 127.365 74.7456 130.805ZM68.5168 199.321C71.9568 199.321 74.7456 196.533 74.7456 193.093C74.7456 189.653 71.9568 186.864 68.5168 186.864C65.0767 186.864 62.288 189.653 62.288 193.093C62.288 196.533 65.0767 199.321 68.5168 199.321ZM74.7456 255.381C74.7456 258.821 71.9568 261.609 68.5168 261.609C65.0767 261.609 62.288 258.821 62.288 255.381C62.288 251.941 65.0767 249.152 68.5168 249.152C71.9568 249.152 74.7456 251.941 74.7456 255.381ZM68.5168 323.897C71.9568 323.897 74.7456 321.109 74.7456 317.669C74.7456 314.229 71.9568 311.44 68.5168 311.44C65.0767 311.44 62.288 314.229 62.288 317.669C62.288 321.109 65.0767 323.897 68.5168 323.897Z" fill="#BDB6FF" fill-opacity="0.39"/>
                </svg>
            </div>
            <div class="col-12">
                <div class="title-and-options-style">
                    <h2 class="title h2"><?= $blog_listing['title'] ?? ''; ?></h2>
                    <div class="d-flex align-items-center gap-3 filters-options">
                        <label class="blog-listing-search search-pill">
                            <span class="visually-hidden">Buscar artículos</span>
                            <svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true"><path d="M7.33333 12.6667C10.2789 12.6667 12.6667 10.2789 12.6667 7.33333C12.6667 4.38781 10.2789 2 7.33333 2C4.38781 2 2 4.38781 2 7.33333C2 10.2789 4.38781 12.6667 7.33333 12.6667Z" stroke="#5A3ED9" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/><path d="M14 14L11.1 11.1" stroke="#5A3ED9" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg>
                            <input type="search" class="blog-listing-search-input p-size-16 fw-600" placeholder="Buscar artículos" autocomplete="off">
                        </label>
                        <ul class="option">
                            <li>
                                <button class="view-btn active" data-view="grid" title="Vista grid">
                                    <svg width="18" height="18" viewBox="0 0 18 18" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <path d="M0 8V0H8V8H0ZM0 18V10H8V18H0ZM10 8V0H18V8H10ZM10 18V10H18V18H10ZM2 6H6V2H2V6ZM12 6H16V2H12V6ZM12 16H16V12H12V16ZM2 16H6V12H2V16Z" fill="#2C2F30"/>
                                    </svg>
                                </button>
                            </li>
                            <li>
                                <button class="view-btn" data-view="column" title="Vista columna">
                                    <svg width="18" height="10" viewBox="0 0 18 10" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <path d="M4 2V0H18V2H4ZM4 6V4H18V6H4ZM4 10V8H18V10H4ZM1 2C0.716667 2 0.479167 1.90417 0.2875 1.7125C0.0958333 1.52083 0 1.28333 0 1C0 0.716667 0.0958333 0.479167 0.2875 0.2875C0.479167 0.0958333 0.716667 0 1 0C1.28333 0 1.52083 0.0958333 1.7125 0.2875C1.90417 0.479167 2 0.716667 2 1C2 1.28333 1.90417 1.52083 1.7125 1.7125C1.52083 1.90417 1.28333 2 1 2ZM1 6C0.716667 6 0.479167 5.90417 0.2875 5.7125C0.0958333 5.52083 0 5.28333 0 5C0 4.71667 0.0958333 4.47917 0.2875 4.2875C0.479167 4.09583 0.716667 4 1 4C1.28333 4 1.52083 4.09583 1.7125 4.2875C1.90417 4.47917 2 4.71667 2 5C2 5.28333 1.90417 5.52083 1.7125 5.7125C1.52083 5.90417 1.28333 6 1 6ZM1 10C0.716667 10 0.479167 9.90417 0.2875 9.7125C0.0958333 9.52083 0 9.28333 0 9C0 8.71667 0.0958333 8.47917 0.2875 8.2875C0.479167 8.09583 0.716667 8 1 8C1.28333 8 1.52083 8.09583 1.7125 8.2875C1.90417 8.47917 2 8.71667 2 9C2 9.28333 1.90417 9.52083 1.7125 9.7125C1.52083 9.90417 1.28333 10 1 10Z" fill="#2C2F30"/>
                                    </svg>
                                </button>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-12">
                <div class="posts-container grid"></div>
            </div>
        </div>
        <div class="row">
            <div class="col-12 text-center">
                <?php if(!empty($blog_listing['show_pagination'])): ?>
                    <nav class="blog-listing-pagination d-none" aria-label="Paginación"></nav>
                <?php else: ?>
                    <button class="load-more-btn btn btn-primary">Cargar Más</button>
                <?php endif; ?>
            </div>
        </div>
    </div>
</section>
                    