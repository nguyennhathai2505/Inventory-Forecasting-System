from fastapi import FastAPI, HTTPException
from pydantic import BaseModel
import pandas as pd
from prophet import Prophet
from sqlalchemy import create_engine, text
import os
from datetime import datetime, timedelta

app = FastAPI()

# Kết nối MySQL (điều chỉnh theo .env của bạn)
DB_USER = os.getenv('DB_USER') or os.getenv('DB_USERNAME')
DB_PASSWORD = os.getenv('DB_PASSWORD')
DB_HOST = os.getenv('DB_HOST', '127.0.0.1')
DB_PORT = os.getenv('DB_PORT', '3306')
DB_NAME = os.getenv('DB_DATABASE')

DATABASE_URL = f"mysql+pymysql://{DB_USER}:{DB_PASSWORD}@{DB_HOST}:{DB_PORT}/{DB_NAME}"
engine = create_engine(DATABASE_URL)

class ForecastRequest(BaseModel):
    product_id: int
    days: int = 30

@app.post("/predict")
async def predict(request: ForecastRequest):
    try:
        product_id = request.product_id
        days = request.days

        # 1. Lấy dữ liệu bán hàng từ MySQL
        query = text("""
            SELECT sale_date as ds, quantity as y
            FROM sale_transactions
            WHERE product_id = :product_id
            ORDER BY sale_date
        """)
        with engine.connect() as conn:
            df = pd.read_sql(query, conn, params={"product_id": product_id})

        if df.empty:
            raise HTTPException(status_code=404, detail="No sales data for this product")

        # 2. Đảm bảo kiểu dữ liệu
        df['ds'] = pd.to_datetime(df['ds'])
        df['y'] = df['y'].astype(float)

        # 3. Huấn luyện Prophet
        model = Prophet(
            yearly_seasonality=True,
            weekly_seasonality=True,
            daily_seasonality=False,
            changepoint_prior_scale=0.05
        )
        model.fit(df)

        # 4. Tạo khung thời gian tương lai
        future = model.make_future_dataframe(periods=days, include_history=False)
        forecast = model.predict(future)

        # 5. Trích xuất kết quả
        result = forecast[['ds', 'yhat', 'yhat_lower', 'yhat_upper']].copy()
        result['ds'] = result['ds'].dt.strftime('%Y-%m-%d')
        result['yhat'] = result['yhat'].round(0).astype(int)
        result['yhat_lower'] = result['yhat_lower'].round(0).astype(int)
        result['yhat_upper'] = result['yhat_upper'].round(0).astype(int)

        # 6. Trả về JSON
        return {
            "product_id": product_id,
            "forecast": result.to_dict(orient='records')
        }

    except Exception as e:
        raise HTTPException(status_code=500, detail=str(e))

if __name__ == "__main__":
    import uvicorn
    uvicorn.run(app, host="0.0.0.0", port=8001)