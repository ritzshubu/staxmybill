<template>
  <div class="portal-page portal-statement">
    <header class="page-header">
      <h1 class="page-title">Account Statement</h1>
      <p class="page-subtitle">View your account activity and balance</p>
    </header>
    <div class="page-card">
      <div class="filters-bar">
        <div class="filters-row">
          <div class="filter-group">
            <label>From</label>
            <input v-model="fromDate" type="date" class="filter-input" />
          </div>
          <span class="filter-sep">to</span>
          <div class="filter-group">
            <label>To</label>
            <input v-model="toDate" type="date" class="filter-input" />
          </div>
          <button type="button" class="btn-apply" @click="fetch">Apply</button>
        </div>
      </div>
      <div v-if="data" class="statement-body">
        <div class="statement-summary">
          <div class="summary-item">
            <span class="summary-label">Account</span>
            <strong>{{ data.client && data.client.name }}</strong>
          </div>
          <div class="summary-item">
            <span class="summary-label">Opening balance</span>
            <strong>{{ formatMoney(data.opening_balance) }}</strong>
          </div>
        </div>
        <div class="table-wrap">
          <table class="data-table">
            <thead>
              <tr>
                <th>Date</th>
                <th>Type</th>
                <th>Ref</th>
                <th>Description</th>
                <th>Debit</th>
                <th>Credit</th>
                <th>Balance</th>
              </tr>
            </thead>
            <tbody>
              <tr v-for="(e, i) in data.entries" :key="i">
                <td>{{ e.date }}</td>
                <td>{{ e.type }}</td>
                <td>{{ e.ref }}</td>
                <td>{{ e.description }}</td>
                <td class="num">{{ e.debit ? formatMoney(e.debit) : '—' }}</td>
                <td class="num credit">{{ e.credit ? formatMoney(e.credit) : '—' }}</td>
                <td class="num balance">{{ formatMoney(e.balance) }}</td>
              </tr>
            </tbody>
          </table>
        </div>
        <div class="closing-balance">
          <span>Closing balance</span>
          <strong>{{ formatMoney(data.closing_balance) }}</strong>
        </div>
      </div>
      <div v-else class="empty-state">
        <p>Select date range and click Apply to load your statement.</p>
      </div>
    </div>
  </div>
</template>

<script>
export default {
  data() {
    return { data: null, fromDate: '', toDate: '' };
  },
  mounted() {
    this.fetch();
  },
  methods: {
    async fetch() {
      try {
        const { data } = await axios.get('/portal/statement', { params: { from_date: this.fromDate || undefined, to_date: this.toDate || undefined } });
        this.data = data;
      } catch (_) {
        this.data = null;
      }
    },
    formatMoney(n) {
      if (n == null) return '0.00';
      return Number(n).toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
    },
  },
};
</script>

<style scoped>
.portal-statement { padding-bottom: 2rem; }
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
.filters-bar { padding: 1rem 1.25rem; background: #f8fafc; border-bottom: 1px solid #e2e8f0; }
.filters-row { display: flex; align-items: flex-end; gap: 1rem; flex-wrap: wrap; }
.filter-group { display: flex; flex-direction: column; gap: 0.35rem; }
.filter-group label { font-size: 0.8rem; font-weight: 500; color: #64748b; }
.filter-input {
  padding: 0.5rem 0.75rem;
  border: 1px solid #cbd5e1;
  border-radius: 8px;
  font-size: 0.95rem;
  min-width: 140px;
}
.filter-input:focus { outline: none; border-color: #1e293b; }
.filter-sep { color: #94a3b8; padding-bottom: 0.5rem; }
.btn-apply {
  padding: 0.5rem 1.25rem;
  background: #1e293b;
  color: #fff;
  border: none;
  border-radius: 8px;
  font-size: 0.9rem;
  font-weight: 500;
  cursor: pointer;
  transition: background 0.2s;
}
.btn-apply:hover { background: #334155; }
.statement-body { padding: 1.25rem 1.5rem; }
.statement-summary {
  display: flex;
  gap: 2rem;
  margin-bottom: 1.25rem;
  padding-bottom: 1rem;
  border-bottom: 1px solid #e2e8f0;
}
.summary-item { display: flex; flex-direction: column; gap: 0.2rem; }
.summary-label { font-size: 0.8rem; color: #64748b; text-transform: uppercase; letter-spacing: 0.02em; }
.table-wrap { overflow-x: auto; margin: 1rem 0; }
.data-table { width: 100%; border-collapse: collapse; font-size: 0.9rem; }
.data-table th, .data-table td { padding: 0.65rem 0.75rem; text-align: left; border-bottom: 1px solid #e2e8f0; }
.data-table th { background: #f8fafc; font-weight: 600; color: #475569; }
.data-table .num { text-align: right; }
.data-table .credit { color: #059669; }
.data-table .balance { font-weight: 500; }
.closing-balance {
  margin-top: 1rem;
  padding-top: 1rem;
  border-top: 2px solid #e2e8f0;
  display: flex;
  justify-content: space-between;
  align-items: center;
  font-size: 1rem;
}
.closing-balance span { color: #64748b; }
.closing-balance strong { font-size: 1.1rem; color: #0f172a; }
.empty-state { padding: 2rem; text-align: center; color: #94a3b8; }
</style>
