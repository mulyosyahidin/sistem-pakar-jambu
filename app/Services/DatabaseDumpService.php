<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;
use PDO;
use RuntimeException;

/**
 * Dump database MySQL ke file .sql menggunakan PHP (PDO), tanpa membutuhkan binary mysqldump.
 *
 * Hasil dump bisa di-restore dengan: mysql -u USER -p NAMA_DATABASE < database.sql
 */
class DatabaseDumpService
{
    /**
     * Jumlah baris per perintah INSERT
     */
    private const BARIS_PER_INSERT = 100;

    public function dump(string $pathTujuan): void
    {
        $pdo = DB::connection()->getPdo();
        $namaDatabase = DB::connection()->getDatabaseName();

        $file = fopen($pathTujuan, 'w');

        if ($file === false) {
            throw new RuntimeException("Tidak dapat menulis file dump: {$pathTujuan}");
        }

        try {
            fwrite($file, "-- Backup database `{$namaDatabase}`\n");
            fwrite($file, '-- Dibuat pada: '.now()->format('Y-m-d H:i:s')."\n\n");
            fwrite($file, "SET NAMES utf8mb4;\n");
            fwrite($file, "SET FOREIGN_KEY_CHECKS = 0;\n");
            fwrite($file, "SET SQL_MODE = 'NO_AUTO_VALUE_ON_ZERO';\n\n");

            $daftarTabel = $pdo->query("SHOW FULL TABLES WHERE Table_type = 'BASE TABLE'")->fetchAll(PDO::FETCH_NUM);

            foreach ($daftarTabel as [$tabel]) {
                $this->dumpTabel($pdo, $file, $tabel);
            }

            fwrite($file, "SET FOREIGN_KEY_CHECKS = 1;\n");
        } finally {
            fclose($file);
        }
    }

    /**
     * @param  resource  $file
     */
    private function dumpTabel(PDO $pdo, $file, string $tabel): void
    {
        $tabelAman = '`'.str_replace('`', '``', $tabel).'`';

        $create = $pdo->query("SHOW CREATE TABLE {$tabelAman}")->fetch(PDO::FETCH_NUM)[1];

        fwrite($file, "-- --------------------------------------------------------\n");
        fwrite($file, "-- Tabel {$tabelAman}\n\n");
        fwrite($file, "DROP TABLE IF EXISTS {$tabelAman};\n");
        fwrite($file, $create.";\n\n");

        $statement = $pdo->query("SELECT * FROM {$tabelAman}");
        $kolom = null;
        $baris = [];

        while ($row = $statement->fetch(PDO::FETCH_ASSOC)) {
            $kolom ??= implode(', ', array_map(fn ($k) => '`'.str_replace('`', '``', $k).'`', array_keys($row)));

            $baris[] = '('.implode(', ', array_map(
                fn ($nilai) => $nilai === null ? 'NULL' : $pdo->quote((string) $nilai),
                $row
            )).')';

            if (count($baris) >= self::BARIS_PER_INSERT) {
                $this->tulisInsert($file, $tabelAman, $kolom, $baris);
                $baris = [];
            }
        }

        if ($baris !== []) {
            $this->tulisInsert($file, $tabelAman, $kolom, $baris);
        }

        fwrite($file, "\n");
    }

    /**
     * @param  resource  $file
     */
    private function tulisInsert($file, string $tabel, string $kolom, array $baris): void
    {
        fwrite($file, "INSERT INTO {$tabel} ({$kolom}) VALUES\n".implode(",\n", $baris).";\n");
    }
}
