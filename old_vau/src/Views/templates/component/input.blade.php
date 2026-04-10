@php
    if (!isset($attributes) || !is_array($attributes)) {
        $attributes = [];
    }
    $attrString = '';
    if (!empty($attributes) && is_array($attributes)) {
        foreach ($attributes as $attr => $vattr) {
            if ($attr != 'class') {
                $attrString .= $attr . '="' . $vattr . '" ';
            }
        }
    }
    $selectClass = $attributes['class'] ?? '';
@endphp

<div class="relative">
    <input type="{{ $field_type ?? 'text' }}" name="{{ $name ?? '' }}" {{ !empty($readonly) ? 'readonly' : '' }}
        class="{{ $selectClass }} {{ !empty($append) ? '!pr-[40px] xxl:!pr-vw-[40]' : '' }} block w-full !rounded-lg !border !border-gray-300 bg-gray-50 !p-2.5 !text-sm !text-gray-900 focus:!border-blue-500 focus:!ring-blue-500"
        {{ !empty($required) ? 'required' : '' }} id="{{ $field ?? '' }}" placeholder="{{ $placeholder ?? '' }}"
        value="{{ e($value ?? '') }}" {!! $attrString !!} autocomplete="off">
    @if (!empty($append))
        <div class="absolute inset-y-0 right-0 flex items-center pr-3 text-sm text-gray-500">
            {{ $append }}
        </div>
    @endif
</div>
