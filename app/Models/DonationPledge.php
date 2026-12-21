<?php

namespace App\Models;

use App\Enums\PledgeStatus;
use Carbon\CarbonImmutable as Carbon;
use Database\Factories\DonationPledgeFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * @property int $id
 * @property string $name
 * @property string $email
 * @property string $amount
 * @property string $currency
 * @property string|null $message
 * @property PledgeStatus $status
 * @property string|null $notes
 * @property string|null $locale
 * @property string|null $ip_address
 * @property string|null $user_agent
 * @property Carbon|null $read_at
 * @property Carbon $created_at
 * @property Carbon $updated_at
 */
#[Fillable(['name', 'email', 'amount', 'currency', 'message', 'status', 'notes', 'locale', 'ip_address', 'user_agent', 'read_at'])]
class DonationPledge extends Model
{
    /** @use HasFactory<DonationPledgeFactory> */
    use HasFactory;

    protected $attributes = [
        'status' => 'new',
        'currency' => 'USD',
    ];

    protected function casts(): array
    {
        return [
            'amount' => 'decimal:2',
            'status' => PledgeStatus::class,
            'read_at' => 'datetime',
        ];
    }

    /** @param  Builder<DonationPledge>  $query */
    public function scopeUnread(Builder $query): void
    {
        $query->whereNull('read_at');
    }

    /** @param  Builder<DonationPledge>  $query */
    public function scopeSearch(Builder $query, ?string $term): void
    {
        if (blank($term)) {
            return;
        }

        $query->where(fn (Builder $q) => $q
            ->where('name', 'like', "%{$term}%")
            ->orWhere('email', 'like', "%{$term}%")
            ->orWhere('message', 'like', "%{$term}%"));
    }

    public function markAsRead(): void
    {
        if ($this->read_at === null) {
            $this->forceFill(['read_at' => now()])->save();
        }
    }

    public function formattedAmount(): string
    {
        return '$'.number_format((float) $this->amount, (float) $this->amount == (int) $this->amount ? 0 : 2);
    }
}
