<?php
/**
 * Translator Bahasa Inggris - Indonesia
 * Menggunakan MyMemory Translation API (Gratis)
 * API Limit: 1000 kata per hari untuk penggunaan gratis
 */

class Translator {
    private $apiUrl = "https://api.mymemory.translated.net/get";
    private $maxRetries = 2; // Jumlah percobaan ulang
    private $timeout = 15; // Timeout dalam detik
    
    /**
     * Translate teks dari satu bahasa ke bahasa lain
     * * @param string $text Teks yang akan ditranslate
     * @param string $from Bahasa asal (en/id)
     * @param string $to Bahasa tujuan (en/id)
     * @return array Hasil translate
     */
    public function translate($text, $from = 'en', $to = 'id') {
        // Validasi input
        if (empty($text)) {
            return [
                'success' => false,
                'error' => 'Teks tidak boleh kosong'
            ];
        }
        
        // Coba API pertama: MyMemory
        $result = $this->translateWithMyMemory($text, $from, $to);
        
        // Jika hasil sama dengan input (tidak ditranslate), coba LibreTranslate
        if ($result['success'] && strtolower($result['translated']) == strtolower($text)) {
            $result2 = $this->translateWithLibreTranslate($text, $from, $to);
            if ($result2['success']) {
                return $result2;
            }
        }
        
        return $result;
    }
    
    /**
     * Translate menggunakan MyMemory API
     */
    private function translateWithMyMemory($text, $from, $to) {
        $textEncoded = urlencode($text);
        $url = $this->apiUrl . "?q=" . $textEncoded . "&langpair=" . $from . "|" . $to;
        
        // Retry mechanism
        for ($attempt = 1; $attempt <= $this->maxRetries; $attempt++) {
            $ch = curl_init();
            curl_setopt($ch, CURLOPT_URL, $url);
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
            curl_setopt($ch, CURLOPT_TIMEOUT, $this->timeout);
            curl_setopt($ch, CURLOPT_CONNECTTIMEOUT, 10);
            
            $response = curl_exec($ch);
            $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
            $curlError = curl_errno($ch);
            
            curl_close($ch);
            
            // Jika berhasil, return hasil
            if (!$curlError && $httpCode == 200) {
                $result = json_decode($response, true);
                
                if (isset($result['responseData']['translatedText'])) {
                    return [
                        'success' => true,
                        'original' => $text,
                        'translated' => $result['responseData']['translatedText'],
                        'from' => $from,
                        'to' => $to,
                        'api' => 'MyMemory'
                    ];
                }
            }
            
            // Jika gagal dan masih ada retry, tunggu sebentar
            if ($attempt < $this->maxRetries) {
                usleep(500000); // Tunggu 0.5 detik sebelum retry
            }
        }
        
        return [
            'success' => false,
            'error' => 'MyMemory timeout atau tidak tersedia'
        ];
    }
    
    /**
     * Translate menggunakan LibreTranslate API (Fallback)
     */
    private function translateWithLibreTranslate($text, $from, $to) {
        $url = "https://libretranslate.com/translate";
        
        $data = [
            'q' => $text,
            'source' => $from,
            'target' => $to,
            'format' => 'text'
        ];
        
        for ($attempt = 1; $attempt <= $this->maxRetries; $attempt++) {
            $ch = curl_init();
            curl_setopt($ch, CURLOPT_URL, $url);
            curl_setopt($ch, CURLOPT_POST, true);
            curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
            curl_setopt($ch, CURLOPT_TIMEOUT, $this->timeout);
            curl_setopt($ch, CURLOPT_CONNECTTIMEOUT, 10);
            curl_setopt($ch, CURLOPT_HTTPHEADER, [
                'Content-Type: application/json'
            ]);
            
            $response = curl_exec($ch);
            $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
            $curlError = curl_errno($ch);
            
            curl_close($ch);
            
            if (!$curlError && $httpCode == 200) {
                $result = json_decode($response, true);
                
                if (isset($result['translatedText'])) {
                    return [
                        'success' => true,
                        'original' => $text,
                        'translated' => $result['translatedText'],
                        'from' => $from,
                        'to' => $to,
                        'api' => 'LibreTranslate'
                    ];
                }
            }
            
            if ($attempt < $this->maxRetries) {
                usleep(500000);
            }
        }
        
        return [
            'success' => false,
            'error' => 'LibreTranslate tidak tersedia'
        ];
    }
    
    /**
     * Translate dari Bahasa Inggris ke Indonesia
     */
    public function enToId($text) {
        return $this->translate($text, 'en', 'id');
    }
    
    /**
     * Translate dari Bahasa Indonesia ke Inggris
     */
    public function idToEn($text) {
        return $this->translate($text, 'id', 'en');
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>🌐 Universal Translator (ID - EN) | Dark Animated</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    
    <style>
        /* Variabel Warna */
        :root {
            --primary-blue: #0d6efd; /* Biru terang */
            --dark-black: #121212; /* Hitam sangat gelap */
            --mid-dark: #212121; /* Hitam agak terang */
            --light-text: #e0e0e0; /* Teks putih keabu-abuan */
        }
        
        /* Gaya Dasar Dominan Hitam */
        body { 
            background: var(--dark-black);
            min-height: 100vh;
            color: var(--light-text);
            padding-top: 50px;
            padding-bottom: 50px;
        }
        
        /* Kartu Translator - Background Gelap */
        .card-translator { 
            background: var(--mid-dark); 
            color: var(--light-text);
            border-radius: 1.5rem;
            box-shadow: 0 15px 45px rgba(0, 0, 0, 0.7);
            border: 1px solid rgba(255, 255, 255, 0.1);
            padding: 2.5rem;
        }
        
        h1 { 
            color: var(--primary-blue);
            font-weight: 700;
        }

        /* Input dan Select - Dark Theme */
        .form-control, .form-select {
            background-color: #333;
            color: var(--light-text);
            border: 2px solid #555;
            padding: 0.75rem 1rem;
            border-radius: 0.75rem;
            transition: border-color 0.3s;
        }

        .form-control:focus, .form-select:focus {
            background-color: #333;
            color: var(--light-text);
            border-color: var(--primary-blue);
            box-shadow: 0 0 0 0.25rem rgba(13, 110, 253, 0.25);
        }

        /* Tombol Translate - Efek Animasi */
        .btn-translate {
            background-image: linear-gradient(45deg, var(--primary-blue), #004d9c);
            border: none;
            padding: 0.75rem 2rem;
            font-size: 1.1rem;
            font-weight: 600;
            border-radius: 0.75rem;
            transition: transform 0.2s, box-shadow 0.2s, opacity 0.3s;
        }

        .btn-translate:hover {
            transform: translateY(-3px); /* Naik sedikit */
            box-shadow: 0 8px 20px rgba(13, 110, 253, 0.6);
            opacity: 0.9;
        }
        
        .btn-translate:active {
            transform: translateY(0);
            box-shadow: none;
        }

        /* Hasil Terjemahan - Dark Theme */
        .result { 
            background: #1e1e1e; 
            border-left: 5px solid var(--primary-blue);
            color: var(--light-text);
            transition: opacity 0.5s ease-out, transform 0.5s ease-out; /* Animasi Fade-In */
            opacity: 0;
            transform: translateY(20px);
        }
        
        .result.show {
            opacity: 1;
            transform: translateY(0);
        }
        
        .result blockquote {
            background-color: #2c2c2c;
            color: var(--light-text);
            border-left: 3px solid #555;
            padding: 1rem;
            border-radius: 0.5rem;
        }

        .error-result {
            background: #4e1c1e; /* Merah gelap */
            border-left-color: #dc3545;
        }
        
        .api-badge {
            background: var(--primary-blue);
            color: white;
            font-size: 0.8rem;
            font-weight: 600;
        }
        
        .info-box {
            background: var(--dark-black);
            color: var(--light-text);
            border-radius: 0.75rem;
            border: 1px solid #333;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="card card-translator mx-auto animate-init" id="main-card" style="max-width: 900px; opacity: 0;">
            <h1 class="text-center mb-4">🌐 Universal Translator <span class="text-white">(ID - EN)</span></h1>
            
            <form method="POST" class="needs-validation" novalidate>
                <div class="mb-3">
                    <label for="text-input" class="form-label">📝 Teks yang akan ditranslate:</label>
                    <textarea name="text" id="text-input" class="form-control" rows="6" required placeholder="Masukkan teks di sini..."><?php echo isset($_POST['text']) ? htmlspecialchars($_POST['text']) : ''; ?></textarea>
                    <div class="invalid-feedback">
                        Harap masukkan teks yang ingin diterjemahkan.
                    </div>
                </div>
                
                <div class="mb-4">
                    <label for="direction-select" class="form-label">🔄 Arah Terjemahan:</label>
                    <select name="direction" id="direction-select" class="form-select">
                        <option value="en-id" <?php echo (isset($_POST['direction']) && $_POST['direction'] == 'en-id') ? 'selected' : ''; ?>>
                            🇬🇧 English → 🇮🇩 Indonesian
                        </option>
                        <option value="id-en" <?php echo (isset($_POST['direction']) && $_POST['direction'] == 'id-en') ? 'selected' : ''; ?>>
                            🇮🇩 Indonesian → 🇬🇧 English
                        </option>
                    </select>
                </div>
                
                <button type="submit" name="translate" class="btn btn-translate w-100">✨ Translate Sekarang</button>
            </form>
            
            <?php
            if (isset($_POST['translate'])) {
                $translator = new Translator();
                $text = $_POST['text'];
                $direction = $_POST['direction'];
                
                if ($direction == 'en-id') {
                    $result = $translator->enToId($text);
                } else {
                    $result = $translator->idToEn($text);
                }
                
                if ($result['success']) {
                    ?>
                    <div class="result p-4 mt-4 rounded-3 shadow-sm" id="result-box">
                        <h3 class="text-primary mb-3">✅ Hasil Terjemahan:</h3>
                        <p class="mb-2"><strong>📄 Original:</strong></p>
                        <blockquote class="blockquote bg-dark p-3 rounded-2 border-start border-3 border-secondary-subtle">
                            <?php echo nl2br(htmlspecialchars($result['original'])); ?>
                        </blockquote>
                        <p class="mb-2"><strong>🎯 Terjemahan:</strong></p>
                        <blockquote class="blockquote bg-dark p-3 rounded-2 border-start border-3 border-primary">
                            <?php echo nl2br(htmlspecialchars($result['translated'])); ?>
                        </blockquote>
                        <?php if (isset($result['api'])): ?>
                            <span class="badge api-badge float-end">API: <?php echo $result['api']; ?></span>
                        <?php endif; ?>
                        <div class="clearfix"></div>
                    </div>
                    <?php
                } else {
                    ?>
                    <div class="result error-result p-4 mt-4 rounded-3 shadow-sm show" id="result-box">
                        <h3 class="text-danger mb-3">❌ Terjadi Kesalahan</h3>
                        <p><?php echo htmlspecialchars($result['error']); ?></p>
                        <p class="text-muted"><small>💡 Tips: Coba lagi atau periksa koneksi internet Anda</small></p>
                    </div>
                    <?php
                }
            }
            ?>
            
            <div class="info-box p-4 mt-4 rounded-3">
                <strong>ℹ️ Informasi API:</strong>
                <ul class="list-unstyled mt-2 mb-0 ms-3">
                    <li class="d-flex align-items-start mb-1"><span class="badge bg-primary me-2 mt-1">1</span>Menggunakan API gratis (MyMemory & LibreTranslate)</li>
                    <li class="d-flex align-items-start mb-1"><span class="badge bg-primary me-2 mt-1">2</span>Limit: ~1000 kata per hari.</li>
                    <li class="d-flex align-items-start mb-1"><span class="badge bg-primary me-2 mt-1">3</span>Memiliki **Fallback** ke LibreTranslate.</li>
                </ul>
            </div>
        </div>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
    
    <script>
        // Animasi Fade-In menggunakan JavaScript
        document.addEventListener('DOMContentLoaded', function() {
            // Animasi untuk Main Card
            const mainCard = document.getElementById('main-card');
            setTimeout(() => {
                mainCard.style.transition = 'opacity 1s ease-out';
                mainCard.style.opacity = '1';
            }, 100); // Tunda sedikit agar transisi terlihat

            // Animasi untuk Hasil (jika ada)
            const resultBox = document.getElementById('result-box');
            if (resultBox) {
                // Beri sedikit tunda lagi setelah kartu utama terlihat
                setTimeout(() => {
                    resultBox.classList.add('show');
                }, 600); 
            }
            
            // Validasi Form Bootstrap
            'use strict'
            const forms = document.querySelectorAll('.needs-validation')
            Array.prototype.slice.call(forms)
                .forEach(function (form) {
                    form.addEventListener('submit', function (event) {
                        if (!form.checkValidity()) {
                            event.preventDefault()
                            event.stopPropagation()
                        }
                        form.classList.add('was-validated')
                    }, false)
                })
        });
    </script>
</body>
</html>