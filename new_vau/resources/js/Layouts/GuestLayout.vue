<script setup>
import Toast from 'primevue/toast'
</script>

<template>
    <div class="min-h-screen flex bg-slate-950">

        <!-- Left Panel -->
        <div class="hidden lg:flex lg:w-1/2 flex-col relative overflow-hidden">

            <!-- Gradient background -->
            <div class="absolute inset-0 bg-gradient-to-br from-[#0f0f1a] via-[#12122e] to-[#0f172a]"></div>

            <!-- Decorative orbs -->
            <div class="absolute top-[-15%] left-[-10%] w-[70%] h-[70%] rounded-full bg-[#312e81]/40 blur-[120px]"></div>
            <div class="absolute bottom-[-15%] right-[-5%] w-[60%] h-[60%] rounded-full bg-[#7c3aed]/30 blur-[100px]"></div>
            <div class="absolute top-[40%] left-[60%] w-[40%] h-[40%] rounded-full bg-[#4f46e5]/20 blur-[80px]"></div>

            <!-- Content -->
            <div class="relative z-10 flex flex-col h-full p-12 xl:p-16">

                <!-- Logo -->
                <div class="flex items-center gap-3">
                    <div class="w-12 h-12 rounded-2xl bg-gradient-to-br from-[#6366f1] to-[#8b5cf6] flex items-center justify-center shadow-[0_0_30px_rgba(99,102,241,0.4)]">
                        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                        </svg>
                    </div>
                    <div>
                        <h1 class="text-2xl font-bold text-white tracking-tight">VauPost</h1>
                        <p class="text-indigo-300/70 text-sm">Hệ thống quản lý vận chuyển</p>
                    </div>
                </div>

                <!-- Headline -->
                <div class="mt-14 max-w-sm">
                    <h2 class="text-[2rem] xl:text-[2.4rem] font-bold text-white leading-[1.15] mb-4">
                        Quản lý đơn hàng
                        <br/>
                        <span class="bg-gradient-to-r from-indigo-400 to-purple-400 bg-clip-text text-transparent">
                            hiệu quả hơn
                        </span>
                    </h2>
                    <p class="text-slate-400 text-base leading-relaxed">
                        Giải pháp toàn diện giúp tối ưu quy trình vận chuyển — từ tạo đơn, pickup, kiểm hàng đến theo dõi công nợ CTV.
                    </p>
                </div>

                <!-- Feature cards -->
                <div class="mt-10 flex flex-col gap-4 max-w-sm">

                    <div class="flex items-center gap-4 px-5 py-4 rounded-xl bg-[#ffffff08] border border-white/[0.06]">
                        <div class="w-11 h-11 rounded-xl bg-indigo-500/20 border border-indigo-500/20 flex items-center justify-center">
                            <svg class="w-5 h-5 text-indigo-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                    d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"/>
                            </svg>
                        </div>
                        <div>
                            <p class="text-white font-medium text-sm leading-tight">Tạo &amp; theo dõi đơn hàng</p>
                            <p class="text-slate-500 text-xs mt-1">Quy trình 8 bước chuẩn chỉnh</p>
                        </div>
                    </div>

                    <div class="flex items-center gap-4 px-5 py-4 rounded-xl bg-[#ffffff08] border border-white/[0.06]">
                        <div class="w-11 h-11 rounded-xl bg-violet-500/20 border border-violet-500/20 flex items-center justify-center">
                            <svg class="w-5 h-5 text-violet-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                    d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"/>
                            </svg>
                        </div>
                        <div>
                            <p class="text-white font-medium text-sm leading-tight">Quản lý công nợ CTV</p>
                            <p class="text-slate-500 text-xs mt-1">Tự động chốt &amp; theo dõi công nợ</p>
                        </div>
                    </div>

                    <div class="flex items-center gap-4 px-5 py-4 rounded-xl bg-[#ffffff08] border border-white/[0.06]">
                        <div class="w-11 h-11 rounded-xl bg-purple-500/20 border border-purple-500/20 flex items-center justify-center">
                            <svg class="w-5 h-5 text-purple-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                    d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                    d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                            </svg>
                        </div>
                        <div>
                            <p class="text-white font-medium text-sm leading-tight">Tracking vận đơn</p>
                            <p class="text-slate-500 text-xs mt-1">Tích hợp TrackingMore đa hãng</p>
                        </div>
                    </div>

                </div>

                <!-- Footer -->
                <div class="mt-auto pt-10">
                    <p class="text-slate-600 text-xs">
                        &copy; {{ new Date().getFullYear() }} VauPost &bull; Phiên bản 1.0.0
                    </p>
                </div>

            </div>
        </div>

        <!-- Right Panel: Login Form -->
        <div class="w-full lg:w-1/2 flex items-center justify-center p-6 sm:p-10 xl:p-16 bg-[#0a0a14] relative">

            <!-- Subtle glow -->
            <div class="absolute top-0 right-0 w-[400px] h-[400px] rounded-full bg-indigo-600/10 blur-[100px] pointer-events-none"></div>

            <div class="relative z-10 w-full max-w-sm">

                <!-- Mobile Logo -->
                <div class="lg:hidden flex items-center gap-3 mb-10">
                    <div class="w-11 h-11 rounded-2xl bg-gradient-to-br from-[#6366f1] to-[#8b5cf6] flex items-center justify-center shadow-[0_0_20px_rgba(99,102,241,0.3)]">
                        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                        </svg>
                    </div>
                    <div>
                        <h1 class="text-xl font-bold text-white">VauPost</h1>
                        <p class="text-slate-500 text-xs">Hệ thống quản lý vận chuyển</p>
                    </div>
                </div>

                <slot />
            </div>
        </div>
    </div>
    <Toast position="top-right" />
</template>
