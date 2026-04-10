<script setup>
import AppLayout from '@/Layouts/AppLayout.vue'
import { Head } from '@inertiajs/vue3'
import Card from '@/Components/Card.vue'
import StatCard from '@/Components/StatCard.vue'

const props = defineProps({
  stats: Object,
})
</script>

<template>
  <Head title="Thống kê" />

  <AppLayout page-title="Thống kê">
    <div class="page-header">
      <div>
        <h1 class="page-title">Thống kê</h1>
        <p class="page-subtitle">Báo cáo tổng hợp hoạt động trong tháng</p>
      </div>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
      <StatCard label="Đơn hàng tháng này" :value="stats.donThangNay" icon="order" icon-bg="bg-blue-100 text-blue-600" />
      <StatCard label="Đơn hàng tháng trước" :value="stats.donThangTruoc" icon="order" icon-bg="bg-gray-100 text-gray-600" />
      <StatCard label="Tải hàng tháng này" :value="stats.taiHangThangNay" icon="truck" icon-bg="bg-orange-100 text-orange-600" />
      <StatCard label="Pickup tháng này" :value="stats.pickupThangNay" icon="box" icon-bg="bg-purple-100 text-purple-600" />
      <StatCard label="Khách hàng mới" :value="stats.khachHangMoi" icon="user" icon-bg="bg-green-100 text-green-600" />
      <StatCard label="Công nợ mới" :value="stats.congNoMoi" icon="cash" icon-bg="bg-red-100 text-red-600" />
    </div>
  </AppLayout>
</template>
