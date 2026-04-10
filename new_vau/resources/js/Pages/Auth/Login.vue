<script setup>
import GuestLayout from '@/Layouts/GuestLayout.vue'
import { Head, useForm } from '@inertiajs/vue3'
import { ref } from 'vue'

const form = useForm({
    username: '',
    password: '',
    remember: false,
})

const showPassword = ref(false)
const togglePassword = () => { showPassword.value = !showPassword.value }

const submit = () => {
    form.post(route('login'), {
        onFinish: () => form.reset('password'),
    })
}
</script>

<template>
    <GuestLayout>
        <Head title="Đăng nhập" />

        <!-- Status message -->
        <div v-if="status" class="mb-5 px-4 py-3 rounded-lg bg-emerald-500/10 border border-emerald-500/20 text-emerald-400 text-sm">
            {{ status }}
        </div>

        <!-- Header -->
        <div class="mb-8">
            <h2 class="text-2xl font-bold text-white">Đăng nhập</h2>
            <p class="text-slate-400 text-sm mt-1">Nhập thông tin tài khoản để truy cập</p>
        </div>

        <!-- Form -->
        <form @submit.prevent="submit" class="space-y-5">

            <!-- Username -->
            <div class="space-y-1.5">
                <label for="username" class="block text-sm font-medium text-slate-300">
                    Tên đăng nhập
                </label>
                <div class="relative">
                    <div class="absolute inset-y-0 left-3.5 flex items-center pointer-events-none z-10">
                        <svg class="w-4 h-4 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                        </svg>
                    </div>
                    <input
                        id="username"
                        v-model="form.username"
                        type="text"
                        placeholder="Nhập tên đăng nhập"
                        autocomplete="username"
                        autofocus
                        class="w-full h-11 pl-10 pr-4 rounded-lg text-sm text-white placeholder-slate-500 bg-slate-900/70 border transition-colors focus:outline-none focus:ring-1"
                        :class="form.errors.username
                            ? 'border-red-500 bg-red-500/5 focus:border-red-500 focus:ring-red-500'
                            : 'border-slate-700/70 focus:border-indigo-500 focus:ring-indigo-500'"
                    />
                </div>
                <p v-if="form.errors.username" class="text-red-400 text-xs flex items-center gap-1">
                    <svg class="w-3 h-3 shrink-0" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
                    </svg>
                    {{ form.errors.username }}
                </p>
            </div>

            <!-- Password -->
            <div class="space-y-1.5">
                <label for="password" class="block text-sm font-medium text-slate-300">
                    Mật khẩu
                </label>
                <div class="relative">
                    <div class="absolute inset-y-0 left-3.5 flex items-center pointer-events-none z-10">
                        <svg class="w-4 h-4 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                        </svg>
                    </div>
                    <input
                        id="password"
                        v-model="form.password"
                        :type="showPassword ? 'text' : 'password'"
                        placeholder="Nhập mật khẩu"
                        autocomplete="current-password"
                        class="w-full h-11 pl-10 pr-11 rounded-lg text-sm text-white placeholder-slate-500 bg-slate-900/70 border transition-colors focus:outline-none focus:ring-1"
                        :class="form.errors.password
                            ? 'border-red-500 bg-red-500/5 focus:border-red-500 focus:ring-red-500'
                            : 'border-slate-700/70 focus:border-indigo-500 focus:ring-indigo-500'"
                    />
                    <button
                        type="button"
                        @click="togglePassword"
                        class="absolute inset-y-0 right-0 flex items-center px-3.5 text-slate-500 hover:text-slate-300 transition-colors"
                    >
                        <!-- Eye open -->
                        <svg v-if="!showPassword" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                        </svg>
                        <!-- Eye slash -->
                        <svg v-else class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.542-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.542 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21"/>
                        </svg>
                    </button>
                </div>
                <p v-if="form.errors.password" class="text-red-400 text-xs flex items-center gap-1">
                    <svg class="w-3 h-3 shrink-0" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
                    </svg>
                    {{ form.errors.password }}
                </p>
            </div>

            <!-- Remember & forgot -->
            <div class="flex items-center justify-between">
                <label class="flex items-center gap-2.5 cursor-pointer select-none">
                    <!-- <div class="relative">
                        <input
                            v-model="form.remember"
                            type="checkbox"
                            class="peer w-4 h-4 rounded-sm bg-slate-900/70 border border-slate-700/70 appearance-none cursor-pointer checked:bg-indigo-500 checked:border-indigo-500 focus:outline-none focus:ring-1 focus:ring-indigo-500 focus:ring-offset-0 transition-colors"
                        />
                        <svg class="absolute inset-0 m-auto w-3 h-3 text-white opacity-0 peer-checked:opacity-100 pointer-events-none transition-opacity" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"/>
                        </svg>
                    </div> -->
                    <span class="text-sm text-slate-400">Ghi nhớ đăng nhập</span>
                </label>
                <a href="#" class="text-sm text-indigo-400 hover:text-indigo-300 transition-colors" @click.prevent>
                    Quên mật khẩu?
                </a>
            </div>

            <!-- Submit -->
            <button
                type="submit"
                :disabled="form.processing"
                class="w-full h-12 rounded-lg text-white text-sm font-semibold bg-indigo-500 hover:bg-indigo-600 active:bg-indigo-700 transition-colors flex items-center justify-center gap-2 disabled:opacity-60 disabled:cursor-not-allowed mt-1"
            >
                <svg v-if="form.processing" class="w-4 h-4 animate-spin" fill="none" viewBox="0 0 24 24">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"/>
                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"/>
                </svg>
                <span>{{ form.processing ? 'Đang đăng nhập...' : 'Đăng nhập' }}</span>
            </button>
        </form>

        <!-- Divider -->
        <div class="relative my-8">
            <div class="absolute inset-0 flex items-center">
                <div class="w-full border-t border-slate-800"></div>
            </div>
            <div class="relative flex justify-center">
                <span class="bg-[#0a0a14] px-4 text-slate-600 text-xs tracking-wide">Hệ thống VauPost</span>
            </div>
        </div>

        <!-- Footer -->
        <p class="text-center text-slate-600 text-xs">
            &copy; {{ new Date().getFullYear() }} VauPost &bull; Phiên bản 1.0.0
        </p>
    </GuestLayout>
</template>
