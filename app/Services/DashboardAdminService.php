<?php

namespace App\Services;

use App\Enums\UserRole;
use App\Models\Backup;
use App\Models\Diagnosa;
use App\Models\Gejala;
use App\Models\Hama;
use App\Models\Solusi;
use App\Models\User;
use Carbon\CarbonImmutable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\DB;

/**
 * Statistik untuk dashboard admin. Semua angka dihitung dengan query agregat
 * (COUNT / GROUP BY) supaya tidak perlu memuat seluruh data ke memori.
 */
class DashboardAdminService
{
    /**
     * Pilihan rentang waktu (hari)
     */
    public const PILIHAN_RENTANG = [7, 30, 90];

    /**
     * Backup dianggap terlalu lama jika backup berhasil terakhir lebih tua dari ini (hari)
     */
    public const BATAS_HARI_BACKUP = 7;

    private CarbonImmutable $mulai;

    private CarbonImmutable $selesai;

    private CarbonImmutable $mulaiSebelumnya;

    public function __construct(public readonly int $rentang = 7)
    {
        $this->selesai = CarbonImmutable::now()->endOfDay();
        $this->mulai = CarbonImmutable::today()->subDays($rentang - 1);
        $this->mulaiSebelumnya = $this->mulai->subDays($rentang);
    }

    /**
     * Angka ringkasan + perbandingan dengan periode sebelumnya
     */
    public function ringkasan(): array
    {
        $diagnosaSekarang = $this->diagnosaPeriode()->count();
        $diagnosaSebelumnya = Diagnosa::olehUser()
            ->whereBetween('created_at', [$this->mulaiSebelumnya, $this->mulai->subSecond()])
            ->count();

        $userBaruSekarang = User::where('role', UserRole::USER->value)
            ->whereBetween('created_at', [$this->mulai, $this->selesai])
            ->count();
        $userBaruSebelumnya = User::where('role', UserRole::USER->value)
            ->whereBetween('created_at', [$this->mulaiSebelumnya, $this->mulai->subSecond()])
            ->count();

        return [
            'hama' => Hama::count(),
            'gejala' => Gejala::count(),
            'solusi' => Solusi::count(),
            'user' => User::where('role', UserRole::USER->value)->count(),
            'diagnosa' => Diagnosa::olehUser()->count(),
            'diagnosa_periode' => $diagnosaSekarang,
            'diagnosa_perubahan' => $this->perubahan($diagnosaSekarang, $diagnosaSebelumnya),
            'user_baru' => $userBaruSekarang,
            'user_baru_perubahan' => $this->perubahan($userBaruSekarang, $userBaruSebelumnya),
        ];
    }

    /**
     * Jumlah diagnosa per hari dalam rentang, untuk grafik
     *
     * @return array<int, array{tanggal: string, jumlah: int}>
     */
    public function grafikHarian(): array
    {
        $jumlahPerTanggal = $this->diagnosaPeriode()
            ->selectRaw('DATE(created_at) as tanggal, COUNT(*) as jumlah')
            ->groupBy('tanggal')
            ->pluck('jumlah', 'tanggal');

        $hasil = [];

        for ($tanggal = $this->mulai; $tanggal->lte($this->selesai); $tanggal = $tanggal->addDay()) {
            $hasil[] = [
                'tanggal' => $tanggal->translatedFormat('d M'),
                'jumlah' => (int) ($jumlahPerTanggal[$tanggal->toDateString()] ?? 0),
            ];
        }

        return $hasil;
    }

    /**
     * Distribusi hasil diagnosa per hama dalam rentang (termasuk "Tidak teridentifikasi")
     *
     * @return array{total: int, data: array<int, array{nama: string, kode: ?string, jumlah: int, persen: float}>}
     */
    public function distribusiHama(): array
    {
        $jumlahPerHama = $this->diagnosaPeriode()
            ->whereNotNull('id_hama')
            ->selectRaw('id_hama, COUNT(*) as jumlah')
            ->groupBy('id_hama')
            ->pluck('jumlah', 'id_hama');

        $dataHama = Hama::whereIn('id', $jumlahPerHama->keys())->get()->keyBy('id');
        $tidakTeridentifikasi = $this->diagnosaPeriode()->tidakTeridentifikasi()->count();

        $data = $jumlahPerHama
            ->map(fn ($jumlah, $idHama) => [
                'nama' => $dataHama[$idHama]->nama ?? '-',
                'kode' => $dataHama[$idHama]->kode ?? null,
                'jumlah' => (int) $jumlah,
            ])
            ->values();

        if ($tidakTeridentifikasi > 0) {
            $data->push(['nama' => 'Tidak teridentifikasi', 'kode' => null, 'jumlah' => $tidakTeridentifikasi]);
        }

        $total = $data->sum('jumlah');

        return [
            'total' => $total,
            'data' => $data
                ->sortByDesc('jumlah')
                ->map(fn ($item) => [...$item, 'persen' => $total > 0 ? round($item['jumlah'] / $total * 100, 1) : 0])
                ->values()
                ->all(),
        ];
    }

    /**
     * Persentase diagnosa yang tidak menemukan hama sama sekali dalam rentang
     *
     * @return array{jumlah: int, persen: float}
     */
    public function tidakTeridentifikasi(): array
    {
        $total = $this->diagnosaPeriode()->count();
        $jumlah = $this->diagnosaPeriode()->tidakTeridentifikasi()->count();

        return [
            'jumlah' => $jumlah,
            'persen' => $total > 0 ? round($jumlah / $total * 100, 1) : 0,
        ];
    }

    /**
     * Rata-rata tingkat keyakinan hasil diagnosa (hanya yang menemukan hama) dalam rentang
     */
    public function rataKeyakinan(): ?float
    {
        $rata = $this->diagnosaPeriode()->whereNotNull('id_hama')->avg('persentase');

        return $rata !== null ? round((float) $rata, 1) : null;
    }

    /**
     * Gejala yang paling sering dipilih user dalam rentang
     *
     * @return array<int, array{gejala: Gejala, jumlah: int}>
     */
    public function gejalaTeratas(int $batas = 5): array
    {
        $jumlahPerGejala = DB::table('gejala_diagnosa')
            ->join('diagnosa', 'diagnosa.id', '=', 'gejala_diagnosa.id_diagnosa')
            ->join('users', 'users.id', '=', 'diagnosa.user_id')
            ->where('users.role', UserRole::USER->value)
            ->whereBetween('diagnosa.created_at', [$this->mulai, $this->selesai])
            ->selectRaw('gejala_diagnosa.id_gejala, COUNT(*) as jumlah')
            ->groupBy('gejala_diagnosa.id_gejala')
            ->orderByDesc('jumlah')
            ->limit($batas)
            ->pluck('jumlah', 'id_gejala');

        $dataGejala = Gejala::whereIn('id', $jumlahPerGejala->keys())->get()->keyBy('id');

        return $jumlahPerGejala
            ->filter(fn ($jumlah, $idGejala) => $dataGejala->has($idGejala))
            ->map(fn ($jumlah, $idGejala) => ['gejala' => $dataGejala[$idGejala], 'jumlah' => (int) $jumlah])
            ->values()
            ->all();
    }

    /**
     * Data basis pengetahuan yang belum lengkap dan bisa memengaruhi akurasi diagnosa
     *
     * @return array<int, array{judul: string, keterangan: string, data: \Illuminate\Support\Collection, link: callable}>
     */
    public function kesehatanBasisPengetahuan(): array
    {
        return [
            [
                'judul' => 'Hama tanpa gejala',
                'keterangan' => 'Tidak akan pernah muncul sebagai hasil diagnosa.',
                'data' => Hama::doesntHave('gejala')->urutKode()->get(),
                'link' => fn (Hama $hama) => route('admin.basis-pengetahuan.edit', $hama),
            ],
            [
                'judul' => 'Hama dengan hanya 1 gejala',
                'keterangan' => 'Hasil diagnosa kurang akurat karena hanya bergantung pada satu gejala.',
                'data' => Hama::has('gejala', '=', 1)->urutKode()->get(),
                'link' => fn (Hama $hama) => route('admin.basis-pengetahuan.edit', $hama),
            ],
            [
                'judul' => 'Hama tanpa solusi',
                'keterangan' => 'User tidak mendapat saran penanganan.',
                'data' => Hama::doesntHave('solusi')->urutKode()->get(),
                'link' => fn (Hama $hama) => route('admin.hama.solusi.edit', $hama),
            ],
            [
                'judul' => 'Gejala tidak dipakai',
                'keterangan' => 'Belum terhubung ke hama mana pun di basis pengetahuan.',
                'data' => Gejala::doesntHave('hama')->urutKode()->get(),
                'link' => fn (Gejala $gejala) => route('admin.basis-pengetahuan.index'),
            ],
        ];
    }

    /**
     * Status backup terakhir
     *
     * @return array{terakhir: ?Backup, berhasil_terakhir: ?Backup, perlu_backup: bool}
     */
    public function statusBackup(): array
    {
        $berhasilTerakhir = Backup::where('status', Backup::STATUS_BERHASIL)->latest()->first();

        return [
            'terakhir' => Backup::latest()->first(),
            'berhasil_terakhir' => $berhasilTerakhir,
            'perlu_backup' => ! $berhasilTerakhir
                || $berhasilTerakhir->created_at->lt(now()->subDays(self::BATAS_HARI_BACKUP)),
        ];
    }

    /**
     * Diagnosa oleh user dalam rentang yang dipilih
     */
    private function diagnosaPeriode(): Builder
    {
        return Diagnosa::olehUser()->whereBetween('created_at', [$this->mulai, $this->selesai]);
    }

    /**
     * Persentase perubahan dari periode sebelumnya (null jika periode sebelumnya 0)
     */
    private function perubahan(int $sekarang, int $sebelumnya): ?float
    {
        if ($sebelumnya === 0) {
            return null;
        }

        return round(($sekarang - $sebelumnya) / $sebelumnya * 100, 1);
    }
}
