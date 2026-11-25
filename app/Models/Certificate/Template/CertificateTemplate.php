<?php

namespace App\Models\Certificate\Template;

use Illuminate\Database\Eloquent\Model;

class CertificateTemplate extends Model
{
    protected $table = 'certificate_templates';
    // protected $primaryKey = 'template_id';

    protected $fillable = [
        'template_name',
        'description',
        'file_path',
        'file_name',
        'background_type',
        'file_size',
        'orientation',
        'page_size',
        'canvas_width',
        'canvas_height',
        'design_config',
        'is_active',
        // 'created_by',
        // 'updated_by',
    ];

    protected $casts = [
        'design_config' => 'array',
        'canvas_width'  => 'integer',
        'canvas_height' => 'integer',
        'file_size'     => 'integer',
        'is_active' => 'boolean'
    ];

        protected $hidden = [
        'updated_at',
        'id'
    ];


    protected $appends = ['certificate_template_id'];

    public function getcertificateTemplateIdAttribute()
    {
        return $this->id;
    }

}
