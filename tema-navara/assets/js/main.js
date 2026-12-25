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


(function () {
    var overlay, pemicu;

    function tutup() {
        if (!overlay) return;
        overlay.classList.remove('is-open');
        document.body.classList.remove('no-scroll');
        if (pemicu) pemicu.focus();
    }

    function buka(src, alt) {
        if (!overlay) {
            overlay = document.createElement('div');
            overlay.className = 'lightbox';
            overlay.setAttribute('role', 'dialog');
            overlay.setAttribute('aria-modal', 'true');
            overlay.setAttribute('aria-label', 'Testimoni pelanggan');
            overlay.innerHTML = '<button type="button" class="lightbox-close" aria-label="Tutup">&times;</button><img alt="">';
            document.body.appendChild(overlay);

            overlay.addEventListener('click', function (e) {
                if (e.target.tagName !== 'IMG') tutup();
            });
            document.addEventListener('keydown', function (e) {
                if (e.key === 'Escape') tutup();
            });
        }
        var img = overlay.querySelector('img');
        img.src = src;
        img.alt = alt || '';
        overlay.scrollTop = 0;
        overlay.classList.add('is-open');
        document.body.classList.add('no-scroll');
        overlay.querySelector('.lightbox-close').focus();
    }

    document.addEventListener('click', function (e) {
        var tombol = e.target.closest('.testi-shot');
        if (!tombol) return;
        pemicu = tombol;
        var gambar = tombol.querySelector('img');
        buka(tombol.dataset.full, gambar ? gambar.alt : '');
    });
})();


(function () {
    var daftar = document.querySelectorAll('.nav-list .menu-item-has-children');
    if (!daftar.length) return;

    daftar.forEach(function (li) {
        var link = li.querySelector(':scope > a');
        if (!link) return;

        var btn = document.createElement('button');
        btn.type = 'button';
        btn.className = 'sub-toggle';
        btn.setAttribute('aria-expanded', 'false');
        btn.setAttribute('aria-label', 'Buka pilihan ' + link.textContent.trim());
        link.after(btn);

        btn.addEventListener('click', function (e) {
            e.stopPropagation();
            var terbuka = li.classList.toggle('is-open');
            btn.setAttribute('aria-expanded', terbuka ? 'true' : 'false');
        });
    });

    // Ketuk di luar menu: tutup submenu
    document.addEventListener('click', function (e) {
        document.querySelectorAll('.nav-list .is-open').forEach(function (li) {
            if (!li.contains(e.target)) {
                li.classList.remove('is-open');
                var b = li.querySelector('.sub-toggle');
                if (b) b.setAttribute('aria-expanded', 'false');
            }
        });
    });
})();



(function () {
    var root = document.documentElement;
    if (!document.body.classList.contains('home')) return;

    var bagian = document.querySelectorAll('main > section:not(.hero)');
    if (!bagian.length) return;

    var kurangiGerak = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    if (!('IntersectionObserver' in window) || kurangiGerak) {
        bagian.forEach(function (s) { s.classList.add('is-visible'); });
        root.classList.add('reveal-ready');
        return;
    }

    var pengamat = new IntersectionObserver(function (daftar) {
        daftar.forEach(function (d) {
            if (d.isIntersecting) {
                d.target.classList.add('is-visible');
                pengamat.unobserve(d.target);
            }
        });
    }, { rootMargin: '0px 0px -10% 0px', threshold: 0 });

    bagian.forEach(function (s) { pengamat.observe(s); });
    root.classList.add('reveal-ready');
})();