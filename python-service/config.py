import os
from dotenv import load_dotenv
from pathlib import Path

# Tìm file .env
env_path = Path(__file__).parent.parent / '.env'
load_dotenv(dotenv_path=env_path)

class Config:
    DB_USER = os.getenv('DB_USERNAME') or os.getenv('DB_USER')
    DB_PASSWORD = os.getenv('DB_PASSWORD')
    DB_HOST = os.getenv('DB_HOST', '127.0.0.1')
    DB_PORT = os.getenv('DB_PORT', '3306')
    DB_NAME = os.getenv('DB_DATABASE')

    if not all([DB_USER, DB_PASSWORD, DB_NAME]):
        raise ValueError("Missing database environment variables. Check .env file")

    DATABASE_URL = f"mysql+pymysql://{DB_USER}:{DB_PASSWORD}@{DB_HOST}:{DB_PORT}/{DB_NAME}"
    MODEL_DIR = Path(__file__).parent / "models"