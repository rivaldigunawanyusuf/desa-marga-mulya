document.addEventListener('DOMContentLoaded', () => {
  const menuBtn = document.getElementById('admin-menu-toggle');
  const navWrap = document.getElementById('admin-sidebar-nav');

  if (menuBtn && navWrap) {
    menuBtn.addEventListener('click', () => {
      const isOpen = navWrap.classList.toggle('is-open');
      menuBtn.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
    });

    document.addEventListener('keydown', (event) => {
      if (event.key === 'Escape' && navWrap.classList.contains('is-open')) {
        navWrap.classList.remove('is-open');
        menuBtn.setAttribute('aria-expanded', 'false');
        menuBtn.focus();
      }
    });
  }

  document.querySelectorAll('[data-toggle-password]').forEach((button) => {
    button.addEventListener('click', () => {
      const targetId = button.getAttribute('data-toggle-password');
      const input = targetId ? document.getElementById(targetId) : null;
      if (!input) return;

      const isHidden = input.type === 'password';
      input.type = isHidden ? 'text' : 'password';
      button.setAttribute('aria-pressed', isHidden ? 'true' : 'false');
      button.textContent = isHidden ? 'Sembunyikan' : 'Tampilkan';
    });
  });

  const deleteDialog = document.getElementById('confirm-delete-dialog');
  const deleteTitle = document.getElementById('confirm-delete-item');
  const confirmDeleteBtn = document.getElementById('confirm-delete-submit');
  let pendingDeleteForm = null;

  if (deleteDialog && confirmDeleteBtn) {
    document.querySelectorAll('[data-delete-form]').forEach((trigger) => {
      trigger.addEventListener('click', () => {
        const form = trigger.closest('form');
        if (!form) return;

        pendingDeleteForm = form;
        if (deleteTitle) {
          deleteTitle.textContent = trigger.getAttribute('data-delete-label') || 'data ini';
        }
        deleteDialog.showModal();
      });
    });

    confirmDeleteBtn.addEventListener('click', () => {
      if (pendingDeleteForm) {
        const formToSubmit = pendingDeleteForm;
        pendingDeleteForm = null;
        deleteDialog.close();
        formToSubmit.submit();
      }
    });

    deleteDialog.addEventListener('close', () => {
      pendingDeleteForm = null;
    });

    if (!('closedBy' in HTMLDialogElement.prototype)) {
      let pressedOutside = false;
      const isOutside = (e) => {
        const r = deleteDialog.getBoundingClientRect();
        return e.clientX < r.left || e.clientX > r.right || e.clientY < r.top || e.clientY > r.bottom;
      };
      deleteDialog.addEventListener('pointerdown', (e) => {
        pressedOutside = isOutside(e);
      });
      deleteDialog.addEventListener('pointerup', (e) => {
        if (pressedOutside && isOutside(e)) {
          deleteDialog.close();
        }
      });
    }
  }

  const mediaTypeSelect = document.getElementById('media_type');
  const mediaFileInput = document.getElementById('media_file');
  const mediaHint = document.getElementById('media-file-hint');

  if (mediaTypeSelect && mediaFileInput && mediaHint) {
    const syncMediaConstraints = () => {
      if (mediaTypeSelect.value === 'video') {
        mediaFileInput.setAttribute('accept', 'video/mp4,video/webm');
        mediaHint.textContent = 'Format video yang diizinkan: MP4 atau WebM, ukuran maksimal 15 MB.';
      } else {
        mediaFileInput.setAttribute('accept', 'image/jpeg,image/png,image/webp');
        mediaHint.textContent = 'Foto otomatis dikompresi WebP ringan sebelum unggah agar hemat kuota HP (maks. 4 MB).';
      }
    };

    mediaTypeSelect.addEventListener('change', syncMediaConstraints);
    syncMediaConstraints();
  }

  // Browser-side WebP/JPEG resize compression for slow cellular uploads (Spec v2 Section 7 & 11)
  document.querySelectorAll('input[type="file"][data-compress-image]').forEach((input) => {
    input.addEventListener('change', async () => {
      const file = input.files?.[0];
      if (!file || !file.type.startsWith('image/') || typeof createImageBitmap !== 'function') return;

      try {
        const bitmap = await createImageBitmap(file);
        const maxWidth = 1600;
        const scale = bitmap.width > maxWidth ? maxWidth / bitmap.width : 1;
        const width = Math.round(bitmap.width * scale);
        const height = Math.round(bitmap.height * scale);

        const canvas = document.createElement('canvas');
        canvas.width = width;
        canvas.height = height;
        const ctx = canvas.getContext('2d');
        if (!ctx) return;
        ctx.drawImage(bitmap, 0, 0, width, height);

        const blob = await new Promise((resolve) => canvas.toBlob(resolve, 'image/webp', 0.82));
        if (!blob || blob.size >= file.size) return;

        const baseName = file.name.replace(/\.[^.]+$/, '');
        const compressed = new File([blob], `${baseName}.webp`, { type: 'image/webp' });
        const dt = new DataTransfer();
        dt.items.add(compressed);
        input.files = dt.files;
      } catch {
        // Biarkan file asli apa adanya bila browser tidak mendukung canvas WebP
      }
    });
  });

  // Live SEO character counters
  document.querySelectorAll('[data-char-count]').forEach((field) => {
    const maxRecommended = Number(field.getAttribute('data-char-count')) || 60;
    const counter = document.createElement('span');
    counter.className = 'field-hint';
    counter.style.display = 'block';
    field.insertAdjacentElement('afterend', counter);

    const updateCounter = () => {
      const len = (field.value || '').length;
      counter.textContent = `Panjang saat ini: ${len} / disarankan maks. ${maxRecommended} karakter.`;
      counter.style.color = len > maxRecommended ? 'var(--status-err-fg)' : 'var(--ink-muted)';
    };
    field.addEventListener('input', updateCounter);
    updateCounter();
  });

  // Copy helper for Admin WA summary
  document.querySelectorAll('[data-copy-target]').forEach((btn) => {
    btn.addEventListener('click', async () => {
      const targetId = btn.getAttribute('data-copy-target');
      const el = targetId ? document.getElementById(targetId) : null;
      const statusEl = document.getElementById('admin-copy-status');
      if (!el) return;
      try {
        await navigator.clipboard.writeText(el.value || '');
        if (statusEl) statusEl.textContent = 'Rangkuman Kabar Tani disalin. Siap ditempel ke grup WhatsApp.';
      } catch {
        el.select?.();
        if (statusEl) statusEl.textContent = 'Salin teks secara manual dari kotak di atas.';
      }
    });
  });

  // Sahabat Mulya Operator Writing Assistant + Speech Dictation
  const draftBtn = document.getElementById('ai-generate-draft-btn');
  const rawNotesEl = document.getElementById('ai-raw-notes');
  const draftStatus = document.getElementById('ai-draft-status');
  const voiceBtn = document.getElementById('voice-dictate-btn');
  const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';

  if (voiceBtn && rawNotesEl) {
    const SpeechRec = window.SpeechRecognition || window.webkitSpeechRecognition;
    if (!SpeechRec) {
      voiceBtn.textContent = 'Browser ini belum mendukung dikte suara';
      voiceBtn.disabled = true;
    } else {
      const rec = new SpeechRec();
      rec.lang = 'id-ID';
      rec.interimResults = false;
      voiceBtn.addEventListener('click', () => {
        voiceBtn.textContent = 'Mendengarkan...';
        rec.start();
      });
      rec.addEventListener('result', (event) => {
        const transcript = event.results?.[0]?.[0]?.transcript || '';
        rawNotesEl.value = (rawNotesEl.value ? `${rawNotesEl.value} ` : '') + transcript;
        voiceBtn.textContent = 'Dikte Suara (ID)';
      });
      rec.addEventListener('error', () => {
        voiceBtn.textContent = 'Dikte Suara (ID)';
      });
    }
  }

  if (draftBtn && rawNotesEl) {
    draftBtn.addEventListener('click', async () => {
      const notes = rawNotesEl.value.trim();
      if (notes.length < 8) {
        if (draftStatus) draftStatus.textContent = 'Tuliskan minimal 8 karakter catatan terlebih dahulu.';
        rawNotesEl.focus();
        return;
      }

      draftBtn.disabled = true;
      if (draftStatus) draftStatus.textContent = 'Sedang membuat draf...';

      const endpoint = draftBtn.getAttribute('data-endpoint') || '/admin/informasi/bantu-tulis';
      const categoryEl = document.getElementById('category');

      try {
        const res = await fetch(endpoint, {
          method: 'POST',
          headers: {
            'Content-Type': 'application/json',
            Accept: 'application/json',
            'X-CSRF-TOKEN': csrfToken,
          },
          body: JSON.stringify({
            notes,
            category: categoryEl ? categoryEl.value : 'berita',
          }),
        });
        const data = await res.json();
        const d = data.draft || {};
        const setVal = (id, val) => {
          const f = document.getElementById(id);
          if (f && val) {
            f.value = val;
            f.dispatchEvent(new Event('input'));
          }
        };
        setVal('title', d.title);
        setVal('excerpt', d.excerpt);
        setVal('content', d.content);
        setVal('meta_title', d.meta_title);
        setVal('meta_description', d.meta_description);
        setVal('image_alt', d.image_alt);
        setVal('wa_share_text', d.wa_share_text);

        if (draftStatus) draftStatus.textContent = 'Draf sudah masuk ke formulir. Silakan baca ulang sebelum diterbitkan.';
      } catch {
        if (draftStatus) draftStatus.textContent = 'Gagal menyusun draf otomatis. Anda tetap dapat mengisi formulir manual.';
      } finally {
        draftBtn.disabled = false;
      }
    });
  }

  document.querySelectorAll('form[data-prevent-double-submit]').forEach((form) => {
    form.addEventListener('submit', () => {
      const submitBtn = form.querySelector('button[type="submit"]');
      if (submitBtn && !submitBtn.disabled) {
        submitBtn.dataset.originalText = submitBtn.textContent || '';
        submitBtn.textContent = submitBtn.getAttribute('data-loading-text') || 'Memproses...';
        submitBtn.disabled = true;
      }
    });
  });
});
