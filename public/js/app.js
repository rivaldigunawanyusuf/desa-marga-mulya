document.addEventListener('DOMContentLoaded', () => {
  const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  const saveData = Boolean(navigator.connection && navigator.connection.saveData);

  // Toggle between 2.5D village illustration and real November 2026 field photo in Hero
  const heroToggleBtn = document.getElementById('hero-view-toggle');
  const heroVisualImg = document.getElementById('hero-visual-img');
  const heroCaptionText = document.getElementById('hero-caption-text');
  if (heroToggleBtn && heroVisualImg) {
    heroToggleBtn.addEventListener('click', () => {
      const showingPhoto = heroToggleBtn.getAttribute('aria-pressed') === 'true';
      const nextMode = showingPhoto ? 'illus' : 'photo';
      const nextSrc = heroVisualImg.getAttribute(`data-${nextMode}-src`);
      const nextSrcset = heroVisualImg.getAttribute(`data-${nextMode}-srcset`) || '';
      const nextAlt = heroVisualImg.getAttribute(`data-${nextMode}-alt`) || heroVisualImg.alt;
      const nextCaption = heroVisualImg.getAttribute(`data-${nextMode}-caption`) || '';

      if (nextSrc) {
        heroVisualImg.setAttribute('src', nextSrc);
      }
      if (nextSrcset) {
        heroVisualImg.setAttribute('srcset', nextSrcset);
      } else {
        heroVisualImg.removeAttribute('srcset');
      }
      heroVisualImg.setAttribute('alt', nextAlt);
      if (heroCaptionText && nextCaption) {
        heroCaptionText.textContent = nextCaption;
      }

      heroToggleBtn.setAttribute('aria-pressed', showingPhoto ? 'false' : 'true');
      heroToggleBtn.textContent = showingPhoto ? 'Lihat Foto Sawah Asli' : 'Lihat Ilustrasi Desa';
    });
  }

  // Lazy load ambient video only on explicit user click so mobile avoids downloading megabytes upfront.
  const ambientVideo = document.getElementById('hero-ambient-video');
  const ambientToggleBtn = document.getElementById('hero-ambient-toggle');
  if (ambientVideo && ambientToggleBtn) {
    const ensureAmbientSrc = () => {
      if (!ambientVideo.getAttribute('src')) {
        const src = ambientVideo.getAttribute('data-video-src');
        if (src) ambientVideo.setAttribute('src', src);
      }
    };

    ambientToggleBtn.addEventListener('click', () => {
      ensureAmbientSrc();
      if (ambientVideo.paused) {
        ambientVideo.play().catch(() => {});
        ambientToggleBtn.textContent = 'Hentikan Video';
      } else {
        ambientVideo.pause();
        ambientToggleBtn.textContent = 'Putar Video Singkat';
      }
    });
  }

  // Interactive Sticky Specimen Index (BUMDes hover/focus preview reveal)
  const previewImg = document.getElementById('bumdes-preview-img');
  const previewPlaceholder = document.getElementById('bumdes-preview-placeholder');
  const previewMeta = document.getElementById('bumdes-preview-meta');
  const stageFrame = previewImg ? previewImg.closest('.stage-frame') : null;
  const bumdesRows = Array.from(document.querySelectorAll('.bumdes-row[data-preview-img]'));

  if ((previewImg || previewPlaceholder) && bumdesRows.length > 0) {
    const activateRow = (row) => {
      const nextSrc = row.getAttribute('data-preview-img') || '';
      const nextAlt = row.getAttribute('data-preview-alt') || '';
      const nextMeta = row.getAttribute('data-preview-meta') || '';

      bumdesRows.forEach((r) => r.classList.toggle('is-active', r === row));

      if (!nextSrc) {
        if (previewImg) previewImg.hidden = true;
        if (previewPlaceholder) previewPlaceholder.hidden = false;
      } else if (previewImg) {
        if (previewPlaceholder) previewPlaceholder.hidden = true;
        previewImg.hidden = false;
        if (previewImg.getAttribute('src') !== nextSrc) {
          if (stageFrame && !reducedMotion) {
            stageFrame.classList.add('is-swapping');
            window.setTimeout(() => {
              previewImg.setAttribute('src', nextSrc);
              previewImg.setAttribute('alt', nextAlt);
              stageFrame.classList.remove('is-swapping');
            }, 120);
          } else {
            previewImg.setAttribute('src', nextSrc);
            previewImg.setAttribute('alt', nextAlt);
          }
        }
      }

      if (previewMeta) {
        previewMeta.textContent = nextMeta;
      }
    };

    bumdesRows.forEach((row) => {
      row.addEventListener('mouseenter', () => activateRow(row));
      row.addEventListener('focusin', () => activateRow(row));
    });
  }

  // Lazy hover preview on desktop only when Save-Data is off
  if (!reducedMotion && !saveData && window.matchMedia('(hover: hover)').matches) {
    document.querySelectorAll('[data-gallery-card]').forEach((tile) => {
      const vid = tile.querySelector('video[data-video-src]');
      if (!vid) return;
      tile.addEventListener('pointerenter', (e) => {
        if (e.pointerType !== 'touch') {
          if (!vid.getAttribute('src')) {
            const lazySrc = vid.getAttribute('data-video-src');
            if (lazySrc) vid.setAttribute('src', lazySrc);
          }
          vid.play().catch(() => {});
        }
      });
      tile.addEventListener('pointerleave', () => {
        vid.pause();
      });
    });
  }

  // Mobile navigation curtain toggle
  const menuBtn = document.getElementById('public-menu-toggle');
  const menuCloseBtn = document.getElementById('public-menu-close');
  const navPanel = document.getElementById('public-nav-panel');

  if (menuBtn && navPanel) {
    const closeMenu = (returnFocus = false) => {
      if (!navPanel.classList.contains('is-open')) return;
      navPanel.classList.remove('is-open');
      menuBtn.setAttribute('aria-expanded', 'false');
      if (returnFocus) menuBtn.focus();
    };

    menuBtn.addEventListener('click', () => {
      const open = navPanel.classList.toggle('is-open');
      menuBtn.setAttribute('aria-expanded', open ? 'true' : 'false');
      if (open && menuCloseBtn) {
        menuCloseBtn.focus();
      }
    });

    if (menuCloseBtn) {
      menuCloseBtn.addEventListener('click', () => closeMenu(true));
    }

    document.addEventListener('keydown', (event) => {
      if (event.key === 'Escape') {
        closeMenu(true);
      }
    });
  }

  // Light-dismiss fallback for native <dialog> on Safari without closedby="any"
  const attachLightDismissFallback = (dialogEl) => {
    if (!dialogEl || 'closedBy' in HTMLDialogElement.prototype) return;
    let pressedOutside = false;
    const outside = (e) => {
      const r = dialogEl.getBoundingClientRect();
      return e.clientX < r.left || e.clientX > r.right || e.clientY < r.top || e.clientY > r.bottom;
    };
    dialogEl.addEventListener('pointerdown', (e) => {
      pressedOutside = outside(e);
    });
    dialogEl.addEventListener('pointerup', (e) => {
      if (pressedOutside && outside(e)) {
        dialogEl.close();
      }
    });
  };

  // Hero video modal dialog (loads video only when opened)
  const heroVideoDialog = document.getElementById('hero-video-dialog');
  const heroVideoOpenBtn = document.getElementById('open-hero-video');
  const heroVideoPlayer = document.getElementById('hero-video-player');

  if (heroVideoDialog && heroVideoOpenBtn) {
    attachLightDismissFallback(heroVideoDialog);
    heroVideoOpenBtn.addEventListener('click', () => {
      if (heroVideoPlayer && !heroVideoPlayer.getAttribute('src')) {
        const videoUrl = heroVideoPlayer.getAttribute('data-video-src');
        if (videoUrl) heroVideoPlayer.setAttribute('src', videoUrl);
      }
      heroVideoDialog.showModal();
    });
    heroVideoDialog.addEventListener('close', () => {
      if (heroVideoPlayer && typeof heroVideoPlayer.pause === 'function') {
        heroVideoPlayer.pause();
      }
    });
  }

  // Gallery Lightbox (<dialog>) with photo & video support + keyboard prev/next
  const lightbox = document.getElementById('gallery-lightbox');
  const lightboxTitle = document.getElementById('lightbox-title');
  const lightboxDesc = document.getElementById('lightbox-desc');
  const lightboxStage = document.getElementById('lightbox-stage');
  const lightboxPrev = document.getElementById('lightbox-prev');
  const lightboxNext = document.getElementById('lightbox-next');

  const getVisibleGalleryTriggers = () =>
    Array.from(document.querySelectorAll('[data-gallery-item]')).filter((el) => {
      const tile = el.closest('[data-gallery-card]');
      return !tile || !tile.hidden;
    });

  let activeLightboxIndex = -1;

  const stopStageMedia = () => {
    if (!lightboxStage) return;
    const vid = lightboxStage.querySelector('video');
    if (vid) vid.pause();
    lightboxStage.innerHTML = '';
  };

  const renderLightboxItem = (index) => {
    const triggers = getVisibleGalleryTriggers();
    if (!triggers.length || !lightbox || !lightboxStage) return;

    activeLightboxIndex = ((index % triggers.length) + triggers.length) % triggers.length;
    const item = triggers[activeLightboxIndex];
    const type = item.getAttribute('data-media-type');
    const src = item.getAttribute('data-media-src') || '';
    const poster = item.getAttribute('data-media-poster') || '';
    const title = item.getAttribute('data-media-title') || 'Dokumentasi Desa';
    const desc = item.getAttribute('data-media-desc') || '';

    stopStageMedia();

    if (lightboxTitle) lightboxTitle.textContent = title;
    if (lightboxDesc) lightboxDesc.textContent = desc;

    if (type === 'video') {
      const video = document.createElement('video');
      video.src = src;
      if (poster) video.poster = poster;
      video.controls = true;
      video.playsInline = true;
      video.setAttribute('aria-label', title);
      lightboxStage.appendChild(video);
    } else {
      const img = document.createElement('img');
      img.src = src;
      img.alt = title;
      lightboxStage.appendChild(img);
    }

    if (lightboxPrev && lightboxNext) {
      const multiple = triggers.length > 1;
      lightboxPrev.hidden = !multiple;
      lightboxNext.hidden = !multiple;
      lightboxPrev.disabled = activeLightboxIndex === 0;
      lightboxNext.disabled = activeLightboxIndex === triggers.length - 1;
    }
  };

  if (lightbox) {
    attachLightDismissFallback(lightbox);

    document.querySelectorAll('[data-gallery-item]').forEach((trigger) => {
      trigger.addEventListener('click', () => {
        const visible = getVisibleGalleryTriggers();
        const idx = visible.indexOf(trigger);
        renderLightboxItem(idx >= 0 ? idx : 0);
        lightbox.showModal();
      });
    });

    if (lightboxPrev) {
      lightboxPrev.addEventListener('click', () => {
        if (activeLightboxIndex > 0) renderLightboxItem(activeLightboxIndex - 1);
      });
    }
    if (lightboxNext) {
      lightboxNext.addEventListener('click', () => {
        const visible = getVisibleGalleryTriggers();
        if (activeLightboxIndex < visible.length - 1) renderLightboxItem(activeLightboxIndex + 1);
      });
    }

    lightbox.addEventListener('keydown', (event) => {
      if (event.key === 'ArrowLeft' && activeLightboxIndex > 0) {
        event.preventDefault();
        renderLightboxItem(activeLightboxIndex - 1);
      } else if (event.key === 'ArrowRight') {
        const visible = getVisibleGalleryTriggers();
        if (activeLightboxIndex < visible.length - 1) {
          event.preventDefault();
          renderLightboxItem(activeLightboxIndex + 1);
        }
      }
    });

    lightbox.addEventListener('close', () => stopStageMedia());
  }

  // Instant client-side filtering for Potensi (/potensi)
  const productGrid = document.getElementById('potensi-grid');
  if (productGrid) {
    const productCards = Array.from(productGrid.querySelectorAll('[data-product-card]'));
    const productEmpty = document.getElementById('potensi-empty');
    const statusLive = document.getElementById('potensi-filter-status');
    let currentCategory = '';
    let currentStatus = '';

    const applyProductFilter = () => {
      let visibleCount = 0;
      productCards.forEach((card) => {
        const cat = card.getAttribute('data-category');
        const st = card.getAttribute('data-status');
        const match = (!currentCategory || cat === currentCategory) && (!currentStatus || st === currentStatus);
        card.hidden = !match;
        if (match) visibleCount++;
      });

      if (productEmpty) productEmpty.hidden = visibleCount > 0;
      if (statusLive) statusLive.textContent = `Menampilkan ${visibleCount} potensi lokal dan UMKM warga.`;
    };

    document.querySelectorAll('[data-filter-product-cat]').forEach((btn) => {
      btn.addEventListener('click', (e) => {
        e.preventDefault();
        currentCategory = btn.getAttribute('data-filter-product-cat') || '';
        document.querySelectorAll('[data-filter-product-cat]').forEach((b) => {
          b.classList.toggle('is-active', b === btn);
          b.setAttribute('aria-pressed', b === btn ? 'true' : 'false');
        });
        applyProductFilter();
      });
    });

    const statusSelect = document.getElementById('filter-product-status');
    if (statusSelect) {
      statusSelect.addEventListener('change', () => {
        currentStatus = statusSelect.value;
        applyProductFilter();
      });
    }

    const resetPotensiBtn = document.getElementById('reset-potensi-filter');
    if (resetPotensiBtn) {
      resetPotensiBtn.addEventListener('click', () => {
        currentCategory = '';
        currentStatus = '';
        if (statusSelect) statusSelect.value = '';
        document.querySelectorAll('[data-filter-product-cat]').forEach((b, idx) => {
          const isAll = idx === 0;
          b.classList.toggle('is-active', isAll);
          b.setAttribute('aria-pressed', isAll ? 'true' : 'false');
        });
        applyProductFilter();
      });
    }
  }

  // Dynamic WhatsApp Qty Updater when verified WA links are enabled
  document.querySelectorAll('[data-qty-input]').forEach((input) => {
    const card = input.closest('[data-product-card]');
    const waLink = card ? card.querySelector('[data-wa-order-link]') : null;
    if (!waLink) return;

    const baseNumber = waLink.getAttribute('data-wa-number') || '';
    const productName = waLink.getAttribute('data-product-name') || '';
    const sellerName = waLink.getAttribute('data-seller-name') || '';
    const unit = waLink.getAttribute('data-unit') || 'kg';

    input.addEventListener('input', () => {
      const qty = input.value.trim();
      const qtyPart = qty !== '' && Number(qty) > 0 ? ` sebanyak ${qty} ${unit}` : '';
      const text = `Halo ${sellerName}, saya mau tanya stok dan cara pesan ${productName}${qtyPart} di website Desa Marga Mulya.`;
      waLink.href = `https://wa.me/${baseNumber}?text=${encodeURIComponent(text)}`;
    });
  });

  // Pre-fill Buyer Inquiry form when clicking "Ajukan Permintaan Pembelian" on /bumdes
  const inquiryProductSelect = document.getElementById('product_id');
  const inquiryCommodityInput = document.getElementById('commodity_name');
  const inquiryUnitInput = document.getElementById('unit');
  const inquiryBuyerNameInput = document.getElementById('buyer_name');

  document.querySelectorAll('[data-select-inquiry-product]').forEach((btn) => {
    btn.addEventListener('click', () => {
      const pid = btn.getAttribute('data-select-inquiry-product') || '';
      const pname = btn.getAttribute('data-select-inquiry-name') || '';
      const punit = btn.getAttribute('data-select-inquiry-unit') || 'kg';

      if (inquiryProductSelect) inquiryProductSelect.value = pid;
      if (inquiryCommodityInput) inquiryCommodityInput.value = pname;
      if (inquiryUnitInput) inquiryUnitInput.value = punit;

      const targetSection = document.getElementById('permintaan-pembelian');
      if (targetSection) targetSection.scrollIntoView({ behavior: reducedMotion ? 'auto' : 'smooth' });
      if (inquiryBuyerNameInput) inquiryBuyerNameInput.focus();
    });
  });

  if (inquiryProductSelect && inquiryCommodityInput) {
    inquiryProductSelect.addEventListener('change', () => {
      const selected = inquiryProductSelect.options[inquiryProductSelect.selectedIndex];
      if (selected && selected.value !== '') {
        inquiryCommodityInput.value = selected.text.replace(/\s*\([^)]*\)\s*$/, '').trim();
      }
    });
  }

  // Instant client-side filtering for Galeri (/galeri)
  const galleryGrid = document.getElementById('galeri-grid');
  if (galleryGrid) {
    const galleryCards = Array.from(galleryGrid.querySelectorAll('[data-gallery-card]'));
    const galleryEmpty = document.getElementById('galeri-empty');
    const galleryLive = document.getElementById('galeri-filter-status');
    let activeGalCat = '';
    let activeGalType = '';

    const applyGalleryFilter = () => {
      let visibleCount = 0;
      galleryCards.forEach((card) => {
        const cat = card.getAttribute('data-category');
        const type = card.getAttribute('data-type');
        const match = (!activeGalCat || cat === activeGalCat) && (!activeGalType || type === activeGalType);
        card.hidden = !match;
        if (match) visibleCount++;
      });

      if (galleryEmpty) galleryEmpty.hidden = visibleCount > 0;
      if (galleryLive) galleryLive.textContent = `Menampilkan ${visibleCount} dokumentasi lapangan desa.`;
    };

    document.querySelectorAll('[data-filter-gallery-cat]').forEach((btn) => {
      btn.addEventListener('click', (e) => {
        e.preventDefault();
        activeGalCat = btn.getAttribute('data-filter-gallery-cat') || '';
        document.querySelectorAll('[data-filter-gallery-cat]').forEach((b) => {
          b.classList.toggle('is-active', b === btn);
          b.setAttribute('aria-pressed', b === btn ? 'true' : 'false');
        });
        applyGalleryFilter();
      });
    });

    document.querySelectorAll('[data-filter-gallery-type]').forEach((btn) => {
      btn.addEventListener('click', (e) => {
        e.preventDefault();
        activeGalType = btn.getAttribute('data-filter-gallery-type') || '';
        document.querySelectorAll('[data-filter-gallery-type]').forEach((b) => {
          b.classList.toggle('is-active', b === btn);
          b.setAttribute('aria-pressed', b === btn ? 'true' : 'false');
        });
        applyGalleryFilter();
      });
    });

    const resetGalBtn = document.getElementById('reset-galeri-filter');
    if (resetGalBtn) {
      resetGalBtn.addEventListener('click', () => {
        activeGalCat = '';
        activeGalType = '';
        document.querySelectorAll('[data-filter-gallery-cat], [data-filter-gallery-type]').forEach((b) => {
          const isDefault = b.getAttribute('data-filter-gallery-cat') === '' || b.getAttribute('data-filter-gallery-type') === '';
          b.classList.toggle('is-active', isDefault);
          b.setAttribute('aria-pressed', isDefault ? 'true' : 'false');
        });
        applyGalleryFilter();
      });
    }
  }

  // Kalkulator Jual Basah vs Kering 3 Skenario (/bumdes)
  const dryingForm = document.getElementById('drying-calculator-form');
  if (dryingForm) {
    let commoditiesMap = {};
    try {
      commoditiesMap = JSON.parse(dryingForm.getAttribute('data-commodities') || '{}');
    } catch {
      commoditiesMap = {};
    }

    const commoditySelect = document.getElementById('calc-commodity');
    const commoditySource = document.getElementById('calc-commodity-source');
    const initialWeightInput = document.getElementById('calc-initial-weight');
    const initialMoistureInput = document.getElementById('calc-initial-moisture');
    const targetMoistureInput = document.getElementById('calc-target-moisture');
    const wetPriceInput = document.getElementById('calc-wet-price');
    const dryPriceInput = document.getElementById('calc-dry-price');
    const dryingCostInput = document.getElementById('calc-drying-cost');
    const transportCostInput = document.getElementById('calc-transport-cost');

    const outWarning = document.getElementById('calc-warning');
    const outOverdryAlert = document.getElementById('calc-overdry-alert');
    const resultsBody = document.getElementById('calc-results-body');
    const outWetVal = document.getElementById('scen-wet-value');
    const outWetMeta = document.getElementById('scen-wet-meta');
    const outDryNet = document.getElementById('scen-dry-net');
    const outDryMeta = document.getElementById('scen-dry-meta');
    const outDiff = document.getElementById('scen-diff');
    const outOverVal = document.getElementById('scen-overdry-value');
    const outOverMeta = document.getElementById('scen-overdry-meta');
    const outOverLoss = document.getElementById('scen-overdry-loss');
    const dryMatterLabel = document.getElementById('calc-drymatter-label');
    const propDryFill = document.getElementById('prop-dry-fill');
    const propWaterFill = document.getElementById('prop-water-fill');

    let standardMoisture = 14;
    const formatRp = (val) => new Intl.NumberFormat('id-ID').format(Math.round(val));
    const formatKg = (val) => `${new Intl.NumberFormat('id-ID', { minimumFractionDigits: 1, maximumFractionDigits: 1 }).format(val)} kg`;

    // Terima angka dengan koma maupun titik desimal Indonesia (misal "1000,5" atau "1.000,5").
    const parseLocaleNumber = (raw, allowZero = false) => {
      const cleaned = String(raw || '').trim().replace(/\s+/g, '');
      if (cleaned === '') return allowZero ? 0 : NaN;
      if (!/^-?[\d.,]+$/.test(cleaned)) return NaN;

      let normalized = cleaned;
      if (cleaned.includes(',') && cleaned.includes('.')) {
        normalized = cleaned.replace(/\./g, '').replace(',', '.');
      } else if (cleaned.includes(',')) {
        normalized = cleaned.replace(',', '.');
      } else if (/^\d{1,3}(\.\d{3})+$/.test(cleaned)) {
        normalized = cleaned.replace(/\./g, '');
      }

      const num = Number(normalized);
      return Number.isFinite(num) ? num : NaN;
    };

    const clearStaleResults = (message) => {
      if (outWarning) {
        outWarning.hidden = false;
        outWarning.textContent = message;
      }
      if (outOverdryAlert) outOverdryAlert.hidden = true;
      if (resultsBody) resultsBody.hidden = true;
      if (outWetVal) outWetVal.textContent = '-';
      if (outDryNet) outDryNet.textContent = '-';
      if (outOverVal) outOverVal.textContent = '-';
      if (outDiff) outDiff.textContent = '';
      if (outOverLoss) outOverLoss.textContent = '';
    };

    const computeScenarios = () => {
      const w0 = parseLocaleNumber(initialWeightInput.value, false);
      const m0 = parseLocaleNumber(initialMoistureInput.value, false);
      const mt = parseLocaleNumber(targetMoistureInput.value, false);
      const pWet = parseLocaleNumber(wetPriceInput.value, true);
      const pDry = parseLocaleNumber(dryPriceInput.value, true);
      const cDry = parseLocaleNumber(dryingCostInput.value, true);
      const cTrans = parseLocaleNumber(transportCostInput.value, true);

      if (!Number.isFinite(w0) || w0 <= 0) {
        clearStaleResults('Pastikan berat panen awal lebih dari 0 kg (contoh: 1000 atau 1000,5).');
        return;
      }
      if (w0 > 1000000) {
        clearStaleResults('Batas wajar simulasi maksimal 1.000.000 kg (1.000 ton). Perkecil angka berat panen.');
        return;
      }
      if (!Number.isFinite(m0) || !Number.isFinite(mt) || m0 < 5 || m0 >= 95 || mt < 5 || mt >= 95) {
        clearStaleResults('Kadar air awal dan target harus diisi antara 5% s.d. 90%.');
        return;
      }
      if (!Number.isFinite(pWet) || pWet < 0 || !Number.isFinite(pDry) || pDry <= 0) {
        clearStaleResults('Isi harga kering standar lebih dari Rp0/kg untuk menghitung perbandingan hasil panen.');
        return;
      }
      if (!Number.isFinite(cDry) || cDry < 0 || !Number.isFinite(cTrans) || cTrans < 0) {
        clearStaleResults('Ongkos jemur dan ongkos angkut tidak boleh bernilai negatif.');
        return;
      }
      if (m0 === mt) {
        clearStaleResults(`Kadar air awal (${m0}%) sudah sama dengan target (${mt}%). Panen sudah siap dijual kering tanpa perlu dijemur lagi.`);
        return;
      }
      if (m0 < mt) {
        clearStaleResults(`Kadar air awal (${m0}%) sudah lebih kering dari target (${mt}%). Tidak perlu dijemur lagi agar berat panen tidak makin susut.`);
        return;
      }

      if (outWarning) outWarning.hidden = true;
      if (resultsBody) resultsBody.hidden = false;

      const dryMatterKg = w0 * ((100 - m0) / 100);
      const finalWeight = w0 * ((100 - m0) / (100 - mt));
      const waterLoss = w0 - finalWeight;

      const totalCosts = cDry + cTrans;
      const wetGross = w0 * pWet;
      const dryGross = finalWeight * pDry;
      const dryNet = dryGross - totalCosts;
      const netDiff = dryNet - wetGross;

      const overDryPct = Math.min(12, standardMoisture);
      const overDryWeight = w0 * ((100 - m0) / (100 - overDryPct));
      const overDryGross = overDryWeight * pDry;
      const overDryNet = overDryGross - totalCosts;

      const stdWeight = w0 * ((100 - m0) / (100 - standardMoisture));
      const stdNet = (stdWeight * pDry) - totalCosts;
      const overDryLoss = Math.max(0, stdNet - overDryNet);

      if (outOverdryAlert) {
        if (mt < standardMoisture) {
          outOverdryAlert.hidden = false;
          outOverdryAlert.textContent = `Peringatan susut berlebih: Target ${mt}% lebih rendah dari standar ${standardMoisture}%. Bobot hilang tanpa kenaikan harga jual.`;
        } else {
          outOverdryAlert.hidden = true;
        }
      }

      if (outWetVal) outWetVal.textContent = `Rp${formatRp(wetGross)}`;
      if (outWetMeta) outWetMeta.textContent = `${formatKg(w0)} x Rp${formatRp(pWet)}/kg (tanpa jemur)`;

      if (outDryNet) outDryNet.textContent = `Rp${formatRp(dryNet)}`;
      if (outDryMeta) {
        const costText = totalCosts > 0 ? `, bersih setelah ongkos Rp${formatRp(totalCosts)}` : '';
        outDryMeta.textContent = `Berat akhir ${formatKg(finalWeight)} (susut ${formatKg(waterLoss)})${costText}`;
      }
      if (outDiff) {
        const prefix = netDiff >= 0 ? '+' : '-';
        outDiff.textContent = `${prefix}Rp${formatRp(Math.abs(netDiff))} ${netDiff >= 0 ? 'lebih tinggi' : 'lebih rendah'} dibanding jual basah`;
      }

      if (outOverVal) outOverVal.textContent = `Rp${formatRp(overDryNet)}`;
      if (outOverMeta) {
        const costText = totalCosts > 0 ? ` dan dipotong ongkos Rp${formatRp(totalCosts)}` : '';
        outOverMeta.textContent = `Berat turun ke ${formatKg(overDryWeight)} pada harga Rp${formatRp(pDry)}/kg${costText}`;
      }
      if (outOverLoss) outOverLoss.textContent = `Selisih berkurang sekitar Rp${formatRp(overDryLoss)} dibanding jemur pas ${standardMoisture}%`;

      const dryPctBar = Math.min(100, Math.max(10, (dryMatterKg / w0) * 100));
      const retainedPctBar = Math.min(100 - dryPctBar, Math.max(0, ((finalWeight - dryMatterKg) / w0) * 100));
      if (dryMatterLabel) dryMatterLabel.textContent = `Bahan kering tetap ${formatKg(dryMatterKg)}`;
      if (propDryFill) propDryFill.style.width = `${dryPctBar.toFixed(1)}%`;
      if (propWaterFill) propWaterFill.style.width = `${retainedPctBar.toFixed(1)}%`;
    };

    if (commoditySelect) {
      commoditySelect.addEventListener('change', () => {
        const cfg = commoditiesMap[commoditySelect.value];
        if (!cfg) return;
        standardMoisture = Number(cfg.stdMoisture) || 14;
        initialMoistureInput.value = cfg.initMoisture;
        targetMoistureInput.value = cfg.stdMoisture;
        wetPriceInput.value = cfg.wetPrice;
        dryPriceInput.value = cfg.dryPrice;
        if (commoditySource) commoditySource.textContent = cfg.source || '';
        computeScenarios();
      });
    }

    const presetTon = document.getElementById('preset-ton-example');
    if (presetTon) {
      presetTon.addEventListener('click', () => {
        initialWeightInput.value = '1000';
        initialMoistureInput.value = '20';
        targetMoistureInput.value = '14';
        wetPriceInput.value = '5500';
        dryPriceInput.value = '6400';
        dryingCostInput.value = '0';
        transportCostInput.value = '0';
        computeScenarios();
      });
    }

    const presetBumdes = document.getElementById('preset-bumdes-case');
    if (presetBumdes) {
      presetBumdes.addEventListener('click', () => {
        initialWeightInput.value = '1930';
        initialMoistureInput.value = '20';
        targetMoistureInput.value = '14';
        wetPriceInput.value = '5500';
        dryPriceInput.value = '6400';
        dryingCostInput.value = '0';
        transportCostInput.value = '0';
        computeScenarios();
      });
    }

    dryingForm.addEventListener('input', computeScenarios);
    dryingForm.addEventListener('submit', (e) => {
      e.preventDefault();
      computeScenarios();
    });
    computeScenarios();
  }

  // Copy helper for WhatsApp weekly summary and article links
  document.querySelectorAll('[data-copy-target]').forEach((btn) => {
    btn.addEventListener('click', async () => {
      const targetId = btn.getAttribute('data-copy-target');
      const el = targetId ? document.getElementById(targetId) : null;
      const statusEl = document.getElementById('copy-wa-status');
      if (!el) return;
      try {
        await navigator.clipboard.writeText(el.value || el.textContent || '');
        if (statusEl) statusEl.textContent = 'Teks rangkuman berhasil disalin, tinggal tempel di WhatsApp.';
      } catch {
        el.select?.();
        if (statusEl) statusEl.textContent = 'Silakan tekan Ctrl+C atau salin manual teks di kotak atas.';
      }
    });
  });

  document.querySelectorAll('[data-copy-url]').forEach((btn) => {
    btn.addEventListener('click', async () => {
      const urlToCopy = btn.getAttribute('data-copy-url') || window.location.href;
      const statusEl = document.getElementById('copy-article-status');
      try {
        await navigator.clipboard.writeText(urlToCopy);
        if (statusEl) statusEl.textContent = 'Tautan artikel berhasil disalin.';
      } catch {
        if (statusEl) statusEl.textContent = urlToCopy;
      }
    });
  });

  // Sahabat Mulya grounded AI modal + auto-hide FAB on mobile input focus
  const aiFab = document.getElementById('sahabat-mulya-fab');
  const aiDialog = document.getElementById('sahabat-mulya-dialog');
  const aiForm = document.getElementById('sahabat-mulya-form');
  const aiInput = document.getElementById('sahabat-mulya-input');
  const aiSubmit = document.getElementById('sahabat-mulya-submit');
  const aiOutput = document.getElementById('sahabat-mulya-output');

  if (aiFab) {
    let fabHideTimer = null;
    document.addEventListener('focusin', (e) => {
      if (window.innerWidth >= 1024) return;
      const target = e.target;
      if (target && target.matches && target.matches('input, select, textarea') && !target.closest('#sahabat-mulya-dialog')) {
        window.clearTimeout(fabHideTimer);
        aiFab.classList.add('is-input-hidden');
      }
    });

    document.addEventListener('focusout', () => {
      window.clearTimeout(fabHideTimer);
      fabHideTimer = window.setTimeout(() => {
        const active = document.activeElement;
        if (!active || !active.matches || !active.matches('input, select, textarea')) {
          aiFab.classList.remove('is-input-hidden');
        }
      }, 140);
    });
  }

  if (aiFab && aiDialog) {
    attachLightDismissFallback(aiDialog);
    aiFab.addEventListener('click', () => {
      aiDialog.showModal();
      if (aiInput) aiInput.focus();
    });
  }

  const renderAiResponse = (data) => {
    if (!aiOutput) return;
    aiOutput.innerHTML = '';

    const answerP = document.createElement('p');
    answerP.className = 'ai-answer-text';
    answerP.style.whiteSpace = 'pre-line';
    answerP.textContent = data.answer || 'Maaf, terjadi kendala memuat jawaban.';
    aiOutput.appendChild(answerP);

    if (Array.isArray(data.sources) && data.sources.length > 0) {
      const srcTitle = document.createElement('p');
      srcTitle.className = 'ai-sources-title';
      srcTitle.textContent = 'Info terkait di website ini:';
      aiOutput.appendChild(srcTitle);

      const ul = document.createElement('ul');
      ul.className = 'ai-sources-list';
      data.sources.forEach((src) => {
        const li = document.createElement('li');
        const link = document.createElement('a');
        link.href = src.url || '#';
        link.textContent = `${src.title} (${src.type || 'Portal'})`;
        li.appendChild(link);
        ul.appendChild(li);
      });
      aiOutput.appendChild(ul);
    }
  };

  if (aiForm && aiInput && aiOutput) {
    const endpoint = aiForm.getAttribute('data-endpoint') || '/sahabat-mulya/tanya';
    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';

    const submitQuestion = async (questionText) => {
      if (!questionText.trim()) return;
      if (aiSubmit) aiSubmit.disabled = true;
      aiOutput.innerHTML = '<p class="meta-line">Sebentar, sedang mencari infonya...</p>';

      try {
        const response = await fetch(endpoint, {
          method: 'POST',
          headers: {
            'Content-Type': 'application/json',
            Accept: 'application/json',
            'X-CSRF-TOKEN': csrfToken,
          },
          body: JSON.stringify({ question: questionText }),
        });

        const data = await response.json();
        renderAiResponse(data);
      } catch {
        aiOutput.innerHTML = '<p class="field-error">Tidak dapat tersambung ke Sahabat Mulya. Cek koneksi internet Anda atau hubungi staf lewat halaman Kontak.</p>';
      } finally {
        if (aiSubmit) aiSubmit.disabled = false;
      }
    };

    aiForm.addEventListener('submit', (e) => {
      e.preventDefault();
      submitQuestion(aiInput.value);
    });

    document.querySelectorAll('[data-ai-prompt]').forEach((chip) => {
      chip.addEventListener('click', () => {
        const q = chip.getAttribute('data-ai-prompt') || '';
        aiInput.value = q;
        submitQuestion(q);
      });
    });
  }

  // Pemdes Service Bridge modal (<dialog>) keeping external-site buttons connected to live village tools
  const pemdesDialog = document.getElementById('pemdes-bridge-dialog');
  if (pemdesDialog) {
    attachLightDismissFallback(pemdesDialog);

    document.querySelectorAll('[data-open-pemdes-dialog]').forEach((trigger) => {
      trigger.addEventListener('click', () => {
        if (navPanel && navPanel.classList.contains('is-open')) {
          navPanel.classList.remove('is-open');
          if (menuBtn) menuBtn.setAttribute('aria-expanded', 'false');
        }
        pemdesDialog.showModal();
      });
    });

    pemdesDialog.querySelectorAll('[data-pemdes-close-link]').forEach((link) => {
      link.addEventListener('click', (event) => {
        try {
          const url = new URL(link.href, window.location.origin);
          if (url.pathname === window.location.pathname && url.hash) {
            const target = document.querySelector(url.hash);
            if (target) {
              event.preventDefault();
              pemdesDialog.close();
              if (target.tagName === 'DETAILS') {
                target.open = true;
              }
              target.scrollIntoView({ behavior: reducedMotion ? 'auto' : 'smooth' });
              return;
            }
          }
        } catch {
          // Biarkan navigasi standar berjalan apa adanya
        }
        pemdesDialog.close();
      });
    });

    const launchAiBtn = document.getElementById('pemdes-launch-ai');
    if (launchAiBtn && aiDialog && aiForm && aiInput) {
      launchAiBtn.addEventListener('click', () => {
        const promptText = launchAiBtn.getAttribute('data-pemdes-ask') || '';
        pemdesDialog.close();
        aiDialog.showModal();
        if (promptText) {
          aiInput.value = promptText;
          if (typeof aiForm.requestSubmit === 'function') {
            aiForm.requestSubmit();
          }
        } else {
          aiInput.focus();
        }
      });
    }
  }

  // Accessible constraint validation & WhatsApp/Contact validation sync for public forms
  const isValidIndoWa = (value) => /^(\+?62|0)8[1-9][0-9]{6,11}$/.test(value.replace(/[\s\-().]+/g, ''));
  const isValidEmail = (value) => /^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/.test(value.trim());

  const linkFieldError = (el, shown) => {
    const errId = el.getAttribute('data-error');
    if (!errId) return;
    const errNode = document.getElementById(errId);
    if (errNode) errNode.hidden = !shown;

    const ids = (el.getAttribute('aria-describedby') || '')
      .split(/\s+/)
      .filter((id) => id && id !== errId);
    if (shown) ids.push(errId);
    if (ids.length) el.setAttribute('aria-describedby', ids.join(' '));
    else el.removeAttribute('aria-describedby');
  };

  const applyCustomContactValidity = (field) => {
    const val = field.value.trim();
    if (field.id === 'buyer_whatsapp') {
      if (val !== '' && !isValidIndoWa(val)) {
        field.setCustomValidity('Gunakan nomor WhatsApp aktif Indonesia diawali 08 atau 628 (9 s.d. 14 digit).');
      } else {
        field.setCustomValidity('');
      }
    } else if (field.id === 'sender_contact') {
      if (val !== '' && !isValidIndoWa(val) && !isValidEmail(val)) {
        field.setCustomValidity('Masukkan nomor WhatsApp Indonesia yang valid (misal 081234567890) atau alamat email aktif.');
      } else {
        field.setCustomValidity('');
      }
    }
  };

  ['contact-aspirasi-form', 'buyer-inquiry-form'].forEach((formId) => {
    const form = document.getElementById(formId);
    if (!form) return;

    const trackedFields = form.querySelectorAll('input:not([type="hidden"]), select, textarea');

    trackedFields.forEach((field) => {
      if (!field.hasAttribute('aria-invalid')) {
        field.setAttribute('aria-invalid', 'false');
      }

      field.addEventListener('blur', () => {
        applyCustomContactValidity(field);
        const invalid = field.matches(':user-invalid') || !field.validity.valid;
        if (field.value.trim() !== '' || invalid) {
          field.setAttribute('aria-invalid', invalid ? 'true' : 'false');
          linkFieldError(field, invalid);
        }
      });

      field.addEventListener('input', () => {
        field.setCustomValidity('');
        if (field.getAttribute('aria-invalid') === 'true') {
          applyCustomContactValidity(field);
          if (field.validity.valid) {
            field.setAttribute('aria-invalid', 'false');
            linkFieldError(field, false);
          }
        }
      });
    });

    form.addEventListener('submit', (event) => {
      trackedFields.forEach((f) => applyCustomContactValidity(f));
      if (!form.checkValidity()) {
        event.preventDefault();
        let firstInvalid = null;
        trackedFields.forEach((field) => {
          const ok = field.validity.valid;
          field.setAttribute('aria-invalid', ok ? 'false' : 'true');
          linkFieldError(field, !ok);
          if (!ok && !firstInvalid) firstInvalid = field;
        });
        if (firstInvalid) firstInvalid.focus();
      }
    });
  });

  // Interactive document checklist counter per letter accordion on /informasi
  document.querySelectorAll('[data-letter-checklist]').forEach((box) => {
    const statusEl = box.parentElement ? box.parentElement.querySelector('[data-letter-status]') : null;
    if (!statusEl) return;
    const checkboxes = Array.from(box.querySelectorAll('[data-letter-check]'));
    const updateChecklistCount = () => {
      const checkedCount = checkboxes.filter((cb) => cb.checked).length;
      statusEl.textContent = `${checkedCount} dari ${checkboxes.length} berkas sudah diceklis.`;
    };
    checkboxes.forEach((cb) => cb.addEventListener('change', updateChecklistCount));
  });

  if (window.location.hash && window.location.hash.startsWith('#surat-')) {
    const targetDetails = document.querySelector(window.location.hash);
    if (targetDetails && targetDetails.tagName === 'DETAILS') {
      document.querySelectorAll('details[id^="surat-"]').forEach((el) => {
        el.open = el === targetDetails;
      });
    }
  }
});
