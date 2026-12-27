<?php

namespace App\Models;

use Database\Factories\DonationFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

#[Fillable(['goal_id', 'donor_name', 'message', 'show_on_wall', 'amount_cents', 'payment_method', 'external_id', 'paid_at'])]
class Donation extends Model
{
    /** @use HasFactory<DonationFactory> */
    use HasFactory;

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'paid_at' => 'datetime',
            'show_on_wall' => 'boolean',
        ];
    }

    /**
     * @return BelongsTo<Goal, $this>
     */
    public function goal(): BelongsTo
    {
        return $this->belongsTo(Goal::class);
    }

    public function pixPayload(): string
    {
        $field = fn (string $id, string $value): string => $id.str_pad((string) strlen($value), 2, '0', STR_PAD_LEFT).$value;
        $clean = fn (?string $value, int $limit): string => Str::limit(Str::upper(Str::ascii((string) $value)), $limit, '');

        $payload = $field('00', '01')
            .$field('26', $field('00', 'br.gov.bcb.pix').$field('01', (string) config('services.pix.key')))
            .$field('52', '0000')
            .$field('53', '986')
            .$field('54', number_format($this->amount_cents / 100, 2, '.', ''))
            .$field('58', 'BR')
            .$field('59', $clean(config('services.pix.name'), 25))
            .$field('60', $clean(config('services.pix.city'), 15))
            .$field('62', $field('05', 'PRESENTE'.$this->id))
            .'6304';

        $crc = 0xFFFF;
        foreach (str_split($payload) as $character) {
            $crc ^= ord($character) << 8;
            for ($bit = 0; $bit < 8; $bit++) {
                $crc = $crc & 0x8000 ? (($crc << 1) ^ 0x1021) & 0xFFFF : ($crc << 1) & 0xFFFF;
            }
        }

        return $payload.sprintf('%04X', $crc);
    }

    /**
     * @param  Builder<Donation>  $query
     */
    public function scopePaid(Builder $query): void
    {
        $query->whereNotNull('paid_at');
    }
}
