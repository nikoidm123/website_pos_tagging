# 🏷️ Bagongan POS Tagger - Inference UI

A modern, interactive Laravel web application for Part-of-Speech (POS) tagging of **Basa Bagongan** — a local dialect from Indramayu, West Java, Indonesia.

This application provides a user-friendly interface to run inference on three state-of-the-art local LLM models:

- 🦙 **LLaMA 2** (7B parameters)
- ✨ **Gemma** (2B parameters)
- 🌐 **Qwen** (7B parameters)

## Features

### 1. **Chat Interface** 💬

- Clean, dark-themed chat UI for inputting Bagongan sentences
- Model selector dropdown (Gemma, Qwen, LLaMA)
- Real-time inference with response time display
- Token-level POS tagging with visual badges
- Confidence scores per token (if available)
- Example Bagongan phrases for reference

### 2. **Model Statistics** 📊

- View detailed metrics for each model:
    - F1 Macro & Micro scores
    - Token-level accuracy
    - Model size and parameters
    - Best checkpoint information
- Performance comparison across models

### 3. **Comparison Mode** 🔍

- Run the same input on all 3 models simultaneously
- Side-by-side result visualization
- Highlight differences in POS predictions
- Useful for model evaluation and debugging

### 4. **POS Label Color Coding** 🎨

All POS tags are color-coded for easy recognition:

- **NOUN** (Kata Benda) - Blue
- **VERB** (Kata Kerja) - Green
- **ADJ** (Kata Sifat) - Amber
- **AUX** (Pembantu Kerja) - Purple
- **PRON** (Kata Ganti) - Pink
- **ADV** (Kata Keterangan) - Cyan
- And 11 more tag types with distinct colors

## Stack

- **Backend**: Laravel 11
- **Frontend**: Blade Templating + Vanilla JavaScript (Fetch API)
- **Styling**: Tailwind CSS with dark theme
- **Models**: Python inference server (Flask/FastAPI) on localhost:5000
- **Database**: SQLite (optional, for session/cache)

## Installation & Setup

### Prerequisites

- PHP 8.1+
- Composer
- Node.js 18+ & npm/pnpm
- Python inference server running on `localhost:5000`

### 1. Clone & Install Dependencies

```bash
cd d:\skripsi\website\pos-tagger

# Install PHP dependencies
composer install

# Install Node dependencies
npm install
# or
pnpm install
```

### 2. Environment Configuration

```bash
# Copy .env file (already configured with APP_KEY)
# Verify these settings in .env:
APP_NAME="Bagongan POS Tagger"
APP_DEBUG=true
APP_URL=http://localhost
INFERENCE_SERVER_URL=http://localhost:5000
```

### 3. Database Setup

```bash
# Create SQLite database (if needed)
php artisan migrate
```

### 4. Build Assets

```bash
# Build CSS/JS with Tailwind & Vite
npm run dev
# or for production:
npm run build
```

### 5. Start Development Server

```bash
# In one terminal: Start Laravel dev server
php artisan serve

# In another terminal: Watch for asset changes
npm run dev
```

Visit: **http://localhost:8000**

## API Endpoints

### POST `/api/infer`

**Run inference on selected model**

**Request:**

```json
{
    "model": "llama|gemma|qwen",
    "text": "Inyong arep lunga maring pasar"
}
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

### GET `/api/model-stats`

**Get performance statistics for all models**

**Response:**

```json
{
  "models": [
    {
      "id": "llama",
      "name": "LLaMA 2",
      "size": "7B",
      "f1_macro": 0.87,
      "f1_micro": 0.89,
      "token_accuracy": 0.91,
      "best_checkpoint": "checkpoint-500",
      "parameters": "7 Billion"
    },
    ...
  ]
}
```

## Python Inference Server

The application expects a Python inference server running on `localhost:5000` with these endpoints:

### POST `/infer/llama`

### POST `/infer/gemma`

### POST `/infer/qwen`

Each endpoint should accept:

```json
{
    "text": "Bagongan sentence here"
}
```

And return:

```json
{
  "tokens": ["token1", "token2", ...],
  "labels": ["POS1", "POS2", ...],
  "confidence": [0.95, 0.92, ...],
  "inference_ms": 342
}
```

**Example Python Flask Server:**

```python
from flask import Flask, request, jsonify
import time

app = Flask(__name__)

@app.route('/infer/llama', methods=['POST'])
def infer_llama():
    data = request.json
    text = data.get('text', '')

    # Your LLaMA inference logic here
    start = time.time()
    tokens = text.split()
    labels = ["NOUN", "VERB", "AUX", "NOUN", "ADP", "NOUN"]  # Mock POS tags
    confidence = [0.95] * len(tokens)

    inference_ms = int((time.time() - start) * 1000)

    return jsonify({
        'tokens': tokens,
        'labels': labels,
        'confidence': confidence,
        'inference_ms': inference_ms
    })

if __name__ == '__main__':
    app.run(debug=True, port=5000)
```

## Example Bagongan Sentences

Here are some example sentences in Basa Bagongan to test:

| Sentence                       | English Translation       |
| ------------------------------ | ------------------------- |
| Inyong arep lunga maring pasar | I will go to the market   |
| Kiye kae ora apik              | This is not good          |
| Inyong tuku lenga ing toko     | I buy oil at the store    |
| Arep lunga nang meja?          | Will you go to the table? |
| Ora iso ora iso                | I can't, I can't          |

## File Structure

```
resources/
├── views/
│   └── home.blade.php          # Main chat interface
├── css/
│   └── app.css                 # Tailwind CSS (compiled)
└── js/
    └── app.js                  # JavaScript bundle

app/Http/Controllers/
├── InferenceController.php     # Handles /api/infer requests
└── ModelController.php         # Handles /api/model-stats requests

routes/
└── web.php                     # API routes

storage/
└── app/
    └── model_stats.json        # Model statistics data

config/
└── app.php                     # Application config (includes inference_server_url)
```

## Configuration

### Inference Server URL

Change the inference server URL in `.env`:

```env
INFERENCE_SERVER_URL=http://localhost:5000
```

Or edit `config/app.php` if you need to change it programmatically.

### Dark Theme

The application uses a dark theme by default with Tailwind CSS. To customize colors, edit the CSS variables at the top of `resources/views/home.blade.php`:

```css
:root {
    --color-noun: #3b82f6; /* blue */
    --color-verb: #10b981; /* green */
    --color-adj: #f59e0b; /* amber */
    /* ... more colors ... */
}
```

## Troubleshooting

### Inference Request Fails with "Server Returned Status 500"

- Verify Python server is running on `localhost:5000`
- Check `INFERENCE_SERVER_URL` in `.env`
- Verify the request format matches your Python server expectations

### Model Statistics Not Loading

- Check if `storage/app/model_stats.json` exists
- Verify file permissions are readable
- Check browser console for detailed error messages

### Tailwind CSS Not Applied

- Run `npm run dev` to rebuild assets
- Clear browser cache
- Verify `resources/css/app.css` imports `@import 'tailwindcss';`

### CSRF Token Mismatch Error

- The Blade view automatically includes CSRF tokens in POST requests
- Ensure `@csrf` is included in forms (already done in our setup)

## Performance Tips

1. **Model Size**: Start with Gemma (2B) for faster inference
2. **Input Length**: Keep sentences under 100 tokens for best performance
3. **Server Resources**: Ensure adequate GPU/CPU for LLM inference
4. **Caching**: Consider caching model stats to reduce database queries

## License

This project is part of a linguistic research initiative for Basa Bagongan preservation.

## References

- **Basa Bagongan**: A dialect spoken in Indramayu, West Java, Indonesia
- **POS Tagging**: Universal Dependencies POS tag set
- **Models**: LLaMA, Gemma, Qwen by Meta, Google, and Alibaba respectively

---

**Made with ❤️ for preserving Basa Bagongan linguistic heritage**
