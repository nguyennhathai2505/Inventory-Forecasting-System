from trainer import load_model
import pandas as pd

def make_forecast(product_id: int, days: int):
    """Dự báo số lượng bán trong days ngày tới"""
    model = load_model(product_id)
    future = model.make_future_dataframe(periods=days, include_history=False)
    forecast = model.predict(future)

    result = forecast[['ds', 'yhat', 'yhat_lower', 'yhat_upper']].copy()
    result['ds'] = result['ds'].dt.strftime('%Y-%m-%d')
    result['yhat'] = result['yhat'].round(0).astype(int)
    result['yhat_lower'] = result['yhat_lower'].round(0).astype(int)
    result['yhat_upper'] = result['yhat_upper'].round(0).astype(int)

    return result.to_dict(orient='records')