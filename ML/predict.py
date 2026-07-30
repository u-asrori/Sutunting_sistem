import sys
import json
import numpy as np
import joblib
import os
import pandas as pd

BASE_DIR = os.path.dirname(os.path.abspath(__file__))

MODEL_DIR = os.path.join(BASE_DIR, "ml_models")
WHO_DIR = os.path.join(BASE_DIR, "tabels_lms_who")

# =========================
# LOAD MODEL
# =========================
rf_model = joblib.load(os.path.join(MODEL_DIR, "model_stunting_rf.joblib"))
dt_model = joblib.load(os.path.join(MODEL_DIR, "model_stunting_dt.joblib"))
metrics = joblib.load(os.path.join(MODEL_DIR, "model_metrics.joblib"))

FEATURES = ["jk", "usia", "bb", "tb"]

# =========================
# LOAD WHO TABLE
# =========================
def load_who(file):
    df = pd.read_excel(os.path.join(WHO_DIR, file), engine="openpyxl")
    df.columns = df.columns.str.strip().str.lower().str.replace(" ", "_")
    return df


wfa_boys = load_who("wfa-boys-zscore-expanded-tables.xlsx")
wfa_girls = load_who("wfa-girls-zscore-expanded-tables.xlsx")

lhfa_boys = load_who("lhfa-boys-zscore-expanded-tables.xlsx")
lhfa_girls = load_who("lhfa-girls-zscore-expanded-tables.xlsx")

wfl_boys = load_who("wfl-boys-zscore-expanded-table.xlsx")
wfl_girls = load_who("wfl-girls-zscore-expanded-table.xlsx")

wfh_boys = load_who("wfh-boys-zscore-expanded-tables.xlsx")
wfh_girls = load_who("wfh-girls-zscore-expanded-tables.xlsx")

# =========================
# LMS FUNCTION
# =========================
def lms(value, L, M, S):
    value = float(value)
    if L == 0:
        return float(np.log(value / M) / S)
    return float(((value / M) ** L - 1) / (L * S))

# =========================
# SAFE INTERPOLATION LMS
# =========================
def get_lms(table, col, value):
    table = table.sort_values(col).reset_index(drop=True).copy()

    # clamp bawah
    if value <= table[col].min():
        row = table.iloc[0]
        return {"l": row["l"], "m": row["m"], "s": row["s"]}

    # clamp atas
    if value >= table[col].max():
        row = table.iloc[-1]
        return {"l": row["l"], "m": row["m"], "s": row["s"]}

    lower_idx = table[table[col] <= value].index.max()
    upper_idx = table[table[col] >= value].index.min()

    lower = table.loc[lower_idx]
    upper = table.loc[upper_idx]

    if lower[col] == upper[col]:
        return {"l": lower["l"], "m": lower["m"], "s": lower["s"]}

    ratio = (value - lower[col]) / (upper[col] - lower[col])

    return {
        "l": lower["l"] + ratio * (upper["l"] - lower["l"]),
        "m": lower["m"] + ratio * (upper["m"] - lower["m"]),
        "s": lower["s"] + ratio * (upper["s"] - lower["s"])
    }

# =========================
# STATUS FUNCTIONS
# =========================
def st_tb(z):
    if z < -3: return "Sangat Pendek"
    if z < -2: return "Pendek"
    if z <= 3: return "Normal"
    return "Tinggi"

def st_bb(z):
    if z < -3: return "Gizi Buruk"
    if z < -2: return "Gizi Kurang"
    if z <= 2: return "Normal"
    return "Gizi Lebih"

def st_bbtb(z):
    if z < -3: return "Sangat Kurus"
    if z < -2: return "Kurus"
    if z <= 1: return "Normal"
    if z <= 2: return "Risiko Gizi Lebih"
    if z <= 3: return "Gemuk"
    return "Obesitas"

def label(v):
    return "Normal" if int(v) == 0 else "Stunting"

# =========================
# Z SCORE FUNCTIONS
# =========================
def z_wfa(jk, usia, bb):
    day = float(usia) * 30.4375
    table = wfa_boys if jk == 1 else wfa_girls
    lms_val = get_lms(table, "day", day)
    return lms(bb, lms_val["l"], lms_val["m"], lms_val["s"])

def z_lhfa(jk, usia, tb):
    day = float(usia) * 30.4375
    table = lhfa_boys if jk == 1 else lhfa_girls
    lms_val = get_lms(table, "day", day)
    return lms(tb, lms_val["l"], lms_val["m"], lms_val["s"])

def z_bbtb(jk, usia, tb, bb):
    usia = float(usia)

    if usia <= 24:
        table = wfl_boys if jk == 1 else wfl_girls
        col = "length"
    else:
        table = wfh_boys if jk == 1 else wfh_girls
        col = "height"

    lms_val = get_lms(table, col, tb)
    return lms(bb, lms_val["l"], lms_val["m"], lms_val["s"])

# =========================
# MAIN PREDICT
# =========================
def predict_data(data):
    jk, usia, bb, tb = data

    jk = int(jk)
    usia = float(usia)
    bb = float(bb)
    tb = float(tb)

    df = pd.DataFrame([[jk, usia, bb, tb]], columns=FEATURES)

    rf = rf_model.predict(df)[0]
    dt = dt_model.predict(df)[0]

    rf_proba = rf_model.predict_proba(df)[0]
    dt_proba = dt_model.predict_proba(df)[0]

    rf_conf = float(rf_proba[int(rf)]) * 100
    dt_conf = float(dt_proba[int(dt)]) * 100

    z1 = z_wfa(jk, usia, bb)
    z2 = z_lhfa(jk, usia, tb)
    z3 = z_bbtb(jk, usia, tb, bb)

    return {
        "status": "success",

        "final_result": {
            "prediction": int(rf),
            "status": label(rf),
            "confidence": rf_conf
        },

        "who_zscore": {
            "bb_u": {"zscore": z1, "status": st_bb(z1)},
            "tb_u": {"zscore": z2, "status": st_tb(z2)},
            "bb_tb": {"zscore": z3, "status": st_bbtb(z3)}
        },

        "rf": {"prediction": int(rf), "confidence": rf_conf},
        "dt": {"prediction": int(dt), "confidence": dt_conf},

        "model_comparison": [
            {
                "model": "Random Forest",
                "prediction": label(rf),
                "confidence": round(rf_conf, 2),
                "accuracy": round(metrics.get("random_forest", {}).get("accuracy", 0) * 100, 2)
            },
            {
                "model": "Decision Tree",
                "prediction": label(dt),
                "confidence": round(dt_conf, 2),
                "accuracy": round(metrics.get("decision_tree", {}).get("accuracy", 0) * 100, 2)
            }
        ]
    }

# =========================
# RUN CLI
# =========================
if __name__ == "__main__":
    try:
        inp = json.loads(sys.argv[1])
        print(json.dumps(predict_data(inp)))
    except Exception as e:
        print(json.dumps({"status": "error", "message": str(e)}))