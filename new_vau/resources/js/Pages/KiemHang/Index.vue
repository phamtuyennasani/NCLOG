<script setup>
import AppLayout from '@/Layouts/AppLayout.vue'
import { Head, Link, router } from '@inertiajs/vue3'
import Card from '@/Components/Card.vue'

const props = defineProps({
  orders: Object,
  filters: Object,
})
</script>

<template>
  <Head title="Kiểm hàng" />

  <AppLayout page-title="Kiểm hàng">
    <div class="page-header">
      <div>
        <h1 class="page-title">Kiểm hàng</h1>
        <p class="page-subtitle">Danh sách đơn chờ kiểm hàng</p>
      </div>
    </div>

    <Card>
      <table class="data-table">
        <thead>
          <tr>
            <th>Mã vận đơn</th>
            <th>Người gửi</th>
            <th>Số kiện</th>
            <th>Sale</th>
            <th>Ngày tạo</th>
            <th class="text-right">Thao tác</th>
          </tr>
        </thead>
        <tbody>
          <tr v-if="orders.data.length === 0">
            <td colspan="6" class="text-center text-gray-400 py-12">Không có đơn nào chờ kiểm hàng</td>
          </tr>
          <tr v-for="order in orders.data" :key="order.id">
            <td>
              <Link :href="route('kiemhang.view', order.id)" class="font-semibold text-primary-600 hover:text-primary-800">
                {{ order.id_bill }}
              </Link>
            </td>
            <td class="text-gray-600">{{ order.info_sender?.fullname || '—' }}</td>
            <td class="text-gray-700">{{ order.packages?.length || 0 }} kiện</td>
            <td class="text-gray-500">{{ order.sale?.fullname || '—' }}</td>
            <td class="text-gray-500">{{ new Date(order.created_at).toLocaleDateString('vi-VN') }}</td>
            <td class="text-right">
              <Link :href="route('kiemhang.view', order.id)" class="btn btn-outline btn-sm">Kiểm tra</Link>
            </td>
          </tr>
        </tbody>
      </table>

      <div v-if="orders.last_page > 1" class="flex items-center justify-end mt-4 pt-4 border-t border-gray-100">
        <div class="flex gap-1">
          <Link v-for="link in orders.links" :key="link.label" :href="link.url || '#'"
            :class="['px-3 py-1.5 text-sm rounded-lg border', link.active ? 'bg-primary-600 text-white border-primary-600' : 'text-gray-600 hover:bg-gray-50', !link.url ? 'opacity-40 pointer-events-none' : '']"
            v-html="link.label"
          />
        </div>
      </div>
    </Card>
  </AppLayout>
</template>
