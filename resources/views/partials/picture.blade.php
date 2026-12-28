{{--
    Imagen responsiva con WebP.

    Uso:
        @include('partials.picture', [
            'src'   => 'img/glamping/sauna-01.jpg',   // ruta dentro de public/
            'alt'   => 'Descripción',
            'sizes' => '(min-width: 992px) 33vw, 100vw', // ancho que ocupa en pantalla
            'class' => 'img-glamping',                 // opcional
            'eager' => false,                          // opcional: true solo para imágenes visibles al cargar
        ])

    Si existen versiones "nombre-480.webp", "nombre-800.webp"... (php artisan images:optimize),
    el navegador elige la más adecuada. Si no existen, se usa el JPG original sin romper nada.
--}}
@php
    $__base = preg_replace('/\.(jpe?g|png)$/i', '', $src);
    $__variants = [];
    foreach (glob(public_path($__base) . '-*.webp') ?: [] as $__file) {
        if (preg_match('/-(\d+)\.webp$/', $__file, $__m)) {
            $__variants[(int) $__m[1]] = asset($__base . '-' . $__m[1] . '.webp') . ' ' . $__m[1] . 'w';
        }
    }
    ksort($__variants);
    $__dims = @getimagesize(public_path($src));
@endphp
<picture>
    @if ($__variants)
        <source type="image/webp" srcset="{{ implode(', ', $__variants) }}" sizes="{{ $sizes ?? '100vw' }}">
    @endif
    <img src="{{ asset($src) }}" alt="{{ $alt ?? '' }}" @if (!empty($class)) class="{{ $class }}" @endif
        @if ($__dims) width="{{ $__dims[0] }}" height="{{ $__dims[1] }}" @endif
        loading="{{ !empty($eager) ? 'eager' : 'lazy' }}" decoding="async">
</picture>
