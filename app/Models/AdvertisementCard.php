<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AdvertisementCard extends Model
{
    use HasFactory;

    protected $fillable = [
        'blog_id',
        'title',
        'icon',
        'icon_color',
        'message',
        'whatsapp_number',
        'whatsapp_message',
        'button_text',
        'button_icon',
        'card_bg_color',
        'card_text_color',
        'button_bg_color',
        'button_text_color',
        'sort_order',
    ];

    protected $casts = [
        'sort_order' => 'integer',
    ];

    /**
     * Get the blog that owns this advertisement card.
     */
    public function blog(): BelongsTo
    {
        return $this->belongsTo(Blog::class);
    }
}
