<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Document extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'title',
        'file_path',
        'file_type',
        'file_size',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Human-readable file size.
     */
    public function getFileSizeFormattedAttribute(): string
    {
        if (!$this->file_size) return '';
        $kb = $this->file_size / 1024;
        if ($kb < 1024) return round($kb, 1) . ' KB';
        return round($kb / 1024, 1) . ' MB';
    }

    /**
     * File extension icon helper.
     */
    public function getIconAttribute(): string
    {
        return match (strtolower($this->file_type)) {
            'pdf'                   => '📄',
            'doc', 'docx'          => '📝',
            'jpg', 'jpeg', 'png'   => '🖼️',
            default                 => '📎',
        };
    }
}
