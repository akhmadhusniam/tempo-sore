<?php

namespace App\Models;

use App\Notifications\OrderUpdated;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class Order extends Model
{
    public const STATUSES = [
        'pending_payment' => 'Menunggu pembayaran',
        'paid' => 'Perlu dikirim',
        'shipped' => 'Dikirim',
        'completed' => 'Selesai',
        'cancelled' => 'Dibatalkan',
        'expired' => 'Kedaluwarsa',
    ];

    public const SOLD = ['paid', 'shipped', 'completed'];

    protected $fillable = [
        'order_number', 'status', 'recipient_name', 'phone', 'shipping_address',
        'subtotal', 'shipping_cost', 'total', 'courier', 'tracking_number', 'expires_at', 'paid_at', 'shipped_at', 'completed_at',
    ];

    protected function casts(): array
    {
        return ['expires_at' => 'datetime', 'paid_at' => 'datetime', 'shipped_at' => 'datetime', 'completed_at' => 'datetime'];
    }

    public function getRouteKeyName(): string
    {
        return 'order_number';
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    public function payment(): HasOne
    {
        return $this->hasOne(Payment::class);
    }

    /** Mengirim kabar ke pembeli. Email yang gagal dicatat di log dan tidak mengganggu pesanan. */
    // shortcut: dikirim langsung, jadi halaman menunggu server email. Pakai antrean jika mulai terasa lambat.
    public function notifyBuyer(): void
    {
        rescue(fn () => $this->user->notify(new OrderUpdated($this)));
    }

    public function needsRefund(): bool
    {
        return in_array($this->status, ['cancelled', 'expired']) && in_array($this->payment?->status, Payment::RECEIVED);
    }

    public function scopeAwaitingRefund(Builder $query): void
    {
        $query->whereIn('status', ['cancelled', 'expired'])
            ->whereHas('payment', fn (Builder $payment) => $payment->whereIn('status', Payment::RECEIVED));
    }

    /** Pindah status hanya jika status di database masih $from, sehingga klik ganda tidak berpengaruh. */
    public function transition(string $from, string $to, array $attributes = []): bool
    {
        $changed = self::whereKey($this->id)->where('status', $from)->update(['status' => $to] + $attributes) === 1;
        $this->refresh();

        return $changed;
    }

    /** Menutup pesanan yang masih berstatus $from dan mengembalikan stoknya, tepat satu kali. */
    public function release(string $status, string $from = 'pending_payment'): bool
    {
        return DB::transaction(function () use ($status, $from) {
            if (! $this->transition($from, $status)) {
                return false;
            }

            foreach ($this->items()->orderBy('product_variant_id')->get() as $item) {
                ProductVariant::findOrFail($item->product_variant_id)->moveStock($item->quantity, 'Pesanan '.Str::lower(self::STATUSES[$status]), $this);
            }

            return true;
        }, 3);
    }

    public function expireIfDue(): void
    {
        if ($this->status === 'pending_payment' && $this->expires_at->isPast()) {
            $this->release('expired');
        }
    }
}
