<template>
  <div class="wc-gradient-stats">
    <div class="stats-dashboard">
      <div class="stat-card connection-status" :class="connectionStatusClass">
        <div class="stat-icon-wrapper">
          <i :class="connectionIcon" class="stat-icon"></i>
        </div>
        <div class="stat-content">
          <div class="stat-value-small connection-text">
            {{ connectionBadgeText }}
          </div>
          <div class="stat-label">{{ $t('Connection_Status') }}</div>
        </div>
        <div class="stat-decoration"></div>
      </div>
    </div>

    <b-card class="logs-overview-card shadow-sm">
      <template #header>
        <div class="d-flex align-items-center">
          <i class="i-File-Clipboard-Text-Image mr-2 text-primary"></i>
          <h5 class="mb-0 font-weight-bold">{{ $t('Last_5_Log_Entries') }}</h5>
        </div>
      </template>
      <b-table 
        :items="lastFiveLogs" 
        :fields="logFields" 
        small 
        responsive="sm"
        class="logs-table"
        thead-class="logs-table-header"
      >
        <template #cell(date)="{ item }">
          <div class="d-flex align-items-center">
            <i class="i-Calendar mr-2 text-muted"></i>
            {{ formatDate(item.created_at) }}
          </div>
        </template>
        <template #cell(action)="{ item }">
          <div class="d-flex align-items-center">
            <i class="i-Box mr-2 text-primary"></i>
            {{ formatAction(item.action) }}
          </div>
        </template>
        <template #cell(direction)="{ item }">
          <div class="d-flex align-items-center">
            <i :class="getDirectionIcon(item.action)" class="mr-2 text-info"></i>
            {{ formatDirection(item.action) }}
          </div>
        </template>
        <template #cell(status)="{ item }">
          <b-badge :variant="levelToVariant(item.level)" class="status-badge">
            <i :class="getStatusIcon(item.level)" class="mr-1"></i>
            {{ formatStatus(item.level) }}
          </b-badge>
        </template>
        <template #cell(message)="{ item }">
          <span class="log-message">{{ item.message }}</span>
        </template>
      </b-table>
    </b-card>
  </div>
</template>

<script>
import moment from 'moment';

export default {
  data() {
    return {
      connectionOk: null,
      logs: [],
      logFields: [
        { key: 'date', label: this.$t('date') },
        { key: 'action', label: this.$t('Action') },
        { key: 'direction', label: this.$t('Direction') },
        { key: 'status', label: this.$t('Status') },
        { key: 'message', label: this.$t('Message') },
      ],
    };
  },
  computed: {
    connectionBadgeVariant() { if (this.connectionOk === true) return 'success'; if (this.connectionOk === false) return 'danger'; return 'secondary'; },
    connectionBadgeText() { if (this.connectionOk === true) return this.$t('Connected'); if (this.connectionOk === false) return this.$t('Disconnected'); return this.$t('Unknown'); },
    lastSyncAtFromNow() { return this.last_sync_at ? moment(this.last_sync_at).fromNow() : null; },
    unsyncedCountDisplay() { return this.unsyncedCount != null ? this.unsyncedCount : '—'; },
    syncedProducts() { if (this.totalProducts == null || this.unsyncedCount == null) return null; return Math.max(0, (this.totalProducts || 0) - (this.unsyncedCount || 0)); },
    syncedProductsDisplay() { return this.syncedProducts != null ? this.syncedProducts : '—'; },
    lastFiveLogs() { const list = this.logs.slice(); list.sort((a,b)=>new Date(b.created_at)-new Date(a.created_at)); return list.slice(0,5); },
    connectionStatusClass() {
      if (this.connectionOk === true) return 'connected';
      if (this.connectionOk === false) return 'disconnected';
      return '';
    },
    connectionIcon() {
      if (this.connectionOk === true) return 'i-Check-Circle';
      if (this.connectionOk === false) return 'i-Close';
      return 'i-Question-Circle';
    },
  },
  methods: {
    load() {
      const p1 = axios.post('woocommerce/test-connection').then(({ data }) => { this.connectionOk = !!data.ok; }).catch(()=>{ this.connectionOk = false; });
      const p2 = axios.get('woocommerce/logs').then(({ data }) => { this.logs = data.data || []; });
      return Promise.all([p1,p2]);
    },
    formatDate(val) { return val ? moment(val).format('YYYY-MM-DD HH:mm') : ''; },
    formatAction(action) { if (!action) return ''; const key = String(action).split('.')[0]; if (key==='products') return this.$t('Product'); if (key==='orders') return this.$t('Order'); if (key==='stock') return this.$t('Stock'); return key; },
    formatDirection(action) { const key = String(action||'').split('.')[0]; if (key==='orders') return this.$t('WooCommerce_to_POS'); return this.$t('POS_to_WooCommerce'); },
    levelToVariant(level) { if (level==='error') return 'danger'; if (level==='warning') return 'warning'; return 'success'; },
    formatStatus(level) { if (level==='error') return this.$t('Failed'); if (level==='warning') return this.$t('Warning'); return this.$t('Success'); },
    getDirectionIcon(action) {
      const key = String(action||'').split('.')[0];
      return key === 'orders' ? 'i-Arrow-Left' : 'i-Arrow-Right';
    },
    getStatusIcon(level) {
      if (level === 'error') return 'i-Close';
      if (level === 'warning') return 'i-Information';
      return 'i-Check-Circle';
    },
  },
  created() { this.load().finally(() => { this.$emit('ready'); }); }
};
</script>
