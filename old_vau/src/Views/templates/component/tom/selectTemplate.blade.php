<select name="{{ $name }}" id="{{ $id }}" class="tom-select {{ $class }}" {{ $required }}
    {{ $attr }} placeholder="{{ $placeholder }}">
    @if (!empty($options) && is_array($options))
        @foreach ($options as $option)
            <option data-mavung="{{ @$option['mavung'] ?? '' }}" value="{{ $option['value'] ?? '' }}">
                {{ $option['text'] ?? '' }}</option>
        @endforeach
    @endif
</select>
