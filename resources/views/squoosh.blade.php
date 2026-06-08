<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Squoosh Clone</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body { background-color: #212121; color: #ffffff; font-family: Tahoma, sans-serif; }
        .sidebar { background-color: #2c2c2c; }
        .section-header { background-color: #38bdf8; color: #0f172a; }
        
        /* استایل اختصاصی اسلایدر شبیه Squoosh */
        input[type=range] {
            -webkit-appearance: none; width: 100%; background: transparent;
        }
        input[type=range]::-webkit-slider-thumb {
            -webkit-appearance: none; height: 16px; width: 16px; border-radius: 50%;
            background: #38bdf8; cursor: pointer; margin-top: -6px;
        }
        input[type=range]::-webkit-slider-runnable-track {
            width: 100%; height: 4px; cursor: pointer; background: #555; border-radius: 2px;
        }
        
        /* Toggle Switch */
        .toggle-checkbox:checked { right: 0; border-color: #38bdf8; }
        .toggle-checkbox:checked + .toggle-label { background-color: #38bdf8; }
        .toggle-checkbox:checked + .toggle-label:after { transform: translateX(100%); }
        .toggle-label {
            width: 40px; height: 20px; background-color: #555; border-radius: 9999px; position: relative;
            cursor: pointer; transition: background-color .3s;
        }
        .toggle-label:after {
            content: ''; position: absolute; top: 2px; left: 2px; width: 16px; height: 16px;
            background-color: white; border-radius: 50%; transition: transform .3s;
        }
    </style>
</head>
<body class="min-h-screen flex">

    <div class="flex-1 flex flex-col items-center justify-center p-6 relative">
        <input type="file" id="file-input" class="hidden" accept="image/*">
        <div id="upload-box" onclick="document.getElementById('file-input').click()" class="border-2 border-dashed border-gray-500 rounded-xl p-12 text-center cursor-pointer hover:bg-gray-800 transition">
            <p class="text-xl font-bold mb-2 text-gray-300">کلیک کنید یا عکس را اینجا رها کنید</p>
        </div>
        <img id="preview" class="hidden max-h-[80vh] object-contain shadow-2xl rounded" />
    </div>

    <div class="w-80 sidebar border-l border-gray-700 flex flex-col h-screen overflow-y-auto">
        
        <div class="p-4 border-b border-gray-700">
            <div class="flex justify-between items-center mb-4">
                <h2 class="text-xl font-bold">Edit</h2>
            </div>
            
            <div class="flex justify-between items-center mb-4">
                <label class="text-sm">Resize</label>
                <div>
                    <input type="checkbox" id="resize-toggle" class="hidden toggle-checkbox">
                    <label for="resize-toggle" class="toggle-label block"></label>
                </div>
            </div>
            <div id="resize-options" class="hidden mb-4 pl-2 border-l-2 border-blue-400">
                <label class="text-xs text-gray-400">Width (px)</label>
                <input type="number" id="resize-width" value="1920" class="w-full bg-gray-800 border border-gray-600 text-white rounded p-1 mt-1 text-sm outline-none focus:border-blue-400">
            </div>

            <div class="flex justify-between items-center">
                <label class="text-sm">Reduce palette</label>
                <div>
                    <input type="checkbox" id="palette-toggle" class="hidden toggle-checkbox">
                    <label for="palette-toggle" class="toggle-label block"></label>
                </div>
            </div>
        </div>

        <div class="section-header p-2 pl-4">
            <h2 class="text-lg font-bold">Compress</h2>
        </div>
        
        <div class="p-4 flex-1">
            <select id="format" class="w-full bg-gray-800 border border-gray-600 text-white rounded p-2 mb-6 outline-none">
                <option value="webp" selected>WebP</option>
                <option value="avif">AVIF</option>
                <option value="jpeg">MozJPEG</option>
                <option value="png">OxiPNG</option>
            </select>

            <div class="flex justify-between items-center mb-6">
                <label class="text-sm">Lossless</label>
                <input type="checkbox" id="lossless" class="w-5 h-5 accent-blue-400">
            </div>

            <div class="mb-6">
                <div class="flex justify-between text-sm mb-2">
                    <label>Effort:</label>
                    <span id="effort-val">4</span>
                </div>
                <input type="range" id="effort" min="0" max="6" value="4">
            </div>

            <div class="mb-6">
                <div class="flex justify-between text-sm mb-2">
                    <label>Quality:</label>
                    <span id="quality-val">75</span>
                </div>
                <input type="range" id="quality" min="1" max="100" value="75">
            </div>

            <div class="border-t border-gray-700 pt-4 mt-2">
                <div class="flex justify-between items-center mb-4 cursor-pointer" onclick="document.getElementById('advanced-panel').classList.toggle('hidden')">
                    <span class="text-sm flex items-center gap-2">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                        Advanced settings
                    </span>
                </div>
                <div id="advanced-panel" class="hidden">
                    <div class="flex justify-between items-center mb-4">
                        <label class="text-sm text-gray-300">Preserve transparent data</label>
                        <input type="checkbox" id="transparent" class="w-4 h-4 accent-blue-400">
                    </div>
                </div>
            </div>
        </div>

        <div class="p-4 bg-gray-800 border-t border-gray-700">
            <button id="process-btn" class="w-full bg-blue-500 hover:bg-blue-400 text-white font-bold py-3 rounded flex justify-center items-center gap-2 transition">
                <span>شروع فشرده‌سازی</span>
            </button>
            
            <div id="result-box" class="hidden mt-4 flex items-center justify-between bg-gray-700 p-2 rounded">
                <div class="flex items-center gap-2 bg-blue-400 text-black px-3 py-1 rounded font-bold text-lg">
                    <span>&darr;</span> <span id="saving-percent">96</span>%
                </div>
                <div class="text-gray-300 font-bold"><span id="new-size">37.7</span> kB</div>
                <a id="download-btn" href="#" class="bg-blue-500 hover:bg-blue-400 p-2 rounded text-white transition">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path></svg>
                </a>
            </div>
        </div>
    </div>

    <script>
        let selectedFile = null;

        // UI Logic
        document.getElementById('effort').addEventListener('input', (e) => document.getElementById('effort-val').textContent = e.target.value);
        document.getElementById('quality').addEventListener('input', (e) => document.getElementById('quality-val').textContent = e.target.value);
        
        document.getElementById('resize-toggle').addEventListener('change', (e) => {
            document.getElementById('resize-options').classList.toggle('hidden', !e.target.checked);
        });

        // File Selection Logic
        const fileInput = document.getElementById('file-input');
        fileInput.addEventListener('change', function() {
            if (this.files.length > 0) {
                selectedFile = this.files[0];
                const url = URL.createObjectURL(selectedFile);
                document.getElementById('preview').src = url;
                document.getElementById('preview').classList.remove('hidden');
                document.getElementById('upload-box').classList.add('hidden');
                document.getElementById('result-box').classList.add('hidden');
            }
        });

        // Processing Logic
        document.getElementById('process-btn').addEventListener('click', async () => {
            if (!selectedFile) return alert('یک عکس انتخاب کنید!');

            const btn = document.getElementById('process-btn');
            btn.innerHTML = 'در حال پردازش...';
            btn.disabled = true;

            const formData = new FormData();
            formData.append('image', selectedFile);
            formData.append('format', document.getElementById('format').value);
            formData.append('quality', document.getElementById('quality').value);
            formData.append('effort', document.getElementById('effort').value);
            formData.append('lossless', document.getElementById('lossless').checked);
            formData.append('resize', document.getElementById('resize-toggle').checked);
            formData.append('width', document.getElementById('resize-width').value);
            formData.append('reducePalette', document.getElementById('palette-toggle').checked);
            formData.append('preserveTransparent', document.getElementById('transparent').checked);

            try {
                const response = await fetch('{{ route('optimize') }}', {
                    method: 'POST',
                    headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
                    body: formData
                });

                const data = await response.json();

                if (response.ok) {
                    document.getElementById('saving-percent').textContent = data.saving_percent;
                    document.getElementById('new-size').textContent = data.new_size;
                    document.getElementById('download-btn').href = data.url;
                    
                    document.getElementById('process-btn').classList.add('hidden');
                    document.getElementById('result-box').classList.remove('hidden');
                    document.getElementById('result-box').classList.add('flex');
                } else {
                    console.error("Server Error:", data.details);
                    alert('خطا در پردازش. کنسول را بررسی کنید.');
                }
            } catch (error) {
                console.error("Fetch Error:", error);
            } finally {
                btn.innerHTML = 'شروع فشرده‌سازی';
                btn.disabled = false;
                document.getElementById('process-btn').classList.remove('hidden');
            }
        });
    </script>
</body>
</html>