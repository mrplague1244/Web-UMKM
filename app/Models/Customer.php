<?php

namespace App\Models;

use App\Support\PhoneNumber;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Customer extends Model
{
    use HasFactory;

    /**
     * Nomor telepon dalam format lokal ikut dikirim saat model diserialisasi.
     *
     * @var list<string>
     */
    protected $appends = ['phone_local'];

    protected $fillable = [
        'name',
        'phone',
        'email',
        'password',
        'total_points',
        'tier',
        'remember_token',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Simpan nomor telepon selalu dalam format kanonik 62xxxxxxxxx.
     */
    protected function phone(): Attribute
    {
        return Attribute::make(
            set: fn (?string $value) => PhoneNumber::normalize($value),
        );
    }

    /**
     * Nomor telepon untuk ditampilkan kepada pengguna (format 08xxxxxxxxx).
     */
    protected function phoneLocal(): Attribute
    {
        return Attribute::make(
            get: fn () => PhoneNumber::toLocal($this->attributes['phone'] ?? null),
        );
    }

    /**
     * Cari pelanggan dengan nomor telepon apa pun format inputnya.
     */
    public function scopeWherePhone(Builder $query, ?string $phone): Builder
    {
        return $query->where('phone', PhoneNumber::normalize($phone));
    }

    public function transactions()
    {
        return $this->hasMany(Transaction::class);
    }

    public function loyaltyLogs()
    {
        return $this->hasMany(LoyaltyLog::class);
    }

    /**
     * Hitung tier membership berdasarkan total akumulasi poin
     */
    public function updateTier(): void
    {
        $tiers = config('beverage.loyalty.tiers', [
            'VIP' => 50,
            'Gold' => 20,
            'Silver' => 5,
            'Bronze' => 0,
        ]);

        foreach ($tiers as $tierName => $minPoints) {
            if ($this->total_points >= $minPoints) {
                $this->tier = $tierName;
                break;
            }
        }

        $this->save();
    }
}
