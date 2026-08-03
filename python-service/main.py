from fastapi import FastAPI, HTTPException
from models import ForecastRequest
from predictor import make_forecast
from trainer import train_all_products
from scheduler import start_scheduler

app = FastAPI()

# Khởi động scheduler khi app start
@app.on_event("startup")
def startup():
    start_scheduler()
    # Train lần đầu nếu chưa có model nào
    from pathlib import Path
    from config import Config
    if not list(Config.MODEL_DIR.glob("*.pkl")):
        print("⏳ Initial training...")
        train_all_products()

@app.post("/predict")
async def predict(request: ForecastRequest):
    try:
        data = make_forecast(request.product_id, request.days)
        return {"product_id": request.product_id, "forecast": data}
    except Exception as e:
        raise HTTPException(status_code=500, detail=str(e))

@app.post("/train")
async def train():
    """Endpoint để gọi train thủ công nếu cần"""
    trained = train_all_products()
    return {"message": f"Trained {len(trained)} products", "products": trained}

@app.get("/health")
async def health():
    return {"status": "ok"}