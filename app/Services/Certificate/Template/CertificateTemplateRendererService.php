<?php

namespace App\Services\Certificate\Template;

use \Imagick;
use App\Models\Certificate\Template\CertificateTemplate;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Storage;

class CertificateTemplateRendererService
{
    // Mga font na meron ang DomPDF. Ang iba (hal. Brush Script) ay kailangang i-install.
    private const FONTS = [
        'Arial'           => 'Helvetica, sans-serif',
        'Verdana'         => 'DejaVu Sans, sans-serif',
        'Trebuchet MS'    => 'Helvetica, sans-serif',
        'Georgia'         => 'DejaVu Serif, serif',
        'Times New Roman' => 'Times, serif',
        'Courier New'     => 'Courier, monospace',
        'Brush Script MT' => 'Times, serif',
    ];

    public function render(CertificateTemplate $template, array $data)
    {
        // Dapat tugma ang mga key na ito sa VARIABLES ng Designer
        $vars = [
            'fullname'     => $data['recipientName'] ?? '',
            'hour'         => $data['earned_hours'] ?? '',
            'type'         => $data['type_name'] ?? '',
            'event'        => $data['trainingTitle'] ?? '',
            'date_of_training'        => $data['dates'] ?? '',
            'conducted_by' => $data['conducted_by'] ?? '',
            'venue' => $data['venue_name'] ?? '',
            'mode' => $data['mode_name'] ?? '',
            'category' => $data['category_name'] ?? '',
            // 'date_issued'  => $data['dateIssued'] ?? '',
            'event_hours'         => $data['event_hours'] ?? '',
        ];

        // Image: canvas ay px (96dpi) -> pt = x0.75. PDF: canvas ay pt na.
        $unit = $template->background_type === 'pdf' ? 1.0 : 0.75;

        $pageW = $template->canvas_width * $unit;
        $pageH = $template->canvas_height * $unit;

        $elements = collect($template->design_config['elements'] ?? [])
            ->map(function ($el) use ($vars, $unit) {
                $text = preg_replace_callback(
                    '/\{\{(\w+)\}\}/',
                    fn($m) => (string) ($vars[$m[1]] ?? ''),
                    $el['text'] ?? ''
                );

                return [
                    'text'       => $text,
                    'x'          => ($el['x'] ?? 0) * $unit,
                    'y'          => ($el['y'] ?? 0) * $unit,
                    'width'      => ($el['width'] ?? 100) * $unit,
                    'fontSize'   => ($el['fontSize'] ?? 12) * $unit,
                    'fontFamily' => self::FONTS[$el['fontFamily'] ?? 'Arial'] ?? self::FONTS['Arial'],
                    'color'      => $el['color'] ?? '#000000',
                    'bold'       => !empty($el['bold']),
                    'italic'     => !empty($el['italic']),
                    'align'      => $el['align'] ?? 'left',
                    'bgColor'    => $el['bgColor'] ?? null,
                ];
            });

        return Pdf::loadView('certificates.certificate', [
            'pageW'      => $pageW,
            'pageH'      => $pageH,
            'background' => $this->backgroundDataUri($template),
            'elements'   => $elements,
        ])->setPaper([0, 0, $pageW, $pageH]); // points
    }

    private function backgroundDataUri(CertificateTemplate $template): string
    {
        $disk = Storage::disk('local');

        abort_unless($template->file_path && $disk->exists($template->file_path), 404, 'Template file not found.');

        $raw = $disk->get($template->file_path);

        // DomPDF ay hindi kayang gumamit ng PDF bilang background: gawing PNG muna ang page 1
        if ($template->background_type === 'pdf') {
            if (!extension_loaded('imagick')) {
                throw new \RuntimeException('PDF templates need the Imagick extension (and Ghostscript).');
            }

            $im = new \Imagick();
            $im->setResolution(150, 150);
            $im->readImageBlob($raw);
            $im->setIteratorIndex(0);
            $im->setImageBackgroundColor('white');
            $im->setImageAlphaChannel(\Imagick::ALPHACHANNEL_REMOVE);
            $im->setImageFormat('png');

            return 'data:image/png;base64,' . base64_encode($im->getImageBlob());
        }

        return 'data:' . $disk->mimeType($template->file_path) . ';base64,' . base64_encode($raw);
    }
}
