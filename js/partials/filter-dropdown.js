// Desplegables de filtro (Tamaño / Segmento / Zona) compartidos.
// Funciona en cualquier contenedor con el atributo data-filter-dropdown (partials/flexible/filter_blog.php, partials/blog/filter-blog.php).
// Eventos delegados en document: funciona con varias instancias en la misma página y sin importar el orden de carga.
(function ($) {
    'use strict';

    var scope = '[data-filter-dropdown]';

    // Abrir / cerrar el desplegable
    $(document).on('click', scope + ' .open-filter', function (e) {
        e.preventDefault();
        var item = $(this).closest('.filter-item');
        $(scope + ' .filter-item').not(item).removeClass('show');
        item.toggleClass('show');
    });

    // Elegir opción: la opción "noop" (título) no navega, las demás siguen su link
    $(document).on('click', scope + ' .this-option', function (e) {
        if ($(this).hasClass('this-option--noop')) {
            e.preventDefault();
        }
        $(this).closest('.filter-item').removeClass('show');
    });

    // Clic por fuera cierra todos
    $(document).on('click', function (e) {
        if (!$(e.target).closest(scope + ' .filter-item').length) {
            $(scope + ' .filter-item').removeClass('show');
        }
    });
})(jQuery);
