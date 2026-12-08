import sys
import json
import math
import base64

from hitung_korelasi import (
    parse_deret_angka,
    fmt_num,
    fmt4,
    ekstrak_kolom_berpasangan_excel,
)


def _betacf(a, b, x):
    maxit = 200
    eps = 3e-14
    fpmin = 1e-300
    qab = a + b
    qap = a + 1.0
    qam = a - 1.0
    c = 1.0
    d = 1.0 - qab * x / qap
    if abs(d) < fpmin:
        d = fpmin
    d = 1.0 / d
    h = d
    for m in range(1, maxit + 1):
        m2 = 2 * m
        aa = m * (b - m) * x / ((qam + m2) * (a + m2))
        d = 1.0 + aa * d
        if abs(d) < fpmin:
            d = fpmin
        c = 1.0 + aa / c
        if abs(c) < fpmin:
            c = fpmin
        d = 1.0 / d
        h *= d * c
        aa = -(a + m) * (qab + m) * x / ((a + m2) * (qap + m2))
        d = 1.0 + aa * d
        if abs(d) < fpmin:
            d = fpmin
        c = 1.0 + aa / c
        if abs(c) < fpmin:
            c = fpmin
        d = 1.0 / d
        delta = d * c
        h *= delta
        if abs(delta - 1.0) < eps:
            break
    return h


def _betainc(a, b, x):
    if x <= 0.0:
        return 0.0
    if x >= 1.0:
        return 1.0
    bt = math.exp(
        math.lgamma(a + b)
        - math.lgamma(a)
        - math.lgamma(b)
        + a * math.log(x)
        + b * math.log(1.0 - x)
    )
    if x < (a + 1.0) / (a + b + 2.0):
        return bt * _betacf(a, b, x) / a
    return 1.0 - bt * _betacf(b, a, 1.0 - x) / b


def t_kritis_dua_arah(df, conf=0.95):
    """Nilai kritis distribusi Student-t dua arah t_((1+conf)/2; df)."""
    if df <= 0:
        return None
    target = 1.0 - conf
    lo, hi = 0.0, 1.0
    a, b = df / 2.0, 0.5
    for _ in range(80):
        mid = 0.5 * (lo + hi)
        if _betainc(a, b, mid) < target:
            lo = mid
        else:
            hi = mid
    x = 0.5 * (lo + hi)
    return math.sqrt(df * (1.0 - x) / x)


def hitung_regresi_sederhana(nama_x, nama_y, x_list, y_list, alpha_konf=0.95, theta2_0=0.0):
    if nama_x.strip() == nama_y.strip():
        return {"error": "Variabel Bebas (X) dan Variabel Terikat (Y) tidak boleh menggunakan kolom yang sama."}

    n_x = len(x_list)
    n_y = len(y_list)
    if n_x != n_y:
        return {
            "error": f"Jumlah data Variabel X ({n_x}) dan Variabel Y ({n_y}) harus sama karena merupakan data berpasangan."
        }

    n = n_x
    if n < 2:
        return {"error": "Masukkan minimal 2 pasang data (X, Y) untuk menghitung Regresi Linear Sederhana."}

    sum_x = sum(x_list)
    sum_y = sum(y_list)
    mean_x = sum_x / n
    mean_y = sum_y / n

    sum_xy = sum(x * y for x, y in zip(x_list, y_list))
    sum_x2 = sum(x * x for x in x_list)

    num_b = n * sum_xy - sum_x * sum_y
    den_x = n * sum_x2 - (sum_x ** 2)

    if abs(den_x) < 1e-12:
        return {
            "error": f"Varians variabel X ({nama_x}) bernilai 0 karena semua nilai X identik, sehingga garis regresi tidak dapat ditentukan."
        }

    b = num_b / den_x
    num_a = (sum_y * sum_x2) - (sum_x * sum_xy)
    a = num_a / den_x
    a_alt = mean_y - b * mean_x

    tabel_bantuan = []
    sum_x_min_xbar_sq = 0.0
    sum_y_hat = 0.0
    sum_residual = 0.0
    sum_res_sq = 0.0

    for idx, (xi, yi) in enumerate(zip(x_list, y_list), start=1):
        xy_i = xi * yi
        x2_i = xi * xi
        dx_sq = (xi - mean_x) ** 2
        y_hat_i = a + b * xi
        res_i = yi - y_hat_i
        res_sq_i = res_i ** 2

        sum_x_min_xbar_sq += dx_sq
        sum_y_hat += y_hat_i
        sum_residual += res_i
        sum_res_sq += res_sq_i

        tabel_bantuan.append({
            "no": idx,
            "x": fmt_num(xi),
            "y": fmt_num(yi),
            "x_raw": float(xi),
            "y_raw": float(yi),
            "xy": round(xy_i, 4),
            "xy_str": fmt4(xy_i),
            "x2": round(x2_i, 4),
            "x2_str": fmt4(x2_i),
            "x_min_xbar_sq": round(dx_sq, 4),
            "x_min_xbar_sq_str": fmt4(dx_sq),
            "y_hat": round(y_hat_i, 4),
            "y_hat_str": fmt4(y_hat_i),
            "y_hat_raw": y_hat_i,
            "residual": round(res_i, 4),
            "residual_str": fmt4(res_i),
            "residual_raw": res_i,
            "res_sq": round(res_sq_i, 4),
            "res_sq_str": fmt4(res_sq_i),
        })

    x_min = min(x_list)
    x_max = max(x_list)
    y_min = min(y_list)
    y_max = max(y_list)

    a_str = fmt4(a)
    a_alt_str = fmt4(a_alt)
    b_str = fmt4(b)
    b_abs_str = fmt4(abs(b))
    tanda_b = "+" if b >= 0 else "-"
    persamaan_str = f"Ŷ = {a_str} {tanda_b} {b_abs_str}X"

    if abs(b) < 1e-12:
        arah_b = "tetap"
        kode_arah = "nol"
        interp_b = (
            f"Koefisien arah b = {b_str} menunjukkan bahwa perubahan {nama_x} tidak memberikan "
            f"perubahan linear terhadap rata-rata {nama_y}."
        )
    elif b > 0:
        arah_b = "bertambah"
        kode_arah = "positif"
        interp_b = (
            f"Setiap bertambah 1 satuan {nama_x}, maka rata-rata {nama_y} akan "
            f"bertambah sebesar {b_abs_str} satuan."
        )
    else:
        arah_b = "berkurang"
        kode_arah = "negatif"
        interp_b = (
            f"Setiap bertambah 1 satuan {nama_x}, maka rata-rata {nama_y} akan "
            f"berkurang sebesar {b_abs_str} satuan."
        )

    interp_a = (
        f"Konstanta a = {a_str} menyatakan nilai taksiran rata-rata {nama_y} "
        f"apabila {nama_x} bernilai 0."
    )

    # 5 Titik Uji tersebar merata dari X_min hingga X_max
    step_x = (x_max - x_min) / 4.0
    titik_uji = []
    for k in range(5):
        xk = x_min + k * step_x
        y_hat_k = a + b * xk
        titik_uji.append({
            "no": k + 1,
            "x": round(xk, 4),
            "x_str": fmt4(xk),
            "x_raw": xk,
            "y_hat": round(y_hat_k, 4),
            "y_hat_str": fmt4(y_hat_k),
            "y_hat_raw": y_hat_k,
        })

    # Inferensi (n > 2)
    if alpha_konf not in (0.90, 0.95, 0.99):
        alpha_konf = 0.95
    alpha_key = f"{alpha_konf:.2f}"

    inferensi = {"tersedia": False, "df": n - 2}
    if n > 2:
        df = n - 2
        s2_yx = sum_res_sq / df
        s_yx = math.sqrt(max(0.0, s2_yx))
        s2_b = s2_yx / sum_x_min_xbar_sq
        s_b = math.sqrt(max(0.0, s2_b))
        s2_a = s2_yx * ((1.0 / n) + ((mean_x ** 2) / sum_x_min_xbar_sq))
        s_a = math.sqrt(max(0.0, s2_a))

        opsi_konfidensi = {}
        for lvl in (0.90, 0.95, 0.99):
            key = f"{lvl:.2f}"
            t_val = t_kritis_dua_arah(df, lvl)
            margin_a = t_val * s_a
            margin_b = t_val * s_b
            ci_a_low = a - margin_a
            ci_a_high = a + margin_a
            ci_b_low = b - margin_b
            ci_b_high = b + margin_b
            opsi_konfidensi[key] = {
                "alpha": lvl,
                "persen": int(round(lvl * 100)),
                "t_tabel": round(t_val, 4),
                "t_tabel_raw": t_val,
                "t_tabel_str": fmt4(t_val),
                "margin_a": round(margin_a, 4),
                "margin_a_str": fmt4(margin_a),
                "ci_a_low": round(ci_a_low, 4),
                "ci_a_low_str": fmt4(ci_a_low),
                "ci_a_high": round(ci_a_high, 4),
                "ci_a_high_str": fmt4(ci_a_high),
                "margin_b": round(margin_b, 4),
                "margin_b_str": fmt4(margin_b),
                "ci_b_low": round(ci_b_low, 4),
                "ci_b_low_str": fmt4(ci_b_low),
                "ci_b_high": round(ci_b_high, 4),
                "ci_b_high_str": fmt4(ci_b_high),
            }

        aktif_ci = opsi_konfidensi[alpha_key]
        t_tab_aktif = aktif_ci["t_tabel_raw"]

        if s_b > 1e-12:
            t_hitung = (b - theta2_0) / s_b
            abs_t_hitung = abs(t_hitung)
            tolak_h0 = abs_t_hitung > t_tab_aktif
            t_hitung_tersedia = True
        else:
            # Jika s_b = 0 (fit sempurna tanpa residual): jika b != theta2_0, signifikan mutlak
            t_hitung = None
            abs_t_hitung = None
            tolak_h0 = abs(b - theta2_0) > 1e-12
            t_hitung_tersedia = False

        if tolak_h0:
            keputusan = f"Tolak H₀ (Variabel {nama_x} berpengaruh signifikan secara linear terhadap {nama_y})"
        else:
            keputusan = f"Gagal Tolak H₀ (Tidak cukup bukti pengaruh linear yang signifikan)"

        inferensi = {
            "tersedia": True,
            "df": df,
            "alpha_aktif": alpha_key,
            "theta2_0": fmt_num(theta2_0),
            "theta2_0_raw": float(theta2_0),
            "s2_yx": round(s2_yx, 4),
            "s2_yx_raw": s2_yx,
            "s2_yx_str": fmt4(s2_yx),
            "s_yx": round(s_yx, 4),
            "s_yx_raw": s_yx,
            "s_yx_str": fmt4(s_yx),
            "s2_b": round(s2_b, 4),
            "s2_b_raw": s2_b,
            "s2_b_str": fmt4(s2_b),
            "s_b": round(s_b, 4),
            "s_b_raw": s_b,
            "s_b_str": fmt4(s_b),
            "s2_a": round(s2_a, 4),
            "s2_a_raw": s2_a,
            "s2_a_str": fmt4(s2_a),
            "s_a": round(s_a, 4),
            "s_a_raw": s_a,
            "s_a_str": fmt4(s_a),
            "opsi_konfidensi": opsi_konfidensi,
            "uji_t": {
                "tersedia": t_hitung_tersedia,
                "t_hitung": round(t_hitung, 4) if t_hitung is not None else None,
                "t_hitung_raw": t_hitung,
                "t_hitung_str": fmt4(t_hitung) if t_hitung is not None else "∞",
                "abs_t_hitung_str": fmt4(abs_t_hitung) if abs_t_hitung is not None else "∞",
                "t_tabel": aktif_ci["t_tabel"],
                "t_tabel_str": aktif_ci["t_tabel_str"],
                "tolak_h0": tolak_h0,
                "keputusan": keputusan,
            },
        }

    return {
        "nama_x": nama_x,
        "nama_y": nama_y,
        "n": n,
        "rentang": {
            "x_min": fmt_num(x_min),
            "x_max": fmt_num(x_max),
            "x_min_raw": float(x_min),
            "x_max_raw": float(x_max),
            "y_min": fmt_num(y_min),
            "y_max": fmt_num(y_max),
        },
        "total": {
            "n": n,
            "sum_x": fmt_num(sum_x),
            "sum_x_str": fmt4(sum_x),
            "sum_y": fmt_num(sum_y),
            "sum_y_str": fmt4(sum_y),
            "sum_xy": fmt_num(sum_xy),
            "sum_xy_str": fmt4(sum_xy),
            "sum_x2": fmt_num(sum_x2),
            "sum_x2_str": fmt4(sum_x2),
            "sum_x_sq": fmt_num(sum_x ** 2),
            "sum_x_sq_str": fmt4(sum_x ** 2),
            "sum_x_min_xbar_sq": round(sum_x_min_xbar_sq, 4),
            "sum_x_min_xbar_sq_raw": sum_x_min_xbar_sq,
            "sum_x_min_xbar_sq_str": fmt4(sum_x_min_xbar_sq),
            "sum_y_hat": round(sum_y_hat, 4),
            "sum_y_hat_str": fmt4(sum_y_hat),
            "sum_residual": round(sum_residual, 4),
            "sum_residual_str": fmt4(sum_residual),
            "sum_res_sq": round(sum_res_sq, 4),
            "sum_res_sq_raw": sum_res_sq,
            "sum_res_sq_str": fmt4(sum_res_sq),
        },
        "mean": {
            "x_bar": round(mean_x, 4),
            "x_bar_raw": mean_x,
            "x_bar_str": fmt4(mean_x),
            "y_bar": round(mean_y, 4),
            "y_bar_raw": mean_y,
            "y_bar_str": fmt4(mean_y),
        },
        "regresi": {
            "a": round(a, 4),
            "a_raw": a,
            "a_str": a_str,
            "a_alt": round(a_alt, 4),
            "a_alt_str": a_alt_str,
            "selisih_a_str": fmt4(abs(a - a_alt)),
            "b": round(b, 4),
            "b_raw": b,
            "b_str": b_str,
            "b_abs_str": b_abs_str,
            "tanda_b": tanda_b,
            "persamaan": persamaan_str,
            "num_b": round(num_b, 4),
            "num_b_str": fmt4(num_b),
            "den_x": round(den_x, 4),
            "den_x_str": fmt4(den_x),
            "num_a": round(num_a, 4),
            "num_a_str": fmt4(num_a),
            "sum_y_sum_x2_str": fmt4(sum_y * sum_x2),
            "sum_x_sum_xy_str": fmt4(sum_x * sum_xy),
            "n_sum_xy_str": fmt4(n * sum_xy),
            "sum_x_sum_y_str": fmt4(sum_x * sum_y),
            "n_sum_x2_str": fmt4(n * sum_x2),
        },
        "interpretasi": {
            "kode_arah": kode_arah,
            "arah_b": arah_b,
            "interp_a": interp_a,
            "interp_b": interp_b,
        },
        "titik_uji": titik_uji,
        "inferensi": inferensi,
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

    if mode in ("--hitung", "--hitung-file"):
        if len(sys.argv) < 3:
            print(json.dumps({"error": "Payload perhitungan tidak diberikan."}))
            return
        try:
            if mode == "--hitung-file":
                with open(sys.argv[2], "r", encoding="utf-8") as f:
                    payload = json.load(f)
            else:
                payload = json.loads(base64.b64decode(sys.argv[2]).decode("utf-8"))
            nama_x = str(payload.get("nama_x", "X")).strip() or "X"
            nama_y = str(payload.get("nama_y", "Y")).strip() or "Y"
            x_list = parse_deret_angka(payload.get("data_x", ""))
            y_list = parse_deret_angka(payload.get("data_y", ""))
            alpha_konf = float(payload.get("alpha_konfidensi", 0.95))
            theta2_0 = float(payload.get("theta2_0", 0.0))
            hasil = hitung_regresi_sederhana(nama_x, nama_y, x_list, y_list, alpha_konf, theta2_0)
            print(json.dumps(hasil))
        except ValueError:
            print(json.dumps({"error": "Pastikan seluruh input Data X, Data Y, dan parameter numerik berupa angka valid (gunakan titik untuk desimal)."}))
        except Exception as e:
            print(json.dumps({"error": f"Terjadi kesalahan: {str(e)}"}))
        return

    print(json.dumps({"error": "Mode tidak dikenal."}))


if __name__ == "__main__":
    main()
