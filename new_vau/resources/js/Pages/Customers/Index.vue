<script setup>
import AppLayout from '@/Layouts/AppLayout.vue'
import { Head, Link, router } from '@inertiajs/vue3'
import { ref, watch } from 'vue'
import Card from '@/Components/Card.vue'
import TextInput from '@/Components/TextInput.vue'
import Badge from '@/Components/Badge.vue'

const props = defineProps({
  members: Object,
  sales: Array,
  filters: Object,
})

const search = ref(props.filters?.search || '')

watch(search, (val) => {
  router.get(route('customers.index'), { search: val || undefined }, { preserveState: true, replace: true })
})
</script>

<template>
  <Head title="Khách hàng" />

  <AppLayout page-title="Khách hàng">
    <div class="page-header">
      <div>
        <h1 class="page-title">Quản lý khách hàng</h1>
        <p class="page-subtitle">Danh sách khách hàng và cộng tác viên</p>
      </div>
    </div>

    <Card>
      <div class="mb-4 w-64">
        <TextInput v-model="search" placeholder="Tìm tên, SĐT..." :label="''" />
      </div>

      <table class="data-table">
        <thead>
          <tr>
            <th>Mã KH</th>
            <th>Họ tên</th>
            <th>Điện thoại</th>
            <th>Email</th>
            <th>Sale</th>
            <th>Trạng thái</th>
          </tr>
        </thead>
        <tbody>
          <tr v-if="members.data.length === 0">
            <td colspan="6" class="text-center text-gray-400 py-12">Chưa có khách hàng nào</td>
          </tr>
          <tr v-for="m in members.data" :key="m.id">
            <td class="font-medium text-gray-700">{{ m.code || '—' }}</td>
            <td class="text-gray-900 font-medium">{{ m.fullname || '—' }}</td>
            <td class="text-gray-600">{{ m.phone || '—' }}</td>
            <td class="text-gray-500">{{ m.email || '—' }}</td>
            <td class="text-gray-500">{{ m.sale?.fullname || '—' }}</td>
            <td>
              <Badge :variant="m.status === 'hienthi' ? 'success' : 'gray'">
                {{ m.status === 'hienthi' ? 'Hoạt động' : 'Tắt' }}
              </Badge>
            </td>
          </tr>
        </tbody>
      </table>

      <div v-if="members.last_page > 1" class="flex items-center justify-between mt-4 pt-4 border-t border-gray-100">
        <p class="text-sm text-gray-500">Hiển thị {{ members.from }}–{{ members.to }} / {{ members.total }}</p>
        <div class="flex gap-1">
          <Link v-for="link in members.links" :key="link.label" :href="link.url || '#'"
            :class="['px-3 py-1.5 text-sm rounded-lg border', link.active ? 'bg-primary-600 text-white border-primary-600' : 'text-gray-600 hover:bg-gray-50', !link.url ? 'opacity-40 pointer-events-none' : '']"
            v-html="link.label"
          />
        </div>
      </div>
    </Card>
  </AppLayout>
</template>
