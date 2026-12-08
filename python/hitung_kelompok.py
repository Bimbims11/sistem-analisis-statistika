import sys
import json
import math
import re
import base64


def parse_deret_angka(teks):
    tokens = [t.strip() for t in re.split(r"[\s,;]+", teks.strip()) if t.strip()]
    return [float(t) for t in tokens]


def fmt_num(val):
    return int(val) if float(val).is_integer() else round(val, 4)


def round_half_up(val):
    """Pembulatan standar (sama seperti Math.round di JavaScript)."""
    return int(math.floor(val + 0.5))


def _deteksi_desimal(angka_list):
    """Mendeteksi jumlah angka di belakang koma terbanyak dari data (0 untuk bulat, 1 untuk 0.1, dst.)."""
    max_dec = 0
    for x in angka_list:
        s = f"{round(float(x), 4):.4f}".rstrip("0").rstrip(".")
        if "." in s:
            dec = len(s.split(".")[1])
            if dec > max_dec:
                max_dec = dec
    return min(max_dec, 4)


def _fmt_interval_bound(val, dec):
    if dec == 0:
        return str(int(round(val)))
    return f"{round(val, dec):.{dec}f}"


def bentuk_distribusi_frekuensi(angka_list, k_mode="auto", k_manual=None):
    """
    Membentuk daftar distribusi frekuensi sesuai metode kelas:
      1. K_raw = 1 + 3.3 * log10(n)
         - k_mode == 'floor': K = floor(K_raw)
         - k_mode == 'ceil' : K = ceil(K_raw)
         - k_mode == 'auto' : data bulat (dec == 0) -> ceil(K_raw); data desimal (dec > 0) -> floor(K_raw)
         - k_manual (>= 2)  : pakai K manual
      2. Rentang (R) = Xmax - Xmin
      3. Panjang Kelas (P) = max(1, Math.round(R / K))
      4. Deteksi presisi data (step): bulat -> 1; 1 desimal -> 0.1; dst. (10^-dec)
      5. Interval:
         - Kelas 1: batas_bawah = Xmin
         - batas_atas = batas_bawah + P  (TIDAK dikurangi step)
         - Kelas berikutnya: batas_bawah = batas_atas_sebelumnya + step
         - Terus buat kelas hingga jumlah baris >= floor(K_raw) DAN batas_atas terakhir >= Xmax.
    """
    n = len(angka_list)
    data_urut = sorted(angka_list)
    x_min = data_urut[0]
    x_max = data_urut[-1]
    range_val = round(x_max - x_min, 4)

    dec = _deteksi_desimal(data_urut)
    step = round(10 ** (-dec), dec) if dec > 0 else 1.0

    log_n = math.log10(n)
    k_raw = 1.0 + 3.3 * log_n
    k_bawah = max(2, int(math.floor(k_raw)))
    k_atas = max(2, int(math.ceil(k_raw)))

    if k_manual is not None and int(k_manual) >= 2:
        k_pakai = max(2, min(20, int(k_manual)))
        k_mode_aktif = "manual"
    elif k_mode == "floor":
        k_pakai = k_bawah
        k_mode_aktif = "floor"
    elif k_mode == "ceil":
        k_pakai = k_atas
        k_mode_aktif = "ceil"
    else:
        # Default: data bulat pakai ceil(K_raw), data desimal pakai floor(K_raw)
        k_pakai = k_atas if dec == 0 else k_bawah
        k_mode_aktif = "auto"

    p_rumus = (range_val / k_pakai) if k_pakai > 0 else 1.0
    p_bulat = max(1, round_half_up(p_rumus))

    # Minimal jumlah baris kelas = floor(K_raw) (atau jika manual lebih besar, ikuti k_pakai)
    min_baris = k_pakai if k_mode_aktif == "manual" else k_bawah

    daftar_kelas = []
    bb = round(x_min, dec)
    idx = 0
    while idx < min_baris or (len(daftar_kelas) > 0 and daftar_kelas[-1]["ba"] < (x_max - 1e-9)):
        ba = round(bb + p_bulat, dec)
        f = sum(1 for x in data_urut if (bb - 1e-9) <= x <= (ba + 1e-9))
        daftar_kelas.append({
            "bb": bb,
            "ba": ba,
            "f": f,
            "interval": f"{_fmt_interval_bound(bb, dec)} - {_fmt_interval_bound(ba, dec)}"
        })
        bb = round(ba + step, dec)
        idx += 1
        if idx > 50:
            break

    sturges_info = {
        "min": fmt_num(x_min),
        "max": fmt_num(x_max),
        "range": fmt_num(range_val),
        "log_n": round(log_n, 4),
        "k_rumus": round(k_raw, 4),
        "k_bawah": k_bawah,
        "k_atas": k_atas,
        "k_pakai": k_pakai,
        "k_mode": k_mode_aktif,
        "k": len(daftar_kelas),
        "p_rumus": round(p_rumus, 4),
        "p_bulat": p_bulat,
        "p": p_bulat,
        "dec": dec,
        "step": step
    }
    return daftar_kelas, data_urut, sturges_info


def hitung_ukuran_letak(kelas_list, posisi_target, p_panjang):
    """
    Menghitung ukuran letak (Median, Kuartil, Desil, Persentil) pada data berkelompok:
      Nilai = L0 + (((posisi_target - F) / f) * P)
    Pilih kelas pertama yang memiliki Frekuensi Kumulatif (Fk) >= posisi_target.
    """
    for idx, k in enumerate(kelas_list):
        if k["fk"] >= (posisi_target - 1e-12):
            L0 = k["tepi_bawah"]
            F = kelas_list[idx - 1]["fk"] if idx > 0 else 0
            f = k["f"]
            nilai = L0 + ((posisi_target - F) / f) * p_panjang if f > 0 else L0
            return {
                "nilai": round(nilai, 4),
                "kelas": k["interval"],
                "letak": round(posisi_target, 4),
                "L0": round(L0, 4),
                "F": F,
                "f": f,
                "p": p_panjang
            }

    last = kelas_list[-1]
    F = kelas_list[-2]["fk"] if len(kelas_list) > 1 else 0
    f = last["f"]
    L0 = last["tepi_bawah"]
    nilai = L0 + ((posisi_target - F) / f) * p_panjang if f > 0 else L0
    return {
        "nilai": round(nilai, 4),
        "kelas": last["interval"],
        "letak": round(posisi_target, 4),
        "L0": round(L0, 4),
        "F": F,
        "f": f,
        "p": p_panjang
    }


def hitung_data_kelompok_dari_angka(angka_list, desil_pilihan=5, persentil_pilihan=50, k_mode="auto", k_manual=None):
    n = len(angka_list)
    if n < 2:
        return {"error": "Masukkan minimal 2 angka untuk membentuk data berkelompok."}

    daftar_kelas, data_urut, sturges = bentuk_distribusi_frekuensi(
        angka_list, k_mode=k_mode, k_manual=k_manual
    )
    p_panjang = sturges["p_bulat"]

    kelas_list = []
    fk_berjalan = 0
    for k in daftar_kelas:
        bb = float(k["bb"])
        ba = float(k["ba"])
        f = int(k["f"])
        fk_berjalan += f

        # Tepi Bawah (L0) = batas_bawah - 0.5
        L0 = round(bb - 0.5, 4)
        xi = (bb + ba) / 2.0
        xi2 = xi ** 2
        fixi = f * xi
        fixi2 = f * xi2

        kelas_list.append({
            "bb": fmt_num(bb),
            "ba": fmt_num(ba),
            "interval": k["interval"],
            "tepi_bawah": round(L0, 4),
            "p": p_panjang,
            "xi": round(xi, 4),
            "f": f,
            "fk": fk_berjalan,
            "xi2": round(xi2, 4),
            "fixi": round(fixi, 4),
            "fixi2": round(fixi2, 4)
        })

    sum_fi = n
    sum_fixi = sum(k["f"] * k["xi"] for k in kelas_list)
    sum_fixi2 = sum(k["f"] * (k["xi"] ** 2) for k in kelas_list)

    # 1. Rata-rata (Mean): x_bar = sum(fi * xi) / sum(fi)
    mean = sum_fixi / sum_fi

    # 2. Nilai Tengah (Median): Me = L0 + (((n/2 - F) / f) * P)
    median_info = hitung_ukuran_letak(kelas_list, n / 2.0, p_panjang)

    # 3. Modus: Mo = L0 + ((b1 / (b1 + b2)) * P)
    max_f = max(k["f"] for k in kelas_list)
    idx_modus = next(i for i, k in enumerate(kelas_list) if k["f"] == max_f)
    kelas_modus = kelas_list[idx_modus]
    f_sebelum = kelas_list[idx_modus - 1]["f"] if idx_modus > 0 else 0
    f_sesudah = kelas_list[idx_modus + 1]["f"] if idx_modus < len(kelas_list) - 1 else 0
    b1 = kelas_modus["f"] - f_sebelum
    b2 = kelas_modus["f"] - f_sesudah
    if (b1 + b2) > 0:
        modus_val = kelas_modus["tepi_bawah"] + (b1 / (b1 + b2)) * p_panjang
    else:
        modus_val = kelas_modus["xi"]

    modus_info = {
        "nilai": round(modus_val, 4),
        "kelas": kelas_modus["interval"],
        "L0": round(kelas_modus["tepi_bawah"], 4),
        "p": p_panjang,
        "f_modus": kelas_modus["f"],
        "f_sebelum": f_sebelum,
        "f_sesudah": f_sesudah,
        "b1": b1,
        "b2": b2
    }

    # 4. Kuartil (K1, K2, K3)
    kuartil = {}
    for i in (1, 2, 3):
        kuartil[f"K{i}"] = hitung_ukuran_letak(kelas_list, (i * n) / 4.0, p_panjang)
    kuartil["IQR"] = round(kuartil["K3"]["nilai"] - kuartil["K1"]["nilai"], 4)

    # 5. Desil (D1 .. D9)
    desil_pilihan = max(1, min(9, int(desil_pilihan)))
    desil_semua = {}
    for i in range(1, 10):
        desil_semua[f"D{i}"] = hitung_ukuran_letak(kelas_list, (i * n) / 10.0, p_panjang)
    desil_info = {
        "pilihan_i": desil_pilihan,
        "pilihan": desil_semua[f"D{desil_pilihan}"],
        "semua": desil_semua
    }

    # 6. Persentil (P10, P25, P50, P75, P90, serta P_i pilihan user 1..99)
    persentil_pilihan = max(1, min(99, int(persentil_pilihan)))
    p10_info = hitung_ukuran_letak(kelas_list, (10 * n) / 100.0, p_panjang)
    p25_info = hitung_ukuran_letak(kelas_list, (25 * n) / 100.0, p_panjang)
    p50_info = hitung_ukuran_letak(kelas_list, (50 * n) / 100.0, p_panjang)
    p75_info = hitung_ukuran_letak(kelas_list, (75 * n) / 100.0, p_panjang)
    p90_info = hitung_ukuran_letak(kelas_list, (90 * n) / 100.0, p_panjang)
    p_pilihan_info = hitung_ukuran_letak(kelas_list, (persentil_pilihan * n) / 100.0, p_panjang)

    persentil_info = {
        "pilihan_i": persentil_pilihan,
        "pilihan": p_pilihan_info,
        "P10": p10_info,
        "P25": p25_info,
        "P50": p50_info,
        "P75": p75_info,
        "P90": p90_info
    }

    # 7. Varians sampel (s^2) - pembagi (n - 1)
    sum_fi_selisih2 = 0.0
    for k in kelas_list:
        selisih = k["xi"] - mean
        selisih2 = selisih ** 2
        fi_selisih2 = k["f"] * selisih2
        sum_fi_selisih2 += fi_selisih2
        k["selisih"] = round(selisih, 4)
        k["selisih2"] = round(selisih2, 4)
        k["fi_selisih2"] = round(fi_selisih2, 4)

    varians_langsung = sum_fi_selisih2 / (n - 1)
    koreksi_tabel = (sum_fixi ** 2) / n
    varians_tabel = (sum_fixi2 - koreksi_tabel) / (n - 1)
    varians = max(0.0, varians_langsung)

    # 8. Simpangan Baku / Standar Deviasi (s)
    simpangan_baku = math.sqrt(varians)

    # 9. Bilangan Baku (z_i) = (xi - x_bar) / s
    for k in kelas_list:
        zi = (k["xi"] - mean) / simpangan_baku if simpangan_baku > 0 else 0.0
        k["zi"] = round(zi, 4)

    # 10. Skewness = (x_bar - Mo) / s
    skew_val = ((mean - modus_val) / simpangan_baku) if simpangan_baku > 0 else 0.0
    if abs(skew_val) < 1e-9:
        skew_ket = "Kurva Simetris / Kurva Normal (Skewness = 0)"
        skew_tipe = "simetris"
    elif skew_val > 0:
        skew_ket = "Kurva Miring Positif (Skewness > 0)"
        skew_tipe = "positif"
    else:
        skew_ket = "Kurva Miring Negatif (Skewness < 0)"
        skew_tipe = "negatif"

    skewness_info = {
        "nilai": round(skew_val, 4),
        "substitusi": f"({round(mean, 4)} - {round(modus_val, 4)}) / {round(simpangan_baku, 4)}",
        "keterangan": skew_ket,
        "tipe": skew_tipe
    }

    # 11. Kurtosis (Koefisien Kurtosis Persentil): (0.5 * (K3 - K1)) / (P90 - P10)
    k1_val = kuartil["K1"]["nilai"]
    k3_val = kuartil["K3"]["nilai"]
    p10_val = p10_info["nilai"]
    p90_val = p90_info["nilai"]
    pembilang_kurt = 0.5 * (k3_val - k1_val)
    penyebut_kurt = p90_val - p10_val
    kurt_val = (pembilang_kurt / penyebut_kurt) if abs(penyebut_kurt) > 1e-12 else 0.0

    # Kriteria kurva sesuai materi PPT: > 3 Leptocurtic, = 3 Mesocurtic / normal, < 3 Platicurtic
    if abs(kurt_val - 3.0) < 1e-9:
        kurt_ket = "Kurva Mesocurtic / Normal (Kurtosis = 3)"
        kurt_tipe = "mesokurtik"
    elif kurt_val > 3.0:
        kurt_ket = "Kurva Leptocurtic / Runcing (Kurtosis > 3)"
        kurt_tipe = "leptokurtik"
    else:
        kurt_ket = "Kurva Platicurtic / Datar-Landai (Kurtosis < 3)"
        kurt_tipe = "platikurtik"

    kurtosis_info = {
        "nilai": round(kurt_val, 4),
        "k1": k1_val,
        "k3": k3_val,
        "p10": p10_val,
        "p90": p90_val,
        "pembilang": round(pembilang_kurt, 4),
        "penyebut": round(penyebut_kurt, 4),
        "keterangan": kurt_ket,
        "tipe": kurt_tipe
    }

    return {
        "n": fmt_num(n),
        "data_urut": [fmt_num(x) for x in data_urut],
        "sturges": sturges,
        "jumlah_kelas": len(kelas_list),
        "panjang_kelas": p_panjang,
        "tabel_kelas": kelas_list,
        "total": {
            "fi": fmt_num(sum_fi),
            "fixi": round(sum_fixi, 4),
            "fixi2": round(sum_fixi2, 4),
            "fi_selisih2": round(sum_fi_selisih2, 4),
            "koreksi_tabel": round(koreksi_tabel, 4)
        },
        "mean": round(mean, 4),
        "median": median_info,
        "modus": modus_info,
        "kuartil": kuartil,
        "desil": desil_info,
        "persentil": persentil_info,
        "varians": {
            "nilai": round(varians, 4),
            "nilai_tabel": round(max(0.0, varians_tabel), 4)
        },
        "simpangan_baku": round(simpangan_baku, 4),
        "skewness": skewness_info,
        "kurtosis": kurtosis_info
    }


if __name__ == "__main__":
    try:
        mode = sys.argv[1] if len(sys.argv) > 1 else ""

        if mode == "--excel" and len(sys.argv) > 2:
            from baca_excel import ekstrak_kelompok_dari_file
            filepath = sys.argv[2]
            ext = sys.argv[3] if len(sys.argv) > 3 else None
            desil_i = int(sys.argv[4]) if len(sys.argv) > 4 and sys.argv[4].isdigit() else 5
            persentil_i = int(sys.argv[5]) if len(sys.argv) > 5 and sys.argv[5].isdigit() else 50
            k_mode = sys.argv[6] if len(sys.argv) > 6 and sys.argv[6] in ("auto", "floor", "ceil") else "auto"
            k_manual = int(sys.argv[7]) if len(sys.argv) > 7 and sys.argv[7].isdigit() and int(sys.argv[7]) >= 2 else None

            try:
                kelompok_input = ekstrak_kelompok_dari_file(filepath, ext)
            except Exception as ex:
                print(json.dumps({"error": str(ex)}))
                sys.exit(0)

            hasil_kelompok = []
            for idx, item in enumerate(kelompok_input):
                nama = item.get("nama", f"Kelompok {idx + 1}").strip() or f"Kelompok {idx + 1}"
                angka = parse_deret_angka(item.get("data", ""))
                stat = hitung_data_kelompok_dari_angka(angka, desil_i, persentil_i, k_mode, k_manual)
                if "error" in stat:
                    print(json.dumps({"error": f"[{nama}] {stat['error']}"}))
                    sys.exit(0)
                stat["nama_kelompok"] = nama
                hasil_kelompok.append(stat)

            print(json.dumps({
                "input_kelompok": kelompok_input,
                "kelompok": hasil_kelompok
            }))

        elif mode == "--multi" and len(sys.argv) > 2:
            raw_json = base64.b64decode(sys.argv[2]).decode("utf-8")
            payload = json.loads(raw_json)
            kelompok_input = payload.get("kelompok", [])
            desil_i = int(payload.get("desil_i", 5))
            persentil_i = int(payload.get("persentil_i", 50))
            k_mode = payload.get("k_mode", "auto")
            if k_mode not in ("auto", "floor", "ceil"):
                k_mode = "auto"
            k_raw = payload.get("k_manual", None)
            k_manual = int(k_raw) if (k_raw is not None and str(k_raw).isdigit() and int(k_raw) >= 2) else None

            hasil_kelompok = []
            for idx, item in enumerate(kelompok_input):
                nama = item.get("nama", f"Kelompok {idx + 1}").strip() or f"Kelompok {idx + 1}"
                teks_data = item.get("data", "")
                try:
                    angka = parse_deret_angka(teks_data)
                except ValueError:
                    print(json.dumps({
                        "error": f"Format angka pada '{nama}' tidak valid. Pastikan hanya memasukkan angka (gunakan titik untuk desimal)."
                    }))
                    sys.exit(0)

                stat = hitung_data_kelompok_dari_angka(angka, desil_i, persentil_i, k_mode, k_manual)
                if "error" in stat:
                    print(json.dumps({"error": f"[{nama}] {stat['error']}"}))
                    sys.exit(0)

                stat["nama_kelompok"] = nama
                hasil_kelompok.append(stat)

            print(json.dumps({"kelompok": hasil_kelompok}))
        else:
            print(json.dumps({"error": "Mode argumen tidak dikenali."}))
    except Exception as e:
        print(json.dumps({"error": f"Terjadi kesalahan: {str(e)}"}))
