<template>
  <section>
    <div class="container grid gap-6">
      <div class="grid md:grid-cols-2 gap-6 items-center">
        <div>
          <h1 class="text-3xl font-extrabold">Lightweight dropshipping that just works</h1>
          <p class="mt-4 text-slate-600">Add products, manage inventory and generate invoices — fast to set up, easy to scale.</p>
          <div class="mt-6 flex gap-3">
            <router-link to="/products" class="px-4 py-2 bg-indigo-600 text-white rounded">Browse Products</router-link>
            <router-link to="/admin" class="px-4 py-2 border rounded">Admin Panel</router-link>
          </div>
        </div>

        <div class="bg-white rounded-lg p-4 shadow-sm">
          <h3 class="font-semibold mb-3">Featured</h3>
          <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
            <ProductCard v-for="p in featured" :key="p.id" :product="p" />
          </div>
        </div>
      </div>

      <div>
        <h2 class="text-xl font-semibold">Latest products</h2>
        <div class="mt-4 grid sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4">
          <ProductCard v-for="p in latest" :key="p.id" :product="p" />
        </div>
      </div>
    </div>
  </section>
</template>

<script setup>
import ProductCard from '../components/ProductCard.vue';
import { ref, onMounted } from 'vue';
import { useProductStore } from '../stores/productStore';

const store = useProductStore();
const featured = ref([]);
const latest = ref([]);

onMounted(async () => {
  await store.fetchProducts({ per_page: 8 });
  latest.value = store.items;
  featured.value = store.items.slice(0, 4);
});
</script>