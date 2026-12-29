$(document).ready(function() {
  var nav_status = false;
  var nav = $('.nav-menu-movil-partial-ac8f67');
  var sub_menu_contain = $('.nav-menu-movil-partial-ac8f67 .submenu');
  var menu = $('.nav-menu-movil-partial-ac8f67 .submenu-content');

  if($(window).width() < 991){
    $('.bar-menu').on('click', function(){
      openNav();
    });
    // Get submenu
    nav.on('click', '.get-sub-menu', function(){
      var submenu = $(this).attr('data-target');
      sub_menu_contain.addClass('active');
      getSubmenu(submenu);
    });
    $('.close-submenu').on('click', function(){
      sub_menu_contain.removeClass('active');
    });

    // Quick links (3 dots) in bottom bar
    var quick_toggle = $('.quick-links-toggle');
    var quick_menu = $('.quick-links-menu');
    function setQuickLinks(open){
      quick_toggle.toggleClass('active', open).attr('aria-expanded', open);
      quick_menu.toggleClass('d-none', !open).attr('aria-hidden', !open);
    }
    quick_toggle.on('click', function(e){
      e.stopPropagation();
      setQuickLinks(quick_menu.hasClass('d-none'));
    });
    $(document).on('click', function(e){
      if(!$(e.target).closest('.quick-links-wrapper').length){
        setQuickLinks(false);
      }
    });

    // Hide the bottom bar while a form is on screen, so it never covers the submit button
    var bottom_bar = $('.movil-overly-sub-menu');
    var forms = document.querySelectorAll('.form-new');
    if(forms.length && 'IntersectionObserver' in window){
      var visible_forms = [];
      var form_observer = new IntersectionObserver(function(entries){
        entries.forEach(function(entry){
          visible_forms = visible_forms.filter(function(form){ return form !== entry.target; });
          if(entry.isIntersecting){
            visible_forms.push(entry.target);
          }
        });
        bottom_bar.toggleClass('is-hidden', visible_forms.length > 0);
      });
      forms.forEach(function(form){
        form_observer.observe(form);
      });
    }
  }

  function openNav(){
    if(nav_status == false){
      $('.bar-menu').addClass('active');
      nav.addClass('active');
      sub_menu_contain.removeClass('active');
      nav_status = true;
    }else{
      $('.bar-menu').removeClass('active');
      nav.removeClass('active');
      nav_status = false;
    }
  }
  // Get submenu
  function getSubmenu(submenu){
    var url = _sajoURL_ + '/wp-json/nav/movil';
    $.ajax({
      url: url,
      method: 'GET',
      data: {
        menu: submenu
      }
    }).done(function(res){
      menu.html(``);
      for(var i = 0; i < res[0].sub_menu.length; i++){
        e = res[0].sub_menu;
        var li = e[i].nav;
        menu.append(`
          ${(typeof e[i].icon === 'string' && e[i].icon.trim() !== '') ? `
          <p class="label">
            ${e[i].icon}
            ${e[i].name}
          </p>
          ` : ''}
          <nav class="nav-submenu">
            <ul class="submenu-list" id="item-${i}"></ul>
          </nav>
        `);
        printItems(li, i);
      }
    })
  }
  function printItems(li, i){
    for(var a = 0; a < li.length; a++){
      var item = li[a];
      var ul = '#item-'+i;
      $(ul).append(`
        <li>
          <a href="${item.url}" target="${item.target ?? '_self'}">${item.text}</a>
        </li>
      `);
    }
  }
});