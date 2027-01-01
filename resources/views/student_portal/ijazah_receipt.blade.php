<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tanda Terima Pengambilan Ijazah — {{ $student->nim }}</title>
    <style>
        @page { size: A4; margin: 16mm 18mm; }
        body {
            font-family: 'Times New Roman', Times, serif;
            color: #111827;
            font-size: 12pt;
            line-height: 1.45;
            margin: 0;
            background: #f3f4f6;
            -webkit-print-color-adjust: exact;
            print-color-adjust: exact;
        }
        .sheet {
            max-width: 210mm;
            margin: 20px auto;
            background: #fff;
            padding: 18mm 18mm;
            box-shadow: 0 4px 20px rgba(0,0,0,0.08);
            box-sizing: border-box;
            -webkit-print-color-adjust: exact;
            print-color-adjust: exact;
        }
        .sheet.sheet-full-page {
            min-height: 297mm;
            padding-top: 48mm;
            padding-bottom: 24mm;
            background-size: 100% 100%;
            background-repeat: no-repeat;
            background-position: top center;
        }
        .toolbar { max-width: 210mm; margin: 16px auto 0; display: flex; justify-content: space-between; align-items: center; font-family: system-ui, sans-serif; }
        .btn { padding: 10px 18px; border-radius: 10px; font-size: 13px; font-weight: 700; cursor: pointer; border: none; text-decoration: none; }
        .btn-primary { background: #ea580c; color: #fff; }
        .btn-ghost { background: #fff; color: #374151; border: 1px solid #d1d5db; }
        .kop { display: flex; align-items: center; gap: 14px; border-bottom: 3px double #111827; padding-bottom: 10px; margin-bottom: 16px; }
        .kop img { width: 64px; height: 64px; object-fit: contain; }
        .kop-img-wrap { width: 100%; margin-bottom: 14px; text-align: center; }
        .kop-img-wrap img { width: 100%; max-height: 44mm; object-fit: contain; display: block; margin: 0 auto; }
        .kop-text { flex: 1; text-align: center; }
        .kop-text .uni { font-size: 13pt; font-weight: bold; text-transform: uppercase; }
        .kop-text .fak { font-size: 14pt; font-weight: bold; text-transform: uppercase; }
        .kop-text .addr { font-size: 9.5pt; color: #374151; }
        .title-box { text-align: center; margin: 14px 0 18px; }
        .title-box h1 { font-size: 13.5pt; margin: 0; text-transform: uppercase; text-decoration: underline; }
        .receipt-code { display: inline-block; margin-top: 6px; padding: 3px 12px; border: 1px solid #111827; font-family: monospace; font-size: 11pt; font-weight: bold; }
        table.meta { width: 100%; border-collapse: collapse; margin-bottom: 16px; font-size: 11pt; }
        table.meta td { padding: 3px 4px; vertical-align: top; }
        table.meta td.label { width: 165px; font-weight: bold; }
        table.docs { width: 100%; border-collapse: collapse; margin-bottom: 18px; font-size: 10.5pt; }
        table.docs th, table.docs td { border: 1px solid #374151; padding: 6px 8px; }
        table.docs th { background: #f3f4f6; text-align: left; }
        .sig-grid { display: flex; justify-content: space-between; margin-top: 28px; font-size: 11pt; }
        .sig-col { width: 45%; text-align: center; }
        .sig-space { height: 64px; }
        .note { font-size: 9.5pt; color: #374151; border-top: 1px dashed #9ca3af; padding-top: 8px; margin-top: 22px; }
        @media print {
            @page { size: A4; margin: {{ ($receiptLetterhead ?? null) && ($receiptLetterheadMode ?? null) === 'full_page' ? '0' : '16mm 18mm' }}; }
            body { background: #fff; }
            .toolbar { display: none !important; }
            .sheet { margin: 0; padding: 0; box-shadow: none; }
            .sheet.sheet-full-page { width: 210mm; min-height: 297mm; padding: 48mm 18mm 24mm; }
        }
    </style>
</head>
<body>
    @php
        $useFullPageKop = isset($receiptLetterhead) && $receiptLetterhead && ($receiptLetterheadMode ?? null) === 'full_page';
        $useHeaderKop = isset($receiptLetterhead) && $receiptLetterhead && ($receiptLetterheadMode ?? null) === 'header';
    @endphp
    <div class="toolbar">
        <a href="{{ route('student.ijazah') }}" class="btn btn-ghost">&larr; Kembali ke Portal</a>
        <button type="button" onclick="window.print()" class="btn btn-primary">Cetak / Simpan sebagai PDF</button>
    </div>

    <div class="sheet {{ $useFullPageKop ? 'sheet-full-page' : '' }}" @if($useFullPageKop) style="background-image: url('{{ $receiptLetterhead->file_url }}');" @endif>
        @if($useFullPageKop)
            {{-- Kop surat & footer sudah tergabung di gambar latar kertas A4 penuh --}}
        @elseif($useHeaderKop)
            <div class="kop-img-wrap">
                <img src="{{ $receiptLetterhead->file_url }}" alt="{{ $receiptLetterhead->name }}">
            </div>
        @else
            <div class="kop">
                <img src="{{ asset('logo-unj.png') }}" alt="Logo UNJ">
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

        <p style="margin-bottom: 12px; font-size: 11pt;">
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
                    <th style="width: 130px; text-align: center;">Status Verifikasi</th>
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

        <div class="sig-grid">
            <div class="sig-col">
                <div>Mengetahui,<br>Petugas Layanan Akademik FEB UNJ</div>
                <div class="sig-space"></div>
                <div><strong>{{ $student->ijazahFinalizer?->name ?? '(.........................................)' }}</strong></div>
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
</body>
</html>
