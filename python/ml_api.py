import pandas as pd
from flask import Flask, request, jsonify
from sklearn.ensemble import RandomForestClassifier
from joblib import dump, load
import os
import numpy as np
from datetime import datetime, timedelta

app = Flask(__name__)
MODEL_DIR = 'models'
os.makedirs(MODEL_DIR, exist_ok=True)

# Sample function to train initial model
def train_initial_model():
    # This would normally be trained with your historical data
    # Using synthetic data for demonstration
    X = pd.DataFrame({
        'mileage': np.random.randint(5000, 150000, 1000),
        'days_since_service': np.random.randint(0, 365, 1000),
        'avg_miles_per_month': np.random.randint(100, 3000, 1000),
        'engine_temp_avg': np.random.normal(90, 10, 1000),
        'oil_pressure_avg': np.random.normal(45, 5, 1000),
        'vibration_avg': np.random.normal(2.5, 1, 1000)
    })
    y = np.random.randint(0, 2, 1000)  # Binary failure indicator
    
    model = RandomForestClassifier(n_estimators=100, random_state=42)
    model.fit(X, y)
    
    # Save the initial model
    dump(model, os.path.join(MODEL_DIR, 'initial_model.joblib'))
    return model

# Load or train initial model
try:
    model = load(os.path.join(MODEL_DIR, 'initial_model.joblib'))
except:
    model = train_initial_model()

@app.route('/predict', methods=['POST'])
def predict():
    try:
        data = request.json
        vehicle_id = data['vehicle_id']
        
        # Prepare features from the request
        features = pd.DataFrame([{
            'mileage': data['current_mileage'],
            'days_since_service': data['days_since_service'],
            'avg_miles_per_month': data['avg_miles_per_month'],
            'engine_temp_avg': data['engine_temp_avg'],
            'oil_pressure_avg': data['oil_pressure_avg'],
            'vibration_avg': data['vibration_avg']
        }])
        
        # Make prediction
        failure_prob = model.predict_proba(features)[0][1]
        
        # Generate recommendations
        recommendations = []
        if failure_prob > 0.7:
            recommendations.append("Immediate service recommended")
        elif failure_prob > 0.4:
            recommendations.append("Schedule service within 2 weeks")
        
        # Estimate failure date (simple linear estimation for demo)
        pred_days = int((failure_prob * 90))  # Scale to 0-90 days
        pred_date = (datetime.now() + timedelta(days=pred_days)).strftime('%Y-%m-%d')
        
        return jsonify({
            "vehicle_id": vehicle_id,
            "prediction_date": datetime.now().strftime('%Y-%m-%d %H:%M:%S'),
            "failure_probability": float(failure_prob),
            "predicted_failure_date": pred_date,
            "recommendations": recommendations
        })
        
    except Exception as e:
        return jsonify({"error": str(e)}), 500

@app.route('/train', methods=['POST'])
def train_model():
    try:
        # In production, this would use your actual historical data
        # For demo, we'll just retrain with some random data
        X = pd.DataFrame({
            'mileage': np.random.randint(5000, 150000, 1000),
            'days_since_service': np.random.randint(0, 365, 1000),
            'avg_miles_per_month': np.random.randint(100, 3000, 1000),
            'engine_temp_avg': np.random.normal(90, 10, 1000),
            'oil_pressure_avg': np.random.normal(45, 5, 1000),
            'vibration_avg': np.random.normal(2.5, 1, 1000)
        })
        y = np.random.randint(0, 2, 1000)
        
        global model
        model = RandomForestClassifier(n_estimators=100, random_state=42)
        model.fit(X, y)
        
        # Save the updated model
        dump(model, os.path.join(MODEL_DIR, 'updated_model.joblib'))
        
        return jsonify({"message": "Model retrained successfully"})
        
    except Exception as e:
        return jsonify({"error": str(e)}), 500

if __name__ == '__main__':
    app.run(host='0.0.0.0', port=5000)