<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>{{ $title }}</title>
    <style>
        @page {
            margin: 50px 25px;
        }
        
        body {
            font-family: 'DejaVu Sans', Arial, sans-serif;
            font-size: 12px;
            line-height: 1.4;
            color: #333;
        }
        
        .header {
            text-align: center;
            margin-bottom: 30px;
            border-bottom: 2px solid #3b82f6;
            padding-bottom: 20px;
        }
        
        .header h1 {
            color: #1e40af;
            margin: 0;
            font-size: 24px;
        }
        
        .header .subtitle {
            color: #6b7280;
            font-size: 14px;
            margin-top: 5px;
        }
        
        .info-box {
            background-color: #eff6ff;
            border: 1px solid #bfdbfe;
            border-radius: 8px;
            padding: 15px;
            margin-bottom: 25px;
        }
        
        .info-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 15px;
            margin-bottom: 15px;
        }
        
        .info-item {
            padding: 8px;
            background-color: white;
            border-radius: 6px;
            border: 1px solid #dbeafe;
        }
        
        .info-label {
            font-weight: 600;
            color: #1e40af;
            font-size: 11px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-bottom: 3px;
        }
        
        .info-value {
            color: #111827;
            font-size: 14px;
            font-weight: 600;
        }
        
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 25px;
        }
        
        table th {
            background-color: #3b82f6;
            color: white;
            text-align: left;
            padding: 12px 10px;
            font-weight: 600;
            border: 1px solid #2563eb;
        }
        
        table td {
            padding: 10px;
            border: 1px solid #e5e7eb;
            vertical-align: top;
        }
        
        table tr:nth-child(even) {
            background-color: #f8fafc;
        }
        
        .status-badge {
            display: inline-block;
            padding: 4px 10px;
            border-radius: 12px;
            font-size: 11px;
            font-weight: 600;
        }
        
        .status-borrowed {
            background-color: #fef3c7;
            color: #92400e;
            border: 1px solid #fde68a;
        }
        
        .status-available {
            background-color: #d1fae5;
            color: #065f46;
            border: 1px solid #a7f3d0;
        }
        
        .status-missing {
            background-color: #fee2e2;
            color: #991b1b;
            border: 1px solid #fecaca;
        }
        
        .summary-card {
            background-color: white;
            border: 1px solid #e5e7eb;
            border-radius: 8px;
            padding: 12px;
            margin-bottom: 10px;
        }
        
        .summary-card .title {
            font-size: 11px;
            color: #6b7280;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-bottom: 5px;
        }
        
        .summary-card .value {
            font-size: 18px;
            font-weight: 700;
            color: #1e40af;
        }
        
        .summary-card .subtext {
            font-size: 10px;
            color: #6b7280;
            margin-top: 3px;
        }
        
        .footer {
            margin-top: 30px;
            padding-top: 15px;
            border-top: 1px solid #e5e7eb;
            text-align: center;
            color: #6b7280;
            font-size: 10px;
        }
        
        .page-number:after {
            content: "Halaman " counter(page);
        }
        
        .signature-section {
            margin-top: 40px;
            padding-top: 20px;
            border-top: 1px solid #e5e7eb;
        }
        
        .signature-box {
            display: inline-block;
            width: 250px;
            text-align: center;
        }
        
        .signature-line {
            display: block;
            width: 200px;
            border-bottom: 1px solid #333;
            margin: 40px auto 5px;
        }
        
        .logo {
            text-align: center;
            margin-bottom: 10px;
        }
        
        .logo img {
            max-width: 80px;
            height: auto;
        }
        
        .statistics-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 15px;
            margin-bottom: 20px;
        }
        
        @media print {
            .statistics-grid {
                grid-template-columns: repeat(4, 1fr);
            }
        }
        
        .no-data {
            text-align: center;
            padding: 40px;
            color: #6b7280;
            font-style: italic;
        }
    </style>
</head>
<body>
    <!-- Header Section -->
    <div class="header">
        @if(isset($institution) && $institution['logo'])
        <div class="logo">
            <img src="{{ $institution['logo'] }}" alt="Logo Institusi">
        </div>
        @endif
        
        <h1>{{ $title }}</h1>
        <div class="subtitle">
            Periode: {{ $period_text }}
        </div>
        @if(isset($status_text) && $status_text != 'Semua Status')
        <div class="subtitle">
            Filter Status: {{ $status_text }}
        </div>
        @endif
        <div class="subtitle">
            Dicetak: {{ $generated_at }}
        </div>
    </div>
    
    @if(isset($total_borrowed) && $total_borrowed > 0)
    <div class="info-box">
        <div class="info-grid">
            <div class="info-item">
                <div class="info-label">Total Arsip Dipinjam</div>
                <div class="info-value">{{ $total_borrowed }}</div>
            </div>
            <div class="info-item">
                <div class="info-label">Periode Laporan</div>
                <div class="info-value">{{ $period_text }}</div>
            </div>
            <div class="info-item">
                <div class="info-label">Dibuat Oleh</div>
                <div class="info-value">{{ auth()->user()->name ?? 'System' }}</div>
            </div>
            <div class="info-item">
                <div class="info-label">Tanggal Cetak</div>
                <div class="info-value">{{ $generated_at }}</div>
            </div>
        </div>
    </div>
    @endif
    
    <!-- Report Table -->
    @if($type == 'archive-books' && isset($archiveBooks) && $archiveBooks->count() > 0)
    <table>
        <thead>
            <tr>
                <th>No.</th>
                <th>Jenis Arsip</th>
                <th>Buku/Tahun</th>
                <th>No. Registrasi</th>
                <th>Status</th>
                <th>Tanggal Dibuat</th>
                <th>Lokasi</th>
            </tr>
        </thead>
        <tbody>
            @foreach($archiveBooks as $index => $book)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>
                    <div>{{ $book->archiveType->name ?? '-' }}</div>
                    <div style="font-size: 10px; color: #6b7280;">
                        ID: {{ $book->archive_type_id }}
                    </div>
                </td>
                <td>
                    <div>Buku {{ $book->book_number }}/{{ $book->year }}</div>
                    <div style="font-size: 10px; color: #6b7280;">
                        {{ $book->created_at->translatedFormat('d M Y') }}
                    </div>
                </td>
                <td>
                    <div style="text-align: center;">
                        <strong>{{ $book->start_registration_number }}</strong>
                        @if($book->start_registration_number != $book->end_registration_number)
                        <span>-</span>
                        <strong>{{ $book->end_registration_number }}</strong>
                        @endif
                    </div>
                    <div style="font-size: 10px; color: #6b7280; text-align: center;">
                        @if($book->start_registration_number != $book->end_registration_number)
                        {{ $book->end_registration_number - $book->start_registration_number + 1 }} dokumen
                        @else
                        1 dokumen
                        @endif
                    </div>
                </td>
                <td>
                    @if($book->status == 'borrowed')
                        <span class="status-badge status-borrowed">Dipinjam</span>
                    @elseif($book->status == 'available')
                        <span class="status-badge status-available">Tersedia</span>
                    @elseif($book->status == 'missing')
                        <span class="status-badge status-missing">Hilang</span>
                    @else
                        <span class="status-badge">{{ $book->status }}</span>
                    @endif
                </td>
                <td>
                    <div>{{ $book->created_at->translatedFormat('d/m/Y') }}</div>
                    <div style="font-size: 10px; color: #6b7280;">
                        {{ $book->created_at->format('H:i') }}
                    </div>
                </td>
                <td>
                    {{ $book->location ?? 'Belum diatur' }}
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
    
    @elseif($type == 'borrowed-archive-books' && isset($archiveBooks) && $archiveBooks->count() > 0)
    <table>
        <thead>
            <tr>
                <th>No.</th>
                <th>Kode Buku</th>
                <th>Jenis Arsip</th>
                <th>No. Registrasi</th>
                <th>Status</th>
                <th>Terakhir Diupdate</th>
                <th>Operator</th>
            </tr>
        </thead>
        <tbody>
            @foreach($archiveBooks as $index => $book)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>
                    <div>Buku {{ $book->book_number }}/{{ $book->year }}</div>
                    <div style="font-size: 10px; color: #6b7280;">
                        ID: {{ $book->id }}
                    </div>
                </td>
                <td>
                    <div>{{ $book->archiveType->name ?? '-' }}</div>
                    <div style="font-size: 10px; color: #6b7280;">
                        {{ $book->archive_type_id }}
                    </div>
                </td>
                <td style="text-align: center;">
                    <strong>{{ $book->start_registration_number }}</strong>
                    @if($book->start_registration_number != $book->end_registration_number)
                    <span>-</span>
                    <strong>{{ $book->end_registration_number }}</strong>
                    @endif
                </td>
                <td>
                    <span class="status-badge status-borrowed">Dipinjam</span>
                    @if(isset($loanRequests[$book->id]))
                        <div style="font-size: 9px; color: #92400e; margin-top: 3px;">
                            Sedang dipinjam
                        </div>
                    @endif
                </td>
                <td>
                    <div>{{ $book->updated_at->translatedFormat('d/m/Y') }}</div>
                    <div style="font-size: 10px; color: #6b7280;">
                        {{ $book->updated_at->format('H:i') }}
                    </div>
                </td>
                <td>
                    @if(isset($loanRequests[$book->id]) && $loanRequests[$book->id]->operator)
                        <div>{{ $loanRequests[$book->id]->operator->name }}</div>
                        <div style="font-size: 10px; color: #6b7280;">
                            NIP: {{ $loanRequests[$book->id]->operator->nip ?? '-' }}
                        </div>
                    @else
                        <div>-</div>
                    @endif
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
    
    @else
    <div class="no-data">
        <div style="font-size: 16px; margin-bottom: 10px;">📄</div>
        <div style="font-size: 14px; color: #6b7280;">
            Tidak ada data yang ditemukan untuk periode ini.
        </div>
        <div style="font-size: 12px; color: #9ca3af; margin-top: 5px;">
            Coba dengan periode atau filter yang berbeda.
        </div>
    </div>
    @endif
    
    <!-- Signature Section -->
    @if(isset($archiveBooks) && $archiveBooks->count() > 0)
    <div class="signature-section">
        <div style="display: flex; justify-content: space-between;">
            <div class="signature-box">
                <div class="signature-line"></div>
                <div style="font-size: 11px; color: #6b7280;">
                    Admin Arsip
                </div>
                <div style="font-size: 10px; color: #9ca3af;">
                    {{ \Carbon\Carbon::now()->translatedFormat('d F Y') }}
                </div>
            </div>
            
            <div class="signature-box">
                <div class="signature-line"></div>
                <div style="font-size: 11px; color: #6b7280;">
                    Kepala Unit Arsip
                </div>
                <div style="font-size: 10px; color: #9ca3af;">
                    {{ \Carbon\Carbon::now()->translatedFormat('d F Y') }}
                </div>
            </div>
        </div>
    </div>
    @endif
    
    <!-- Footer -->
    <div class="footer">
        <div class="page-number"></div>
        <div style="margin-top: 5px;">
            {{ $title }} - {{ $institution['name'] ?? 'Sistem Arsip Digital' }}
        </div>
        <div style="font-size: 9px; color: #9ca3af; margin-top: 2px;">
            Dicetak pada {{ $generated_at }}
        </div>
    </div>
</body>
</html>