<!-- resources/views/siswa/aspirasi/create.blade.php (atau sesuai struktur view siswa Anda) -->

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Aspirasi Baru - Pengaduan Sarana</title>
    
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
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
            color: #1e293b;
        }

        .form-card {
            background: white;
            width: 100%;
            max-width: 520px;
            border-radius: 16px;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.08);
            overflow: hidden;
            border: 1px solid #e2e8f0;
        }

        .header {
            background: linear-gradient(to right, #16a34a, #22c55e);
            color: white;
            padding: 2.5rem 2rem;
            text-align: center;
        }

        .header h1 {
            font-size: 1.75rem;
            font-weight: 600;
            margin-bottom: 0.5rem;
        }

        .header p {
            font-size: 0.95rem;
            opacity: 0.9;
        }

        .form-container {
            padding: 2.5rem 2rem;
        }

        .form-group {
            margin-bottom: 1.75rem;
        }

        label {
            display: block;
            margin-bottom: 0.5rem;
            font-size: 0.95rem;
            font-weight: 500;
            color: #334155;
        }

        select,
        input[type="text"],
        textarea {
            width: 100%;
            padding: 0.75rem 1rem;
            border: 1px solid #cbd5e1;
            border-radius: 8px;
            font-size: 1rem;
            transition: all 0.2s ease;
        }

        textarea {
            min-height: 140px;
            resize: vertical;
        }

        select:focus,
        input:focus,
        textarea:focus {
            outline: none;
            border-color: #16a34a;
            box-shadow: 0 0 0 3px rgba(22, 163, 74, 0.15);
        }

        .error-message {
            color: #ef4444;
            font-size: 0.875rem;
            margin-top: 0.375rem;
            background: #fef2f2;
            padding: 0.5rem 0.75rem;
            border-radius: 6px;
            border-left: 4px solid #ef4444;
        }

        .btn-submit {
            width: 100%;
            padding: 0.9rem;
            background: #16a34a;
            color: white;
            border: none;
            border-radius: 8px;
            font-size: 1rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.2s ease;
            margin-top: 1.5rem;
        }

        .btn-submit:hover {
            background: #15803d;
            transform: translateY(-1px);
            box-shadow: 0 4px 12px rgba(22, 163, 74, 0.25);
        }

        .back-link {
            display: inline-block;
            margin-top: 1.5rem;
            color: #16a34a;
            text-decoration: none;
            font-weight: 500;
            transition: color 0.2s;
        }

        .back-link:hover {
            color: #15803d;
            text-decoration: underline;
        }

        .footer-text {
            text-align: center;
            margin-top: 2rem;
            font-size: 0.875rem;
            color: #64748b;
        }

        @media (max-width: 480px) {
            .form-container {
                padding: 2rem 1.5rem;
            }
            .header {
                padding: 2rem 1.5rem;
            }
        }
    </style>
</head>
<body>

    <div class="form-card">
        <div class="header">
            <h1>Tambah Aspirasi Baru</h1>
            <p>Sampaikan aspirasi, saran, atau pengaduan Anda dengan jelas</p>
        </div>

        <div class="form-container">

            @if ($errors->any())
                <div class="error-message">
                    {{ $errors->first() }}
                </div>
            @endif

            <form action="{{ route('siswa.aspirasi.store') }}" method="POST">
                @csrf

                <div class="form-group">
                    <label for="kategori_id">Kategori <span style="color:#ef4444;">*</span></label>
                    <select id="kategori_id" name="kategori_id" required>
                        <option value="">-- Pilih Kategori --</option>
                        @foreach($kategori as $k)
                            <option value="{{ $k->id }}">{{ $k->nama_kategori }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="form-group">
                    <label for="judul">Judul Aspirasi <span style="color:#ef4444;">*</span></label>
                    <input 
                        id="judul" 
                        type="text" 
                        name="judul" 
                        value="{{ old('judul') }}" 
                        required 
                        placeholder="Contoh: Kerusakan AC di Ruang Kelas 3A"
                    >
                </div>

                <div class="form-group">
                    <label for="isi">Isi Aspirasi <span style="color:#ef4444;">*</span></label>
                    <textarea 
                        id="isi" 
                        name="isi" 
                        required 
                        placeholder="Jelaskan secara detail masalah/saran Anda..."
                    >{{ old('isi') }}</textarea>
                </div>

                <button type="submit" class="btn-submit">
                    Kirim Aspirasi
                </button>
            </form>

            <a href="{{ route('siswa.dashboard') }}" class="back-link">
                ← Kembali ke Dashboard Siswa
            </a>

            <div class="footer-text">
                © {{ date('Y') }} Pengaduan Sarana • Untuk Siswa
            </div>
        </div>
    </div>

</body>
</html>