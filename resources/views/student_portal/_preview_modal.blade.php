{{-- Shared Modern Document Preview Modal (used by wisuda.blade.php & ijazah.blade.php) --}}
<div id="spPreviewModal" class="fixed inset-0 z-50 hidden" role="dialog" aria-modal="true" aria-labelledby="spPreviewTitle">
    {{-- Backdrop --}}
    <div id="spPreviewBackdrop" class="fixed inset-0 bg-slate-950/60 backdrop-blur-sm transition-opacity duration-200 opacity-0"></div>

    {{-- Modal Wrapper --}}
    <div class="fixed inset-0 p-2.5 sm:p-5 flex items-center justify-center pointer-events-none">
        <div id="spPreviewPanel"
            class="pointer-events-auto w-full max-w-4xl h-[86vh] sm:h-[88vh] bg-white rounded-2xl border border-slate-200/80 shadow-[0_28px_70px_-16px_rgba(15,23,42,0.35)] flex flex-col overflow-hidden transform transition-all duration-200 scale-95 opacity-0">

            {{-- Header Studio --}}
            <div class="px-4 sm:px-5 py-3 bg-white border-b border-slate-200/80 flex items-center justify-between gap-3 flex-shrink-0">
                <div class="flex items-center gap-3 min-w-0">
                    <span id="spPreviewIconTile" class="w-9 h-9 rounded-xl bg-slate-100 text-slate-600 ring-1 ring-slate-200/80 flex items-center justify-center flex-shrink-0" aria-hidden="true">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m2.25 0H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z" />
                        </svg>
                    </span>
                    <div class="min-w-0 leading-tight">
                        <div class="flex items-center gap-2 min-w-0">
                            <h2 id="spPreviewTitle" class="text-[13.5px] sm:text-sm font-bold text-slate-900 truncate">
                                Pratinjau Dokumen
                            </h2>
                            <span id="spPreviewStatusBadge" class="hidden sm:inline-flex items-center px-2 py-0.5 rounded-md text-[10.5px] font-semibold flex-shrink-0"></span>
                        </div>
                        <p id="spPreviewMeta" class="text-[11px] text-slate-500 truncate mt-0.5"></p>
                    </div>
                </div>

                <div class="flex items-center gap-1.5 flex-shrink-0">
                    {{-- Image Zoom Controls --}}
                    <div id="spPreviewZoomControls" class="hidden items-center gap-0.5 p-0.5 rounded-xl bg-slate-100 border border-slate-200/80 mr-1">
                        <button type="button" id="spZoomOutBtn" title="Perkecil" aria-label="Perkecil gambar"
                            class="w-7 h-7 rounded-lg text-slate-600 hover:bg-white hover:text-slate-900 flex items-center justify-center transition-colors cursor-pointer">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14" />
                            </svg>
                        </button>
                        <button type="button" id="spZoomResetBtn" title="Reset zoom (100%)"
                            class="px-1.5 h-7 rounded-lg text-[11px] font-semibold tabular-nums text-slate-700 hover:bg-white transition-colors cursor-pointer">
                            100%
                        </button>
                        <button type="button" id="spZoomInBtn" title="Perbesar" aria-label="Perbesar gambar"
                            class="w-7 h-7 rounded-lg text-slate-600 hover:bg-white hover:text-slate-900 flex items-center justify-center transition-colors cursor-pointer">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 5v14m-7-7h14" />
                            </svg>
                        </button>
                    </div>

                    {{-- Optional Download Button (Shown for Templates) --}}
                    <a id="spPreviewDownloadBtn" href="#"
                        class="hidden sp-btn-primary items-center gap-1.5 px-3.5 py-1.5 rounded-xl text-xs font-semibold whitespace-nowrap">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75V16.5M16.5 12L12 16.5m0 0L7.5 12m4.5 4.5V3" />
                        </svg>
                        <span>Unduh</span>
                    </a>

                    {{-- Close Button --}}
                    <button type="button" id="spPreviewCloseBtn" aria-label="Tutup pratinjau"
                        class="w-8 h-8 rounded-xl bg-slate-100 hover:bg-rose-50 text-slate-600 hover:text-rose-600 border border-slate-200/80 flex items-center justify-center transition-colors cursor-pointer">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>
            </div>

            {{-- Optional Revision Note Banner --}}
            <div id="spPreviewRevisionBar" class="hidden px-4 sm:px-5 py-2.5 bg-[#FFF0F3] border-b border-rose-200/80 text-xs text-[#BE123C] flex items-start gap-2 flex-shrink-0">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 mt-0.5 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 11-18 0 9 9 0 0118 0zm-9 3.75h.008v.008H12v-.008z" />
                </svg>
                <p class="leading-relaxed"><span class="font-bold">Catatan Revisi:</span> <span id="spPreviewRevisionText"></span></p>
            </div>

            {{-- Preview Viewport --}}
            <div class="flex-1 relative bg-slate-100/80 overflow-hidden flex items-center justify-center">
                {{-- Loading Spinner --}}
                <div id="spPreviewLoading" class="hidden absolute inset-0 z-10 flex flex-col items-center justify-center gap-2.5 bg-slate-100/90 text-xs text-slate-500">
                    <span class="w-7 h-7 rounded-full border-2 border-slate-300 border-t-[#FF4D00] animate-spin"></span>
                    <span>Memuat pratinjau dokumen...</span>
                </div>

                {{-- Image Scrollable Canvas --}}
                <div id="spPreviewImageWrap" class="hidden w-full h-full overflow-auto p-4 sm:p-6">
                    <div class="min-h-full min-w-full flex items-center justify-center">
                        <img id="spPreviewImage" src="" alt="Pratinjau Dokumen"
                            class="max-w-full max-h-full object-contain rounded-xl shadow-[0_12px_32px_-10px_rgba(15,23,42,0.2)] bg-white transition-transform duration-150 origin-center select-none">
                    </div>
                </div>

                {{-- PDF / Document / Google Drive Embedded Viewer --}}
                <iframe id="spPreviewIframe" src="" title="Pratinjau Dokumen" class="hidden w-full h-full border-0 bg-white"></iframe>

                {{-- Office Document Card (DOC/DOCX/XLS/XLSX/PPT/PPTX) --}}
                <div id="spPreviewOfficeCard" class="hidden p-6">
                    <div class="max-w-sm mx-auto rounded-2xl bg-white border border-slate-200/90 shadow-sm p-6 text-center space-y-4">
                        <div class="w-12 h-12 mx-auto rounded-2xl bg-slate-100 text-slate-900 ring-1 ring-slate-200/80 flex items-center justify-center">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m2.25 0H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z" />
                            </svg>
                        </div>
                        <div class="space-y-1.5">
                            <span id="spOfficeExtPill" class="inline-flex items-center px-2.5 py-0.5 rounded-full bg-slate-100 text-slate-700 font-mono text-[10.5px] font-bold uppercase tracking-wider">DOCX</span>
                            <h3 id="spOfficeTitle" class="text-sm font-bold text-slate-900 leading-snug">Formulir Dokumen</h3>
                            <p id="spOfficeFile" class="text-[11px] font-medium text-slate-500 break-all"></p>
                            <p class="text-xs text-slate-500 leading-relaxed pt-1">
                                Siap diunduh dan diisi menggunakan Microsoft Word / aplikasi dokumen.
                            </p>
                        </div>
                        <a id="spOfficeDownloadBtn" href="#"
                            class="sp-btn-primary inline-flex items-center justify-center gap-1.5 px-4 py-2.5 rounded-xl text-xs font-semibold w-full">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75V16.5M16.5 12L12 16.5m0 0L7.5 12m4.5 4.5V3" />
                            </svg>
                            <span>Unduh Formulir</span>
                        </a>
                    </div>
                </div>
            </div>

            {{-- Footer --}}
            <div class="px-4 sm:px-5 py-2.5 bg-white border-t border-slate-200/80 flex items-center justify-between gap-3 flex-shrink-0 text-xs">
                <div class="min-w-0 flex items-center gap-2 text-slate-500">
                    <span id="spPreviewFooterFile" class="font-medium truncate"></span>
                    <span class="hidden sm:inline text-slate-300">&middot;</span>
                    <span class="hidden sm:inline text-[11px] text-slate-400 whitespace-nowrap">Tekan ESC untuk menutup</span>
                </div>
                <button type="button" id="spPreviewFooterCloseBtn"
                    class="px-3.5 py-1.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 font-semibold transition-colors cursor-pointer flex-shrink-0">
                    Tutup
                </button>
            </div>
        </div>
    </div>
</div>

<script>
    (() => {
        const modal = document.getElementById('spPreviewModal');
        if (!modal || modal.dataset.initialized === '1') return;
        modal.dataset.initialized = '1';

        const backdrop = document.getElementById('spPreviewBackdrop');
        const panel = document.getElementById('spPreviewPanel');
        const iconTile = document.getElementById('spPreviewIconTile');
        const titleEl = document.getElementById('spPreviewTitle');
        const statusBadge = document.getElementById('spPreviewStatusBadge');
        const metaEl = document.getElementById('spPreviewMeta');
        const revBar = document.getElementById('spPreviewRevisionBar');
        const revText = document.getElementById('spPreviewRevisionText');
        const zoomControls = document.getElementById('spPreviewZoomControls');
        const zoomOutBtn = document.getElementById('spZoomOutBtn');
        const zoomResetBtn = document.getElementById('spZoomResetBtn');
        const zoomInBtn = document.getElementById('spZoomInBtn');
        const downloadBtn = document.getElementById('spPreviewDownloadBtn');
        const closeBtn = document.getElementById('spPreviewCloseBtn');
        const footerCloseBtn = document.getElementById('spPreviewFooterCloseBtn');
        const footerFile = document.getElementById('spPreviewFooterFile');

        const loadingEl = document.getElementById('spPreviewLoading');
        const imgWrap = document.getElementById('spPreviewImageWrap');
        const imgEl = document.getElementById('spPreviewImage');
        const iframeEl = document.getElementById('spPreviewIframe');
        const officeCard = document.getElementById('spPreviewOfficeCard');
        const officeExtPill = document.getElementById('spOfficeExtPill');
        const officeTitle = document.getElementById('spOfficeTitle');
        const officeFile = document.getElementById('spOfficeFile');
        const officeDownloadBtn = document.getElementById('spOfficeDownloadBtn');

        const IMAGE_EXTS = ['jpg', 'jpeg', 'png', 'webp', 'gif'];
        const OFFICE_EXTS = ['doc', 'docx', 'xls', 'xlsx', 'ppt', 'pptx'];
        const ICON_PDF = '<svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M14.5 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V7.5L14.5 2z"/><polyline points="14 2 14 8 20 8"/><path d="M9 15v-2h1.5a1 1 0 0 1 0 2H9zm4 0v-2m0 0h1.2a1 1 0 0 1 0 2H13m4-2h-1.2v2m0-1h1"/></svg>';
        const ICON_IMAGE = '<svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 15.75l5.159-5.159a2.25 2.25 0 013.182 0l5.159 5.159m-1.5-1.5l1.409-1.409a2.25 2.25 0 013.182 0l2.909 2.909m-18 3.75h16.5a1.5 1.5 0 001.5-1.5V6a1.5 1.5 0 00-1.5-1.5H3.75A1.5 1.5 0 002.25 6v12a1.5 1.5 0 001.5 1.5zm10.5-11.25h.008v.008h-.008V8.25zm.375 0a.375.375 0 11-.75 0 .375.375 0 01.75 0z" /></svg>';
        const ICON_DOC = '<svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m2.25 0H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z" /></svg>';
        let zoomLevel = 100;
        let isOpen = false;
        let closeTimer = null;

        function setZoom(level) {
            zoomLevel = Math.max(50, Math.min(250, level));
            if (zoomResetBtn) zoomResetBtn.textContent = zoomLevel + '%';
            if (imgEl) {
                imgEl.style.transform = zoomLevel === 100 ? '' : `scale(${zoomLevel / 100})`;
            }
        }

        function resetViews() {
            loadingEl.classList.add('hidden');
            imgWrap.classList.add('hidden');
            iframeEl.classList.add('hidden');
            officeCard.classList.add('hidden');
            zoomControls.classList.add('hidden');
            zoomControls.classList.remove('inline-flex');
            downloadBtn.classList.add('hidden');
            downloadBtn.classList.remove('inline-flex');
            downloadBtn.href = '#';
            imgEl.src = '';
            iframeEl.src = '';
            setZoom(100);
        }

        function updateHeaderIcon(isPdfFile, isImageFile) {
            if (!iconTile) return;
            if (isPdfFile) {
                iconTile.className = 'w-9 h-9 rounded-xl bg-slate-100 text-slate-900 ring-1 ring-slate-200/80 flex items-center justify-center flex-shrink-0';
                iconTile.innerHTML = ICON_PDF;
            } else if (isImageFile) {
                iconTile.className = 'w-9 h-9 rounded-xl bg-slate-100 text-slate-700 ring-1 ring-slate-200/80 flex items-center justify-center flex-shrink-0';
                iconTile.innerHTML = ICON_IMAGE;
            } else {
                iconTile.className = 'w-9 h-9 rounded-xl bg-slate-100 text-slate-600 ring-1 ring-slate-200/80 flex items-center justify-center flex-shrink-0';
                iconTile.innerHTML = ICON_DOC;
            }
        }

        function openPreview(cfg) {
            if (!cfg || !cfg.previewUrl) return;
            if (closeTimer) {
                clearTimeout(closeTimer);
                closeTimer = null;
            }

            resetViews();

            const ext = String(cfg.ext || '').toLowerCase().replace(/^\./, '');
            const mime = String(cfg.mime || '').toLowerCase();
            const filename = cfg.filename || cfg.title || 'Dokumen';
            const isPdfType = mime === 'application/pdf' || ext === 'pdf';
            const isImageType = mime.startsWith('image/') || IMAGE_EXTS.includes(ext);

            updateHeaderIcon(isPdfType, isImageType);
            titleEl.textContent = cfg.title || filename;
            footerFile.textContent = filename;

            const metaParts = [filename];
            if (cfg.sizeLabel) metaParts.push(cfg.sizeLabel);
            if (cfg.uploadedAt) metaParts.push(cfg.uploadedAt);
            metaEl.textContent = metaParts.join(' · ');

            if (cfg.statusLabel) {
                statusBadge.className = 'hidden sm:inline-flex items-center px-2 py-0.5 rounded-md text-[10.5px] font-semibold flex-shrink-0 ' + (cfg.statusClass || 'bg-slate-100 text-slate-600');
                statusBadge.textContent = cfg.statusLabel;
            } else {
                statusBadge.className = 'hidden';
                statusBadge.textContent = '';
            }

            if (cfg.revisionNote) {
                revText.textContent = cfg.revisionNote;
                revBar.classList.remove('hidden');
            } else {
                revBar.classList.add('hidden');
                revText.textContent = '';
            }

            const isGdriveEmbed = Boolean(cfg.isGdrive && cfg.gdriveFileId);
            const isOfficeType = !isGdriveEmbed && OFFICE_EXTS.includes(ext);

            if (cfg.downloadUrl && !isOfficeType) {
                downloadBtn.href = cfg.downloadUrl;
                downloadBtn.classList.remove('hidden');
                downloadBtn.classList.add('inline-flex');
            }

            if (isGdriveEmbed) {
                loadingEl.classList.remove('hidden');
                iframeEl.classList.remove('hidden');
                iframeEl.src = `https://drive.google.com/file/d/${encodeURIComponent(cfg.gdriveFileId)}/preview`;
            } else if (isOfficeType) {
                officeExtPill.textContent = (ext || 'FILE').toUpperCase();
                officeTitle.textContent = cfg.title || filename;
                officeFile.textContent = filename;
                officeDownloadBtn.href = cfg.downloadUrl || cfg.previewUrl;
                officeCard.classList.remove('hidden');
            } else if (isImageType) {
                loadingEl.classList.remove('hidden');
                imgWrap.classList.remove('hidden');
                zoomControls.classList.remove('hidden');
                zoomControls.classList.add('inline-flex');
                imgEl.src = cfg.previewUrl;
            } else {
                loadingEl.classList.remove('hidden');
                iframeEl.classList.remove('hidden');
                iframeEl.src = isPdfType ? `${cfg.previewUrl}#toolbar=1&navpanes=0` : cfg.previewUrl;
            }

            isOpen = true;
            modal.classList.remove('hidden');
            document.body.classList.add('overflow-hidden');
            requestAnimationFrame(() => {
                backdrop.classList.remove('opacity-0');
                backdrop.classList.add('opacity-100');
                panel.classList.remove('opacity-0', 'scale-95');
                panel.classList.add('opacity-100', 'scale-100');
            });
        }

        function closePreview() {
            if (!isOpen) return;
            isOpen = false;
            backdrop.classList.remove('opacity-100');
            backdrop.classList.add('opacity-0');
            panel.classList.remove('opacity-100', 'scale-100');
            panel.classList.add('opacity-0', 'scale-95');
            document.body.classList.remove('overflow-hidden');

            closeTimer = setTimeout(() => {
                if (!isOpen) {
                    modal.classList.add('hidden');
                    resetViews();
                }
            }, 200);
        }

        imgEl.addEventListener('load', () => loadingEl.classList.add('hidden'));
        imgEl.addEventListener('error', () => {
            loadingEl.classList.add('hidden');
        });
        iframeEl.addEventListener('load', () => loadingEl.classList.add('hidden'));

        zoomOutBtn?.addEventListener('click', () => setZoom(zoomLevel - 25));
        zoomInBtn?.addEventListener('click', () => setZoom(zoomLevel + 25));
        zoomResetBtn?.addEventListener('click', () => setZoom(100));

        closeBtn?.addEventListener('click', closePreview);
        footerCloseBtn?.addEventListener('click', closePreview);
        backdrop?.addEventListener('click', closePreview);

        document.addEventListener('keydown', (e) => {
            if (isOpen && e.key === 'Escape') {
                closePreview();
            }
        });

        document.addEventListener('click', (e) => {
            const trigger = e.target.closest('[data-open-preview-modal]');
            if (!trigger) return;
            e.preventDefault();
            try {
                const cfg = JSON.parse(trigger.getAttribute('data-preview-config') || '{}');
                openPreview(cfg);
            } catch (err) {
                console.error('Gagal membaca konfigurasi preview:', err);
            }
        });
    })();
</script>
