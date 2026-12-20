/* My Diary: small helpers that make the pages feel like an app. No build step needed. */

if ('serviceWorker' in navigator) {
    window.addEventListener('load', () => {
        navigator.serviceWorker.register('/sw.js').catch((error) => console.error('Service worker registration failed:', error));
    });
}

/* ---------- Install the app ---------- */
let installPrompt;
const installButtons = document.querySelectorAll('.install-button');
const installPanels = document.querySelectorAll('[data-install-panel]');
const isIos = /iPad|iPhone|iPod/.test(navigator.userAgent) || (navigator.platform === 'MacIntel' && navigator.maxTouchPoints > 1);
const isInstalled = window.matchMedia('(display-mode: standalone)').matches || navigator.standalone === true;

if (!isInstalled) {
    installPanels.forEach((panel) => {
        panel.hidden = false;
        panel.querySelector('.install-button').hidden = isIos;
        panel.querySelector('[data-ios-install-help]').hidden = !isIos;
    });
}

window.addEventListener('beforeinstallprompt', (event) => {
    event.preventDefault();
    installPrompt = event;
});

window.addEventListener('appinstalled', () => installPanels.forEach((panel) => { panel.hidden = true; }));

installButtons.forEach((button) => button.addEventListener('click', async () => {
    if (!installPrompt) {
        button.closest('[data-install-panel]')?.querySelector('[data-browser-install-help]')?.removeAttribute('hidden');
        return;
    }
    const prompt = installPrompt;
    installPrompt = null;
    prompt.prompt();
    await prompt.userChoice;
}));

/* ---------- Confirm before deleting ---------- */
document.querySelectorAll('form[data-confirm]').forEach((form) => {
    form.addEventListener('submit', (event) => {
        if (!window.confirm(form.dataset.confirm)) event.preventDefault();
    });
});

/* ---------- Confetti ---------- */
function celebrate() {
    if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;
    const colors = ['#f5b800', '#ff5d8f', '#6c5ce7', '#00b894', '#0a84ff', '#ff7a45'];
    const layer = document.createElement('div');
    layer.className = 'confetti';
    for (let i = 0; i < 120; i++) {
        const piece = document.createElement('i');
        piece.style.left = `${Math.random() * 100}%`;
        piece.style.background = colors[i % colors.length];
        piece.style.animationDuration = `${2 + Math.random() * 2.5}s`;
        piece.style.animationDelay = `${Math.random() * 0.6}s`;
        piece.style.transform = `rotate(${Math.random() * 360}deg)`;
        layer.appendChild(piece);
    }
    document.body.appendChild(layer);
    window.setTimeout(() => layer.remove(), 5500);
}

if (document.body.hasAttribute('data-celebrate')) celebrate();

/* ---------- Photo lightbox ---------- */
document.querySelectorAll('[data-lightbox]').forEach((link) => {
    link.addEventListener('click', (event) => {
        event.preventDefault();
        const overlay = document.createElement('div');
        overlay.className = 'lightbox';
        overlay.innerHTML = `<img src="${link.href}" alt="">`;
        overlay.addEventListener('click', () => overlay.remove());
        document.addEventListener('keydown', function close(keyEvent) {
            if (keyEvent.key === 'Escape') { overlay.remove(); document.removeEventListener('keydown', close); }
        });
        document.body.appendChild(overlay);
    });
});

/* ---------- The note editor ---------- */
const form = document.querySelector('form[data-autosave]');

if (form) {
    const saveState = document.querySelector('[data-save-state]');
    const csrf = document.querySelector('meta[name="csrf-token"]').content;
    let saveTimer;
    let saving = false;
    let pendingSave = false;
    let dirty = false;

    const setState = (text, className = '') => {
        if (!saveState) return;
        saveState.textContent = text;
        saveState.className = `save-state ${className}`;
    };

    const hasContent = () => {
        const data = new FormData(form);
        return ['title', 'body', 'place', 'promised_to'].some((name) => (data.get(name) || '').trim() !== '')
            || [...form.querySelectorAll('.check-item input[type=text]')].some((input) => input.value.trim() !== '');
    };

    // Saves in the background so nothing is ever lost. Photos are uploaded separately.
    async function save() {
        if (saving) { pendingSave = true; return; }
        if (!dirty || !hasContent()) return;

        saving = true;
        dirty = false;
        setState('Saving…', 'saving');

        const data = new FormData(form);
        data.delete('photos[]');

        try {
            const response = await fetch(form.action, {
                method: 'POST',
                body: data,
                headers: { Accept: 'application/json', 'X-CSRF-TOKEN': csrf, 'X-Requested-With': 'XMLHttpRequest' },
                credentials: 'same-origin',
            });

            if (!response.ok) throw new Error(`Save failed with status ${response.status}`);

            const result = await response.json();

            // The first save of a new note turns the page into that note's edit page.
            if (!form.querySelector('input[name="_method"]')) {
                form.action = result.update_url;
                form.insertAdjacentHTML('afterbegin', '<input type="hidden" name="_method" value="PUT">');
                window.history.replaceState({}, '', result.edit_url);
            }

            setState(`Saved ${result.saved_at}`);
            if (result.just_completed) celebrate();
        } catch (error) {
            console.error(error);
            dirty = true;
            setState('Not saved – check your connection', 'error');
        } finally {
            saving = false;
            if (pendingSave) { pendingSave = false; save(); }
        }
    }

    const queueSave = (delay = 1200) => {
        dirty = true;
        setState('Editing…');
        window.clearTimeout(saveTimer);
        saveTimer = window.setTimeout(save, delay);
    };

    form.addEventListener('input', (event) => {
        if (event.target.matches('[data-photo-input]')) return;
        queueSave();
    });

    form.addEventListener('change', (event) => {
        if (event.target.matches('[data-photo-input], [data-submit-on-change]')) return;
        if (event.target.matches('input[type=checkbox], input[type=radio], select, input[type=date]')) queueSave(200);
    });

    // The pin button sits in the toolbar, outside the form.
    document.querySelectorAll('input[form="note-form"]').forEach((input) => input.addEventListener('change', () => queueSave(200)));

    // Leaving the page while a save is waiting: send it quietly as the page closes.
    window.addEventListener('pagehide', () => {
        if (!dirty || !hasContent() || form.dataset.submitting) return;
        const data = new FormData(form);
        data.delete('photos[]');
        navigator.sendBeacon(form.action, data);
        dirty = false;
    });
    form.addEventListener('submit', () => { form.dataset.submitting = '1'; });

    // Changing the type of entry reloads it with the right fields.
    form.querySelector('[data-submit-on-change]')?.addEventListener('change', () => {
        form.dataset.submitting = '1';
        form.submit();
    });

    // Tap a chosen mood again to clear it.
    form.querySelectorAll('.mood input').forEach((radio) => {
        radio.addEventListener('click', () => {
            if (radio.dataset.wasChecked === '1') {
                radio.checked = false;
                radio.dataset.wasChecked = '0';
                queueSave(200);
            } else {
                form.querySelectorAll('.mood input').forEach((other) => { other.dataset.wasChecked = '0'; });
                radio.dataset.wasChecked = '1';
            }
        });
        if (radio.checked) radio.dataset.wasChecked = '1';
    });

    // The writing area grows with the text, like a page.
    form.querySelectorAll('[data-autogrow]').forEach((textarea) => {
        const grow = () => { textarea.style.height = 'auto'; textarea.style.height = `${textarea.scrollHeight}px`; };
        textarea.addEventListener('input', grow);
        grow();
    });

    // Goal progress slider label.
    const range = form.querySelector('[data-progress-range]');
    range?.addEventListener('input', () => {
        form.querySelector('[data-progress-value]').textContent = `${range.value}%`;
    });

    /* Checklists */
    const checklist = form.querySelector('[data-checklist]');
    const template = document.getElementById('check-item-template');

    const addItem = (after = null) => {
        const index = Number(checklist.dataset.nextIndex);
        checklist.dataset.nextIndex = String(index + 1);
        const wrapper = document.createElement('ul');
        wrapper.innerHTML = template.innerHTML.replaceAll('__i__', index);
        const item = wrapper.firstElementChild;
        if (after) after.after(item); else checklist.appendChild(item);
        item.querySelector('input[type=text]').focus();
        return item;
    };

    if (checklist && template) {
        form.querySelector('[data-add-item]').addEventListener('click', () => addItem());

        checklist.addEventListener('click', (event) => {
            if (!event.target.matches('[data-remove-item]')) return;
            event.target.closest('.check-item').remove();
            queueSave(300);
        });

        // Enter adds a new item below; Backspace on an empty item removes it.
        checklist.addEventListener('keydown', (event) => {
            if (!event.target.matches('input[type=text]')) return;
            const item = event.target.closest('.check-item');
            if (event.key === 'Enter') {
                event.preventDefault();
                addItem(item);
            } else if (event.key === 'Backspace' && event.target.value === '' && checklist.children.length > 1) {
                event.preventDefault();
                const previous = item.previousElementSibling?.querySelector('input[type=text]');
                item.remove();
                previous?.focus();
                queueSave(300);
            }
        });

        if (checklist.children.length === 0) {
            addItem();
            if (form.querySelector('.title-input').value === '') form.querySelector('.title-input').focus();
        }
    }

    /* Photos: shrink big phone pictures before uploading, then upload straight away. */
    const photoInput = form.querySelector('[data-photo-input]');

    const shrink = (file, maxSide = 1800) => new Promise((resolve) => {
        if (!file.type.startsWith('image/') || file.type === 'image/gif') { resolve(file); return; }
        const url = URL.createObjectURL(file);
        const image = new Image();
        image.onload = () => {
            URL.revokeObjectURL(url);
            const scale = Math.min(1, maxSide / Math.max(image.width, image.height));
            if (scale === 1 && file.size < 1.5 * 1024 * 1024) { resolve(file); return; }
            const canvas = document.createElement('canvas');
            canvas.width = Math.round(image.width * scale);
            canvas.height = Math.round(image.height * scale);
            canvas.getContext('2d').drawImage(image, 0, 0, canvas.width, canvas.height);
            canvas.toBlob((blob) => {
                resolve(blob ? new File([blob], file.name.replace(/\.\w+$/, '') + '.jpg', { type: 'image/jpeg' }) : file);
            }, 'image/jpeg', 0.85);
        };
        image.onerror = () => { URL.revokeObjectURL(url); resolve(file); };
        image.src = url;
    });

    photoInput?.addEventListener('change', async () => {
        if (!photoInput.files.length) return;
        const label = photoInput.closest('.photo-add');
        label.classList.add('uploading');
        label.querySelector('span').textContent = '⏳ Adding photos…';

        try {
            const files = await Promise.all([...photoInput.files].map((file) => shrink(file)));
            const transfer = new DataTransfer();
            files.forEach((file) => transfer.items.add(file));
            photoInput.files = transfer.files;
        } catch (error) {
            console.error('Could not shrink photos, uploading the originals:', error);
        }

        form.dataset.submitting = '1';
        form.submit();
    });
}

/* ---------- Sign-up: preview the chosen theme straight away ---------- */
document.querySelectorAll('.gender-picker input[name="gender"]').forEach((radio) => {
    const apply = () => {
        if (!radio.checked) return;
        document.body.classList.remove('theme-female', 'theme-male');
        document.body.classList.add(`theme-${radio.value}`);
        document.querySelector('meta[name="theme-color"]')?.setAttribute('content', radio.value === 'female' ? '#e84a7f' : '#1d4ed8');
    };
    radio.addEventListener('change', apply);
    apply();
});

/* ---------- Pick an emoji for a folder by tapping the box ---------- */
document.querySelectorAll('[data-emoji-input]').forEach((input) => {
    input.addEventListener('focus', () => input.select());
});
