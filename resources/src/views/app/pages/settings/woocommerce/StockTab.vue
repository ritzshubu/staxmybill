<template>
  <div class="wc-gradient-stats">
    <div class="stats-dashboard">
      <div class="stat-card in-stock">
        <div class="stat-icon-wrapper">
          <i class="i-Check-2 stat-icon"></i>
        </div>
        <div class="stat-content">
          <div class="stat-value">{{ metrics.in_stock }}</div>
          <div class="stat-label">{{ $t('In_Stock') }}</div>
        </div>
        <div class="stat-decoration"></div>
      </div>

      <div class="stat-card out-stock">
        <div class="stat-icon-wrapper">
          <i class="i-Close stat-icon"></i>
        </div>
        <div class="stat-content">
          <div class="stat-value">{{ metrics.out_stock }}</div>
          <div class="stat-label">{{ $t('Out_of_Stock') }}</div>
        </div>
        <div class="stat-decoration"></div>
      </div>
    </div>

    <b-card class="action-card shadow-sm">
      <div class="d-flex flex-wrap align-items-center">
        <b-button variant="primary" class="btn-action-primary mr-3 mb-2 d-inline-flex align-items-center" @click="syncStock" :disabled="syncing">
          <template v-if="!syncing">
            <i class="i-Play-Button mr-2"></i>
            {{ $t('Sync_Stock_Now') }}
          </template>
          <template v-else>
            <span class="mini-spinner mr-2"></span>
            {{ $t('Syncing') }}
          </template>
        </b-button>
        <b-button v-if="syncing && token" variant="warning" size="sm" class="btn-action-warning mr-2 mb-2" :disabled="stopping" @click="stopStock">
          <i class="i-Stop mr-1"></i>
          <span v-if="!stopping">{{ $t('Stop') || 'Stop' }}</span>
          <span v-else>{{ $t('Stopping') || 'Stopping' }}...</span>
        </b-button>
        <b-button variant="danger" size="sm" class="btn-action-danger mr-2 mb-2" :disabled="resetting" @click="resetSync">
          <i class="i-Reset mr-1"></i>
          <span v-if="!resetting">{{ $t('Reset_Sync_State') }}</span>
          <span v-else>{{ $t('Resetting') }}...</span>
        </b-button>
        <b-button variant="outline-secondary" class="ml-auto mb-2 btn-action-refresh" size="sm" @click="$emit('refreshed')">
          <i class="i-Reload mr-1"></i>
          {{ $t('Refresh') }}
        </b-button>
      </div>
    </b-card>

    <b-card v-if="syncing && !progress.finished" class="progress-card shadow-sm">
      <div class="progress-header mb-3">
        <h6 class="mb-0 font-weight-bold">
          <i class="i-Loading-3 mr-2 text-primary"></i>
          {{ $t('Syncing_Products') }}
        </h6>
      </div>
      <b-progress :value="displayPercentage" :max="100" height="32px" show-progress animated class="progress-modern mb-3">
        <span class="progress-text">
          {{ displayPercentage }}%
          <span v-if="displayTotal > 0"> ({{ displayProcessed }}/{{ displayTotal }})</span>
        </span>
      </b-progress>
      <div class="progress-details" v-if="progress.failed_products > 0">
        <div class="progress-detail-item">
          <i class="i-Close mr-2 text-danger"></i>
          <span class="text-danger">{{ $t('Errors') }}: {{ progress.failed_products }}</span>
          <b-link @click="$emit('view-logs')" class="ml-2">
            <i class="i-File-Clipboard-Text-Image mr-1"></i>
            {{ $t('View_Logs') }}
          </b-link>
        </div>
      </div>
    </b-card>
  </div>
</template>

<script>
import moment from 'moment';
export default {
  data() {
    return {
      syncing: false,
      stopping: false,
      refreshing: false,
      resetting: false,
      token: '',
      poller: null,
      progress: { total_products: 0, processed: 0, synced_products: 0, failed_products: 0, percentage: 0 },
      metrics: { in_stock: 0, out_stock: 0, last_sync: null },
      autoSync: false,
    };
  },
  computed: {
    displayTotal() {
      const v = Number(this.progress?.total_products ?? 0);
      return Number.isFinite(v) ? v : 0;
    },
    displayProcessed() {
      const direct = Number(this.progress?.processed);
      if (Number.isFinite(direct) && direct > 0) return direct;
      const s = Number(this.progress?.synced_products ?? 0);
      const f = Number(this.progress?.failed_products ?? 0);
      const p = (Number.isFinite(s) ? s : 0) + (Number.isFinite(f) ? f : 0);
      return p;
    },
    displayPercentage() {
      const direct = Number(this.progress?.percentage);
      if (Number.isFinite(direct) && direct > 0) return Math.max(0, Math.min(100, direct));
      const total = this.displayTotal;
      const processed = this.displayProcessed;
      if (!total) return 0;
      return Math.max(0, Math.min(100, Math.floor((processed / total) * 100)));
    },
  },
  methods: {
    load() {
      return this.fetchMetrics();
    },
    fetchMetrics() {
      return axios.get('woocommerce/stock-metrics').then(({ data }) => {
        this.metrics = data || { in_stock: 0, out_stock: 0, last_sync: null };
      }).catch(() => { this.metrics = { in_stock: 0, out_stock: 0, last_sync: null }; });
    },
    syncStock() {
      if (this.syncing) return;
      this.syncing = true;
      this.stopping = false;
      this.refreshing = false;
      this.lastProgressSignature = '';
      this.lastProgressChangeAt = Date.now();
      this.progress = { total_products: 0, processed: 0, synced_products: 0, failed_products: 0, percentage: 0 };
      axios.post('woocommerce/sync/stock').then(({ data }) => {
        if (data.ok && data.token) {
          this.token = data.token;
          this.startPolling();
        } else {
          this.toast('danger', this.$t('Sync_Failed'));
          this.syncing = false;
        }
      }).catch(() => { this.toast('danger', this.$t('Sync_Failed')); this.syncing = false; });
    },
    stopStock() {
      if (!this.token || this.stopping) return;
      this.stopping = true;
      axios.post('woocommerce/sync/stock/stop', { token: this.token })
        .catch(() => {})
        .finally(() => {
          // Let polling observe finished/cancelled state.
          this.stopping = false;
        });
    },
    startPolling() {
      if (this.poller) clearInterval(this.poller);
      this.poller = setInterval(this.fetchProgress, 5000);
      this.fetchProgress();
    },
    fetchProgress() {
      if (this.refreshing) return;
      if (!this.token) {
        this.syncing = false;
        if (this.poller) {
          clearInterval(this.poller);
          this.poller = null;
        }
        return;
      }
      this.refreshing = true;
      axios.get('woocommerce/sync/stock/progress', { params: { token: this.token } }).then(({ data }) => {
        if (data && data.state) {
          this.progress = data.state;

          if (this.progress.finished) {
            clearInterval(this.poller);
            this.poller = null;
            this.token = '';
            this.syncing = false;
            this.progress = { total_products: 0, processed: 0, synced_products: 0, failed_products: 0, percentage: 0 };
            const hadError = !!(data.state && data.state.error);
            this.toast(hadError ? 'danger' : 'success', hadError ? this.$t('Sync_Failed') : this.$t('Sync_Completed'));
            this.fetchMetrics();
            this.$emit('refreshed');
          }
        } else {
          // Token expired or invalid, stop polling
          clearInterval(this.poller);
          this.poller = null;
          this.token = '';
          this.syncing = false;
          this.progress = { total_products: 0, processed: 0, synced_products: 0, failed_products: 0, percentage: 0 };
        }
      }).catch(() => {
        // On error, stop polling and reset state
        clearInterval(this.poller);
        this.poller = null;
        this.token = '';
        this.syncing = false;
        this.progress = { total_products: 0, processed: 0, synced_products: 0, failed_products: 0, percentage: 0 };
      }).finally(() => { this.refreshing = false; });
    },
    
    toast(variant, msg) { this.$root.$bvToast.toast(msg, { title: this.$t('WooCommerce'), variant, solid: true }); },
    formatDate(v) { return v ? moment(v).format('YYYY-MM-DD HH:mm') : ''; },
    resetSync() {
      if (this.resetting) return;
      this.resetting = true;
      axios.post('woocommerce/reset-stock-sync')
        .then(() => {
          this.toast('success', this.$t('Successfully_Updated'));
          this.load();
          this.$emit('refreshed');
        })
        .catch(() => {
          this.toast('danger', this.$t('Sync_Failed'));
        })
        .finally(() => {
          this.resetting = false;
        });
    },
  },
  created() {
    // Reset any stale state on component creation
    this.syncing = false;
    this.token = '';
    if (this.poller) {
      clearInterval(this.poller);
      this.poller = null;
    }
    this.progress = { total_products: 0, synced_products: 0, failed_products: 0, percentage: 0 };
    this.load().finally(() => { this.$emit('ready'); });
  },
  beforeDestroy() {
    if (this.poller) {
      clearInterval(this.poller);
      this.poller = null;
    }
  }
};
</script>
