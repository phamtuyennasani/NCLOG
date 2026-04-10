<div x-data="lockorder()">
    <button class="cus-btn flex items-center gap-x-[0.313rem]" @click="clockOrder()"
        :class="currentStatus == 1 ? '!border-[#008C25] !bg-[#008C25]' : '!border-[#FFF100] !bg-[#FFF100]'">
        <span class="flex h-[1.25rem] w-[1.25rem] items-center justify-center">
            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="18" viewBox="0 0 16 18" fill="none">
                <path
                    d="M3.8335 7.35733C4.22635 7.33333 4.71065 7.33333 5.3335 7.33333H10.6668C11.2897 7.33333 11.774 7.33333 12.1668 7.35733M3.8335 7.35733C3.34323 7.38725 2.9954 7.45458 2.69852 7.60583C2.22811 7.8455 1.84566 8.22792 1.60598 8.69833C1.3335 9.23317 1.3335 9.93317 1.3335 11.3333V12.5C1.3335 13.9002 1.3335 14.6002 1.60598 15.135C1.84566 15.6054 2.22811 15.9878 2.69852 16.2275C3.2333 16.5 3.93336 16.5 5.3335 16.5H10.6668C12.067 16.5 12.767 16.5 13.3018 16.2275C13.7722 15.9878 14.1547 15.6054 14.3943 15.135C14.6668 14.6002 14.6668 13.9002 14.6668 12.5V11.3333C14.6668 9.93317 14.6668 9.23317 14.3943 8.69833C14.1547 8.22792 13.7722 7.8455 13.3018 7.60583C13.0049 7.45458 12.6571 7.38725 12.1668 7.35733M3.8335 7.35733V5.66667C3.8335 3.36548 5.69898 1.5 8.00016 1.5C10.3013 1.5 12.1668 3.36548 12.1668 5.66667V7.35733"
                    :class="currentStatus == 1 ? 'stroke-white' : 'stroke-black'" stroke-width="2" stroke-linecap="round"
                    stroke-linejoin="round" />
            </svg>
        </span>
        <span x-text="currentStatus == 1 ? 'Mở khóa xử lí đơn này' : 'Khóa xử lí đơn này'"
            :class="currentStatus == 1 ? 'text-white' : 'text-black'"></span>
    </button>
</div>
<script>
    function lockorder() {
        return {
            idOrder: {{ $item->id }},
            currentStatus: {{ $item->lock_order }},
            clockOrder() {
                holdonCustomOpen();
                const data = fetch("{{ url('api.order', ['method' => 'lock-order']) }}", {
                    method: "POST",
                    headers: {
                        "Content-Type": "application/json",
                    },
                    body: JSON.stringify({
                        id: this.idOrder,
                    })
                }).then(res => res.json()).then(data => {
                    if (data.status) {
                        location.reload();
                    } else {
                        holdonClose();
                    }
                });
            },
        }
    }
</script>
