<?php

namespace App\Models;

use Coderflex\LaravelTicket\Models\Ticket as BaseTicket;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Ticket extends BaseTicket
{
    protected static function booted(): void
    {
        parent::booted();

        static::creating(function ($ticket) {
            if (empty($ticket->uuid)) {
                $ticket->uuid = (string) \Illuminate\Support\Str::uuid();
            }
        });
    }

    /**
     * Ensure UUID is always populated even if accessed before/without setting
     */
    public function getUuidAttribute($value): string
    {
        if (empty($value)) {
            $value = (string) \Illuminate\Support\Str::uuid();
            $this->attributes['uuid'] = $value;
            $this->saveQuietly();
        }
        return (string) $value;
    }
    /**
     * Relationship with Project
     */
    public function project(): BelongsTo
    {
        return $this->belongsTo(Project::class);
    }

    /**
     * Relationship with Ticket Attachments
     */
    public function attachments(): HasMany
    {
        return $this->hasMany(TicketAttachment::class);
    }

    /**
     * Main Ticket attachments (without a message_id)
     */
    public function mainAttachments(): HasMany
    {
        return $this->hasMany(TicketAttachment::class)->whereNull('message_id');
    }
}
