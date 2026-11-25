<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <style>
        @page { margin: 0; }
        html, body { margin: 0; padding: 0; }

        .page {
            position: relative;
            width: {{ $pageW }}pt;
            height: {{ $pageH - 1 }}pt; /* -1 para walang sobrang blank page */
            overflow: hidden;
        }

        .bg {
            position: absolute;
            left: 0;
            top: 0;
            width: {{ $pageW }}pt;
            height: {{ $pageH }}pt;
        }

        .el {
            position: absolute;
            line-height: 1.2;
            word-wrap: break-word;
        }
    </style>
</head>
<body>
    <div class="page">
        <img class="bg" src="{{ $background }}">

        @foreach ($elements as $el)
            <div class="el" style="
                left: {{ $el['x'] }}pt;
                top: {{ $el['y'] }}pt;
                width: {{ $el['width'] }}pt;
                font-size: {{ $el['fontSize'] }}pt;
                font-family: {{ $el['fontFamily'] }};
                font-weight: {{ $el['bold'] ? 'bold' : 'normal' }};
                font-style: {{ $el['italic'] ? 'italic' : 'normal' }};
                color: {{ $el['color'] }};
                text-align: {{ $el['align'] }};
                @if ($el['bgColor']) background-color: {{ $el['bgColor'] }}; @endif
            ">{!! nl2br(e($el['text'])) !!}</div>
        @endforeach
    </div>
</body>
</html>