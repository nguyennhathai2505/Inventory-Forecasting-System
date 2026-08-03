from apscheduler.schedulers.background import BackgroundScheduler
from trainer import train_all_products
import atexit

def scheduled_training():
    """Hàm sẽ được gọi theo lịch trình"""
    print("⏳ Starting scheduled training...")
    trained = train_all_products()
    print(f"✅ Training completed. Trained {len(trained)} products.")

def start_scheduler():
    scheduler = BackgroundScheduler()
    # Chạy mỗi 5 ngày (432000 giây)
    scheduler.add_job(
        func=scheduled_training,
        trigger="interval",
        seconds=432000,  # 5 ngày
        id="training_job",
        replace_existing=True
    )
    scheduler.start()
    # Đảm bảo dừng scheduler khi tắt app
    atexit.register(lambda: scheduler.shutdown())