<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Card extends Model
{
    protected $fillable = ['board_list_id', 'title', 'description', 'position', 'color', 'due_date'];

    protected $casts = [
        'due_date' => 'date',
    ];

    public function boardList(): BelongsTo
    {
        return $this->belongsTo(BoardList::class);
    }
}
