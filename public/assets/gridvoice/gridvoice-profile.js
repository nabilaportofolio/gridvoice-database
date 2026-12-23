(() => {
    const form = document.querySelector('#gv-password-form');
    if (!form || form.dataset.ready) return;
    form.dataset.ready = 'true';
    const current = document.querySelector('#gv-current-password');
    const pass = document.querySelector('#gv-new-password');
    const repeat = document.querySelector('#gv-repeat-password');
    const result = document.querySelector('#gv-password-result');
    const save = document.querySelector('#gv-password-save');
    const fields = [pass, repeat];
    const touched = new Set();
    const error = (field, message) => {
        const el = document.querySelector(field === pass ? '#gv-new-error' : '#gv-repeat-error');
        el.textContent = message;
        el.hidden = !message;
        field.setAttribute('aria-invalid', String(Boolean(message)));
    };
    function validate(force = false) {
        const long = pass.value.length >= 8 && pass.value.trim().length > 0;
        const same = repeat.value.length > 0 && pass.value === repeat.value;
        document.querySelector('#gv-check-length').classList.toggle('is-met', long);
        document.querySelector('#gv-check-match').classList.toggle('is-met', same);
        error(pass, (force || touched.has(pass)) ? (!pass.value.trim() ? 'Enter a new password.' : !long ? 'Password must contain at least 8 characters.' : '') : '');
        error(repeat, (force || touched.has(repeat)) ? (!repeat.value ? 'Repeat your new password.' : !same ? 'Passwords do not match.' : '') : '');
        return long && same;
    }
    function setVisibility(button, visible) {
        const input = document.getElementById(button.dataset.gvEye);
        input.type = visible ? 'text' : 'password';
        button.setAttribute('aria-pressed', String(visible));
        button.setAttribute('aria-label', (visible ? 'Hide ' : 'Show ') + (input === pass ? 'new password' : 'confirmation password'));
        button.querySelector('.gv-eye-slash').toggleAttribute('hidden', !visible);
    }
    document.querySelectorAll('[data-gv-eye]').forEach(button => button.addEventListener('click', () => setVisibility(button, button.getAttribute('aria-pressed') !== 'true')));
    fields.forEach(field => {
        field.addEventListener('input', () => { result.hidden = true; validate(); });
        field.addEventListener('blur', () => { touched.add(field); validate(); });
    });
    form.addEventListener('submit', event => {
        event.preventDefault();
        result.hidden = true;
        if (!validate(true)) { fields.find(field => field.getAttribute('aria-invalid') === 'true')?.focus(); return; }
        if (!current.value) {
            const el = document.querySelector('#gv-current-error');
            el.textContent = 'Enter your current password.'; el.hidden = false;
            current.focus(); return;
        }
        save.disabled = true;
        fetch((location.pathname.startsWith('/public/') ? '/public' : '') + '/profile/password', {
            method: 'PUT',
            headers: { 'Content-Type': 'application/json', 'Accept': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || '' },
            body: JSON.stringify({ current_password: current.value, password: pass.value, password_confirmation: repeat.value }),
        }).then(async res => {
            const data = await res.json().catch(() => ({}));
            if (!res.ok) throw new Error(data.errors?.current_password?.[0] || data.message || 'Gagal mengganti password.');
            form.reset(); touched.clear();
            document.querySelectorAll('[data-gv-eye]').forEach(button => setVisibility(button, false));
            validate();
            result.textContent = 'Password berhasil diganti.';
            result.hidden = false;
        }).catch(err => {
            result.textContent = err.message;
            result.hidden = false;
        }).finally(() => { save.disabled = false; });
    });

    const infoForm = document.querySelector('#gv-info-form');
    if (infoForm) {
        infoForm.addEventListener('submit', event => {
            event.preventDefault();
            const result = document.querySelector('#gv-info-result');
            const save = document.querySelector('#gv-info-save');
            save.disabled = true;
            fetch((location.pathname.startsWith('/public/') ? '/public' : '') + '/profile', {
                method: 'PUT',
                headers: { 'Content-Type': 'application/json', 'Accept': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || '' },
                body: JSON.stringify({
                    nama_lengkap: document.querySelector('#gv-info-name').value.trim() || null,
                    email: document.querySelector('#gv-info-email').value.trim() || null,
                }),
            }).then(async res => {
                const data = await res.json().catch(() => ({}));
                if (!res.ok) throw new Error(data.errors ? Object.values(data.errors)[0][0] : (data.message || 'Gagal menyimpan.'));
                result.textContent = 'Profil tersimpan. Refresh untuk melihat nama di navbar.';
                result.hidden = false;
            }).catch(err => {
                result.textContent = err.message;
                result.hidden = false;
            }).finally(() => { save.disabled = false; });
        });
    }
    save.disabled = false;
    validate();
})();

// Optional local preview; the normal authenticated multipart form saves the photo.
(() => {
    const input = document.getElementById('gv-photo-file');
    const preview = document.getElementById('gv-photo-preview');
    const image = document.getElementById('gv-photo-image');
    if (!input || !preview || !image || input.dataset.previewReady) return;
    input.dataset.previewReady = 'true';
    let objectURL = null;
    function clearPreview() {
        preview.hidden = true;
        image.removeAttribute('src');
        if (objectURL) URL.revokeObjectURL(objectURL);
        objectURL = null;
    }
    input.addEventListener('change', () => {
        clearPreview();
        input.setCustomValidity('');
        const file = input.files[0];
        if (!file) return;
        if (file.size > 2 * 1024 * 1024) {
            input.setCustomValidity('Ukuran foto maksimal 2 MB.');
            input.reportValidity();
            return;
        }
        if (!['image/jpeg', 'image/png', 'image/webp'].includes(file.type)) {
            input.setCustomValidity('Gunakan foto JPG, PNG, atau WebP.');
            input.reportValidity();
            return;
        }
        objectURL = URL.createObjectURL(file);
        image.src = objectURL;
        preview.hidden = false;
    });
    image.addEventListener('error', () => {
        clearPreview();
        input.setCustomValidity('Foto tidak dapat dibaca. Pilih foto lainnya.');
        input.reportValidity();
    });
    window.addEventListener('pagehide', clearPreview);
})();
