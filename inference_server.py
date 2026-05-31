"""
Sample Python Inference Server for Bagongan POS Tagger
======================================================

This is a minimal Flask server example that matches the expected API format.
For production, replace the mock logic with actual model inference code.

Install dependencies:
    pip install flask python-dotenv

Usage:
    python inference_server.py

The server will run on http://localhost:5000
"""

from flask import Flask, request, jsonify
from flask_cors import CORS
import time
import os
from dotenv import load_dotenv

load_dotenv()

app = Flask(__name__)
CORS(app)  # Enable CORS for cross-origin requests

# Mock POS tagger (replace with actual model inference)
class POSTagger:
    def __init__(self, model_name):
        self.model_name = model_name
        print(f"Loaded model: {model_name}")
    
    def tag(self, text):
        """
        Tag a sentence with POS labels.
        
        Returns:
            tokens: list of tokens
            labels: list of POS labels
            confidence: list of confidence scores
        """
        # This is a mock implementation
        # Replace with actual model inference code
        
        tokens = text.split()
        
        # Mock POS labels (replace with actual inference)
        mock_labels = {
            'inyong': 'PRON', 'saya': 'PRON', 'ngaku': 'PRON',
            'arep': 'AUX', 'akan': 'AUX', 'iki': 'DET',
            'lunga': 'VERB', 'pergi': 'VERB', 'tuku': 'VERB', 'beli': 'VERB',
            'maring': 'ADP', 'ke': 'ADP', 'di': 'ADP', 'ing': 'ADP',
            'pasar': 'NOUN', 'toko': 'NOUN', 'umah': 'NOUN', 'lenga': 'NOUN',
            'ora': 'AUX', 'tidak': 'AUX', 'ndak': 'AUX',
            'apik': 'ADJ', 'bagus': 'ADJ', 'jelek': 'ADJ',
            'kiye': 'DET', 'ini': 'DET', 'kae': 'DET', 'itu': 'DET',
        }
        
        labels = []
        confidence = []
        
        for token in tokens:
            token_lower = token.lower()
            label = mock_labels.get(token_lower, 'X')
            labels.append(label)
            # Mock confidence (replace with actual model confidence)
            confidence.append(0.85 + (len(token_lower) % 15) / 100)
        
        return tokens, labels, confidence

# Initialize models
models = {
    'llama': POSTagger('LLaMA 2 7B'),
    'gemma': POSTagger('Gemma 2B'),
    'qwen': POSTagger('Qwen 7B'),
}

@app.route('/health', methods=['GET'])
def health():
    """Health check endpoint"""
    return jsonify({'status': 'healthy', 'timestamp': time.time()})

@app.route('/infer/llama', methods=['POST'])
def infer_llama():
    """Inference endpoint for LLaMA model"""
    return run_inference('llama')

@app.route('/infer/gemma', methods=['POST'])
def infer_gemma():
    """Inference endpoint for Gemma model"""
    return run_inference('gemma')

@app.route('/infer/qwen', methods=['POST'])
def infer_qwen():
    """Inference endpoint for Qwen model"""
    return run_inference('qwen')

def run_inference(model_name):
    """Run inference on the specified model"""
    try:
        data = request.json
        text = data.get('text', '').strip()
        
        if not text:
            return jsonify({'error': 'Empty text'}), 400
        
        if model_name not in models:
            return jsonify({'error': 'Unknown model'}), 400
        
        # Measure inference time
        start_time = time.time()
        
        # Get model and run inference
        model = models[model_name]
        tokens, labels, confidence = model.tag(text)
        
        inference_ms = int((time.time() - start_time) * 1000)
        
        return jsonify({
            'tokens': tokens,
            'labels': labels,
            'confidence': confidence,
            'inference_ms': inference_ms,
            'model': model_name,
        }), 200
    
    except Exception as e:
        print(f"Error in {model_name} inference: {str(e)}")
        return jsonify({'error': str(e)}), 500

@app.route('/models', methods=['GET'])
def get_models():
    """Get list of available models"""
    return jsonify({
        'models': [
            {'id': 'llama', 'name': 'LLaMA 2', 'size': '7B'},
            {'id': 'gemma', 'name': 'Gemma', 'size': '2B'},
            {'id': 'qwen', 'name': 'Qwen', 'size': '7B'},
        ]
    })

if __name__ == '__main__':
    port = int(os.getenv('FLASK_PORT', 5000))
    debug = os.getenv('FLASK_DEBUG', 'False').lower() == 'true'
    
    print(f"""
    ╔════════════════════════════════════════════╗
    ║  Bagongan POS Tagger Inference Server      ║
    ║  Running on http://localhost:{port}              ║
    ║  Debug: {str(debug).ljust(32)}║
    ╚════════════════════════════════════════════╝
    """)
    
    app.run(
        host='0.0.0.0',
        port=port,
        debug=debug,
        threaded=True,
    )
