<template>
  <div class="main-content reports-page p-2 p-md-4">
    <breadcumb :page="$t('ProfitandLoss')" :folder="$t('Reports')" />

    <!-- Toolbar -->
    <b-card class="toolbar-card shadow-soft mb-3 border-0">
      <div class="d-flex flex-wrap align-items-center">
        <!-- Date Range -->
        <div class="mr-3 mb-2">
          <label class="mb-1 d-block text-muted">{{$t('DateRange')}}</label>
          <date-range-picker
            v-model="dateRange"
            :startDate="dateRange.startDate"
            :endDate="dateRange.endDate"
            :locale-data="locale"
            :autoApply="true"
            :showDropdowns="true"
            :opens="picker.opens" 
            :drops="picker.drops" 
            :parentEl="'body'"
            @update="onDateChange"
          >
            <template v-slot:input="pickerSlot">
              <b-button variant="light" class="btn-pill">
                <i class="i-Calendar-4 mr-1"></i>
                {{ fmtDate(pickerSlot.startDate) }} — {{ fmtDate(pickerSlot.endDate) }}
              </b-button>
            </template>
          </date-range-picker>

        </div>

        <!-- Quick ranges -->
        <div class="mr-3 mb-2">
          <label class="mb-1 d-block text-muted">{{$t('QuickRanges')}}</label>
          <div class="btn-group quick-ranges">
            <b-button size="sm" variant="outline-primary" @click="applyQuick('today')">{{ $t('Today') || 'Today' }}</b-button>
            <b-button size="sm" variant="outline-primary" @click="applyQuick('yesterday')">{{ $t('Yesterday') || 'Yesterday' }}</b-button>
            <b-button size="sm" variant="outline-primary" @click="applyQuick('7d')">7D</b-button>
            <b-button size="sm" variant="outline-primary" @click="applyQuick('30d')">30D</b-button>
            <b-button size="sm" variant="outline-primary" @click="applyQuick('90d')">90D</b-button>
            <b-button size="sm" variant="outline-primary" @click="applyQuick('mtd')">{{$t('MTD')}}</b-button>
            <b-button size="sm" variant="outline-primary" @click="applyQuick('ytd')">{{$t('YTD')}}</b-button>
          </div>
        </div>

        <!-- Warehouse -->
        <div class="mr-3 mb-2">
          <label class="mb-1 d-block text-muted">{{$t('warehouse')}}</label>
          <v-select
            class="w-280"
            @input="onWarehouseChange"
            v-model="warehouse_id"
            :reduce="opt => opt.value"
            :placeholder="$t('Choose_Warehouse')"
            :options="warehouses.map(w => ({label: w.name, value: w.id}))"
            :clearable="true"
          />
        </div>

        <div class="ml-auto mb-2">
          <b-button @click="printTableOnly()" variant="outline-secondary" class="btn-pill mr-2">
            <i class="i-Printer mr-1"></i> {{ $t("print") }}
          </b-button>
          <b-button variant="primary" class="btn-pill" @click="fetchPnl">
            <i class="i-Reload mr-1"></i>{{$t('Refresh')}}
          </b-button>
        </div>
      </div>
    </b-card>

    <!-- Loading skeletons -->
    <div v-if="isLoading" class="mb-4">
      <b-row>
        <b-col md="4" v-for="n in 6" :key="n" class="mb-3">
          <b-skeleton-img class="rounded-xl shadow-soft" height="110px" />
        </b-col>
      </b-row>
    </div>

    <!-- Content -->
    <b-row v-else>
      <b-col md="12" class="mb-3">
        <b-alert show variant="light" class="shadow-soft border-0">
          <div class="d-flex align-items-center">
            <div class="mr-2"><i class="i-Clock text-primary"></i></div>
            <div>
              <strong>{{ fmtDate(dateRange.startDate) }}</strong> — <strong>{{ fmtDate(dateRange.endDate) }}</strong>
              <span v-if="warehouseLabel" class="ml-2 badge badge-light">{{ warehouseLabel }}</span>
            </div>
          </div>
        </b-alert>
      </b-col>

      <!-- KPI Tiles -->
      <b-col md="6" sm="6" class="mb-3">
        <StatTile icon="i-Money-2" :label="$t('Sales')" :sub="`(${num(infos.sales_count)})`" :value="money(infos.sales_sum)" theme="blue" />
      </b-col>
      <b-col md="6" sm="6" class="mb-3">
        <StatTile icon="i-Add-Cart" :label="$t('Purchases')" :sub="`(${num(infos.purchases_count)})`" :value="money(infos.purchases_sum)" theme="teal" />
      </b-col>
      <b-col md="6" sm="6" class="mb-3">
        <StatTile icon="i-Repeat" :label="$t('SalesReturn')" :sub="`(${num(infos.returns_sales_count)})`" :value="money(infos.returns_sales_sum)" theme="orange" />
      </b-col>
      <b-col md="6" sm="6" class="mb-3">
        <StatTile icon="i-Undo" :label="$t('PurchasesReturn')" :sub="`(${num(infos.returns_purchases_count)})`" :value="money(infos.returns_purchases_sum)" theme="purple" />
      </b-col>

      <b-col md="6" sm="6" class="mb-3">
        <StatTile icon="i-Financial" :label="$t('Revenue')" :value="money(infos.total_revenue)" theme="indigo"
                  :hint="`${$t('Sales')} – ${$t('SalesReturn')}`" />
      </b-col>
      <b-col md="6" sm="6" class="mb-3">
        <StatTile icon="i-Wallet" :label="$t('PaiementsReceived')" :value="money(infos.payment_received)" theme="green"
                  :hint="`${$t('PaymentsSales')} + ${$t('PurchasesReturn')}`" />
      </b-col>
      <b-col md="6" sm="6" class="mb-3">
        <StatTile icon="i-Remove-User" :label="$t('PaiementsSent')" :value="money(infos.payment_sent)" theme="rose"
                  :hint="`${$t('PaymentsPurchases')} + ${$t('SalesReturn')} + ${$t('Expenses')}`" />
      </b-col>
      <b-col md="6" sm="6" class="mb-3">
        <StatTile icon="i-Billing" :label="$t('Expenses')" :value="money(infos.expenses_sum)" theme="rose" />
      </b-col>
      <b-col md="6" sm="6" class="mb-3">
        <StatTile icon="i-Money" :label="$t('PaiementsNet')" :value="money(infos.paiement_net)" theme="slate"
                  :hint="`${$t('Recieved')} – ${$t('Sent')}`" />
      </b-col>

      <!-- Profit cards -->
      <b-col md="6" class="mb-3">
        <StatTile icon="i-Bar-Chart" :label="$t('ProfitNet') + ' (FIFO)'" :value="money(infos.profit_fifo)" theme="cyan"
                  :hint="`${$t('Sales')} – ${$t('Product_Cost')} – ${$t('Expenses')}`" />
      </b-col>

      <b-col md="6" class="mb-3">
        <StatTile icon="i-Bar-Chart" :label="$t('ProfitNet') + ' (' + $t('AverageCost') + ')'" :value="money(infos.profit_average_cost)" theme="amber"
                  :hint="`${$t('Sales')} – ${$t('Product_Cost')} – ${$t('Expenses')}`" />
      </b-col>
    </b-row>
  </div>
</template>

<script>
import NProgress from "nprogress";
import { mapGetters } from "vuex";
import DateRangePicker from "vue2-daterange-picker";
import "vue2-daterange-picker/dist/vue2-daterange-picker.css";
import moment from "moment";
import {
  formatPriceDisplay as formatPriceDisplayHelper,
  getPriceFormatSetting
} from "../../../../utils/priceFormat";

const StatTile = {
  name: "StatTile",
  functional: true,
  props: { icon:String, label:String, sub:String, value:[String,Number], hint:String, theme:{type:String,default:'blue'} },
  render(h,{props}) {
    return h('div',{class:['stat-card',`theme-${props.theme}`,'shadow-soft','rounded-xl','mb-2']},[
      h('div',{class:'stat-inner'},[
        h('div',{class:'stat-icon'},[ h('i',{class:[props.icon]}) ]),
        h('div',{class:'stat-content'},[
          h('div',{class:'stat-label'},props.label),
          props.sub ? h('div',{class:'stat-sub text-muted'},props.sub) : null,
          h('div',{class:'stat-value'},props.value),
          props.hint ? h('div',{class:'stat-hint text-muted'},props.hint) : null
        ])
      ])
    ]);
  }
};

export default {
  metaInfo: { title: "Profit & Loss" },
  components: {
    "date-range-picker": DateRangePicker,
    StatTile
  },
  data() {
    const start = moment().startOf('day').toDate();
    const end   = moment().endOf('day').toDate();
    return {
      warehouses: [],
      warehouse_id: null,
      isLoading: true,
      infos: {},
      dateRange: { startDate: start, endDate: end }, // default: Today
      picker: { opens: 'right', drops: 'auto' },
      locale: {
        Label: this.$t("Apply") || "Apply",
        cancelLabel: this.$t("Cancel") || "Cancel",
        weekLabel: "W",
        customRangeLabel: this.$t("CustomRange") || "Custom Range",
        daysOfWeek: moment.weekdaysMin(),
        monthNames: moment.monthsShort(),
        firstDay: 1
      },
    };
  },
  computed: {
    ...mapGetters(["currentUser"]),
    currency(){ return (this.currentUser && this.currentUser.currency) || "USD"; },
    warehouseLabel() {
      const w = this.warehouses.find(w => w.id === this.warehouse_id);
      return w ? w.name : null;
    },
  },

  mounted() {
    this.updatePickerPlacement();
    window.addEventListener('resize', this.updatePickerPlacement);
  },
  beforeDestroy() { // or unmounted() in Vue 3
    window.removeEventListener('resize', this.updatePickerPlacement);
  },
  methods: {
    updatePickerPlacement() {
      const isXs = window.matchMedia('(max-width: 576px)').matches;
      this.picker.opens = isXs ? 'center' : 'right';
      this.picker.drops = 'auto'; // lets it choose up/down to stay visible
    },

    fmtDate(d){ return moment(d).format('YYYY-MM-DD'); },
    num(v){ const n = parseFloat(v || 0); return isNaN(n)?0:n; },
    // Price formatting for display only (does NOT affect calculations or stored values)
    // Uses the global/system price_format setting when available; otherwise falls back
    // to the existing Intl.NumberFormat behavior to preserve current behavior.
    money(v){
      try {
        const n = this.num(v);
        const key = this.price_format_key || getPriceFormatSetting({ store: this.$store });
        if (key) {
          this.price_format_key = key;
        }
        const effectiveKey = key || null;
        const formatted = formatPriceDisplayHelper(n, 2, effectiveKey);
        return `${this.currency} ${formatted}`;
      } catch(e){
        try {
          return new Intl.NumberFormat(undefined,{style:'currency',currency:this.currency}).format(this.num(v));
        } catch(e2) {
          return `${this.currency} ${this.num(v).toLocaleString()}`;
        }
      }
    },
    shortMoney(v){
      const n = this.num(v);
      return new Intl.NumberFormat(undefined,{ notation:'compact', maximumFractionDigits:1 }).format(n);
    },

    onDateChange(){ this.fetchPnl(); },
    onWarehouseChange(){ this.fetchPnl(); },

    applyQuick(kind){
      const now = moment();
      let start, end;

      if (kind === 'today')     { start = now.clone().startOf('day'); end = now.clone().endOf('day'); }
      if (kind === 'yesterday') { start = now.clone().subtract(1,'day').startOf('day'); end = now.clone().subtract(1,'day').endOf('day'); }
      if (kind === '7d')        { start = now.clone().subtract(6,'days').startOf('day'); end = now.clone().endOf('day'); }
      if (kind === '30d')       { start = now.clone().subtract(29,'days').startOf('day'); end = now.clone().endOf('day'); }
      if (kind === '90d')       { start = now.clone().subtract(89,'days').startOf('day'); end = now.clone().endOf('day'); }
      if (kind === 'mtd')       { start = now.clone().startOf('month'); end = now.clone().endOf('day'); }
      if (kind === 'ytd')       { start = now.clone().startOf('year'); end = now.clone().endOf('day'); }

      this.dateRange = { startDate: start.toDate(), endDate: end.toDate() };
      this.fetchPnl();
    },

    //------ Print Table Only
    printTableOnly() {
      const title = `${this.$t("Reports")} / ${this.$t("ProfitandLoss")}`;
      const dateRangeText = `${this.fmtDate(this.dateRange.startDate)} — ${this.fmtDate(this.dateRange.endDate)}`;
      const warehouseText = this.warehouseLabel ? ` (${this.warehouseLabel})` : '';

      // Build table HTML with all KPI information
      let tableHtml = `<table class="rpt-table">`;

      tableHtml += `<thead><tr><th colspan="2" class="rpt-th-title">${title}</th></tr>`;
      tableHtml += `<tr><td colspan="2" class="rpt-td-meta">${dateRangeText}${warehouseText}</td></tr>`;
      tableHtml += `</thead>`;

      tableHtml += `<tbody>`;

      tableHtml += `<tr><td class="rpt-td rpt-w600">${this.$t('Sales')} (${this.num(this.infos.sales_count)})</td><td class="rpt-td-right">${this.money(this.infos.sales_sum)}</td></tr>`;
      tableHtml += `<tr><td class="rpt-td rpt-w600">${this.$t('Purchases')} (${this.num(this.infos.purchases_count)})</td><td class="rpt-td-right">${this.money(this.infos.purchases_sum)}</td></tr>`;
      tableHtml += `<tr><td class="rpt-td rpt-w600">${this.$t('SalesReturn')} (${this.num(this.infos.returns_sales_count)})</td><td class="rpt-td-right">${this.money(this.infos.returns_sales_sum)}</td></tr>`;
      tableHtml += `<tr><td class="rpt-td rpt-w600">${this.$t('PurchasesReturn')} (${this.num(this.infos.returns_purchases_count)})</td><td class="rpt-td-right">${this.money(this.infos.returns_purchases_sum)}</td></tr>`;

      tableHtml += `<tr><td colspan="2" class="rpt-td-sep"></td></tr>`;

      tableHtml += `<tr><td class="rpt-td rpt-w700 rpt-bg-revenue">${this.$t('Revenue')}</td><td class="rpt-td-right rpt-w700 rpt-bg-revenue">${this.money(this.infos.total_revenue)}</td></tr>`;
      tableHtml += `<tr><td class="rpt-td rpt-w600">${this.$t('PaiementsReceived')}</td><td class="rpt-td-right">${this.money(this.infos.payment_received)}</td></tr>`;
      tableHtml += `<tr><td class="rpt-td rpt-w600">${this.$t('PaiementsSent')}</td><td class="rpt-td-right">${this.money(this.infos.payment_sent)}</td></tr>`;
      tableHtml += `<tr><td class="rpt-td rpt-w600">${this.$t('Expenses')}</td><td class="rpt-td-right">${this.money(this.infos.expenses_sum)}</td></tr>`;
      tableHtml += `<tr><td class="rpt-td rpt-w700 rpt-bg-paiement-net">${this.$t('PaiementsNet')}</td><td class="rpt-td-right rpt-w700 rpt-bg-paiement-net">${this.money(this.infos.paiement_net)}</td></tr>`;

      tableHtml += `<tr><td colspan="2" class="rpt-td-sep"></td></tr>`;

      tableHtml += `<tr><td class="rpt-td rpt-w700 rpt-bg-profit-fifo">${this.$t('ProfitNet')} (FIFO)</td><td class="rpt-td-right rpt-w700 rpt-bg-profit-fifo">${this.money(this.infos.profit_fifo)}</td></tr>`;
      tableHtml += `<tr><td class="rpt-td rpt-w700 rpt-bg-profit-avg">${this.$t('ProfitNet')} (${this.$t('AverageCost')})</td><td class="rpt-td-right rpt-w700 rpt-bg-profit-avg">${this.money(this.infos.profit_average_cost)}</td></tr>`;

      tableHtml += `</tbody></table>`;

      const w = window.open("", "_blank");
      if (!w) {
        alert("Please allow popups to print");
        return;
      }

      const links = Array.from(document.querySelectorAll('link[rel="stylesheet"]'))
        .map(l => l.outerHTML)
        .join("\n");

      const doc = w.document;
      doc.open();
      doc.write(`<!doctype html>
<html>
  <head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <base href="${window.location.origin}/" />
    <title>${title}</title>
    ${links}
    <style>
      @media print { 
        body, body * { visibility: visible !important; }
        @page { size: A4; margin: 1cm; }
      }
      body { margin: 0.3cm; font-family: Arial, sans-serif; }
      .print-header { font-weight: 600; margin-bottom: 8px; font-size: 14px; }
      table { width: 100%; border-collapse: collapse; }
      th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
      th { background-color: #f5f5f5; font-weight: bold; }
    </style>
  </head>
  <body>
    <div class="print-header">${title}</div>
    ${tableHtml}
  </body>
</html>`);
      doc.close();

      w.focus();
      setTimeout(() => {
        w.print();
        w.close();
      }, 400);
    },

    fetchPnl(){
      NProgress.start(); NProgress.set(0.1);
      this.isLoading = true;
      const from = this.fmtDate(this.dateRange.startDate);
      const to   = this.fmtDate(this.dateRange.endDate);
      const wh   = this.warehouse_id || '';

      axios.get(`report/profit_and_loss?from=${from}&to=${to}&warehouse_id=${wh}`)
        .then(({data})=>{
          this.infos = data.data || {};
          this.warehouses = data.warehouses || [];
          this.isLoading = false; NProgress.done();
        })
        .catch(()=>{ this.isLoading = false; NProgress.done(); });
    }
  },
  created(){ this.fetchPnl(); }
};
</script>


