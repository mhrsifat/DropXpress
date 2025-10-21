<template>
  <section>
    <div class="container">
      <div class="flex items-center justify-between">
        <h1 class="text-2xl font-bold">Products</h1>

        <div class="flex items-center gap-3">
          <input v-model="q" @keyup.enter="search" placeholder="Search products..." class="px-3 py-2 border rounded" />
          <button @click="search" class="px-3 py-2 rounded bg-indigo-600 text-white">Search</button>
        </div>
      </div>

      <div class="mt-6">
        <div v-if="loading" class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4">
          <div v-for="n in 8" :key="n" class="h-56 bg-slate-100 animate-pulse rounded"></div>
        </div>

        <div v-else class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4">
          <ProductCard v-for="p in products" :key="p.id" :product="p" @add-to-cart="addToCart" />
        </div>

        <div v-if="total > perPage" class="mt-6 flex items-center justify-center gap-3">
          <button @click="prevPage" :disabled="page<=1" class="px-3 py-1 border rounded">Prev</button>
          <span>Page {{ page }}</span>
          <button @click="nextPage" :disabled="(page*perPage) >= total" class="px-3 py-1 border rounded">Next</button>
        </div>
      </div>
    </div>
  </section>
</template>

<script setup>
import ProductCard from '../components/ProductCard.vue';
import { ref, onMounted, watch } from 'vue';
import { useProductStore } from '../stores/productStore';

const store = useProductStore();
const q = ref('');
const page = ref(store.page);
const perPage = ref(store.perPage);

const loading = computed(() => store.loading);
const products = computed(() => store.items);
const total = computed(() => store.total);

async function load() {
  await store.fetchProducts({ search: q.value, page: page.value, per_page: perPage.value });
}

onMounted(() => load());
watch([page], () => load());

function search() {
  page.value = 1;
  load();
}

function prevPage() {
  if (page.value > 1) page.value--;
}

function nextPage() {
  page.value++;
}

function addToCart(product) {
  // emit to cart system — placeholder
  alert(`Add ${product.title} to cart (wire up cart store next)`);
}
</script>