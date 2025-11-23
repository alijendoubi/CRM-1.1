<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * Document Model
 * 
 * Represents uploaded files and documents.
 */
class Document extends Model
{
    use HasFactory, SoftDeletes;

    const TYPE_CONTRACT = 'contract';
    const TYPE_QUOTE = 'quote';
    const TYPE_INVOICE = 'invoice';
    const TYPE_TAX_DOCUMENT = 'tax_document';
    const TYPE_TECHNICAL_SHEET = 'technical_sheet';
    const TYPE_PHOTO = 'photo';
    const TYPE_OTHER = 'other';

    protected $fillable = [
        'name',
        'type',
        'file_path',
        'file_size',
        'mime_type',
        'uploaded_by',
        'documentable_id',
        'documentable_type',
        'signature_status',
        'signature_provider',
        'signature_id',
    ];

    protected function casts(): array
    {
        return [
            'file_size' => 'integer',
        ];
    }

    public function uploader()
    {
        return $this->belongsTo(User::class, 'uploaded_by');
    }

    public function documentable()
    {
        return $this->morphTo();
    }
}
