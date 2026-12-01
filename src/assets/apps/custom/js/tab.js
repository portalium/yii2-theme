$(function () {
    var hash = window.location.hash;
    if (hash) {
        $('.nav-tabs a[href="' + hash + '"]').tab("show");
    }
});

$(document).ready(function () {
    $('#sidebar-collapse-desktop, #sidebar-collapse-mobile').on('click', function () {
        // phones: the menu is a drawer over the page; wider screens: collapse to icons
        if (window.innerWidth <= 768) {
            $('#sidebar').toggleClass('drawer-open');
            return;
        }
        $('#sidebar').toggleClass('active');
        $('#main').toggleClass('active');
    });
});

$(document).ready(function () {
    $( 'ul[ direction=' + 'vertical' + ']' ).addClass( 'vertical-view' );
    $( 'ul[ direction=' + 'horizontal' + ']' ).addClass( 'horizontal-view' );    
});