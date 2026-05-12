<!DOCTYPE html>
<html lang="id">
<head>
    <title>Mesin Absensi QR Code</title>

    <script src="https://cdn.tailwindcss.com"></script>
    <meta name="csrf-token" content="{{ csrf_token() }}">
</head>
<body class="bg-gray-100 flex flex-col items-center justify-center min-h-screen p-4">
    <div class="bg-white p-8 rounded-xl shadow-xl w-full max-w-lg text-center border-t-8 border-blue-600">
        <h2 class="text-3xl font-extrabold text-gray-800 mb-2">Sistem Absensi</h2>
        <p class="text-gray-500 mb-6 font-medium">Bawa KTP/ID Card Anda ke Pemindai</p>
        
        <div id="reader" class="overflow-hidden rounded-lg mx-auto border-2 border-gray-200"></div>
        
        <div id="result" class="mt-6 text-xl font-bold transition-all duration-300"></div>
    </div>

    <script src="https://unpkg.com/html5-qrcode" type="text/javascript"></script>
    <script>
        function playBeep(isSuccess) {
            const audioCtx = new (window.AudioContext || window.webkitAudioContext)();
            const oscillator = audioCtx.createOscillator();
            const gainNode = audioCtx.createGain();

            oscillator.connect(gainNode);
            gainNode.connect(audioCtx.destination);

            oscillator.frequency.value = isSuccess ? 1000 : 300; 
            oscillator.type = isSuccess ? 'sine' : 'sawtooth'; 

            oscillator.start();
            gainNode.gain.exponentialRampToValueAtTime(0.00001, audioCtx.currentTime + (isSuccess ? 0.1 : 0.4));
            oscillator.stop(audioCtx.currentTime + (isSuccess ? 0.1 : 0.4));
        }
        // ----------------------------------------------------

        function onScanSuccess(decodedText) {
            html5QrcodeScanner.pause();

            fetch('/absen', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                },
                body: JSON.stringify({ qr_token: decodedText })
            })
            .then(res => res.json())
            .then(data => {
                let statusEl = document.getElementById('result');

                if(data.success) {
                    playBeep(true); 
                    statusEl.innerHTML = `
                        <div class="text-green-700 bg-green-100 p-3 rounded-lg flex items-center justify-center gap-2">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                            ${data.message}
                        </div>`;
                } 
                else {
                    playBeep(false);
                    statusEl.innerHTML = `
                        <div class="text-red-700 bg-red-100 p-3 rounded-lg flex items-center justify-center gap-2">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                            ${data.message}
                        </div>`;
                }
                
                setTimeout(() => {
                    statusEl.innerHTML = '';
                    html5QrcodeScanner.resume();
                }, 3000);
            })
            .catch(error => console.error('Terdapat Fatal Error:', error));
        }
        let html5QrcodeScanner = new Html5QrcodeScanner(
            "reader", 
            { 
                fps: 10, 
                qrbox: {width: 250, height: 250},
                rememberLastUsedCamera: true
            }, 
            false
        );
        html5QrcodeScanner.render(onScanSuccess);
    </script>
</body>
</html>
