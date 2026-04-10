<script setup>
import AppLayout from '@/Layouts/AppLayout.vue'
import { Head, Link } from '@inertiajs/vue3'
import Card from '@/Components/Card.vue'
import Badge from '@/Components/Badge.vue'

const props = defineProps({
  order: Object,
})

const statusColor = (s) => ({ 'moi': 'primary', 'cho': 'warning', 'dang': 'primary', 'dagiao': 'success', 'huy': 'danger' })[s] || 'gray'
</script>

<template>
  <Head title="Chi tiết đơn hàng" />

  <AppLayout page-title="Chi tiết đơn hàng">
    <div class="page-header">
      <div>
        <Link :href="route('orders.index')" class="text-sm text-gray-500 hover:text-primary-600 mb-1 inline-flex items-center gap-1">
          <svg class="w-4 h-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="15 18 9 12 15 6"/></svg>
          Quay lại danh sách
        </Link>
        <div class="flex items-center gap-3">
          <h1 class="page-title">{{ order.id_bill }}</h1>
          <Badge :variant="statusColor(order.bill_status)">{{ order.bill_status }}</Badge>
        </div>
      </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
      <!-- Main info -->
      <div class="lg:col-span-2 space-y-6">
        <!-- Thông tin đơn hàng -->
        <Card title="Thông tin đơn hàng">
          <div class="grid grid-cols-2 gap-4">
            <div>
              <div class="text-xs text-gray-400 uppercase tracking-wide">Mã vận đơn</div>
              <div class="font-semibold text-gray-900">{{ order.id_bill || '—' }}</div>
            </div>
            <div>
              <div class="text-xs text-gray-400 uppercase tracking-wide">Ngày tạo</div>
              <div class="text-gray-700">{{ new Date(order.created_at).toLocaleDateString('vi-VN', { hour: '2-digit', minute: '2-digit' }) }}</div>
            </div>
            <div>
              <div class="text-xs text-gray-400 uppercase tracking-wide">Sale phụ trách</div>
              <div class="text-gray-700">{{ order.sale?.fullname || '—' }}</div>
            </div>
            <div>
              <div class="text-xs text-gray-400 uppercase tracking-wide">Cộng tác viên</div>
              <div class="text-gray-700">{{ order.ctv?.fullname || '—' }}</div>
            </div>
          </div>
        </Card>

        <!-- Người gửi / nhận -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
          <Card title="Người gửi">
            <div class="space-y-2">
              <div class="text-xs text-gray-400">Họ tên</div>
              <div class="font-medium">{{ order.info_sender?.fullname || '—' }}</div>
              <div class="text-xs text-gray-400">Điện thoại</div>
              <div>{{ order.info_sender?.phone || '—' }}</div>
              <div class="text-xs text-gray-400">Địa chỉ</div>
              <div>{{ order.info_sender?.address || '—' }}</div>
            </div>
          </Card>
          <Card title="Người nhận">
            <div class="space-y-2">
              <div class="text-xs text-gray-400">Họ tên</div>
              <div class="font-medium">{{ order.info_receiver?.fullname || '—' }}</div>
              <div class="text-xs text-gray-400">Điện thoại</div>
              <div>{{ order.info_receiver?.phone || '—' }}</div>
              <div class="text-xs text-gray-400">Địa chỉ</div>
              <div>{{ order.info_receiver?.address || '—' }}</div>
            </div>
          </Card>
        </div>

        <!-- Kiện hàng -->
        <Card title="Kiện hàng">
          <div v-if="order.packages?.length || order.packages_thucte?.length" class="space-y-2">
            <table class="data-table">
              <thead>
                <tr>
                  <th>Mã kiện</th>
                  <th>Tên</th>
                  <th class="text-right">KL thực (kg)</th>
                  <th class="text-right">KL quy đổi (kg)</th>
                </tr>
              </thead>
              <tbody>
                <tr v-for="pkg in (order.packages_thucte?.length ? order.packages_thucte : order.packages)" :key="pkg.id">
                  <td class="font-medium">{{ pkg.code || '—' }}</td>
                  <td>{{ pkg.name || '—' }}</td>
                  <td class="text-right">{{ (pkg.c_weight || 0).toFixed(2) }}</td>
                  <td class="text-right">{{ (pkg.v_weight || 0).toFixed(2) }}</td>
                </tr>
              </tbody>
            </table>
          </div>
          <p v-else class="text-gray-400 text-sm text-center py-4">Chưa có kiện hàng nào</p>
        </Card>

        <!-- Lịch sử -->
        <Card title="Lịch sử đơn hàng">
          <div v-if="order.history?.length" class="space-y-3">
            <div v-for="h in order.history.slice(0, 10)" :key="h.id" class="flex items-start gap-3 text-sm">
              <div class="w-2 h-2 rounded-full bg-primary-400 mt-1.5 shrink-0"></div>
              <div class="flex-1">
                <div class="text-gray-900">{{ h.content }}</div>
                <div class="text-gray-400 text-xs">{{ h.user }} · {{ new Date(h.thoigian).toLocaleString('vi-VN') }}</div>
              </div>
            </div>
          </div>
          <p v-else class="text-gray-400 text-sm text-center py-4">Chưa có lịch sử</p>
        </Card>
      </div>

      <!-- Sidebar info -->
      <div class="space-y-6">
        <Card title="Trạng thái">
          <div class="space-y-3">
            <div>
              <div class="text-xs text-gray-400">Đơn hàng</div>
              <Badge :variant="statusColor(order.bill_status)">{{ order.bill_status }}</Badge>
            </div>
            <div>
              <div class="text-xs text-gray-400">Pickup</div>
              <Badge :variant="statusColor(order.pickup_status)">{{ order.pickup_status }}</Badge>
            </div>
            <div>
              <div class="text-xs text-gray-400">Thanh toán</div>
              <Badge :variant="statusColor(order.payment_status)">{{ order.payment_status }}</Badge>
            </div>
          </div>
        </Card>

        <Card title="OPS">
          <div class="space-y-2">
            <div class="text-xs text-gray-400">OPS</div>
            <div class="text-gray-900">{{ order.ops?.fullname || '—' }}</div>
            <div class="text-xs text-gray-400">CSKH</div>
            <div class="text-gray-900">{{ order.cs?.fullname || '—' }}</div>
            <div class="text-xs text-gray-400">Kế toán</div>
            <div class="text-gray-900">{{ order.ketoan?.fullname || '—' }}</div>
          </div>
        </Card>

        <Card title="Ghi chú">
          <div v-if="order.notes?.length" class="space-y-2">
            <div v-for="note in order.notes" :key="note.id" class="text-sm text-gray-700 border-l-2 border-primary-200 pl-3">
              {{ note.note }}
            </div>
          </div>
          <p v-else class="text-gray-400 text-sm">Chưa có ghi chú</p>
        </Card>
      </div>
    </div>
  </AppLayout>
</template>
