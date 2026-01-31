<script setup>
import ResponsiveNavLink from '@/Components/ResponsiveNavLink.vue'
import { Link } from '@inertiajs/vue3'
import { User, Package, ShoppingCart, ClipboardList, LogOut, ShoppingBasketIcon, HelpCircle } from 'lucide-vue-next'
import { useTheme } from '@/Composables/useTheme'
const { isDark, toggleTheme } = useTheme()
defineProps({
  showingNavigationDropdown: Boolean
})
defineEmits(['close'])
</script>
<template>
  <div class="sm:hidden" :class="{ block: showingNavigationDropdown, hidden: !showingNavigationDropdown }">
    <div class="fixed inset-0 z-40 flex">
      <div class="w-64 h-screen overflow-y-auto bg-gradient-to-r from-zinc-400/40 to-zinc-500/50 shadow-md backdrop-blur-md p-4 flex flex-col">
        <div class="p-7">
          <Link :href="route('dashboard')" class="flex items-center space-x-2">
            <ShoppingBasketIcon class="h-14 w-auto fill-current text-pink-500" />
              <span class="font-bold text-2xl text-gray-700 dark:text-white">Storify</span>
          </Link>
        </div>
      <nav class="mt-9 space-y-6">
      <!-- Liquid Glass Button -->
      <ResponsiveNavLink
        :href="route('profile.edit')"
        :active="route().current('profile.edit')"
        class="flex items-center space-x-2 rounded-xl 
               bg-gradient-to-r from-white/20 to-white/10 
               dark:from-gray-500/50 dark:to-gray-500/40
               backdrop-blur-md border border-white/30 dark:border-black/50
               shadow-md hover:shadow-lg transition-all duration-300 
               hover:from-pink-200/30 hover:to-pink-100/20
               dark:hover:from-pink-700/60 dark:hover:to-pink-600/60 dark:text-white"
      >
        <User class="h-5 w-5 text-gray-700" />
        <span>Profile</span>
      </ResponsiveNavLink>
      <ResponsiveNavLink
        :href="route('products.index')"
        :active="route().current('products.index')"
        class="flex items-center space-x-2 rounded-xl 
               bg-gradient-to-r from-white/20 to-white/10 
               dark:from-gray-500/50 dark:to-gray-500/40
               backdrop-blur-md border border-white/30 dark:border-black/50
               shadow-md hover:shadow-lg transition-all duration-300 
               hover:from-pink-200/30 hover:to-pink-100/20
               dark:hover:from-pink-700/60 dark:hover:to-pink-600/60 dark:text-white"
      >
        <Package class="h-5 w-5 text-gray-700" />
        <span>Product</span>
      </ResponsiveNavLink>
      <ResponsiveNavLink
        :href="route('carts.show')"
        :active="route().current('carts.show')"
        class="flex items-center space-x-2 rounded-xl 
               bg-gradient-to-r from-white/20 to-white/10 
               dark:from-gray-500/50 dark:to-gray-500/40
               backdrop-blur-md border border-white/30 dark:border-black/50
               shadow-md hover:shadow-lg transition-all duration-300 
               hover:from-pink-200/30 hover:to-pink-100/20
               dark:hover:from-pink-700/60 dark:hover:to-pink-600/60 dark:text-white"
      >
        <ShoppingCart class="h-5 w-5 text-gray-700" />
        <span>Cart</span>
      </ResponsiveNavLink>
      <ResponsiveNavLink
        :href="route('orders.index')"
        :active="route().current('orders.index')"
        class="flex items-center space-x-2 rounded-xl 
               bg-gradient-to-r from-white/20 to-white/10 
               dark:from-gray-500/50 dark:to-gray-500/40
               backdrop-blur-md border border-white/30 dark:border-black/50
               shadow-md hover:shadow-lg transition-all duration-300 
               hover:from-pink-200/30 hover:to-pink-100/20
               dark:hover:from-pink-700/60 dark:hover:to-pink-600/60 dark:text-white"
      >
        <ClipboardList class="h-5 w-5 text-gray-700" />
        <span>Order</span>
      </ResponsiveNavLink>
      <ResponsiveNavLink
      :href="route('orders.transaction')"
      :active="route().current('orders.transaction')"
      class="flex items-center space-x-2 rounded-xl 
         bg-gradient-to-r from-white/20 to-white/10 
         dark:from-gray-500/50 dark:to-gray-500/40
         backdrop-blur-md border border-white/30 dark:border-black/50
         shadow-md hover:shadow-lg transition-all duration-300 
         hover:from-pink-200/30 hover:to-pink-100/20
         dark:hover:from-pink-700/60 dark:hover:to-pink-600/60 dark:text-white"
      >
      <ClipboardList class="h-5 w-5 text-gray-700 dark:text-white" />
      <span>Transaction</span>
      </ResponsiveNavLink>
      <ResponsiveNavLink
        :href="route('logout')"
        method="post"
        as="button"
        class="flex items-center space-x-2 rounded-xl 
               bg-gradient-to-r from-white/20 to-white/10 
               dark:from-gray-500/50 dark:to-gray-500/40
               backdrop-blur-md border border-white/30 dark:border-black/50
               shadow-md hover:shadow-lg transition-all duration-300 
               hover:from-pink-200/30 hover:to-pink-100/20
               dark:hover:from-pink-700/60 dark:hover:to-pink-600/60 dark:text-white"
      >
        <LogOut class="h-5 w-5 text-gray-700" />
        <span>Log Out</span>
      </ResponsiveNavLink>
      <ResponsiveNavLink
        :href="route('about.help')"
        :active="route().current('about.help')"
        class="flex items-center space-x-2 rounded-xl 
               bg-gradient-to-r from-white/20 to-white/10 
               dark:from-gray-500/50 dark:to-gray-500/40
               backdrop-blur-md border border-white/30 dark:border-black/50
               shadow-md hover:shadow-lg transition-all duration-300 
               hover:from-pink-200/30 hover:to-pink-100/20
               dark:hover:from-pink-700/60 dark:hover:to-pink-600/60 dark:text-white"
      >
        <HelpCircle class="h-5 w-5 text-gray-700" />
        <span>About</span>
      </ResponsiveNavLink>
    </nav>
    <!-- Bagian bawah -->
  <div class="p-4 mt-auto">
    <button
    @click="toggleTheme"
    class="w-full flex justify-center items-center rounded-md 
           bg-gray-200 dark:bg-gray-800 
           text-gray-800 dark:text-gray-200 py-4 transition-colors duration-300"
  >
    <span class="text-6xl">
      {{ isDark ? '🌙' : '☀️' }}
    </span>
   </button>
   </div>
    </div>
      <div class="flex-1 bg-black bg-opacity-25" @click="$emit('close')"></div>
    </div>
  </div>
</template>
