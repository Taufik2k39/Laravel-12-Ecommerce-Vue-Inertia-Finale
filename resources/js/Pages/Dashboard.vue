<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, usePage } from '@inertiajs/vue3';
import Widget from '@/Components/Widget.vue';
import { Users, ShoppingCart, CreditCard, Package, Receipt, DollarSign, Star } from 'lucide-vue-next';
import { Bar, Line} from 'vue-chartjs';
import {
  Chart as ChartJS,
  Title, Tooltip, Legend,
  BarElement, LineElement, PointElement,
  CategoryScale, LinearScale
} from 'chart.js';

ChartJS.register(Title, Tooltip, Legend, BarElement, LineElement, PointElement, CategoryScale, LinearScale);

const { props } = usePage();

const stats = props.stats ?? {};
const dailyStats = props.dailyStats ?? [];
const topProducts = props.topProducts ?? [];
const monthlyRevenue = props.monthlyRevenue ?? [];

const dailyData = {
  labels: dailyStats.map(c => c.day),
  datasets: [
    {
      label: 'Revenue',
      data: dailyStats.map(c => c.revenue),
      backgroundColor: 'rgba(75, 192, 192, 0.6)',
    }
  ]
};

const chartOptions = {
  responsive: true,
  plugins: {
    legend: { position: 'bottom' },
    tooltip: {
      callbacks: {
        label: (context) => `Rp ${Number(context.raw).toLocaleString('id-ID')}`
      }
    }
  }
};

const monthlyData = {
  labels: monthlyRevenue.map(c => `Month ${c.month}`),
  datasets: [
    {
      label: 'Revenue Growth',
      data: monthlyRevenue.map(c => c.revenue),
      borderColor: 'rgba(54, 162, 235, 0.8)',
      backgroundColor: 'rgba(54, 162, 235, 0.3)',
      fill: true,
    }
  ]
};
</script>

<template>
  <Head title="Dashboard" />
  <AuthenticatedLayout>
    <template #header>
      <h2 class="text-xl font-semibold leading-tight text-gray-800 dark:text-white">Dashboard</h2>
    </template>

     <div class="py-12 ">
      <div class="mx-auto max-w-7xl sm:px-6 lg:px-8">
        <div class="overflow-hidden bg-white/70 dark:bg-gray-800/70 shadow-sm sm:rounded-lg">
          <div class="p-6 text-gray-900 dark:text-gray-100">
            <h3 class="text-lg font-bold mb-6">Stats Overview</h3>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
              <Widget :icon="Users" label="Total Users" :value="stats.users ?? 0" color="bg-gradient-to-r from-blue-400 to-blue-600"/>
              <Widget :icon="ShoppingCart" label="Total Orders" :value="stats.orders ?? 0" color="bg-gradient-to-r from-violet-400 to-violet-600"/>
              <Widget :icon="CreditCard" label="Paid Orders" :value="stats.paid_orders ?? 0" color="bg-gradient-to-r from-pink-400 to-pink-600"/>
              <Widget :icon="Package" label="Total Products" :value="stats.products ?? 0" color="bg-gradient-to-r from-red-400 to-red-600"/>
              <Widget :icon="Receipt" label="Total Transactions" :value="stats.transactions ?? 0" color="bg-gradient-to-r from-yellow-400 to-yellow-600"/>
              <Widget :icon="DollarSign" label="Total Revenue"
                      :value="new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR' }).format(stats.revenue ?? 0)"
                      color="bg-gradient-to-r from-green-400 to-green-600"/>
            </div>

            <div class="mt-10 flex flex-col lg:flex-row gap-6">
              <div class="flex-1 overflow-hidden bg-white/90 dark:bg-black/90 shadow-sm sm:rounded-lg p-6">
                <h3 class="text-lg font-bold mb-4">Revenue</h3>
               <Bar :data="dailyData" :options="chartOptions" />
              </div>

            <div class="flex-1 overflow-hidden bg-white/90 dark:bg-black/90 shadow-sm sm:rounded-lg p-6">
              <h3 class="text-lg font-bold mb-4">Top Products</h3>
                <ul class="space-y-2">
                  <li v-for="p in topProducts" :key="p.name" class="flex justify-between">
                <span class="flex items-center gap-2">
                  <Star class="w-4 h-4 text-yellow-500"/> {{ p.name }}
                </span>
              <span>{{ p.sold }} sold</span>
            </li>
           </ul>
          </div>
        </div>

            <div class="mt-10">
              <div class="overflow-hidden bg-white/90 dark:bg-black/90 shadow-sm sm:rounded-lg p-6">
                <h3 class="text-lg font-bold mb-4">Monthly Revenue Growth</h3>
                <Line :data="monthlyData" :options="chartOptions" />
              </div>
            </div>

          </div>
        </div>
      </div>
    </div>
  </AuthenticatedLayout>
</template>
