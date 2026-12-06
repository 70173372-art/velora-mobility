// js/main.js - small helpers for the menu and the booking total
document.addEventListener('DOMContentLoaded', function () {

    // Mobile menu (public site)
    var navToggle = document.getElementById('navToggle');
    var mainNav = document.getElementById('mainNav');
    if (navToggle && mainNav) {
        navToggle.addEventListener('click', function () {
            var open = mainNav.classList.toggle('open');
            navToggle.setAttribute('aria-expanded', open ? 'true' : 'false');
        });
    }

    // Side menu (admin panel, phones)
    var sideToggle = document.getElementById('sidebarToggle');
    var sidebar = document.getElementById('adminSidebar');
    if (sideToggle && sidebar) {
        sideToggle.addEventListener('click', function () { sidebar.classList.toggle('open'); });
        document.addEventListener('click', function (ev) {
            if (sidebar.classList.contains('open') && !sidebar.contains(ev.target) && ev.target !== sideToggle) {
                sidebar.classList.remove('open');
            }
        });
    }

    // Booking form: show the number of days and the total price while the visitor picks dates
    var form = document.getElementById('bookingForm');
    if (form) {
        var price = parseInt(form.getAttribute('data-price'), 10);
        var start = form.querySelector('[name=start_date]');
        var end = form.querySelector('[name=end_date]');
        var out = document.getElementById('bookingTotal');

        var update = function () {
            if (!start.value || !end.value) { out.textContent = 'Choose your dates'; return; }
            var days = Math.round((new Date(end.value) - new Date(start.value)) / 86400000) + 1;
            if (isNaN(days) || days < 1) { out.textContent = 'Check your dates'; return; }
            out.textContent = 'Rs ' + (days * price).toLocaleString('en-US') + ' for ' + days + (days === 1 ? ' day' : ' days');
        };

        start.addEventListener('change', function () {
            end.min = start.value || end.min;          // return date cannot be before pickup date
            if (end.value && end.value < start.value) { end.value = start.value; }
            update();
        });
        end.addEventListener('change', update);
        update();
    }
});
