<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tanda Terima Pengambilan Ijazah — {{ $student->nim }}</title>
    <style>
        @page {
            size: A4 portrait;
            margin: 0;
        }
        * {
            box-sizing: border-box;
        }
        html, body {
            margin: 0;
            padding: 0;
            background: #e5e7eb;
            font-family: 'Times New Roman', Times, serif;
            color: #111827;
            font-size: 10.5pt;
            line-height: 1.38;
            -webkit-print-color-adjust: exact;
            print-color-adjust: exact;
        }
        .toolbar {
            width: 210mm;
            max-width: calc(100% - 24px);
            margin: 16px auto 0;
            display: flex;
            flex-wrap: wrap;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
            font-family: system-ui, -apple-system, sans-serif;
        }
        .toolbar-info {
            font-size: 12px;
            color: #4b5563;
        }
        .btn {
            padding: 10px 18px;
            border-radius: 10px;
            font-size: 13px;
            font-weight: 700;
            cursor: pointer;
            border: none;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            transition: opacity .15s, background .15s;
        }
        .btn:disabled {
            opacity: 0.65;
            cursor: wait;
        }
        .btn-primary { background: #ea580c; color: #fff; }
        .btn-primary:hover:not(:disabled) { background: #c2410c; }
        .btn-ghost { background: #fff; color: #374151; border: 1px solid #d1d5db; }
        .btn-ghost:hover { background: #f9fafb; }

        .sheet-wrap {
            width: 100%;
            overflow-x: auto;
            padding: 16px 0 32px;
        }

        .sheet {
            width: 210mm;
            height: 297mm;
            margin: 0 auto;
            background: #fff;
            padding: 12mm 16mm 12mm 16mm;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.12);
            display: flex;
            flex-direction: column;
            overflow: hidden;
            position: relative;
        }
        .sheet.sheet-full-page {
            padding: 48mm 16mm 38mm 16mm;
        }
        .sheet-bg {
            position: absolute;
            top: 0;
            left: 0;
            width: 210mm;
            height: 297mm;
            object-fit: fill;
            z-index: 0;
            pointer-events: none;
            user-select: none;
        }
        .sheet-content {
            position: relative;
            z-index: 1;
            flex: 1 1 auto;
            display: flex;
            flex-direction: column;
            min-height: 0;
            transform-origin: top center;
        }
        .sheet-body {
            flex: 0 0 auto;
        }
        .sheet-footer {
            margin-top: auto;
            padding-top: 10px;
            break-inside: avoid;
            page-break-inside: avoid;
        }

        .kop {
            display: flex;
            align-items: center;
            gap: 14px;
            border-bottom: 3px double #111827;
            padding-bottom: 8px;
            margin-bottom: 12px;
        }
        .kop img {
            width: 60px;
            height: 60px;
            object-fit: contain;
        }
        .kop-img-wrap {
            width: 100%;
            margin-bottom: 10px;
            text-align: center;
        }
        .kop-img-wrap img {
            width: 100%;
            max-height: 36mm;
            object-fit: contain;
            display: block;
            margin: 0 auto;
        }
        .kop-text { flex: 1; text-align: center; }
        .kop-text .uni { font-size: 12pt; font-weight: bold; text-transform: uppercase; line-height: 1.25; }
        .kop-text .fak { font-size: 13.5pt; font-weight: bold; text-transform: uppercase; line-height: 1.25; }
        .kop-text .addr { font-size: 9pt; color: #374151; margin-top: 2px; }

        .title-box {
            text-align: center;
            margin: 10px 0 12px;
        }
        .title-box h1 {
            display: inline-block;
            font-size: 12.5pt;
            line-height: 1.25;
            margin: 0;
            padding-bottom: 2px;
            border-bottom: 1.2px solid #111827;
            text-transform: uppercase;
            letter-spacing: 0.01em;
        }
        .receipt-code {
            display: table;
            margin: 7px auto 0;
            padding: 3px 12px;
            border: 1px solid #111827;
            font-family: monospace;
            font-size: 10.5pt;
            font-weight: bold;
            letter-spacing: 0.03em;
        }

        .intro {
            margin: 0 0 10px;
            font-size: 10.5pt;
            text-align: justify;
        }

        table.meta {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 10px;
            font-size: 10.5pt;
        }
        table.meta td {
            padding: 2px 4px;
            vertical-align: top;
        }
        table.meta td.label {
            width: 160px;
            font-weight: bold;
        }

        table.docs {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 12px;
            font-size: 10pt;
        }
        table.docs th, table.docs td {
            border: 1px solid #374151;
            padding: 4.5px 8px;
            line-height: 1.3;
        }
        table.docs th {
            background: #f3f4f6;
            text-align: left;
            font-weight: bold;
        }

        .sig-grid {
            display: flex;
            justify-content: space-between;
            margin-top: 14px;
            font-size: 10.5pt;
        }
        .sig-col {
            width: 45%;
            text-align: center;
        }
        .sig-space {
            height: 50px;
        }

        .note {
            font-size: 9pt;
            color: #374151;
            border-top: 1px dashed #9ca3af;
            padding-top: 8px;
            margin-top: 12px;
            line-height: 1.35;
        }

        @media print {
            .toolbar { display: none !important; }
            .sheet-wrap { padding: 0 !important; }
            .sheet { box-shadow: none !important; margin: 0 !important; }
        }
    </style>
</head>
<body>
    @php
        $useFullPageKop = isset($receiptLetterhead) && $receiptLetterhead && ($receiptLetterheadMode ?? null) === 'full_page';
        $useHeaderKop = isset($receiptLetterhead) && $receiptLetterhead && ($receiptLetterheadMode ?? null) === 'header';
        $pdfFilename = preg_replace('/[^A-Za-z0-9\-_]/', '-', "Tanda-Terima-Ijazah-{$student->nim}-{$student->ijazah_receipt_code}") . '.pdf';
    @endphp
    <div class="toolbar">
        <a href="{{ route('student.ijazah') }}" class="btn btn-ghost">&larr; Kembali ke Portal</a>
        <span class="toolbar-info">Format dokumen: <strong>A4 Portrait (1 Halaman)</strong></span>
        <button type="button" id="downloadPdfBtn" onclick="downloadReceiptPdf()" class="btn btn-primary">
            Unduh PDF (A4)
        </button>
    </div>

    <div class="sheet-wrap">
        <div id="receiptSheet" class="sheet {{ $useFullPageKop ? 'sheet-full-page' : '' }}">
            @if($useFullPageKop)
                <img class="sheet-bg" src="{{ $receiptLetterhead->file_url }}" alt="" crossorigin="anonymous">
            @endif

            <div class="sheet-content" id="receiptContent">
                <div class="sheet-body">
                    @if($useFullPageKop)
                        {{-- Kop surat & footer sudah tergabung di gambar latar kertas A4 penuh --}}
                    @elseif($useHeaderKop)
                        <div class="kop-img-wrap">
                            <img src="{{ $receiptLetterhead->file_url }}" alt="{{ $receiptLetterhead->name }}" crossorigin="anonymous">
                        </div>
                    @else
                        <div class="kop">
                            <img src="{{ asset('logo-unj.png') }}" alt="Logo UNJ" crossorigin="anonymous">
                            <div class="kop-text">
                                <div class="uni">Kementerian Pendidikan Tinggi, Sains, dan Teknologi</div>
                                <div class="uni">Universitas Negeri Jakarta</div>
                                <div class="fak">Fakultas Ekonomi dan Bisnis</div>
                                <div class="addr">Jl. Rawamangun Muka, Jakarta Timur 13220 &bull; Layanan Administrasi Akademik</div>
                            </div>
                        </div>
                    @endif

                    <div class="title-box">
                        <h1>Tanda Terima Verifikasi Pengambilan Ijazah &amp; Transkrip Nilai</h1>
                        <div class="receipt-code">KODE: {{ $student->ijazah_receipt_code }}</div>
                    </div>

                    <p class="intro">
                        Menerangkan bahwa mahasiswa di bawah ini telah menyelesaikan dan dinyatakan <strong>LENGKAP &amp; VALID</strong> pada seluruh persyaratan berkas pengambilan Ijazah dan Transkrip Nilai:
                    </p>

                    <table class="meta">
                        <tr><td class="label">Nama Lengkap</td><td>: {{ $student->name }}</td></tr>
                        <tr><td class="label">NIM</td><td>: {{ $student->nim }}</td></tr>
                        <tr><td class="label">Program Studi</td><td>: {{ $student->studyProgram?->full_label ?? $student->degree_level }}</td></tr>
                        <tr><td class="label">Periode Lulusan</td><td>: {{ $student->graduationPeriod?->name ?? '-' }}</td></tr>
                        <tr><td class="label">Tanggal Lulus</td><td>: {{ $student->graduation_date?->translatedFormat('d F Y') ?? '-' }}</td></tr>
                        <tr><td class="label">Tanggal Pengesahan</td><td>: {{ $student->ijazah_finalized_at?->translatedFormat('d F Y, H:i') }} WIB</td></tr>
                    </table>

                    <table class="docs">
                        <thead>
                            <tr>
                                <th style="width: 34px; text-align: center;">No</th>
                                <th>Persyaratan Dokumen</th>
                                <th style="width: 125px; text-align: center;">Status Verifikasi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($documents as $idx => $doc)
                                @php $sub = $submissions->get($doc->id); @endphp
                                <tr>
                                    <td style="text-align: center;">{{ $idx + 1 }}</td>
                                    <td>{{ $doc->name }}</td>
                                    <td style="text-align: center; font-weight: bold;">
                                        {{ ($sub && $sub->isFullyApproved($doc)) ? 'TERVERIFIKASI' : '-' }}
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="sheet-footer">
                    <div class="sig-grid">
                        <div class="sig-col">
                            <div>Mengetahui,<br>Petugas Layanan Akademik FEB UNJ</div>
                            <div class="sig-space"></div>
                            <div><strong>(.............................................)</strong></div>
                        </div>
                        <div class="sig-col">
                            <div>Jakarta, .................................<br>Yang Menerima Ijazah &amp; Transkrip,</div>
                            <div class="sig-space"></div>
                            <div><strong>{{ $student->name }}</strong><br>NIM. {{ $student->nim }}</div>
                        </div>
                    </div>

                    <div class="note">
                        <strong>Catatan Penting:</strong> Tunjukkan Tanda Terima Digital ini (cetak/PDF) beserta kartu identitas asli (KTP/KTM) saat mengambil fisik Ijazah &amp; Transkrip Nilai di Loket Akademik FEB UNJ. Setelah fisik Ijazah diserahkan, akun portal ini akan dinonaktifkan secara otomatis.
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/1.4.1/html2canvas.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
    <script>
        var PDF_FILENAME = @json($pdfFilename);

        function fitToSingleA4() {
            var sheet = document.getElementById('receiptSheet');
            var content = document.getElementById('receiptContent');
            if (!sheet || !content) return;

            content.style.transform = '';
            content.style.width = '';
            content.style.marginLeft = '';

            var style = window.getComputedStyle(sheet);
            var availableHeight = sheet.clientHeight - parseFloat(style.paddingTop) - parseFloat(style.paddingBottom);
            var bodyEl = content.querySelector('.sheet-body');
            var footerEl = content.querySelector('.sheet-footer');
            var neededHeight = (bodyEl ? bodyEl.scrollHeight : 0) + (footerEl ? footerEl.scrollHeight : 0);

            if (availableHeight > 0 && neededHeight > availableHeight) {
                var scale = Math.max(0.65, (availableHeight / neededHeight) * 0.99);
                content.style.transform = 'scale(' + scale.toFixed(4) + ')';
                content.style.width = (100 / scale).toFixed(2) + '%';
                content.style.marginLeft = ((1 - (1 / scale)) * 50).toFixed(2) + '%';
            }
        }

        function waitForImages(container) {
            var imgs = Array.prototype.slice.call(container.querySelectorAll('img'));
            return Promise.all(imgs.map(function (img) {
                if (img.complete) return Promise.resolve();
                return new Promise(function (resolve) {
                    img.addEventListener('load', resolve, { once: true });
                    img.addEventListener('error', resolve, { once: true });
                });
            }));
        }

        async function downloadReceiptPdf() {
            var btn = document.getElementById('downloadPdfBtn');
            var sheet = document.getElementById('receiptSheet');
            if (!sheet || !btn) return;

            if (typeof window.html2canvas === 'undefined' || !window.jspdf || !window.jspdf.jsPDF) {
                alert('Pustaka pembuat PDF belum termuat. Periksa koneksi internet Anda lalu muat ulang halaman.');
                return;
            }

            var originalText = btn.textContent;
            btn.disabled = true;
            btn.textContent = 'Menyiapkan PDF...';

            var prevShadow = sheet.style.boxShadow;
            try {
                await waitForImages(sheet);
                fitToSingleA4();
                sheet.style.boxShadow = 'none';

                var canvas = await window.html2canvas(sheet, {
                    scale: 2,
                    useCORS: true,
                    backgroundColor: '#ffffff',
                    width: sheet.offsetWidth,
                    height: sheet.offsetHeight,
                    scrollX: 0,
                    scrollY: 0,
                    windowWidth: sheet.offsetWidth,
                    windowHeight: sheet.offsetHeight
                });

                var jsPDF = window.jspdf.jsPDF;
                var pdf = new jsPDF({
                    orientation: 'portrait',
                    unit: 'mm',
                    format: 'a4',
                    compress: true
                });

                var imgData = canvas.toDataURL('image/png');
                pdf.addImage(imgData, 'PNG', 0, 0, 210, 297, undefined, 'FAST');

                if (typeof window.showSaveFilePicker === 'function') {
                    try {
                        var handle = await window.showSaveFilePicker({
                            suggestedName: PDF_FILENAME,
                            types: [{
                                description: 'PDF Document',
                                accept: { 'application/pdf': ['.pdf'] }
                            }]
                        });
                        var writable = await handle.createWritable();
                        await writable.write(pdf.output('blob'));
                        await writable.close();
                        return;
                    } catch (pickerErr) {
                        if (pickerErr && pickerErr.name === 'AbortError') {
                            return;
                        }
                    }
                }

                pdf.save(PDF_FILENAME);
            } catch (err) {
                console.error('PDF generation failed:', err);
                alert('Gagal membuat file PDF. Silakan coba muat ulang halaman dan klik Unduh PDF lagi.');
            } finally {
                sheet.style.boxShadow = prevShadow;
                btn.disabled = false;
                btn.textContent = originalText;
            }
        }

        document.addEventListener('DOMContentLoaded', fitToSingleA4);
        window.addEventListener('load', fitToSingleA4);
    </script>
</body>
</html>
