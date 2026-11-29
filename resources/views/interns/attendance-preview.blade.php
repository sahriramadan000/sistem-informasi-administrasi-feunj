@extends('layouts.app')

@section('title', 'Export Daftar Hadir PKL - FEB UNJ')
@section('breadcrumb', 'Export Absensi PDF')
@section('page_title', 'Export Daftar Hadir PKL (Landscape Mingguan)')

@push('styles')
<style>
    .a4-sheet-landscape {
        width: 297mm;
        min-height: 210mm;
        background: #ffffff;
        color: #0f172a;
        padding: 9mm 11mm;
        box-sizing: border-box;
        display: flex;
        flex-direction: column;
    }
    @page {
        size: A4 landscape;
        margin: 0;
    }
    @media print {
        body * { visibility: hidden; }
        #a4PreviewArea, #a4PreviewArea * { visibility: visible; }
        #a4PreviewArea {
            position: absolute;
            left: 0;
            top: 0;
            width: 100%;
            background: white;
        }
        .a4-sheet-landscape {
            box-shadow: none !important;
            margin: 0 !important;
            page-break-after: always;
        }
        .a4-sheet-landscape:last-child { page-break-after: auto; }
    }
</style>
@endpush

@section('content')
@php
    $pageCount = count($packedPages);
@endphp
<div class="space-y-5">
    {{-- Top Bar --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
        <div class="flex items-center gap-3">
            <a href="{{ route('interns.dashboard') }}"
                class="w-9 h-9 rounded-xl bg-white border border-gray-200 hover:bg-gray-50 flex items-center justify-center text-gray-600 shadow-2xs">
                <i data-lucide="arrow-left" class="w-4 h-4"></i>
            </a>
            <div>
                <h1 class="text-xl font-extrabold text-gray-900 tracking-tight">Export Daftar Hadir PKL (Landscape Mingguan)</h1>
                <p class="text-xs text-gray-500">
                    <strong>{{ $activeInterns->count() }} siswa aktif</strong> di <strong>{{ $groupedInterns->count() }} penempatan</strong> • <strong>{{ $monthLabel }}</strong> (dikemas otomatis menjadi <strong>{{ $pageCount }} lembar A4</strong>).
                </p>
            </div>
        </div>

        <div class="flex flex-wrap items-center gap-2">
            <button type="button" onclick="window.print()" {{ $activeInterns->isEmpty() ? 'disabled' : '' }}
                class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl bg-white hover:bg-gray-50 disabled:opacity-40 border border-gray-200 text-gray-700 text-xs font-bold cursor-pointer">
                <i data-lucide="printer" class="w-4 h-4"></i>
                <span>Print Langsung</span>
            </button>
            <button type="button" id="btnDownloadBatchPdf" onclick="downloadBatchPdf()" {{ $activeInterns->isEmpty() ? 'disabled' : '' }}
                class="inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-slate-900 hover:bg-black disabled:opacity-40 text-white text-xs font-bold shadow-sm cursor-pointer">
                <i data-lucide="download" class="w-4 h-4"></i>
                <span>Download PDF ({{ $pageCount }} Lembar)</span>
            </button>
        </div>
    </div>

    {{-- Filter Panel --}}
    <div class="bg-white rounded-2xl border border-gray-200/80 p-4 shadow-2xs">
        <form method="GET" action="{{ route('interns.attendance-preview') }}" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3 items-end">
            <div>
                <label class="block text-[11px] font-bold text-gray-600 mb-1">Bulan</label>
                <select name="month" class="w-full px-3 py-2 text-xs bg-gray-50 border border-gray-200 rounded-xl font-semibold">
                    @foreach ($monthNamesId as $mNum => $mName)
                        <option value="{{ $mNum }}" {{ $month === $mNum ? 'selected' : '' }}>{{ $mName }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-[11px] font-bold text-gray-600 mb-1">Tahun</label>
                <select name="year" class="w-full px-3 py-2 text-xs bg-gray-50 border border-gray-200 rounded-xl font-semibold">
                    @for ($y = now()->year - 1; $y <= now()->year + 2; $y++)
                        <option value="{{ $y }}" {{ $year === $y ? 'selected' : '' }}>{{ $y }}</option>
                    @endfor
                </select>
            </div>
            <div>
                <label class="block text-[11px] font-bold text-gray-600 mb-1">Filter Penempatan PKL</label>
                <select name="placement_unit" class="w-full px-3 py-2 text-xs bg-gray-50 border border-gray-200 rounded-xl font-semibold">
                    <option value="">Semua Penempatan ({{ $units->count() }})</option>
                    @foreach ($units as $u)
                        <option value="{{ $u }}" {{ $placementUnit === $u ? 'selected' : '' }}>{{ $u }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <button type="submit" class="w-full px-4 py-2 rounded-xl bg-slate-900 hover:bg-black text-white text-xs font-bold cursor-pointer">Tampilkan Preview</button>
            </div>
        </form>
    </div>

    {{-- A4 Landscape Live Preview Stage --}}
    @if ($activeInterns->isEmpty())
        <div class="bg-white rounded-2xl border border-gray-200/80 p-12 text-center shadow-2xs">
            <h3 class="text-sm font-bold text-gray-900">Tidak ada siswa PKL aktif di {{ $monthLabel }}</h3>
            <p class="text-xs text-gray-500 mt-1">Pilih bulan lain di atas atau tambahkan peserta dengan jadwal aktif pada bulan tersebut.</p>
        </div>
    @else
        <div class="bg-slate-800/95 rounded-3xl p-4 sm:p-8 overflow-x-auto">
            <div id="a4PreviewArea" class="flex flex-col items-center gap-8">
                @foreach ($packedPages as $pIdx => $page)
                    <div class="a4-sheet-landscape rounded-sm shadow-2xl text-[10px] leading-tight">
                        <div>
                            {{-- Boxed Header (Selalu tampil di setiap halaman, gaya ISO + Logo UNJ + Aksen Orange FEB) --}}
                            <table style="table-layout: fixed;" class="w-full border-collapse border border-slate-800 mb-3 bg-white">
                                <tbody>
                                    <tr>
                                        <td rowspan="3" style="width: 72px; background-color: #FFFFFF;" class="border border-slate-800 p-1.5 text-center align-middle bg-white">
                                            <img src="{{ asset('logo-unj.png') }}" alt="Logo UNJ" class="w-11 h-11 object-contain mx-auto">
                                        </td>
                                        <td rowspan="2" class="border border-slate-800 px-3 py-1.5 text-center align-middle bg-white">
                                            <div class="text-[14px] font-extrabold uppercase tracking-wider text-slate-900">
                                                DAFTAR HADIR SISWA PKL
                                            </div>
                                        </td>
                                        <td style="width: 72px;" class="border border-slate-800 px-2 py-1 text-[8.5px] font-bold text-slate-700 bg-slate-50">Penempatan</td>
                                        <td style="width: 10px;" class="border border-slate-800 px-1 py-1 text-[8.5px] text-center font-bold bg-slate-50">:</td>
                                        <td style="width: 125px;" class="border border-slate-800 px-2 py-1 text-[8.5px] font-bold text-slate-900">{{ $page['unit_name'] }}</td>
                                    </tr>
                                    <tr>
                                        <td class="border border-slate-800 px-2 py-1 text-[8.5px] font-bold text-slate-700 bg-slate-50">Periode</td>
                                        <td class="border border-slate-800 px-1 py-1 text-[8.5px] text-center font-bold bg-slate-50">:</td>
                                        <td class="border border-slate-800 px-2 py-1 text-[8.5px] font-semibold text-slate-900">{{ $monthLabel }}</td>
                                    </tr>
                                    <tr>
                                        <td class="border border-slate-800 px-3 py-1 text-center align-middle bg-[#FF4D00] text-white">
                                            <span class="text-[9.5px] font-extrabold uppercase tracking-widest">
                                                FAKULTAS EKONOMI DAN BISNIS • UNIVERSITAS NEGERI JAKARTA
                                            </span>
                                        </td>
                                        <td class="border border-slate-800 px-2 py-1 text-[8.5px] font-bold text-slate-700 bg-slate-50">Halaman</td>
                                        <td class="border border-slate-800 px-1 py-1 text-[8.5px] text-center font-bold bg-slate-50">:</td>
                                        <td class="border border-slate-800 px-2 py-1 text-[8.5px] font-bold text-slate-900">{{ $pIdx + 1 }} / {{ $pageCount }}</td>
                                    </tr>
                                </tbody>
                            </table>

                            {{-- Stacked Weekly Tables --}}
                            <div class="space-y-3">
                                @foreach ($page['weeks'] as $wk)
                                    @php $chunkDays = $wk['days']; @endphp
                                    <div>
                                        {{-- Weekly Sub-Header (Dark Slate Pekat) --}}
                                        <div style="background-color: #1E293B; color: #FFFFFF; border-color: #1E293B;" class="flex items-center justify-between px-2.5 py-1 rounded-t-xs border border-b-0">
                                            <span class="text-[9.5px] font-extrabold uppercase tracking-wide">
                                                Minggu ke-{{ $wk['week_num'] }}
                                            </span>
                                            <span style="color: #FFFFFF;" class="text-[9px] font-semibold">
                                                {{ $chunkDays[0]['date_str'] }} – {{ end($chunkDays)['date_str'] }}
                                            </span>
                                        </div>

                                        <table style="table-layout: fixed;" class="w-full border-collapse border border-slate-400 text-[8.5px]">
                                            <thead>
                                                <tr style="background-color: #E2E8F0; color: #0F172A;">
                                                    <th rowspan="2" style="width: 28px;" class="border border-slate-400 py-1 px-1 text-center font-bold">No</th>
                                                    <th rowspan="2" style="width: 155px;" class="border border-slate-400 py-1 px-1.5 text-center font-bold">Nama Peserta</th>
                                                    <th rowspan="2" style="width: 140px;" class="border border-slate-400 py-1 px-1.5 text-center font-bold">Asal Sekolah</th>
                                                    <th rowspan="2" style="width: 34px;" class="border border-slate-400 py-1 px-1 text-center font-bold">Ket</th>
                                                    @foreach ($chunkDays as $cd)
                                                        <th colspan="2" class="border border-slate-400 py-1 px-1 text-center text-[8px] font-bold">
                                                            {{ $cd['short_header'] }}
                                                        </th>
                                                    @endforeach
                                                </tr>
                                                <tr class="text-[7.5px]">
                                                    @foreach ($chunkDays as $cd)
                                                        <th style="background-color: #ECFDF5; color: #065F46;" class="border border-slate-400 py-0.5 text-center font-bold">Masuk</th>
                                                        <th style="background-color: #EFF6FF; color: #1E40AF;" class="border border-slate-400 py-0.5 text-center font-bold">Pulang</th>
                                                    @endforeach
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach ($page['interns'] as $i => $intern)
                                                    <tr class="{{ $i % 2 === 1 ? 'bg-slate-50/40' : 'bg-white' }}">
                                                        <td rowspan="2" class="border border-slate-400 py-1 px-1 text-center font-bold text-slate-700 align-middle">{{ $i + 1 }}</td>
                                                        <td rowspan="2" class="border border-slate-400 py-1 px-1.5 font-bold text-slate-900 align-middle">{{ $intern->name }}</td>
                                                        <td rowspan="2" style="color: #000000;" class="border border-slate-400 py-1 px-1.5 text-[8px] font-medium align-middle">{{ $intern->school_name }}</td>
                                                        <td class="border border-slate-400 py-1 px-1 text-center font-semibold bg-slate-100/70 text-slate-700 text-[7px]">Jam</td>
                                                        @foreach ($chunkDays as $cd)
                                                            <td class="border border-slate-400 py-1.5"></td>
                                                            <td class="border border-slate-400 py-1.5"></td>
                                                        @endforeach
                                                    </tr>
                                                    <tr class="{{ $i % 2 === 1 ? 'bg-slate-50/40' : 'bg-white' }}">
                                                        <td class="border border-slate-400 py-1 px-1 text-center font-semibold bg-slate-100/70 text-slate-700 text-[7px]">TTD</td>
                                                        @foreach ($chunkDays as $cd)
                                                            <td class="border border-slate-400 py-2"></td>
                                                            <td class="border border-slate-400 py-2"></td>
                                                        @endforeach
                                                    </tr>
                                                @endforeach
                                            </tbody>
                                        </table>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                        {{-- Footer & TTD Penanggung Jawab (Hanya di halaman terakhir tiap Penempatan) --}}
                        @if ($page['is_last_for_unit'])
                            <div class="mt-4 pt-2 flex justify-between items-start text-[9.5px]">
                                <p class="text-[8px] text-slate-500 italic">
                                    * Baris "Jam": isi jam datang &amp; pulang; Baris "TTD": tanda tangan masuk &amp; pulang peserta.
                                </p>
                                <div class="w-64 text-left">
                                    <p class="text-slate-700">Jakarta, ................................ {{ $year }}</p>
                                    <p class="font-semibold text-slate-800 mt-0.5">Mengetahui,</p>
                                    <p class="font-bold text-slate-900">Penanggung Jawab / Koordinator</p>
                                    <div style="height: 82px;"></div>
                                    <p class="font-bold text-slate-900">( ................................................ )</p>
                                </div>
                            </div>
                        @endif
                    </div>
                @endforeach
            </div>
        </div>
    @endif
</div>
@endsection

@push('scripts')
<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf-autotable/3.8.2/jspdf.plugin.autotable.min.js"></script>
<script>
    const INTERNS_DATA = @json($activeInterns->values());
    const PACKED_PAGES = @json($packedPages);
    const MONTH_LABEL = @json($monthLabel);
    const EXPORT_MONTH = @json($month);
    const EXPORT_YEAR = @json($year);
    const EXPORT_UNIT = @json($placementUnit);
    const LOGO_UNJ_URL = @json(asset('logo-unj.png'));

    function loadImageAsDataUrl(url) {
        return new Promise((resolve) => {
            const img = new Image();
            img.crossOrigin = 'anonymous';
            img.onload = () => {
                try {
                    const c = document.createElement('canvas');
                    c.width = img.naturalWidth || img.width;
                    c.height = img.naturalHeight || img.height;
                    c.getContext('2d').drawImage(img, 0, 0);
                    resolve(c.toDataURL('image/png'));
                } catch (_) {
                    resolve(null);
                }
            };
            img.onerror = () => resolve(null);
            img.src = url;
        });
    }

    async function downloadBatchPdf() {
        if (!PACKED_PAGES.length || typeof window.jspdf === 'undefined') return;

        const logoDataUrl = await loadImageAsDataUrl(LOGO_UNJ_URL);
        const { jsPDF } = window.jspdf;
        const doc = new jsPDF({ orientation: 'landscape', unit: 'mm', format: 'a4' });
        const totalPages = PACKED_PAGES.length;

        PACKED_PAGES.forEach((page, pIdx) => {
            if (pIdx > 0) doc.addPage();

            // Boxed Header (tampil di setiap halaman)
            const hx = 11, hy = 10, hw = 275;
            const col1W = 20, col3W = 62;
            const col2W = hw - col1W - col3W;
            const r1H = 6, r2H = 6, r3H = 5.5, totalH = r1H + r2H + r3H;

            doc.setDrawColor(30, 41, 59);
            doc.setLineWidth(0.3);
            doc.setFillColor(255, 255, 255);
            doc.rect(hx, hy, col1W, totalH, 'FD');
            if (logoDataUrl) {
                doc.addImage(logoDataUrl, 'PNG', hx + 3.5, hy + 2.2, 13, 13);
            }

            doc.setFillColor(255, 255, 255);
            doc.rect(hx + col1W, hy, col2W, r1H + r2H, 'FD');
            doc.setFont('helvetica', 'bold');
            doc.setFontSize(12);
            doc.setTextColor(15, 23, 42);
            doc.text('DAFTAR HADIR SISWA PKL', hx + col1W + col2W / 2, hy + 7.5, { align: 'center' });

            doc.setFillColor(255, 77, 0);
            doc.rect(hx + col1W, hy + r1H + r2H, col2W, r3H, 'FD');
            doc.setFont('helvetica', 'bold');
            doc.setFontSize(7.5);
            doc.setTextColor(255, 255, 255);
            doc.text('FAKULTAS EKONOMI DAN BISNIS • UNIVERSITAS NEGERI JAKARTA', hx + col1W + col2W / 2, hy + r1H + r2H + 3.8, { align: 'center' });

            const rx = hx + col1W + col2W;
            const metaRows = [
                ['Penempatan', page.unit_name, false],
                ['Periode', MONTH_LABEL, false],
                ['Halaman', `${pIdx + 1} / ${totalPages}`, false],
            ];
            const rowHs = [r1H, r2H, r3H];
            let ry = hy;
            metaRows.forEach(([lbl, val, isAccent], mIdx) => {
                const rh = rowHs[mIdx];
                doc.setFillColor(248, 250, 252);
                doc.rect(rx, ry, 23, rh, 'FD');
                doc.setFillColor(255, 255, 255);
                doc.rect(rx + 23, ry, col3W - 23, rh, 'FD');
                doc.setFont('helvetica', 'bold');
                doc.setFontSize(7);
                doc.setTextColor(51, 65, 85);
                doc.text(`${lbl} :`, rx + 2, ry + rh / 2 + 1.1);
                doc.setFont('helvetica', 'bold');
                doc.setTextColor(15, 23, 42);
                doc.text(String(val), rx + 25, ry + rh / 2 + 1.1);
                ry += rh;
            });

            let curY = hy + totalH + 4;

            page.weeks.forEach((wk) => {
                const chunkDays = wk.days;
                const rangeStr = `${chunkDays[0].date_str} – ${chunkDays[chunkDays.length - 1].date_str}`;

                doc.setFillColor(30, 41, 59);
                doc.setDrawColor(30, 41, 59);
                doc.setLineWidth(0.2);
                doc.rect(11, curY, 275, 5.5, 'FD');
                doc.setFont('helvetica', 'bold');
                doc.setFontSize(7.8);
                doc.setTextColor(255, 255, 255);
                doc.text(`MINGGU KE-${wk.week_num}`, 13.5, curY + 3.8);
                doc.setFont('helvetica', 'normal');
                doc.setFontSize(7.3);
                doc.setTextColor(255, 255, 255);
                doc.text(rangeStr, 283.5, curY + 3.8, { align: 'right' });

                const row1 = [
                    { content: 'No', rowSpan: 2, styles: { halign: 'center', valign: 'middle', fillColor: [226, 232, 240] } },
                    { content: 'Nama Peserta', rowSpan: 2, styles: { halign: 'center', valign: 'middle', fillColor: [226, 232, 240] } },
                    { content: 'Asal Sekolah', rowSpan: 2, styles: { halign: 'center', valign: 'middle', fillColor: [226, 232, 240] } },
                    { content: 'Ket', rowSpan: 2, styles: { halign: 'center', valign: 'middle', fillColor: [226, 232, 240] } },
                    ...chunkDays.map(cd => ({ content: cd.short_header, colSpan: 2, styles: { halign: 'center', fontSize: 7, fillColor: [226, 232, 240] } }))
                ];
                const row2 = chunkDays.flatMap(() => [
                    { content: 'Masuk', styles: { halign: 'center', fontSize: 6.3, fillColor: [236, 253, 245], textColor: [6, 95, 70] } },
                    { content: 'Pulang', styles: { halign: 'center', fontSize: 6.3, fillColor: [239, 246, 255], textColor: [30, 64, 175] } },
                ]);

                const bodyRows = [];
                page.interns.forEach((intern, idx) => {
                    const rowFill = (idx % 2 === 1) ? [248, 250, 252] : [255, 255, 255];
                    bodyRows.push([
                        { content: String(idx + 1), rowSpan: 2, styles: { halign: 'center', valign: 'middle', fontStyle: 'bold', fillColor: rowFill } },
                        { content: intern.name, rowSpan: 2, styles: { valign: 'middle', fontStyle: 'bold', fillColor: rowFill } },
                        { content: intern.school_name, rowSpan: 2, styles: { valign: 'middle', fontSize: 6.8, textColor: [0, 0, 0], fillColor: rowFill } },
                        { content: 'Jam', styles: { halign: 'center', fillColor: [241, 245, 249], fontSize: 6.5 } },
                        ...chunkDays.flatMap(() => [{ content: '', styles: { fillColor: rowFill } }, { content: '', styles: { fillColor: rowFill } }])
                    ]);
                    bodyRows.push([
                        { content: 'TTD', styles: { halign: 'center', fillColor: [241, 245, 249], fontSize: 6.5 } },
                        ...chunkDays.flatMap(() => [{ content: '', styles: { fillColor: rowFill } }, { content: '', styles: { fillColor: rowFill } }])
                    ]);
                });

                const fixedLeftW = 7 + 38 + 34 + 8.5;
                const dayColCount = chunkDays.length * 2;
                const dayColW = (275 - fixedLeftW) / dayColCount;
                const colStyles = {
                    0: { cellWidth: 7 },
                    1: { cellWidth: 38 },
                    2: { cellWidth: 34 },
                    3: { cellWidth: 8.5 },
                };
                for (let c = 0; c < dayColCount; c++) {
                    colStyles[4 + c] = { cellWidth: dayColW };
                }

                doc.autoTable({
                    startY: curY + 5.5,
                    tableWidth: 275,
                    margin: { top: 10, left: 11, right: 11, bottom: 8 },
                    head: [row1, row2],
                    body: bodyRows,
                    theme: 'grid',
                    styles: { font: 'helvetica', fontSize: 7, cellPadding: { top: 1.35, right: 1, bottom: 1.35, left: 1 }, lineColor: [148, 163, 184], lineWidth: 0.2, textColor: [15, 23, 42] },
                    headStyles: { fillColor: [226, 232, 240], textColor: [15, 23, 42], fontStyle: 'bold' },
                    columnStyles: colStyles,
                });

                curY = doc.lastAutoTable.finalY + 3.5;
            });

            if (page.is_last_for_unit) {
                const sigY = Math.min(168, curY + 4);
                doc.setFontSize(7.3);
                doc.setFont('helvetica', 'italic');
                doc.setTextColor(100, 116, 139);
                doc.text('* Baris "Jam": isi jam datang & pulang; Baris "TTD": tanda tangan masuk & pulang peserta.', 11, sigY);
                doc.setFontSize(8);
                doc.setFont('helvetica', 'normal');
                doc.setTextColor(51, 65, 85);
                doc.text(`Jakarta, ................................ ${EXPORT_YEAR}`, 214, sigY);
                doc.setFont('helvetica', 'normal');
                doc.setTextColor(30, 41, 59);
                doc.text('Mengetahui,', 214, sigY + 4.5);
                doc.setFont('helvetica', 'bold');
                doc.setTextColor(15, 23, 42);
                doc.text('Penanggung Jawab / Koordinator', 214, sigY + 8.5);
                doc.setFont('helvetica', 'normal');
                doc.text('( ................................................ )', 214, sigY + 30);
            }
        });

        const safeMonth = MONTH_LABEL.replace(/\s+/g, '_');
        doc.save(`Daftar_Hadir_PKL_Mingguan_${safeMonth}.pdf`);

        try {
            const token = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
            fetch(@json(route('interns.log-export')), {
                method: 'POST',
                keepalive: true,
                headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': token, 'Accept': 'application/json' },
                body: JSON.stringify({
                    month: EXPORT_MONTH,
                    year: EXPORT_YEAR,
                    intern_count: INTERNS_DATA.length,
                    placement_unit: EXPORT_UNIT || null
                })
            }).catch(() => {});
        } catch (_) {}
    }
</script>
@endpush
