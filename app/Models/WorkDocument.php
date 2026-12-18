<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Model;

class WorkDocument extends Model
{
    protected $fillable = ['assignment_id', 'uploaded_by', 'document_type', 'file_path', 'description'];

    public function assignment(): BelongsTo
    {
        return $this->belongsTo(ComplaintAssignment::class, 'assignment_id');
    }

    public function uploader(): BelongsTo
    {
        return $this->belongsTo(User::class, 'uploaded_by');
    }
}
