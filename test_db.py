import os, pyodbc
from dotenv import load_dotenv
load_dotenv('D:/apotek-ai/.env')
try:
    conn = pyodbc.connect(
        f"DRIVER={{{os.getenv('DB_DRIVER')}}};"
        f"SERVER={os.getenv('DB_SERVER')};"
        f"DATABASE={os.getenv('DB_NAME')};"
        f"UID={os.getenv('DB_USER')};"
        f"PWD={os.getenv('DB_PASS')};"
        "TrustServerCertificate=yes;"
        "Connection Timeout=10;"
    )
    cursor = conn.cursor()
    print("Executing query...")
    cursor.execute("SELECT GETDATE() AS now")
    row = cursor.fetchone()
    print("Row:", row.now)
    conn.close()
except Exception as e:
    print('Error:', e)
