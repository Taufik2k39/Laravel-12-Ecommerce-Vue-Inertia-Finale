<script setup>
import { ref } from 'vue'
import Dropdown from '@/Components/Dropdown.vue'
import DropdownLink from '@/Components/DropdownLink.vue'
import Sidebar from './Partials/Sidebar.vue'
import SidebarResponsive from './Partials/SidebarResponsive.vue'
import Footer from './Partials/Footer.vue'
import { ShoppingCart, Info, ClipboardList } from 'lucide-vue-next'
import { CurrencyDollarIcon } from '@heroicons/vue/24/solid'
const showingNavigationDropdown = ref(false)
const showingSidebar = ref(true)
</script>

<template>
  <div class="min-h-screen flex bg-gray-100">
    <!-- Sidebar -->
    <Sidebar v-if="showingSidebar" class="hidden sm:block fixed inset-y-0 left-0 w-64" />

    <!-- Responsive Sidebar -->
    <SidebarResponsive
      :showingNavigationDropdown="showingNavigationDropdown"
      @close="showingNavigationDropdown = false"
    />

    <!-- Main Content Wrapper -->
    <div class="flex flex-col flex-1 sm:ml-64 bg-gradient-to-r from-purple-500 via-pink-500 to-red-500 dark:from-violet-700 dark:via-purple-700 dark:to-pink-700">
      <!-- Navbar -->
      <nav class="sticky top-0 z-30 border-b border-gray-200 dark:border-gray-500 bg-white/60 dark:bg-black/60 backdrop-blur-md">
        <div class="flex h-16 items-center justify-between px-4 sm:px-6 lg:px-8">
          
          <!-- Hamburger (Mobile) -->
          <div class="flex items-center sm:hidden">
            <button
              @click="showingNavigationDropdown = !showingNavigationDropdown"
              class="rounded-md p-2 text-gray-700 hover:bg-gray-100 hover:text-gray-500 focus:outline-none"
            >
              <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                <path
                  :class="{ hidden: showingNavigationDropdown, 'inline-flex': !showingNavigationDropdown }"
                  stroke-linecap="round"
                  stroke-linejoin="round"
                  stroke-width="2"
                  d="M4 6h16M4 12h16M4 18h16"
                />
                <path
                  :class="{ hidden: !showingNavigationDropdown, 'inline-flex': showingNavigationDropdown }"
                  stroke-linecap="round"
                  stroke-linejoin="round"
                  stroke-width="2"
                  d="M6 18L18 6M6 6l12 12"
                />
              </svg>
            </button>
          </div>

          <!-- Revenue Display (Left Side) -->
            <div class="flex items-center text-sm font-semibold text-gray-700 dark:text-white">
           <!-- Icon -->
              <CurrencyDollarIcon class="h-8 w-8 mr-2 text-green-600" />

              <!-- Revenue Text -->
              <span class="bg-white/40 dark:bg-black/40 px-4 py-2 rounded-md">
                {{ new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR' }).format($page.props.revenue) }}
              </span>
            </div>
          

          <!-- User Dropdown -->
          <div class="ml-auto flex items-center gap-x-4">
            <!-- Cart Button -->
            <a
            :href="route('carts.show')"
              class="inline-flex items-center justify-center rounded-full bg-white/40 p-4 text-gray-500 hover:text-gray-700 dark:bg-black/40 dark:text-white dark:hover:text-gray-200"
            >
             <ShoppingCart class="h-6 w-6" />
            </a>
            
            <!-- About Button -->
            <a
            :href="route('about.help')"
              class="inline-flex items-center justify-center rounded-full bg-white/40 p-4 text-gray-500 hover:text-gray-700 dark:bg-black/40 dark:text-white dark:hover:text-gray-200"
            >
              <Info class="h-6 w-6" />
            </a>

            <!-- Order Button -->
            <a
            :href="route('orders.index')"
              class="inline-flex items-center justify-center rounded-full bg-white/40 p-4 text-gray-500 hover:text-gray-700 dark:bg-black/40 dark:text-white dark:hover:text-gray-200"
            >
              <ClipboardList class="h-6 w-6" />
            </a>
            <!-- Dropdown -->
            <Dropdown align="right" width="48">
              <template #trigger>
                <button
                  type="button"
                  class="inline-flex items-center rounded-md bg-white/40 px-3 py-2 text-sm font-medium text-gray-500 hover:text-gray-700 dark:bg-black/40 dark:text-gray-300 dark:hover:text-gray-400"
                >
                  {{ $page.props.auth.user.name }}
                  <svg class="ml-2 h-4 w-4" xmlns="http://www.w3.org/2000/svg" fill="currentColor">
                    <path
                      fill-rule="evenodd"
                      d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z"
                      clip-rule="evenodd"
                    />
                  </svg>
                </button>
              </template>
              <template #content>
                <DropdownLink :href="route('profile.edit')">Profile</DropdownLink>
                <DropdownLink :href="route('logout')" method="post" as="button">Log Out</DropdownLink>
              </template>
            </Dropdown>
          </div>
        </div>
      </nav>

      <!-- Page Heading -->
      <header v-if="$slots.header" class="bg-white/40 dark:bg-black/40 shadow">
        <div class="mx-auto max-w-7xl px-4 py-6 sm:px-6 lg:px-8">
          <slot name="header" />
        </div>
      </header>

      <!-- Page Content -->
      <main class="flex-1 overflow-y-auto p-4">
        <slot />
      </main>

      <!-- Footer -->
      <Footer />
    </div>
  </div>
</template>
