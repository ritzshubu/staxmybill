<template>
  <div class="portal-page portal-invoice-detail">
    <router-link to="/invoices" class="back-link">← Back to Invoices</router-link>
    <div v-if="loading" class="loading-block">
      <div class="spinner"></div>
      <span>Loading invoice...</span>
    </div>
    <div v-else-if="invoice" class="detail-card">
      <div class="card-header">
        <h1 class="card-title">Invoice {{ invoice.Ref }}</h1>
        <a :href="`/api/portal/invoices/${invoice.id}/pdf`" target="_blank" rel="noopener" class="btn-pdf">Download PDF</a>
      </div>
      <div class="meta-grid">
        <div class="meta-item">
          <span class="meta-label">Date</span>
          <span class="meta-value">{{ invoice.date }} {{ invoice.time || '' }}</span>
        </div>
        <div class="meta-item">
          <span class="meta-label">Status</span>
          <span class="meta-value">{{ invoice.statut }}</span>
        </div>
        <div class="meta-item">
          <span class="meta-label">Payment</span>
          <span :class="'meta-value badge badge-' + badgeClass(invoice.payment_status)">{{ invoice.payment_status }}</span>
        </div>
      </div>
      <table class="items-table">
        <thead>
          <tr>
            <th>Product</th>
            <th>Qty</th>
            <th>Price</th>
            <th>Total</th>
          </tr>
        </thead>
        <tbody>
          <tr v-for="(line, i) in invoice.details" :key="i">
            <td>{{ line.product_name }}</td>
            <td>{{ line.quantity }}</td>
            <td>{{ formatMoney(line.price) }}</td>
            <td>{{ formatMoney(line.total) }}</td>
          </tr>
        </tbody>
      </table>
      <div class="totals-section">
        <div class="totals-row">
          <span>Grand Total</span>
          <strong>{{ formatMoney(invoice.GrandTotal) }}</strong>
        </div>
        <div class="totals-row">
          <span>Paid</span>
          <strong>{{ formatMoney(invoice.paid_amount) }}</strong>
        </div>
        <div class="totals-row totals-due">
          <span>Due</span>
          <strong>{{ formatMoney(invoice.due) }}</strong>
        </div>
      </div>
    </div>
    <div v-else class="empty-state">
      <p>Invoice not found</p>
    </div>
  </div>
</template>

<script>
export default {
  data() {
    return { invoice: null, loading: true };
  },
  mounted() {
    this.fetch();
  },
  methods: {
    async fetch() {
      try {
        const { data } = await axios.get(`/portal/invoices/${this.$route.params.id}`);
        this.invoice = data;
      } catch (_) {
        this.invoice = null;
      }
      this.loading = false;
    },
    formatMoney(n) {
      if (n == null) return '0.00';
      return Number(n).toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
    },
    badgeClass(s) {
      if (!s) return 'pending';
      return (s + '').toLowerCase() === 'paid' || (s + '').toLowerCase() === 'completed' ? 'paid' : 'pending';
    },
  },
};
</script>

<style scoped>
.portal-invoice-detail { padding-bottom: 2rem; }
.back-link {
  display: inline-block;
  margin-bottom: 1.25rem;
  color: #64748b;
  text-decoration: none;
  font-size: 0.95rem;
  transition: color 0.2s;
}
.back-link:hover { color: #1e293b; }
.loading-block {
  display: flex;
  align-items: center;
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
.detail-card {
  background: #fff;
  border-radius: 12px;
  padding: 1.5rem 1.75rem;
  border: 1px solid #e2e8f0;
  box-shadow: 0 1px 3px rgba(0, 0, 0, 0.06);
}
.card-header {
  display: flex;
  justify-content: space-between;
  align-items: center;
  flex-wrap: wrap;
  gap: 1rem;
  margin-bottom: 1.5rem;
  padding-bottom: 1rem;
  border-bottom: 1px solid #e2e8f0;
}
.card-title { font-size: 1.35rem; font-weight: 700; color: #0f172a; margin: 0; }
.btn-pdf {
  padding: 0.5rem 1rem;
  background: #1e293b;
  color: #fff;
  border-radius: 8px;
  text-decoration: none;
  font-size: 0.9rem;
  font-weight: 500;
  transition: background 0.2s;
}
.btn-pdf:hover { background: #334155; }
.meta-grid {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(140px, 1fr));
  gap: 1rem;
  margin-bottom: 1.5rem;
}
.meta-item { display: flex; flex-direction: column; gap: 0.25rem; }
.meta-label { font-size: 0.8rem; color: #64748b; text-transform: uppercase; letter-spacing: 0.02em; }
.meta-value { font-size: 1rem; font-weight: 500; color: #0f172a; }
.items-table { width: 100%; border-collapse: collapse; margin: 1rem 0; font-size: 0.9rem; }
.items-table th, .items-table td { padding: 0.65rem 0.75rem; text-align: left; border-bottom: 1px solid #e2e8f0; }
.items-table th { background: #f8fafc; font-weight: 600; color: #475569; }
.totals-section {
  margin-top: 1.5rem;
  padding-top: 1rem;
  border-top: 1px solid #e2e8f0;
  max-width: 280px;
  margin-left: auto;
}
.totals-row { display: flex; justify-content: space-between; padding: 0.35rem 0; font-size: 0.95rem; }
.totals-row span { color: #64748b; }
.totals-due { margin-top: 0.5rem; padding-top: 0.5rem; border-top: 1px dashed #e2e8f0; }
.totals-due strong { color: #b91c1c; }
.empty-state { padding: 2rem; text-align: center; color: #64748b; }
.badge { padding: 0.2rem 0.5rem; border-radius: 6px; font-size: 0.75rem; font-weight: 500; }
.badge-paid { background: #d1fae5; color: #065f46; }
.badge-pending { background: #fef3c7; color: #92400e; }
</style>
