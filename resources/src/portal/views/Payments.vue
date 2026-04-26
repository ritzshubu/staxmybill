<template>
  <div class="portal-page portal-payments">
    <header class="page-header">
      <h1 class="page-title">Payments</h1>
      <p class="page-subtitle">History of your payments</p>
    </header>
    <div class="page-card">
      <div class="card-toolbar">
        <input
          v-model="search"
          type="text"
          placeholder="Search by ref, date or method..."
          class="search-input"
          @input="debounceFetch"
        />
      </div>
      <div v-if="loading" class="table-loading">
        <div class="spinner"></div>
        <span>Loading payments...</span>
      </div>
      <div v-else class="table-wrap">
        <table class="data-table">
          <thead>
            <tr>
              <th>Date</th>
              <th>Ref</th>
              <th>Invoice</th>
              <th>Method</th>
              <th>Amount</th>
            </tr>
          </thead>
          <tbody>
            <tr v-for="(pmt, i) in payments" :key="i">
              <td>{{ pmt.date }}</td>
              <td>{{ pmt.Ref }}</td>
              <td>{{ pmt.Sale_Ref || '—' }}</td>
              <td>{{ pmt.payment_method }}</td>
              <td class="amount-cell">{{ formatMoney(pmt.montant) }}</td>
            </tr>
            <tr v-if="!payments.length">
              <td colspan="5" class="empty-cell">No payments found</td>
            </tr>
          </tbody>
        </table>
      </div>
      <div v-if="totalRows > pageSize" class="pagination">
        <button type="button" class="pagination-btn" :disabled="page <= 1" @click="page--; fetch()">Previous</button>
        <span class="pagination-info">Page {{ page }} of {{ totalPages }}</span>
        <button type="button" class="pagination-btn" :disabled="page >= totalPages" @click="page++; fetch()">Next</button>
      </div>
    </div>
  </div>
</template>

<script>
export default {
  data() {
    return { payments: [], search: '', page: 1, pageSize: 10, totalRows: 0, loading: false, debounce: null };
  },
  computed: {
    totalPages() {
      return Math.ceil(this.totalRows / this.pageSize) || 1;
    },
  },
  mounted() {
    this.fetch();
  },
  methods: {
    async fetch() {
      this.loading = true;
      try {
        const { data } = await axios.get('/portal/payments', { params: { page: this.page, limit: this.pageSize, search: this.search || undefined } });
        this.payments = data.payments || [];
        this.totalRows = data.totalRows || 0;
      } catch (_) {}
      this.loading = false;
    },
    debounceFetch() {
      clearTimeout(this.debounce);
      this.debounce = setTimeout(() => { this.page = 1; this.fetch(); }, 300);
    },
    formatMoney(n) {
      if (n == null) return '0.00';
      return Number(n).toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
    },
  },
};
</script>

<style scoped>
.portal-payments { padding-bottom: 2rem; }
.page-header { margin-bottom: 1.5rem; }
.page-title { font-size: 1.75rem; font-weight: 700; color: #0f172a; margin: 0 0 0.25rem 0; }
.page-subtitle { font-size: 1rem; color: #64748b; margin: 0; }
.page-card {
  background: #fff;
  border-radius: 12px;
  border: 1px solid #e2e8f0;
  box-shadow: 0 1px 3px rgba(0, 0, 0, 0.06);
  overflow: hidden;
}
.card-toolbar { padding: 1rem 1.25rem; background: #f8fafc; border-bottom: 1px solid #e2e8f0; }
.search-input {
  padding: 0.6rem 1rem;
  border: 1px solid #cbd5e1;
  border-radius: 8px;
  min-width: 260px;
  font-size: 0.95rem;
  transition: border-color 0.2s;
}
.search-input:focus { outline: none; border-color: #1e293b; }
.table-loading {
  display: flex;
  align-items: center;
  justify-content: center;
  gap: 0.75rem;
  padding: 3rem;
  color: #64748b;
}
.spinner {
  width: 28px;
  height: 28px;
  border: 2px solid #e2e8f0;
  border-top-color: #1e293b;
  border-radius: 50%;
  animation: spin 0.7s linear infinite;
}
@keyframes spin { to { transform: rotate(360deg); } }
.table-wrap { overflow-x: auto; }
.data-table { width: 100%; border-collapse: collapse; font-size: 0.9rem; }
.data-table th, .data-table td { padding: 0.75rem 1rem; text-align: left; border-bottom: 1px solid #e2e8f0; }
.data-table th { background: #f8fafc; font-weight: 600; color: #475569; }
.data-table tbody tr:hover { background: #fafafa; }
.amount-cell { font-weight: 500; color: #059669; }
.empty-cell { color: #94a3b8; font-style: italic; padding: 1.5rem !important; text-align: center; }
.pagination {
  display: flex;
  align-items: center;
  justify-content: center;
  gap: 1rem;
  padding: 1rem 1.25rem;
  border-top: 1px solid #e2e8f0;
  background: #fafafa;
}
.pagination-btn {
  padding: 0.5rem 1rem;
  background: #fff;
  border: 1px solid #cbd5e1;
  border-radius: 8px;
  font-size: 0.9rem;
  cursor: pointer;
  transition: background 0.2s, border-color 0.2s;
}
.pagination-btn:hover:not(:disabled) { background: #f1f5f9; border-color: #1e293b; }
.pagination-btn:disabled { opacity: 0.5; cursor: not-allowed; }
.pagination-info { font-size: 0.9rem; color: #64748b; }
</style>
