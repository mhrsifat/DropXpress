import { defineStore } from 'pinia';
import api from '../services/api';

export const useProductStore = defineStore('products', {
  state: () => ({
    items: [],
    total: 0,
    page: 1,
    perPage: 12,
    loading: false,
    error: null,
    current: null,
  }),
  actions: {
    async fetchProducts(params = {}) {
      this.loading = true;
      this.error = null;
      try {
        const res = await api.get('/api/products', { params: { page: this.page, per_page: this.perPage, ...params }});
        // expects structured API: { data: [...], meta: { total } }
        this.items = res.data.data || res.data;
        this.total = res.data.meta?.total ?? (res.data.total ?? this.items.length);
      } catch (e) {
        this.error = e;
        console.error(e);
      } finally {
        this.loading = false;
      }
    },
    async fetchBySlug(slug) {
      this.loading = true;
      this.error = null;
      this.current = null;
      try {
        const res = await api.get(`/api/products/${encodeURIComponent(slug)}`);
        this.current = res.data;
      } catch (e) {
        this.error = e;
        console.error(e);
      } finally {
        this.loading = false;
      }
    }
  }
});