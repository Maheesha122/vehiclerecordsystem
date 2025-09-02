import pandas as pd
from flask import Flask, request, jsonify
from sklearn.ensemble import RandomForestClassifier
from sklearn.model_selection import train_test_split, cross_val_score, StratifiedKFold
from sklearn.metrics import accuracy_score, classification_report, confusion_matrix
from sklearn.metrics import precision_score, recall_score, f1_score, roc_auc_score
from joblib import dump, load
import os
import numpy as np
from datetime import datetime, timedelta
import json

app = Flask(__name__)
MODEL_DIR = 'models'
ACCURACY_LOG_FILE = os.path.join(MODEL_DIR, 'accuracy_log.json')
os.makedirs(MODEL_DIR, exist_ok=True)

# Initialize accuracy log if it doesn't exist
if not os.path.exists(ACCURACY_LOG_FILE):
    with open(ACCURACY_LOG_FILE, 'w') as f:
        json.dump([], f)

def log_accuracy_metrics(metrics):
    """Log accuracy metrics to JSON file"""
    try:
        with open(ACCURACY_LOG_FILE, 'r') as f:
            log_data = json.load(f)
    except:
        log_data = []
    
    # Add timestamp to metrics
    metrics['timestamp'] = datetime.now().strftime('%Y-%m-%d %H:%M:%S')
    log_data.append(metrics)
    
    # Keep only last 100 entries
    if len(log_data) > 100:
        log_data = log_data[-100:]
    
    with open(ACCURACY_LOG_FILE, 'w') as f:
        json.dump(log_data, f, indent=2)
    
    return metrics

def get_accuracy_history():
    """Get accuracy history from log file"""
    try:
        with open(ACCURACY_LOG_FILE, 'r') as f:
            return json.load(f)
    except:
        return []

# Sample function to train initial model with evaluation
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
    
    # Split data into training and testing sets
    X_train, X_test, y_train, y_test = train_test_split(X, y, test_size=0.2, random_state=42, stratify=y)
    
    model = RandomForestClassifier(n_estimators=100, random_state=42)
    model.fit(X_train, y_train)
    
    # Make predictions on test set
    y_pred = model.predict(X_test)
    y_pred_proba = model.predict_proba(X_test)[:, 1]
    
    # Calculate metrics
    accuracy = accuracy_score(y_test, y_pred)
    precision = precision_score(y_test, y_pred)
    recall = recall_score(y_test, y_pred)
    f1 = f1_score(y_test, y_pred)
    roc_auc = roc_auc_score(y_test, y_pred_proba)
    
    # Log metrics
    metrics = {
        'type': 'initial_training',
        'accuracy': accuracy,
        'precision': precision,
        'recall': recall,
        'f1_score': f1,
        'roc_auc': roc_auc,
        'test_samples': len(y_test)
    }
    log_accuracy_metrics(metrics)
    
    print(f"Model Accuracy: {accuracy:.4f}")
    print(f"Precision: {precision:.4f}")
    print(f"Recall: {recall:.4f}")
    print(f"F1 Score: {f1:.4f}")
    print(f"ROC AUC: {roc_auc:.4f}")
    
    # Save the initial model
    dump(model, os.path.join(MODEL_DIR, 'initial_model.joblib'))
    
    return model

# Load or train initial model
try:
    model = load(os.path.join(MODEL_DIR, 'initial_model.joblib'))
    print("Loaded existing model")
except:
    print("Training initial model")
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
        
        # Split data
        X_train, X_test, y_train, y_test = train_test_split(X, y, test_size=0.2, random_state=42, stratify=y)
        
        global model
        model = RandomForestClassifier(n_estimators=100, random_state=42)
        model.fit(X_train, y_train)
        
        # Evaluate new model
        y_pred = model.predict(X_test)
        y_pred_proba = model.predict_proba(X_test)[:, 1]
        
        accuracy = accuracy_score(y_test, y_pred)
        precision = precision_score(y_test, y_pred)
        recall = recall_score(y_test, y_pred)
        f1 = f1_score(y_test, y_pred)
        roc_auc = roc_auc_score(y_test, y_pred_proba)
        
        # Log metrics
        metrics = {
            'type': 'retraining',
            'accuracy': accuracy,
            'precision': precision,
            'recall': recall,
            'f1_score': f1,
            'roc_auc': roc_auc,
            'test_samples': len(y_test)
        }
        log_accuracy_metrics(metrics)
        
        # Save the updated model
        dump(model, os.path.join(MODEL_DIR, 'updated_model.joblib'))
        
        return jsonify({
            "message": "Model retrained successfully",
            "accuracy": accuracy,
            "precision": precision,
            "recall": recall,
            "f1_score": f1,
            "roc_auc": roc_auc
        })
        
    except Exception as e:
        return jsonify({"error": str(e)}), 500

@app.route('/evaluate', methods=['GET'])
def evaluate_model():
    try:
        # Generate test data (in production, use your actual test data)
        X_test = pd.DataFrame({
            'mileage': np.random.randint(5000, 150000, 200),
            'days_since_service': np.random.randint(0, 365, 200),
            'avg_miles_per_month': np.random.randint(100, 3000, 200),
            'engine_temp_avg': np.random.normal(90, 10, 200),
            'oil_pressure_avg': np.random.normal(45, 5, 200),
            'vibration_avg': np.random.normal(2.5, 1, 200)
        })
        y_test = np.random.randint(0, 2, 200)
        
        # Make predictions
        y_pred = model.predict(X_test)
        y_pred_proba = model.predict_proba(X_test)[:, 1]
        
        # Calculate metrics
        accuracy = accuracy_score(y_test, y_pred)
        precision = precision_score(y_test, y_pred)
        recall = recall_score(y_test, y_pred)
        f1 = f1_score(y_test, y_pred)
        roc_auc = roc_auc_score(y_test, y_pred_proba)
        report = classification_report(y_test, y_pred, output_dict=True)
        cm = confusion_matrix(y_test, y_pred).tolist()
        
        # Log metrics
        metrics = {
            'type': 'evaluation',
            'accuracy': accuracy,
            'precision': precision,
            'recall': recall,
            'f1_score': f1,
            'roc_auc': roc_auc,
            'test_samples': len(y_test)
        }
        log_accuracy_metrics(metrics)
        
        return jsonify({
            "accuracy": accuracy,
            "precision": precision,
            "recall": recall,
            "f1_score": f1,
            "roc_auc": roc_auc,
            "classification_report": report,
            "confusion_matrix": cm
        })
        
    except Exception as e:
        return jsonify({"error": str(e)}), 500

@app.route('/accuracy_history', methods=['GET'])
def get_accuracy_history():
    """Get the complete accuracy history"""
    try:
        history = get_accuracy_history()
        return jsonify(history)
    except Exception as e:
        return jsonify({"error": str(e)}), 500

@app.route('/current_accuracy', methods=['GET'])
def get_current_accuracy():
    """Get the most recent accuracy metrics"""
    try:
        history = get_accuracy_history()
        if history:
            return jsonify(history[-1])
        else:
            return jsonify({"message": "No accuracy data available"})
    except Exception as e:
        return jsonify({"error": str(e)}), 500

if __name__ == '__main__':
    app.run(host='0.0.0.0', port=5000, debug=True)