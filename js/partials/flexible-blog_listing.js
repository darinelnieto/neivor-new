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
    const postsPerPage = 6;

    const postType = section.data('post-type') ? section.data('post-type') : 'blogs';
    const taxonomy = section.data('taxonomy') ? section.data('taxonomy') : 'blog_cat';
    const termId = section.data('term-id') ? parseInt(section.data('term-id'), 10) : 0;
    const postsContainer = section.find('.posts-container');
    const loadMoreBtn = section.find('.load-more-btn');
    const viewButtons = section.find('.option button');
    const searchInput = section.find('.blog-listing-search-input');
    const paginationMode = section.data('pagination') === true || section.data('pagination') === 'true';
    const pagination = section.find('.blog-listing-pagination');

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

    // Pagination click
    pagination.on('click', '.page-btn, .page-nav', function (e) {
        e.preventDefault();
        const page = parseInt($(this).data('page'), 10);
        if (!page || page === currentPage || page < 1 || page > totalPages) {
            return;
        }
        currentPage = page;
        loadPosts(currentPage);
        $('html, body').animate({ scrollTop: section.offset().top - 100 }, 400);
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
        if (page === 1 || paginationMode) {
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
                if (paginationMode) {
                    renderPagination();
                }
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

        if (page === 1 || paginationMode) {
            postsContainer.html(postsHTML);
        } else {
            postsContainer.append(postsHTML);
        }
    }
    function renderPagination() {
        if (!totalPages || totalPages <= 1) {
            pagination.html('').addClass('d-none');
            return;
        }
        pagination.removeClass('d-none');
        const current = currentPage;
        const isPrevDisabled = current <= 1;
        const isNextDisabled = current >= totalPages;
        const pageBtn = page => `<button type="button" class="page-btn${page === current ? ' active' : ''}" data-page="${page}"${page === current ? ' aria-current="page"' : ''}>${page}</button>`;
        const ellipsis = '<span class="pagination-ellipsis">...</span>';
        let visiblePages = [];

        if (isMobile) {
            // Móvil: sin "...", el 1 fijo + hasta 3 páginas reales alrededor de la actual
            let start = Math.max(2, current - 1);
            const end = Math.min(totalPages, start + 2);
            start = Math.max(2, end - 2);
            visiblePages.push(1);
            for (let i = start; i <= end; i++) {
                visiblePages.push(i);
            }
        } else if (totalPages <= 5) {
            for (let i = 1; i <= totalPages; i++) {
                visiblePages.push(i);
            }
        } else if (current <= 2) {
            visiblePages = [1, 2, 3, 'ellipsis', totalPages];
        } else if (current === 3) {
            visiblePages = [1, 2, 3, 4, 'ellipsis', totalPages];
        } else if (current === totalPages - 2) {
            visiblePages = [1, 'ellipsis', totalPages - 3, totalPages - 2, totalPages - 1, totalPages];
        } else if (current >= totalPages - 1) {
            visiblePages = [1, 'ellipsis', totalPages - 2, totalPages - 1, totalPages];
        } else {
            visiblePages = [1, 'ellipsis', current - 1, current, current + 1, 'ellipsis', totalPages];
        }

        const pages = [];
        pages.push(`<button type="button" class="page-nav${isPrevDisabled ? ' disabled' : ''}" data-page="${current - 1}"${isPrevDisabled ? ' disabled' : ''}><svg width="10" height="10" viewBox="0 0 10 10" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M2.23125 5.25L5.49792 8.51667L4.66667 9.33333L0 4.66667L4.66667 0L5.49792 0.816667L2.23125 4.08333H9.33333V5.25H2.23125Z" fill="#B8B2CC"/></svg> Anterior</button>`);
        visiblePages.forEach(page => {
            pages.push(page === 'ellipsis' ? ellipsis : pageBtn(page));
        });
        pages.push(`<button type="button" class="page-nav${isNextDisabled ? ' disabled' : ''}" data-page="${current + 1}"${isNextDisabled ? ' disabled' : ''}>Siguiente <svg width="10" height="10" viewBox="0 0 10 10" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M7.10208 5.25H0V4.08333H7.10208L3.83542 0.816667L4.66667 0L9.33333 4.66667L4.66667 9.33333L3.83542 8.51667L7.10208 5.25Z" fill="#5A3ED9"/></svg></button>`);
        pagination.html(pages.join(''));
    }
});
