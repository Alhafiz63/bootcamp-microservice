<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Booking Ruang Rapat</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            padding: 20px;
            position: relative;
        }
        
        body::before {
            content: '';
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: 
                radial-gradient(circle at 20% 50%, rgba(120, 119, 198, 0.3) 0%, transparent 50%),
                radial-gradient(circle at 80% 20%, rgba(255, 119, 198, 0.3) 0%, transparent 50%),
                radial-gradient(circle at 40% 80%, rgba(120, 219, 255, 0.3) 0%, transparent 50%);
            pointer-events: none;
            z-index: -1;
        }
        
        .container {
            max-width: 580px;
            margin: 40px auto;
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(20px);
            box-shadow: 
                0 25px 45px rgba(0, 0, 0, 0.1),
                0 0 0 1px rgba(255, 255, 255, 0.2);
            padding: 40px;
            border-radius: 20px;
            position: relative;
            overflow: hidden;
        }
        
        .container::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(90deg, #667eea, #764ba2, #f093fb);
        }
        
        h1 {
            margin-bottom: 32px;
            color: #2d3748;
            font-size: 28px;
            font-weight: 700;
            text-align: center;
            position: relative;
        }
        
        h1::after {
            content: '';
            position: absolute;
            bottom: -10px;
            left: 50%;
            transform: translateX(-50%);
            width: 60px;
            height: 3px;
            background: linear-gradient(90deg, #667eea, #764ba2);
            border-radius: 2px;
        }
        
        .form-group {
            margin-bottom: 24px;
            position: relative;
        }
        
        label {
            display: block;
            margin-bottom: 8px;
            color: #4a5568;
            font-weight: 600;
            font-size: 14px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        
        input[type="number"], input[type="text"], input[type="datetime-local"] {
            width: 100%;
            padding: 16px 20px;
            border: 2px solid #e2e8f0;
            border-radius: 12px;
            font-size: 16px;
            background: rgba(255, 255, 255, 0.8);
            transition: all 0.3s ease;
            outline: none;
        }
        
        input[type="number"]:focus, input[type="text"]:focus, input[type="datetime-local"]:focus {
            border-color: #667eea;
            box-shadow: 0 0 0 4px rgba(102, 126, 234, 0.1);
            background: rgba(255, 255, 255, 1);
            transform: translateY(-2px);
        }
        
        .btn-group {
            display: flex;
            gap: 16px;
            margin-top: 32px;
        }
        
        button {
            flex: 1;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: #fff;
            border: none;
            padding: 16px 24px;
            border-radius: 12px;
            cursor: pointer;
            font-size: 16px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }
        
        button::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.2), transparent);
            transition: left 0.5s;
        }
        
        button:hover::before {
            left: 100%;
        }
        
        button:hover {
            transform: translateY(-3px);
            box-shadow: 0 15px 35px rgba(102, 126, 234, 0.3);
        }
        
        button:active {
            transform: translateY(-1px);
        }
        
        .back-link {
            display: inline-flex;
            align-items: center;
            margin-bottom: 24px;
            color: #667eea;
            text-decoration: none;
            font-weight: 600;
            padding: 12px 20px;
            border-radius: 10px;
            background: rgba(102, 126, 234, 0.1);
            transition: all 0.3s ease;
        }
        
        .back-link:hover {
            background: rgba(102, 126, 234, 0.2);
            transform: translateX(-5px);
            text-decoration: none;
        }
        
        .back-link::before {
            content: '←';
            margin-right: 8px;
            font-size: 18px;
        }
        
        .error {
            background: linear-gradient(135deg, #fed7d7 0%, #feb2b2 100%);
            color: #742a2a;
            padding: 16px 20px;
            border-radius: 12px;
            margin-bottom: 24px;
            border-left: 4px solid #f56565;
            box-shadow: 0 4px 12px rgba(245, 101, 101, 0.15);
        }
        
        .error ul {
            list-style: none;
        }
        
        .error li {
            position: relative;
            padding-left: 20px;
            margin-bottom: 4px;
        }
        
        .error li::before {
            content: '⚠';
            position: absolute;
            left: 0;
            color: #f56565;
        }
        
        @media (max-width: 640px) {
            .container {
                margin: 20px auto;
                padding: 24px;
            }
            
            h1 {
                font-size: 24px;
            }
            
            .btn-group {
                flex-direction: column;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Tambah Booking Ruang Rapat</h1>
        <a href="{{ route('bookings.index') }}" class="back-link">Kembali ke Daftar Booking</a>
        @if ($errors->any())
            <div class="error">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
        <form action="{{ url('/bookings') }}" method="POST">
            @csrf
            <div class="form-group">
                <label for="user_id">User ID:</label>
                <input type="number" name="user_id" id="user_id" required>
            </div>

            <div class="form-group">
                <label for="room_id">Ruangan:</label>
                <select name="room_id" id="room_id" required style="width:100%;padding:16px 20px;border:2px solid #e2e8f0;border-radius:12px;font-size:16px;background:rgba(255,255,255,0.8);transition:all 0.3s ease;outline:none;appearance:none;">
                    <option value="" disabled selected>-- Pilih Ruangan --</option>
                    @forelse ($rooms as $room)
                        <option value="{{ $room['id'] ?? $room['room_id'] ?? '' }}"
                            data-capacity="{{ $room['capacity'] ?? '' }}"
                            data-facilities="{{ $room['facilities'] ?? '' }}">
                            {{ $room['name'] ?? $room['nama'] ?? 'Ruangan #' . ($room['id'] ?? $room['room_id'] ?? '') }}
                        </option>
                    @empty
                        <option value="" disabled>Tidak ada ruangan tersedia</option>
                    @endforelse
                </select>
            </div>

            <div class="form-group" id="room-details" style="display:none;">
                <div class="room-card">
                    <div class="room-card-header">
                        <span class="room-icon">🏢</span>
                        <span class="room-title">Detail Ruangan</span>
                    </div>
                    <div class="room-card-body">
                        <div class="room-info">
                            <span class="info-icon">👥</span>
                            <span class="info-label">Kapasitas:</span>
                            <span id="room-capacity" class="info-value"></span>
                        </div>
                        <div class="room-info">
                            <span class="info-icon">🛠️</span>
                            <span class="info-label">Fasilitas:</span>
                            <span id="room-facilities" class="info-value"></span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="form-group">
                <label for="title">Judul:</label>
                <input type="text" name="title" id="title" required>
            </div>

            <div class="form-group">
                <label for="start_time">Mulai:</label>
                <input type="datetime-local" name="start_time" id="start_time" required>
            </div>

            <div class="form-group">
                <label for="end_time">Selesai:</label>
                <input type="datetime-local" name="end_time" id="end_time" required>
            </div>

            <div class="btn-group">
                <button type="submit">Simpan Booking</button>
            </div>
        </form>
    </div>
    <style>
        .room-card {
            background: linear-gradient(135deg, #e0e7ff 0%, #f3f4f6 100%);
            border-radius: 16px;
            box-shadow: 0 4px 16px rgba(102,126,234,0.08);
            padding: 24px 20px;
            margin-bottom: 16px;
            border: 1.5px solid #cbd5e1;
            animation: fadeIn 0.5s;
        }
        .room-card-header {
            display: flex;
            align-items: center;
            margin-bottom: 16px;
        }
        .room-icon {
            font-size: 28px;
            margin-right: 10px;
        }
        .room-title {
            font-size: 18px;
            font-weight: 700;
            color: #4f46e5;
        }
        .room-card-body {
            display: flex;
            flex-direction: column;
            gap: 12px;
        }
        .room-info {
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 16px;
            color: #374151;
        }
        .info-icon {
            font-size: 20px;
        }
        .info-label {
            font-weight: 600;
            color: #6366f1;
        }
        .info-value {
            font-weight: 500;
            color: #1e293b;
        }
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }
    </style>
    <script>
        const roomSelect = document.getElementById('room_id');
        const detailsDiv = document.getElementById('room-details');
        const capacitySpan = document.getElementById('room-capacity');
        const facilitiesSpan = document.getElementById('room-facilities');

        roomSelect.addEventListener('change', function() {
            const selected = roomSelect.options[roomSelect.selectedIndex];
            const capacity = selected.getAttribute('data-capacity');
            const facilities = selected.getAttribute('data-facilities');
            if (capacity || facilities) {
                detailsDiv.style.display = 'block';
                capacitySpan.textContent = capacity || '-';
                facilitiesSpan.textContent = facilities || '-';
            } else {
                detailsDiv.style.display = 'none';
                capacitySpan.textContent = '';
                facilitiesSpan.textContent = '';
            }
        });
    </script>
</body>
</html>
