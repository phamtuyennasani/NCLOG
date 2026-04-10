<script setup>
import AppLayout from '@/Layouts/AppLayout.vue'
import { Head, router, Link } from '@inertiajs/vue3'
import { ref, watch } from 'vue'
import Card from '@/Components/Card.vue'
import Button from '@/Components/Button.vue'
import TextInput from '@/Components/TextInput.vue'
import SelectInput from '@/Components/SelectInput.vue'
import Badge from '@/Components/Badge.vue'

const props = defineProps({
  orders: Object,
  statuses: Array,
  filters: Object,
})

const search = ref(props.filters?.search || '')
const statusFilter = ref(props.filters?.status || '')

watch([search, statusFilter], () => {
  router.get(route('orders.index'), {
    search: search.value || undefined,
    status: statusFilter.value || undefined,
  }, { preserveState: true, replace: true })
}, { deep: true })

const statusColor = (s) => ({ 'moi': 'primary', 'cho': 'warning', 'dang': 'primary', 'dagiao': 'success', 'huy': 'danger', 'thanhtoan': 'success', 'chua': 'gray' })[s] || 'gray'
</script>

<template>
  <Head title="Đơn hàng" />

  <AppLayout page-title="Đơn hàng">
    <div class="page-header">
      <div>
        <h1 class="page-title">Đơn hàng</h1>
        <p class="page-subtitle">Quản lý danh sách đơn hàng vận chuyển</p>
      </div>
      <Link :href="route('orders.create')" class="btn btn-primary">
        <svg class="w-4 h-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="12" x2="12" y1="5" y2="19"/><line x1="5" x2="19" y1="12" y2="12"/></svg>
        Tạo đơn hàng
      </Link>
    </div>

    <Card>
      <!-- Filters -->
      <div class="flex flex-wrap gap-3 mb-4">
        <div class="w-64">
          <TextInput
            v-model="search"
            placeholder="Tìm mã vận đơn..."
            :label="''"
          />
        </div>
        <div class="w-48">
          <SelectInput
            v-model="statusFilter"
            :options="statuses.map(s => ({ value: s.id, label: s.namevi }))"
            placeholder="Tất cả trạng thái"
            :label="''"
          />
        </div>
      </div>

      <!-- Table -->
      <div class="overflow-x-auto">
        <table class="data-table">
          <thead>
            <tr>
              <th>Mã vận đơn</th>
              <th>Người gửi</th>
              <th>Người nhận</th>
              <th>Trạng thái</th>
              <th>Ngày tạo</th>
              <th>Sale</th>
              <th class="text-right">Thao tác</th>
            </tr>
          </thead>
          <tbody>
            <tr v-if="orders.data.length === 0">
              <td colspan="7" class="text-center text-gray-400 py-12">Chưa có đơn hàng nào</td>
            </tr>
            <tr v-for="order in orders.data" :key="order.id">
              <td>
                <Link :href="route('orders.view', order.id)" class="font-semibold text-primary-600 hover:text-primary-800">
                  {{ order.id_bill || '—' }}
                </Link>
              </td>
              <td class="text-gray-600">{{ order.info_sender?.fullname || '—' }}</td>
              <td class="text-gray-600">{{ order.info_receiver?.fullname || '—' }}</td>
              <td>
                <Badge :variant="statusColor(order.bill_status)">
                  {{ order.bill_status || 'Chưa xác định' }}
                </Badge>
              </td>
              <td class="text-gray-500">{{ new Date(order.created_at).toLocaleDateString('vi-VN') }}</td>
              <td class="text-gray-500">{{ order.sale?.fullname || '—' }}</td>
              <td class="text-right">
                <Link :href="route('orders.view', order.id)" class="btn btn-outline btn-sm">
                  Chi tiết
                </Link>
              </td>
            </tr>
          </tbody>
        </table>
      </div>

      <!-- Pagination -->
      <div v-if="orders.last_page > 1" class="flex items-center justify-between mt-4 pt-4 border-t border-gray-100">
        <p class="text-sm text-gray-500">
          Hiển thị {{ orders.from }}–{{ orders.to }} / {{ orders.total }} đơn hàng
        </p>
        <div class="flex gap-1">
          <Link
            v-for="link in orders.links" :key="link.label"
            :href="link.url || '#'"
            :class="['px-3 py-1.5 text-sm rounded-lg border', link.active ? 'bg-primary-600 text-white border-primary-600' : 'text-gray-600 hover:bg-gray-50', !link.url ? 'opacity-40 pointer-events-none' : '']"
            v-html="link.label"
          />
        </div>
      </div>
    </Card>
  </AppLayout>
</template>
