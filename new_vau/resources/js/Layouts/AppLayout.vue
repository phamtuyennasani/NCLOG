<script setup>
import { ref, computed } from 'vue'
import { Link } from '@inertiajs/vue3'

const props = defineProps({
  pageTitle: String,
  pageBreadcrumb: Array,
})

const showingMobileSidebar = ref(false)
const showUserDropdown = ref(false)

const navigation = [
  {
    label: 'Dashboard',
    items: [
      { label: 'Tổng quan', href: route('dashboard'), icon: 'home', active: route().current('dashboard') },
    ],
  },
  {
    label: 'Quản lý',
    items: [
      { label: 'Đơn hàng', href: route('orders.index'), icon: 'package', active: route().current('orders.*') },
      { label: 'Tải hàng', href: route('packages.index'), icon: 'truck', active: route().current('packages.*') },
      { label: 'Lấy hàng', href: route('pickup.index'), icon: 'clipboard-list', active: route().current('pickup.*') },
    ],
  },
  {
    label: 'Tài chính',
    items: [
      { label: 'Công nợ', href: route('congno.index'), icon: 'cash', active: route().current('congno.*') },
      { label: 'Công nợ Đại lý', href: route('congno.daily.index'), icon: 'users', active: route().current('congno.daily.*') },
    ],
  },
  {
    label: 'Nghiệp vụ',
    items: [
      { label: 'Kiểm hàng', href: route('kiemhang.index'), icon: 'check-circle', active: route().current('kiemhang.*') },
      { label: 'Thống kê', href: route('thongke.index'), icon: 'chart', active: route().current('thongke.*') },
    ],
  },
  {
    label: 'Hệ thống',
    items: [
      { label: 'Khách hàng', href: route('customers.index'), icon: 'user-group', active: route().current('customers.*') },
      { label: 'Nhân sự', href: route('nhansu.index'), icon: 'user', active: route().current('nhansu.*') },
      { label: 'Cấu hình', href: route('settings.index'), icon: 'cog', active: route().current('settings.*') },
    ],
  },
]

const icons = {
  home: `<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="m3 9 9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/><polyline points="9 22 9 12 15 12 15 22"/></svg>`,
  package: `<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M16.5 9.4 7.55 4.24"/><path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"/><polyline points="3.29 7 12 12 20.71 7"/><line x1="12" x2="12" y1="22" y2="12"/></svg>`,
  truck: `<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M14 18V6a2 2 0 0 0-2-2H4a2 2 0 0 0-2 2v11a1 1 0 0 0 1 1h2"/><path d="M15 18H9"/><path d="M19 18h2a1 1 0 0 0 1-1v-3.65a1 1 0 0 0-.22-.624l-3.48-4.35A1 1 0 0 0 17.52 8H14"/><circle cx="17" cy="18" r="2"/><circle cx="7" cy="18" r="2"/></svg>`,
  'clipboard-list': `<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><rect width="8" height="4" x="8" y="2" rx="1" ry="1"/><path d="M16 4h2a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2h2"/><path d="M12 11h4"/><path d="M12 16h4"/><path d="M8 11h.01"/><path d="M8 16h.01"/></svg>`,
  cash: `<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><rect width="20" height="14" x="2" y="5" rx="2"/><line x1="2" x2="22" y1="10" y2="10"/></svg>`,
  users: `<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>`,
  'check-circle': `<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>`,
  chart: `<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><line x1="12" x2="12" y1="20" y2="10"/><line x1="18" x2="18" y1="20" y2="4"/><line x1="6" x2="6" y1="20" y2="16"/></svg>`,
  'user-group': `<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>`,
  user: `<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M19 21v-2a4 4 0 0 0-4-4H9a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>`,
  cog: `<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M12 20a8 8 0 1 0 0-16 8 8 0 0 0 0 16Z"/><path d="M12 14a2 2 0 1 0 0-4 2 2 0 0 0 0 4Z"/><path d="M12 2v2"/><path d="M12 20v2"/><path d="m4.93 4.93 1.41 1.41"/><path d="m17.66 17.66 1.41 1.41"/><path d="M2 12h2"/><path d="M20 12h2"/><path d="m6.34 17.66-1.41 1.41"/><path d="m19.07 4.93-1.41 1.41"/></svg>`,
}

const appName = computed(() => $page.props.app?.name || 'VauPost')
const userName = computed(() => $page.props.auth?.user?.name || 'Admin')
const userRole = computed(() => $page.props.auth?.user?.role_label || 'Quản trị')
const userAvatar = computed(() => $page.props.auth?.user?.avatar || null)
</script>

<template>
  <div class="min-h-screen bg-gray-50 flex">

    <!-- Mobile overlay -->
    <div v-if="showingMobileSidebar" class="nav-mobile-overlay" @click="showingMobileSidebar = false" />

    <!-- Sidebar -->
    <aside
      :class="[
        'fixed inset-y-0 left-0 z-50 w-64 bg-white border-r border-gray-200 flex flex-col',
        'transform transition-transform duration-300 lg:translate-x-0 lg:static lg:z-auto',
        showingMobileSidebar ? 'translate-x-0' : '-translate-x-full'
      ]"
    >
      <!-- Logo -->
      <div class="h-16 flex items-center px-5 border-b border-gray-100 shrink-0">
        <div class="flex items-center gap-3">
          <div class="w-8 h-8 bg-primary-600 rounded-lg flex items-center justify-center">
            <span class="text-white font-bold text-sm">V</span>
          </div>
          <div>
            <div class="font-bold text-gray-900 text-sm leading-tight">{{ appName }}</div>
            <div class="text-xs text-gray-400">Quản lý vận đơn</div>
          </div>
        </div>
      </div>

      <!-- Navigation -->
      <nav class="flex-1 overflow-y-auto px-3 py-4 space-y-5">
        <div v-for="section in navigation" :key="section.label">
          <div class="px-3 mb-1.5 text-xs font-semibold text-gray-400 uppercase tracking-wider">
            {{ section.label }}
          </div>
          <div class="space-y-0.5">
            <Link
              v-for="item in section.items"
              :key="item.label"
              :href="item.href"
              :class="['sidebar-item', item.active ? 'active' : '']"
              @click="showingMobileSidebar = false"
            >
              <span v-html="icons[item.icon]" class="w-5 h-5 shrink-0" />
              <span>{{ item.label }}</span>
            </Link>
          </div>
        </div>
      </nav>

      <!-- User -->
      <div class="px-3 pb-4 shrink-0 border-t border-gray-100 pt-3">
        <div class="flex items-center gap-3 px-3 py-2">
          <div class="w-8 h-8 rounded-full bg-primary-100 flex items-center justify-center shrink-0">
            <span class="text-primary-700 font-semibold text-sm">{{ userName.charAt(0).toUpperCase() }}</span>
          </div>
          <div class="flex-1 min-w-0">
            <div class="text-sm font-medium text-gray-900 truncate">{{ userName }}</div>
            <div class="text-xs text-gray-400">{{ userRole }}</div>
          </div>
        </div>
      </div>
    </aside>

    <!-- Main -->
    <div class="flex-1 flex flex-col min-w-0">
      <!-- Top bar -->
      <header class="h-16 bg-white border-b border-gray-200 flex items-center justify-between px-4 lg:px-6 shrink-0 sticky top-0 z-30">
        <div class="flex items-center gap-4">
          <button
            class="lg:hidden p-2 rounded-lg text-gray-500 hover:bg-gray-100"
            @click="showingMobileSidebar = !showingMobileSidebar"
          >
            <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><line x1="4" x2="20" y1="12" y2="12"/><line x1="4" x2="20" y1="6" y2="6"/><line x1="4" x2="20" y1="18" y2="18"/></svg>
          </button>
          <div>
            <h1 class="text-base font-semibold text-gray-900 leading-tight">{{ pageTitle || 'VauPost' }}</h1>
          </div>
        </div>
        <div class="flex items-center gap-2">
          <button class="p-2 rounded-lg text-gray-400 hover:bg-gray-100 hover:text-gray-600">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M6 8a6 6 0 0 1 12 0c0 7 3 9 3 9H3s3-2 3-9"/><path d="M10.3 21a1.94 1.94 0 0 0 3.4 0"/></svg>
          </button>

          <!-- User dropdown -->
          <div class="relative">
            <button
              class="flex items-center gap-2 p-1.5 rounded-lg hover:bg-gray-100 transition-colors"
              @click="showUserDropdown = !showUserDropdown"
            >
              <div class="w-8 h-8 rounded-full bg-primary-100 flex items-center justify-center">
                <span class="text-primary-700 font-semibold text-sm">{{ userName.charAt(0).toUpperCase() }}</span>
              </div>
            </button>
            <div v-if="showUserDropdown" class="dropdown-menu" @click.stop>
              <div class="px-4 py-3 border-b border-gray-100">
                <div class="text-sm font-medium text-gray-900">{{ userName }}</div>
                <div class="text-xs text-gray-500">{{ $page.props.auth?.user?.email }}</div>
              </div>
              <Link :href="route('profile.edit')" class="dropdown-item">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M19 21v-2a4 4 0 0 0-4-4H9a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
                Hồ sơ cá nhân
              </Link>
              <Link :href="route('logout')" method="post" as="button" class="dropdown-item w-full text-red-600 hover:bg-red-50">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" x2="9" y1="12" y2="12"/></svg>
                Đăng xuất
              </Link>
            </div>
          </div>
        </div>
      </header>

      <!-- Click outside to close dropdown -->
      <div v-if="showUserDropdown" class="fixed inset-0 z-40" @click="showUserDropdown = false" />

      <!-- Page content -->
      <main class="flex-1 p-4 lg:p-6 overflow-auto">
        <slot />
      </main>
    </div>
  </div>
</template>
