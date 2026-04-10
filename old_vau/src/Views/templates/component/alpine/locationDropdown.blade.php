<div x-cloak x-data="locationDropdownSearch(`{{ $key }}`)" x-on:keydown="handleKeydownOnOptions($event)" x-on:keydown.esc.window="isOpen = false, openedWithKeyboard = false">
    <div class="dropdownSearch">
        <button type="button" class="dropdown_trigger" role="combobox" x-on:click="isOpen = ! isOpen" x-on:keydown.down.prevent="openedWithKeyboard = true" x-on:keydown.enter.prevent="openedWithKeyboard = true" x-on:keydown.space.prevent="openedWithKeyboard = true" x-bind:aria-expanded="isOpen || openedWithKeyboard">
            <span class="selected_text" x-text="selectedOption ? selectedOption[option_NAME] : 'Chọn {{ $mainLabel }}'"></span>
            <i class="fa-regular fa-chevron-down"></i>
        </button>

        <input class="form-control" id="{{ $key }}_value" name="dataOrder[{{ $key }}]" x-ref="hiddenValue_{{ $idKey }}" x-show="false" required />
        <input class="form-control" id="{{ $key }}_text" name="dataOrder[{{ $key }}_text]" x-ref="hiddenName_{{ $nameKey }}" x-show="false" required />

        <div class="dropdown_menu dropdown_menu_{{ $key }}" x-show="isOpen || openedWithKeyboard" x-on:click.outside="isOpen = false, openedWithKeyboard = false" x-on:keydown.down.prevent="$focus.wrap().next()" x-on:keydown.up.prevent="$focus.wrap().previous()">
            <div class="dropdown_searchbar">
                <svg class="text-icon-secondary mr-2 h-6 w-6 shrink-0 grow-0" viewBox="0 0 25 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path
                        d="M10.9414 1.93125C5.98269 1.93125 1.94336 5.97057 1.94336 10.9293C1.94336 15.888 5.98269 19.9352 10.9414 19.9352C13.0594 19.9352 15.0074 19.193 16.5469 17.9606L20.2949 21.7066C20.4841 21.888 20.7367 21.988 20.9987 21.9853C21.2607 21.9826 21.5112 21.8775 21.6966 21.6923C21.882 21.5072 21.9875 21.2569 21.9906 20.9949C21.9936 20.7329 21.8939 20.4801 21.7129 20.2907L17.9648 16.5427C19.1983 15.0008 19.9414 13.0498 19.9414 10.9293C19.9414 5.97057 15.9001 1.93125 10.9414 1.93125ZM10.9414 3.93128C14.8192 3.93128 17.9395 7.05148 17.9395 10.9293C17.9395 14.8071 14.8192 17.9352 10.9414 17.9352C7.06357 17.9352 3.94336 14.8071 3.94336 10.9293C3.94336 7.05148 7.06357 3.93128 10.9414 3.93128Z"
                        fill="currentColor"></path>
                </svg>
                <input type="text" class="form-control" novalidate name="searchField" x-ref="searchField" x-on:input="getFilteredOptions($el.value)" placeholder="Nhập tìm {{ $mainLabel }}" />
            </div>

            <ul class="dropdown_ul">
                <li class="small text-muted px-3 py-2" x-ref="noResultsMessage" x-show="!options.length">Chưa có thông tin</li>
                <template x-for="(item, index) in options" x-bind:key="item[option_ID]">
                    <li x-on:click="setSelectedOption(item)" x-on:keydown.enter="setSelectedOption(item)" x-bind:id="'option-' + index">
                        <span x-bind:class="selectedOption == item ? 'fw-bold' : null" x-text="item[option_NAME]"></span>
                        <i class="fa-regular fa-check" x-show="selectedOption == item"></i>
                    </li>
                </template>
            </ul>
        </div>
    </div>
</div>

<script type="text/javascript">
    window['dropdown_data'] ??= {};
    window['dropdown_data']['{{ $key }}'] = {
        'allOptionsIn': {!! json_encode($allOptionsIn) !!},
        'idKey': '{{ $idKey }}',
        'nameKey': '{{ $nameKey }}',
    }
</script>
