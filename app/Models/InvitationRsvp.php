<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class InvitationRsvp extends Model
{
    protected $fillable = ['invitation_website_id','guest_name','plus_one_name','attendance','guest_count','message','notification_status','notification_sent_at'];

    protected function casts(): array
    {
        return ['guest_count' => 'integer', 'notification_sent_at' => 'datetime'];
    }

    public function website(): BelongsTo
    {
        return $this->belongsTo(InvitationWebsite::class, 'invitation_website_id');
    }
}
