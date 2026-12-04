$(document).ready(function () {
    const section = $('.blog-listing-partial-097a45').first();
    if (!section.length) {
        return;
    }

    let currentPage = 1;
    let totalPages = 1;
    let currentView = 'grid';
    let searchTerm = '';
    let searchTimer = null;
    let currentRequest = null;
    const isMobile = $(window).width() < 576;
    const postsPerPage = isMobile ? 3 : 6;

    const postType = section.data('post-type') ? section.data('post-type') : 'blogs';
    const taxonomy = section.data('taxonomy') ? section.data('taxonomy') : 'blog_cat';
    const termId = section.data('term-id') ? parseInt(section.data('term-id'), 10) : 0;
    const postsContainer = section.find('.posts-container');
    const loadMoreBtn = section.find('.load-more-btn');
    const viewButtons = section.find('.option button');
    const searchInput = section.find('.blog-listing-search-input');

    // Initial load
    loadPosts(1);

    // Load more button click
    loadMoreBtn.on('click', function (e) {
        e.preventDefault();
        if (currentPage < totalPages) {
            currentPage++;
            loadPosts(currentPage);
        }
    });

    // Async search
    searchInput.on('input', function () {
        const value = $.trim($(this).val());
        clearTimeout(searchTimer);
        searchTimer = setTimeout(function () {
            if (value === searchTerm) {
                return;
            }
            searchTerm = value;
            currentPage = 1;
            loadPosts(1);
        }, 350);
    });

    // View change buttons
    viewButtons.on('click', function (e) {
        e.preventDefault();
        const newView = $(this).data('view');

        if (newView && newView !== currentView) {
            currentView = newView;
            postsContainer.removeClass('grid column').addClass(currentView);
            viewButtons.removeClass('active');
            $(this).addClass('active');
        }
    });

    function loadPosts(page) {
        if (currentRequest) {
            currentRequest.abort();
        }
        if (page === 1) {
            postsContainer.addClass('is-loading');
        }
        currentRequest = $.ajax({
            url: '/wp-json/blog-listing/posts',
            type: 'GET',
            data: {
                paged: page,
                per_page: postsPerPage,
                post_type: postType,
                taxonomy: taxonomy,
                term_id: termId,
                search: searchTerm
            },
            success: function (response) {
                totalPages = response.pages;
                renderPosts(response.posts, page);

                loadMoreBtn.toggle(currentPage < totalPages);
            },
            error: function (error, status) {
                if (status === 'abort') {
                    return;
                }
                console.error('Error al cargar posts:', error);
            },
            complete: function (xhr, status) {
                if (status !== 'abort') {
                    postsContainer.removeClass('is-loading');
                    currentRequest = null;
                }
            }
        });
    }

    function renderPosts(posts, page) {
        if (page === 1 && (!Array.isArray(posts) || !posts.length)) {
            const message = searchTerm ? 'No encontramos artículos para "' + searchTerm + '".' : 'No hay artículos disponibles.';
            postsContainer.html($('<p class="no-results p-size-16 dark-color"></p>').text(message));
            return;
        }
        const postsHTML = posts.map(post => `
            <article class="post-item" data-id="${post.id}">
                <a href="${post.permalink}" class="post-link">
                    <div class="post-image">
                        ${post.featured_image}
                    </div>
                    <div class="post-content">
                        <div class="post-meta">
                            ${post.category ? `<span class="category">${post.category}</span>` : ''}
                            ${post.date ? `<span class="date">${post.date}</span>` : ''}
                        </div>
                        <h3 class="post-title">${post.title}</h3>
                        <p class="post-excerpt">${post.excerpt}</p>
                        <span class="read-more">${post.read_more_label ? post.read_more_label : 'LEER MAS'}</span>
                    </div>
                </a>
            </article>
        `).join('');

        if (page === 1) {
            postsContainer.html(postsHTML);
        } else {
            postsContainer.append(postsHTML);
        }
    }
});
