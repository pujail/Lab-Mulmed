<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DataCetak extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id', 'kode_cetak', 'nama_dokumen', 'nama_pemohon',
        'jenis_cetak', 'ukuran_kertas', 'ukuran_custom', 'mode_warna',
        'jumlah_lembar', 'jumlah_eksemplar', 'status',
        'tanggal_cetak', 'file_dokumen', 'keterangan',
    ];

    protected $casts = [
        'tanggal_cetak' => 'date',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function getStatusLabelAttribute(): string
    {
        return match($this->status) {
            'antrian'    => 'Antrian',
            'proses'     => 'Diproses',
            'selesai'    => 'Selesai',
            'dibatalkan' => 'Dibatalkan',
            default      => ucfirst($this->status),
        };
    }

    public function getUkuranDisplayAttribute(): string
    {
        if ($this->ukuran_kertas === 'Custom' && $this->ukuran_custom) {
            return $this->ukuran_custom;
        }
        return $this->ukuran_kertas;
    }

    public static function generateKode(): string
    {
        $year = now()->year;
        
        // Cari kode cetak terakhir di tahun yang sama
        $latest = self::where('kode_cetak', 'like', "CTK-{$year}-%")
                      ->orderBy('kode_cetak', 'desc')
                      ->first();
                      
        // Jika belum ada data sama sekali di tahun ini
        if (!$latest) {
            return "CTK-{$year}-0001";
        }
        
        // Ambil 4 angka terakhir, jadikan integer, lalu tambah 1
        $lastNumber = (int) substr($latest->kode_cetak, -4);
        $nextNumber = $lastNumber + 1;
        
        return 'CTK-' . $year . '-' . str_pad($nextNumber, 4, '0', STR_PAD_LEFT);
    }

    public function scopeFilter($query, array $filters)
    {
        $query->when($filters['search'] ?? null, function ($q, $s) {
            $q->where(function($q) use ($s) {
                $q->where('nama_dokumen', 'like', "%{$s}%")
                   ->orWhere('nama_pemohon', 'like', "%{$s}%")
                   ->orWhere('kode_cetak', 'like', "%{$s}%");
            });
        });
        $query->when($filters['status'] ?? null, fn($q, $v) => $q->where('status', $v));
        $query->when($filters['jenis'] ?? null,  fn($q, $v) => $q->where('jenis_cetak', $v));
        return $query;
    }
}