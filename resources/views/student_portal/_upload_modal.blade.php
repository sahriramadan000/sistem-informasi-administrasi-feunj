{{-- Shared Modern Drag & Drop Upload Modal (used by wisuda.blade.php & ijazah.blade.php) --}}
<div id="spUploadModal" class="fixed inset-0 z-50 hidden" role="dialog" aria-modal="true" aria-labelledby="spModalTitle">
    {{-- Backdrop --}}
    <div id="spModalBackdrop" class="fixed inset-0 bg-slate-950/60 backdrop-blur-sm transition-opacity duration-200 opacity-0"></div>

    {{-- Modal Positioning Wrapper --}}
    <div class="fixed inset-0 overflow-y-auto p-3 sm:p-6 flex items-end sm:items-center justify-center pointer-events-none">
        <div id="spModalPanel"
            class="pointer-events-auto w-full max-w-lg bg-white rounded-2xl border border-slate-200/80 shadow-[0_28px_70px_-16px_rgba(15,23,42,0.35)] overflow-hidden transform transition-all duration-200 translate-y-3 sm:scale-95 opacity-0">

            <form id="spModalForm" method="POST" action="" enctype="multipart/form-data">
                @csrf

                {{-- Header Studio --}}
                <div class="px-5 py-4 bg-white border-b border-slate-200/80 flex items-center justify-between gap-3">
                    <div class="flex items-center gap-3 min-w-0">
                        <span id="spModalIconTile" class="w-9 h-9 rounded-xl bg-slate-100 text-slate-900 ring-1 ring-slate-200/80 flex items-center justify-center flex-shrink-0" aria-hidden="true">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.9">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75V16.5m-13.5-9L12 3m0 0l4.5 4.5M12 3v13.5" />
                            </svg>
                        </span>
                        <div class="min-w-0 leading-tight">
                            <p id="spModalModeLabel" class="text-[10.5px] font-bold uppercase tracking-wider text-slate-400">
                                Unggah Berkas
                            </p>
                            <h2 id="spModalTitle" class="text-sm font-bold text-slate-900 truncate mt-0.5">
                                Unggah Dokumen
                            </h2>
                        </div>
                    </div>

                    <button type="button" id="spModalCloseBtn" aria-label="Tutup modal"
                        class="w-8 h-8 rounded-xl bg-slate-100 hover:bg-rose-50 text-slate-600 hover:text-rose-600 border border-slate-200/80 flex items-center justify-center transition-colors flex-shrink-0 cursor-pointer">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>

                {{-- Optional Revision Note Strip --}}
                <div id="spModalRevisionBox" class="hidden px-5 py-3 bg-[#FFF0F3] border-b border-rose-200/80 text-xs text-[#BE123C] flex items-start gap-2">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 mt-0.5 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 11-18 0 9 9 0 0118 0zm-9 3.75h.008v.008H12v-.008z" />
                    </svg>
                    <p class="leading-relaxed"><span class="font-bold">Catatan Revisi:</span> <span id="spModalRevisionText"></span></p>
                </div>

                {{-- Focused Body --}}
                <div class="px-5 py-4 space-y-4 max-h-[68vh] overflow-y-auto">
                    {{-- Dynamic Metadata Fields --}}
                    <div id="spModalMetaContainer" class="hidden grid grid-cols-1 sm:grid-cols-2 gap-3"></div>

                    {{-- Drag & Drop Upload Zone --}}
                    <div class="space-y-2">
                        <div class="flex items-center justify-between gap-2">
                            <label class="block text-xs font-semibold text-slate-700">
                                Berkas Dokumen <span class="text-rose-500">*</span>
                            </label>
                            <a id="spModalTemplateLink" href="#"
                                class="hidden inline-flex items-center gap-1 text-[11.5px] font-semibold text-[#EA580C] hover:text-[#C2410C] hover:underline whitespace-nowrap transition-colors">
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75V16.5M16.5 12L12 16.5m0 0L7.5 12m4.5 4.5V3" />
                                </svg>
                                <span>Unduh Template</span>
                            </a>
                        </div>

                        <input id="spModalFileInput" type="file" name="file" required class="sr-only">

                        <div id="spDropZone" tabindex="0" role="button" aria-label="Area unggah berkas, klik atau seret file ke sini"
                            class="group relative rounded-2xl border-2 border-dashed border-slate-200/90 bg-slate-50/70 hover:bg-[#FFF8F4] hover:border-[#FF6A2B]/60 focus:outline-none focus:border-[#FF4D00] focus:ring-4 focus:ring-[#FF4D00]/10 p-6 text-center transition-all cursor-pointer">
                            <div id="spDropEmpty" class="flex flex-col items-center gap-2.5">
                                <span class="w-11 h-11 rounded-2xl bg-white border border-slate-200/90 text-slate-500 group-hover:text-[#EA580C] group-hover:border-[#FF6A2B]/40 flex items-center justify-center shadow-2xs transition-colors">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 16.5V9.75m0 0l3 3m-3-3l-3 3M6.75 19.5a4.5 4.5 0 01-1.41-8.775 5.25 5.25 0 0110.233-2.33 3 3 0 013.758 3.848A3.752 3.752 0 0118 19.5H6.75z" />
                                    </svg>
                                </span>
                                <div class="space-y-0.5">
                                    <p class="text-xs font-semibold text-slate-800">
                                        <span class="text-[#EA580C]">Pilih file</span> atau seret &amp; lepas ke sini
                                    </p>
                                    <p id="spDropHint" class="text-[11px] text-slate-400">PDF, JPG, PNG</p>
                                </div>
                            </div>

                            {{-- Selected File Preview --}}
                            <div id="spDropSelected" class="hidden items-center justify-between gap-3 text-left bg-white rounded-xl border border-slate-200/90 shadow-2xs px-3.5 py-2.5">
                                <div class="flex items-center gap-2.5 min-w-0">
                                    <span class="w-9 h-9 rounded-xl bg-slate-100 text-slate-900 ring-1 ring-slate-200/80 flex items-center justify-center flex-shrink-0" aria-hidden="true">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.9">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m2.25 0H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z" />
                                        </svg>
                                    </span>
                                    <div class="min-w-0">
                                        <p id="spSelectedName" class="text-xs font-semibold text-slate-900 truncate"></p>
                                        <p id="spSelectedSize" class="text-[11px] text-slate-500 tabular-nums"></p>
                                    </div>
                                </div>
                                <button type="button" id="spClearFileBtn"
                                    class="px-2.5 py-1 rounded-lg text-[11px] font-semibold text-rose-600 hover:bg-rose-50 transition-colors flex-shrink-0 cursor-pointer">
                                    Hapus
                                </button>
                            </div>
                        </div>

                        <p id="spFileError" class="hidden text-[11px] font-medium text-rose-600"></p>
                    </div>
                </div>

                {{-- Footer --}}
                <div class="px-5 py-3.5 bg-slate-50/90 border-t border-slate-200/80 flex items-center justify-end gap-2">
                    <button type="button" id="spModalCancelBtn"
                        class="px-3.5 py-2 rounded-xl bg-white hover:bg-slate-100 border border-slate-200 text-xs font-semibold text-slate-700 transition-colors cursor-pointer">
                        Batal
                    </button>
                    <button type="submit" id="spModalSubmitBtn"
                        class="sp-btn-primary inline-flex items-center justify-center gap-1.5 px-4 py-2 rounded-xl text-xs font-semibold transition-all cursor-pointer disabled:opacity-65 disabled:cursor-wait">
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
        if (!modal || modal.dataset.initialized === '1') return;
        modal.dataset.initialized = '1';

        const backdrop = document.getElementById('spModalBackdrop');
        const panel = document.getElementById('spModalPanel');
        const form = document.getElementById('spModalForm');
        const iconTile = document.getElementById('spModalIconTile');
        const modeLabelEl = document.getElementById('spModalModeLabel');
        const titleEl = document.getElementById('spModalTitle');
        const revBox = document.getElementById('spModalRevisionBox');
        const revText = document.getElementById('spModalRevisionText');
        const tplLink = document.getElementById('spModalTemplateLink');
        const metaContainer = document.getElementById('spModalMetaContainer');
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
                label.className = 'block text-xs font-semibold text-slate-700 mb-1';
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
                input.className = 'w-full text-xs border border-slate-200 rounded-xl px-3 py-2 text-slate-900 bg-white focus:outline-none focus:border-[#FF6A2B] focus:ring-2 focus:ring-[#FF4D00]/10 transition-colors';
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
            dropHint.textContent = `${mimesText} · Maks ${activeMaxMb} MB`;
            fileInput.accept = '.' + (config.allowedMimes || 'pdf,jpg,jpeg,png').replace(/\s+/g, '').replace(/,/g, ',.');

            if (config.isRevision) {
                modeLabelEl.textContent = 'Perbaiki Revisi';
                modeLabelEl.className = 'text-[10.5px] font-bold uppercase tracking-wider text-rose-600';
                iconTile.className = 'w-9 h-9 rounded-xl bg-rose-50 text-rose-600 ring-1 ring-rose-200/80 flex items-center justify-center flex-shrink-0';
                submitBtn.className = 'inline-flex items-center justify-center gap-1.5 px-4 py-2 rounded-xl text-xs font-semibold text-white bg-rose-600 hover:bg-rose-700 transition-all cursor-pointer disabled:opacity-65 disabled:cursor-wait';
                defaultSubmitLabel = 'Kirim Perbaikan';
            } else if (config.hasSubmission) {
                modeLabelEl.textContent = 'Ganti Berkas';
                modeLabelEl.className = 'text-[10.5px] font-bold uppercase tracking-wider text-slate-400';
                iconTile.className = 'w-9 h-9 rounded-xl bg-slate-100 text-slate-900 ring-1 ring-slate-200/80 flex items-center justify-center flex-shrink-0';
                submitBtn.className = 'sp-btn-primary inline-flex items-center justify-center gap-1.5 px-4 py-2 rounded-xl text-xs font-semibold transition-all cursor-pointer disabled:opacity-65 disabled:cursor-wait';
                defaultSubmitLabel = 'Simpan Berkas';
            } else {
                modeLabelEl.textContent = 'Unggah Berkas';
                modeLabelEl.className = 'text-[10.5px] font-bold uppercase tracking-wider text-slate-400';
                iconTile.className = 'w-9 h-9 rounded-xl bg-slate-100 text-slate-900 ring-1 ring-slate-200/80 flex items-center justify-center flex-shrink-0';
                submitBtn.className = 'sp-btn-primary inline-flex items-center justify-center gap-1.5 px-4 py-2 rounded-xl text-xs font-semibold transition-all cursor-pointer disabled:opacity-65 disabled:cursor-wait';
                defaultSubmitLabel = 'Unggah Berkas';
            }
            submitBtn.disabled = false;
            submitText.textContent = defaultSubmitLabel;

            if (config.revisionNote) {
                revText.textContent = config.revisionNote;
                revBox.classList.remove('hidden');
            } else {
                revBox.classList.add('hidden');
                revText.textContent = '';
            }

            if (config.templateUrl) {
                tplLink.href = config.templateUrl;
                tplLink.classList.remove('hidden');
                tplLink.classList.add('inline-flex');
            } else {
                tplLink.classList.add('hidden');
                tplLink.classList.remove('inline-flex');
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
                dropZone.classList.add('border-[#FF4D00]', 'bg-[#FFF8F4]');
            });
        });
        ['dragleave', 'drop'].forEach(evtName => {
            dropZone.addEventListener(evtName, e => {
                e.preventDefault();
                e.stopPropagation();
                dropZone.classList.remove('border-[#FF4D00]', 'bg-[#FFF8F4]');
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
