<p class="text-note-order !mb-[0.313rem] text-right text-[1rem] font-bold text-[var(--color)]" style="--color:#{{ $item->status->options2['color'] }}">
    {{ $item->status->options2['label'] }}</p>
@if (request()->userLogin()->hasAnyRole([ADMIN, OPS, CS]) && $item->packages_thucte->isEmpty())
    <p class="text-alert !mb-[0.313rem] mb-0 text-right italic">Đơn hàng chưa có cân nặng thực tế</p>
@endif
