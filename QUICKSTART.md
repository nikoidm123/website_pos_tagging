# Quick Start Guide - Bagongan POS Tagger

## 🚀 Start in 5 Minutes

### Step 1: Setup Laravel Application

```bash
cd d:\skripsi\website\pos-tagger

# Install dependencies (if not already done)
composer install
npm install

# Generate APP_KEY if empty
php artisan key:generate

# Build assets
npm run build
```

### Step 2: Start the Python Inference Server

Option A: Use the provided sample server

```bash
# Install Python dependencies
pip install flask flask-cors python-dotenv

# Run the sample server (in a separate terminal)
python inference_server.py

# Server will run on http://localhost:5000
```

Option B: Use your own LLM inference server

- Ensure it runs on `http://localhost:5000`
- Implements endpoints: `/infer/llama`, `/infer/gemma`, `/infer/qwen`
- Each endpoint accepts: `{"text": "sentence"}`
- Each endpoint returns: `{"tokens": [], "labels": [], "confidence": [], "inference_ms": 0}`

### Step 3: Start Laravel Development Server

```bash
# In another terminal
php artisan serve

# Server will run on http://localhost:8000
```

### Step 4: Open in Browser

Visit: **http://localhost:8000**

---

## 📝 Project Structure Reference

```
/app
  ├─ Http/Controllers/
  │  ├─ InferenceController.php  # Handles inference requests
  │  └─ ModelController.php      # Handles model stats
  └─ Models/
     └─ User.php

/routes
  └─ web.php                     # Defines /api/infer and /api/model-stats

/resources
  ├─ views/
  │  └─ home.blade.php          # Main UI (chat interface)
  ├─ css/
  │  └─ app.css                 # Tailwind CSS
  └─ js/
     └─ app.js

/storage
  └─ app/
     └─ model_stats.json        # Model performance stats

/.env                           # Environment configuration

/POS_TAGGER_README.md          # Full documentation

/inference_server.py           # Sample Python server
```

---

## 🎯 Features Implemented

✅ **Chat Interface** - Type Bagongan sentences and get POS tags  
✅ **Model Selection** - Choose between LLaMA, Gemma, or Qwen  
✅ **Token Visualization** - Color-coded POS tags for each token  
✅ **Inference Time** - Display how long the inference took  
✅ **Model Statistics** - View F1 scores and accuracy for each model  
✅ **Comparison Mode** - Run same input on all 3 models  
✅ **Responsive Design** - Mobile-friendly dark theme with Tailwind CSS  
✅ **Error Handling** - Graceful error messages if inference fails

---

## 🔧 Configuration

### Change Inference Server URL

Edit `.env`:

```env
INFERENCE_SERVER_URL=http://your-server:5000
```

Or edit `config/app.php`:

```php
'inference_server_url' => env('INFERENCE_SERVER_URL', 'http://localhost:5000'),
```

### Update Model Stats

Edit `storage/app/model_stats.json`:

```json
{
  "models": [
    {
      "id": "llama",
      "name": "LLaMA 2",
      "f1_macro": 0.87,
      "f1_micro": 0.89,
      "token_accuracy": 0.91,
      ...
    }
  ]
}
```

---

## 💡 API Examples

### Run Inference

```bash
curl -X POST http://localhost:8000/api/infer \
  -H "Content-Type: application/json" \
  -d '{"model": "llama", "text": "Inyong arep lunga maring pasar"}'
```

**Response:**

```json
{
    "tokens": ["Inyong", "arep", "lunga", "maring", "pasar"],
    "labels": ["PRON", "AUX", "VERB", "ADP", "NOUN"],
    "confidence": [0.95, 0.92, 0.98, 0.87, 0.99],
    "inference_ms": 342
}
```

### Get Model Stats

```bash
curl http://localhost:8000/api/model-stats
```

---

## 🧪 Testing

### Frontend Testing Checklist

- [ ] Chat tab loads correctly
- [ ] Model dropdown works
- [ ] Text input accepts Bagongan sentences
- [ ] Submit button sends request
- [ ] Results display with tokens and POS tags
- [ ] Inference time shows correctly
- [ ] Model info card updates when model changes
- [ ] Model Statistics tab loads all models
- [ ] Comparison mode runs all 3 models
- [ ] Dark theme displays properly
- [ ] Mobile responsive (test on small screens)

### API Testing Checklist

- [ ] POST `/api/infer` returns correct format
- [ ] GET `/api/model-stats` returns model data
- [ ] Error handling works (invalid model, empty text)
- [ ] Inference time is reasonable
- [ ] Confidence scores are between 0-1

---

## 🐛 Common Issues

| Issue                     | Solution                                                    |
| ------------------------- | ----------------------------------------------------------- |
| "Inference failed" error  | Verify Python server is running on localhost:5000           |
| Model stats not loading   | Check `storage/app/model_stats.json` exists and is readable |
| Tailwind CSS not applying | Run `npm run dev` and clear browser cache                   |
| CSRF token error          | Ensure you're accessing via http://localhost:8000           |
| Port 8000 already in use  | Change with `php artisan serve --port=8001`                 |

---

## 📚 Example Bagongan Sentences to Test

```
Inyong arep lunga maring pasar
Kiye kae ora apik
Inyong tuku lenga ing toko
Arep lunga nang meja?
Ora iso ora iso
Enyong soro tuku pelem
Dewe tuku barang
```

---

## 🎨 Customization

### Change Colors

Edit the color definitions in `resources/views/home.blade.php`:

```css
:root {
    --color-noun: #3b82f6; /* Change these hex codes */
    --color-verb: #10b981;
    /* ... */
}
```

### Add New POS Tags

1. Add color to the `:root` section
2. Update the POS_COLORS object in JavaScript
3. Add corresponding Tailwind CSS class in the `<style>` section

### Change Layout

The layout is responsive and built with Tailwind CSS. Edit `resources/views/home.blade.php` to customize the grid, spacing, or component sizes.

---

## 📞 Support

For issues or questions:

1. Check the [full documentation](POS_TAGGER_README.md)
2. Review error messages in browser console
3. Check Laravel logs in `storage/logs/`
4. Verify Python server is running and responding

---

**Ready to go! 🚀 Visit http://localhost:8000 after starting both servers.**
