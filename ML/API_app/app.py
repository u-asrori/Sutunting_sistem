from flask import Flask, request, jsonify
import sys
import os
import traceback
import joblib

BASE_DIR = os.path.abspath(os.path.join(os.path.dirname(__file__), ".."))
sys.path.append(BASE_DIR)

MODEL_DIR = os.path.join(BASE_DIR, "ml_models")

from predict import predict_data

app = Flask(__name__)

@app.route("/")
def home():
    return "ML API Stunting is Running"

@app.route("/predict", methods=["POST"])
def predict():
    try:
        data = request.get_json(force=True)

        required = ["jk", "usia", "bb", "tb"]
        for r in required:
            if r not in data:
                return jsonify({
                    "status": "error",
                    "message": f"Field {r} wajib diisi"
                }), 400

        jk = int(data["jk"])
        usia = float(data["usia"])
        bb = float(data["bb"])
        tb = float(data["tb"])

        result = predict_data([jk, usia, bb, tb])

        return jsonify({
            "status": "success",
            **result
        })

    except Exception as e:
        return jsonify({
            "status": "error",
            "message": str(e),
            "trace": traceback.format_exc()
        }), 500

@app.route("/metrics", methods=["GET"])
def metrics():
    try:
        metrics = joblib.load(
            os.path.join(MODEL_DIR, "model_metrics.joblib")
        )

        return jsonify({
            "status": "success",
            "random_forest": metrics["random_forest"],
            "decision_tree": metrics["decision_tree"],
            "best_model": metrics["best_model"]
        })

    except Exception as e:
        return jsonify({
            "status": "error",
            "message": str(e)
        }), 500

if __name__ == "__main__":
    app.run(host="0.0.0.0", port=5000, debug=True)