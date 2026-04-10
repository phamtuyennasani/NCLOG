<script setup>
import AppLayout from '@/Layouts/AppLayout.vue'
import { Head, Link, useForm, router } from '@inertiajs/vue3'
import { ref } from 'vue'
import Card from '@/Components/Card.vue'
import Button from '@/Components/Button.vue'
import TextInput from '@/Components/TextInput.vue'
import SelectInput from '@/Components/SelectInput.vue'

const props = defineProps({
  dichvus: Array,
  provinces: Array,
  members: Array,
})

const form = useForm({
  id_customer: '',
  info_sender: {
    fullname: '',
    phone: '',
    address: '',
    province_id: '',
    ward_id: '',
  },
  info_receiver: {
    fullname: '',
    phone: '',
    address: '',
    province_id: '',
    ward_id: '',
  },
  dichvu: {
    id_dichvu: '',
    id_chinhanh_nhanhang: '',
    loaibuugui: '',
  },
})

const submitting = ref(false)

const submit = () => {
  submitting.value = true
  form.post(route('orders.store'), {
    onFinish: () => { submitting.value = false },
    onError: () => { submitting.value = false },
  })
}
</script>

<template>
  <Head title="Tạo đơn hàng" />

  <AppLayout page-title="Tạo đơn hàng">
    <div class="page-header">
      <div>
        <Link :href="route('orders.index')" class="text-sm text-gray-500 hover:text-primary-600 mb-1 inline-flex items-center gap-1">
          <svg class="w-4 h-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="15 18 9 12 15 6"/></svg>
          Quay lại danh sách
        </Link>
        <h1 class="page-title">Tạo đơn hàng mới</h1>
      </div>
    </div>

    <form @submit.prevent="submit">
      <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Người gửi -->
        <Card title="Thông tin người gửi">
          <div class="space-y-4">
            <SelectInput
              label="Khách hàng"
              v-model="form.id_customer"
              :options="members.map(m => ({ value: m.uuid, label: `${m.fullname} - ${m.phone}` }))"
              placeholder="-- Chọn khách hàng --"
            />
            <TextInput label="Họ tên" v-model="form.info_sender.fullname" required placeholder="Họ tên người gửi" />
            <TextInput label="Điện thoại" v-model="form.info_sender.phone" type="tel" required placeholder="0xxx xxx xxx" />
            <TextInput label="Địa chỉ" v-model="form.info_sender.address" placeholder="Số nhà, đường..." />
            <SelectInput
              label="Tỉnh/Thành"
              v-model="form.info_sender.province_id"
              :options="provinces.map(p => ({ value: p.id, label: p.name }))"
              placeholder="-- Tỉnh/Thành --"
            />
          </div>
        </Card>

        <!-- Người nhận -->
        <Card title="Thông tin người nhận">
          <div class="space-y-4">
            <TextInput label="Họ tên" v-model="form.info_receiver.fullname" required placeholder="Họ tên người nhận" />
            <TextInput label="Điện thoại" v-model="form.info_receiver.phone" type="tel" required placeholder="0xxx xxx xxx" />
            <TextInput label="Địa chỉ" v-model="form.info_receiver.address" placeholder="Số nhà, đường..." />
            <SelectInput
              label="Tỉnh/Thành"
              v-model="form.info_receiver.province_id"
              :options="provinces.map(p => ({ value: p.id, label: p.name }))"
              placeholder="-- Tỉnh/Thành --"
            />
          </div>
        </Card>

        <!-- Dịch vụ -->
        <Card title="Dịch vụ">
          <div class="space-y-4">
            <SelectInput
              label="Loại dịch vụ"
              v-model="form.dichvu.id_dichvu"
              :options="dichvus.map(d => ({ value: d.id, label: d.namevi }))"
              placeholder="-- Chọn dịch vụ --"
              required
            />
          </div>
        </Card>
      </div>

      <!-- Submit -->
      <div class="mt-6 flex items-center justify-end gap-3">
        <Link :href="route('orders.index')" class="btn btn-outline">Hủy</Link>
        <Button type="submit" :loading="submitting" variant="primary">
          <svg class="w-4 h-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M16.5 9.4 7.55 4.24"/><path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"/></svg>
          Tạo đơn hàng
        </Button>
      </div>
    </form>
  </AppLayout>
</template>
