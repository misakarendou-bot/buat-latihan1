
<!-- resources/views/kategori/edit.blade.php -->

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Kategori - Pengaduan Sarana</title>
    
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
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
            color: #1e293b;
        }

        .form-card {
            background: white;
            width: 100%;
            max-width: 480px;
            border-radius: 16px;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.08);
            overflow: hidden;
            border: 1px solid #e2e8f0;
        }

        .header {
            background: linear-gradient(to right, #2563eb, #3b82f6);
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

        input[type="text"],
        textarea {
            width: 100%;
            padding: 0.75rem 1rem;
            border: 1px solid #cbd5e1;
            border-radius: 8px;
            font-size: 1rem;
            transition: all 0.2s ease;
            resize: vertical;
        }

        textarea {
            min-height: 110px;
        }

        input:focus,
        textarea:focus {
            outline: none;
            border-color: #3b82f6;
            box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.15);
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
            background: #2563eb;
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
            background: #1d4ed8;
            transform: translateY(-1px);
            box-shadow: 0 4px 12px rgba(37, 99, 235, 0.25);
        }

        .back-link {
            display: inline-block;
            margin-top: 1.5rem;
            color: #3b82f6;
            text-decoration: none;
            font-weight: 500;
            transition: color 0.2s;
        }

        .back-link:hover {
            color: #1d4ed8;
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
            <h1>Edit Kategori</h1>
            <p>Ubah informasi kategori "{{ $kategori->nama_kategori }}"</p>
        </div>

        <div class="form-container">

            @if ($errors->any())
                <div class="error-message">
                    {{ $errors->first() }}
                </div>
            @endif

            <form action="{{ route('kategori.update', $kategori->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="form-group">
                    <label for="nama_kategori">Nama Kategori <span style="color:#ef4444;">*</span></label>
                    <input 
                        id="nama_kategori" 
                        type="text" 
                        name="nama_kategori" 
                        value="{{ old('nama_kategori', $kategori->nama_kategori) }}" 
                        required 
                        placeholder="Contoh: Kerusakan Gedung, Fasilitas IT, dll"
                    >
                </div>

                <div class="form-group">
                    <label for="deskripsi">Deskripsi</label>
                    <textarea 
                        id="deskripsi" 
                        name="deskripsi" 
                        placeholder="Jelaskan secara singkat tentang kategori ini (opsional)"
                    >{{ old('deskripsi', $kategori->deskripsi ?? '') }}</textarea>
                </div>

                <button type="submit" class="btn-submit">
                    Update Kategori
                </button>
            </form>

            <a href="{{ route('kategori.index') }}" class="back-link">
                ← Kembali ke Daftar Kategori
            </a>

            <div class="footer-text">
                © {{ date('Y') }} Pengaduan Sarana • Sistem Manajemen Pengaduan
            </div>
        </div>
    </div>

</body>
</html>