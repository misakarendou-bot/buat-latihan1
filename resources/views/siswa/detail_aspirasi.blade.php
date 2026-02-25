<!-- resources/views/siswa/aspirasi/detail.blade.php (atau sesuai nama view siswa Anda) -->

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Aspirasi - Pengaduan Sarana</title>
    
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', system-ui, -apple-system, sans-serif;
            background: linear-gradient(135deg, #f0fdf4 0%, #ecfdf5 100%);
            min-height: 100vh;
            color: #1e293b;
        }

        .container {
            max-width: 900px;
            margin: 0 auto;
            padding: 30px 20px;
        }

        .header {
            background: linear-gradient(to right, #16a34a, #22c55e);
            color: white;
            padding: 2.5rem;
            border-radius: 12px;
            margin-bottom: 2rem;
            text-align: center;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        }

        .header h1 {
            font-size: 1.9rem;
            font-weight: 700;
            margin-bottom: 0.5rem;
        }

        .header h3 {
            font-size: 1.4rem;
            margin: 0.5rem 0;
        }

        .card {
            background: white;
            border-radius: 12px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
            border: 1px solid #e2e8f0;
            margin-bottom: 2rem;
            overflow: hidden;
        }

        .card-header {
            background: #f0fdf4;
            padding: 1.25rem 1.5rem;
            border-bottom: 1px solid #e2e8f0;
            font-weight: 600;
            color: #065f46;
            font-size: 1.1rem;
        }

        .card-body {
            padding: 1.75rem;
        }

        .info-item {
            margin-bottom: 1.25rem;
        }

        .info-item strong {
            display: inline-block;
            width: 140px;
            color: #065f46;
        }

        .status-badge {
            padding: 0.4rem 1rem;
            border-radius: 999px;
            font-size: 0.9rem;
            font-weight: 600;
        }

        .status-dikirim  { background: #fef3c7; color: #92400e; }
        .status-diproses { background: #dbeafe; color: #1e40af; }
        .status-selesai  { background: #d1fae5; color: #065f46; }

        .feedback-list,
        .progress-list {
            list-style: none;
        }

        .feedback-item,
        .progress-item {
            background: #f0fdf4;
            padding: 1.2rem;
            border-radius: 8px;
            margin-bottom: 1rem;
            border-left: 4px solid #16a34a;
        }

        .feedback-item time,
        .progress-item time {
            color: #64748b;
            font-size: 0.9rem;
            display: block;
            margin-bottom: 0.4rem;
        }

        .no-update {
            color: #64748b;
            font-style: italic;
            padding: 1rem 0;
        }

        .back-link {
            display: inline-block;
            color: #16a34a;
            font-weight: 500;
            text-decoration: none;
            margin-top: 1.5rem;
            transition: color 0.2s;
        }

        .back-link:hover {
            color: #15803d;
            text-decoration: underline;
        }

        @media (max-width: 768px) {
            .info-item strong {
                display: block;
                width: auto;
                margin-bottom: 0.3rem;
            }
            .header {
                padding: 2rem;
            }
        }
    </style>
</head>
<body>

    <div class="container">
        <div class="header">
            <h1>Detail Aspirasi Anda</h1>
            <h3>{{ $aspirasi->judul }}</h3>
        </div>

        <div class="card">
            <div class="card-header">Informasi Aspirasi</div>
            <div class="card-body">
                <div class="info-item">
                    <strong>Kategori:</strong> {{ optional($aspirasi->kategori)->nama_kategori ?? 'Kategori tidak ditemukan' }}
                </div>
                <div class="info-item">
                    <strong>Isi Aspirasi:</strong><br>
                    <div style="margin-top: 0.5rem; white-space: pre-wrap; line-height: 1.6;">{{ $aspirasi->isi }}</div>
                </div>
                <div class="info-item">
                    <strong>Status:</strong> 
                    <span class="status-badge status-{{ strtolower($aspirasi->status) }}">
                        {{ ucfirst($aspirasi->status) }}
                    </span>
                </div>
                <div class="info-item">
                    <strong>Dikirim pada:</strong> {{ $aspirasi->created_at->format('d M Y H:i') }}
                </div>
            </div>
        </div>

        <div class="card">
            <div class="card-header">Feedback dari Admin</div>
            <div class="card-body">
                @if($aspirasi->feedback->count() > 0)
                    <ul class="feedback-list">
                        @foreach($aspirasi->feedback as $fb)
                            <li class="feedback-item">
                                <time>{{ $fb->created_at->format('d M Y H:i') }}</time>
                                {{ $fb->isi_feedback }}
                            </li>
                        @endforeach
                    </ul>
                @else
                    <p class="no-update">Belum ada feedback dari admin.</p>
                @endif
            </div>
        </div>

        <div class="card">
            <div class="card-header">Progress Update</div>
            <div class="card-body">
                @if($aspirasi->progress->count() > 0)
                    <ul class="progress-list">
                        @foreach($aspirasi->progress as $p)
                            <li class="progress-item">
                                <time>{{ $p->created_at->format('d M Y H:i') }}</time>
                                {{ $p->keterangan }}
                            </li>
                        @endforeach
                    </ul>
                @else
                    <p class="no-update">Belum ada update progres.</p>
                @endif
            </div>
        </div>

        <a href="{{ route('siswa.dashboard') }}" class="back-link">
            ← Kembali ke Dashboard Siswa
        </a>
    </div>

</body>
</html>