<div class="table-responsive">
    <table class="w-full">
        <thead class="bg-[#F7F8FA]/[0.8]">
            <tr>
                <th>Phân quyền</th>
                <th>Tên</th>
                <th>Trạng thái</th>
                <th class="">Thời gian thực thi</th>
            </tr>
        </thead>
        <tbody>
            @if (request()->userLogin()->hasAnyRole([ADMIN, MANAGER, KETOAN, OPS, CS]))
                <tr>
                    <td>SALE</td>
                    <td>{{ $item?->sale?->fullname ?? 'Chưa cập nhật' }}</td>
                    <td>{{ $item->actionsale ? $item->actionsale->status ?? 'Chưa cập nhật' : 'Chưa cập nhật' }}
                    </td>
                    <td>
                        <p class="{{ $item?->sale_success == 1 ? 'text-green-600' : '' }} mb-0">
                            {{ $item->actionsale ? \Carbon\Carbon::parse($item->actionsale->updated_at)->format('d-m-Y H:i:s') : '-' }}
                        </p>
                    </td>
                </tr>
            @endif
            @if (request()->userLogin()->hasAnyRole([ADMIN, MANAGER, KETOAN, OPS, SALE]))
                <tr>
                    <td>CS</td>
                    <td>{{ $item?->cs?->fullname ?? '-' }}</td>
                    <td>{{ $item->actioncs ? $item->actioncs->status ?? 'Chưa cập nhật' : '-' }}
                    </td>
                    <td>{{ $item->cs ? ($item->actioncs ? \Carbon\Carbon::parse($item->actioncs->updated_at)->format('d-m-Y H:i:s') : 'Chưa cập nhật') : '-' }}
                    </td>
                </tr>
            @endif
            @if (request()->userLogin()->hasAnyRole([ADMIN, MANAGER, OPS, SALE]))
                <tr>
                    <td>Kế toán</td>
                    <td>{{ $item?->ketoan?->fullname ?? '-' }}</td>
                    <td>{{ $item->actionketoan ? $item->actionketoan->status ?? 'Chưa cập nhật' : '-' }}
                    </td>
                    <td>{{ $item->ketoan ? ($item->actionketoan ? \Carbon\Carbon::parse($item->actionketoan->updated_at)->format('d-m-Y H:i:s') : 'Chưa cập nhật') : '-' }}
                    </td>
                </tr>
            @endif
            @if (request()->userLogin()->hasAnyRole([ADMIN, MANAGER, OPS, SALE]))
                <tr>
                    <td>OPS</td>
                    <td>{{ $item?->ops?->fullname ?? '-' }}</td>
                    <td>{{ $item->actionops ? $item->actionops->status ?? 'Chưa cập nhật' : '-' }}
                    </td>
                    <td>{{ $item->ops ? ($item->actionops ? \Carbon\Carbon::parse($item->actionops->updated_at)->format('d-m-Y H:i:s') : 'Chưa cập nhật') : '-' }}
                    </td>
                </tr>
            @endif
            @if (request()->userLogin()->hasAnyRole([ADMIN, SALE, KETOAN, OPS]))
                <tr>
                    <td>Manager</td>
                    <td>{{ $item?->manager?->fullname ?? '-' }}</td>
                    <td>{{ $item?->actionmanager?->status ?? 'Chưa cập nhật' }}</td>
                    <td>{{ $item?->actionmanager?->updated_at ? \Carbon\Carbon::parse($item->actionmanager->updated_at)->format('d-m-Y H:i:s') : '-' }}
                    </td>
                </tr>
            @endif
        </tbody>
    </table>
</div>
