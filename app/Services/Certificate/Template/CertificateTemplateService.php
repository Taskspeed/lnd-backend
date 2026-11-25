<?php

namespace App\Services\Certificate\Template;

use App\Models\Certificate\Template\CertificateTemplate;
use Exception;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Throwable;

class CertificateTemplateService
{
    private const DISK = 'local'; // private, hindi public

    public function list()
    {
        // Hindi isinasama ang design_config para gumaan ang list
        return CertificateTemplate::query()
            ->select([
                'id',
                'template_name',
                'description',
                'background_type',
                'orientation',
                'page_size',
                'canvas_width',
                'canvas_height',
                'file_name',
                'file_size',
                'file_path',
                'design_config',
                'is_active'
            ])
            ->orderByDesc('updated_at')
            ->get();
    }

    public function create(array $data, UploadedFile $file,): CertificateTemplate
    {
        $path = null;

        try {
            return DB::transaction(function () use ($data, $file, &$path) {
                $ext  = strtolower($file->getClientOriginalExtension());
                $path = $file->storeAs('certificate-templates', Str::uuid() . '.' . $ext, self::DISK);
                $design = isset($data['design_config'])
                    ? json_decode($data['design_config'], true)
                    : null;
                return CertificateTemplate::create([
                    'template_name'            => $data['template_name'],
                    'description'     => $data['description'] ?? null,
                    'file_path'       => $path,
                    'file_name'       => $file->getClientOriginalName(),
                    'file_size'       => $file->getSize(),
                    'background_type' => $data['background_type'],
                    'orientation'     => $data['orientation'],
                    'page_size'       => $data['page_size'],
                    'canvas_width'    => $data['canvas_width'],
                    'canvas_height'   => $data['canvas_height'],
                    'design_config' => $design ?? [
                        'canvasWidth'  => $data['canvas_width'],
                        'canvasHeight' => $data['canvas_height'],
                        'elements'     => [],
                    ],
                    'is_active'   => true,
            
                ]);
            });
        } catch (\Throwable $e) {
            // Kapag pumalya ang DB, huwag mag-iwan ng orphan na file
            if ($path) {
                Storage::disk(self::DISK)->delete($path);
            }
            throw $e;
        }
    }

    public function find(int $certificateTemplateId): CertificateTemplate
    {
        $template = CertificateTemplate::find($certificateTemplateId);

        if (!$template) {
            throw new Exception('Certificate template not found.', 404);
        }

        return $template;
    }

    public function delete(int $certificateTemplateId): void
    {
        $template = $this->find($certificateTemplateId);

        DB::transaction(function () use ($template) {
            $path = $template->file_path;
            $template->delete();
            Storage::disk(self::DISK)->delete($path);
            return $template;
        });
    
        
    }

    public function updateDesign(int $certificateTemplateId, array $designConfig): CertificateTemplate
    {
        $template = CertificateTemplate::findOrFail($certificateTemplateId);

        $template->update(['design_config' => $designConfig]);

        return $template;
    }


    public function toggle(int $certificateTemplateId, array $validated)
    {
        $template = CertificateTemplate::findOrFail($certificateTemplateId);

        $template->update(['is_active' => $validated['is_active']]);

        return $template;
    }
}
