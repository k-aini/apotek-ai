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

BASE_DIR = os.path.dirname(os.path.abspath(__file__))
load_dotenv(os.path.join(BASE_DIR, ".env"))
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
        # Ambil top 200 obat paling laku (qty jual dikurangi retur penjualan)
        df = pd.read_sql("""
            WITH TopObat AS (
                SELECT TOP 200 d.FDFJBRG_ID,
                    SUM(CAST(d.FDFJQTY AS FLOAT)) as total_qty
                FROM FJINKOTAD d
                JOIN FJINKOTA h ON d.FDFJBUKTI_ID = h.FHFJBUKTI_ID
                WHERE h.FHFJDATE >= DATEADD(DAY, -60, GETDATE())
                GROUP BY d.FDFJBRG_ID
                ORDER BY total_qty DESC
            ),
            Retur AS (
                SELECT rd.FDRJBRG_ID              AS kode,
                    CAST(r.FHRJDATE AS DATE)       AS tanggal,
                    SUM(CAST(rd.FDRJQTYT AS FLOAT)) AS qty_retur
                FROM RETURJIN r
                JOIN RETURJIND rd ON r.FHRJBUKTI_ID = rd.FDRJBUKTI_ID
                WHERE r.FHRJDATE >= DATEADD(DAY, -60, GETDATE())
                GROUP BY rd.FDRJBRG_ID, CAST(r.FHRJDATE AS DATE)
            )
            SELECT
                d.FDFJBRG_ID                         AS kode,
                MAX(d.FDFJBRGN)                      AS nama,
                CAST(h.FHFJDATE AS DATE)             AS tanggal,
                SUM(CAST(d.FDFJQTY AS FLOAT))        AS qty_jual,
                MAX(ISNULL(ret.qty_retur, 0))        AS qty_retur
            FROM FJINKOTAD d
            JOIN FJINKOTA h ON d.FDFJBUKTI_ID = h.FHFJBUKTI_ID
            JOIN TopObat t  ON d.FDFJBRG_ID = t.FDFJBRG_ID
            LEFT JOIN Retur ret ON ret.kode = d.FDFJBRG_ID AND ret.tanggal = CAST(h.FHFJDATE AS DATE)
            WHERE h.FHFJDATE >= DATEADD(DAY, -60, GETDATE())
            GROUP BY d.FDFJBRG_ID, CAST(h.FHFJDATE AS DATE)
            ORDER BY d.FDFJBRG_ID, tanggal
        """, conn)

        # Stok saat ini di 4 gudang utama farmasi
        stock_df = pd.read_sql("""
            SELECT b.NAME_BRG AS nama, s.FSBWH_ID AS wh,
                SUM(ISNULL(s.FSBSALDO_AWAL,0)+ISNULL(s.FSBPEMBELIAN,0)-ISNULL(s.FSBRPEMBELIAN,0)
                    +ISNULL(s.FSBLAIN_MASUK,0)-ISNULL(s.FSBLAIN_KELUAR,0)
                    -ISNULL(s.FSBPENJUALAN,0)+ISNULL(s.FSBRPENJUALAN,0)) AS stok
            FROM SALDOBARANG s
            JOIN BARANG b ON s.FSBBRG_ID = b.BARANGC
            WHERE s.FSBWH_ID IN ('G0010', 'GO000', 'GO001', 'GO002')
            GROUP BY b.NAME_BRG, s.FSBWH_ID
        """, conn)
        conn.close()
    except Exception as e:
        return JSONResponse(status_code=500, content={"error": str(e)})

    df['tanggal'] = pd.to_datetime(df['tanggal'])
    df['is_bpjs'] = df['nama'].str.contains('#', regex=False)
    df['nama'] = df['nama'].str.replace('#', '', regex=False).str.strip()

    # Peta varian kode obat reguler vs BPJS "#" per nama (sebelum di-merge) —
    # dikirim ke FE supaya user bisa toggle master mana yang dipakai saat
    # bikin Usulan PO. Default: utamakan kode BPJS kalau ada.
    variant_df = df[['nama', 'kode', 'is_bpjs']].drop_duplicates(subset=['nama', 'kode'])
    kode_bpjs_map    = variant_df[variant_df['is_bpjs']].groupby('nama')['kode'].first().to_dict()
    kode_reguler_map = variant_df[~variant_df['is_bpjs']].groupby('nama')['kode'].first().to_dict()

    stock_df['nama'] = stock_df['nama'].str.replace('#', '', regex=False).str.strip()
    stock_df = stock_df.groupby(['nama', 'wh'], as_index=False)['stok'].sum()
    WH_CODES = ['G0010', 'GO000', 'GO001', 'GO002']
    stock_pivot = stock_df.pivot(index='nama', columns='wh', values='stok').reindex(columns=WH_CODES).fillna(0)

    # Qty bersih = qty jual - qty retur (tidak boleh negatif)
    df['qty'] = (df['qty_jual'] - df['qty_retur']).clip(lower=0)

    # Merge qty untuk obat yang namanya sama (setelah dihapus #)
    df = df.groupby(['nama', 'tanggal'], as_index=False).agg({
        'kode': 'first',
        'qty': 'sum'
    })

    results = []

    for nama, grp in df.groupby('nama'):
        kode_bpjs    = kode_bpjs_map.get(nama)
        kode_reguler = kode_reguler_map.get(nama)
        kode = kode_bpjs or kode_reguler or grp['kode'].iloc[0]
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
            fit         = model.fit(optimized=True, remove_bias=True)
            forecast_60 = fit.forecast(60).clip(lower=0)

            pred_30    = float(forecast_60[:30].sum())
            pred_60    = float(forecast_60.sum())
            pred_daily = float(forecast_60[:30].mean())

            # Trend: bandingkan 2 minggu terakhir vs 2 minggu sebelumnya
            last14 = series[-14:].mean()
            prev14 = series[-28:-14].mean() if len(series) >= 28 else series[:-14].mean()
            trend  = round(((last14 - prev14) / prev14 * 100) if prev14 > 0 else 0, 1)
            method = 'Holt-Winters'
        except Exception:
            # Fallback: rata-rata sederhana
            pred_daily = float(series.mean())
            pred_30    = pred_daily * 30
            pred_60    = pred_daily * 60
            trend      = 0.0
            method     = 'Simple Average'

        if nama in stock_pivot.index:
            stok_row = stock_pivot.loc[nama]
        else:
            stok_row = pd.Series(0, index=WH_CODES)

        total_stok = int(stok_row.sum())
        perlu_beli = max(0, round(pred_30) - total_stok)

        results.append({
            'kode':          kode,
            'kode_bpjs':     kode_bpjs,
            'kode_reguler':  kode_reguler,
            'nama':          nama,
            'pred_30hari':   round(pred_30),
            'pred_60hari':   round(pred_60),
            'pred_harian':   round(pred_daily, 2),
            'trend_pct':     trend,
            'data_hari':     len(series),
            'metode':        method,
            'total_stok':    total_stok,
            'perlu_beli':    perlu_beli,
            'stok': {
                'G0010': int(stok_row['G0010']),
                'GO000': int(stok_row['GO000']),
                'GO001': int(stok_row['GO001']),
                'GO002': int(stok_row['GO002']),
            },
        })

    # Kalau salah satu varian (reguler/BPJS) tidak ikut masuk Top 200 karena
    # jarang laku, tetap cari pasangannya langsung ke BARANG (tanpa syarat
    # penjualan) supaya toggle Master di FE tetap bisa muncul.
    missing_names = list({r['nama'] for r in results if not (r['kode_bpjs'] and r['kode_reguler'])})
    if missing_names:
        try:
            conn2 = get_conn()
            placeholders = ','.join(['?'] * len(missing_names))
            extra_df = pd.read_sql(f"""
                SELECT BARANGC as kode,
                    LTRIM(RTRIM(REPLACE(NAME_BRG, '#', ''))) as nama_bersih,
                    CASE WHEN NAME_BRG LIKE '%#%' THEN 1 ELSE 0 END as is_bpjs
                FROM BARANG
                WHERE LTRIM(RTRIM(REPLACE(NAME_BRG, '#', ''))) IN ({placeholders})
                  AND AKTIF = 0
            """, conn2, params=missing_names)
            conn2.close()

            for r in results:
                if r['kode_bpjs'] and r['kode_reguler']:
                    continue
                cand = extra_df[extra_df['nama_bersih'] == r['nama']]
                if cand.empty:
                    continue
                if not r['kode_bpjs']:
                    bpjs_rows = cand[cand['is_bpjs'] == 1]
                    if not bpjs_rows.empty:
                        r['kode_bpjs'] = bpjs_rows.iloc[0]['kode']
                if not r['kode_reguler']:
                    reg_rows = cand[cand['is_bpjs'] == 0]
                    if not reg_rows.empty:
                        r['kode_reguler'] = reg_rows.iloc[0]['kode']
        except Exception:
            pass  # gagal cari pasangan varian bukan error fatal — toggle cuma tidak muncul

    results.sort(key=lambda x: x['pred_30hari'], reverse=True)
    return JSONResponse(content={'data': results[:100], 'total': len(results)})


# ── Demand Forecast per Gudang — dipakai Perencanaan Pindah Lokasi (Pareto) ──
#
#  Beda dengan /forecast: /forecast pakai stok gabungan 4 gudang utama dan
#  Top 200 obat se-sistem, jadi tidak representatif untuk kebutuhan 1 gudang
#  tujuan (mis. gudang ruangan/depo). Endpoint ini hitung Holt-Winters per
#  item KHUSUS histori STOCKCARD gudang wh_id yang diminta (JK/MK/LK, sama
#  seperti query dasar di AmprahanOtomatisController). Hanya mengembalikan
#  prediksi pemakaian harian — stok fisik & in-transit tetap dihitung di PHP.

@app.get("/forecast-wh")
def demand_forecast_wh(wh_id: str):
    try:
        conn = get_conn()
        df = pd.read_sql("""
            SELECT FKSBRG_ID as kode,
                CAST(FKSTGL AS DATE) as tanggal,
                SUM(FKSQTY) as qty
            FROM STOCKCARD
            WHERE FKSWH_ID = ?
              AND RTRIM(LTRIM(FKSMUTASI)) IN ('JK','MK','LK')
              AND FKSTGL >= DATEADD(DAY, -365, GETDATE())
            GROUP BY FKSBRG_ID, CAST(FKSTGL AS DATE)
            ORDER BY FKSBRG_ID, tanggal
        """, conn, params=[wh_id])
        conn.close()
    except Exception as e:
        return JSONResponse(status_code=500, content={"error": str(e)})

    if df.empty:
        return JSONResponse(content={"data": {}, "wh_id": wh_id})

    df['tanggal'] = pd.to_datetime(df['tanggal'])
    df['kode']    = df['kode'].astype(str).str.strip().str.upper()
    df['qty']     = df['qty'].clip(lower=0)
    df = df.groupby(['kode', 'tanggal'], as_index=False)['qty'].sum()

    results = {}
    for kode, grp in df.groupby('kode'):
        grp        = grp.set_index('tanggal').sort_index()
        date_range = pd.date_range(start=grp.index.min(), end=pd.Timestamp.today(), freq='D')
        series     = grp['qty'].reindex(date_range, fill_value=0.0)

        if len(series) < 14:
            pred_daily = float(series.mean())
            method     = 'Simple Average'
        else:
            try:
                model      = ExponentialSmoothing(
                    series, trend='add', seasonal=None, initialization_method='estimated'
                )
                fit        = model.fit(optimized=True, remove_bias=True)
                forecast_30 = fit.forecast(30).clip(lower=0)
                pred_daily  = float(forecast_30.mean())
                method      = 'Holt-Winters'
            except Exception:
                pred_daily = float(series.mean())
                method     = 'Simple Average'

        results[kode] = {
            'pred_harian': round(pred_daily, 4),
            'metode':      method,
            'data_hari':   len(series),
        }

    return JSONResponse(content={"data": results, "wh_id": wh_id})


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
            WITH Retur AS (
                SELECT rd.FDRJBRG_ID AS kode,
                    DATEDIFF(WEEK, CAST(r.FHRJDATE AS DATE), CAST(GETDATE() AS DATE)) AS weeks_ago,
                    SUM(CAST(rd.FDRJQTYT  AS FLOAT)) AS qty_retur,
                    SUM(CAST(rd.FDRJTOTAL AS FLOAT)) AS nilai_retur
                FROM RETURJIN r
                JOIN RETURJIND rd ON r.FHRJBUKTI_ID = rd.FDRJBUKTI_ID
                WHERE r.FHRJDATE >= DATEADD(WEEK, -12, GETDATE())
                  AND DATEDIFF(WEEK, CAST(r.FHRJDATE AS DATE), CAST(GETDATE() AS DATE)) BETWEEN 0 AND 11
                GROUP BY rd.FDRJBRG_ID,
                         DATEDIFF(WEEK, CAST(r.FHRJDATE AS DATE), CAST(GETDATE() AS DATE))
            )
            SELECT
                d.FDFJBRG_ID AS kode,
                MAX(d.FDFJBRGN) AS nama,
                DATEDIFF(WEEK, CAST(h.FHFJDATE AS DATE), CAST(GETDATE() AS DATE)) AS weeks_ago,
                SUM(CAST(d.FDFJQTY   AS FLOAT)) AS qty_jual,
                COUNT(DISTINCT h.FHFJBUKTI_ID)  AS frekuensi,
                SUM(CAST(d.FDFJTOTAL AS FLOAT))  AS nilai_jual,
                MAX(ISNULL(ret.qty_retur, 0))   AS qty_retur,
                MAX(ISNULL(ret.nilai_retur, 0)) AS nilai_retur
            FROM FJINKOTAD d
            JOIN FJINKOTA h ON d.FDFJBUKTI_ID = h.FHFJBUKTI_ID
            LEFT JOIN Retur ret ON ret.kode = d.FDFJBRG_ID
                AND ret.weeks_ago = DATEDIFF(WEEK, CAST(h.FHFJDATE AS DATE), CAST(GETDATE() AS DATE))
            WHERE h.FHFJDATE >= DATEADD(WEEK, -12, GETDATE())
              AND DATEDIFF(WEEK, CAST(h.FHFJDATE AS DATE), CAST(GETDATE() AS DATE)) BETWEEN 0 AND 11
            GROUP BY d.FDFJBRG_ID,
                     DATEDIFF(WEEK, CAST(h.FHFJDATE AS DATE), CAST(GETDATE() AS DATE))
        """, conn)
        conn.close()
    except Exception as e:
        return JSONResponse(status_code=500, content={"error": str(e)})

    df['nama'] = df['nama'].str.replace('#', '', regex=False).str.strip()

    # Qty & nilai bersih = jual - retur (tidak boleh negatif)
    df['qty']   = (df['qty_jual']   - df['qty_retur']).clip(lower=0)
    df['nilai'] = (df['nilai_jual'] - df['nilai_retur']).clip(lower=0)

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
            WITH ReturTotal AS (
                SELECT rd.FDRJBRG_ID AS kode,
                    SUM(CAST(rd.FDRJTOTAL AS FLOAT)) AS nilai_retur
                FROM RETURJIN r
                JOIN RETURJIND rd ON r.FHRJBUKTI_ID = rd.FDRJBUKTI_ID
                WHERE r.FHRJDATE >= DATEADD(WEEK, -12, GETDATE())
                GROUP BY rd.FDRJBRG_ID
            ),
            ReturWk AS (
                SELECT rd.FDRJBRG_ID AS kode,
                    DATEDIFF(WEEK, CAST(r.FHRJDATE AS DATE), CAST(GETDATE() AS DATE)) AS weeks_ago,
                    SUM(CAST(rd.FDRJQTYT  AS FLOAT)) AS qty_retur,
                    SUM(CAST(rd.FDRJTOTAL AS FLOAT)) AS nilai_retur
                FROM RETURJIN r
                JOIN RETURJIND rd ON r.FHRJBUKTI_ID = rd.FDRJBUKTI_ID
                WHERE r.FHRJDATE >= DATEADD(WEEK, -12, GETDATE())
                  AND DATEDIFF(WEEK, CAST(r.FHRJDATE AS DATE), CAST(GETDATE() AS DATE)) BETWEEN 0 AND 11
                GROUP BY rd.FDRJBRG_ID,
                         DATEDIFF(WEEK, CAST(r.FHRJDATE AS DATE), CAST(GETDATE() AS DATE))
            ),
            TopObat AS (
                SELECT TOP 500 d.FDFJBRG_ID,
                    SUM(CAST(d.FDFJTOTAL AS FLOAT)) - MAX(ISNULL(rt.nilai_retur, 0)) AS total_nilai
                FROM FJINKOTAD d
                JOIN FJINKOTA h ON d.FDFJBUKTI_ID = h.FHFJBUKTI_ID
                LEFT JOIN ReturTotal rt ON rt.kode = d.FDFJBRG_ID
                WHERE h.FHFJDATE >= DATEADD(WEEK, -12, GETDATE())
                GROUP BY d.FDFJBRG_ID
                ORDER BY total_nilai DESC
            )
            SELECT
                d.FDFJBRG_ID AS kode,
                MAX(d.FDFJBRGN) AS nama,
                DATEDIFF(WEEK, CAST(h.FHFJDATE AS DATE), CAST(GETDATE() AS DATE)) AS weeks_ago,
                SUM(CAST(d.FDFJQTY   AS FLOAT)) AS qty_jual,
                SUM(CAST(d.FDFJTOTAL AS FLOAT)) AS nilai_jual,
                MAX(ISNULL(rw.qty_retur, 0))   AS qty_retur,
                MAX(ISNULL(rw.nilai_retur, 0)) AS nilai_retur,
                MAX(LTRIM(RTRIM(ISNULL(b.KRITERIAOBAT, '')))) AS ven
            FROM FJINKOTAD d
            JOIN FJINKOTA h  ON d.FDFJBUKTI_ID = h.FHFJBUKTI_ID
            JOIN TopObat t   ON d.FDFJBRG_ID   = t.FDFJBRG_ID
            LEFT JOIN ReturWk rw ON rw.kode = d.FDFJBRG_ID
                AND rw.weeks_ago = DATEDIFF(WEEK, CAST(h.FHFJDATE AS DATE), CAST(GETDATE() AS DATE))
            LEFT JOIN BARANG b   ON b.BARANGC = d.FDFJBRG_ID
            WHERE h.FHFJDATE >= DATEADD(WEEK, -12, GETDATE())
              AND DATEDIFF(WEEK, CAST(h.FHFJDATE AS DATE), CAST(GETDATE() AS DATE)) BETWEEN 0 AND 11
            GROUP BY d.FDFJBRG_ID,
                     DATEDIFF(WEEK, CAST(h.FHFJDATE AS DATE), CAST(GETDATE() AS DATE))
        """, conn)
        conn.close()
    except Exception as e:
        return JSONResponse(status_code=500, content={"error": str(e)})

    df['nama'] = df['nama'].str.replace('#', '', regex=False).str.strip()

    # Qty & nilai bersih = jual - retur (tidak boleh negatif)
    df['qty']   = (df['qty_jual']   - df['qty_retur']).clip(lower=0)
    df['nilai'] = (df['nilai_jual'] - df['nilai_retur']).clip(lower=0)

    df = df.groupby(['nama', 'weeks_ago'], as_index=False).agg({'kode': 'first', 'qty': 'sum', 'nilai': 'sum', 'ven': 'first'})

    # ── ABC: ranking nilai total ──────────────────────────────────────────────
    abc_df = df.groupby('nama', as_index=False).agg({'kode': 'first', 'nilai': 'sum', 'qty': 'sum', 'ven': 'first'})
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

    # ── VEN: klasifikasi klinis manual dari BARANG.KRITERIAOBAT ───────────────
    ven_map = {'Vital': 'V', 'Esensial': 'E', 'Non Esensial': 'N'}
    result['ven']      = result['ven'].fillna('').map(ven_map).fillna('-')
    result['kelas_ven'] = result['abc'] + result['ven']

    records = []
    for _, r in result.iterrows():
        records.append({
            'kode':      r['kode'],
            'nama':      r['nama'],
            'nilai':     round(float(r['nilai'])),
            'qty':       round(float(r['qty'])),
            'cum_pct':   round(float(r['cum_pct']), 1),
            'abc':       r['abc'],
            'xyz':       r['xyz'],
            'kelas':     r['kelas'],
            'cv':        round(float(r['cv']), 3),
            'ven':       r['ven'],
            'kelas_ven': r['kelas_ven'],
        })

    summary = {k: int((result['kelas'] == k).sum())
               for k in ['AX','AY','AZ','BX','BY','BZ','CX','CY','CZ']}

    summary_ven = {k: int((result['ven'] == k).sum()) for k in ['V', 'E', 'N', '-']}

    return JSONResponse(content={'data': records[:300], 'total': len(records), 'summary': summary, 'summary_ven': summary_ven})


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
