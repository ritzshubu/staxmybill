<template>
  <div :class="[{ light: theme==='light' }]" class="customer-display-container">
    <!-- Modern Header with Logo -->
    <div class="cd-header">
      <div class="logo-wrapper">
        <img :src="logo" :alt="$t('Store_Logo')" class="store-logo" />
      </div>
      <div class="store-info">
        <h1 class="store-name">{{ $t('Welcome') }}</h1>
        <p class="tagline">{{ $t('Thank_you_for_shopping_with_us') }}</p>
      </div>
    <div class="payable-summary">
      <div class="payable-label">{{ $t('Total_Payable') }}</div>
      <div class="payable-value">{{ currency }} {{ format(total) }}</div>
    </div>
    </div>

    <!-- Main Content Area -->
    <div class="cd-content">
      <div class="cd-scroll">
        <!-- Empty State -->
        <div v-if="!hasItems" class="empty-state">
          <div class="empty-icon">
            <svg width="80" height="80" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
              <circle cx="9" cy="21" r="1"></circle>
              <circle cx="20" cy="21" r="1"></circle>
              <path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"></path>
            </svg>
          </div>
          <h2 class="empty-title">{{ $t('Waiting_for_Items') }}</h2>
          <p class="empty-subtitle">{{ $t('Items_will_appear_here_as_added_to_cart') }}</p>
        </div>

        <!-- Items List -->
        <div v-else class="cd-list">
          <div v-for="(row, idx) in items" :key="idx" class="cd-item" :style="{ '--cd-item-stagger': idx }">
            <div class="item-left">
              <div class="item-icon">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                  <path d="M6 7h12l-1 12H7L6 7z"></path>
                  <path d="M9 7a3 3 0 0 1 6 0" fill="none"></path>
                </svg>
              </div>
              <div class="item-info">
                <h3 class="item-name">{{ row.name }}</h3>
                <span class="item-qty">{{ $t('Quantity') }}: <strong>{{ row.quantity }}</strong></span>
              </div>
            </div>
            <div class="item-price">
              <span class="price-value">{{ currency }} {{ format(row.subtotal) }}</span>
            </div>
          </div>
        </div>
      </div>

      <!-- Summary Section -->
      <div v-if="hasItems" class="cd-summary">
        <div class="summary-card">
          <div class="summary-row">
            <span class="summary-label">
              <i class="icon-subtotal">🧮</i> {{ $t('Subtotal') }}
            </span>
            <span class="summary-value">{{ currency }} {{ format(subtotal) }}</span>
          </div>
          <div class="summary-row">
            <span class="summary-label">
              <i class="icon-tax">🧾</i> {{ $t('Tax') }}
            </span>
            <span class="summary-value">{{ currency }} {{ format(tax) }}</span>
          </div>
          <div class="summary-row">
            <span class="summary-label">
              <i class="icon-discount">🎁</i> {{ $t('Discount') }}
            </span>
            <span class="summary-value discount">-{{ currency }} {{ format(discount) }}</span>
          </div>
          <div class="summary-row">
            <span class="summary-label">
              <i class="icon-shipping">🚚</i> {{ $t('Shipping') }}
            </span>
            <span class="summary-value">{{ currency }} {{ format(shipping) }}</span>
          </div>
          <div class="divider"></div>
          <div class="summary-row total-row">
            <span class="summary-label total-label">
              <i class="icon-total">💰</i> {{ $t('Total') }}
            </span>
            <span class="summary-value total-value">{{ currency }} {{ format(total) }}</span>
          </div>
        </div>
      </div>
    </div>

    <!-- Footer Message -->
    <div class="cd-footer">
      <p class="footer-message">{{ footerMessage }}</p>
      <div v-if="hasItems" class="progress-indicator">
        <span class="progress-dot"></span>
      </div>
    </div>
  </div>
</template>

<script>

export default {
  name: 'CustomerDisplay',
  data() {
    const params = typeof window !== 'undefined' && window.location && window.location.search
      ? new URLSearchParams(window.location.search)
      : null;
    const screenId = (params && params.get('screen')) || '1';
    return {
      screenId,
      logo: window.__APP_LOGO__ || '/images/logo.png',
      currency: '',
      items: [],
      discount: 0,
      tax: 0,
      shipping: 0,
      total: 0,
      theme: (localStorage.getItem('cd_theme') || 'dark'),
      footerMessage: this.$t('Thank_you_for_your_purchase'),
      pollTimer: null,
    };
  },
  computed: {
    hasItems() { return Array.isArray(this.items) && this.items.length > 0; },
    subtotal() {
      try {
        return (this.items || []).reduce((sum, it) => sum + Number(it && it.subtotal || 0), 0);
      } catch (e) { return 0; }
    },
  },
  methods: {
    format(n) {
      const num = Number(n || 0);
      const locale = (this.$i18n && this.$i18n.locale) || (navigator.language || 'en-US');
      try {
        return new Intl.NumberFormat(locale, { minimumFractionDigits: 2, maximumFractionDigits: 2 }).format(num);
      } catch (e) {
        return num.toFixed(2);
      }
    },
    applyCart(cart) {
      if (!cart) { this.items = []; this.discount = 0; this.tax = 0; this.total = 0; this.currency = cart && cart.currency || ''; return; }
      this.currency = cart.currency || '';
      this.items = (cart.details || cart.items || []).map(it => {
        const qty = Number(it.quantity || it.Qty || it.qte || 0);
        const unit = Number(it.unit_price || it.Net_price || it.price || 0);
        const line = Number(it.line_total || it.subtotal || it.total || 0);
        const subtotal = line > 0 ? line : (unit * qty);
        return {
          name: it.name || it.product_name || '',
          quantity: qty,
          subtotal: Number(isFinite(subtotal) ? subtotal : 0)
        };
      });
      this.discount = Number(cart.discount || cart.sale && cart.sale.discount || 0);
      this.tax = Number(cart.TaxNet || cart.sale && cart.sale.TaxNet || 0);
      this.shipping = Number(cart.shipping || cart.sale && cart.sale.shipping || 0);
      this.total = Number(cart.GrandTotal || cart.total || 0);
    },

    // Polling fallback (per-screen)
    async poll() {
      try {
        const { data } = await axios.get('pos/customer-display/last-cart', {
          params: { screen: this.screenId }
        });
        if (data && data.cart) this.applyCart(data.cart);
        if (data && data.completed) {
          this.items = [];
          this.footerMessage = this.$t('Sale_Completed_Thank_You');
        }
      } catch (e) { /* silent */ }
    },

    setupRealtime() {
      const channelName = 'pos-cart.' + this.screenId;
      if (window.Echo && window.Pusher) {
        try {
          window.Echo.channel(channelName)
            .listen('.CartUpdated', (e) => {
              if (e && e.cart) this.applyCart(e.cart);
              if (e && e.completed) {
                this.items = [];
                this.footerMessage = this.$t('Sale_Completed_Thank_You');
              }
            })
            .listenForWhisper('cart-updated', (cart) => {
              this.applyCart(cart);
            })
            .listenForWhisper('sale-completed', () => {
              this.items = [];
              this.footerMessage = this.$t('Sale_Completed_Thank_You');
            });
          return true;
        } catch (e) { /* fallback to polling */ }
      }
      return false;
    }
  },
  async mounted() {
    const ok = this.setupRealtime();
    if (!ok) {
      this.poll();
      this.pollTimer = setInterval(this.poll, 2500);
    }
  },
  beforeDestroy() {
    if (this.pollTimer) clearInterval(this.pollTimer);
  }
}
</script>
