<?php

namespace Workbench\App\Models;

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
