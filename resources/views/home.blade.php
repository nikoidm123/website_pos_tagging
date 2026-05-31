<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bagongan POS Tagger - Indramayu</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        :root {
            --color-noun: #3b82f6;
            /* blue */
            --color-verb: #10b981;
            /* green */
            --color-adj: #f59e0b;
            /* amber */
            --color-aux: #a855f7;
            /* purple */
            --color-pron: #ec4899;
            /* pink */
            --color-adv: #06b6d4;
            /* cyan */
            --color-adp: #8b5cf6;
            /* violet */
            --color-cconj: #06b6d4;
            /* cyan */
            --color-det: #6366f1;
            /* indigo */
            --color-intj: #f43f5e;
            /* rose */
            --color-num: #14b8a6;
            /* teal */
            --color-part: #eab308;
            /* lime */
            --color-propn: #ec4899;
            /* pink */
            --color-punct: #6b7280;
            /* gray */
            --color-sconj: #7c3aed;
            /* violet */
            --color-sym: #d946ef;
            /* fuchsia */
            --color-x: #64748b;
            /* slate */
        }

        body {
            @apply bg-gray-900 text-gray-100 font-sans;
        }

        .pos-tag {
            display: inline-block;
            padding: 0.25rem 0.75rem;
            margin: 0.25rem;
            border-radius: 0.5rem;
            font-weight: 600;
            font-size: 0.875rem;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            transition: all 0.2s ease;
        }

        .pos-tag:hover {
            transform: scale(1.05);
        }

        .pos-tag.NOUN {
            @apply bg-blue-600 text-white;
        }

        .pos-tag.VERB {
            @apply bg-green-600 text-white;
        }

        .pos-tag.ADJ {
            @apply bg-amber-600 text-white;
        }

        .pos-tag.AUX {
            @apply bg-purple-600 text-white;
        }

        .pos-tag.PRON {
            @apply bg-pink-600 text-white;
        }

        .pos-tag.ADV {
            @apply bg-cyan-600 text-white;
        }

        .pos-tag.ADP {
            @apply bg-violet-600 text-white;
        }

        .pos-tag.CCONJ {
            @apply bg-cyan-600 text-white;
        }

        .pos-tag.DET {
            @apply bg-indigo-600 text-white;
        }

        .pos-tag.INTJ {
            @apply bg-rose-600 text-white;
        }

        .pos-tag.NUM {
            @apply bg-teal-600 text-white;
        }

        .pos-tag.PART {
            @apply bg-lime-600 text-white;
        }

        .pos-tag.PROPN {
            @apply bg-pink-600 text-white;
        }

        .pos-tag.PUNCT {
            @apply bg-gray-600 text-white;
        }

        .pos-tag.SCONJ {
            @apply bg-violet-600 text-white;
        }

        .pos-tag.SYM {
            @apply bg-fuchsia-600 text-white;
        }

        .pos-tag.X {
            @apply bg-slate-600 text-white;
        }

        .token-result {
            display: inline-flex;
            flex-direction: column;
            align-items: center;
            margin: 0.5rem 0.25rem;
        }

        .token-text {
            @apply text-lg font-semibold mb-1 px-2 py-1 bg-gray-800 rounded text-gray-100;
        }

        .spinner {
            display: inline-block;
            width: 20px;
            height: 20px;
            border: 3px solid rgba(255, 255, 255, 0.3);
            border-radius: 50%;
            border-top-color: #fff;
            animation: spin 0.8s linear infinite;
        }

        @keyframes spin {
            to {
                transform: rotate(360deg);
            }
        }

        .info-badge {
            @apply inline-flex items-center px-3 py-1 text-xs font-medium bg-blue-900 text-blue-100 rounded-full;
        }

        .tab-button {
            @apply px-4 py-2 rounded-t-lg font-medium transition-all duration-200 border-b-2;
        }

        .tab-button.active {
            @apply bg-gray-800 border-blue-500 text-blue-400;
        }

        .tab-button.inactive {
            @apply bg-gray-900 border-gray-700 text-gray-400 hover:text-gray-300;
        }

        .card {
            @apply bg-gray-800 rounded-lg p-6 shadow-lg border border-gray-700;
        }
    </style>
</head>

<body>
    <div class="min-h-screen bg-gradient-to-br from-gray-900 to-gray-800">
        <!-- Header -->
        <header class="border-b border-gray-700 bg-gray-800 py-4 shadow-md">
            <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 flex items-center justify-between">
                <div class="flex items-center gap-3">
                    <h1 class="text-3xl font-bold text-white">
                        🏷️ Bagongan POS Tagger
                    </h1>
                    <span class="info-badge">Basa Bagongan — Indramayu</span>
                </div>
                <p class="text-gray-400 text-sm hidden sm:block">
                    Analisis struktur tata bahasa (Part-of-Speech) Basa Bagongan
                </p>
            </div>
        </header>

        <main class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
            <!-- Tab Navigation -->
            <div class="flex gap-2 mb-6 border-b border-gray-700">
                <button class="tab-button active" data-tab="chat">
                    💬 Chat Interface
                </button>
                <button class="tab-button inactive" data-tab="models">
                    📊 Model Statistics
                </button>
                <button class="tab-button inactive" data-tab="compare">
                    🔍 Comparison Mode
                </button>
            </div>

            <!-- Tab Content -->
            <div class="space-y-8">
                <!-- Chat Tab -->
                <div id="chat-tab" class="tab-content">
                    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                        <!-- Input Section -->
                        <div class="lg:col-span-2 space-y-4">
                            <div class="card">
                                <label class="block text-sm font-semibold text-gray-300 mb-3">
                                    Pilih Model
                                </label>
                                <select id="model-select"
                                    class="w-full px-4 py-2 bg-gray-700 text-white border border-gray-600 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                                    <option value="llama">🦙 LLaMA 2 (7B)</option>
                                    <option value="gemma">✨ Gemma (2B)</option>
                                    <option value="qwen">🌐 Qwen (7B)</option>
                                </select>
                            </div>

                            <div class="card">
                                <label class="block text-sm font-semibold text-gray-300 mb-3">
                                    Masukkan Kalimat Bagongan
                                </label>
                                <textarea id="input-text"
                                    class="w-full px-4 py-3 bg-gray-700 text-white border border-gray-600 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent resize-none"
                                    rows="4" placeholder="Contoh: Inyong arep lunga maring pasar kanggo tuku lenga">
                                </textarea>
                                <p class="text-xs text-gray-400 mt-2">
                                    💡 Contoh kata: inyong (saya), arep (akan), lunga (pergi), maring (ke), ora (tidak),
                                    kiye (ini), kae (itu)
                                </p>
                                <button id="submit-btn"
                                    class="mt-4 w-full px-6 py-3 bg-blue-600 hover:bg-blue-700 text-white font-semibold rounded-lg transition-all duration-200 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 focus:ring-offset-gray-800 disabled:opacity-50 disabled:cursor-not-allowed">
                                    Analisis (Analyze)
                                </button>
                            </div>
                        </div>

                        <!-- Model Info Section (Mini) -->
                        <div class="card lg:col-span-1">
                            <h3 class="text-lg font-semibold text-white mb-4">ℹ️ Model Terpilih</h3>
                            <div id="model-info-mini" class="text-sm text-gray-300 space-y-2">
                                <p class="text-gray-400">Model info akan muncul di sini...</p>
                            </div>
                        </div>
                    </div>

                    <!-- Results Section -->
                    <div id="results-container" class="mt-8 space-y-4 hidden">
                        <!-- Inference Time -->
                        <div class="card flex items-center justify-between">
                            <span class="text-gray-300">Waktu Inferensi:</span>
                            <span id="inference-time" class="text-lg font-bold text-green-400">⏱ 0ms</span>
                        </div>

                        <!-- Token Results -->
                        <div class="card">
                            <h3 class="text-lg font-semibold text-white mb-4">Hasil Analisis</h3>
                            <div id="tokens-result" class="flex flex-wrap gap-4 items-start">
                                <!-- Tokens will be inserted here -->
                            </div>
                        </div>

                        <!-- POS Legend -->
                        <div class="card">
                            <h3 class="text-lg font-semibold text-white mb-4">📚 Penjelasan POS Tag</h3>
                            <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 gap-2 text-sm">
                                <div><span class="pos-tag NOUN">NOUN</span> <span class="text-gray-400">Kata
                                        Benda</span></div>
                                <div><span class="pos-tag VERB">VERB</span> <span class="text-gray-400">Kata
                                        Kerja</span></div>
                                <div><span class="pos-tag ADJ">ADJ</span> <span class="text-gray-400">Kata Sifat</span>
                                </div>
                                <div><span class="pos-tag AUX">AUX</span> <span class="text-gray-400">Pembantu
                                        Kerja</span></div>
                                <div><span class="pos-tag PRON">PRON</span> <span class="text-gray-400">Kata
                                        Ganti</span></div>
                                <div><span class="pos-tag ADV">ADV</span> <span class="text-gray-400">Kata
                                        Keterangan</span></div>
                                <div><span class="pos-tag PROPN">PROPN</span> <span class="text-gray-400">Nama
                                        Diri</span></div>
                                <div><span class="pos-tag NUM">NUM</span> <span class="text-gray-400">Angka</span></div>
                            </div>
                        </div>

                        <!-- Error Message -->
                        <div id="error-message" class="card bg-red-900 text-red-100 border-red-700 hidden">
                            <!-- Error will be inserted here -->
                        </div>
                    </div>
                </div>

                <!-- Models Tab -->
                <div id="models-tab" class="tab-content hidden">
                    <div id="models-container" class="grid grid-cols-1 md:grid-cols-3 gap-6">
                        <!-- Model cards will be loaded here -->
                    </div>
                    <div id="models-loading" class="flex justify-center items-center py-8">
                        <div class="spinner"></div>
                        <span class="ml-3 text-gray-300">Loading model statistics...</span>
                    </div>
                </div>

                <!-- Comparison Tab -->
                <div id="compare-tab" class="tab-content hidden">
                    <div class="card mb-6">
                        <label class="block text-sm font-semibold text-gray-300 mb-3">
                            Masukkan Kalimat Bagongan untuk Perbandingan
                        </label>
                        <textarea id="compare-input-text"
                            class="w-full px-4 py-3 bg-gray-700 text-white border border-gray-600 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent resize-none"
                            rows="3" placeholder="Contoh: Inyong arep lunga maring pasar kanggo tuku lenga">
                        </textarea>
                        <button id="compare-submit-btn"
                            class="mt-4 w-full px-6 py-3 bg-blue-600 hover:bg-blue-700 text-white font-semibold rounded-lg transition-all duration-200 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 focus:ring-offset-gray-800 disabled:opacity-50 disabled:cursor-not-allowed">
                            Bandingkan Semua Model
                        </button>
                    </div>

                    <div id="compare-results" class="grid grid-cols-1 lg:grid-cols-3 gap-6 hidden">
                        <!-- Comparison results will be inserted here -->
                    </div>
                    <div id="compare-loading" class="hidden flex justify-center items-center py-8">
                        <div class="spinner"></div>
                        <span class="ml-3 text-gray-300">Running inference on all models...</span>
                    </div>
                </div>
            </div>
        </main>
    </div>

    <script>
        // POS Tag colors mapping
        const POS_COLORS = {
            'NOUN': 'blue',
            'VERB': 'green',
            'ADJ': 'amber',
            'AUX': 'purple',
            'PRON': 'pink',
            'ADV': 'cyan',
            'ADP': 'violet',
            'CCONJ': 'cyan',
            'DET': 'indigo',
            'INTJ': 'rose',
            'NUM': 'teal',
            'PART': 'lime',
            'PROPN': 'pink',
            'PUNCT': 'gray',
            'SCONJ': 'violet',
            'SYM': 'fuchsia',
            'X': 'slate'
        };

        // Tab switching
        document.querySelectorAll('[data-tab]').forEach(button => {
            button.addEventListener('click', (e) => {
                const tabName = e.target.dataset.tab;

                // Update button styles
                document.querySelectorAll('[data-tab]').forEach(btn => {
                    btn.classList.toggle('active', btn.dataset.tab === tabName);
                    btn.classList.toggle('inactive', btn.dataset.tab !== tabName);
                });

                // Show/hide tab content
                document.querySelectorAll('.tab-content').forEach(tab => {
                    tab.classList.toggle('hidden', !tab.id.startsWith(tabName));
                });

                // Load model stats when switching to models tab
                if (tabName === 'models') {
                    loadModelStats();
                }
            });
        });

        // Load model statistics
        async function loadModelStats() {
            try {
                const response = await fetch('/api/model-stats');
                const data = await response.json();

                const container = document.getElementById('models-container');
                container.innerHTML = '';

                data.models.forEach(model => {
                    const card = document.createElement('div');
                    card.className = 'card';
                    card.innerHTML = `
                        <h3 class="text-xl font-bold text-white mb-4">${model.name}</h3>
                        <div class="space-y-3 text-sm">
                            <div class="flex justify-between">
                                <span class="text-gray-400">Size:</span>
                                <span class="text-gray-100 font-semibold">${model.size}</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-gray-400">F1 Macro:</span>
                                <span class="text-green-400 font-semibold">${(model.f1_macro * 100).toFixed(1)}%</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-gray-400">F1 Micro:</span>
                                <span class="text-green-400 font-semibold">${(model.f1_micro * 100).toFixed(1)}%</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-gray-400">Token Accuracy:</span>
                                <span class="text-blue-400 font-semibold">${(model.token_accuracy * 100).toFixed(1)}%</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-gray-400">Best Checkpoint:</span>
                                <span class="text-gray-100 font-semibold">${model.best_checkpoint}</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-gray-400">Parameters:</span>
                                <span class="text-gray-100 font-semibold">${model.parameters}</span>
                            </div>
                        </div>
                    `;
                    container.appendChild(card);
                });

                document.getElementById('models-loading').classList.add('hidden');
            } catch (error) {
                console.error('Error loading model stats:', error);
                document.getElementById('models-loading').innerHTML =
                    '<div class="text-red-400">Error loading model statistics</div>';
            }
        }

        // Update mini model info
        function updateModelInfo() {
            const selectedModel = document.getElementById('model-select').value;
            fetch('/api/model-stats')
                .then(r => r.json())
                .then(data => {
                    const model = data.models.find(m => m.id === selectedModel);
                    if (model) {
                        document.getElementById('model-info-mini').innerHTML = `
                            <p><strong>${model.name}</strong></p>
                            <p>Size: ${model.size}</p>
                            <p>F1 Macro: <span class="text-green-400">${(model.f1_macro * 100).toFixed(1)}%</span></p>
                            <p>F1 Micro: <span class="text-green-400">${(model.f1_micro * 100).toFixed(1)}%</span></p>
                            <p>Accuracy: <span class="text-blue-400">${(model.token_accuracy * 100).toFixed(1)}%</span></p>
                        `;
                    }
                });
        }

        document.getElementById('model-select').addEventListener('change', updateModelInfo);
        updateModelInfo();

        // Submit button handler
        document.getElementById('submit-btn').addEventListener('click', async () => {
            const model = document.getElementById('model-select').value;
            const text = document.getElementById('input-text').value.trim();

            if (!text) {
                alert('Silakan masukkan kalimat Bagongan');
                return;
            }

            await runInference(model, text, 'single');
        });

        // Comparison submit handler
        document.getElementById('compare-submit-btn').addEventListener('click', async () => {
            const text = document.getElementById('compare-input-text').value.trim();

            if (!text) {
                alert('Silakan masukkan kalimat Bagongan');
                return;
            }

            await runComparison(text);
        });

        // Run inference
        async function runInference(model, text, type = 'single') {
            const submitBtn = type === 'single' ? document.getElementById('submit-btn') : document.getElementById(
                'compare-submit-btn');
            submitBtn.disabled = true;

            const resultsContainer = type === 'single' ? document.getElementById('results-container') : document
                .getElementById('compare-results');
            const errorContainer = document.getElementById('error-message');

            try {
                const response = await fetch('/api/infer', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify({
                        model,
                        text
                    })
                });

                if (!response.ok) {
                    const error = await response.json();
                    throw new Error(error.message || 'Inference failed');
                }

                const data = await response.json();

                if (type === 'single') {
                    displayResults(data, resultsContainer);
                    resultsContainer.classList.remove('hidden');
                }

                return data;
            } catch (error) {
                console.error('Inference error:', error);
                errorContainer.textContent = `Error: ${error.message}`;
                errorContainer.classList.remove('hidden');
                resultsContainer.classList.remove('hidden');
            } finally {
                submitBtn.disabled = false;
            }
        }

        // Display inference results
        function displayResults(data, container) {
            document.getElementById('inference-time').textContent = `⏱ ${data.inference_ms}ms`;

            const tokensContainer = document.getElementById('tokens-result');
            tokensContainer.innerHTML = '';

            if (!data.tokens || data.tokens.length === 0) {
                tokensContainer.innerHTML = '<p class="text-gray-400">No tokens received</p>';
                return;
            }

            data.tokens.forEach((token, index) => {
                const label = data.labels[index] || 'X';
                const confidence = data.confidence[index];

                const tokenDiv = document.createElement('div');
                tokenDiv.className = 'token-result';

                let confidenceText = '';
                if (confidence !== null && confidence !== undefined) {
                    confidenceText = `<span class="text-xs text-gray-400 mt-1">${confidence.toFixed(0)}%</span>`;
                }

                tokenDiv.innerHTML = `
                    <div class="token-text">${token}</div>
                    <span class="pos-tag ${label}">${label}</span>
                    ${confidenceText}
                `;

                tokensContainer.appendChild(tokenDiv);
            });
        }

        // Run comparison on all models
        async function runComparison(text) {
            const compareResults = document.getElementById('compare-results');
            const compareLoading = document.getElementById('compare-loading');

            compareLoading.classList.remove('hidden');
            compareResults.classList.add('hidden');

            try {
                const models = ['llama', 'gemma', 'qwen'];
                const results = {};

                for (const model of models) {
                    const data = await runInference(model, text, 'comparison');
                    results[model] = data;
                }

                displayComparison(results);
                compareLoading.classList.add('hidden');
                compareResults.classList.remove('hidden');
            } catch (error) {
                console.error('Comparison error:', error);
                compareLoading.classList.add('hidden');
            }
        }

        // Display comparison results
        function displayComparison(results) {
            const compareResults = document.getElementById('compare-results');
            compareResults.innerHTML = '';

            const modelNames = {
                'llama': '🦙 LLaMA',
                'gemma': '✨ Gemma',
                'qwen': '🌐 Qwen'
            };

            Object.entries(results).forEach(([model, data]) => {
                const card = document.createElement('div');
                card.className = 'card';
                card.innerHTML = `<h3 class="text-lg font-bold text-white mb-4">${modelNames[model]}</h3>`;

                const tokensContainer = document.createElement('div');
                tokensContainer.className = 'flex flex-wrap gap-4 items-start';

                if (data.tokens) {
                    data.tokens.forEach((token, index) => {
                        const label = data.labels[index] || 'X';
                        const tokenDiv = document.createElement('div');
                        tokenDiv.className = 'token-result';
                        tokenDiv.innerHTML = `
                            <div class="token-text">${token}</div>
                            <span class="pos-tag ${label}">${label}</span>
                        `;
                        tokensContainer.appendChild(tokenDiv);
                    });
                }

                card.appendChild(tokensContainer);
                compareResults.appendChild(card);
            });
        }
    </script>
</body>

</html>
