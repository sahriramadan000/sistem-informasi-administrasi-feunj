@extends('layouts.app')

@section('title', 'Studio TTD Dokumen — ' . $submission->student->name)
@section('page-title', 'Studio TTD Dokumen Mahasiswa')

@section('content')
<div class="space-y-4">
    {{-- Header --}}
    <div class="bg-white rounded-2xl border border-gray-200/80 p-4 shadow-xs flex flex-col sm:flex-row sm:items-center justify-between gap-3">
        <div>
            <div class="text-[11px] font-mono font-bold text-orange-600">{{ $submission->student->nim }} &bull; {{ $submission->student->name }}</div>
            <h1 class="text-base font-extrabold text-gray-900">{{ $submission->document->name }}</h1>
            <p class="text-xs text-gray-500">Geser posisi tanda tangan pada halaman dokumen. TTD asli ditempel di server (Zero-Exposure) dan otomatis menimpa berkas lama di Google Drive.</p>
        </div>
        <a href="{{ route('graduation.verifications.show', ['student' => $submission->student_id, 'stage' => $submission->document->stage === 'ijazah' ? 'ijazah' : 'wisuda']) }}"
            class="px-3.5 py-2 text-xs font-semibold text-gray-700 bg-gray-100 hover:bg-gray-200 rounded-xl self-start sm:self-center">
            &larr; Kembali ke Verifikasi
        </a>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-5 items-start">
        {{-- Left: Interactive Document Canvas --}}
        <div class="lg:col-span-8 bg-white rounded-2xl border border-gray-200/80 p-4 shadow-xs space-y-3">
            <div class="flex items-center justify-between text-xs border-b border-gray-100 pb-2.5">
                <div class="flex items-center gap-2">
                    <button type="button" id="btnPrevPage" class="px-2.5 py-1 rounded-lg bg-gray-100 hover:bg-gray-200 font-semibold disabled:opacity-40" disabled>&larr; Prev</button>
                    <span id="pageIndicator" class="font-bold text-gray-700">Halaman 1 / 1</span>
                    <button type="button" id="btnNextPage" class="px-2.5 py-1 rounded-lg bg-gray-100 hover:bg-gray-200 font-semibold disabled:opacity-40" disabled>Next &rarr;</button>
                </div>
                <span class="text-[11px] text-gray-400">Klik &amp; seret TTD/Stempel di atas dokumen</span>
            </div>

            <div class="relative bg-gray-100 rounded-xl overflow-auto flex justify-center p-4 min-h-[540px]">
                <div id="stageWrapper" class="relative inline-block shadow-lg bg-white select-none">
                    <canvas id="docCanvas" class="block max-w-full h-auto"></canvas>

                    {{-- Draggable Signature Overlay (Watermarked Preview) --}}
                    <div id="sigOverlay"
                        class="hidden absolute cursor-move border-2 border-dashed border-orange-500 bg-orange-50/20 rounded-md p-0.5"
                        style="left: 62%; top: 72%; width: 22%;">
                        <img id="sigPreviewImg" src="" alt="Preview TTD" class="w-full h-auto pointer-events-none block">
                    </div>

                    {{-- Draggable Stamp Overlay --}}
                    <div id="stampOverlay"
                        class="hidden absolute cursor-move border-2 border-dashed border-indigo-500 bg-indigo-50/15 rounded-md p-0.5"
                        style="left: 52%; top: 70%; width: 15%;">
                        <img id="stampPreviewImg" src="" alt="Preview Stempel" class="w-full h-auto pointer-events-none block opacity-90">
                    </div>
                </div>
            </div>
        </div>

        {{-- Right: Controls Panel --}}
        <div class="lg:col-span-4 bg-white rounded-2xl border border-gray-200/80 p-5 shadow-xs space-y-5 text-xs">
            <div>
                <h2 class="text-sm font-bold text-gray-900">Pengaturan TTD &amp; Stempel</h2>
                <p class="text-[11px] text-gray-500 mt-0.5">Pilih pejabat penandatangan dan atur ukuran sebelum menyimpan.</p>
            </div>

            @if($signatories->isEmpty())
                <div class="p-3.5 rounded-xl bg-amber-50 border border-amber-200 text-amber-900">
                    Belum ada Penandatangan (Signatory) aktif dengan berkas TTD yang dapat Anda gunakan. Silakan atur di <strong>Master Penandatangan</strong> terlebih dahulu.
                </div>
            @else
                <div class="space-y-4">
                    <div>
                        <label class="block font-bold text-gray-700 mb-1">Pejabat Penandatangan *</label>
                        <select id="signatorySelect" class="w-full text-xs rounded-xl border-gray-200 focus:border-orange-500">
                            <option value="">-- Pilih Pejabat --</option>
                            @foreach($signatories as $sig)
                                <option value="{{ $sig->id }}"
                                    data-preview="{{ route('graduation.studio.signature-preview', $sig) }}"
                                    {{ $defaultSignatoryId == $sig->id ? 'selected' : '' }}>
                                    {{ $sig->name }} ({{ $sig->position }})
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <div class="flex justify-between font-semibold text-gray-700 mb-1">
                            <span>Ukuran Tanda Tangan</span>
                            <span id="sigWidthLabel">22%</span>
                        </div>
                        <input type="range" id="sigWidthSlider" min="8" max="45" value="22" class="w-full accent-orange-600">
                    </div>

                    @if($stamps->isNotEmpty())
                        <div class="pt-3 border-t border-gray-100 space-y-3">
                            <div>
                                <label class="block font-bold text-gray-700 mb-1">Stempel Resmi (Opsional)</label>
                                <select id="stampSelect" class="w-full text-xs rounded-xl border-gray-200">
                                    <option value="">-- Tanpa Stempel --</option>
                                    @foreach($stamps as $st)
                                        <option value="{{ asset($st->image_path) }}">{{ $st->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div id="stampSizeWrap" class="hidden">
                                <div class="flex justify-between font-semibold text-gray-700 mb-1">
                                    <span>Ukuran Stempel</span>
                                    <span id="stampWidthLabel">15%</span>
                                </div>
                                <input type="range" id="stampWidthSlider" min="8" max="35" value="15" class="w-full accent-indigo-600">
                            </div>
                        </div>
                    @endif

                    <div class="pt-3 border-t border-gray-100">
                        <label class="inline-flex items-start gap-2 cursor-pointer">
                            <input type="checkbox" id="autoApproveCheck" checked class="mt-0.5 rounded border-gray-300 text-emerald-600">
                            <span class="text-gray-700 font-semibold">Sekaligus tandai Softcopy sebagai <strong>Sesuai (Disetujui)</strong></span>
                        </label>
                    </div>

                    <button type="button" id="btnSaveSigned"
                        class="w-full py-3 px-4 text-xs font-extrabold text-white bg-orange-600 hover:bg-orange-700 rounded-xl shadow-xs transition-colors disabled:opacity-50">
                        Simpan TTD &amp; Timpa Dokumen
                    </button>

                    <div id="studioStatus" class="hidden text-center text-[11px] font-semibold text-orange-700 bg-orange-50 border border-orange-200 rounded-xl p-2.5"></div>
                </div>
            @endif
        </div>
    </div>
</div>

{{-- PDF.js & jsPDF for crisp client-side page rendering & PDF assembly --}}
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdf.js/3.11.174/pdf.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
<script>
(() => {
    const sourceUrl = @json(route('graduation.studio.source', $submission));
    const stampUrl = @json(route('graduation.studio.stamp', $submission));
    const saveUrl = @json(route('graduation.studio.save', $submission));
    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content || @json(csrf_token());
    const mimeType = @json($submission->mime_type ?? 'application/pdf');
    const isPdf = mimeType.includes('pdf') || @json(str_ends_with(strtolower($submission->original_filename ?? ''), '.pdf'));

    const canvas = document.getElementById('docCanvas');
    const ctx = canvas.getContext('2d');
    const wrapper = document.getElementById('stageWrapper');
    const sigOverlay = document.getElementById('sigOverlay');
    const sigImg = document.getElementById('sigPreviewImg');
    const stampOverlay = document.getElementById('stampOverlay');
    const stampImg = document.getElementById('stampPreviewImg');

    let pdfDoc = null;
    let currentPage = 1;
    let totalPages = 1;
    let loadedImage = null;

    if (window.pdfjsLib) {
        pdfjsLib.GlobalWorkerOptions.workerSrc = 'https://cdnjs.cloudflare.com/ajax/libs/pdf.js/3.11.174/pdf.worker.min.js';
    }

    async function loadDocument() {
        try {
            if (isPdf) {
                pdfDoc = await pdfjsLib.getDocument(sourceUrl).promise;
                totalPages = pdfDoc.numPages;
                await renderPdfPage(1);
            } else {
                loadedImage = new Image();
                loadedImage.crossOrigin = 'anonymous';
                loadedImage.onload = () => {
                    const maxW = 800;
                    const scale = Math.min(1, maxW / loadedImage.width);
                    canvas.width = Math.round(loadedImage.width * scale);
                    canvas.height = Math.round(loadedImage.height * scale);
                    ctx.drawImage(loadedImage, 0, 0, canvas.width, canvas.height);
                };
                loadedImage.src = sourceUrl;
            }
            updatePageControls();
        } catch (err) {
            setStatus('Gagal memuat dokumen mahasiswa: ' + err.message, true);
        }
    }

    async function renderPdfPage(num) {
        const page = await pdfDoc.getPage(num);
        const viewport = page.getViewport({ scale: 1.35 });
        canvas.width = viewport.width;
        canvas.height = viewport.height;
        await page.render({ canvasContext: ctx, viewport }).promise;
        currentPage = num;
        updatePageControls();
    }

    function updatePageControls() {
        document.getElementById('pageIndicator').textContent = `Halaman ${currentPage} / ${totalPages}`;
        document.getElementById('btnPrevPage').disabled = currentPage <= 1;
        document.getElementById('btnNextPage').disabled = currentPage >= totalPages;
    }

    document.getElementById('btnPrevPage')?.addEventListener('click', () => {
        if (currentPage > 1) renderPdfPage(currentPage - 1);
    });
    document.getElementById('btnNextPage')?.addEventListener('click', () => {
        if (currentPage < totalPages) renderPdfPage(currentPage + 1);
    });

    // Drag helper for overlays
    function makeDraggable(el) {
        let dragging = false, startX = 0, startY = 0, origLeft = 0, origTop = 0;

        el.addEventListener('pointerdown', (e) => {
            dragging = true;
            el.setPointerCapture(e.pointerId);
            startX = e.clientX;
            startY = e.clientY;
            origLeft = el.offsetLeft;
            origTop = el.offsetTop;
        });

        el.addEventListener('pointermove', (e) => {
            if (!dragging) return;
            const rect = wrapper.getBoundingClientRect();
            const nx = Math.max(0, Math.min(rect.width - el.offsetWidth, origLeft + (e.clientX - startX)));
            const ny = Math.max(0, Math.min(rect.height - el.offsetHeight, origTop + (e.clientY - startY)));
            el.style.left = ((nx / rect.width) * 100).toFixed(2) + '%';
            el.style.top = ((ny / rect.height) * 100).toFixed(2) + '%';
        });

        el.addEventListener('pointerup', () => { dragging = false; });
    }
    makeDraggable(sigOverlay);
    makeDraggable(stampOverlay);

    // Signatory selector
    const sigSelect = document.getElementById('signatorySelect');
    function refreshSignaturePreview() {
        const opt = sigSelect?.selectedOptions?.[0];
        if (opt && opt.value) {
            sigImg.src = opt.dataset.preview;
            sigOverlay.classList.remove('hidden');
        } else {
            sigOverlay.classList.add('hidden');
        }
    }
    sigSelect?.addEventListener('change', refreshSignaturePreview);
    refreshSignaturePreview();

    document.getElementById('sigWidthSlider')?.addEventListener('input', (e) => {
        sigOverlay.style.width = e.target.value + '%';
        document.getElementById('sigWidthLabel').textContent = e.target.value + '%';
    });

    const stampSelect = document.getElementById('stampSelect');
    stampSelect?.addEventListener('change', (e) => {
        if (e.target.value) {
            stampImg.src = e.target.value;
            stampOverlay.classList.remove('hidden');
            document.getElementById('stampSizeWrap')?.classList.remove('hidden');
        } else {
            stampOverlay.classList.add('hidden');
            document.getElementById('stampSizeWrap')?.classList.add('hidden');
        }
    });
    document.getElementById('stampWidthSlider')?.addEventListener('input', (e) => {
        stampOverlay.style.width = e.target.value + '%';
        document.getElementById('stampWidthLabel').textContent = e.target.value + '%';
    });

    function setStatus(msg, isError = false) {
        const box = document.getElementById('studioStatus');
        box.textContent = msg;
        box.classList.remove('hidden', 'text-orange-700', 'bg-orange-50', 'border-orange-200', 'text-rose-700', 'bg-rose-50', 'border-rose-200');
        if (isError) {
            box.classList.add('text-rose-700', 'bg-rose-50', 'border-rose-200');
        } else {
            box.classList.add('text-orange-700', 'bg-orange-50', 'border-orange-200');
        }
    }

    async function renderHighResPageCanvas(pageNum) {
        const c = document.createElement('canvas');
        const cx = c.getContext('2d');
        if (isPdf && pdfDoc) {
            const page = await pdfDoc.getPage(pageNum);
            const vp = page.getViewport({ scale: 2.0 });
            c.width = vp.width;
            c.height = vp.height;
            await page.render({ canvasContext: cx, viewport: vp }).promise;
        } else if (loadedImage) {
            c.width = loadedImage.naturalWidth || loadedImage.width;
            c.height = loadedImage.naturalHeight || loadedImage.height;
            cx.drawImage(loadedImage, 0, 0);
        }
        return c;
    }

    document.getElementById('btnSaveSigned')?.addEventListener('click', async () => {
        const sigId = sigSelect?.value;
        if (!sigId) {
            alert('Silakan pilih pejabat penandatangan terlebih dahulu.');
            return;
        }

        const btn = document.getElementById('btnSaveSigned');
        btn.disabled = true;
        setStatus('Menempelkan tanda tangan resmi di server...');

        try {
            const rect = wrapper.getBoundingClientRect();
            const sigRect = sigOverlay.getBoundingClientRect();
            const xPct = (sigRect.left - rect.left + sigRect.width / 2) / rect.width;
            const yPct = (sigRect.top - rect.top + sigRect.height / 2) / rect.height;
            const widthPct = sigRect.width / rect.width;

            // Assemble all pages into final PDF
            const { jsPDF } = window.jspdf;
            let outPdf = null;

            for (let p = 1; p <= totalPages; p++) {
                const pageCanvas = await renderHighResPageCanvas(p);
                let pageDataUrl;

                if (p === currentPage) {
                    // Draw optional stamp onto page canvas before sending to server
                    if (stampSelect && stampSelect.value && !stampOverlay.classList.contains('hidden')) {
                        const stRect = stampOverlay.getBoundingClientRect();
                        const sx = ((stRect.left - rect.left) / rect.width) * pageCanvas.width;
                        const sy = ((stRect.top - rect.top) / rect.height) * pageCanvas.height;
                        const sw = (stRect.width / rect.width) * pageCanvas.width;
                        const sh = (stRect.height / rect.height) * pageCanvas.height;
                        pageCanvas.getContext('2d').drawImage(stampImg, sx, sy, sw, sh);
                    }

                    const pageBlob = await new Promise((res) => pageCanvas.toBlob(res, 'image/jpeg', 0.92));
                    const fd = new FormData();
                    fd.append('page_image', pageBlob, 'page.jpg');
                    fd.append('signatures', JSON.stringify([{
                        signatory_id: Number(sigId),
                        xPct,
                        yPct,
                        widthPct,
                    }]));

                    const stampRes = await fetch(stampUrl, {
                        method: 'POST',
                        headers: { 'X-CSRF-TOKEN': csrfToken, 'Accept': 'application/json' },
                        body: fd,
                    });
                    if (!stampRes.ok) {
                        const errJson = await stampRes.json().catch(() => ({}));
                        throw new Error(errJson.message || 'Gagal menempelkan TTD di server.');
                    }
                    const stampedBlob = await stampRes.blob();
                    pageDataUrl = await new Promise((res) => {
                        const reader = new FileReader();
                        reader.onload = () => res(reader.result);
                        reader.readAsDataURL(stampedBlob);
                    });
                } else {
                    pageDataUrl = pageCanvas.toDataURL('image/jpeg', 0.9);
                }

                const orientation = pageCanvas.width > pageCanvas.height ? 'l' : 'p';
                if (!outPdf) {
                    outPdf = new jsPDF({ orientation, unit: 'px', format: [pageCanvas.width, pageCanvas.height] });
                } else {
                    outPdf.addPage([pageCanvas.width, pageCanvas.height], orientation);
                }
                outPdf.addImage(pageDataUrl, 'JPEG', 0, 0, pageCanvas.width, pageCanvas.height);
            }

            setStatus('Menyimpan & menimpa berkas di Google Drive...');
            const pdfBlob = outPdf.output('blob');
            const saveFd = new FormData();
            saveFd.append('signed_file', pdfBlob, 'signed_document.pdf');
            saveFd.append('signatory_id', sigId);
            saveFd.append('auto_approve', document.getElementById('autoApproveCheck')?.checked ? '1' : '0');

            const saveRes = await fetch(saveUrl, {
                method: 'POST',
                headers: { 'X-CSRF-TOKEN': csrfToken, 'Accept': 'application/json' },
                body: saveFd,
            });
            const saveJson = await saveRes.json();
            if (!saveRes.ok || !saveJson.success) {
                throw new Error(saveJson.message || 'Gagal menyimpan dokumen bertanda tangan.');
            }

            setStatus('Berhasil! Mengarahkan kembali ke halaman verifikasi...');
            window.location.href = saveJson.redirect_url;
        } catch (err) {
            setStatus(err.message, true);
            btn.disabled = false;
        }
    });

    loadDocument();
})();
</script>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    if (typeof $ !== 'undefined' && $.fn.select2) {
        $('#signatorySelect').select2({ placeholder: '-- Pilih Penandatangan --', width: '100%' })
            .on('select2:select select2:clear', function() { this.dispatchEvent(new Event('change')); });
        $('#stampSelect').select2({ placeholder: '-- Tanpa Stempel --', allowClear: true, width: '100%' })
            .on('select2:select select2:clear', function() { this.dispatchEvent(new Event('change')); });
    }
});
</script>
@endpush
@endsection
