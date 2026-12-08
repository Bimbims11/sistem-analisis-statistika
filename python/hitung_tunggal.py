import sys
import json
import math
import re
import base64
from collections import Counter


def hitung_letak_interpolasi(data_urut, posisi):
    """
    Menghitung nilai pada posisi tertentu (1-based) dengan interpolasi linier.
    """
    n = len(data_urut)
    if posisi <= 1:
        return data_urut[0]
    if posisi >= n:
        return data_urut[-1]
    k = int(math.floor(posisi))
    d = posisi - k
    return data_urut[k - 1] + d * (data_urut[k] - data_urut[k - 1])


def hitung_kuartil(data_urut):
    """
    Menghitung Kuartil K1 (Q1), K2 (Q2), K3 (Q3) menggunakan rumus letak = i * (n + 1) / 4
    """
    n = len(data_urut)
    hasil = {}
    for i in (1, 2, 3):
        pos = i * (n + 1) / 4.0
        val = hitung_letak_interpolasi(data_urut, pos)
        hasil[f"Q{i}"] = round(val, 4)
        hasil[f"pos_Q{i}"] = round(pos, 4)
    hasil["IQR"] = round(hasil["Q3"] - hasil["Q1"], 4)
    return hasil


def hitung_desil(data_urut, d):
    """
    Menghitung Desil D_d (d = 1..9) menggunakan rumus letak = d * (n + 1) / 10
    """
    n = len(data_urut)
    pos = d * (n + 1) / 10.0
    val = hitung_letak_interpolasi(data_urut, pos)
    return round(val, 4), round(pos, 4)


def hitung_persentil(data_urut, p):
    """
    Menghitung Persentil P_p (p = 1..99) menggunakan rumus letak = p * (n + 1) / 100
    """
    n = len(data_urut)
    pos = p * (n + 1) / 100.0
    val = hitung_letak_interpolasi(data_urut, pos)
    return round(val, 4), round(pos, 4)


def hitung_statistik(angka_list):
    n = len(angka_list)
    if n == 0:
        return {"error": "Data kosong. Masukkan minimal 2 angka."}
    if n < 2:
        return {"error": "Masukkan minimal 2 angka untuk menghitung varians dan simpangan baku."}

    data_urut = sorted(angka_list)
    total = sum(angka_list)

    # 1. Mean (Rata-rata)
    mean = total / n

    # 2. Median (Nilai Tengah)
    tengah = n // 2
    if n % 2 == 1:
        median = data_urut[tengah]
    else:
        median = (data_urut[tengah - 1] + data_urut[tengah]) / 2.0

    # 3. Modus (Nilai yang paling sering muncul)
    frekuensi = Counter(data_urut)
    max_frek = max(frekuensi.values())
    if max_frek == 1:
        modus_list = []
        ket_modus = "Tidak ada modus (semua data muncul 1 kali)"
    else:
        modus_list = [round(k, 4) for k, v in frekuensi.items() if v == max_frek]
        ket_modus = f"Muncul sebanyak {max_frek} kali"
    frekuensi_list = [{"nilai": round(k, 4), "frekuensi": v} for k, v in frekuensi.items()]

    # Selisih terhadap mean
    selisih = [x - mean for x in angka_list]
    jumlah_kuadrat_selisih = sum(d ** 2 for d in selisih)

    # 4. Varians (Sampel s^2 dan Populasi sigma^2)
    varians_sampel = jumlah_kuadrat_selisih / (n - 1)
    varians_populasi = jumlah_kuadrat_selisih / n

    # 5. Simpangan Baku (Sampel s dan Populasi sigma)
    sb_sampel = math.sqrt(varians_sampel)
    sb_populasi = math.sqrt(varians_populasi)

    # 6. Kuartil (K1/Q1, K2/Q2, K3/Q3)
    kuartil = hitung_kuartil(data_urut)
    k1 = kuartil["Q1"]
    k3 = kuartil["Q3"]

    # 7. Range Data (Jangkauan)
    nilai_min = data_urut[0]
    nilai_max = data_urut[-1]
    range_data = nilai_max - nilai_min

    # 8. Skewness Data (Rumus Pearson: (x_bar - Mo) / s)
    if sb_sampel > 0:
        if len(modus_list) > 0:
            mo_dipakai = modus_list[0]
            nilai_skewness = (mean - mo_dipakai) / sb_sampel
            catatan_rumus_skew = f"({round(mean, 4)} - {mo_dipakai}) / {round(sb_sampel, 4)}"
        else:
            # Jika semua angka muncul 1 kali (tidak ada modus), gunakan pendekatan Pearson 3*(x_bar - Median)/s
            mo_dipakai = None
            nilai_skewness = 3 * (mean - median) / sb_sampel
            catatan_rumus_skew = f"3 * ({round(mean, 4)} - {round(median, 4)}) / {round(sb_sampel, 4)} (Tanpa Modus)"
    else:
        mo_dipakai = modus_list[0] if len(modus_list) > 0 else None
        nilai_skewness = 0.0
        catatan_rumus_skew = "0"

    if abs(nilai_skewness) < 1e-9:
        ket_skewness = "Simetris (Normal, Skewness = 0)"
        tipe_skewness = "simetris"
    elif nilai_skewness > 0:
        ket_skewness = "Menceng ke Kanan / Positif (Skewness > 0)"
        tipe_skewness = "positif"
    else:
        ket_skewness = "Menceng ke Kiri / Negatif (Skewness < 0)"
        tipe_skewness = "negatif"

    # 9. Kurtosis Data (Koefisien Kurtosis Persentil: (1/2 * (K3 - K1)) / (P90 - P10))
    p10, pos_p10 = hitung_persentil(data_urut, 10)
    p75, pos_p75 = hitung_persentil(data_urut, 75)
    p90, pos_p90 = hitung_persentil(data_urut, 90)
    pembilang_kurt = 0.5 * (k3 - k1)
    penyebut_kurt = p90 - p10

    # Desil: D10 (D1 / 10%), D20 (D2 / 20%), D30 (D3 / 30%)
    d10, pos_d10 = hitung_desil(data_urut, 1)
    d20, pos_d20 = hitung_desil(data_urut, 2)
    d30, pos_d30 = hitung_desil(data_urut, 3)

    if penyebut_kurt != 0:
        nilai_kurtosis = pembilang_kurt / penyebut_kurt
    else:
        nilai_kurtosis = 0.0

    # Pembanding normal Koefisien Kurtosis Persentil adalah 0.263
    batas_normal_kurt = 0.263
    if abs(nilai_kurtosis - batas_normal_kurt) < 0.0005:
        ket_kurtosis = "Mesokurtik (Normal, K = 0.263)"
        tipe_kurtosis = "mesokurtik"
    elif nilai_kurtosis > batas_normal_kurt:
        ket_kurtosis = "Leptokurtik (Runcing, K > 0.263)"
        tipe_kurtosis = "leptokurtik"
    else:
        ket_kurtosis = "Platikurtik (Datar/Landai, K < 0.263)"
        tipe_kurtosis = "platikurtik"

    # 10. Bilangan Baku (Z-Score)
    bilangan_baku = []
    for x in angka_list:
        z_sampel = (x - mean) / sb_sampel if sb_sampel > 0 else 0.0
        z_populasi = (x - mean) / sb_populasi if sb_populasi > 0 else 0.0
        bilangan_baku.append({
            "x": round(x, 4),
            "selisih": round(x - mean, 4),
            "z_sampel": round(z_sampel, 4),
            "z_populasi": round(z_populasi, 4)
        })

    return {
        "n": n,
        "data_asli": [round(x, 4) for x in angka_list],
        "data_urut": [round(x, 4) for x in data_urut],
        "total": round(total, 4),
        "jumlah_kuadrat_selisih": round(jumlah_kuadrat_selisih, 4),
        "mean": round(mean, 4),
        "median": round(median, 4),
        "modus": {
            "nilai": modus_list,
            "frekuensi_max": max_frek,
            "keterangan": ket_modus,
            "distribusi": frekuensi_list
        },
        "varians": {
            "sampel": round(varians_sampel, 4),
            "populasi": round(varians_populasi, 4)
        },
        "simpangan_baku": {
            "sampel": round(sb_sampel, 4),
            "populasi": round(sb_populasi, 4)
        },
        "kuartil": kuartil,
        "desil": {
            "D10": d10,
            "pos_D10": pos_d10,
            "D20": d20,
            "pos_D20": pos_d20,
            "D30": d30,
            "pos_D30": pos_d30
        },
        "persentil": {
            "P10": p10,
            "pos_P10": pos_p10,
            "P75": p75,
            "pos_P75": pos_p75,
            "P90": p90,
            "pos_P90": pos_p90
        },
        "range": {
            "nilai": round(range_data, 4),
            "min": round(nilai_min, 4),
            "max": round(nilai_max, 4)
        },
        "skewness": {
            "nilai": round(nilai_skewness, 4),
            "mo_dipakai": mo_dipakai,
            "substitusi": catatan_rumus_skew,
            "keterangan": ket_skewness,
            "tipe": tipe_skewness
        },
        "kurtosis": {
            "nilai": round(nilai_kurtosis, 4),
            "k1": k1,
            "k3": k3,
            "p10": p10,
            "p90": p90,
            "pembilang": round(pembilang_kurt, 4),
            "penyebut": round(penyebut_kurt, 4),
            "keterangan": ket_kurtosis,
            "tipe": tipe_kurtosis
        },
        "bilangan_baku": bilangan_baku
    }


def parse_deret_angka(teks):
    tokens = [t.strip() for t in re.split(r"[\s,;]+", teks.strip()) if t.strip()]
    return [float(t) for t in tokens]


if __name__ == "__main__":
    try:
        mode = sys.argv[1] if len(sys.argv) > 1 else ""

        if mode == "--excel" and len(sys.argv) > 2:
            from baca_excel import ekstrak_kelompok_dari_file
            filepath = sys.argv[2]
            ext = sys.argv[3] if len(sys.argv) > 3 else None
            try:
                kelompok_input = ekstrak_kelompok_dari_file(filepath, ext)
            except Exception as ex:
                print(json.dumps({"error": str(ex)}))
                sys.exit(0)

            hasil_kelompok = []
            for idx, item in enumerate(kelompok_input):
                nama = item.get("nama", f"Kelompok {idx + 1}").strip() or f"Kelompok {idx + 1}"
                angka = parse_deret_angka(item.get("data", ""))
                stat = hitung_statistik(angka)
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
            kelompok_input = json.loads(raw_json)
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

                stat = hitung_statistik(angka)
                if "error" in stat:
                    print(json.dumps({"error": f"[{nama}] {stat['error']}"}))
                    sys.exit(0)

                stat["nama_kelompok"] = nama
                hasil_kelompok.append(stat)

            print(json.dumps({"kelompok": hasil_kelompok}))
        else:
            angka = parse_deret_angka(mode)
            hasil = hitung_statistik(angka)
            print(json.dumps(hasil))
    except ValueError:
        print(json.dumps({"error": "Format input tidak valid. Pastikan hanya memasukkan angka (gunakan titik untuk desimal)."}))
    except Exception as e:
        print(json.dumps({"error": f"Terjadi kesalahan: {str(e)}"}))
