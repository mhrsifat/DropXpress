<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MediaUpload extends Model {
    protected $fillable = [
        'model_type', 'model_id', 'file_name', 'file_url',
        'file_type', 'file_size', 'disk', 'visibility', 'uploaded_by'
    ];

    public function model() {
        return $this->morphTo();
    }

    public function user() {
        return $this->belongsTo(User::class, 'uploaded_by');
    }
}