"""
Apotek AI Service — FastAPI + Python ML
Endpoint tersedia di http://localhost:5001

Algoritma:
  - /forecast  : Holt-Winters Exponential Smoothing (statsmodels)
  - /anomaly   : Isolation Forest (scikit-learn)
  - /health    : cek koneksi DB
"""

import os, warnings
from dotenv import load_dotenv

load_dotenv()
warnings.filterwarnings("ignore")

import pyodbc
import pandas as pd
import numpy as np
from fastapi import FastAPI
from fastapi.responses import JSONResponse
from fastapi.middleware.cors import CORSMiddleware
from statsmodels.tsa.holtwinters import ExponentialSmoothing
from sklearn.ensemble import IsolationForest

app = FastAPI(title="Apotek AI Service", version="1.0")

app.add_middleware(
    CORSMiddleware,
    allow_origins=["*"],
    allow_methods=["GET"],
    allow_headers=["*"],
)

# ── Koneksi SQL Server ────────────────────────────────────────────────────────

def get_conn():
    return pyodbc.connect(
        f"DRIVER={{{os.getenv('DB_DRIVER', 'ODBC Driver 17 for SQL Server')}}};"
        f"SERVER={os.getenv('DB_SERVER')};"
        f"DATABASE={os.getenv('DB_NAME')};"
        f"UID={os.getenv('DB_USER')};"
        f"PWD={os.getenv('DB_PASS')};"
        "TrustServerCertificate=yes;"
        "Connection Timeout=10;"
    )


# ── Health check ──────────────────────────────────────────────────────────────

@app.get("/health")
def health():
    try:
        conn = get_conn()
        cursor = conn.cursor()
        cursor.execute("SELECT GETDATE() AS now")
        row = cursor.fetchone()
        conn.close()
        return {"status": "ok", "db": "connected", "server_time": str(row.now)}
    except Exception as e:
        return JSONResponse(status_code=500, content={"status": "error", "detail": str(e)})


# ── Demand Forecast — Holt-Winters Exponential Smoothing ─────────────────────
#


@app.get("/forecast")
def demand_forecast():
    try:
        conn = get_conn()
        # Ambil top 200 obat paling laku 
        df = pd.read_sql("""
            WITH TopObat AS (
                SELECT TOP 200 d.FDFJBRG_ID,
                    SUM(CAST(d.FDFJQTY AS FLOAT)) as total_qty
                FROM FJINKOTAD d
                JOIN FJINKOTA h ON d.FDFJBUKTI_ID = h.FHFJBUKTI_ID
                WHERE h.FHFJDATE >= DATEADD(DAY, -60, GETDATE())
                GROUP BY d.FDFJBRG_ID
                ORDER BY total_qty DESC
            )
            SELECT
                d.FDFJBRG_ID                         AS kode,
                MAX(d.FDFJBRGN)                      AS nama,
                CAST(h.FHFJDATE AS DATE)             AS tanggal,
                SUM(CAST(d.FDFJQTY AS FLOAT))        AS qty
            FROM FJINKOTAD d
            JOIN FJINKOTA h ON d.FDFJBUKTI_ID = h.FHFJBUKTI_ID
            JOIN TopObat t  ON d.FDFJBRG_ID = t.FDFJBRG_ID
            WHERE h.FHFJDATE >= DATEADD(DAY, -60, GETDATE())
            GROUP BY d.FDFJBRG_ID, CAST(h.FHFJDATE AS DATE)
            ORDER BY d.FDFJBRG_ID, tanggal
        """, conn)
        conn.close()
    except Exception as e:
        return JSONResponse(status_code=500, content={"error": str(e)})

    df['tanggal'] = pd.to_datetime(df['tanggal'])
    df['nama'] = df['nama'].str.replace('#', '', regex=False).str.strip()
    
    # Merge qty untuk obat yang namanya sama (setelah dihapus #)
    df = df.groupby(['nama', 'tanggal'], as_index=False).agg({
        'kode': 'first',
        'qty': 'sum'
    })

    results = []

    for nama, grp in df.groupby('nama'):
        kode = grp['kode'].iloc[0]
        grp  = grp.set_index('tanggal').sort_index()
        date_range = pd.date_range(start=grp.index.min(), end=pd.Timestamp.today(), freq='D')
        series = grp['qty'].reindex(date_range, fill_value=0.0)

        if len(series) < 14:
            continue

        try:
            model = ExponentialSmoothing(
                series,
                trend='add',
                seasonal=None,
                initialization_method='estimated'
            )
            fit      = model.fit(optimized=True, remove_bias=True)
            forecast = fit.forecast(30).clip(lower=0)

            pred_30    = float(forecast.sum())
            pred_daily = float(forecast.mean())

            # Trend: bandingkan 2 minggu terakhir vs 2 minggu sebelumnya
            last14 = series[-14:].mean()
            prev14 = series[-28:-14].mean() if len(series) >= 28 else series[:-14].mean()
            trend  = round(((last14 - prev14) / prev14 * 100) if prev14 > 0 else 0, 1)
            method = 'Holt-Winters'
        except Exception:
            # Fallback: rata-rata sederhana
            pred_daily = float(series.mean())
            pred_30    = pred_daily * 30
            trend      = 0.0
            method     = 'Simple Average'

        results.append({
            'kode':          kode,
            'nama':          nama,
            'pred_30hari':   round(pred_30),
            'pred_harian':   round(pred_daily, 2),
            'trend_pct':     trend,
            'data_hari':     len(series),
            'metode':        method,
        })

    results.sort(key=lambda x: x['pred_30hari'], reverse=True)
    return JSONResponse(content={'data': results[:100], 'total': len(results)})


# ── Anomaly Detection — Isolation Forest ─────────────────────────────────────
#
#  Lebih baik dari Z-score karena:
#  - Unsupervised ML: tidak perlu atur threshold manual
#  - Deteksi anomali multi-dimensi (qty + frekuensi + nilai)
#  - Contamination 0.05 = perkirakan 5% data adalah anomali

@app.get("/anomaly")
def anomaly_detection():
    try:
        conn = get_conn()
        df = pd.read_sql("""
            SELECT
                d.FDFJBRG_ID AS kode,
                MAX(d.FDFJBRGN) AS nama,
                DATEDIFF(WEEK, CAST(h.FHFJDATE AS DATE), CAST(GETDATE() AS DATE)) AS weeks_ago,
                SUM(CAST(d.FDFJQTY   AS FLOAT)) AS qty,
                COUNT(DISTINCT h.FHFJBUKTI_ID)  AS frekuensi,
                SUM(CAST(d.FDFJTOTAL AS FLOAT))  AS nilai
            FROM FJINKOTAD d
            JOIN FJINKOTA h ON d.FDFJBUKTI_ID = h.FHFJBUKTI_ID
            WHERE h.FHFJDATE >= DATEADD(WEEK, -12, GETDATE())
              AND DATEDIFF(WEEK, CAST(h.FHFJDATE AS DATE), CAST(GETDATE() AS DATE)) BETWEEN 0 AND 11
            GROUP BY d.FDFJBRG_ID,
                     DATEDIFF(WEEK, CAST(h.FHFJDATE AS DATE), CAST(GETDATE() AS DATE))
        """, conn)
        conn.close()
    except Exception as e:
        return JSONResponse(status_code=500, content={"error": str(e)})

    df['nama'] = df['nama'].str.replace('#', '', regex=False).str.strip()
    
    # Merge data qty, frekuensi, dan nilai untuk nama obat yang sama
    df = df.groupby(['nama', 'weeks_ago'], as_index=False).agg({
        'kode': 'first',
        'qty': 'sum',
        'frekuensi': 'sum',
        'nilai': 'sum'
    })

    anomalies = []

    for nama, grp in df.groupby('nama'):
        kode = grp['kode'].iloc[0]
        if len(grp) < 4:
            continue
        grp     = grp.sort_values('weeks_ago', ascending=False)  # index 0 = minggu ini
        X       = grp[['qty', 'frekuensi', 'nilai']].values

        cur_row = grp[grp['weeks_ago'] == 0]
        if cur_row.empty:
            continue

        clf    = IsolationForest(contamination=0.05, random_state=42, n_estimators=100)
        labels = clf.fit_predict(X)
        scores = clf.score_samples(X)

        cur_idx    = grp.index.get_loc(cur_row.index[0])
        is_anomaly = int(labels[cur_idx]) == -1

        if not is_anomaly:
            continue

        cur_qty  = float(cur_row['qty'].iloc[0])
        hist_qty = float(grp[grp['weeks_ago'] > 0]['qty'].mean())
        pct      = round((cur_qty - hist_qty) / hist_qty * 100, 1) if hist_qty > 0 else 0

        anomalies.append({
            'kode':          kode,
            'nama':          nama,
            'qty_minggu_ini': round(cur_qty),
            'rata_rata':     round(hist_qty, 1),
            'pct_change':    pct,
            'arah':          'naik' if pct > 0 else 'turun',
            'anomaly_score': round(float(scores[cur_idx]), 3),
            'metode':        'Isolation Forest',
        })

    anomalies.sort(key=lambda x: abs(x['pct_change']), reverse=True)
    return JSONResponse(content={'data': anomalies[:30], 'total_anomali': len(anomalies)})


# ── ABC-XYZ Analysis ─────────────────────────────────────────────────────────
#
#  ABC = klasifikasi nilai omset kumulatif (A=80%, B=15%, C=5%)
#  XYZ = variabilitas demand (X=stabil CV<0.2, Y=sedang, Z=fluktuatif CV>0.5)

@app.get("/abc-xyz")
def abc_xyz_analysis():
    try:
        conn = get_conn()
        df = pd.read_sql("""
            WITH TopObat AS (
                SELECT TOP 500 d.FDFJBRG_ID,
                    SUM(CAST(d.FDFJTOTAL AS FLOAT)) AS total_nilai
                FROM FJINKOTAD d
                JOIN FJINKOTA h ON d.FDFJBUKTI_ID = h.FHFJBUKTI_ID
                WHERE h.FHFJDATE >= DATEADD(WEEK, -12, GETDATE())
                GROUP BY d.FDFJBRG_ID
                ORDER BY total_nilai DESC
            )
            SELECT
                d.FDFJBRG_ID AS kode,
                MAX(d.FDFJBRGN) AS nama,
                DATEDIFF(WEEK, CAST(h.FHFJDATE AS DATE), CAST(GETDATE() AS DATE)) AS weeks_ago,
                SUM(CAST(d.FDFJQTY   AS FLOAT)) AS qty,
                SUM(CAST(d.FDFJTOTAL AS FLOAT)) AS nilai
            FROM FJINKOTAD d
            JOIN FJINKOTA h  ON d.FDFJBUKTI_ID = h.FHFJBUKTI_ID
            JOIN TopObat t   ON d.FDFJBRG_ID   = t.FDFJBRG_ID
            WHERE h.FHFJDATE >= DATEADD(WEEK, -12, GETDATE())
              AND DATEDIFF(WEEK, CAST(h.FHFJDATE AS DATE), CAST(GETDATE() AS DATE)) BETWEEN 0 AND 11
            GROUP BY d.FDFJBRG_ID,
                     DATEDIFF(WEEK, CAST(h.FHFJDATE AS DATE), CAST(GETDATE() AS DATE))
        """, conn)
        conn.close()
    except Exception as e:
        return JSONResponse(status_code=500, content={"error": str(e)})

    df['nama'] = df['nama'].str.replace('#', '', regex=False).str.strip()
    df = df.groupby(['nama', 'weeks_ago'], as_index=False).agg({'kode': 'first', 'qty': 'sum', 'nilai': 'sum'})

    # ── ABC: ranking nilai total ──────────────────────────────────────────────
    abc_df = df.groupby('nama', as_index=False).agg({'kode': 'first', 'nilai': 'sum', 'qty': 'sum'})
    total_nilai = abc_df['nilai'].sum() or 1
    abc_df = abc_df.sort_values('nilai', ascending=False).reset_index(drop=True)
    abc_df['cum_pct'] = abc_df['nilai'].cumsum() / total_nilai * 100
    abc_df['abc']     = abc_df['cum_pct'].apply(lambda x: 'A' if x <= 80 else ('B' if x <= 95 else 'C'))

    # ── XYZ: koefisien variasi demand mingguan ────────────────────────────────
    xyz_df = df.groupby('nama')['qty'].agg(['mean', 'std']).reset_index()
    xyz_df.columns = ['nama', 'mean_qty', 'std_qty']
    xyz_df['cv']  = xyz_df.apply(lambda r: (r['std_qty'] / r['mean_qty']) if r['mean_qty'] > 0 else 0, axis=1)
    xyz_df['xyz'] = xyz_df['cv'].apply(lambda x: 'X' if x < 0.2 else ('Y' if x < 0.5 else 'Z'))

    result = abc_df.merge(xyz_df[['nama', 'cv', 'xyz']], on='nama', how='left')
    result['xyz']   = result['xyz'].fillna('Z')
    result['cv']    = result['cv'].fillna(0)
    result['kelas'] = result['abc'] + result['xyz']

    records = []
    for _, r in result.iterrows():
        records.append({
            'kode':     r['kode'],
            'nama':     r['nama'],
            'nilai':    round(float(r['nilai'])),
            'qty':      round(float(r['qty'])),
            'cum_pct':  round(float(r['cum_pct']), 1),
            'abc':      r['abc'],
            'xyz':      r['xyz'],
            'kelas':    r['kelas'],
            'cv':       round(float(r['cv']), 3),
        })

    summary = {k: int((result['kelas'] == k).sum())
               for k in ['AX','AY','AZ','BX','BY','BZ','CX','CY','CZ']}

    return JSONResponse(content={'data': records[:300], 'total': len(records), 'summary': summary})


# ── Supplier Reliability Score ────────────────────────────────────────────────
#
#  Skor 0-100 berdasarkan: konsistensi pengiriman, frekuensi aktif, volume

@app.get("/supplier-score")
def supplier_score():
    try:
        conn = get_conn()
        df = pd.read_sql("""
            SELECT
                s.SUPPLIERC  AS suppl_id,
                s.NAME_SUPPL AS suppl_nm,
                DATEDIFF(MONTH, CAST(h.FHFBDATE AS DATE), CAST(GETDATE() AS DATE)) AS months_ago,
                COUNT(DISTINCT h.FHFBBUKTI_ID)                          AS frekuensi,
                ISNULL(SUM(ISNULL(CAST(d.FDFBQTYT AS FLOAT), 0)
                    * ISNULL(CAST(d.FDFBHPOKOK AS FLOAT), 0)), 0)       AS nilai,
                COUNT(DISTINCT d.FDFBBRG_ID)                             AS jenis_obat
            FROM FBELI h
            JOIN FBELID d   ON h.FHFBBUKTI_ID  = d.FDFBBUKTI_ID
            JOIN SUPPLIER s ON h.FHFBSUPPL_ID  = s.SUPPLIERC
            WHERE h.FHFBDATE >= DATEADD(MONTH, -6, GETDATE())
              AND DATEDIFF(MONTH, CAST(h.FHFBDATE AS DATE), CAST(GETDATE() AS DATE)) BETWEEN 0 AND 5
              AND s.NAME_SUPPL IS NOT NULL AND s.NAME_SUPPL != ''
            GROUP BY s.SUPPLIERC, s.NAME_SUPPL,
                     DATEDIFF(MONTH, CAST(h.FHFBDATE AS DATE), CAST(GETDATE() AS DATE))
        """, conn)
        conn.close()
    except Exception as e:
        return JSONResponse(status_code=500, content={"error": str(e)})

    try:
        if df.empty:
            return JSONResponse(content={'data': [], 'total': 0})

        df['nilai'] = pd.to_numeric(df['nilai'], errors='coerce').fillna(0)

        # Agregat total per supplier
        summary = df.groupby(['suppl_id', 'suppl_nm'], as_index=False).agg(
            total_faktur=('frekuensi', 'sum'),
            total_nilai=('nilai', 'sum'),
            jenis_obat=('jenis_obat', 'max'),
        )
        summary['total_nilai'] = summary['total_nilai'].fillna(0)
        summary['total_faktur'] = summary['total_faktur'].fillna(0)
        summary['jenis_obat'] = summary['jenis_obat'].fillna(0)

        # Konsistensi: CV frekuensi bulanan (lebih rendah = lebih konsisten)
        cv_df = df.groupby('suppl_id')['frekuensi'].agg(['mean', 'std']).reset_index()
        cv_df.columns = ['suppl_id', 'mean_freq', 'std_freq']
        cv_df['cv'] = cv_df.apply(lambda r: (r['std_freq'] / r['mean_freq']) if r['mean_freq'] > 0 else 1.0, axis=1)
        cv_df['konsistensi'] = ((1 - cv_df['cv'].clip(0, 1)) * 100).round(1)

        # Bulan aktif dari 6 bulan terakhir
        aktif_df = df.groupby('suppl_id')['months_ago'].nunique().reset_index()
        aktif_df.columns = ['suppl_id', 'bulan_aktif']

        result = summary.merge(cv_df[['suppl_id', 'konsistensi']], on='suppl_id', how='left')
        result = result.merge(aktif_df, on='suppl_id', how='left')
        result['konsistensi'] = result['konsistensi'].fillna(50)
        result['bulan_aktif'] = result['bulan_aktif'].fillna(1).astype(int)

        max_freq = result['total_faktur'].max() or 1
        result['freq_score']  = (result['total_faktur'] / max_freq * 100).round(1)
        result['aktif_score'] = (result['bulan_aktif'] / 6 * 100).round(1)
        result['total_score'] = (
            result['konsistensi']  * 0.40 +
            result['aktif_score']  * 0.35 +
            result['freq_score']   * 0.25
        ).round(1)
        result['grade'] = result['total_score'].apply(lambda x: 'A' if x >= 80 else ('B' if x >= 60 else 'C'))
        result = result.sort_values('total_score', ascending=False)

        records = [{
            'suppl_id':     str(r['suppl_id']),
            'suppl_nm':     str(r['suppl_nm']),
            'total_faktur': int(r['total_faktur']),
            'total_nilai':  int(round(float(r['total_nilai']))),
            'jenis_obat':   int(r['jenis_obat']),
            'bulan_aktif':  int(r['bulan_aktif']),
            'konsistensi':  float(r['konsistensi']),
            'total_score':  float(r['total_score']),
            'grade':        str(r['grade']),
        } for _, r in result.iterrows()]

        return JSONResponse(content={'data': records, 'total': len(records)})
    except Exception as e:
        return JSONResponse(status_code=500, content={"error": str(e)})


# ── Entry point ───────────────────────────────────────────────────────────────

if __name__ == "__main__":
    import uvicorn
    port = int(os.getenv("AI_PORT", 5001))
    print(f"\n  Apotek AI Service berjalan di http://localhost:{port}")
    print(f"  Docs: http://localhost:{port}/docs\n")
    uvicorn.run("main:app", host="0.0.0.0", port=port, reload=False)
