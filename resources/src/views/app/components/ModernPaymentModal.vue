
<template>
  <div class="modern-payment-modal">
    <b-modal
      ref="paymentModal"
      hide-footer
      hide-header
      size="xl"
      id="modern_payment_modal"
      class="payment-modal-wrapper premium-payment-modal-large"
      centered
      @hidden="resetForm"
      body-class="modal-body-custom"
      modal-class="premium-modal"
    >
      <div class="payment-container">
        <!-- Enhanced Header -->
        <div class="payment-header">
          <div class="header-left">
            <div class="icon-wrapper">
              <i class="i-Money-Bag"></i>
          </div>
            <div class="header-text">
              <h2 class="modal-title">{{ isEditMode ? $t('Edit_Payment') : $t('Payment_Checkout') }}</h2>
            </div>
          </div>
          <button type="button" class="close-button" @click="$refs.paymentModal.hide()">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
              <line x1="18" y1="6" x2="6" y2="18"></line>
              <line x1="6" y1="6" x2="18" y2="18"></line>
            </svg>
          </button>
        </div>

        <!-- Content Area -->
        <div class="payment-content">
          <!-- Left Side: Transaction Info -->
          <div class="transaction-info">
            <!-- Amount Card -->
            <div class="amount-card">
              <div class="amount-card-header">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                  <circle cx="12" cy="12" r="10"></circle>
                  <path d="M12 6v6l4 2"></path>
                </svg>
                <span>{{$t('Transaction_Summary')}}</span>
            </div>
              <div class="amount-display">
                <span class="currency-label">{{$t('Total_Amount')}}</span>
                <span class="amount-large">{{ formatCurrency(paymentForm.amountDue) }}</span>
            </div>
        </div>

            <!-- Payment Status -->
            <div class="payment-status-card">
              <h3 class="card-title">{{$t('Payment_Breakdown')}}</h3>
              <div class="status-grid">
                <div class="status-box">
                  <div class="status-icon paying">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor">
                      <path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-2 15l-5-5 1.41-1.41L10 14.17l7.59-7.59L19 8l-9 9z"/>
                    </svg>
                  </div>
                  <div class="status-details">
                    <span class="status-name">{{$t('Paying')}}</span>
                    <span class="status-amount">{{ formatCurrency(totalPaid) }}</span>
                  </div>
                </div>
                <div class="status-box">
                  <div class="status-icon balance">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor">
                      <path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm1 15h-2v-2h2v2zm0-4h-2V7h2v6z"/>
                    </svg>
                  </div>
                  <div class="status-details">
                    <span class="status-name">{{$t('Balance')}}</span>
                    <span class="status-amount balance-text">{{ formatCurrency(balance) }}</span>
                  </div>
                </div>
                <div class="status-box">
                  <div class="status-icon change">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor">
                      <path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-2 15l-5-5 1.41-1.41L10 14.17l7.59-7.59L19 8l-9 9z"/>
                    </svg>
                  </div>
                  <div class="status-details">
                    <span class="status-name">{{$t('Change')}}</span>
                    <span class="status-amount change-text">{{ formatCurrency(changeReturn) }}</span>
                  </div>
                </div>
              </div>
            </div>

          </div>

          <!-- Right Side: Payment Form -->
          <div class="payment-form-area">
            <form @submit.prevent="submitPayment" class="enhanced-form">
              <!-- Payment Methods header removed as requested -->

              <!-- Multi Payment Lines with Right Vertical Quick Amounts -->
              <div class="form-group">
                <div class="payment-lines-layout">
                  <!-- Left: Lines -->
                  <div class="payment-lines-list">
                    <div v-for="(p, idx) in paymentLines" :key="idx" class="payment-line-card">
                      <div class="payment-line-header">
                        <div class="line-badge">{{ idx + 1 }}</div>
                        <span class="line-title">{{$t('Payment')}} #{{ idx + 1 }}</span>
                        <!-- Show remove (X) only for additional lines so user can return to a single payment method -->
                        <button
                          v-if="paymentLines.length > 1 && idx > 0"
                          type="button"
                          class="line-remove-btn"
                          @click="removePaymentLine(idx)"
                          :aria-label="$t('Remove_Payment_Line')"
                        >
                          <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <line x1="18" y1="6" x2="6" y2="18"></line>
                            <line x1="6" y1="6" x2="18" y2="18"></line>
                          </svg>
                        </button>
                      </div>
                      <div class="payment-line-body">
                        <div class="input-field">
                          <label class="field-label">{{$t('Amount')}}</label>
                          <div class="input-with-icon">
                            <input 
                              v-model.number="p.amount"
                              @input="onAmountInput(idx)"
                              type="text"
                              step="0.01"
                              min="0"
                              inputmode="decimal"
                              pattern="\\d*(\\.\\d*)?"
                              :disabled="Number(paymentForm.amountDue) === 0"
                              placeholder="0.00"
                              class="form-input" 
                            />
                          </div>
                        </div>
                        <div class="input-field">
                          <label class="field-label">{{$t('Account')}}</label>
                          <select v-model="p.accountId" class="form-select">
                            <option value="">{{$t('Select_Account')}}</option>
                            <option v-for="a in resolvedAccounts" :key="a.id" :value="a.id">{{ a.account_name || a.name }}</option>
                          </select>
                        </div>
                      <div class="form-group">
                        <div class="payment-methods">
                          <div
                            v-for="m in resolvedPaymentMethods"
                            :key="m.id"
                            class="method-card"
                            :class="{ selected: String(p.paymentMethodId) === String(m.id) }"
                            @click="changePaymentMethod(p, m)"
                          >
                            <div class="method-content">
                              <div class="method-icon-wrapper">
                                <i :class="m.icon"></i>
                              </div>
                              <span class="method-label">{{ m.name }}</span>
                            </div>
                            <div v-if="String(p.paymentMethodId) === String(m.id)" class="selected-indicator">
                              <svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor">
                                <path d="M9 16.17L4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41z"/>
                              </svg>
                            </div>
                          </div>
                        </div>
                      </div>
                      <!-- Per-line Credit Card Section -->
                      <div class="form-group" v-if="isLineCreditCard(p) && stripeKey">
                        <div class="credit-card-section">
                          <div class="cc-header">
                            <span class="field-label">{{$t('Credit_Card')}}</span>
                          </div>

                          <!-- New Card Form (Stripe Elements) - saved cards disabled -->
                          <div class="new-card-form">
                            <div :id="'card-element-' + idx" class="stripe-card-element"></div>
                            <small class="text-muted">{{$t('Card_Info_Secure_Stripe')}}</small>
                          </div>
                        </div>
                      </div>
                      </div>
                    </div>
                    <button v-if="Number(paymentForm.amountDue) > 0" type="button" class="action-btn cancel-btn add-line-btn" @click="addPaymentLine">
                      <i class="i-Plus"></i> {{$t('Add_Payment_Method')}}
                    </button>
                  </div>

                  <!-- Right: Vertical Quick Amounts -->
                  <div class="quick-amount-rail">
                    <div class="quick-amount-vertical">
                      <button
                        type="button"
                        class="quick-btn"
                        v-for="amt in quickAmountOptions"
                        :key="amt"
                        @click="setQuickAmount(amt)"
                      >
                        {{ formatCurrency(amt) }}
                      </button>
                    </div>
                  </div>
                </div>
              </div>

          

              <!-- Payment Date Only -->
              <div class="form-group">
                <div class="input-field">
                  <label class="field-label">{{$t('Payment_Date')}} *</label>
                  <input v-model="paymentForm.date" type="date" class="form-select" />
                </div>
              </div>

              <!-- Notes -->
              <div class="form-group">
                <div class="dual-input">
                  <div class="input-field">
                    <label class="field-label">{{$t('Payment_note')}}</label>
                    <textarea v-model="paymentNote" rows="3" class="form-textarea" :placeholder="$t('Add_Payment_Note')"></textarea>
                  </div>
                  <div class="input-field">
                    <label class="field-label">{{$t('sale_note')}}</label>
                    <textarea v-model="saleNote" rows="3" class="form-textarea" :placeholder="$t('Add_Sale_Note')"></textarea>
                  </div>
                </div>
              </div>

              <!-- Email/SMS (hidden in offline mode) -->
              <div class="form-group" v-if="isOnline">
                <div class="checkboxes-group">
                  <label class="checkbox-item">
                    <input type="checkbox" v-model="sendEmail" />
                    {{$t('Send_Email_Receipt')}}
                  </label>
                  <label class="checkbox-item">
                    <input type="checkbox" v-model="sendSMS" />
                    {{$t('Send_SMS_Receipt')}}
                  </label>
                </div>
              </div>

        </form>
          </div>
        </div>
      </div>
      <!-- Footer Action Bar -->
      <div class="payment-footer">
        <button
          type="button"
          class="footer-btn footer-cancel"
          @click="$refs.paymentModal.hide()"
        >
          <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <line x1="18" y1="6" x2="6" y2="18"></line>
            <line x1="6" y1="6" x2="18" y2="18"></line>
          </svg>
          {{$t('Cancel')}}
        </button>
        <button
          type="button"
          class="footer-btn footer-submit"
          :disabled="isSubmitting"
          @click="submitPayment"
        >
          <span v-if="!isSubmitting" class="btn-content">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor">
              <path d="M9 16.17L4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41z"/>
            </svg>
            {{ isEditMode ? $t('Update_Payment') : $t('Complete_Payment') }}
          </span>
          <span v-else class="btn-content">
            <span class="loading-spinner"></span>
            {{$t('Processing')}}...
          </span>
        </button>
      </div>
    </b-modal>
  </div>
</template>

<script>
import { loadStripe } from "@stripe/stripe-js";
import Util from "../../../utils";
export default {
  name: 'ModernPaymentModal',
  props: {
    paymentMethods: { type: Array, default: () => [] },
    accounts: { type: Array, default: () => [] },
    savedPaymentMethods: { type: Array, default: () => [] },
    currency: { type: String, default: '$' },
    // Data required to submit payment like in old POS logic
    clientId: { type: [Number, String], default: null },
    warehouseId: { type: [Number, String], default: null },
    sale: { type: Object, default: () => ({}) },
    details: { type: Array, default: () => [] },
    grandTotal: { type: Number, default: 0 },
    discountFromPoints: { type: Number, default: 0 },
    usedPoints: { type: Number, default: 0 },
    // Client credit control
    clientCreditLimit: { type: Number, default: 0 },
    clientNetBalance: { type: Number, default: 0 },
    // API endpoints
    createPosUrl: { type: String, default: 'pos/create_pos' },
    // Optional Stripe publishable key (to mirror old POS behavior)
    stripeKey: { type: String, default: '' },
    // Optional: when paying from a loaded draft sale
    draftSaleId: { type: [Number, String], default: null },
    // POS online/offline state (controls some UI like email/SMS options)
    isOnline: { type: Boolean, default: true },
    // System defaults from settings (used when opening modal and when adding new payment lines)
    defaultAccountId: { type: [Number, String], default: null },
    defaultPaymentMethodId: { type: [Number, String], default: null }
  },
  data() {
    return {
      isEditMode: false,
      isSubmitting: false,
      paymentProcessing: false,
      // Stable identifier for the current checkout; generated once via crypto.randomUUID()
      // and reused for:
      //  - immediate online API request
      //  - offline save payload
      //  - offline sync retries
      currentSaleUuid: null,
      transactionId: 'TRX-20251017-001',
      transactionStatus: 'Pending',
      stripe: null,
      cardElement: null,
      cardElementsByLine: {},
      activeCardLineIndex: 0,
      paymentLines: [],
      sendEmail: false,
      sendSMS: false,
      paymentNote: '',
      saleNote: '',
      isCardInputComplete: false,
      paymentForm: {
        amountDue: 0,
        accountId: '',
        date: new Date().toISOString().split('T')[0], // Will be updated in created() or openModal()
        reference: '',
        notes: ''
      }
    };
  },
  watch: {
  },
  computed: {
    totalPaid() {
      return (this.paymentLines || []).reduce((sum, line) => sum + (Number(line.amount) || 0), 0);
    },
    balance() {
      const amountDue = this.paymentForm.amountDue || 0;
      const paid = this.totalPaid;
      return Math.max(0, amountDue - paid);
    },
    changeReturn() {
      const over = this.totalPaid - (this.paymentForm.amountDue || 0);
      return over > 0 ? over : 0;
    },
    resolvedPaymentMethods() {
      const methods = (this.paymentMethods || []).map(m => ({
        ...m,
        icon: m.icon || this.getPaymentIcon(m)
      }));
      const isCash = (m) => !!(m && m.name && m.name.toLowerCase().includes('cash'));
      const cash = methods.filter(isCash);
      const others = methods.filter(m => !isCash(m));
      return cash.concat(others);
    },
    resolvedAccounts() {
      return this.accounts || [];
    },
    anyCreditCardUsed() {
      return (this.paymentLines || []).some(line => {
        const pm = this.resolvedPaymentMethods.find(m => String(m.id) === String(line.paymentMethodId));
        return pm && pm.name && pm.name.toLowerCase().includes('card');
      });
    }
    ,
    quickAmountOptions() {
      const base = [this.paymentForm && this.paymentForm.amountDue, 15, 20, 50, 100, 200]
        .map(v => Number(v))
        .filter(v => Number.isFinite(v));
      const seen = new Set();
      const unique = [];
      for (const v of base) {
        const key = v.toFixed(2);
        if (!seen.has(key)) {
          seen.add(key);
          unique.push(parseFloat(key));
        }
      }
      return unique;
    }
  },
  methods: {
    // Get current date in configured timezone (YYYY-MM-DD format)
    getCurrentDateInTimezone() {
      try {
        // Get timezone from Vuex store getter (from get_user_auth API)
        // or default to UTC
        const timezone = (this.$store && this.$store.getters && this.$store.getters.getTimezone) || 'UTC';
        
        // Format current date in the specified timezone
        const now = new Date();
        const formatter = new Intl.DateTimeFormat('en-CA', {
          timeZone: timezone,
          year: 'numeric',
          month: '2-digit',
          day: '2-digit'
        });
        return formatter.format(now);
      } catch (e) {
        // Fallback to UTC if timezone is invalid or formatting fails
        return new Date().toISOString().split('T')[0];
      }
    },
    hasAnyNewCardToTokenize() {
      // Saved cards are disabled; any credit card line requires a fresh token.
      return (this.paymentLines || []).some((line) => this.isLineCreditCard(line));
    },
    isCreditCardMethod(method) {
      return !!(method && method.name && method.name.toLowerCase().includes('card'));
    },
    isLineCreditCard(line) {
      if (!line) return false;
      const pm = this.resolvedPaymentMethods.find(m => String(m.id) === String(line.paymentMethodId));
      return this.isCreditCardMethod(pm);
    },
    changePaymentMethod(line, method) {
      // If attempting to select credit card without Stripe config, block and notify
      if (this.isCreditCardMethod(method) && !this.stripeKey) {
        this.makeToast('warning', this.$t ? this.$t('credit_card_account_not_available') : 'Credit card account not available', this.$t ? this.$t('Warning') : 'Warning');
        // keep existing selection; if none, fallback to cash
        if (!line.paymentMethodId) {
          const cashId = this.getCashMethodId();
          if (cashId) line.paymentMethodId = cashId;
        }
        return;
      }
      line.paymentMethodId = method.id;
      const idx = (this.paymentLines || []).indexOf(line);

      if (this.isCreditCardMethod(method)) {
        // When a credit card method is selected, mount a Stripe Elements card input
        this.activeCardLineIndex = idx >= 0 ? idx : 0;
        this.$nextTick(() => this.loadStripePayment(this.activeCardLineIndex));
      } else if (idx >= 0) {
        // Clean up any existing card element if switching away from credit card
        this.destroyCardElementForLine(idx);
      }
    },
    //------ Toast (mirror old POS behavior)
    makeToast(variant, msg, title) {
      if (this.$root && this.$root.$bvToast) {
        this.$root.$bvToast.toast(msg, {
          title: title,
          variant: variant,
          solid: true
        });
      } else {
        // Fallback
        console && console.warn && console.warn(`[${variant}] ${title}: ${msg}`);
      }
    },
    getPaymentIcon(method) {
      const name = ((method && method.name) || '').toLowerCase();
      if (name.includes('cash')) return 'i-Money-Bag';
      if (name.includes('card') || name.includes('credit')) return 'i-Credit-Card';
      if (name.includes('bank') || name.includes('transfer')) return 'i-Bank';
      if (name.includes('cheque') || name.includes('check')) return 'i-File';
      return 'i-Wallet';
    },
    getCashMethodId() {
      const list = this.resolvedPaymentMethods || [];
      const found = list.find(m => m && m.name && m.name.toLowerCase().includes('cash'));
      return found ? found.id : null;
    },
    getDefaultPaymentMethodId() {
      const id = this.defaultPaymentMethodId;
      if (id !== null && id !== undefined && id !== '') {
        const list = this.resolvedPaymentMethods || [];
        const found = list.find(m => m && String(m.id) === String(id));
        if (found) return found.id;
      }
      return this.getCashMethodId();
    },
    getDefaultAccountId() {
      const id = this.defaultAccountId;
      if (id !== null && id !== undefined && id !== '') {
        const list = this.resolvedAccounts || [];
        const found = list.find(a => a && String(a.id) === String(id));
        if (found) return String(found.id);
      }
      return '';
    },
    selectPaymentMethod(method) {
      this.paymentForm.paymentMethodId = method.id;
    },
    calculateChange() {
      // With multiple payment lines, change is derived from totalPaid vs amountDue
      return;
    },
    formatCurrency(value) {
      const num = Number(value);
      const isValid = !isNaN(num);
      const amount = isValid ? Math.abs(num) : 0;
      const formattedNumber = new Intl.NumberFormat('en-US', {
        minimumFractionDigits: 2,
        maximumFractionDigits: 2
      }).format(amount);
      const sign = isValid && num < 0 ? '-' : '';
      return `${sign}${this.currency} ${formattedNumber}`;
    },
    addPaymentLine() {
      if (Number(this.paymentForm.amountDue) === 0) {
        this.makeToast('warning', this.$t ? this.$t('Zero_total_no_payment_required') : 'Zero total sale: no payment needed', this.$t ? this.$t('Warning') : 'Warning');
        return;
      }
      const defaultMethodId = this.getDefaultPaymentMethodId();
      const defaultAccountId = this.getDefaultAccountId();
      this.paymentLines.push({ amount: 0, paymentMethodId: defaultMethodId, accountId: defaultAccountId || this.paymentForm.accountId || '' });
    },
    removePaymentLine(index) {
      // Never allow removing the last remaining line – there must always be at least one payment method
      if (!this.paymentLines || this.paymentLines.length <= 1) {
        return;
      }
      // Remove the line
      this.paymentLines.splice(index, 1);
      // Destroy any Stripe element tied to this line and clear all to avoid index drift
      try { this.destroyCardElementForLine(index); } catch (e) { /* ignore */ }
      try { this.destroyAllCardElements && this.destroyAllCardElements(); } catch (e) { /* ignore */ }
    },
    setQuickAmount(amount) {
      if (Number(this.paymentForm.amountDue) === 0) {
        this.makeToast('warning', this.$t ? this.$t('Zero_total_no_payment_required') : 'Zero total sale: no payment needed', this.$t ? this.$t('Warning') : 'Warning');
        return;
      }
      if (!this.paymentLines.length) this.addPaymentLine();
      this.paymentLines[0].amount = Number(amount) || 0;
    },
    onAmountInput(idx) {
      const line = this.paymentLines && this.paymentLines[idx];
      if (!line) return;
      let val = line.amount;
      // Coerce to finite non-negative number with 2 decimals
      val = Number(val);
      if (!Number.isFinite(val) || val < 0) val = 0;
      // Avoid editing when zero due
      if (Number(this.paymentForm.amountDue) === 0) val = 0;
      this.$set ? this.$set(this.paymentLines[idx], 'amount', Number(val.toFixed ? val.toFixed(2) : val)) : (this.paymentLines[idx].amount = val);
    },
    async loadStripePayment(lineIndex) {
      try {
        if (!this.stripeKey) return;
        if (!this.stripe) {
          this.stripe = await loadStripe(`${this.stripeKey}`);
        }
        if (!this.stripe) return;
        const idx = typeof lineIndex === 'number' ? lineIndex : (this.activeCardLineIndex || 0);
        const containerId = `card-element-${idx}`;

        // Mount helper with small retry window so that when the modal is
        // re‑opened (or during transitions) the Stripe Element still mounts
        // once the DOM node is actually present.
        const tryMount = (attempt = 0) => {
          const container = document.getElementById(containerId);
          if (!container) {
            // Retry a few times in case the element isn't in the DOM yet
            if (attempt < 5) {
              setTimeout(() => tryMount(attempt + 1), 60);
            }
            return;
          }

          if (!this.cardElementsByLine[idx]) {
            const elements = this.stripe.elements();
            const element = elements.create('card', { hidePostalCode: true });
            element.mount(container);
            try {
              element.on && element.on('change', (event) => {
                this.isCardInputComplete = !!(event && event.complete);
              });
            } catch (e) { /* ignore */ }
            this.cardElementsByLine[idx] = element;
          }
        };

        tryMount();
      } catch (e) {
        // ignore mount errors
      }
    },
    destroyCardElementForLine(lineIndex) {
      try {
        const idx = typeof lineIndex === 'number' ? lineIndex : (this.activeCardLineIndex || 0);
        const el = this.cardElementsByLine && this.cardElementsByLine[idx];
        if (el && el.unmount) {
          el.unmount();
        }
        if (this.cardElementsByLine) {
          delete this.cardElementsByLine[idx];
        }
      } catch (e) { /* ignore */ }
    },
    destroyAllCardElements() {
      try {
        const keys = Object.keys(this.cardElementsByLine || {});
        keys.forEach(k => {
          const el = this.cardElementsByLine[k];
          if (el && el.unmount) {
            try { el.unmount(); } catch (e) { /* ignore */ }
          }
        });
        this.cardElementsByLine = {};
      } catch (e) { /* ignore */ }
    },
    // Keep template hook but delegate to CreatePOS to mirror old logic
    async submitPayment() {
      await this.CreatePOS();
    },

    //-------------------------------- Invoice POS (mirror old) ------------------------------\\
    async Invoice_POS(id) {
      try {
        if (typeof NProgress !== 'undefined') {
          NProgress.start();
          NProgress.set(0.1);
        }
        const response = await axios.get(`sales_print_invoice/${id}`);
        const invoicePayload = {
          invoice: response.data,
          payments: response.data && response.data.payments ? response.data.payments : [],
          pos_settings: response.data && response.data.pos_settings ? response.data.pos_settings : {}
        };
        // Emit upwards so parent can decide how to present invoice
        this.$emit('invoice-ready', invoicePayload);
        if (typeof NProgress !== 'undefined') {
          NProgress.done();
        }
        // Directly trigger print dialog without showing any modal
        setTimeout(() => this.print_pos(), 300);
      } catch (e) {
        if (typeof NProgress !== 'undefined') {
          setTimeout(() => NProgress.done(), 300);
        }
      }
    },

    //------------------------------ Print (fallback) -------------------------\\
    print_pos() {
      var el = document.getElementById('invoice-POS');
      if (!el) { return; }
      var divContents = el.innerHTML;
      var a = window.open('', '', 'height=600, width=480');
      if (!a) { return; }
      a.document.write('<html><head><link rel="stylesheet" href="/css/pos_print.css"></head><body>');
      a.document.write(divContents);
      a.document.write('</body></html>');
      a.document.close();
      const reloadParent = () => {
        try { window.removeEventListener('focus', reloadParent); } catch(e) {}
        try { a.close(); } catch(e) {}
      };
      try { window.addEventListener('focus', reloadParent); } catch(e) {}
      try { a.onafterprint = reloadParent; } catch(e) {}
      setTimeout(() => {
        try { a.focus(); } catch(e) {}
        try { a.print(); } catch(e) { reloadParent(); }
      }, 300);
    },

    //----------------------------------Process Payment (mirror old) ------------------------------\\
    ensureSaleUuid() {
      if (this.currentSaleUuid) {
        return this.currentSaleUuid;
      }

      let uuid = null;

      try {
        if (typeof window !== 'undefined' && window.crypto && typeof window.crypto.randomUUID === 'function') {
          uuid = window.crypto.randomUUID();
        }
      } catch (e) {
        uuid = null;
      }

      if (!uuid) {
        uuid = 'xxxxxxxx-xxxx-4xxx-yxxx-xxxxxxxxxxxx'.replace(/[xy]/g, c => {
          const r = Math.random() * 16 | 0;
          const v = c === 'x' ? r : (r & 0x3 | 0x8);
          return v.toString(16);
        });
      }

      this.currentSaleUuid = uuid;
      return uuid;
    },

    async processPayment() {
      const saleUuid = this.ensureSaleUuid();
      this.paymentProcessing = true;
      this.isSubmitting = true;
      try {
        // Validate Stripe configuration and UI readiness
        if (!this.stripeKey) {
          this.paymentProcessing = false;
          this.isSubmitting = false;
          if (typeof NProgress !== 'undefined') NProgress.done();
          this.makeToast('danger', this.$t ? this.$t('credit_card_account_not_available') : 'Credit card not available', this.$t ? this.$t('Failed') : 'Failed');
          return;
        }
        if (!this.stripe) {
          this.paymentProcessing = false;
          this.isSubmitting = false;
          if (typeof NProgress !== 'undefined') NProgress.done();
          this.makeToast('danger', this.$t ? this.$t('Failed_to_load') : 'Failed to load.', this.$t ? this.$t('Failed') : 'Failed');
          return;
        }
        // Determine which lines require a new card (not saved)
        const newCardIndices = (this.paymentLines || []).map((line, i) => {
          const needsNew = this.isLineCreditCard(line);
          return needsNew ? i : null;
        }).filter(i => i !== null);

        // Validate that each such line has a mounted element
        const missing = newCardIndices.find(i => !this.cardElementsByLine || !this.cardElementsByLine[i]);
        if (missing !== undefined) {
          this.paymentProcessing = false;
          this.isSubmitting = false;
          if (typeof NProgress !== 'undefined') NProgress.done();
          this.makeToast('danger', this.$t ? this.$t('Please_enter_credit_card_details') : 'Please enter credit card details', this.$t ? this.$t('Warning') : 'Warning');
          return;
        }

        // Generate tokens for all new-card lines
        // IMPORTANT: Some Stripe integrations don't set event.complete reliably across all browsers/locales
        // We proceed to tokenization and rely on Stripe to validate completeness
        const tokenResults = await Promise.all(newCardIndices.map(async (i) => {
          try {
            return await this.stripe.createToken(this.cardElementsByLine[i]);
          } catch (e) {
            return { error: e };
          }
        }));
        const tokensByLine = {};
        for (let idx = 0; idx < tokenResults.length; idx++) {
          const lineKey = newCardIndices[idx];
          const res = tokenResults[idx] || {};
          if (res.error) {
            this.paymentProcessing = false;
            this.isSubmitting = false;
            if (typeof NProgress !== 'undefined') NProgress.done();
            this.makeToast('danger', this.$t ? this.$t('InvalidData') : 'Invalid data', this.$t ? this.$t('Failed') : 'Failed');
            return;
          }
          if (res.token && res.token.id) {
            tokensByLine[lineKey] = res.token.id;
          }
        }
        // Backward compatibility single token: prefer active line's token if any, else first
        let token = null;
        if (this.activeCardLineIndex != null && tokensByLine[this.activeCardLineIndex]) {
          token = { id: tokensByLine[this.activeCardLineIndex] };
        } else {
          const firstIdx = newCardIndices && newCardIndices.length ? newCardIndices[0] : null;
          if (firstIdx != null && tokensByLine[firstIdx]) {
            token = { id: tokensByLine[firstIdx] };
          }
        }

        const payload = {
          client_id: this.clientId,
          warehouse_id: this.warehouseId,
          tax_rate: this.sale && this.sale.tax_rate ? this.sale.tax_rate : 0,
          TaxNet: this.sale && this.sale.TaxNet ? this.sale.TaxNet : 0,
          discount: this.sale && this.sale.discount ? this.sale.discount : 0,
          // Ensure order-level discount method is sent: '1' = percent, '2' = fixed (default)
          discount_Method: this.sale && this.sale.discount_Method
            ? String(this.sale.discount_Method)
            : '2',
          shipping: this.sale && this.sale.shipping ? this.sale.shipping : 0,
          details: this.details,
          GrandTotal: this.grandTotal || this.paymentForm.amountDue || this.totalPaid,
          // Multi-payment array with optional per-line account and saved card
          payments: (this.paymentLines || []).map((l) => ({
            amount: Number(l.amount) || 0,
            payment_method_id: l.paymentMethodId,
            account_id: l.accountId || this.paymentForm.accountId || null
          })),
          send_email: this.sendEmail,
          send_sms: this.sendSMS,
          account_id: this.paymentForm.accountId,
          payment_note: this.paymentNote || '',
          token: token && token.id ? token.id : null,
          is_new_credit_card: this.hasAnyNewCardToTokenize(),
          card_tokens_by_line: tokensByLine,
          discount_from_points: this.discountFromPoints || 0,
          used_points: this.usedPoints || 0,
          draft_sale_id: this.draftSaleId || null,
          sale_uuid: saleUuid || null
        };

        const response = await axios.post(this.createPosUrl, payload);
        this.paymentProcessing = false;
        this.isSubmitting = false;
        if (response && response.data && response.data.success === true) {
          if (typeof NProgress !== 'undefined') NProgress.done();
          // Prefer parent's Invoice_POS if available (ensures existing invoice modal/printing works)
          if (this.$parent && typeof this.$parent.Invoice_POS === 'function') {
            await this.$parent.Invoice_POS(response.data.id);
          } else {
            await this.Invoice_POS(response.data.id);
          }
          this.$emit('payment-success', { id: response.data.id, payload });
          this.$refs.paymentModal && this.$refs.paymentModal.hide && this.$refs.paymentModal.hide();
        } else {
          if (typeof NProgress !== 'undefined') NProgress.done();
          this.makeToast('danger', this.$t ? this.$t('InvalidData') : 'Invalid data', this.$t ? this.$t('Failed') : 'Failed');
        }
      } catch (e) {
        this.paymentProcessing = false;
        this.isSubmitting = false;
        if (typeof NProgress !== 'undefined') NProgress.done();
        this.makeToast('danger', this.$t ? this.$t('InvalidData') : 'Invalid data', this.$t ? this.$t('Failed') : 'Failed');
      }
    },

    //----------------------------------Create POS (mirror old, with offline queue) ------------------------------\\
    async CreatePOS() {
      if (typeof NProgress !== 'undefined') {
        NProgress.start();
        NProgress.set(0.1);
      }

      const saleUuid = this.ensureSaleUuid();

      // Basic validations: allow 0 total only if exactly one payment line
      const zeroTotal = this.totalPaid <= 0;
      if (!this.paymentLines.length || (zeroTotal && this.paymentLines.length > 1)) {
        if (typeof NProgress !== 'undefined') NProgress.done();
        this.makeToast('danger', this.$t ? this.$t('InvalidData') : 'Invalid data', this.$t ? this.$t('Failed') : 'Failed');
        return;
      }
      // Account selection is optional per line; proceed even if unset

      // Validate multi-payment overpay like old POS
      const total = parseFloat(this.totalPaid);
      const due = parseFloat((this.paymentForm.amountDue || this.grandTotal || 0).toFixed(2));
      const multi = this.paymentLines.length > 1;
      if (multi && total > due) {
        this.makeToast(
          'warning',
          this.$t ? this.$t('TotalPaidExceedsGrandTotalForMultiPayment') : 'Total paid exceeds grand total for multiple payments',
          this.$t ? this.$t('Warning') : 'Warning'
        );
        if (typeof NProgress !== 'undefined') NProgress.done();
        return;
      }

      // Credit Limit Validation (0 means no limit)
      // Only applies when this sale is adding new credit (paid amount < sale total)
      if (this.clientId && Number(this.clientCreditLimit || 0) > 0 && total < due) {
        const currentDue = parseFloat(this.clientNetBalance || 0);
        const newSaleDue = due - total; // Remaining due from this sale
        const newTotalDue = currentDue + newSaleDue;

        if (newTotalDue > Number(this.clientCreditLimit)) {
          if (typeof NProgress !== 'undefined') NProgress.done();
          const exceededAmount = newTotalDue - Number(this.clientCreditLimit);
          const t = this.$t ? this.$t.bind(this) : (k => k);
          this.makeToast(
            'danger',
            t('Credit_Limit_Exceeded') + ': ' +
              this.formatCurrency(exceededAmount) + ' ' +
              t('exceeds_credit_limit_of') + ' ' +
              this.formatCurrency(this.clientCreditLimit),
            this.$t ? this.$t('Warning') : 'Warning'
          );
          return;
        }
      }

      const buildPayload = () => {
        // Ensure each detail line carries a sale_unit_id so offline sync can rely on it
        const normalizedDetails = (this.details || []).map(d => ({
          ...d,
          sale_unit_id:
            d && d.sale_unit_id !== undefined && d.sale_unit_id !== null && d.sale_unit_id !== ''
              ? d.sale_unit_id
              : d && d.sale_unit_id
        }));

        return {
          client_id: this.clientId,
          warehouse_id: this.warehouseId,
          tax_rate: this.sale && this.sale.tax_rate ? this.sale.tax_rate : 0,
          TaxNet: this.sale && this.sale.TaxNet ? this.sale.TaxNet : 0,
          discount: this.sale && this.sale.discount ? this.sale.discount : 0,
          // Ensure order-level discount method is sent: '1' = percent, '2' = fixed (default)
          discount_Method: this.sale && this.sale.discount_Method
            ? String(this.sale.discount_Method)
            : '2',
          shipping: this.sale && this.sale.shipping ? this.sale.shipping : 0,
          notes: this.saleNote || (this.sale && this.sale.notes) || '',
          details: normalizedDetails,
          GrandTotal: this.grandTotal || this.paymentForm.amountDue || total,
          // Multi-payment array including per-line account (no global)
          payments: (this.paymentLines || []).map((l) => ({
            amount: Number(l.amount) || 0,
            payment_method_id: l.paymentMethodId,
            account_id: l.accountId || null
          })),
          send_email: this.sendEmail,
          send_sms: this.sendSMS,
          // No global account_id
          payment_note: this.paymentNote || '',
          discount_from_points: this.discountFromPoints || 0,
          used_points: this.usedPoints || 0,
          draft_sale_id: this.draftSaleId || null,
          sale_uuid: saleUuid || null
        };
      };

      // Prefer explicit POS online state from parent; fall back to navigator.
      const isOnline = this.isOnline !== false
        ? true
        : ((typeof window === 'undefined' || !window.navigator)
            ? true
            : window.navigator.onLine !== false);
      const usingCard = this.anyCreditCardUsed;

      // If we are offline and no credit card is involved, queue sale locally instead of calling API
      if (!isOnline && !usingCard) {
        const payload = buildPayload();
        if (typeof NProgress !== 'undefined') NProgress.done();
        this.paymentProcessing = false;
        this.isSubmitting = false;
        this.queueOfflineSale(payload);
        return;
      }

      // If offline but card is involved, block and warn
      if (!isOnline && usingCard) {
        if (typeof NProgress !== 'undefined') NProgress.done();
        this.paymentProcessing = false;
        this.isSubmitting = false;
        const msg = this.$t
          ? (this.$t('pos.CreditCard_Requires_Online') || 'Credit card payments require an internet connection.')
          : 'Credit card payments require an internet connection.';
        this.makeToast && this.makeToast('warning', msg, this.$t ? this.$t('Warning') : 'Warning');
        return;
      }

      // Determine if any line requires a new card entry (no saved card selected)
      const anyNewCard = this.hasAnyNewCardToTokenize();

      if (anyNewCard) {
        if (!this.stripeKey) {
          this.makeToast('danger', this.$t ? this.$t('credit_card_account_not_available') : 'Credit card not available', this.$t ? this.$t('Failed') : 'Failed');
          if (typeof NProgress !== 'undefined') NProgress.done();
          return;
        }
        if (!this.stripe) {
          this.makeToast('danger', this.$t ? this.$t('Failed_to_load') : 'Failed to load.', this.$t ? this.$t('Failed') : 'Failed');
          if (typeof NProgress !== 'undefined') NProgress.done();
          return;
        }
        // Ensure at least one card element exists for any card lines requiring new card entry
        const needsNewCard = Object.keys(this.cardElementsByLine || {}).some(i => {
          const li = Number(i);
          const line = (this.paymentLines || [])[li];
          return this.isLineCreditCard(line);
        });
        if (!needsNewCard) {
          this.makeToast('danger', this.$t ? this.$t('Please_enter_credit_card_details') : 'Please enter credit card details', this.$t ? this.$t('Warning') : 'Warning');
          if (typeof NProgress !== 'undefined') NProgress.done();
          return;
        }
        await this.processPayment();
        return;
      }

      // Non-card / saved card path
      this.paymentProcessing = true;
      this.isSubmitting = true;
      try {
        const payload = buildPayload();
        const response = await axios.post(this.createPosUrl, payload);
        if (response && response.data && response.data.success === true) {
          if (typeof NProgress !== 'undefined') NProgress.done();
          this.paymentProcessing = false;
          this.isSubmitting = false;
          // Prefer parent's Invoice_POS if available (ensures existing invoice modal/printing works)
          if (this.$parent && typeof this.$parent.Invoice_POS === 'function') {
            await this.$parent.Invoice_POS(response.data.id);
          } else {
            await this.Invoice_POS(response.data.id);
          }
          this.$emit('payment-success', { id: response.data.id, payload });
          this.$refs.paymentModal && this.$refs.paymentModal.hide && this.$refs.paymentModal.hide();
        } else {
          if (typeof NProgress !== 'undefined') NProgress.done();
          this.paymentProcessing = false;
          this.isSubmitting = false;
          this.makeToast('danger', this.$t ? this.$t('InvalidData') : 'Invalid data', this.$t ? this.$t('Failed') : 'Failed');
        }
      } catch (error) {
        if (typeof NProgress !== 'undefined') NProgress.done();
        this.paymentProcessing = false;
        this.isSubmitting = false;
        const isNetworkError = !error.response || error.message === 'Network Error';
        // In this non-card branch, true offline handling is already covered by the
        // explicit (!isOnline && !usingCard) path above. Here we are effectively
        // in "online" mode, so do NOT silently queue a new offline sale; instead
        // surface an error toast so the cashier can react.
        if (isNetworkError) {
          const msg = this.$t
            ? (this.$t('pos.NetworkError') || 'Network error, please try again.')
            : 'Network error, please try again.';
          this.makeToast && this.makeToast('danger', msg, this.$t ? this.$t('Failed') : 'Failed');
        } else {
          this.makeToast('danger', this.$t ? this.$t('InvalidData') : 'Invalid data', this.$t ? this.$t('Failed') : 'Failed');
        }
      }
    },
    queueOfflineSale(payload) {
      let record = null;
      try {
        if (Util && Util.offlinePos && Util.offlinePos.addOfflineSale) {
          record = Util.offlinePos.addOfflineSale(payload);
        }
      } catch (e) {}
      // Record shadow stock deductions in IndexedDB for this offline sale (best-effort)
      try {
        const offlineId = record && record.id ? record.id : (payload && payload.offline_id) || null;
        if (offlineId && Util && Util.shadowStock && Util.shadowStock.recordDeductions) {
          Util.shadowStock.recordDeductions(payload.warehouse_id, offlineId, payload.details || []);
        }
      } catch (e) {}
      try {
        const msg = this.$t
          ? (this.$t('pos.Offline_Sale_Saved') || 'Sale saved offline. It will sync when you are back online.')
          : 'Sale saved offline. It will sync when you are back online.';
        this.makeToast && this.makeToast('success', msg, this.$t ? this.$t('Success') : 'Success');
      } catch (e) {}
      this.$emit('payment-success', {
        id: null,
        payload,
        offline: true,
        offlineId: record && record.id ? record.id : null
      });
      this.$refs.paymentModal && this.$refs.paymentModal.hide && this.$refs.paymentModal.hide();
    },
    resetForm() {
      this.paymentForm = {
        amountDue: this.grandTotal || 0,
        accountId: '',
        date: this.getCurrentDateInTimezone(),
        reference: '',
        notes: ''
      };
      // Clear lines and any per-line state
      this.paymentLines = [];
      this.destroyAllCardElements && this.destroyAllCardElements();
      this.activeCardLineIndex = 0;
      this.sendEmail = false;
      this.sendSMS = false;
      this.paymentNote = '';
      this.saleNote = '';
      this.isCardInputComplete = false;
      this.isSubmitting = false;
      this.currentSaleUuid = null;
    },
    openModal(data = {}) {
      if (data.id) {
        this.isEditMode = true;
        // Load edit data
        Object.assign(this.paymentForm, data);
      } else {
        this.isEditMode = false;
        // Set payment date to current date in configured timezone
        this.paymentForm.date = this.getCurrentDateInTimezone();
        if (data.reference) {
          this.paymentForm.reference = data.reference;
        }
        if (data.notes) {
          this.paymentForm.notes = data.notes;
        }
      }
      // Derive amountDue: prefer explicit data, then prop grandTotal, else 0
      if (Object.prototype.hasOwnProperty.call(data, 'amountDue') && data.amountDue !== undefined && data.amountDue !== null) {
        this.paymentForm.amountDue = Number(data.amountDue) || 0;
      } else {
        this.paymentForm.amountDue = this.grandTotal || 0;
      }
      // Initialize one payment line prefilled with amount due; use system defaults when available
      this.paymentLines = [];
      this.destroyAllCardElements && this.destroyAllCardElements();
      this.activeCardLineIndex = 0;
      const defaultMethodId = this.getDefaultPaymentMethodId();
      const defaultAccountId = this.getDefaultAccountId();
      this.paymentForm.accountId = defaultAccountId;
      this.paymentLines.push({ amount: Number(this.paymentForm.amountDue || 0), paymentMethodId: defaultMethodId, accountId: defaultAccountId });
      this.paymentNote = '';
      this.saleNote = '';
      this.sendEmail = false;
      this.sendSMS = false;
      this.$refs.paymentModal.show();
    }
  }
};
</script>

