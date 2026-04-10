<script setup>
import AppLayout from '@/Layouts/AppLayout.vue'
import { Head, Link } from '@inertiajs/vue3'
import StatCard from '@/Components/StatCard.vue'
import Card from '@/Components/Card.vue'
import Badge from '@/Components/Badge.vue'
import { computed } from 'vue'

const props = defineProps({
  stats: Object,
  recentOrders: Array,
  recentPackages: Array,
})

const userName = computed(() => $page.props.auth?.user?.name || 'Admin')
const today = new Date().toLocaleDateString('vi-VN', {
  weekday: 'long', day: '2-digit', month: '2-digit', year: 'numeric'
})

const statusColor = (status) => {
  const map = {
    'moi': 'primary', 'cho': 'warning', 'dang': 'primary',
    'dagiao': 'success', 'huy': 'danger', 'thanhtoan': 'success',
  }
  return map[status] || 'gray'
}
</script>

<template>
  <Head title="Tổng quan" />

  <AppLayout page-title="Tổng quan">
    <!-- Welcome -->
    <div class="mb-6 flex items-center justify-between">
      <div>
        <h2 class="text-xl font-bold text-gray-900">Xin chào, {{ userName }}!</h2>
        <p class="text-sm text-gray-500 mt-0.5">Hôm nay là {{ today }}</p>
      </div>
      <div class="flex gap-2">
        <Link :href="route('orders.create')" class="btn btn-primary">
          <svg class="w-4 h-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="12" x2="12" y1="5" y2="19"/><line x1="5" x2="19" y1="12" y2="12"/></svg>
          Tạo đơn hàng
        </Link>
        <Link :href="route('packages.store')" method="post" as="button" class="btn btn-outline">
          Tạo tải hàng
        </Link>
      </div>
    </div>

    <!-- Stats -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
      <StatCard label="Tổng đơn hàng" :value="stats.tongDon" icon="order" icon-bg="bg-blue-100 text-blue-600" />
      <StatCard label="Đơn hôm nay" :value="stats.donMoi" icon="box" icon-bg="bg-green-100 text-green-600" />
      <StatCard label="Tổng tải hàng" :value="stats.tongTaiHang" icon="truck" icon-bg="bg-orange-100 text-orange-600" />
      <StatCard label="Tổng pickup" :value="stats.tongPickup" icon="box" icon-bg="bg-purple-100 text-purple-600" />
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
      <!-- Recent Orders -->
      <div class="lg:col-span-2">
        <Card title="Đơn hàng gần đây">
          <template #header-right>
            <Link :href="route('orders.index')" class="text-sm text-primary-600 hover:text-primary-700 font-medium">
              Xem tất cả →
            </Link>
          </template>

          <table class="data-table">
            <thead>
              <tr>
                <th>Mã vận đơn</th>
                <th>Trạng thái</th>
                <th>Ngày tạo</th>
                <th>Sale</th>
              </tr>
            </thead>
            <tbody>
              <tr v-if="recentOrders.length === 0">
                <td colspan="4" class="text-center text-gray-400 py-8">Chưa có đơn hàng nào</td>
              </tr>
              <tr v-for="order in recentOrders" :key="order.id">
                <td>
                  <Link :href="route('orders.view', order.id)" class="font-medium text-primary-600 hover:text-primary-800">
                    {{ order.id_bill }}
                  </Link>
                </td>
                <td>
                  <Badge :variant="statusColor(order.bill_status)">
                    {{ order.bill_status || 'Chưa xác định' }}
                  </Badge>
                </td>
                <td class="text-gray-500">{{ new Date(order.created_at).toLocaleDateString('vi-VN') }}</td>
                <td class="text-gray-500">{{ order.sale?.fullname || '—' }}</td>
              </tr>
            </tbody>
          </table>
        </Card>
      </div>

      <!-- Quick stats -->
      <div class="space-y-4">
        <Card title="Thống kê nhanh">
          <div class="space-y-3">
            <div class="flex items-center justify-between py-2 border-b border-gray-100">
              <span class="text-sm text-gray-600">Đơn trong tháng</span>
              <span class="font-semibold text-gray-900">{{ stats.donThang }}</span>
            </div>
            <div class="flex items-center justify-between py-2 border-b border-gray-100">
              <span class="text-sm text-gray-600">Tải hàng mới</span>
              <span class="font-semibold text-gray-900">{{ stats.taiHangMoi }}</span>
            </div>
            <div class="flex items-center justify-between py-2 border-b border-gray-100">
              <span class="text-sm text-gray-600">Pickup mới</span>
              <span class="font-semibold text-gray-900">{{ stats.pickupMoi }}</span>
            </div>
            <div class="flex items-center justify-between py-2 border-b border-gray-100">
              <span class="text-sm text-gray-600">Công nợ</span>
              <span class="font-semibold text-gray-900">{{ stats.tongCongNo }}</span>
            </div>
            <div class="flex items-center justify-between py-2">
              <span class="text-sm text-gray-600">Khách hàng</span>
              <span class="font-semibold text-gray-900">{{ stats.tongKhachHang }}</span>
            </div>
          </div>
        </Card>

        <!-- Quick actions -->
        <Card title="Thao tác nhanh">
          <div class="grid grid-cols-2 gap-2">
            <Link :href="route('orders.create')" class="btn btn-outline btn-sm justify-center">
              <svg class="w-4 h-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M16.5 9.4 7.55 4.24"/><path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"/></svg>
              Đơn hàng
            </Link>
            <Link :href="route('packages.index')" class="btn btn-outline btn-sm justify-center">
              <svg class="w-4 h-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect width="20" height="14" x="2" y="5" rx="2"/><line x1="2" x2="22" y1="10" y2="10"/></svg>
              Tải hàng
            </Link>
            <Link :href="route('pickup.index')" class="btn btn-outline btn-sm justify-center">
              <svg class="w-4 h-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect width="8" height="4" x="8" y="2" rx="1" ry="1"/><path d="M16 4h2a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2h2"/></svg>
              Lấy hàng
            </Link>
            <Link :href="route('congno.index')" class="btn btn-outline btn-sm justify-center">
              <svg class="w-4 h-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect width="20" height="14" x="2" y="5" rx="2"/><line x1="2" x2="22" y1="10" y2="10"/></svg>
              Công nợ
            </Link>
          </div>
        </Card>
      </div>
    </div>
  </AppLayout>
</template>
