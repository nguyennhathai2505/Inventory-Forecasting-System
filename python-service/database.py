from sqlalchemy import create_engine, text
from config import Config

engine = create_engine(Config.DATABASE_URL)

def get_sales_data(product_id: int):
    """Lấy dữ liệu bán hàng của một sản phẩm"""
    query = text("""
        SELECT sale_date as ds, quantity as y
        FROM sale_transactions
        WHERE product_id = :product_id
        ORDER BY sale_date
    """)
    with engine.connect() as conn:
        import pandas as pd
        df = pd.read_sql(query, conn, params={"product_id": product_id})
    return df

def get_all_product_ids():
    """Lấy danh sách tất cả product_id có dữ liệu"""
    query = text("SELECT DISTINCT product_id FROM sale_transactions")
    with engine.connect() as conn:
        result = conn.execute(query).fetchall()
    return [row[0] for row in result]