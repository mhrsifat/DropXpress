<template>
  <div class="relative">
    <div class="h-72 w-full bg-slate-100 rounded overflow-hidden flex items-center justify-center">
      <img v-if="images && images.length" :src="images[current]" class="object-contain h-full w-full" />
      <div v-else class="text-slate-400">No images</div>
    </div>

    <div v-if="images && images.length > 1" class="absolute inset-x-0 bottom-2 flex justify-center gap-2">
      <button v-for="(i, idx) in images" :key="idx"
        @click="current = idx" :class="['w-3 h-3 rounded-full', current === idx ? 'bg-white' : 'bg-white/50']"></button>
    </div>
  </div>
</template>

<script setup>
import { ref, watch } from 'vue';
const props = defineProps({ images: { type: Array, default: () => [] }});
const current = ref(0);

watch(() => props.images, (v) => {
  if (!v || v.length === 0) current.value = 0;
});
</script>