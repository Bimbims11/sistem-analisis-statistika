import sys
import json
import math
import re
import base64
import os

from baca_excel import (
    baca_file_xlsx,
    baca_file_csv,
    _coba_float,
    _index_to_col_letters,
)


def parse_deret_angka(teks):
    tokens = [t.strip() for t in re.split(r"[\s,;]+", str(teks).strip()) if t.strip()]
    hasil = []
    for t in tokens:
        # Dukung koma desimal jika user tidak memakai pemisah koma ribuan
        hasil.append(float(t))
    return hasil


def fmt_num(val):
    v = float(val)
    if abs(v) < 1e-12:
        v = 0.0
    return int(round(v)) if abs(v - round(v)) < 1e-9 else round(v, 4)


def fmt4(val):
    v = float(val)
    if abs(v) < 1e-12:
        v = 0.0
    return f"{v:.4f}"


def fmt_clean_list_str(vals):
    out = []
    for v in vals:
        fv = float(v)
        if abs(fv - round(fv)) < 1e-9:
            out.append(str(int(round(fv))))
        else:
            out.append(str(round(fv, 4)))
    return ", ".join(out)


def ekstrak_kolom_berpasangan_excel(filepath, ext=None):
    """
    Mengekstrak seluruh kolom numerik secara berpasangan (menjaga indeks baris tetap selaras)
    dari file .xlsx atau .csv untuk Analisis Korelasi.
    """
    if not os.path.exists(filepath):
        raise ValueError("File upload tidak ditemukan.")

    if ext is None:
        ext = os.path.splitext(filepath)[1].lower()
    else:
        ext = ext.lower()

    if ext == ".xlsx":
        matrix = baca_file_xlsx(filepath)
    elif ext in (".csv", ".txt"):
        matrix = baca_file_csv(filepath)
    else:
        raise ValueError("Format file tidak didukung. Gunakan file Excel (.xlsx) atau (.csv).")

    if not matrix or len(matrix) < 2:
        raise ValueError("File Excel kosong atau tidak memiliki cukup baris data berpasangan.")

    jml_baris = len(matrix)
    jml_kolom = max(len(r) for r in matrix)
    for r in matrix:
        while len(r) < jml_kolom:
            r.append("")

    # Deteksi apakah baris 0 merupakan header teks
    baris0_ada_teks = False
    for c in range(jml_kolom):
        cell = matrix[0][c].strip()
        if cell != "" and _coba_float(cell) is None:
            baris0_ada_teks = True
            break

    start_row = 1 if baris0_ada_teks else 0
    kolom_numerik = []

    for c in range(jml_kolom):
        nama_kolom = matrix[0][c].strip() if baris0_ada_teks else ""
        if not nama_kolom:
            nama_kolom = f"Variabel_{_index_to_col_letters(c)}"

        nilai_per_baris = []
        jumlah_valid = 0
        for r in range(start_row, jml_baris):
            val = _coba_float(matrix[r][c])
            nilai_per_baris.append(val)
            if val is not None:
                jumlah_valid += 1

        if jumlah_valid >= 2:
            kolom_numerik.append({
                "nama": nama_kolom,
                "values_raw": nilai_per_baris,
            })

    if len(kolom_numerik) < 2:
        raise ValueError(
            "File harus memiliki minimal 2 kolom numerik berpasangan untuk Analisis Korelasi."
        )

    # Sinkronkan baris yang valid pada semua kolom atau simpan format rapi per kolom
    # Pertahankan hanya baris di mana minimal 2 kolom pertama valid, atau isi baris lengkap
    valid_indices = [
        i
        for i in range(jml_baris - start_row)
        if sum(1 for k in kolom_numerik if k["values_raw"][i] is not None) >= 2
    ]

    dataset = []
    for k in kolom_numerik:
        vals = [k["values_raw"][i] for i in valid_indices]
        # Pastikan tidak ada None di tengah jika sebagian baris kosong -> ganti hanya baris lengkap bila perlu
        clean_vals = [v for v in vals if v is not None]
        if len(clean_vals) == len(vals) and len(clean_vals) >= 2:
            dataset.append({
                "nama": k["nama"],
                "data": fmt_clean_list_str(clean_vals),
                "n": len(clean_vals),
            })

    # Fallback: jika beberapa kolom memiliki panjang berbeda karena sel kosong di baris tertentu,
    # ambil kolom yang valid penuh terhadap baris-baris lengkap
    if len(dataset) < 2:
        dataset = []
        for k in kolom_numerik:
            clean_vals = [v for v in k["values_raw"] if v is not None]
            if len(clean_vals) >= 2:
                dataset.append({
                    "nama": k["nama"],
                    "data": fmt_clean_list_str(clean_vals),
                    "n": len(clean_vals),
                })

    if len(dataset) < 2:
        raise ValueError("Tidak ditemukan minimal 2 kolom numerik yang valid pada file.")

    return dataset


def kategori_kekuatan(abs_r):
    if abs_r < 0.20:
        return "Sangat Lemah"
    if abs_r < 0.40:
        return "Lemah"
    if abs_r < 0.60:
        return "Sedang / Cukup Kuat"
    if abs_r < 0.80:
        return "Kuat"
    return "Sangat Kuat"


def hitung_korelasi_regresi(nama_x, nama_y, x_list, y_list):
    if nama_x.strip() == nama_y.strip():
        return {"error": "Variabel X dan Variabel Y tidak boleh sama. Pilih dua variabel yang berbeda."}

    n_x = len(x_list)
    n_y = len(y_list)
    if n_x != n_y:
        return {
            "error": f"Jumlah data Variabel X ({n_x}) dan Variabel Y ({n_y}) harus sama karena merupakan data berpasangan."
        }

    n = n_x
    if n < 2:
        return {"error": "Masukkan minimal 2 pasang data (X, Y) untuk menghitung korelasi dan regresi linear."}

    sum_x = sum(x_list)
    sum_y = sum(y_list)
    mean_x = sum_x / n
    mean_y = sum_y / n

    sum_xy = sum(x * y for x, y in zip(x_list, y_list))
    sum_x2 = sum(x * x for x in x_list)
    sum_y2 = sum(y * y for y in y_list)

    num_b = n * sum_xy - sum_x * sum_y
    den_x = n * sum_x2 - (sum_x ** 2)
    den_y = n * sum_y2 - (sum_y ** 2)

    if abs(den_x) < 1e-12:
        return {
            "error": f"Varians variabel X ({nama_x}) bernilai 0 karena semua nilai X identik, sehingga regresi dan korelasi tidak dapat dihitung."
        }
    if abs(den_y) < 1e-12:
        return {
            "error": f"Varians variabel Y ({nama_y}) bernilai 0 karena semua nilai Y identik, sehingga koefisien korelasi Pearson tidak terdefinisi."
        }

    b = num_b / den_x
    a = mean_y - b * mean_x

    tabel_bantuan = []
    sum_y_min_ybar_sq = 0.0
    sum_y_min_yhat_sq = 0.0

    for idx, (xi, yi) in enumerate(zip(x_list, y_list), start=1):
        xy_i = xi * yi
        x2_i = xi * xi
        y2_i = yi * yi
        y_hat_i = a + b * xi
        d_ybar_sq = (yi - mean_y) ** 2
        d_yhat_sq = (yi - y_hat_i) ** 2

        sum_y_min_ybar_sq += d_ybar_sq
        sum_y_min_yhat_sq += d_yhat_sq

        tabel_bantuan.append({
            "no": idx,
            "x": fmt_num(xi),
            "y": fmt_num(yi),
            "xy": round(xy_i, 4),
            "x2": round(x2_i, 4),
            "y2": round(y2_i, 4),
            "y_hat": round(y_hat_i, 4),
            "y_hat_str": fmt4(y_hat_i),
            "y_min_ybar_sq": round(d_ybar_sq, 4),
            "y_min_ybar_sq_str": fmt4(d_ybar_sq),
            "y_min_yhat_sq": round(d_yhat_sq, 4),
            "y_min_yhat_sq_str": fmt4(d_yhat_sq),
            "residual": round(yi - y_hat_i, 4),
        })

    # Rumus Utama Koefisien Korelasi Pearson (r)
    den_r = math.sqrt(den_x * den_y)
    r = max(-1.0, min(1.0, num_b / den_r))

    # Rumus Verifikasi dari Variasi Regresi:
    # r = sign(b) * sqrt((sum((Y - Ybar)^2) - sum((Y - Yhat)^2)) / sum((Y - Ybar)^2))
    variasi_regresi = max(0.0, sum_y_min_ybar_sq - sum_y_min_yhat_sq)
    if sum_y_min_ybar_sq > 0:
        sign_b = 1.0 if b > 0 else (-1.0 if b < 0 else 0.0)
        r_alt = sign_b * math.sqrt(min(1.0, variasi_regresi / sum_y_min_ybar_sq))
    else:
        r_alt = 0.0

    r2 = r * r
    persen_model = round(r2 * 100.0, 2)
    persen_lain = round(100.0 - persen_model, 2)
    persen_model_str = f"{persen_model:.2f}"
    persen_lain_str = f"{persen_lain:.2f}"

    if n > 2:
        s2_yx = sum_y_min_yhat_sq / (n - 2)
        s_yx = math.sqrt(max(0.0, s2_yx))
    else:
        s2_yx = None
        s_yx = None

    # Arah dan kekuatan korelasi
    if abs(r) < 1e-12:
        arah_judul = "Tidak Ada Korelasi Linear"
        arah_kata = "tidak ada korelasi linear"
        arah_desc = f"perubahan {nama_x} tidak memiliki kecenderungan hubungan linear terhadap {nama_y}"
        kode_arah = "nol"
    elif r > 0:
        arah_judul = "Korelasi Positif"
        arah_kata = "positif"
        arah_desc = f"semakin meningkat variabel {nama_x}, cenderung meningkat pula variabel {nama_y}"
        kode_arah = "positif"
    else:
        arah_judul = "Korelasi Negatif"
        arah_kata = "negatif"
        arah_desc = f"semakin meningkat variabel {nama_x}, cenderung menurun variabel {nama_y}"
        kode_arah = "negatif"

    kekuatan = kategori_kekuatan(abs(r))

    a_str = fmt4(a)
    b_abs_str = fmt4(abs(b))
    b_str = fmt4(b)
    tanda_b = "+" if b >= 0 else "-"
    persamaan_str = f"Ŷ = {a_str} {tanda_b} {b_abs_str}X"
    persamaan_plus_str = f"Ŷ = {a_str} + ({b_str})X" if b < 0 else f"Ŷ = {a_str} + {b_str}X"

    r_str = fmt4(r)
    r_alt_str = fmt4(r_alt)
    r2_str = fmt4(r2)

    if abs(r) < 1e-12:
        narasi = (
            f"Dari hasil perhitungan didapat {arah_kata} antara {nama_x} dan {nama_y} "
            f"dengan nilai r = {r_str}. Nilai koefisien determinasi r² = {r2_str} atau {persen_model_str}%. "
            f"Ini berarti variasi {nama_y} tidak dapat dijelaskan oleh hubungan linear {persamaan_str}, "
            f"sedangkan {persen_lain_str}% dipengaruhi oleh faktor lain di luar model."
        )
    else:
        narasi = (
            f"Dari hasil perhitungan didapat korelasi {arah_kata} yang {kekuatan} "
            f"antara {nama_x} dan {nama_y} dengan nilai r = {r_str}. "
            f"Nilai koefisien determinasi r² = {r2_str} atau {persen_model_str}%. "
            f"Ini berarti naik atau turunnya {nama_y} sebesar {persen_model_str}% dapat dijelaskan oleh "
            f"hubungan linear {persamaan_str}, sedangkan sisanya {persen_lain_str}% "
            f"dipengaruhi oleh faktor lain di luar model."
        )

    return {
        "nama_x": nama_x,
        "nama_y": nama_y,
        "n": n,
        "total": {
            "n": n,
            "sum_x": fmt_num(sum_x),
            "sum_y": fmt_num(sum_y),
            "sum_xy": fmt_num(sum_xy),
            "sum_x2": fmt_num(sum_x2),
            "sum_y2": fmt_num(sum_y2),
            "sum_x_sq": fmt_num(sum_x ** 2),
            "sum_y_sq": fmt_num(sum_y ** 2),
            "sum_y_min_ybar_sq": round(sum_y_min_ybar_sq, 4),
            "sum_y_min_ybar_sq_str": fmt4(sum_y_min_ybar_sq),
            "sum_y_min_yhat_sq": round(sum_y_min_yhat_sq, 4),
            "sum_y_min_yhat_sq_str": fmt4(sum_y_min_yhat_sq),
            "variasi_regresi": round(variasi_regresi, 4),
            "variasi_regresi_str": fmt4(variasi_regresi),
        },
        "mean": {
            "x_bar": round(mean_x, 4),
            "x_bar_str": fmt4(mean_x),
            "y_bar": round(mean_y, 4),
            "y_bar_str": fmt4(mean_y),
        },
        "regresi": {
            "a": round(a, 4),
            "a_str": a_str,
            "b": round(b, 4),
            "b_str": b_str,
            "a_raw": a,
            "b_raw": b,
            "persamaan": persamaan_str,
            "persamaan_plus": persamaan_plus_str,
            "num_b": round(num_b, 4),
            "den_x": round(den_x, 4),
            "n_sum_xy": round(n * sum_xy, 4),
            "sum_x_sum_y": round(sum_x * sum_y, 4),
            "n_sum_x2": round(n * sum_x2, 4),
        },
        "korelasi": {
            "r": round(r, 4),
            "r_str": r_str,
            "r_raw": r,
            "r_alt": round(r_alt, 4),
            "r_alt_str": r_alt_str,
            "selisih_verifikasi": fmt4(abs(r - r_alt)),
            "den_y": round(den_y, 4),
            "n_sum_y2": round(n * sum_y2, 4),
            "hasil_kali_den": round(den_x * den_y, 4),
            "akar_den": round(den_r, 4),
            "akar_den_str": fmt4(den_r),
        },
        "determinasi": {
            "r2": round(r2, 4),
            "r2_str": r2_str,
            "persen_model": persen_model_str,
            "persen_lain": persen_lain_str,
        },
        "taksiran": {
            "tersedia": n > 2,
            "df": n - 2,
            "s2_yx": round(s2_yx, 4) if s2_yx is not None else None,
            "s2_yx_str": fmt4(s2_yx) if s2_yx is not None else None,
            "s_yx": round(s_yx, 4) if s_yx is not None else None,
            "s_yx_str": fmt4(s_yx) if s_yx is not None else None,
        },
        "interpretasi": {
            "kode_arah": kode_arah,
            "arah_judul": arah_judul,
            "arah_desc": arah_desc,
            "kekuatan": kekuatan,
            "narasi": narasi,
        },
        "tabel_bantuan": tabel_bantuan,
    }


def main():
    if len(sys.argv) < 2:
        print(json.dumps({"error": "Argumen tidak valid."}))
        return

    mode = sys.argv[1]

    if mode == "--excel":
        if len(sys.argv) < 3:
            print(json.dumps({"error": "Path file Excel tidak diberikan."}))
            return
        filepath = sys.argv[2]
        ext = sys.argv[3] if len(sys.argv) >= 4 else None
        try:
            dataset = ekstrak_kolom_berpasangan_excel(filepath, ext)
            print(json.dumps({"dataset": dataset}))
        except Exception as e:
            print(json.dumps({"error": str(e)}))
        return

    if mode == "--hitung":
        if len(sys.argv) < 3:
            print(json.dumps({"error": "Payload perhitungan tidak diberikan."}))
            return
        try:
            payload = json.loads(base64.b64decode(sys.argv[2]).decode("utf-8"))
            nama_x = str(payload.get("nama_x", "X")).strip() or "X"
            nama_y = str(payload.get("nama_y", "Y")).strip() or "Y"
            x_list = parse_deret_angka(payload.get("data_x", ""))
            y_list = parse_deret_angka(payload.get("data_y", ""))
            hasil = hitung_korelasi_regresi(nama_x, nama_y, x_list, y_list)
            print(json.dumps(hasil))
        except ValueError:
            print(json.dumps({"error": "Pastikan seluruh input Data X dan Data Y berupa angka valid (gunakan titik untuk desimal)."}))
        except Exception as e:
            print(json.dumps({"error": f"Terjadi kesalahan: {str(e)}"}))
        return

    print(json.dumps({"error": "Mode tidak dikenal."}))


if __name__ == "__main__":
    main()
