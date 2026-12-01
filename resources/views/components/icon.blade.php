@props(['name'])
{{-- SVG diekspor dari komponen icon/* di Figma; warna mengikuti currentColor --}}
{!! preg_replace(
    '/<svg[^>]*?(viewBox="[^"]+")[^>]*>/',
    '<svg $1 fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true" '.$attributes->merge(['class' => 'size-5 shrink-0']).'>',
    file_get_contents(resource_path("svg/{$name}.svg")),
    1
) !!}
