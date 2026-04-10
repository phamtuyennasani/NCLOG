<script setup>
import AppLayout from '@/Layouts/AppLayout.vue'
import { Head, Link, router } from '@inertiajs/vue3'
import { ref, watch } from 'vue'
import Card from '@/Components/Card.vue'
import TextInput from '@/Components/TextInput.vue'
import SelectInput from '@/Components/SelectInput.vue'
import Badge from '@/Components/Badge.vue'

const props = defineProps({
  users: Object,
  filters: Object,
})

const search = ref(props.filters?.search || '')
const roleFilter = ref(props.filters?.role || '')

watch([search, roleFilter], () => {
  router.get(route('nhansu.index'), {
    search: search.value || undefined,
    role: roleFilter.value || undefined,
  }, { preserveState: true, replace: true })
}, { deep: true })

const roleOptions = [
  { value: 'admin', label: 'Quản trị' },
  { value: 'ketoan', label: 'Kế toán' },
  { value: 'sale', label: 'Sale' },
  { value: 'ops', label: 'OPS' },
  { value: 'cs', label: 'CSKH' },
  { value: 'shipper', label: 'Shipper' },
]

const roleBadge = (r) => ({
  admin: 'danger', ketoan: 'primary', sale: 'success',
  ops: 'warning', cs: 'info', shipper: 'gray',
})[r] || 'gray'

const roleLabel = (r) => roleOptions.find(o => o.value === r)?.label || r
</script>

<template>
  <Head title="Nhân sự" />

  <AppLayout page-title="Nhân sự">
    <div class="page-header">
      <div>
        <h1 class="page-title">Quản lý nhân sự</h1>
        <p class="page-subtitle">Danh sách nhân viên trong hệ thống</p>
      </div>
    </div>

    <Card>
      <div class="flex flex-wrap gap-3 mb-4">
        <div class="w-64">
          <TextInput v-model="search" placeholder="Tìm tên, email..." :label="''" />
        </div>
        <div class="w-48">
          <SelectInput v-model="roleFilter" :options="roleOptions" placeholder="Tất cả chức vụ" :label="''" />
        </div>
      </div>

      <table class="data-table">
        <thead>
          <tr>
            <th>Họ tên</th>
            <th>Username</th>
            <th>Email</th>
            <th>Chức vụ</th>
            <th>Trạng thái</th>
          </tr>
        </thead>
        <tbody>
          <tr v-if="users.data.length === 0">
            <td colspan="5" class="text-center text-gray-400 py-12">Chưa có nhân viên nào</td>
          </tr>
          <tr v-for="u in users.data" :key="u.id">
            <td class="font-medium text-gray-900">{{ u.fullname || '—' }}</td>
            <td class="text-gray-600">{{ u.username || '—' }}</td>
            <td class="text-gray-500">{{ u.email || '—' }}</td>
            <td><Badge :variant="roleBadge(u.role)">{{ roleLabel(u.role) }}</Badge></td>
            <td>
              <Badge :variant="u.status?.includes('hienthi') ? 'success' : 'gray'">
                {{ u.status?.includes('hienthi') ? 'Hoạt động' : 'Tắt' }}
              </Badge>
            </td>
          </tr>
        </tbody>
      </table>

      <div v-if="users.last_page > 1" class="flex items-center justify-end mt-4 pt-4 border-t border-gray-100">
        <div class="flex gap-1">
          <Link v-for="link in users.links" :key="link.label" :href="link.url || '#'"
            :class="['px-3 py-1.5 text-sm rounded-lg border', link.active ? 'bg-primary-600 text-white border-primary-600' : 'text-gray-600 hover:bg-gray-50', !link.url ? 'opacity-40 pointer-events-none' : '']"
            v-html="link.label"
          />
        </div>
      </div>
    </Card>
  </AppLayout>
</template>
