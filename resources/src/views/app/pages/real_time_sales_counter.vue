<template>
  <div class="main-content">
    <breadcumb :page="$t('Real_time_Sales_Counter')" folder="" />

    <div v-if="loading" class="loading_page spinner spinner-primary mr-3"></div>

    <div
      v-else-if="!loading && currentUserPermissions && currentUserPermissions.includes('real_time_sales_counter')"
      class="real-time-sales-counter-page"
    >
      <!-- Header with Live badge -->
      <div class="rts-header mb-4">
        <div class="rts-header-inner">
          <div class="rts-title-row">
            <h1 class="rts-title">{{ $t('Real_time_Sales_Counter') }}</h1>
            <span class="rts-live-badge">
              <span class="rts-live-dot"></span>
              {{ $t('Live') }}
            </span>
          </div>
          <p class="rts-subtitle">{{ $t('Real_time_Sales_Counter_Help') }}</p>
        </div>
      </div>

      <!-- Stats cards -->
      <b-row class="rts-cards-row">
        <b-col md="4" class="mb-4 mb-md-0">
          <div class="rts-card rts-card-count">
            <div class="rts-card-icon">
              <i class="i-Full-Cart"></i>
            </div>
            <div class="rts-card-body">
              <p class="rts-card-label">{{ $t('Sales_today') }}</p>
              <div class="rts-card-value">{{ todayCount }}</div>
              <p v-if="todayCount === 0" class="rts-card-hint">{{ $t('No_sales_today') }}</p>
            </div>
          </div>
        </b-col>
        <b-col md="4" class="mb-4 mb-md-0">
          <div class="rts-card rts-card-total">
            <div class="rts-card-icon">
              <i class="i-Dollar"></i>
            </div>
            <div class="rts-card-body">
              <p class="rts-card-label">{{ $t('Total_Today') }}</p>
              <div class="rts-card-value rts-card-value--price">
                {{ formatPriceWithSymbol(currentUser && currentUser.currency, todayTotal, 2) }}
              </div>
            </div>
          </div>
        </b-col>
        <b-col md="4">
          <div class="rts-card rts-card-last">
            <div class="rts-card-icon">
              <i class="i-Clock"></i>
            </div>
            <div class="rts-card-body">
              <p class="rts-card-label">{{ $t('Last_Sale') }}</p>
              <div class="rts-card-value rts-card-value--time">{{ lastSaleAt }}</div>
            </div>
          </div>
        </b-col>
      </b-row>

      <!-- Refresh info -->
      <div class="rts-footer">
        <span class="rts-refresh-text">
          {{ $t('Updates_every') }} {{ refreshSeconds }} {{ $t('Seconds') }}
        </span>
      </div>
    </div>

    <!-- No permission -->
    <div v-else class="rts-no-access">
      <div class="rts-no-access-card">
        <div class="rts-no-access-icon">
          <i class="i-Lock-2"></i>
        </div>
        <h5 class="rts-no-access-title">{{ $t('No_permission') }}</h5>
        <p class="rts-no-access-text">{{ $t('You_do_not_have_access_to_this_page') }}</p>
      </div>
    </div>
  </div>
</template>

<script>
import { mapGetters } from "vuex";

export default {
  metaInfo: { title: "Real-time Sales Counter" },
  data() {
    return {
      loading: true,
      todayCount: 0,
      todayTotal: 0,
      lastSaleAt: "—",
      refreshSeconds: 30,
      refreshTimer: null,
    };
  },
  computed: {
    ...mapGetters(["currentUserPermissions", "currentUser"]),
  },
  methods: {
    formatPriceWithSymbol(symbol, number, dec) {
      const n = Number(number || 0);
      const value = n.toLocaleString(undefined, {
        minimumFractionDigits: dec || 2,
        maximumFractionDigits: dec || 2,
      });
      return symbol ? `${symbol} ${value}` : value;
    },
    fetchCounterData() {
      axios
        .get("/real_time_sales_counter_data")
        .then((response) => {
          const d = response.data || {};
          this.todayCount = Number(d.today_count) || 0;
          this.todayTotal = Number(d.today_total) || 0;
          this.lastSaleAt = d.last_sale_at
            ? this.formatLastSale(d.last_sale_at)
            : "—";
        })
        .catch(() => {
          this.todayCount = 0;
          this.todayTotal = 0;
          this.lastSaleAt = "—";
        })
        .finally(() => {
          this.loading = false;
        });
    },
    formatLastSale(dateStr) {
      if (!dateStr) return "—";
      try {
        const d = new Date(dateStr);
        if (isNaN(d.getTime())) return dateStr;
        return d.toLocaleString();
      } catch (e) {
        return dateStr;
      }
    },
  },
  mounted() {
    this.fetchCounterData();
    this.refreshTimer = setInterval(() => {
      this.fetchCounterData();
    }, this.refreshSeconds * 1000);
  },
  beforeDestroy() {
    if (this.refreshTimer) clearInterval(this.refreshTimer);
  },
};
</script>
