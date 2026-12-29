<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\QueryException;

/*
| Simpan di: app/Models/Order.php
*/

class Order extends Model
{
    protected $fillable = [
        'code',
        'user_id',
        'concert_slug',
        'concert_name',
        'ticket_type',
        'quantity',
        'unit_price',
        'total',
        'seat_list',
        'status',
        'snap_token',
        'payment_type',
        'expires_at',
        'paid_at',
    ];

    protected $casts = [
        'quantity'   => 'integer',
        'unit_price' => 'integer',
        'total'      => 'integer',
        'seat_list'  => 'array',
        'expires_at' => 'datetime',
        'paid_at'    => 'datetime',
    ];

    /** URL memakai kode order, bukan id. */
    public function getRouteKeyName(): string
    {
        return 'code';
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function seats(): HasMany
    {
        return $this->hasMany(OrderSeat::class);
    }

    public function tickets(): HasMany
    {
        return $this->hasMany(Ticket::class);
    }

    /** Data konser dari config/concerts.php */
    public function getConcertAttribute(): ?array
    {
        return config('concerts.events')[$this->concert_slug] ?? null;
    }

    public function isPaid(): bool
    {
        return $this->status === 'paid';
    }

    public function isPending(): bool
    {
        return $this->status === 'pending';
    }

    /* ---------------- Perubahan status ---------------- */

    /** Order pending yang sudah lewat batas waktu -> expired, kursi dilepas. */
    public static function releaseExpired(): void
    {
        static::where('status', 'pending')
            ->where('expires_at', '<', now())
            ->get()
            ->each->markExpired();
    }

    public function markExpired(): void
    {
        $this->update(['status' => 'expired']);
        $this->seats()->delete();
    }

    public function markFailed(): void
    {
        $this->update(['status' => 'failed']);
        $this->seats()->delete();
    }

    
    public function markPaid(): void
    {
        $wasReleased = $this->status !== 'pending';

        $this->update([
            'status' => 'paid',
            'paid_at' => $this->paid_at ?? now(),
        ]);

        // Mengembalikan reservasi kursi jika sebelumnya dilepas
        if ($wasReleased) {
            foreach ($this->seat_list ?? [] as $seat) {
                try {
                    $this->seats()->firstOrCreate([
                        'concert_slug' => $this->concert_slug,
                        'seat' => $seat,
                    ]);
                } catch (QueryException $e) {
                    // Kursi sudah diambil orang lain, abaikan
                }
            }
        }

        // Generate e-ticket sesuai jumlah tiket pesanan
        $existingTickets = $this->tickets()->count();

        for ($i = $existingTickets; $i < $this->quantity; $i++) {

            $ticketCode = 'WRT-' . $this->code . '-' . str_pad(
                $i + 1,
                3,
                '0',
                STR_PAD_LEFT
            );

            $this->tickets()->firstOrCreate(
                [
                    'ticket_code' => $ticketCode,
                ],
                [
                    'user_id' => $this->user_id,
                    'concert_slug' => $this->concert_slug,
                    'concert_name' => $this->concert_name,
                    'ticket_type' => $this->ticket_type,
                    'seat' => $this->seat_list[$i] ?? null,
                    'status' => 'valid',
                ]
            );
        }
    }


    /**
     * Terapkan status dari Midtrans (webhook maupun pengecekan status).
     */
    public function applyGatewayStatus(string $status, ?string $fraud = null, ?string $paymentType = null): void
    {
        // Order yang sudah lunas tidak diturunkan statusnya
        if ($this->isPaid()) {
            return;
        }

        if ($paymentType) {
            $this->payment_type = $paymentType;
            $this->save();
        }

        if ($status === 'settlement' || ($status === 'capture' && $fraud !== 'challenge')) {
            $this->markPaid();
        } elseif (in_array($status, ['deny', 'cancel', 'failure'], true)) {
            $this->markFailed();
        } elseif ($status === 'expire') {
            $this->markExpired();
        }
        // 'pending' dan 'capture' + 'challenge': biarkan pending
    }
}