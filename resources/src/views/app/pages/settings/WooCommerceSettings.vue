<template>
  <div class="main-content">
    <breadcumb :page="$t('WooCommerce_Settings')" :folder="$t('Settings')"/>
    <div v-if="loading" class="loading_page spinner spinner-primary mr-3"></div>

    <div v-else>
      <b-card no-body class="woocommerce-settings-card shadow-sm">
        <div class="woocommerce-header px-4 pt-4 pb-3">
          <div class="d-flex align-items-center justify-content-between">
            <div class="d-flex align-items-center">
              <div class="woocommerce-icon-wrapper mr-3">
                <i class="i-Shopping-Cart woocommerce-icon"></i>
              </div>
              <div>
                <h4 class="mb-1 font-weight-bold text-white">{{ $t('WooCommerce_Settings') }}</h4>
                <p class="mb-0 small text-white wc-header-subtitle">Manage your WooCommerce integration and synchronization</p>
              </div>
            </div>
            <div>
              <b-badge :variant="connectionBadgeVariant" class="connection-badge px-3 py-2">
                <i :class="connectionIcon" class="mr-2"></i>
                {{ connectionBadgeText }}
              </b-badge>
            </div>
          </div>
        </div>
        <b-tabs v-model="activeTab" @input="onTabChange" content-class="woocommerce-tabs-content position-relative" class="woocommerce-tabs">
          <div v-if="tabLoading" class="loading_page spinner spinner-primary mr-3"></div>
          <b-tab lazy>
            <template #title>
              <i class="i-Gear mr-2"></i>
              {{ $t('Settings') }}
            </template>
            <div v-show="!tabLoading" class="px-4 py-3">
              <SettingsTab @ready="onTabReady" @connection="onConnectionUpdate" @updated="onChildRefreshed" />
            </div>
          </b-tab>
          <b-tab lazy>
            <template #title>
              <i class="i-Bar-Code mr-2"></i>
              {{ $t('Products') }}
            </template>
            <div v-show="!tabLoading" class="px-4 py-3">
              <ProductsTab @ready="onTabReady" @refreshed="onChildRefreshed" />
            </div>
          </b-tab>
          <b-tab lazy>
            <template #title>
              <i class="i-Box mr-2"></i>
              {{ $t('Stock') }}
            </template>
            <div v-show="!tabLoading" class="px-4 py-3">
              <StockTab @ready="onTabReady" @refreshed="onChildRefreshed" @view-logs="switchToLogs" />
            </div>
          </b-tab>
          <b-tab lazy>
            <template #title>
              <i class="i-Folder mr-2"></i>
              {{ $t('Categories') }}
            </template>
            <div v-show="!tabLoading" class="px-4 py-3">
              <CategoriesTab @ready="onTabReady" @refreshed="onChildRefreshed" />
            </div>
          </b-tab>
          <b-tab lazy>
            <template #title>
              <i class="i-Tag mr-2"></i>
              {{ $t('Brands') }}
            </template>
            <div v-show="!tabLoading" class="px-4 py-3">
              <BrandsTab @ready="onTabReady" @refreshed="onChildRefreshed" />
            </div>
          </b-tab>
          <b-tab lazy>
            <template #title>
              <i class="i-User mr-2"></i>
              {{ $t('Customers') }}
            </template>
            <div v-show="!tabLoading" class="px-4 py-3">
              <CustomersTab @ready="onTabReady" @refreshed="onChildRefreshed" />
            </div>
          </b-tab>
          <b-tab lazy>
            <template #title>
              <i class="i-Shopping-Bag mr-2"></i>
              {{ $t('Orders') }}
            </template>
            <div v-show="!tabLoading" class="px-4 py-3">
              <OrdersTab @ready="onTabReady" />
            </div>
          </b-tab>
          <b-tab lazy>
            <template #title>
              <i class="i-File-Clipboard-Text-Image mr-2"></i>
              {{ $t('View_Logs') }}
            </template>
            <div v-show="!tabLoading" class="px-4 py-3">
              <LogsTab @ready="onTabReady" />
            </div>
          </b-tab>
        </b-tabs>
      </b-card>

      <!-- Log details viewer -->
      <b-modal id="log-detail" v-model="selectedLog" :title="$t('Log_Details')" hide-footer class="log-detail-modal">
        <div v-if="selectedLog" class="log-detail-content">
          <div class="log-detail-item mb-3">
            <label class="text-muted small mb-1 d-block">{{ $t('date') }}</label>
            <p class="mb-0 font-weight-semibold">{{ formatDate(selectedLog.created_at) }}</p>
          </div>
          <div class="log-detail-item mb-3">
            <label class="text-muted small mb-1 d-block">{{ $t('Action') }}</label>
            <p class="mb-0 font-weight-semibold">{{ selectedLog.action }}</p>
          </div>
          <div class="log-detail-item mb-3">
            <label class="text-muted small mb-1 d-block">{{ $t('Level') }}</label>
            <b-badge :variant="levelToVariant(selectedLog.level)">{{ selectedLog.level }}</b-badge>
          </div>
          <div class="log-detail-item mb-3">
            <label class="text-muted small mb-1 d-block">{{ $t('Message') }}</label>
            <p class="mb-0">{{ selectedLog.message }}</p>
          </div>
          <hr>
          <div class="log-detail-item">
            <label class="text-muted small mb-2 d-block"><strong>{{ $t('Context') }}</strong></label>
            <pre class="log-context">{{ stringify(selectedLog.context) }}</pre>
          </div>
        </div>
      </b-modal>
    </div>
  </div>
</template>

<script>
import moment from 'moment';

export default {
  metaInfo: { title: 'WooCommerce Settings' },
  components: {
    SettingsTab: () => import(/* webpackChunkName: "woo-settings-tab" */ './woocommerce/SettingsTab.vue'),
    ProductsTab: () => import(/* webpackChunkName: "woo-products-tab" */ './woocommerce/ProductsTab.vue'),
    StockTab: () => import(/* webpackChunkName: "woo-stock-tab" */ './woocommerce/StockTab.vue'),
    CategoriesTab: () => import(/* webpackChunkName: "woo-categories-tab" */ './woocommerce/CategoriesTab.vue'),
    BrandsTab: () => import(/* webpackChunkName: "woo-brands-tab" */ './woocommerce/BrandsTab.vue'),
    CustomersTab: () => import(/* webpackChunkName: "woo-customers-tab" */ './woocommerce/CustomersTab.vue'),
    OrdersTab: () => import(/* webpackChunkName: "woo-orders-tab" */ './woocommerce/OrdersTab.vue'),
    LogsTab: () => import(/* webpackChunkName: "woo-logs-tab" */ './woocommerce/LogsTab.vue'),
  },
  data() {
    return {
      loading: true,
      connectionOk: null,
      totalProducts: null,
      unsyncedCount: null,
      activeTab: 0,
      tabLoading: true,
    };
  },
  computed: {
    connectionBadgeVariant() {
      if (this.connectionOk === true) return 'success';
      if (this.connectionOk === false) return 'danger';
      return 'secondary';
    },
    connectionBadgeText() {
      if (this.connectionOk === true) return this.$t('Connected');
      if (this.connectionOk === false) return this.$t('Disconnected');
      return this.$t('Unknown');
    },
    connectionIcon() {
      if (this.connectionOk === true) return 'i-Check-Circle';
      if (this.connectionOk === false) return 'i-Close-Circle';
      return 'i-Question-Circle';
    },
  },
  methods: {
    onTabChange() { this.tabLoading = true; },
    onTabReady() {
      this.tabLoading = false;
    },
    switchToLogs() {
      // Tabs order: Settings=0, Products=1, Stock=2, Categories=3, Brands=4, Customers=5, Orders=6, Logs=7
      this.activeTab = 7;
    },
    fetchCounts() {
      axios.get('products', { params: { limit: 1 } }).then(({ data }) => {
        this.totalProducts = data.totalRows != null ? data.totalRows : null;
      }).catch(() => {
        this.totalProducts = null;
      });

      axios.get('woocommerce/unsynced-count').then(({ data }) => {
        this.unsyncedCount = data.count;
      }).catch(() => {
        this.unsyncedCount = null;
      }).finally(() => {
        this.loading = false;
      });
    },
    testConnection() {
      axios.post('woocommerce/test-connection').then(({ data }) => {
        this.connectionOk = !!data.ok;
      }).catch(() => {
        this.connectionOk = false;
      });
    },
    onConnectionUpdate(val) {
      this.connectionOk = val;
    },
    onChildRefreshed() {
      this.fetchCounts();
      this.testConnection();
    },
    levelToVariant(level) {
      if (level === 'error') return 'danger';
      if (level === 'warning') return 'warning';
      return 'success';
    },
    formatDate(date) {
      return date ? moment(date).format('YYYY-MM-DD HH:mm') : '';
    },
    stringify(obj) {
      return JSON.stringify(obj, null, 2);
    },
  },
  created() {
    this.fetchCounts();
    this.testConnection();
  }
};
</script>
