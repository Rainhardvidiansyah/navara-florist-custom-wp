document.addEventListener('DOMContentLoaded', function () {
    var tombol = document.querySelector('.nav-toggle');
    var nav = document.getElementById('site-nav');

    if (tombol && nav) {
        function tutupMenu(kembalikanFokus) {
            nav.classList.remove('is-open');
            tombol.setAttribute('aria-expanded', 'false');
            if (kembalikanFokus) {
                tombol.focus();
            }
        }

        tombol.addEventListener('click', function () {
            var terbuka = nav.classList.toggle('is-open');
            tombol.setAttribute('aria-expanded', terbuka ? 'true' : 'false');
        });

        document.addEventListener('keydown', function (event) {
            if (event.key === 'Escape' && nav.classList.contains('is-open')) {
                tutupMenu(true);
            }
        });
    }

    var filterButtons = document.querySelectorAll('.filter-btn[data-filter]');
    var items = document.querySelectorAll('#produk [data-category]');
    var emptyState = document.getElementById('produk-empty');

    if (filterButtons.length && items.length) {
        filterButtons.forEach(function (btn) {
            btn.addEventListener('click', function () {
                var kategori = btn.getAttribute('data-filter');
                var jumlahTampil = 0;

                filterButtons.forEach(function (other) {
                    other.setAttribute('aria-pressed', other === btn ? 'true' : 'false');
                });

                items.forEach(function (item) {
                    var cocok = kategori === 'semua' || item.getAttribute('data-category') === kategori;
                    item.hidden = !cocok;
                    if (cocok) {
                        jumlahTampil += 1;
                    }
                });

                if (emptyState) {
                    emptyState.hidden = jumlahTampil > 0;
                }
            });
        });
    }
});


document.querySelectorAll('.kategori').forEach(function (blok) {
    var track = blok.querySelector('.carousel');
    if (!track) return;
    blok.querySelectorAll('.carousel-btn').forEach(function (btn) {
        btn.addEventListener('click', function () {
            var arah = parseInt(btn.dataset.dir, 10);
            track.scrollBy({ left: arah * track.clientWidth * 0.85, behavior: 'smooth' });
        });
    });
});
