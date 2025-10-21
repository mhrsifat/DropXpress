<template>
  <section>
    <div class="container grid gap-6 md:grid-cols-2">
      <div>
        <ImageCarousel :images="images" />
      </div>

      <div>
        <div v-if="loading" class="animate-pulse h-6 bg-slate-100 w-48 mb-3"></div>

        <h1 class="text-2xl font-bold">{{ product?.title }}</h1>
        <div class="mt-2 text-xl font-semibold">{{ formatPrice(product?.price) }}</div>

        <div class="mt-4 text-slate-700" v-html="product?.description"></div>

        <div class="mt-6 flex gap-3">
          <button @click="addToCart" class="px-4 py-2 bg-indigo-600 text-white rounded">Add to Cart</button>
          <button @click="buyNow" class="px-4 py-2 border rounded">Buy Now</button>
        </div>

        <div v-if="product?.stock !== undefined" class="mt-4 text-sm text-slate-600">
          Stock: <span class="font-medium">{{ product.stock }}</span>
        </div>
      </div>
    </div>
  </section>
</template>

<script setup>
import { onMounted, ref, computed } from 'vue';
import ImageCarousel from '../components/ImageCarousel.vue';
import { useProductStore } from '../stores/productStore';
import { useRoute } from 'vue-router';

const store = useProductStore();
const route = useRoute();
const loading = computed(() => store.loading);
const product = computed(() => store.current);
const images = computed(() => {
  if (!product.value) return [];
  return product.value.images?.map(i => i.file_url).filter(Boolean) || (product.value.image_url ? [product.value.image_url] : []);
});

const slug = route.params.slug;
onMounted(async () => {
  if (slug) await store.fetchBySlug(slug);
});

const formatPrice = (v) => {
  if (v == null) return '-';
  return new Intl.NumberFormat(undefined, { style: 'currency', currency: 'USD' }).format(Number(v));
};

function addToCart() {
  alert('Add to cart — hook up cart store');
}
function buyNow() {
  alert('Buy now — proceed to checkout');
}
</script>