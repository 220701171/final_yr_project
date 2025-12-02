from flask import Flask, request, jsonify
from flask_cors import CORS
from transformers import MarianMTModel, MarianTokenizer

app = Flask(__name__)
CORS(app)

# Correct multilingual MarianMT models that include Tamil
TA_TO_EN = "Helsinki-NLP/opus-mt-mul-en"   # Tamil → English
EN_TO_TA = "Helsinki-NLP/opus-mt-en-mul"   # English → Tamil

print("🔥 Loading Tamil → English model...")
ta_en_tokenizer = MarianTokenizer.from_pretrained(TA_TO_EN)
ta_en_model = MarianMTModel.from_pretrained(TA_TO_EN)

print("🔥 Loading English → Tamil model...")
en_ta_tokenizer = MarianTokenizer.from_pretrained(EN_TO_TA)
en_ta_model = MarianMTModel.from_pretrained(EN_TO_TA)


def translate(text, direction):
    if direction == "ta-en":
        tokenizer = ta_en_tokenizer
        model = ta_en_model
    else:
        tokenizer = en_ta_tokenizer
        model = en_ta_model

    encoded = tokenizer(text, return_tensors="pt", padding=True)
    output = model.generate(**encoded)
    translated = tokenizer.decode(output[0], skip_special_tokens=True)
    return translated


@app.route("/translate", methods=["POST"])
def translate_text():
    data = request.get_json()
    text = data["text"]
    direction = data["direction"]   # "ta-en" or "en-ta"

    translated = translate(text, direction)
    return jsonify({"translated_text": translated})


if __name__ == "__main__":
    print("🚀 Translation API running: http://127.0.0.1:5000/translate")
    app.run(debug=False, use_reloader=False)

