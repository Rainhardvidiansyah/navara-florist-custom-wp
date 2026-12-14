document.addEventListener('DOMContentLoaded', function () {
    var tombol = document.querySelector('.nav-toggle');
    var nav = document.getElementById('site-nav');
    if (!tombol || !nav) return;

    tombol.addEventListener('click', function () {
        var terbuka = nav.classList.toggle('is-open');
        tombol.setAttribute('aria-expanded', terbuka ? 'true' : 'false');
    });
});