import csv
import os
import re
import zipfile
import xml.etree.ElementTree as ET


def _col_letters_to_index(col_str):
    """Mengubah huruf kolom Excel (A, B, ..., Z, AA) menjadi indeks 0-based."""
    idx = 0
    for ch in col_str:
        idx = idx * 26 + (ord(ch.upper()) - ord('A') + 1)
    return idx - 1


def _index_to_col_letters(idx):
    """Mengubah indeks 0-based menjadi huruf kolom Excel (A, B, ...)."""
    result = ""
    n = idx + 1
    while n > 0:
        n, rem = divmod(n - 1, 26)
        result = chr(65 + rem) + result
    return result


def baca_file_xlsx(filepath):
    """
    Membaca file .xlsx menggunakan library bawaan Python (zipfile + ElementTree)
    tanpa memerlukan instalasi library tambahan.
    Mengembalikan matriks baris x kolom (list of lists).
    """
    with zipfile.ZipFile(filepath, 'r') as z:
        shared_strings = []
        if 'xl/sharedStrings.xml' in z.namelist():
            ss_xml = z.read('xl/sharedStrings.xml')
            ss_root = ET.fromstring(ss_xml)
            for si in ss_root.iter():
                if si.tag.endswith('}si') or si.tag == 'si':
                    texts = [
                        t.text or ''
                        for t in si.iter()
                        if t.tag.endswith('}t') or t.tag == 't'
                    ]
                    shared_strings.append(''.join(texts))

        # Cari sheet pertama
        sheet_files = sorted([
            f for f in z.namelist()
            if f.startswith('xl/worksheets/sheet') and f.endswith('.xml')
        ])
        if not sheet_files:
            raise ValueError("Worksheet tidak ditemukan di dalam file Excel (.xlsx).")

        sheet_xml = z.read(sheet_files[0])
        root = ET.fromstring(sheet_xml)

        rows_dict = {}
        max_col = -1

        for row_el in root.iter():
            if not (row_el.tag.endswith('}row') or row_el.tag == 'row'):
                continue
            r_idx = int(row_el.attrib.get('r', len(rows_dict) + 1)) - 1
            row_map = {}

            for c_el in row_el:
                if not (c_el.tag.endswith('}c') or c_el.tag == 'c'):
                    continue
                ref = c_el.attrib.get('r', '')
                m = re.match(r"([A-Za-z]+)", ref)
                c_idx = _col_letters_to_index(m.group(1)) if m else len(row_map)
                if c_idx > max_col:
                    max_col = c_idx

                c_type = c_el.attrib.get('t', '')
                val_text = ''

                # Cek inlineStr atau elemen v
                for child in c_el:
                    if child.tag.endswith('}v') or child.tag == 'v':
                        val_text = child.text or ''
                    elif child.tag.endswith('}is') or child.tag == 'is':
                        texts = [
                            t.text or ''
                            for t in child.iter()
                            if t.tag.endswith('}t') or t.tag == 't'
                        ]
                        val_text = ''.join(texts)

                if c_type == 's' and val_text != '':
                    s_idx = int(val_text)
                    if 0 <= s_idx < len(shared_strings):
                        val_text = shared_strings[s_idx]

                row_map[c_idx] = val_text.strip()

            if row_map:
                rows_dict[r_idx] = row_map

        if not rows_dict or max_col < 0:
            return []

        max_row = max(rows_dict.keys())
        matrix = []
        for r in range(max_row + 1):
            row_map = rows_dict.get(r, {})
            matrix.append([row_map.get(c, '') for c in range(max_col + 1)])
        return matrix


def baca_file_csv(filepath):
    """Membaca file .csv dan mengembalikan matriks baris x kolom."""
    with open(filepath, 'r', encoding='utf-8-sig', errors='ignore') as f:
        sample = f.read(2048)
        f.seek(0)
        delimiter = ';' if sample.count(';') > sample.count(',') else ','
        reader = csv.reader(f, delimiter=delimiter)
        return [[cell.strip() for cell in row] for row in reader if any(cell.strip() for cell in row)]


def _coba_float(teks):
    """Mencoba mengubah string menjadi float (mendukung koma desimal jika diperlukan)."""
    if teks is None:
        return None
    s = str(teks).strip()
    if not s:
        return None
    # Jika format angka menggunakan koma desimal (misal 75,5)
    if ',' in s and '.' not in s:
        s = s.replace(',', '.')
    try:
        return float(s)
    except ValueError:
        return None


def ekstrak_kelompok_dari_file(filepath, ext=None):
    """
    Mengekstrak daftar kelompok data [{'nama': ..., 'data': ...}] dari file .xlsx atau .csv.
    Mendukung orientasi per-kolom (standar Excel) maupun per-baris.
    """
    if not os.path.exists(filepath):
        raise ValueError("File upload tidak ditemukan.")

    if ext is None:
        ext = os.path.splitext(filepath)[1].lower()
    else:
        ext = ext.lower()

    if ext == '.xlsx':
        matrix = baca_file_xlsx(filepath)
    elif ext in ('.csv', '.txt'):
        matrix = baca_file_csv(filepath)
    else:
        raise ValueError("Format file tidak didukung. Gunakan file Excel (.xlsx) atau (.csv).")

    if not matrix:
        raise ValueError("File Excel kosong atau tidak memiliki data.")

    jml_baris = len(matrix)
    jml_kolom = max(len(r) for r in matrix)

    # Normalisasi panjang tiap baris
    for r in matrix:
        while len(r) < jml_kolom:
            r.append('')

    kelompok_hasil = []

    # Cek ekstraksi berdasarkan KOLOM (Setiap kolom adalah 1 kelompok data)
    for c in range(jml_kolom):
        kolom_sel = [matrix[r][c] for r in range(jml_baris) if matrix[r][c] != '']
        if not kolom_sel:
            continue

        angka_pertama = _coba_float(kolom_sel[0])
        if angka_pertama is None and len(kolom_sel) >= 2:
            # Baris pertama adalah judul/nama kelompok
            nama_klp = kolom_sel[0]
            sisa_sel = kolom_sel[1:]
        else:
            nama_klp = f"Kelompok Kolom {_index_to_col_letters(c)}"
            sisa_sel = kolom_sel

        angka_valid = []
        for sel in sisa_sel:
            val = _coba_float(sel)
            if val is not None:
                # Hilangkan .0 jika bilangan bulat agar tampilan bersih
                angka_valid.append(str(int(val)) if val.is_integer() else str(round(val, 4)))

        if len(angka_valid) >= 2:
            kelompok_hasil.append({
                "nama": nama_klp,
                "data": ", ".join(angka_valid)
            })

    # Jika tidak ditemukan minimal 2 angka per kolom, coba cek per BARIS
    if not kelompok_hasil:
        for r_idx, row in enumerate(matrix):
            baris_sel = [sel for sel in row if sel != '']
            if not baris_sel:
                continue
            angka_pertama = _coba_float(baris_sel[0])
            if angka_pertama is None and len(baris_sel) >= 2:
                nama_klp = baris_sel[0]
                sisa_sel = baris_sel[1:]
            else:
                nama_klp = f"Kelompok Baris {r_idx + 1}"
                sisa_sel = baris_sel

            angka_valid = []
            for sel in sisa_sel:
                val = _coba_float(sel)
                if val is not None:
                    angka_valid.append(str(int(val)) if val.is_integer() else str(round(val, 4)))

            if len(angka_valid) >= 2:
                kelompok_hasil.append({
                    "nama": nama_klp,
                    "data": ", ".join(angka_valid)
                })

    if not kelompok_hasil:
        raise ValueError("Tidak ditemukan deret angka yang valid (minimal 2 angka per kelompok) di dalam file Excel.")

    return kelompok_hasil
