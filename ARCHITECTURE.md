# 🏗️ Architecture Overview - Bagongan POS Tagger

## System Architecture Diagram

```
┌─────────────────────────────────────────────────────────────────────────┐
│                         BAGONGAN POS TAGGER                             │
└─────────────────────────────────────────────────────────────────────────┘

┌──────────────────────────────────────────────────────────────────────┐
│                        BROWSER / CLIENT                              │
├──────────────────────────────────────────────────────────────────────┤
│                                                                       │
│  ┌───────────────────────────────────────────────────────────────┐  │
│  │               resources/views/home.blade.php                  │  │
│  │  ┌─────────────┐  ┌──────────────┐  ┌─────────────────────┐  │  │
│  │  │   Chat Tab  │  │   Models Tab │  │ Comparison Tab      │  │  │
│  │  └─────────────┘  └──────────────┘  └─────────────────────┘  │  │
│  └───────────────────────────────────────────────────────────────┘  │
│                              ▼ Fetch API                             │
│                         (JSON requests)                              │
└──────────────────────────────────────────────────────────────────────┘
                                ▼
                    ┌───────────────────────┐
                    │  Network / HTTP       │
                    └───────────────────────┘
                                ▼
┌──────────────────────────────────────────────────────────────────────┐
│                      LARAVEL BACKEND (localhost:8000)                │
├──────────────────────────────────────────────────────────────────────┤
│                                                                       │
│  ┌──────────────────────────────────────────────────────────────┐   │
│  │                    routes/web.php                            │   │
│  │  GET   /                    → view('home')                  │   │
│  │  POST  /api/infer          → InferenceController@infer     │   │
│  │  GET   /api/model-stats    → ModelController@stats         │   │
│  └──────────────────────────────────────────────────────────────┘   │
│                                ▼                                     │
│  ┌──────────────────────────────────────────────────────────────┐   │
│  │         app/Http/Controllers/                               │   │
│  │  ┌────────────────────────────────────────────────────────┐ │   │
│  │  │ InferenceController@infer()                            │ │   │
│  │  │  1. Validate request (model, text)                     │ │   │
│  │  │  2. Call callInferenceServer()                         │ │   │
│  │  │  3. Return JSON response                               │ │   │
│  │  │     {tokens, labels, confidence, inference_ms}         │ │   │
│  │  └────────────────────────────────────────────────────────┘ │   │
│  │  ┌────────────────────────────────────────────────────────┐ │   │
│  │  │ ModelController@stats()                                │ │   │
│  │  │  1. Read storage/app/model_stats.json                  │ │   │
│  │  │  2. Return JSON with all model metrics                 │ │   │
│  │  └────────────────────────────────────────────────────────┘ │   │
│  └──────────────────────────────────────────────────────────────┘   │
│                                                                       │
│  ┌──────────────────────────────────────────────────────────────┐   │
│  │  Data Files                                                  │   │
│  │  ├─ storage/app/model_stats.json                            │   │
│  │  │  └─ {models: [{id, name, f1_macro, token_accuracy}]}    │   │
│  │  └─ config/app.php                                          │   │
│  │     └─ inference_server_url: env('INFERENCE_SERVER_URL')   │   │
│  └──────────────────────────────────────────────────────────────┘   │
│                                                                       │
└──────────────────────────────────────────────────────────────────────┘
                                ▼ cURL HTTP
                    ┌───────────────────────┐
                    │  Network / HTTP       │
                    │ localhost:5000        │
                    └───────────────────────┘
                                ▼
┌──────────────────────────────────────────────────────────────────────┐
│             PYTHON INFERENCE SERVER (localhost:5000)                 │
├──────────────────────────────────────────────────────────────────────┤
│  inference_server.py                                                 │
│                                                                       │
│  ┌──────────────────────────────────────────────────────────────┐   │
│  │ Flask App                                                    │   │
│  │  POST /infer/llama   → LLaMA 2 7B Model                     │   │
│  │  POST /infer/gemma   → Gemma 2B Model                       │   │
│  │  POST /infer/qwen    → Qwen 7B Model                        │   │
│  │                                                              │   │
│  │  Input:  {"text": "Inyong arep lunga maring pasar"}         │   │
│  │  Output: {                                                   │   │
│  │    "tokens": ["Inyong", "arep", "lunga", ...],             │   │
│  │    "labels": ["PRON", "AUX", "VERB", ...],                │   │
│  │    "confidence": [0.95, 0.92, 0.98, ...],                 │   │
│  │    "inference_ms": 342                                      │   │
│  │  }                                                           │   │
│  └──────────────────────────────────────────────────────────────┘   │
│                                                                       │
│  ┌──────────────────────────────────────────────────────────────┐   │
│  │ Models (loaded into memory)                                 │   │
│  │  • models['llama'] = POSTagger('LLaMA 2 7B')               │   │
│  │  • models['gemma'] = POSTagger('Gemma 2B')                 │   │
│  │  • models['qwen']  = POSTagger('Qwen 7B')                  │   │
│  └──────────────────────────────────────────────────────────────┘   │
│                                                                       │
└──────────────────────────────────────────────────────────────────────┘
```

---

## Data Flow

### 1️⃣ Inference Request Flow

```
User Types Text
     ▼
Click "Analyze" Button
     ▼
fetch('/api/infer', {
  method: 'POST',
  body: {model: 'llama', text: '...'}
})
     ▼
Laravel InferenceController@infer
     ▼
Validate input
     ▼
Call Python Server (cURL)
     ▼
Python Server runs inference
     ▼
Return {tokens, labels, confidence, inference_ms}
     ▼
Display Results in UI
     ▼
Show POS tags with colors
Show inference time
Show confidence scores
```

### 2️⃣ Model Stats Request Flow

```
User Clicks "Model Statistics"
     ▼
fetch('/api/model-stats')
     ▼
Laravel ModelController@stats
     ▼
Read storage/app/model_stats.json
     ▼
Return JSON
     ▼
Display Model Cards
Show F1 scores
Show accuracy
Show parameters
```

---

## Technology Stack

### Frontend

- **HTML/Blade**: `resources/views/home.blade.php`
- **CSS**: Tailwind CSS with dark theme
- **JavaScript**: Vanilla JS with Fetch API
- **No frameworks**: Vue, React, or other frameworks NOT used

### Backend

- **Framework**: Laravel 11
- **PHP Version**: 8.1+
- **Controllers**: InferenceController, ModelController
- **HTTP Client**: cURL for Python integration
- **Configuration**: `config/app.php`

### Data

- **Model Stats**: JSON file (`storage/app/model_stats.json`)
- **Database**: SQLite (optional, for Laravel sessions)
- **Environment**: `.env` configuration

### Inference

- **Python Framework**: Flask
- **Server**: Running on `localhost:5000`
- **Communication**: HTTP JSON API
- **Models**: LLaMA 2, Gemma, Qwen (external)

---

## Component Interaction

```
┌────────────────────────┐
│  HTML UI Component     │
│  (Model Selector,      │
│   Text Input,          │
│   Results Display)     │
└────────────────────────┘
          ▼
┌────────────────────────┐
│  JavaScript Handler    │
│  - Event Listeners     │
│  - Form Submission     │
│  - API Calls (Fetch)   │
│  - DOM Updates         │
└────────────────────────┘
          ▼
┌────────────────────────────────┐
│  Laravel REST API              │
│  POST /api/infer               │
│  GET  /api/model-stats         │
└────────────────────────────────┘
          ▼
┌────────────────────────────────┐
│  Controller Logic               │
│  - Validate Input              │
│  - Call External Services      │
│  - Format Response             │
└────────────────────────────────┘
          ▼
┌────────────────────────────────┐
│  Python Inference Server       │
│  /infer/llama                  │
│  /infer/gemma                  │
│  /infer/qwen                   │
└────────────────────────────────┘
          ▼
┌────────────────────────────────┐
│  LLM Models                    │
│  - Tokenization               │
│  - POS Tagging                │
│  - Confidence Scoring         │
└────────────────────────────────┘
```

---

## Deployment Architecture

```
Development Environment:
├── Laravel Dev Server (port 8000)
│   └── php artisan serve
├── Python Server (port 5000)
│   └── python inference_server.py
└── Browser
    └── http://localhost:8000

Production Environment:
├── Nginx/Apache
│   └── Laravel Application
├── Gunicorn/uWSGI
│   └── Python Inference Server
├── Redis/Memcached
│   └── Caching Layer
└── Load Balancer (optional)
    └── Distribute requests
```

---

## Security Considerations

### Implemented

- ✅ CSRF protection (Laravel default)
- ✅ Input validation (controller)
- ✅ Request validation (POST /api/infer)
- ✅ Error handling
- ✅ No SQL injection (using JSON file)

### Recommended for Production

- 🔒 Rate limiting on `/api/infer`
- 🔒 Authentication/Authorization
- 🔒 HTTPS/TLS encryption
- 🔒 CORS configuration
- 🔒 Request logging and monitoring
- 🔒 API versioning
- 🔒 Timeout configuration

---

## Performance Characteristics

### Frontend

- Load time: < 2 seconds
- No build step needed (Tailwind inline)
- Vanilla JS: ~10KB minified
- Responsive: Mobile to 4K

### Backend

- API response: 10-50ms (excluding inference)
- Model loading: One-time at server start
- Inference time: Depends on model (reported back)
- Concurrent requests: Limited by model capacity

### Overall

- Inference bottleneck: Python model inference
- Optimize by: Using smaller models, GPU, batching
- Cache: Model stats (JSON)
- Scale: Horizontal (multiple inference servers)

---

## Configuration Points

1. **Inference Server URL**: `.env` → `INFERENCE_SERVER_URL`
2. **Model Stats**: `storage/app/model_stats.json`
3. **App Config**: `config/app.php` → `inference_server_url`
4. **Frontend Colors**: `resources/views/home.blade.php` → `:root` CSS
5. **POS Tags**: Update in JS color mapping in home.blade.php

---

## Extensibility

### Add New Model

1. Update Python server with new endpoint `/infer/new-model`
2. Add to model selection dropdown in home.blade.php
3. Update model_stats.json with new model metrics
4. Validation in InferenceController automatically handles it

### Add New POS Tags

1. Define color in `:root` CSS section
2. Add to `POS_COLORS` JS object
3. Add Tailwind color class in `<style>`
4. Python server will return the new tag

### Customize UI

- Edit `resources/views/home.blade.php`
- Change layout, colors, text
- Add new tabs/sections
- Tailwind CSS is responsive by default

---

## Monitoring & Debugging

### Logs

- **Laravel**: `storage/logs/laravel.log`
- **Python**: Console output (or configure logging)

### Browser DevTools

- Network tab: Monitor API requests/responses
- Console: JavaScript errors
- Application: Check local storage, cookies

### API Testing

```bash
# Test inference endpoint
curl -X POST http://localhost:8000/api/infer \
  -H "Content-Type: application/json" \
  -d '{"model": "llama", "text": "Inyong arep lunga"}'

# Test model stats
curl http://localhost:8000/api/model-stats
```

---

**Architecture designed for simplicity, clarity, and extensibility.** ✨
