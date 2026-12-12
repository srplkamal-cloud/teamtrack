<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PeerReview extends Model
{
    protected $table = 'peer_review';

    protected $fillable = [
        'kelompok_id',
        'reviewer_id',
        'reviewee_id',
        'skor',
        'komentar',
    ];

    protected $casts = [
        'skor' => 'integer',
    ];
}
