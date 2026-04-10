<select id="{{ $field }}"
    class="block w-full rounded-lg !border !border-gray-300 !bg-gray-50 !p-2.5 !text-sm !text-gray-900 focus:!border-blue-500 focus:!ring-blue-500"
    name="{{ $name }}" {{ !empty($required) ? 'required' : '' }}>
    <option value="">{{ $placeholder }}</option>
    @foreach ($options as $key => $value)
        <option value="{{ $selected }}" {{ $key == $selected ? 'selected' : '' }}>{{ $value }}</option>
    @endforeach
</select>
