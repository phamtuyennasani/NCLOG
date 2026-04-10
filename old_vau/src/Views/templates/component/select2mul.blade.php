<select id="{{ $field }}"
    class="select-select2 block w-full rounded-lg !border !border-gray-300 !bg-gray-50 !p-2.5 !text-sm !text-gray-900 focus:!border-blue-500 focus:!ring-blue-500"
    name="{{ $name }}" {{ !empty($required) ? 'required' : '' }} multiple>
    <option value="">{{ $placeholder }}</option>
    @foreach ($options as $key => $value)
        <option value="{{ $key }}" {{ in_array($key, $selected) ? 'selected' : '' }}>{{ $value }}
        </option>
    @endforeach
</select>
@push('scripts')
    <script>
        $(document).ready(function() {
            $('#{{ $field }}').select2({
                width: '100%',
                theme: 'bootstrap4',
                placeholder: '{{ $placeholder }}',
                allowClear: true,
                closeOnSelect: true
            });
        });
    </script>
@endpush
