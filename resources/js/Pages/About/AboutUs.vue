<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head } from '@inertiajs/vue3';

</script>
<template>
    <Head title="About Us" />
    <AuthenticatedLayout>
        <template #header>
            <h2 class="font-semibold text-xl text-gray-800 dark:text-white leading-tight">About Us</h2>
        </template>
        <div class="py-12">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
                <div class="bg-white/70 dark:bg-black/60 overflow-hidden shadow-sm sm:rounded-xl">
                    <div class="p-6 text-gray-900 dark:text-white justify-end">
                        Storify adalah sebuah gagasan yang sangat simpel pada setiap produk mempunyai makna cerita dalam berbelanja bukan dari transaksi, tapi pengalaman berbelanja yang dapat terhubung pada orang dengan nilai, makna, dan inspirasi. Storify hadir setiap koleksi barang dengan hati-hati, melainkan barang fungsional untuk di beli dan membawa narasi unik bagi masyarakat. Storify berkomitmen untuk selalu hadir untuk produk original kreatif berkualitas tinggi desain autentik, aman dan terjangkau yang selalu menambah warna hidup pada konsumen indonesia. Storify hadir dengan slogan "Shop with a story", yang selalu membawa pengalaman pelanggan konsumen indonesia, untuk lebih dekat dengan dukungan ekonomi kreatif indonesia. Storify selalu mendukung produk ramah lingkungan, transparansi, dan kolaborasi UMKM pada komunitas kreatif, untuk setiap pembeilian bukan dari memiliki sesuatu, tetapi menjadi wadah bagian cerita yang lebih besar: mengenai kepedulian, kreatifitas, den perubahan positif. Kami ingin setiap pelanggan yang tetap terhubung dalam menemukan inspirasi dan membawa pulang dari sekadar barang tapi kisah konsumen indonesia. 
                    </div>
                    <div class="p-6 text-gray-900 dark:text-white justify-end">
                        Storify tetap berkomitmen untuk menciptakan belanja yang amam dan terlindungi dari ancaman penipuan saat bertransaksi berbelanja dan menyediakan transfer dari nomor rekening yang di tuju, agar mmemudahkan bertransaksi saat berbelanja di storify. agar transaksi oleh pembeli dapat terverifikasi oleh penjual umkm indonesia, guna menciptakan transaksi yang adil bagi komsumen di setiap pengguna saat berkunjung di toko fisik, dan sekaligus membina umkm indonesia dalam membimbing untuk berjualan dalam berbisnis berproduktif, serta mengadakan pelatihan wirausaha dalam membangun usaha bagi calom masa depan umkm indonesia. karena Storify tetap mendukung orang berwirausaha umkm, guna menciptakan masyarakat dalam berpeluang bisnis indonesia sebagai memperkuat pertumbuhan ekonomi nasional bagi bangsa indonesia.
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>