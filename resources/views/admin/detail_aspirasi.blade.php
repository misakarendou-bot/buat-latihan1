<!-- resources/views/admin/aspirasi/detail.blade.php (atau sesuai nama view Anda) -->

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
            background: linear-gradient(135deg, #f0f4ff 0%, #e6efff 100%);
            min-height: 100vh;
            color: #1e293b;
        }

        .container {
            max-width: 900px;
            margin: 0 auto;
            padding: 30px 20px;
        }

        .header {
            background: linear-gradient(to right, #2563eb, #3b82f6);
            color: white;
            padding: 2rem;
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
            background: #f8fafc;
            padding: 1.25rem 1.5rem;
            border-bottom: 1px solid #e2e8f0;
            font-weight: 600;
            color: #334155;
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
            color: #475569;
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

        .success-message {
            background: #ecfdf5;
            color: #065f46;
            padding: 1rem;
            border-radius: 8px;
            margin-bottom: 1.5rem;
            border-left: 4px solid #10b981;
        }

        textarea {
            width: 100%;
            padding: 0.9rem;
            border: 1px solid #cbd5e1;
            border-radius: 8px;
            font-size: 1rem;
            min-height: 100px;
            resize: vertical;
            margin-bottom: 1rem;
        }

        textarea:focus {
            outline: none;
            border-color: #3b82f6;
            box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.15);
        }

        select {
            width: 100%;
            max-width: 300px;
            padding: 0.75rem 1rem;
            border: 1px solid #cbd5e1;
            border-radius: 8px;
            font-size: 1rem;
            margin-right: 1rem;
        }

        .btn {
            padding: 0.8rem 1.6rem;
            border: none;
            border-radius: 8px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.2s ease;
        }

        .btn-primary {
            background: #2563eb;
            color: white;
        }

        .btn-primary:hover {
            background: #1d4ed8;
            transform: translateY(-1px);
        }

        .feedback-list {
            list-style: none;
        }

        .feedback-item {
            background: #f8fafc;
            padding: 1rem;
            border-radius: 8px;
            margin-bottom: 1rem;
            border-left: 4px solid #3b82f6;
        }

        .feedback-item time {
            color: #64748b;
            font-size: 0.9rem;
            display: block;
            margin-bottom: 0.3rem;
        }

        .back-link {
            display: inline-block;
            color: #2563eb;
            font-weight: 500;
            text-decoration: none;
            margin-top: 1.5rem;
            transition: color 0.2s;
        }

        .back-link:hover {
            color: #1d4ed8;
            text-decoration: underline;
        }

        @media (max-width: 768px) {
            .info-item strong {
                display: block;
                width: auto;
                margin-bottom: 0.3rem;
            }
            .btn, select {
                width: 100%;
                margin-bottom: 1rem;
            }
        }
    </style>
</head>
<body>

    <div class="container">
        <div class="header">
            <h1>Detail Aspirasi / Pengaduan</h1>
            <h3>{{ $aspirasi->judul }}</h3>
        </div>

        <div class="card">
            <div class="card-header">Informasi Aspirasi</div>
            <div class="card-body">
                <div class="info-item">
                    <strong>Pengirim:</strong> {{ optional($aspirasi->user)->nama ?? 'User tidak ditemukan' }}
                </div>
                <div class="info-item">
                    <strong>Kategori:</strong> {{ optional($aspirasi->kategori)->nama_kategori ?? 'Kategori tidak ditemukan' }}
                </div>
                <div class="info-item">
                    <strong>Isi Aspirasi:</strong><br>
                    <div style="margin-top: 0.5rem; white-space: pre-wrap;">{{ $aspirasi->isi }}</div>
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
            <div class="card-header">Riwayat Feedback</div>
            <div class="card-body">
                @if(session('success_feedback'))
                    <div class="success-message">
                        {{ session('success_feedback') }}
                    </div>
                @endif

                @if($aspirasi->feedback->isEmpty())
                    <p style="color: #64748b; font-style: italic;">Belum ada feedback dari admin.</p>
                @else
                    <ul class="feedback-list">
                        @foreach($aspirasi->feedback as $fb)
                            <li class="feedback-item">
                                <time>{{ $fb->created_at->format('d M Y H:i') }}</time>
                                {{ $fb->isi_feedback }}
                            </li>
                        @endforeach
                    </ul>
                @endif

                <form action="{{ route('admin.aspirasi.feedback', $aspirasi->id) }}" method="POST">
                    @csrf
                    <textarea name="isi_feedback" rows="4" 
                              placeholder="Tulis tanggapan, update progres, atau saran tindak lanjut..." 
                              required></textarea>
                    <button type="submit" class="btn btn-primary">Kirim Feedback</button>
                </form>
            </div>
        </div>

        <div class="card">
            <div class="card-header">Update Status Aspirasi</div>
            <div class="card-body">
                @if(session('success_progress'))
                    <div class="success-message">
                        {{ session('success_progress') }}
                    </div>
                @endif

                <form action="{{ route('admin.aspirasi.progress', $aspirasi->id) }}" method="POST">
                    @csrf
                    <label for="status">Status Saat Ini:</label>
                    <select name="status" id="status" required>
                        <option value="dikirim"  {{ $aspirasi->status === 'dikirim'  ? 'selected' : '' }}>Dikirim</option>
                        <option value="diproses" {{ $aspirasi->status === 'diproses' ? 'selected' : '' }}>Diproses</option>
                        <option value="selesai"  {{ $aspirasi->status === 'selesai'  ? 'selected' : '' }}>Selesai</option>
                    </select>
                    <button type="submit" class="btn btn-primary">Update Status</button>
                </form>
            </div>
        </div>

        <a href="{{ route('admin.dashboard') }}" class="back-link">
            ← Kembali ke Dashboard
        </a>
    </div>

</body>
</html>