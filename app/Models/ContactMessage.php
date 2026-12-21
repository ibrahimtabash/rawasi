<?php

namespace App\Models;

use App\Enums\ContactSubject;
use App\Enums\MessageStatus;
use Carbon\CarbonImmutable as Carbon;
use Database\Factories\ContactMessageFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * @property int $id
 * @property string $name
 * @property string $phone
 * @property string $email
 * @property ContactSubject $subject
 * @property string $message
 * @property MessageStatus $status
 * @property string|null $notes
 * @property string|null $locale
 * @property string|null $ip_address
 * @property string|null $user_agent
 * @property Carbon|null $read_at
 * @property Carbon $created_at
 * @property Carbon $updated_at
 */
#[Fillable(['name', 'phone', 'email', 'subject', 'message', 'status', 'notes', 'locale', 'ip_address', 'user_agent', 'read_at'])]
class ContactMessage extends Model
{
    /** @use HasFactory<ContactMessageFactory> */
    use HasFactory;

    protected $attributes = [
        'status' => 'new',
    ];

    protected function casts(): array
    {
        return [
            'subject' => ContactSubject::class,
            'status' => MessageStatus::class,
            'read_at' => 'datetime',
        ];
    }

    /** @param  Builder<ContactMessage>  $query */
    public function scopeUnread(Builder $query): void
    {
        $query->whereNull('read_at');
    }

    /** @param  Builder<ContactMessage>  $query */
    public function scopeSearch(Builder $query, ?string $term): void
    {
        if (blank($term)) {
            return;
        }

        $query->where(fn (Builder $q) => $q
            ->where('name', 'like', "%{$term}%")
            ->orWhere('email', 'like', "%{$term}%")
            ->orWhere('phone', 'like', "%{$term}%")
            ->orWhere('message', 'like', "%{$term}%"));
    }

    public function markAsRead(): void
    {
        if ($this->read_at === null) {
            $this->forceFill(['read_at' => now()])->save();
        }
    }

    public function whatsappUrl(): string
    {
        return 'https://wa.me/'.preg_replace('/\D+/', '', $this->phone);
    }
}
