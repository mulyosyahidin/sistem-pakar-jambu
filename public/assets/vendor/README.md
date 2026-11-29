# Asset Vendor (Offline)

Semua library & font pihak ketiga disimpan lokal di folder ini supaya aplikasi bisa berjalan tanpa internet.
Versi di nama folder sama dengan versi yang sebelumnya dimuat dari CDN.

| Library | Versi | Sumber file | Dipakai di |
|---|---|---|---|
| Bootstrap Icons | 1.11.3 | npm `bootstrap-icons@1.11.3` (`font/`) | layout satoshi, lupa/reset password |
| DataTables (+ Bootstrap 5) | 2.0.0 | npm `datatables.net@2.0.0`, `datatables.net-bs5@2.0.0` | layout satoshi |
| jQuery | 3.7.1 | npm `jquery@3.7.1` (`dist/`) | layout satoshi |
| SweetAlert2 | 11.26.26 | npm `sweetalert2@11.26.26` (`dist/sweetalert2.all.min.js`) | layout satoshi |
| Choices.js | 11.2.4 | npm `choices.js@11.2.4` (`public/assets/scripts/`) | layout satoshi |
| Toastify JS | 1.12.0 | npm `toastify-js@1.12.0` (`src/`) | form diagnosa user |
| Tailwind CSS (Play CDN) | 3.4.17 | `https://cdn.tailwindcss.com/3.4.17` | login, register, beranda |
| Font Satoshi | — | Fontshare CDN (file yang sama dengan `api.fontshare.com`) | layout satoshi, lupa/reset password |
| Google Fonts (Open Sans, Montserrat, Poppins) | — | `fonts.googleapis.com` / `fonts.gstatic.com` | layout bootslander |

Catatan:
- File dari npm diverifikasi identik (byte-per-byte) dengan file yang dilayani CDN untuk Bootstrap Icons, DataTables, jQuery, SweetAlert2, dan Choices.js.
- Toastify JS memakai file resmi yang belum di-minify (`toastify.js`, `toastify.css`), karena versi `.min` dari jsDelivr dibuat otomatis oleh CDN dan tidak ada di paket resmi.
- SweetAlert2 sebelumnya dimuat dengan `@11` (selalu versi 11 terbaru), Choices.js & Toastify JS tanpa versi. Versi di atas adalah versi yang dilayani CDN saat asset diunduh (29 November 2026), sekarang dikunci.
- Avatar default tidak lagi memakai `ui-avatars.com`; inisial nama dibuat sebagai SVG di `App\Models\User::avatarInisial()`.
