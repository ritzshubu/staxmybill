<template>
  <div class="wc-gradient-stats">
    <b-tabs v-model="activeMiniTab" content-class="mt-3">
      <!-- Stocky -> WooCommerce -->
      <b-tab active>
        <template #title>
          <i class="i-Arrow-Right mr-2"></i>
          Stocky → WooCommerce
        </template>

        <div class="stats-dashboard">
          <div class="stat-card total-categories">
            <div class="stat-icon-wrapper">
              <i class="i-Folder stat-icon"></i>
            </div>
            <div class="stat-content">
              <div class="stat-value">{{ totalCategoriesDisplay }}</div>
              <div class="stat-label">{{ $t('Total_Categories') }}</div>
            </div>
            <div class="stat-decoration"></div>
          </div>

          <div class="stat-card synced-categories">
            <div class="stat-icon-wrapper">
              <i class="i-Check-2 stat-icon"></i>
            </div>
            <div class="stat-content">
              <div class="stat-value">{{ syncedCategoriesDisplay }}</div>
              <div class="stat-label">{{ $t('Synced_Categories') }}</div>
            </div>
            <div class="stat-decoration"></div>
          </div>

          <div class="stat-card unsynced-categories">
            <div class="stat-icon-wrapper">
              <i class="i-Pause stat-icon"></i>
            </div>
            <div class="stat-content">
              <div class="stat-value">{{ unsyncedCountDisplay }}</div>
              <div class="stat-label">{{ $t('Not_Synced') }}</div>
            </div>
            <div class="stat-decoration"></div>
          </div>
        </div>

        <b-card class="action-card shadow-sm">
          <div class="d-flex flex-wrap align-items-center">
            <b-button
              variant="info"
              class="btn-action-primary mr-3 mb-2 d-inline-flex align-items-center"
              @click="manualSync('push', false)"
              :disabled="syncing"
            >
              <template v-if="!syncing">
                <i class="i-Play-Button mr-2"></i>
                {{ $t('Run_Manual_Sync_Now') }}
              </template>
              <template v-else>
                <span class="mini-spinner mr-2"></span>
                {{ $t('Syncing') }}
              </template>
            </b-button>
            <b-button variant="danger" size="sm" class="btn-action-danger mr-2 mb-2" :disabled="resetting" @click="resetSync">
              <i class="i-Reset mr-1"></i>
              <span v-if="!resetting">{{ $t('Reset_Sync_State') }}</span>
              <span v-else>{{ $t('Resetting') }}...</span>
            </b-button>
          </div>
        </b-card>
      </b-tab>

      <!-- WooCommerce -> Stocky -->
      <b-tab>
        <template #title>
          <i class="i-Arrow-Left mr-2"></i>
          WooCommerce → Stocky
        </template>

        <div class="stats-dashboard">
          <div class="stat-card total-categories">
            <div class="stat-icon-wrapper">
              <i class="i-Folder stat-icon"></i>
            </div>
            <div class="stat-content">
              <div class="stat-value">{{ pullStats.total_woo != null ? pullStats.total_woo : '—' }}</div>
              <div class="stat-label">Total in WooCommerce</div>
            </div>
            <div class="stat-decoration"></div>
          </div>

          <div class="stat-card synced-categories">
            <div class="stat-icon-wrapper">
              <i class="i-Check-2 stat-icon"></i>
            </div>
            <div class="stat-content">
              <div class="stat-value">{{ pullStats.imported != null ? pullStats.imported : '—' }}</div>
              <div class="stat-label">Imported to Stocky</div>
            </div>
            <div class="stat-decoration"></div>
          </div>

          <div class="stat-card unsynced-categories">
            <div class="stat-icon-wrapper">
              <i class="i-Download stat-icon"></i>
            </div>
            <div class="stat-content">
              <div class="stat-value">{{ pullStats.not_imported != null ? pullStats.not_imported : '—' }}</div>
              <div class="stat-label">Not Yet Imported</div>
            </div>
            <div class="stat-decoration"></div>
          </div>
        </div>

        <b-card class="action-card shadow-sm">
          <div class="d-flex flex-wrap align-items-center">
            <b-button
              variant="success"
              class="btn-action-secondary mr-3 mb-2 d-inline-flex align-items-center"
              @click="manualSync('pull', false)"
              :disabled="syncing"
            >
              <template v-if="!syncing">
                <i class="i-Play-Button mr-2"></i>
                Sync WooCommerce to Stocky
              </template>
              <template v-else>
                <span class="mini-spinner mr-2"></span>
                {{ $t('Syncing') }}
              </template>
            </b-button>
            <b-button variant="danger" size="sm" class="btn-action-danger mr-2 mb-2" :disabled="resetting" @click="resetSync">
              <i class="i-Reset mr-1"></i>
              <span v-if="!resetting">{{ $t('Reset_Sync_State') }}</span>
              <span v-else>{{ $t('Resetting') }}...</span>
            </b-button>
          </div>
        </b-card>
      </b-tab>
    </b-tabs>
  </div>
</template>

<script>
import moment from 'moment';

export default {
  data() {
    return {
      activeMiniTab: 0,
      syncing: false,
      resetting: false,
      totalCategories: null,
      unsyncedCount: null,
      pullStats: { total_woo: null, imported: null, not_imported: null },
    };
  },
  computed: {
    totalCategoriesDisplay() { return this.totalCategories != null ? this.totalCategories : '—'; },
    unsyncedCountDisplay() { return this.unsyncedCount != null ? this.unsyncedCount : '—'; },
    syncedCategories() { if (this.totalCategories == null || this.unsyncedCount == null) return null; return Math.max(0, (this.totalCategories || 0) - (this.unsyncedCount || 0)); },
    syncedCategoriesDisplay() { return this.syncedCategories != null ? this.syncedCategories : '—'; },
    unsyncedAvailable() { return this.unsyncedCount != null && this.unsyncedCount > 0; },
  },
  methods: {
    load() {
      const p1 = axios.get('categories', { params: { limit: 1 } }).then(({ data }) => { this.totalCategories = data.totalRows != null ? data.totalRows : null; });
      const p2 = axios.get('woocommerce/categories/unsynced-count').then(({ data }) => { this.unsyncedCount = data.count; });
      const p3 = this.loadPullStats();
      return Promise.all([p1,p2,p3]);
    },
    loadPullStats() {
      return axios.get('woocommerce/categories/pull-stats')
        .then(({ data }) => {
          this.pullStats = {
            total_woo: data.total_woo != null ? data.total_woo : null,
            imported: data.imported != null ? data.imported : 0,
            not_imported: data.not_imported != null ? data.not_imported : null,
          };
        })
        .catch(() => {
          this.pullStats = { total_woo: null, imported: null, not_imported: null };
        });
    },
    manualSync(mode, onlyUnsynced) {
      this.syncing = true;
      const m = mode === 'pull' ? 'pull' : 'push';
      let url = `woocommerce/sync/categories?mode=${m}`;
      if (m === 'push' && onlyUnsynced) url += '&only_unsynced=1';
      axios.post(url).then(({ data }) => {
        if (data.ok) this.toast('success', this.$t('Sync_Completed')); else this.toast('danger', this.$t('Sync_Failed'));
      }).catch(() => {
        this.toast('danger', this.$t('Sync_Failed'));
      }).finally(() => {
        this.syncing = false;
        this.load();
        this.$emit('refreshed');
      });
    },
    toast(variant, msg) { this.$root.$bvToast.toast(msg, { title: this.$t('WooCommerce'), variant, solid: true }); },
    resetSync() {
      if (this.resetting) return;
      this.resetting = true;
      axios.post('woocommerce/reset-categories-sync')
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
  created() { this.load().finally(() => { this.$emit('ready'); }); }
};
</script>
