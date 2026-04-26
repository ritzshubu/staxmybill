<template>
  <div class="portal-dashboard portal-page full-page">
    <!-- Loading -->
    <div v-if="loading" class="dashboard-loading">
      <div class="spinner"></div>
      <p>Loading your dashboard...</p>
    </div>

    <template v-else>
      <!-- Page header -->
      <header class="dashboard-header">
        <h1 class="dashboard-title">Dashboard</h1>
        <p class="dashboard-subtitle">Here’s your account overview</p>
      </header>

      <!-- Stats grid -->
      <section class="stats-section">
        <div class="stats-grid">
          <div class="stat-card">
            <div class="stat-icon stat-icon-invoices">📄</div>
            <div class="stat-body">
              <span class="stat-value">{{ stats.total_invoices || 0 }}</span>
              <span class="stat-label">Total Invoices</span>
            </div>
          </div>
          <div class="stat-card">
            <div class="stat-icon stat-icon-total">💰</div>
            <div class="stat-body">
              <span class="stat-value">{{ formatMoney(stats.total_amount) }}</span>
              <span class="stat-label">Total Amount</span>
            </div>
          </div>
          <div class="stat-card">
            <div class="stat-icon stat-icon-paid">✓</div>
            <div class="stat-body">
              <span class="stat-value">{{ formatMoney(stats.total_paid) }}</span>
              <span class="stat-label">Total Paid</span>
            </div>
          </div>
          <div class="stat-card stat-card-highlight">
            <div class="stat-icon stat-icon-due">!</div>
            <div class="stat-body">
              <span class="stat-value">{{ formatMoney(stats.total_due) }}</span>
              <span class="stat-label">Amount Due</span>
            </div>
          </div>
        </div>
      </section>

      <!-- Quick links -->
      <section class="quick-links-section">
        <h2 class="section-title">Quick actions</h2>
        <div class="quick-links">
          <router-link to="/invoices" class="quick-link-card">
            <span class="quick-link-icon">📋</span>
            <span class="quick-link-label">View all invoices</span>
          </router-link>
          <router-link to="/payments" class="quick-link-card">
            <span class="quick-link-icon">💳</span>
            <span class="quick-link-label">Payments</span>
          </router-link>
          <router-link to="/statement" class="quick-link-card">
            <span class="quick-link-icon">📊</span>
            <span class="quick-link-label">Account statement</span>
          </router-link>
        </div>
      </section>

      <!-- Two columns: Recent Invoices + Recent Payments -->
      <div class="dashboard-grid">
        <!-- Recent Invoices -->
        <section class="dashboard-card">
          <div class="card-head">
            <h2 class="section-title">Recent invoices</h2>
            <router-link to="/invoices" class="link-all">View all</router-link>
          </div>
          <div class="card-body">
            <table class="data-table">
              <thead>
                <tr>
                  <th>Ref</th>
                  <th>Date</th>
                  <th>Total</th>
                  <th>Paid</th>
                  <th>Due</th>
                  <th>Status</th>
                  <th></th>
                </tr>
              </thead>
              <tbody>
                <tr v-for="inv in recentInvoices" :key="inv.id">
                  <td>
                    <router-link :to="`/invoices/${inv.id}`" class="link-ref">{{ inv.Ref }}</router-link>
                  </td>
                  <td>{{ inv.date }}</td>
                  <td>{{ formatMoney(inv.GrandTotal) }}</td>
                  <td>{{ formatMoney(inv.paid_amount) }}</td>
                  <td>{{ formatMoney(inv.due) }}</td>
                  <td>
                    <span :class="'badge badge-' + badgeClass(inv.payment_status)">{{ inv.payment_status }}</span>
                  </td>
                  <td>
                    <a :href="`/api/portal/invoices/${inv.id}/pdf`" target="_blank" rel="noopener" class="btn-pdf">PDF</a>
                  </td>
                </tr>
                <tr v-if="!recentInvoices.length">
                  <td colspan="7" class="empty-cell">No invoices yet</td>
                </tr>
              </tbody>
            </table>
          </div>
        </section>

        <!-- Recent Payments -->
        <section class="dashboard-card">
          <div class="card-head">
            <h2 class="section-title">Recent payments</h2>
            <router-link to="/payments" class="link-all">View all</router-link>
          </div>
          <div class="card-body">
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
                <tr v-for="pay in recentPayments" :key="pay.id + '-' + (pay.payment_type || '')">
                  <td>{{ pay.date }}</td>
                  <td>{{ pay.Ref }}</td>
                  <td>{{ pay.Sale_Ref || '—' }}</td>
                  <td>{{ pay.payment_method || '—' }}</td>
                  <td>{{ formatMoney(pay.montant) }}</td>
                </tr>
                <tr v-if="!recentPayments.length">
                  <td colspan="5" class="empty-cell">No payments yet</td>
                </tr>
              </tbody>
            </table>
          </div>
        </section>
      </div>
    </template>
  </div>
</template>

<script>
export default {
  data() {
    return {
      loading: true,
      stats: {},
      recentInvoices: [],
      recentPayments: [],
    };
  },
  mounted() {
    this.fetch();
  },
  methods: {
    async fetch() {
      this.loading = true;
      try {
        const [dashboardRes, paymentsRes] = await Promise.all([
          axios.get('/portal/dashboard'),
          axios.get('/portal/payments', { params: { limit: 5, page: 1 } }),
        ]);
        const data = dashboardRes.data;
        this.stats = data;
        this.recentInvoices = data.recent_invoices || [];
        this.recentPayments = (paymentsRes.data && paymentsRes.data.payments) || [];
      } catch (_) {
        this.stats = {};
        this.recentInvoices = [];
        this.recentPayments = [];
      }
      this.loading = false;
    },
    formatMoney(n) {
      if (n == null) return '0.00';
      return Number(n).toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
    },
    badgeClass(status) {
      if (!status) return 'pending';
      const s = (status + '').toLowerCase();
      if (s === 'paid' || s === 'completed') return 'paid';
      return 'pending';
    },
  },
};
</script>

<style scoped>
.portal-dashboard.full-page {
  min-height: 60vh;
  padding-bottom: 2rem;
}

.dashboard-loading {
  display: flex;
  flex-direction: column;
  align-items: center;
  justify-content: center;
  min-height: 40vh;
  color: #64748b;
}
.dashboard-loading .spinner {
  width: 40px;
  height: 40px;
  border: 3px solid #e2e8f0;
  border-top-color: #1e293b;
  border-radius: 50%;
  animation: spin 0.8s linear infinite;
}
.dashboard-loading p {
  margin-top: 1rem;
  font-size: 0.95rem;
}
@keyframes spin {
  to { transform: rotate(360deg); }
}

.dashboard-header {
  margin-bottom: 1.75rem;
}
.dashboard-title {
  font-size: 1.75rem;
  font-weight: 700;
  color: #0f172a;
  margin: 0 0 0.25rem 0;
}
.dashboard-subtitle {
  font-size: 1rem;
  color: #64748b;
  margin: 0;
}

/* Stats */
.stats-section {
  margin-bottom: 2rem;
}
.stats-grid {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
  gap: 1rem;
}
.stat-card {
  background: #fff;
  border-radius: 10px;
  padding: 1.25rem;
  box-shadow: 0 1px 3px rgba(0, 0, 0, 0.06);
  border: 1px solid #e2e8f0;
  display: flex;
  align-items: center;
  gap: 1rem;
}
.stat-card-highlight {
  border-left: 4px solid #1e293b;
  background: linear-gradient(to right, #f8fafc 0%, #fff 100%);
}
.stat-icon {
  width: 48px;
  height: 48px;
  border-radius: 10px;
  display: flex;
  align-items: center;
  justify-content: center;
  font-size: 1.5rem;
  flex-shrink: 0;
}
.stat-icon-invoices { background: #dbeafe; color: #1d4ed8; }
.stat-icon-total { background: #fef3c7; color: #b45309; }
.stat-icon-paid { background: #d1fae5; color: #047857; }
.stat-icon-due { background: #fee2e2; color: #b91c1c; }
.stat-body {
  display: flex;
  flex-direction: column;
  gap: 0.25rem;
}
.stat-value {
  font-size: 1.35rem;
  font-weight: 700;
  color: #0f172a;
}
.stat-label {
  font-size: 0.85rem;
  color: #64748b;
}

/* Quick links */
.quick-links-section {
  margin-bottom: 2rem;
}
.section-title {
  font-size: 1.1rem;
  font-weight: 600;
  color: #0f172a;
  margin: 0 0 0.75rem 0;
}
.quick-links {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(160px, 1fr));
  gap: 1rem;
}
.quick-link-card {
  display: flex;
  flex-direction: column;
  align-items: center;
  gap: 0.5rem;
  padding: 1.25rem 1rem;
  background: #fff;
  border: 1px solid #e2e8f0;
  border-radius: 10px;
  text-decoration: none;
  color: #334155;
  font-weight: 500;
  transition: border-color 0.2s, box-shadow 0.2s;
}
.quick-link-card:hover {
  border-color: #1e293b;
  box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
  color: #0f172a;
}
.quick-link-icon {
  font-size: 1.75rem;
}
.quick-link-label {
  font-size: 0.9rem;
  text-align: center;
}

/* Dashboard grid: two cards side by side */
.dashboard-grid {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(320px, 1fr));
  gap: 1.5rem;
}
.dashboard-card {
  background: #fff;
  border-radius: 10px;
  border: 1px solid #e2e8f0;
  box-shadow: 0 1px 3px rgba(0, 0, 0, 0.06);
  overflow: hidden;
}
.card-head {
  display: flex;
  align-items: center;
  justify-content: space-between;
  padding: 1rem 1.25rem;
  background: #f8fafc;
  border-bottom: 1px solid #e2e8f0;
}
.card-head .section-title {
  margin: 0;
}
.link-all {
  font-size: 0.9rem;
  color: #1e40af;
  text-decoration: none;
  font-weight: 500;
}
.link-all:hover {
  text-decoration: underline;
}
.card-body {
  padding: 0;
}
.data-table {
  width: 100%;
  border-collapse: collapse;
  font-size: 0.9rem;
}
.data-table th,
.data-table td {
  padding: 0.75rem 1rem;
  text-align: left;
  border-bottom: 1px solid #e2e8f0;
}
.data-table th {
  background: #f8fafc;
  font-weight: 600;
  color: #475569;
}
.data-table tbody tr:last-child td {
  border-bottom: none;
}
.data-table tbody tr:hover {
  background: #fafafa;
}
.empty-cell {
  color: #94a3b8;
  font-style: italic;
  padding: 1.25rem !important;
}
.link-ref {
  color: #1e40af;
  text-decoration: none;
  font-weight: 500;
}
.link-ref:hover {
  text-decoration: underline;
}
.btn-pdf {
  font-size: 0.85rem;
  color: #1e40af;
  text-decoration: none;
}
.btn-pdf:hover {
  text-decoration: underline;
}
.badge {
  padding: 0.25rem 0.5rem;
  border-radius: 4px;
  font-size: 0.75rem;
  font-weight: 500;
}
.badge-paid {
  background: #d1fae5;
  color: #065f46;
}
.badge-pending,
.badge-unpaid {
  background: #fef3c7;
  color: #92400e;
}
</style>
