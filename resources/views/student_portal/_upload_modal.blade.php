{{-- Shared Modern Drag & Drop Upload Modal (used by wisuda.blade.php & ijazah.blade.php) --}}
<div id="spUploadModal" class="fixed inset-0 z-50 hidden" role="dialog" aria-modal="true" aria-labelledby="spModalTitle">
    {{-- Backdrop --}}
    <div id="spModalBackdrop" class="fixed inset-0 bg-zinc-950/45 backdrop-blur-xs transition-opacity opacity-0"></div>

    {{-- Modal Positioning Wrapper --}}
    <div class="fixed inset-0 overflow-y-auto p-3 sm:p-6 flex items-end sm:items-center justify-center pointer-events-none">
        <div id="spModalPanel"
            class="pointer-events-auto w-full max-w-lg bg-white rounded-2xl border border-zinc-200/90 shadow-[0_24px_60px_-16px_rgba(15,23,42,0.28)] overflow-hidden transform transition-all duration-200 translate-y-3 sm:scale-95 opacity-0">

            <form id="spModalForm" method="POST" action="" enctype="multipart/form-data">
                @csrf

                {{-- Header --}}
                <div class="px-5 py-4 border-b border-zinc-200/80 flex items-start justify-between gap-3">
                    <div class="min-w-0 space-y-1">
                        <div class="flex flex-wrap items-center gap-2">
                            <span id="spModalBadge" class="px-2 py-0.5 rounded-md text-[10.5px] font-semibold bg-orange-50 text-[#FF4D00]">
                                Unggah Baru
                            </span>
                            <span id="spModalMetaLimit" class="text-[11px] font-medium text-zinc-400"></span>
                        </div>
                        <h2 id="spModalTitle" class="text-[15px] font-bold text-zinc-900 leading-snug">
                            Unggah Dokumen
                        </h2>
                    </div>
                    <button type="button" id="spModalCloseBtn" aria-label="Tutup modal"
                        class="w-8 h-8 rounded-lg text-zinc-400 hover:text-zinc-800 hover:bg-zinc-100 flex items-center justify-center transition-colors flex-shrink-0 cursor-pointer">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>

                {{-- Body --}}
                <div class="px-5 py-4 space-y-3.5 max-h-[68vh] overflow-y-auto">
                    {{-- Contextual Description --}}
                    <p id="spModalDesc" class="hidden text-xs text-zinc-500 leading-relaxed"></p>

                    {{-- Contextual Revision Note --}}
                    <div id="spModalRevisionBox" class="hidden rounded-xl bg-rose-50 border border-rose-200/85 px-3.5 py-2.5 text-xs text-rose-900 space-y-1">
                        <div class="flex items-center gap-1.5 font-semibold text-rose-700">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 11-18 0 9 9 0 0118 0zm-9 3.75h.008v.008H12v-.008z" />
                            </svg>
                            <span>Catatan Revisi Admin</span>
                        </div>
                        <p id="spModalRevisionText" class="leading-relaxed"></p>
                    </div>

                    {{-- Template Download Strip --}}
                    <div id="spModalTemplateBox" class="hidden rounded-xl bg-orange-50/70 border border-orange-200/75 px-3.5 py-2.5 flex items-center justify-between gap-3">
                        <div class="min-w-0">
                            <p class="text-[11px] font-semibold text-[#C2410C]">Format Resmi Tersedia</p>
                            <p class="text-[10.5px] text-zinc-600 truncate">Unduh template sebelum mengisi dan mengunggah.</p>
                        </div>
                        <a id="spModalTemplateLink" href="#"
                            class="inline-flex items-center gap-1 px-2.5 py-1.5 rounded-lg bg-white border border-orange-200 text-[#FF4D00] hover:bg-orange-100/70 text-[11px] font-semibold whitespace-nowrap transition-colors">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75V16.5M16.5 12L12 16.5m0 0L7.5 12m4.5 4.5V3" />
                            </svg>
                            Unduh Template
                        </a>
                    </div>

                    {{-- Dynamic Metadata Fields --}}
                    <div id="spModalMetaContainer" class="hidden grid grid-cols-1 sm:grid-cols-2 gap-3"></div>

                    {{-- Replace Notice --}}
                    <div id="spModalReplaceNotice" class="hidden rounded-lg bg-zinc-50 border border-zinc-200/80 px-3 py-2 text-[11px] text-zinc-600 flex items-center gap-2">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5 text-zinc-400 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M16.023 9.348h4.992v-.001M2.985 19.644v-4.992m0 0h4.992m-4.993 0l3.181 3.183a8.25 8.25 0 0013.803-3.7M4.031 9.865a8.25 8.25 0 0113.803-3.7l3.181 3.182m0-4.991v4.99" />
                        </svg>
                        <span>Berkas saat ini (<strong id="spModalCurrentFile" class="font-semibold text-zinc-800"></strong>) akan otomatis diganti dengan file baru.</span>
                    </div>

                    {{-- Drag & Drop Upload Zone --}}
                    <div class="space-y-1.5">
                        <label class="block text-[11.5px] font-semibold text-zinc-700">
                            Pilih Berkas <span class="text-rose-500">*</span>
                        </label>

                        <input id="spModalFileInput" type="file" name="file" required class="sr-only">

                        <div id="spDropZone" tabindex="0" role="button" aria-label="Area unggah berkas, klik atau seret file ke sini"
                            class="group relative rounded-xl border-2 border-dashed border-zinc-200 bg-zinc-50/70 hover:bg-orange-50/35 hover:border-[#FF4D00]/55 focus:outline-none focus:border-[#FF4D00] focus:ring-4 focus:ring-[#FF4D00]/10 p-5 text-center transition-all cursor-pointer">
                            <div id="spDropEmpty" class="flex flex-col items-center gap-2">
                                <span class="w-10 h-10 rounded-xl bg-white border border-zinc-200/90 text-zinc-500 group-hover:text-[#FF4D00] group-hover:border-orange-200 flex items-center justify-center shadow-2xs transition-colors">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 16.5V9.75m0 0l3 3m-3-3l-3 3M6.75 19.5a4.5 4.5 0 01-1.41-8.775 5.25 5.25 0 0110.233-2.33 3 3 0 013.758 3.848A3.752 3.752 0 0118 19.5H6.75z" />
                                    </svg>
                                </span>
                                <div class="space-y-0.5">
                                    <p class="text-xs font-semibold text-zinc-800">
                                        <span class="text-[#FF4D00]">Klik untuk pilih file</span> atau seret &amp; lepas ke sini
                                    </p>
                                    <p id="spDropHint" class="text-[11px] text-zinc-500">Format PDF, JPG, PNG</p>
                                </div>
                            </div>

                            {{-- Selected File Preview --}}
                            <div id="spDropSelected" class="hidden items-center justify-between gap-3 text-left bg-white rounded-lg border border-zinc-200/90 px-3 py-2.5">
                                <div class="flex items-center gap-2.5 min-w-0">
                                    <span class="w-8 h-8 rounded-lg bg-orange-50 text-[#FF4D00] flex items-center justify-center flex-shrink-0">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m2.25 0H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z" />
                                        </svg>
                                    </span>
                                    <div class="min-w-0">
                                        <p id="spSelectedName" class="text-xs font-semibold text-zinc-900 truncate"></p>
                                        <p id="spSelectedSize" class="text-[10.5px] text-zinc-500 tabular-nums"></p>
                                    </div>
                                </div>
                                <button type="button" id="spClearFileBtn"
                                    class="px-2 py-1 rounded-md text-[11px] font-semibold text-rose-600 hover:bg-rose-50 transition-colors flex-shrink-0 cursor-pointer">
                                    Hapus
                                </button>
                            </div>
                        </div>

                        <p id="spFileError" class="hidden text-[11px] font-medium text-rose-600"></p>
                    </div>
                </div>

                {{-- Footer --}}
                <div class="px-5 py-3.5 bg-zinc-50/80 border-t border-zinc-200/80 flex items-center justify-end gap-2">
                    <button type="button" id="spModalCancelBtn"
                        class="px-3.5 py-2 rounded-lg text-xs font-semibold text-zinc-600 hover:text-zinc-900 hover:bg-zinc-200/70 transition-colors cursor-pointer">
                        Batal
                    </button>
                    <button type="submit" id="spModalSubmitBtn"
                        class="sp-btn-primary inline-flex items-center justify-center gap-1.5 px-4 py-2 rounded-lg text-xs font-semibold transition-all cursor-pointer disabled:opacity-65 disabled:cursor-wait">
                        <span id="spModalSubmitText">Unggah Berkas</span>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    (() => {
        const modal = document.getElementById('spUploadModal');
        if (!modal) return;

        const backdrop = document.getElementById('spModalBackdrop');
        const panel = document.getElementById('spModalPanel');
        const form = document.getElementById('spModalForm');
        const titleEl = document.getElementById('spModalTitle');
        const badgeEl = document.getElementById('spModalBadge');
        const metaLimitEl = document.getElementById('spModalMetaLimit');
        const descEl = document.getElementById('spModalDesc');
        const revBox = document.getElementById('spModalRevisionBox');
        const revText = document.getElementById('spModalRevisionText');
        const tplBox = document.getElementById('spModalTemplateBox');
        const tplLink = document.getElementById('spModalTemplateLink');
        const metaContainer = document.getElementById('spModalMetaContainer');
        const replaceNotice = document.getElementById('spModalReplaceNotice');
        const currentFileEl = document.getElementById('spModalCurrentFile');
        const fileInput = document.getElementById('spModalFileInput');
        const dropZone = document.getElementById('spDropZone');
        const dropEmpty = document.getElementById('spDropEmpty');
        const dropSelected = document.getElementById('spDropSelected');
        const dropHint = document.getElementById('spDropHint');
        const selectedName = document.getElementById('spSelectedName');
        const selectedSize = document.getElementById('spSelectedSize');
        const clearFileBtn = document.getElementById('spClearFileBtn');
        const fileError = document.getElementById('spFileError');
        const submitBtn = document.getElementById('spModalSubmitBtn');
        const submitText = document.getElementById('spModalSubmitText');
        const closeBtn = document.getElementById('spModalCloseBtn');
        const cancelBtn = document.getElementById('spModalCancelBtn');

        let activeMaxMb = 10;
        let defaultSubmitLabel = 'Unggah Berkas';

        function formatBytes(bytes) {
            if (bytes < 1024) return bytes + ' B';
            if (bytes < 1024 * 1024) return (bytes / 1024).toFixed(1) + ' KB';
            return (bytes / (1024 * 1024)).toFixed(2) + ' MB';
        }

        function resetFileSelection() {
            fileInput.value = '';
            dropEmpty.classList.remove('hidden');
            dropSelected.classList.add('hidden');
            dropSelected.classList.remove('flex');
            fileError.classList.add('hidden');
            fileError.textContent = '';
        }

        function handleSelectedFile(file) {
            fileError.classList.add('hidden');
            fileError.textContent = '';
            if (!file) {
                resetFileSelection();
                return;
            }
            const maxBytes = activeMaxMb * 1024 * 1024;
            if (file.size > maxBytes) {
                resetFileSelection();
                fileError.textContent = `Ukuran file terlalu besar (${formatBytes(file.size)}). Maksimal ${activeMaxMb} MB.`;
                fileError.classList.remove('hidden');
                return;
            }
            selectedName.textContent = file.name;
            selectedSize.textContent = formatBytes(file.size);
            dropEmpty.classList.add('hidden');
            dropSelected.classList.remove('hidden');
            dropSelected.classList.add('flex');
        }

        function buildMetaFields(fields, saved) {
            metaContainer.textContent = '';
            if (!Array.isArray(fields) || fields.length === 0) {
                metaContainer.classList.add('hidden');
                return;
            }
            metaContainer.classList.remove('hidden');
            fields.forEach(field => {
                const wrapper = document.createElement('div');
                const fType = field.type || 'text';
                if (fType === 'textarea') wrapper.className = 'sm:col-span-2';

                const label = document.createElement('label');
                label.className = 'block text-[11px] font-semibold text-zinc-700 mb-1';
                label.textContent = field.label || field.key;
                if (field.required) {
                    const req = document.createElement('span');
                    req.className = 'text-rose-500 ml-0.5';
                    req.textContent = '*';
                    label.appendChild(req);
                }
                wrapper.appendChild(label);

                let input;
                if (fType === 'textarea') {
                    input = document.createElement('textarea');
                    input.rows = 2;
                    input.textContent = (saved && saved[field.key]) ? saved[field.key] : '';
                } else {
                    input = document.createElement('input');
                    input.type = (fType === 'url' || fType === 'date') ? fType : 'text';
                    input.value = (saved && saved[field.key]) ? saved[field.key] : '';
                }
                input.name = `meta[${field.key}]`;
                input.className = 'w-full text-xs border border-zinc-200 rounded-lg px-3 py-2 text-zinc-900 focus:outline-none focus:border-[#FF4D00] focus:ring-2 focus:ring-[#FF4D00]/10';
                if (field.placeholder) input.placeholder = field.placeholder;
                if (field.required) input.required = true;

                wrapper.appendChild(input);
                metaContainer.appendChild(wrapper);
            });
        }

        function openModal(config) {
            form.action = config.uploadUrl;
            titleEl.textContent = config.name || 'Unggah Dokumen';
            activeMaxMb = Number(config.maxSizeMb) || 10;

            const mimesText = (config.allowedMimes || 'pdf,jpg,jpeg,png').toUpperCase().replace(/,/g, ', ');
            metaLimitEl.textContent = `${mimesText} • Maks ${activeMaxMb} MB`;
            dropHint.textContent = `Format: ${mimesText} • Maksimal ${activeMaxMb} MB`;
            fileInput.accept = '.' + (config.allowedMimes || 'pdf,jpg,jpeg,png').replace(/\s+/g, '').replace(/,/g, ',.');

            if (config.isRevision) {
                badgeEl.textContent = 'Perbaiki Revisi';
                badgeEl.className = 'px-2 py-0.5 rounded-md text-[10.5px] font-semibold bg-rose-50 text-rose-700';
                submitBtn.className = 'inline-flex items-center justify-center gap-1.5 px-4 py-2 rounded-lg text-xs font-semibold text-white bg-rose-600 hover:bg-rose-700 transition-all cursor-pointer disabled:opacity-65 disabled:cursor-wait';
                defaultSubmitLabel = 'Kirim Perbaikan';
            } else if (config.hasSubmission) {
                badgeEl.textContent = 'Ganti Berkas';
                badgeEl.className = 'px-2 py-0.5 rounded-md text-[10.5px] font-semibold bg-zinc-100 text-zinc-700';
                submitBtn.className = 'sp-btn-primary inline-flex items-center justify-center gap-1.5 px-4 py-2 rounded-lg text-xs font-semibold transition-all cursor-pointer disabled:opacity-65 disabled:cursor-wait';
                defaultSubmitLabel = 'Simpan Berkas Baru';
            } else {
                badgeEl.textContent = 'Unggah Baru';
                badgeEl.className = 'px-2 py-0.5 rounded-md text-[10.5px] font-semibold bg-orange-50 text-[#FF4D00]';
                submitBtn.className = 'sp-btn-primary inline-flex items-center justify-center gap-1.5 px-4 py-2 rounded-lg text-xs font-semibold transition-all cursor-pointer disabled:opacity-65 disabled:cursor-wait';
                defaultSubmitLabel = 'Unggah Berkas';
            }
            submitBtn.disabled = false;
            submitText.textContent = defaultSubmitLabel;

            if (config.description) {
                descEl.textContent = config.description;
                descEl.classList.remove('hidden');
            } else {
                descEl.classList.add('hidden');
            }

            if (config.revisionNote) {
                revText.textContent = config.revisionNote;
                revBox.classList.remove('hidden');
            } else {
                revBox.classList.add('hidden');
            }

            if (config.templateUrl) {
                tplLink.href = config.templateUrl;
                tplBox.classList.remove('hidden');
            } else {
                tplBox.classList.add('hidden');
            }

            if (config.hasSubmission && config.currentFilename) {
                currentFileEl.textContent = config.currentFilename;
                replaceNotice.classList.remove('hidden');
            } else {
                replaceNotice.classList.add('hidden');
            }

            buildMetaFields(config.metaFields, config.savedMeta);
            resetFileSelection();

            modal.classList.remove('hidden');
            document.body.classList.add('overflow-hidden');
            requestAnimationFrame(() => {
                backdrop.classList.remove('opacity-0');
                panel.classList.remove('opacity-0', 'translate-y-3', 'sm:scale-95');
            });
        }

        function closeModal() {
            backdrop.classList.add('opacity-0');
            panel.classList.add('opacity-0', 'translate-y-3', 'sm:scale-95');
            setTimeout(() => {
                modal.classList.add('hidden');
                document.body.classList.remove('overflow-hidden');
            }, 180);
        }

        document.addEventListener('click', e => {
            const trigger = e.target.closest('[data-open-upload-modal]');
            if (!trigger) return;
            try {
                const config = JSON.parse(trigger.getAttribute('data-upload-config') || '{}');
                openModal(config);
            } catch (err) {
                console.error('Gagal membaca konfigurasi unggah:', err);
            }
        });

        dropZone.addEventListener('click', e => {
            if (e.target.closest('#spClearFileBtn')) return;
            fileInput.click();
        });
        dropZone.addEventListener('keydown', e => {
            if (e.key === 'Enter' || e.key === ' ') {
                e.preventDefault();
                fileInput.click();
            }
        });

        ['dragenter', 'dragover'].forEach(evtName => {
            dropZone.addEventListener(evtName, e => {
                e.preventDefault();
                e.stopPropagation();
                dropZone.classList.add('border-[#FF4D00]', 'bg-orange-50/50');
            });
        });
        ['dragleave', 'drop'].forEach(evtName => {
            dropZone.addEventListener(evtName, e => {
                e.preventDefault();
                e.stopPropagation();
                dropZone.classList.remove('border-[#FF4D00]', 'bg-orange-50/50');
            });
        });
        dropZone.addEventListener('drop', e => {
            const file = e.dataTransfer?.files?.[0];
            if (!file) return;
            const dt = new DataTransfer();
            dt.items.add(file);
            fileInput.files = dt.files;
            handleSelectedFile(file);
        });

        fileInput.addEventListener('change', () => {
            handleSelectedFile(fileInput.files?.[0] || null);
        });

        clearFileBtn.addEventListener('click', e => {
            e.stopPropagation();
            resetFileSelection();
        });

        form.addEventListener('submit', e => {
            if (!fileInput.files || fileInput.files.length === 0) {
                e.preventDefault();
                fileError.textContent = 'Silakan pilih file terlebih dahulu sebelum mengunggah.';
                fileError.classList.remove('hidden');
                return;
            }
            submitBtn.disabled = true;
            submitText.textContent = 'Mengunggah...';
        });

        closeBtn.addEventListener('click', closeModal);
        cancelBtn.addEventListener('click', closeModal);
        backdrop.addEventListener('click', closeModal);
        document.addEventListener('keydown', e => {
            if (e.key === 'Escape' && !modal.classList.contains('hidden')) closeModal();
        });
    })();
</script>
