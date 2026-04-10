<script setup>
import AppLayout from '@/Layouts/AppLayout.vue'
import { Head, Link } from '@inertiajs/vue3'
import Card from '@/Components/Card.vue'

const props = defineProps({ pickup: Object })
</script>

<template>
  <Head title="Chi tiết lấy hàng" />
  <AppLayout page-title="Chi tiết lấy hàng">
    <div class="page-header">
      <div>
        <Link :href="route('pickup.index')" class="text-sm text-gray-500 hover:text-primary-600 mb-1 inline-flex items-center gap-1">
          <svg class="w-4 h-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="15 18 9 12 15 6"/></svg>
          Quay lại
        </Link>
        <h1 class="page-title">{{ props.pickup?.code }}</h1>
      </div>
    </div>
    <Card>
      <div class="text-center text-gray-400 py-8">Chi tiết lấy hàng đang được xây dựng</div>
    </Card>
  </AppLayout>
</template>
