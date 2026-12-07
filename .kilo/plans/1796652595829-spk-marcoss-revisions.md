# SPK MARCOS - Revisi Project Plan

## Overview
Revisi multiple fitur pada sistem SPK MARCOS untuk pemilihan smartphone gaming.

## Requirements Summary

| # | Fitur | Deskripsi |
|---|-------|-----------|
| 1 | **Auto Code Kriteria** | Kode otomatis (C1, C2, C3...) saat tambah kriteria baru |
| 2 | **Auto Sort Order by Weight** | Urutan kriteria otomatis berdasarkan bobot (default_weight) descending |
| 3 | **Filter Brand di Bandingkan HP** | Tambah filter dropdown brand pada halaman perbandingan |
| 4 | **Perbaiki Tampilan Beranda** | Dashboard user & admin lebih menarik, tidak polos |
| 5 | **Dropdown Cari HP dari DB** | Ganti checkbox alternatif jadi dropdown per kriteria (unique values), kecuali C1 (Harga) & C2 (Skor AnTuTu) |

---

## Detailed Tasks

### 1. Auto Code Kriteria (Admin/Kriteria)
**File:** `app/Http/Controllers/Admin/CriterionController.php`, `resources/views/admin/criteria/_form.blade.php`

**Changes:**
- Hapus input manual `code` di form create
- Generate kode otomatis: `C` + (max existing code number + 1)
- Di edit form: kode read-only (tidak bisa diubah)
- Validasi: kode unique, format `C\d+`

### 2. Auto Sort Order by Weight
**File:** `app/Models/Criterion.php`, `app/Http/Controllers/Admin/CriterionController.php`, `database/migrations/xxxx_auto_sort_order.php`

**Changes:**
- Hapus field `sort_order` dari form input (create & edit)
- Saat save/update: hitung `sort_order` otomatis berdasarkan `default_weight` DESC
- Kriteria dengan bobot tertinggi = sort_order 1
- Trigger re-sort semua kriteria saat bobot berubah (via questionnaire update atau manual)
- Migration: tambah index pada `default_weight` untuk query efisien

### 3. Filter Brand di Halaman Bandingkan HP
**File:** `app/Http/Controllers/ComparisonController.php`, `resources/views/comparison/index.blade.php`

**Changes:**
- Controller: ambil daftar brand unique dari `Alternative::distinct()->pluck('brand')`
- View: tambah dropdown filter brand di atas checkbox alternatif
- JS: filter checklist alternatif berdasarkan brand yang dipilih (show/hide)
- Pertahankan fungsi checkbox untuk pemilihan 2-4 HP

### 4. Perbaiki Tampilan Beranda (Dashboard)
**File:** `resources/views/user/dashboard.blade.php`, `resources/views/admin/dashboard.blade.php`, `resources/views/welcome.blade.php`

**User Dashboard:**
- Hero section dengan ilustrasi/icon smartphone
- Statistik cards yang lebih visual (icons, warna)
- Quick action buttons yang menonjol
- Info singkat metode MARCOS
- Recent calculations (jika ada)

**Admin Dashboard:**
- Stat cards dengan icon & gradient
- Chart ringkasan (opsional: Chart.js untuk distribusi brand/kelas)
- Quick actions grid yang lebih rapi
- Status sistem (price_mode, data completeness)

**Welcome Page (Guest):**
- Landing page profesional untuk SPK MARCOS
- Hero: judul, deskripsi singkat, CTA ke login/register
- Feature highlights: MARCOS method, criteria, comparison
- Footer dengan info versi

### 5. Dropdown Cari HP dari Database (User/Weighting)
**File:** `app/Http/Controllers/User/WeightingController.php`, `resources/views/user/weighting/index.blade.php`

**Logic:**
- Untuk setiap kriteria (kecuali C1 & C2), ambil nilai unik dari `AlternativeValue` join `Alternative`
- Format dropdown: `min` dan `max` menggunakan select dengan opsi nilai dari database
- C1 (Harga) & C2 (Skor AnTuTu): tetap input number manual (min/max)
- Hapus checkbox "Batasi ke HP Tertentu" (digantikan filter kriteria yang sudah cukup spesifik)
- Opsi "Semua" / "Tidak difilter" di setiap dropdown

**Implementation Details:**
```php
// Di WeightingController::index()
$filterOptions = [];
foreach ($criteria as $criterion) {
    if (in_array($criterion->code, ['C1', 'C2'])) continue;
    $values = AlternativeValue::where('criteria_id', $criterion->id)
        ->distinct()
        ->orderBy('raw_value')
        ->pluck('raw_value')
        ->map(fn($v) => (float)$v)
        ->all();
    $filterOptions[$criterion->code] = $values;
}
```

**View Changes:**
- Ganti grid input min/max jadi:
  - C1, C2: dua input number (min, max) seperti sekarang
  - C3-C8: dua dropdown select (min, max) dengan options dari `$filterOptions`
- Hapus section "Batasi ke HP Tertentu"
- Tambah info tooltip: "Nilai diambil dari data HP yang tersedia"

---

## Database Migration

### New Migration: Auto Sort Order
```php
// database/migrations/2026_12_07_000000_add_auto_sort_order_to_criteria.php
Schema::table('criteria', function (Blueprint $table) {
    $table->dropColumn('sort_order'); // akan di-handle via computed/accessor atau event
    // Atau: biarkan kolom tapi auto-filled via model event
});
```

**Better Approach:** Keep `sort_order` column but auto-populate via Model Events:
- `creating`/`updating` event on Criterion model
- Recalculate all sort_orders when any criterion's default_weight changes

---

## Affected Files Summary

| File | Changes |
|------|---------|
| `app/Http/Controllers/Admin/CriterionController.php` | Auto code, remove sort_order input |
| `app/Models/Criterion.php` | Event observers for auto sort_order |
| `resources/views/admin/criteria/_form.blade.php` | Remove code input (create), readonly (edit), remove sort_order |
| `app/Http/Controllers/ComparisonController.php` | Add brand filter data |
| `resources/views/comparison/index.blade.php` | Brand dropdown + JS filter |
| `resources/views/user/dashboard.blade.php` | Complete redesign |
| `resources/views/admin/dashboard.blade.php` | Enhanced stats, charts |
| `resources/views/welcome.blade.php` | Professional landing page |
| `app/Http/Controllers/User/WeightingController.php` | Build filterOptions for dropdowns |
| `resources/views/user/weighting/index.blade.php` | Dropdown filters per criterion |
| `routes/web.php` | No changes needed |

---

## Validation & Testing

### Manual Testing Checklist
1. **Admin Kriteria Create:** Kode otomatis C9, C10... ✓
2. **Admin Kriteria Edit:** Kode read-only, bobot berubah → urutan otomatis ✓
3. **Bandingkan HP:** Dropdown brand filter bekerja, checklist term-filter ✓
4. **Beranda User:** Tampilan menarik, stats visible, CTA clear ✓
5. **Beranda Admin:** Stats visual, quick actions grid ✓
6. **Welcome Page:** Landing page profesional ✓
7. **Cari HP:** Dropdown C3-C8 dari DB unique, C1/C2 manual input ✓
8. **Cari HP Submit:** Filter bekerja, hasil MARCOS akurat ✓

### Edge Cases
- Bobot sama (tie): urutkan by code ascending
- Tidak ada subkriteria untuk kriteria baru
- Brand null/empty di filter bandingkan
- Dropdown kosong (belum ada data alternatif)

---

## Implementation Order

1. **Auto Code & Auto Sort Order** (foundation changes)
2. **Filter Brand di Bandingkan HP** (independent feature)
3. **Dropdown Cari HP** (depends on criteria structure)
4. **Dashboard & Welcome Redesign** (UI polish, can be parallel)

---

## Notes

- **Price Mode:** Perhatikan `config('spk.price_mode')` saat testing C1 filter
- **Subkriteria:** Auto sort order tidak mempengaruhi subkriteria (mereka punya score 1-5 sendiri)
- **Questionnaire:** Bobot dari questionnaire (data.xlsx) → `default_weight` → trigger re-sort
- **Backward Compat:** Existing data tidak terpengaruh, sort_order akan ter-update saat save