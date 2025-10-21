<template>
  <header class="bg-white/80 backdrop-blur border-b">
    <div class="container flex items-center justify-between h-16">
      <router-link to="/" class="flex items-center gap-3">
        <img src="/logo.svg" alt="DropXpress" class="h-8 w-auto" />
        <span class="font-semibold text-lg">DropXpress</span>
      </router-link>

      <nav class="hidden md:flex items-center gap-4">
        <router-link to="/products" class="hover:underline">Products</router-link>
        <router-link to="/admin" class="text-sm px-3 py-1 rounded border">Admin</router-link>
      </nav>

      <div class="flex items-center gap-3">
        <router-link to="/cart" class="px-3 py-1 rounded hover:bg-slate-100">Cart</router-link>
        <button @click="toggleMobile" class="md:hidden p-2">
          <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg>
        </button>
      </div>
    </div>
  </header>
</template>

<script setup>
const toggleMobile = () => {
  // expand later: open mobile menu
};
</script>

<style scoped>
/* small visual polish */
</style>