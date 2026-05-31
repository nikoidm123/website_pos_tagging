# ✅ Deployment Checklist - Bagongan POS Tagger

## Pre-Deployment Verification

### Laravel Setup ✓

- [x] `app/Http/Controllers/InferenceController.php` created
- [x] `app/Http/Controllers/ModelController.php` created
- [x] Routes defined in `routes/web.php`
- [x] Views created in `resources/views/home.blade.php`
- [x] `.env` configured with INFERENCE_SERVER_URL
- [x] `config/app.php` includes inference_server_url setting
- [x] Model stats JSON at `storage/app/model_stats.json`

### Frontend Features ✓

- [x] Chat interface with model dropdown
- [x] Text input with Bagongan examples
- [x] Token display with color-coded POS tags
- [x] Model statistics tab
- [x] Comparison mode (all 3 models)
- [x] Inference time display
- [x] Confidence scores per token
- [x] Error handling and user feedback
- [x] Dark theme with Tailwind CSS
- [x] Mobile responsive design

### Backend API ✓

- [x] `POST /api/infer` endpoint
- [x] `GET /api/model-stats` endpoint
- [x] cURL-based communication with Python server
- [x] Error handling and validation
- [x] Inference time measurement

### Documentation ✓

- [x] `POS_TAGGER_README.md` - Full documentation
- [x] `QUICKSTART.md` - Quick start guide
- [x] `inference_server.py` - Sample Python server
- [x] `requirements.txt` - Python dependencies
- [x] `.env.inference` - Python server configuration template

---

## Getting Started - Step by Step

### 1️⃣ Prepare PHP Environment

```bash
cd d:\skripsi\website\pos-tagger

# Install PHP dependencies
composer install

# Build frontend assets
npm install
npm run build

# Clear cache if needed
php artisan cache:clear
php artisan config:clear
```

### 2️⃣ Start Python Inference Server

**Option A: Use Sample Server**

```bash
# Terminal 1
pip install -r requirements.txt
python inference_server.py
```

**Option B: Your Production Server**

- Ensure it runs on `http://localhost:5000`
- Implements `/infer/llama`, `/infer/gemma`, `/infer/qwen`
- Returns proper JSON format (see `POS_TAGGER_README.md`)

### 3️⃣ Start Laravel Development Server

```bash
# Terminal 2
php artisan serve
# Runs on http://localhost:8000
```

### 4️⃣ Open Application

```
Browser: http://localhost:8000
```

---

## What You Get

### Pages & Features

**1. Chat Interface** (`/`)

- Select model from dropdown
- Input Bagongan sentence
- View tokens with POS tags
- See inference time & confidence

**2. Model Statistics** (`/models` tab)

- F1 Macro/Micro scores
- Token accuracy
- Model size & parameters

**3. Comparison Mode** (`/compare` tab)

- Run same input on all 3 models
- Side-by-side results
- Compare predictions

### API Endpoints

**POST /api/infer**

```json
Request: {"model": "llama|gemma|qwen", "text": "..."}
Response: {
  "tokens": [...],
  "labels": [...],
  "confidence": [...],
  "inference_ms": 342
}
```

**GET /api/model-stats**

```json
Response: {
  "models": [
    {
      "id": "llama",
      "name": "LLaMA 2",
      "f1_macro": 0.87,
      "token_accuracy": 0.91,
      ...
    }
  ]
}
```

---

## Configuration

### Change Inference Server

Edit `.env`:

```env
INFERENCE_SERVER_URL=http://your-server:5000
```

### Update Model Stats

Edit `storage/app/model_stats.json`:

```json
{
  "models": [
    {"id": "llama", "f1_macro": 0.87, ...}
  ]
}
```

### Customize Colors

Edit color definitions in `resources/views/home.blade.php` (`:root` section)

---

## Testing Checklist

### Functional Tests

- [ ] Chat tab loads
- [ ] Model dropdown works
- [ ] Inference returns results
- [ ] Model stats tab loads data
- [ ] Comparison mode runs all 3 models
- [ ] Tokens display with correct POS tags
- [ ] Inference time shows
- [ ] Error messages appear when needed

### Integration Tests

- [ ] Python server responds to requests
- [ ] Laravel receives responses correctly
- [ ] Results format matches spec
- [ ] Confidence scores in valid range

### UI Tests

- [ ] Dark theme displays correctly
- [ ] Responsive on mobile
- [ ] Buttons are clickable
- [ ] Loading spinner shows during inference
- [ ] Text input accepts Bagongan text

---

## Troubleshooting

| Problem            | Solution                                                          |
| ------------------ | ----------------------------------------------------------------- |
| "Inference failed" | Verify Python server running: `curl http://localhost:5000/health` |
| Empty model stats  | Check file: `storage/app/model_stats.json` exists & readable      |
| CSS not applying   | Run: `npm run dev` and clear cache                                |
| Port 8000 in use   | Run: `php artisan serve --port=8001`                              |
| CORS errors        | Check Python server has CORS enabled                              |
| White screen       | Check Laravel logs: `storage/logs/laravel.log`                    |

---

## Production Deployment Notes

### Before Going Live

- [ ] Test with actual LLM models (not mock data)
- [ ] Set `APP_DEBUG=false` in `.env`
- [ ] Use production-grade WSGI server (Gunicorn)
- [ ] Implement rate limiting on `/api/infer`
- [ ] Cache model stats (Redis/Memcached)
- [ ] Monitor inference times
- [ ] Set up proper logging
- [ ] Enable HTTPS/SSL
- [ ] Configure proper CORS origins

### Deploy Python Server

```bash
# Use Gunicorn
gunicorn -w 4 -b 0.0.0.0:5000 inference_server:app
```

### Deploy Laravel

```bash
# Build for production
npm run build

# Run migrations
php artisan migrate

# Cache config & routes
php artisan config:cache
php artisan route:cache
```

---

## Performance Tips

✓ Use Gemma (2B) for fastest inference  
✓ Keep input under 100 tokens  
✓ Cache model stats JSON  
✓ Use GPU if available for LLMs  
✓ Monitor inference times  
✓ Implement request queuing if needed

---

## File Structure Summary

```
pos-tagger/
├── app/Http/Controllers/
│   ├── InferenceController.php  ← Handles /api/infer
│   └── ModelController.php      ← Handles /api/model-stats
├── resources/
│   ├── views/home.blade.php     ← Main UI
│   ├── css/app.css
│   └── js/app.js
├── routes/web.php               ← API routes
├── storage/app/
│   └── model_stats.json         ← Model metrics
├── .env                         ← Laravel config
├── config/app.php               ← Inference URL config
├── inference_server.py          ← Sample Python server
├── requirements.txt
├── QUICKSTART.md               ← Quick setup guide
└── POS_TAGGER_README.md        ← Full documentation
```

---

## 🎯 Next Steps

1. Follow [QUICKSTART.md](QUICKSTART.md) to start the application
2. Test with sample Bagongan sentences
3. Review [POS_TAGGER_README.md](POS_TAGGER_README.md) for detailed docs
4. Customize model stats with real performance metrics
5. Replace sample server with actual model inference

---

**Status: ✅ Ready for Development/Deployment**

All components implemented and documented. Ready to connect with actual LLM inference service.
