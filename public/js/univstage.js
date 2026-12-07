// UnivStage — petits comportements d'interface (sans dépendance)
(function () {
    const root = document.documentElement;

    // Thème clair / sombre (le thème initial est posé dans le <head> pour éviter le flash)
    document.querySelectorAll('[data-theme-toggle]').forEach((btn) => {
        btn.addEventListener('click', () => {
            const next = root.getAttribute('data-bs-theme') === 'dark' ? 'light' : 'dark';
            root.setAttribute('data-bs-theme', next);
            localStorage.setItem('univstage-theme', next);
        });
    });

    // Apparition douce des sections
    const reveals = document.querySelectorAll('.reveal');
    if ('IntersectionObserver' in window) {
        const io = new IntersectionObserver((entries) => {
            entries.forEach((e) => {
                if (e.isIntersecting) { e.target.classList.add('visible'); io.unobserve(e.target); }
            });
        }, { threshold: 0.12 });
        reveals.forEach((el) => io.observe(el));
    } else {
        reveals.forEach((el) => el.classList.add('visible'));
    }

    // Favoris sans rechargement
    const csrf = document.querySelector('meta[name="csrf-token"]')?.content;
    document.addEventListener('submit', async (e) => {
        const form = e.target.closest('form[data-favori]');
        if (!form) return;
        e.preventDefault();
        const btn = form.querySelector('.fav-btn');
        try {
            const res = await fetch(form.action, {
                method: 'POST',
                headers: { 'X-CSRF-TOKEN': csrf, 'Accept': 'application/json' },
            });
            if (!res.ok) throw new Error();
            const data = await res.json();
            btn.classList.toggle('active', data.favori);
            btn.title = data.titre || (data.favori ? 'Retirer des favoris' : 'Ajouter aux favoris');
            if (!data.favori && form.dataset.favori === 'remove') {
                form.closest('[data-favori-card]')?.remove();
            }
        } catch {
            form.submit();
        }
    });

    // Zone de dépôt de fichier : affiche le nom choisi
    document.querySelectorAll('.dropzone').forEach((zone) => {
        const input = zone.querySelector('input[type=file]');
        const label = zone.querySelector('[data-file-name]');
        ['dragenter', 'dragover'].forEach((ev) => zone.addEventListener(ev, () => zone.classList.add('dragover')));
        ['dragleave', 'drop'].forEach((ev) => zone.addEventListener(ev, () => zone.classList.remove('dragover')));
        input?.addEventListener('change', () => {
            if (label && input.files.length) {
                label.textContent = input.files[0].name;
                zone.classList.add('border-primary');
            }
        });
    });

    // Toasts : disparition automatique
    document.querySelectorAll('.us-toast').forEach((t) => {
        setTimeout(() => { t.style.transition = 'opacity .4s'; t.style.opacity = '0'; setTimeout(() => t.remove(), 400); }, 5000);
        t.querySelector('[data-close]')?.addEventListener('click', () => t.remove());
    });

    // Sidebar admin (mobile)
    document.querySelectorAll('[data-sidebar-toggle]').forEach((btn) => {
        btn.addEventListener('click', (e) => {
            e.stopPropagation();
            document.querySelector('.admin-sidebar')?.classList.toggle('open');
        });
    });
    document.addEventListener('click', (e) => {
        const sb = document.querySelector('.admin-sidebar.open');
        if (sb && !sb.contains(e.target)) sb.classList.remove('open');
    });

    // Boutons « envoi en cours » pour éviter les doubles soumissions
    document.querySelectorAll('form[data-loading]').forEach((form) => {
        form.addEventListener('submit', () => {
            const b = form.querySelector('[type=submit]');
            if (b) { b.disabled = true; b.insertAdjacentHTML('afterbegin', '<span class="spinner-border spinner-border-sm me-2"></span>'); }
        });
    });
})();
