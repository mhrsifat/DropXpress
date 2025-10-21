<template>
  <article class="bg-white rounded-lg shadow-sm overflow-hidden hover:shadow-md transition p-4 flex flex-col">
    <router-link :to="`/product/${product.slug}`" class="block">
      <div class="h-44 w-full bg-slate-100 rounded-md flex items-center justify-center overflow-hidden">
        <img v-if="image" :src="image" alt="" class="object-contain h-full w-full"/>
        <div v-else class="text-slate-400">No image</div>
      </div>
    </router-link>

    <div class="mt-3 flex-1">
      <router-link :to="`/product/${product.slug}`" class="font-medium line-clamp-2">{{ product.title }}</router-link>
      <div class="mt-2 text-lg font-semibold">{{ formatPrice(product.price) }}</div>
    </div>

    <div class="mt-4 flex items-center justify-between">
      <button @click="$emit('add-to-cart', product)" class="px-3 py-1 rounded bg-indigo-600 text-white text-sm">Add</button>
      <router-link :to="`/product/${product.slug}`" class="text-sm text-indigo-600">View</router-link>
    </div>
  </article>
</template>

<script setup>
import { computed } from 'vue';
const props = defineProps({ product: { type: Object, required: true } });

const image = computed(() => {
  return props.product.images?.[0]?.file_url || props.product.image_url || null;
});

const formatPrice = (v) => {
  if (v == null) return '-';
  return new Intl.NumberFormat(undefined, { style: 'currency', currency: 'USD' }).format(Number(v));
};
</script>