import pandas as pd
from prophet import Prophet
import joblib
from config import Config
from database import get_sales_data, get_all_product_ids

MODEL_DIR = Config.MODEL_DIR
MODEL_DIR.mkdir(exist_ok=True)

def train_product(product_id: int):
    """Huấn luyện model cho một sản phẩm và lưu vào file"""
    df = get_sales_data(product_id)
    if df.empty:
        return False

    df['ds'] = pd.to_datetime(df['ds'])
    df['y'] = df['y'].astype(float)

    model = Prophet(
        yearly_seasonality=True,
        weekly_seasonality=True,
        daily_seasonality=False,
        changepoint_prior_scale=0.05
    )
    model.fit(df)

    model_path = MODEL_DIR / f"model_{product_id}.pkl"
    joblib.dump(model, model_path)
    return True

def train_all_products():
    """Huấn luyện lại tất cả sản phẩm"""
    product_ids = get_all_product_ids()
    trained = []
    for pid in product_ids:
        if train_product(pid):
            trained.append(pid)
    return trained

def load_model(product_id: int):
    """Load model từ file, nếu chưa có thì train và lưu"""
    model_path = MODEL_DIR / f"model_{product_id}.pkl"
    if model_path.exists():
        return joblib.load(model_path)
    # Nếu chưa có, train mới
    train_product(product_id)
    return joblib.load(model_path)