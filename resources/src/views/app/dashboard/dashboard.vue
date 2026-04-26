<template>
  <div class="main-content">
    <div v-if="loading" class="loading_page spinner spinner-primary mr-3"></div>

    <div v-else-if="!loading && currentUserPermissions && currentUserPermissions.includes('dashboard')" class="dashboard-static" :style="dashboardFontStyle">
      <template v-for="sectionId in orderedDashboardSections">
        <!-- Header -->
        <div v-if="sectionId === 'header'" :key="sectionId" class="dashboard-header mb-3">
          <div class="row align-items-center">
            <div class="col-md-6">
              <h2 class="mb-1 text-dark">{{ $t('dashboard') }}</h2>
              <p class="welcome-text mb-0">{{ $t('Welcome_back_message', { username: currentUser.username }) }}</p>
            </div>
            <div class="col-md-6 text-right">
              <div class="dashboard-header-filters d-flex align-items-center justify-content-end gap-2 flex-wrap">
                <div class="warehouse-filter">
                  <v-select
                    @input="Selected_Warehouse"
                    v-model="warehouse_id"
                    :reduce="label => label.value"
                    :placeholder="$t('Filter_by_warehouse')"
                    :options="warehouses.map(w => ({label:w.name, value:w.id}))"
                    :clearable="true"
                  >
                    <template v-slot:option="option">
                      <i class="i-Home1 mr-2"></i>
                      {{ option.label }}
                    </template>
                    <template v-slot:selected-option="option">
                      <i class="i-Home1 mr-2"></i>
                      {{ option ? option.label : $t('Filter_by_warehouse') }}
                    </template>
                  </v-select>
                </div>
                <div class="date-range-filter">
                  <date-range-picker
                    v-model="dateRange"
                    :locale-data="locale"
                    :autoApply="true"
                    :showDropdowns="true"
                    :opens="'left'"
                    :drops="'down'"
                    @update="Submit_filter_dateRange"
                  >
                    <template v-slot:input="picker">
                      <button type="button" class="date-picker-header-btn">
                        <i class="i-Calendar-4 mr-2"></i>
                        <span>{{ fmt(picker.startDate) }} - {{ fmt(picker.endDate) }}</span>
                      </button>
                    </template>
                  </date-range-picker>
                </div>
              </div>
            </div>
          </div>
        </div>

        <!-- Stat cards row 1 -->
        <b-row v-else-if="sectionId === 'stat_cards_1'" :key="sectionId" class="mb-3 align-items-stretch">
          <b-col md="3" sm="6" class="mb-3 mb-md-0">
            <div class="stat-card sales-card h-100">
              <div class="stat-card-icon"><i class="i-Full-Cart"></i></div>
              <div class="stat-card-content">
                <p class="stat-card-label">{{ $t('Sales') }}</p>
                <h3 class="stat-card-value">{{ formatPriceWithSymbol(currentUser && currentUser.currency, report_today.today_sales || 0, 2) }}</h3>
                <router-link to="/app/sales/list" class="stat-card-link">{{ $t('View') }} {{ $t('All') }} {{ $t('Sales') }}</router-link>
              </div>
            </div>
          </b-col>
          <b-col md="3" sm="6" class="mb-3 mb-md-0">
            <div class="stat-card purchases-card h-100">
              <div class="stat-card-icon"><i class="i-Add-Cart"></i></div>
              <div class="stat-card-content">
                <p class="stat-card-label">{{ $t('Purchases') }}</p>
                <h3 class="stat-card-value">{{ formatPriceWithSymbol(currentUser && currentUser.currency, report_today.today_purchases || 0, 2) }}</h3>
                <router-link to="/app/purchases/list" class="stat-card-link">{{ $t('View') }} {{ $t('All') }} {{ $t('Purchases') }}</router-link>
              </div>
            </div>
          </b-col>
          <b-col md="3" sm="6" class="mb-3 mb-md-0">
            <div class="stat-card returns-card h-100">
              <div class="stat-card-icon"><i class="i-Right-4"></i></div>
              <div class="stat-card-content">
                <p class="stat-card-label">{{ $t('SalesReturn') }}</p>
                <h3 class="stat-card-value">{{ formatPriceWithSymbol(currentUser && currentUser.currency, report_today.return_sales || 0, 2) }}</h3>
                <router-link to="/app/sale_return/list" class="stat-card-link">{{ $t('View') }} {{ $t('Returns') }}</router-link>
              </div>
            </div>
          </b-col>
          <b-col md="3" sm="6" class="mb-3 mb-md-0">
            <div class="stat-card revenue-card h-100">
              <div class="stat-card-icon"><i class="i-Left-4"></i></div>
              <div class="stat-card-content">
                <p class="stat-card-label">{{ $t('PurchasesReturn') }}</p>
                <h3 class="stat-card-value">{{ formatPriceWithSymbol(currentUser && currentUser.currency, report_today.return_purchases || 0, 2) }}</h3>
                <router-link to="/app/purchase_return/list" class="stat-card-link">{{ $t('View') }} {{ $t('Returns') }}</router-link>
              </div>
            </div>
          </b-col>
        </b-row>

        <!-- Stat cards row 2 -->
        <b-row v-else-if="sectionId === 'stat_cards_2'" :key="sectionId" class="mb-3 align-items-stretch">
          <b-col md="3" sm="6" class="mb-3 mb-md-0">
            <div class="stat-card sales-due-card h-100">
              <div class="stat-card-icon"><i class="i-Money-2"></i></div>
              <div class="stat-card-content">
                <p class="stat-card-label">{{ $t('Sales_Due') }}</p>
                <h3 class="stat-card-value">{{ formatPriceWithSymbol(currentUser && currentUser.currency, report_today.sales_due || 0, 2) }}</h3>
                <router-link to="/app/sales/list" class="stat-card-link">{{ $t('View') }} {{ $t('All') }} {{ $t('Sales') }}</router-link>
              </div>
            </div>
          </b-col>
          <b-col md="3" sm="6" class="mb-3 mb-md-0">
            <div class="stat-card purchase-due-card h-100">
              <div class="stat-card-icon"><i class="i-Money-Bag"></i></div>
              <div class="stat-card-content">
                <p class="stat-card-label">{{ $t('Total_Purchase_Due') }}</p>
                <h3 class="stat-card-value">{{ formatPriceWithSymbol(currentUser && currentUser.currency, report_today.purchase_due || 0, 2) }}</h3>
                <router-link to="/app/purchases/list" class="stat-card-link">{{ $t('View') }} {{ $t('All') }} {{ $t('Purchases') }}</router-link>
              </div>
            </div>
          </b-col>
          <b-col md="3" sm="6" class="mb-3 mb-md-0">
            <div class="stat-card invoices-card h-100">
              <div class="stat-card-icon"><i class="i-File-TXT"></i></div>
              <div class="stat-card-content">
                <p class="stat-card-label">{{ $t('Invoice') }}</p>
                <h3 class="stat-card-value">{{ report_today.today_invoices ? report_today.today_invoices : 0 }}</h3>
                <router-link to="/app/sales/list" class="stat-card-link">{{ $t('View') }} {{ $t('All') }} {{ $t('Sales') }}</router-link>
              </div>
            </div>
          </b-col>
          <b-col md="3" sm="6" class="mb-3 mb-md-0">
            <div class="stat-card profit-card h-100">
              <div class="stat-card-icon"><i class="i-Money-2"></i></div>
              <div class="stat-card-content">
                <p class="stat-card-label">{{ $t('Profit') }}</p>
                <h3 class="stat-card-value">{{ formatPriceWithSymbol(currentUser && currentUser.currency, report_today.today_profit || 0, 2) }}</h3>
                <router-link to="/app/reports/profit_and_loss" class="stat-card-link">{{ $t('View') }} {{ $t('Profit_and_Loss') || $t('Profit') }}</router-link>
              </div>
            </div>
          </b-col>
        </b-row>

          <!-- Chart: Sales & Purchases -->
        <b-row v-else-if="sectionId === 'chart_sales_purchases'" :key="sectionId" class="mb-3 align-items-stretch">
          <b-col cols="12">
            <div class="chart-card h-100">
              <div class="chart-card-header">
                <h4 class="chart-card-title">{{ $t('Sales') }} &amp; {{ $t('Purchases') }}</h4>
              </div>
              <div class="chart-card-body">
                <apexchart v-if="!loading" type="bar" height="350" :options="chartSalesOptions" :series="chartSalesSeries"></apexchart>
                <div v-else class="text-center py-5"><div class="spinner spinner-primary"></div></div>
              </div>
            </div>
          </b-col>
        </b-row>

        <!-- Chart: Top Selling -->
        <b-row v-else-if="sectionId === 'chart_top_selling'" :key="sectionId" class="mb-3 align-items-stretch">
          <b-col cols="12">
            <div class="chart-card h-100">
              <div class="chart-card-header">
                <h4 class="chart-card-title">{{ $t('Top_Selling_Products') }} ({{ new Date().getFullYear() }})</h4>
              </div>
              <div class="chart-card-body">
                <apexchart v-if="!loading" type="donut" height="350" :options="chartProductOptions" :series="chartProductSeries"></apexchart>
                <div v-else class="text-center py-5"><div class="spinner spinner-primary"></div></div>
              </div>
            </div>
          </b-col>
        </b-row>

        <!-- Sales by Payment + Stock Value -->
        <b-row v-else-if="sectionId === 'sales_by_payment_stock_value'" :key="sectionId" class="mb-3 align-items-stretch">
          <b-col md="6" class="mb-3 mb-md-0">
            <div class="info-card h-100">
              <div class="info-card-header">
                <h4 class="info-card-title">{{ $t('Sales_by_Payment') || 'Sales by Payment' }}</h4>
                <div class="info-card-menu"><i class="i-More-Vertical"></i></div>
              </div>
              <div class="info-card-body">
                <div v-for="(payment, index) in sales_by_payment" :key="index" class="info-card-item">
                  <div class="info-card-item-header">
                    <div class="info-card-item-label">
                      <span class="info-card-dot" :class="'dot-' + payment.color"></span>
                      <span>{{ payment.name }}</span>
                    </div>
                    <div class="info-card-item-value">
                      {{ formatPriceWithSymbol(currentUser && currentUser.currency, payment.amount || 0, 2) }}
                      <span class="info-card-percentage">({{ payment.percentage }}%)</span>
                    </div>
                  </div>
                  <div class="info-card-progress">
                    <div class="info-card-progress-bar" :class="'progress-' + payment.color" :style="{ width: payment.percentage + '%' }"></div>
                  </div>
                </div>
              </div>
            </div>
          </b-col>
          <b-col md="6" class="mb-3 mb-md-0">
            <div class="info-card h-100">
              <div class="info-card-header">
                <h4 class="info-card-title">{{ $t('Stock_Value') || 'Stock Value' }}</h4>
                <div class="info-card-menu"><i class="i-More-Vertical"></i></div>
              </div>
              <div class="info-card-body">
                <div class="info-card-item stock-value-item">
                  <div class="info-card-item-header">
                    <div class="info-card-item-label">
                      <div class="info-card-icon stock-icon-cost"><i class="i-Dollar-Sign"></i></div>
                      <span>{{ $t('Stock_Value_by_Cost') || 'Stock Value by Cost' }}</span>
                    </div>
                    <div class="info-card-item-value">{{ formatPriceWithSymbol(currentUser && currentUser.currency, stock_value.by_cost || 0, 2) }}</div>
                  </div>
                </div>
                <div class="info-card-item stock-value-item">
                  <div class="info-card-item-header">
                    <div class="info-card-item-label">
                      <div class="info-card-icon stock-icon-retail"><i class="i-Tag"></i></div>
                      <span>{{ $t('Stock_Value_by_Retail') || 'Stock Value by Retail' }}</span>
                    </div>
                    <div class="info-card-item-value">{{ formatPriceWithSymbol(currentUser && currentUser.currency, stock_value.by_retail || 0, 2) }}</div>
                  </div>
                </div>
                <div class="info-card-item stock-value-item">
                  <div class="info-card-item-header">
                    <div class="info-card-item-label">
                      <div class="info-card-icon stock-icon-wholesale"><i class="i-Box"></i></div>
                      <span>{{ $t('Stock_Value_by_Wholesale') || 'Stock Value by Wholesale' }}</span>
                    </div>
                    <div class="info-card-item-value">{{ formatPriceWithSymbol(currentUser && currentUser.currency, stock_value.by_wholesale || 0, 2) }}</div>
                  </div>
                </div>
              </div>
            </div>
          </b-col>
        </b-row>

        <!-- Chart: Payment Sent/Received -->
        <b-row v-else-if="sectionId === 'chart_payment_sent_received'" :key="sectionId" class="mb-3 align-items-stretch">
          <b-col cols="12">
            <div class="chart-card h-100">
              <div class="chart-card-header">
                <h4 class="chart-card-title">{{ $t('Payment_Sent_Received') }}</h4>
              </div>
              <div class="chart-card-body">
                <apexchart v-if="!loading" type="area" height="350" :options="chartPaymentOptions" :series="chartPaymentSeries"></apexchart>
                <div v-else class="text-center py-5"><div class="spinner spinner-primary"></div></div>
              </div>
            </div>
          </b-col>
        </b-row>

        <!-- Chart: Top Customers -->
        <b-row v-else-if="sectionId === 'chart_top_customers'" :key="sectionId" class="mb-3 align-items-stretch">
          <b-col cols="12">
            <div class="chart-card h-100">
              <div class="chart-card-header">
                <h4 class="chart-card-title">{{ $t('TopCustomers') }} ({{ CurrentMonth }})</h4>
              </div>
              <div class="chart-card-body">
                <apexchart v-if="!loading" type="pie" height="350" :options="chartCustomerOptions" :series="chartCustomerSeries"></apexchart>
                <div v-else class="text-center py-5"><div class="spinner spinner-primary"></div></div>
              </div>
            </div>
          </b-col>
        </b-row>

        <!-- Table: Stock Alert -->
        <b-row v-else-if="sectionId === 'table_stock_alert'" :key="sectionId" class="mb-3 align-items-stretch">
          <b-col cols="12">
            <div class="table-card h-100">
              <div class="table-card-header">
                <h4 class="table-card-title">{{ $t('StockAlert') }}</h4>
                <router-link to="/app/products/list" class="table-card-link">{{ $t('View') }} {{ $t('All') }} <i class="i-Arrow-Right"></i></router-link>
              </div>
              <div class="table-card-body">
                <vue-good-table
                  :columns="columns_stock"
                  row-style-class="text-left"
                  :rows="stock_alerts"
                  :pagination-options="{ enabled: false }"
                >
                  <template slot="table-row" slot-scope="props">
                    <div v-if="props.column.field == 'stock_alert'">
                      <span class="stock-alert-badge">{{ props.row.stock_alert }}</span>
                    </div>
                  </template>
                </vue-good-table>
              </div>
            </div>
          </b-col>
        </b-row>

        <!-- Table: Top Selling Products -->
        <b-row v-else-if="sectionId === 'table_top_selling_products'" :key="sectionId" class="mb-3 align-items-stretch">
          <b-col cols="12">
            <div class="table-card h-100">
              <div class="table-card-header">
                <h4 class="table-card-title">{{ $t('Top_Selling_Products') }} ({{ CurrentMonth }})</h4>
              </div>
              <div class="table-card-body">
                <vue-good-table
                  :columns="columns_products"
                  row-style-class="text-left"
                  :rows="products"
                  :pagination-options="{ enabled: false }"
                >
                  <template slot="table-row" slot-scope="props">
                    <div v-if="props.column.field == 'total'">
                      <span class="font-weight-bold text-success">{{ formatPriceWithSymbol(currentUser && currentUser.currency, props.row.total, 2) }}</span>
                    </div>
                  </template>
                </vue-good-table>
              </div>
            </div>
          </b-col>
        </b-row>

        <!-- Table: Recent Sales -->
        <b-row v-else-if="sectionId === 'table_recent_sales'" :key="sectionId" class="mb-3">
          <b-col cols="12">
            <div class="table-card">
              <div class="table-card-header">
                <h4 class="table-card-title">{{ $t('Recent_Sales') }}</h4>
                <router-link to="/app/sales/list" class="table-card-link">{{ $t('View') }} {{ $t('All') }} <i class="i-Arrow-Right"></i></router-link>
              </div>
              <div class="table-card-body">
                <vue-good-table
                  v-if="!loading"
                  :columns="columns_sales"
                  row-style-class="text-left"
                  :rows="sales"
                  :pagination-options="{ enabled: false }"
                >
                  <template slot="table-row" slot-scope="props">
                    <div v-if="props.column.field == 'statut'">
                      <span v-if="props.row.statut == 'completed'" class="badge badge-success">{{ $t('complete') }}</span>
                      <span v-else-if="props.row.statut == 'pending'" class="badge badge-info">{{ $t('Pending') }}</span>
                      <span v-else class="badge badge-warning">{{ $t('Ordered') }}</span>
                    </div>
                    <div v-else-if="props.column.field == 'payment_status'">
                      <span v-if="props.row.payment_status == 'paid'" class="badge badge-success">{{ $t('Paid') }}</span>
                      <span v-else-if="props.row.payment_status == 'partial'" class="badge badge-primary">{{ $t('partial') }}</span>
                      <span v-else class="badge badge-warning">{{ $t('Unpaid') }}</span>
                    </div>
                    <span v-else-if="props.column.field == 'GrandTotal'">{{ formatPriceWithSymbol(currentUser && currentUser.currency, props.row.GrandTotal, 2) }}</span>
                    <span v-else-if="props.column.field == 'paid_amount'">{{ formatPriceWithSymbol(currentUser && currentUser.currency, props.row.paid_amount, 2) }}</span>
                    <span v-else-if="props.column.field == 'due'">{{ formatPriceWithSymbol(currentUser && currentUser.currency, props.row.due, 2) }}</span>
                  </template>
                </vue-good-table>
              </div>
            </div>
          </b-col>
        </b-row>
      </template>
    </div>

    <div v-else>
      <div class="welcome-card">
        <div class="welcome-icon">
          <i class="i-Home1"></i>
        </div>
        <h3>{{ $t('Welcome_to_your_Dashboard') }}</h3>
        <p class="text-muted">{{ $t('No_dashboard_permission') }}</p>
      </div>
    </div>
  </div>
</template>

<script>
import { mapGetters } from "vuex";
import VueApexCharts from "vue-apexcharts";
import DateRangePicker from "vue2-daterange-picker";
import "vue2-daterange-picker/dist/vue2-daterange-picker.css";
import moment from "moment";
import {
  formatPriceDisplay as formatPriceDisplayHelper,
  getPriceFormatSetting
} from "../../../utils/priceFormat";

export default {
  components: {
    apexchart: VueApexCharts,
    "date-range-picker": DateRangePicker,
  },
  metaInfo: { title: "Dashboard" },
  data() {
    // Initial range (will be overwritten from setting in mounted)
    const end = moment().endOf("day");
    const start = end.clone().subtract(6, "days").startOf("day");
    return {
      dateRange: { startDate: start.toDate(), endDate: end.toDate() },
      startDate: start.format("YYYY-MM-DD"),
      endDate: end.format("YYYY-MM-DD"),
      defaultDateRange: "week",
      locale: {
        Label: this.$t("Apply") || "Apply",
        cancelLabel: this.$t("Cancel") || "Cancel",
        weekLabel: "W",
        customRangeLabel: this.$t("CustomRange") || "Custom Range",
        daysOfWeek: moment.weekdaysMin(),
        monthNames: moment.monthsShort(),
        firstDay: 1
      },
      today_mode: true,

      sales: [],
      warehouses: [],
      warehouse_id: "",
      stock_alerts: [],
      report_today: {
        revenue: 0,
        today_purchases: 0,
        today_sales: 0,
        return_sales: 0,
        return_purchases: 0,
        // new summary metrics
        sales_due: 0,
        purchase_due: 0,
        today_invoices: 0,
        today_profit: 0
      },
      products: [],
      CurrentMonth: "",
      loading: true,
      // Optional price format key for frontend display (loaded from system settings/Vuex store)
      price_format_key: null,

      // Dashboard widget order (from System Settings); array of section ids
      dashboardSectionOrder: [],

      // Dashboard font (from System Settings)
      dashboardFontSize: "",
      dashboardFontFamily: "",

      // Sales by Payment data
      sales_by_payment: [
        { name: 'Cash', amount: 0, percentage: 0, color: 'orange' },
        { name: 'Card', amount: 0, percentage: 0, color: 'blue' },
        { name: 'Bank Transfer', amount: 0, percentage: 0, color: 'green' },
        { name: 'Cheque', amount: 0, percentage: 0, color: 'grey' }
      ],

      // Stock Value data
      stock_value: {
        by_cost: 0,
        by_retail: 0,
        by_wholesale: 0
      },

      // ApexCharts data
      chartSalesSeries: [],
      chartProductSeries: [],
      chartCustomerSeries: [],
      chartPaymentSeries: [],

      // ApexCharts options
      chartSalesOptions: {},
      chartProductOptions: {},
      chartCustomerOptions: {},
      chartPaymentOptions: {}
    };
  },
  computed: {
    ...mapGetters(["currentUserPermissions", "currentUser"]),

    columns_sales() {
      return [
        { label: this.$t("Reference"), field: "Ref", tdClass: "text-left", thClass: "text-left", sortable: false },
        { label: this.$t("Customer"), field: "client_name", tdClass: "text-left", thClass: "text-left", sortable: false },
        { label: this.$t("warehouse"), field: "warehouse_name", tdClass: "text-left", thClass: "text-left", sortable: false },
        { label: this.$t("Status"), field: "statut", tdClass: "text-left", thClass: "text-left", sortable: false },
        { label: this.$t("Total"), field: "GrandTotal", tdClass: "text-left", thClass: "text-left", sortable: false },
        { label: this.$t("Paid"), field: "paid_amount", tdClass: "text-left", thClass: "text-left", sortable: false },
        { label: this.$t("Due"), field: "due", tdClass: "text-left", thClass: "text-left", sortable: false },
        { label: this.$t("PaymentStatus"), field: "payment_status", sortable: false, tdClass: "text-left", thClass: "text-left" }
      ];
    },
    columns_stock() {
      return [
        { label: this.$t("ProductCode"), field: "code", tdClass: "text-left", thClass: "text-left", sortable: false },
        { label: this.$t("ProductName"), field: "name", tdClass: "text-left", thClass: "text-left", sortable: false },
        { label: this.$t("warehouse"), field: "warehouse", tdClass: "text-left", thClass: "text-left", sortable: false },
        { label: this.$t("Quantity"), field: "quantity", tdClass: "text-left", thClass: "text-left", sortable: false },
        { label: this.$t("AlertQuantity"), field: "stock_alert", tdClass: "text-left", thClass: "text-left", sortable: false }
      ];
    },
    columns_products() {
      return [
        { label: this.$t("ProductName"), field: "name", tdClass: "text-left", thClass: "text-left", sortable: false },
        { label: this.$t("TotalSales"), field: "total_sales", tdClass: "text-left", thClass: "text-left", sortable: false },
        { label: this.$t("TotalAmount"), field: "total", tdClass: "text-left", thClass: "text-left", sortable: false }
      ];
    },

    // Default section ids (must match System Settings > Dashboard tab)
    defaultDashboardSectionIds() {
      return [
        "header",
        "stat_cards_1",
        "stat_cards_2",
        "chart_sales_purchases",
        "chart_top_selling",
        "sales_by_payment_stock_value",
        "chart_payment_sent_received",
        "chart_top_customers",
        "table_stock_alert",
        "table_top_selling_products",
        "table_recent_sales"
      ];
    },

    // Ordered list of section ids for display (saved order + any new sections appended)
    orderedDashboardSections() {
      const saved = this.dashboardSectionOrder || [];
      const defaultIds = this.defaultDashboardSectionIds || [];
      const byId = {};
      defaultIds.forEach(id => { byId[id] = true; });
      const ordered = [];
      saved.forEach(id => {
        if (byId[id]) {
          ordered.push(id);
          delete byId[id];
        }
      });
      defaultIds.forEach(id => {
        if (byId[id]) ordered.push(id);
      });
      return ordered.length ? ordered : defaultIds;
    },

    dashboardFontStyle() {
      const s = {};
      if (this.dashboardFontSize) s.fontSize = this.dashboardFontSize + "px";
      if (this.dashboardFontFamily) s.fontFamily = this.dashboardFontFamily;
      return s;
    }
  },
  methods: {
    fmt(d) {
      return moment(d).format("YYYY-MM-DD");
    },

    quick(key) {
      const end = moment().endOf("day");
      let start = end.clone();
      switch (key) {
        case "today": start = end.clone().startOf("day"); break;
        case "7d": start = end.clone().subtract(6, "days").startOf("day"); break;
        case "30d": start = end.clone().subtract(29, "days").startOf("day"); break;
        case "90d": start = end.clone().subtract(89, "days").startOf("day"); break;
        case "mtd": start = moment().startOf("month"); break;
        case "ytd": start = moment().startOf("year"); break;
      }
      this.dateRange = { startDate: start.toDate(), endDate: end.toDate() };
      this.startDate = start.format("YYYY-MM-DD");
      this.endDate = end.format("YYYY-MM-DD");
      this.all_dashboard_data();
    },

    Submit_filter_dateRange() {
      const s = moment(this.dateRange.startDate);
      const e = moment(this.dateRange.endDate);
      this.startDate = s.format("YYYY-MM-DD");
      this.endDate = e.format("YYYY-MM-DD");
      this.all_dashboard_data();
    },

    get_data_loaded() {
      if (this.today_mode) {
        const end = moment().endOf("day");
        let start = end.clone();
        const range = this.defaultDateRange || "week";
        if (range === "today") {
          start = end.clone().startOf("day");
        } else if (range === "week") {
          start = end.clone().subtract(6, "days").startOf("day");
        } else if (range === "month") {
          start = moment().startOf("month");
        } else {
          start = end.clone().subtract(6, "days").startOf("day");
        }
        this.startDate = start.format("YYYY-MM-DD");
        this.endDate = end.format("YYYY-MM-DD");
        this.dateRange = { startDate: start.toDate(), endDate: end.toDate() };
      }
    },

    Selected_Warehouse(value) {
      if (value === null) this.warehouse_id = "";
      this.all_dashboard_data();
    },

    all_dashboard_data() {
      // Show full-page loading spinner while fetching dashboard data
      this.loading = true;
      this.get_data_loaded();
      axios
        .get(`/dashboard_data?warehouse_id=${this.warehouse_id}&to=${this.endDate}&from=${this.startDate}`)
        .then(response => {
          this.today_mode = false;
          const responseData = response.data;
          const seriesSalesName = this.$t('Sales');
          const seriesPurchasesName = this.$t('Purchases');
          const amountLabel = this.$t('Amount');
          const totalSalesLabel = this.$t('Total_Sales');
          const salesLabel = this.$t('Sales');
          const paymentSentName = this.$t('Payment_Sent');
          const paymentReceivedName = this.$t('Payment_Received');

          // Ensure numeric values are properly converted (backend now returns raw numbers)
          const reportData = response.data.report_dashboard.original.report;
          this.report_today = {
            ...reportData,
            today_sales: Number(reportData.today_sales) || 0,
            sales_due: Number(reportData.sales_due) || 0,
            return_sales: Number(reportData.return_sales) || 0,
            today_purchases: Number(reportData.today_purchases) || 0,
            purchase_due: Number(reportData.purchase_due) || 0,
            return_purchases: Number(reportData.return_purchases) || 0,
            today_profit: Number(reportData.today_profit) || 0,
            today_invoices: Number(reportData.today_invoices) || 0,
          };
          this.warehouses = response.data.warehouses;
          this.stock_alerts = response.data.report_dashboard.original.stock_alert;
          this.products = response.data.report_dashboard.original.products;
          this.sales = response.data.report_dashboard.original.last_sales;

          // Process Sales by Payment data (filtered by date and warehouse)
          if (response.data.sales_by_payment && Array.isArray(response.data.sales_by_payment)) {
            // Backend returns complete data with percentages, use it directly
            this.sales_by_payment = response.data.sales_by_payment.map(payment => ({
              name: payment.name,
              amount: Number(payment.amount) || 0,
              percentage: Number(payment.percentage) || 0,
              color: payment.color || 'grey'
            }));
          }

          // Process Stock Value data (filtered by warehouse only)
          if (response.data.stock_value) {
            this.stock_value = {
              by_cost: Number(response.data.stock_value.by_cost) || 0,
              by_retail: Number(response.data.stock_value.by_retail) || 0,
              by_wholesale: Number(response.data.stock_value.by_wholesale) || 0
            };
          }

          

          // Sales & Purchases Chart (Bar Chart)
          this.chartSalesSeries = [
            {
              name: seriesSalesName,
              data: responseData.sales.original.data
            },
            {
              name: seriesPurchasesName,
              data: responseData.purchases.original.data
            }
          ];
          this.chartSalesOptions = {
            chart: {
              type: "bar",
              toolbar: { show: true },
              fontFamily: "inherit"
            },
            colors: ["#8B5CF6", "#DDD6FE"],
            plotOptions: {
              bar: {
                horizontal: false,
                columnWidth: "55%",
                borderRadius: 8,
                dataLabels: {
                  position: "top"
                }
              }
            },
            dataLabels: {
              enabled: false
            },
            stroke: {
              show: true,
              width: 2,
              colors: ["transparent"]
            },
            xaxis: {
              categories: responseData.sales.original.days,
              labels: {
                rotate: -45,
                style: {
                  fontSize: "12px"
                }
              }
            },
            yaxis: {
              title: {
                text: amountLabel
              },
              labels: {
                formatter: (value) => {
                  try {
                    return this.formatPriceDisplay(value, 2);
                  } catch (e) {
                    var n = Number(value);
                    if (isNaN(n)) return value;
                    var s = n.toFixed(2);
                    return s.replace(/\.00$/, "");
                  }
                }
              }
            },
            fill: {
              opacity: 1
            },
            tooltip: {
              y: {
                formatter: (val) => {
                  try {
                    return this.formatPriceDisplay(val, 2);
                  } catch (e) {
                    var n = Number(val);
                    if (isNaN(n)) return val;
                    var s = n.toFixed(2);
                    return s.replace(/\.00$/, "");
                  }
                }
              }
            },
            legend: {
              position: "bottom",
              horizontalAlign: "center",
              fontSize: "14px",
              fontFamily: "inherit",
              fontWeight: 500,
              markers: {
                width: 12,
                height: 12,
                radius: 6
              },
              itemMargin: {
                horizontal: 15
              }
            },
            grid: {
              borderColor: "#e0e6ed",
              strokeDashArray: 5,
              xaxis: {
                lines: {
                  show: true
                }
              },
              yaxis: {
                lines: {
                  show: true
                }
              },
              padding: {
                top: 0,
                right: 0,
                bottom: 0,
                left: 0
              }
            }
          };

          // Top Selling Products Chart (Donut Chart)
          const productData = responseData.product_report.original;
          this.chartProductSeries = productData.map(item => item.value);
          this.chartProductOptions = {
            chart: {
              type: "donut",
              fontFamily: "inherit"
            },
            labels: productData.map(item => item.name),
            // Use a vibrant, highÔÇæcontrast palette so each top product is clearly distinct
            colors: ["#6366F1", "#10B981", "#F59E0B", "#EF4444", "#EC4899"],
            legend: {
              position: "bottom",
              fontSize: "12px"
            },
            dataLabels: {
              enabled: true,
              formatter: function(val) {
                return Math.floor(val) + "%";
              }
            },
            plotOptions: {
              pie: {
                donut: {
                  size: "65%",
                  labels: {
                    show: true,
                    total: {
                      show: true,
                      label: totalSalesLabel,
                      formatter: function() {
                        return Math.floor(productData.reduce((sum, item) => sum + item.value, 0));
                      }
                    }
                  }
                }
              }
            },
            tooltip: {
              y: {
                formatter: function(val) {
                  return Math.floor(val) + " " + salesLabel;
                }
              }
            }
          };

          // Top Customers Chart (Pie Chart)
          const customerData = responseData.customers.original;
          this.chartCustomerSeries = customerData.map(item => item.value);
          this.chartCustomerOptions = {
            chart: {
              type: "pie",
              fontFamily: "inherit"
            },
            labels: customerData.map(item => item.name),
            colors: ["#8B5CF6", "#A78BFA", "#C4B5FD", "#DDD6FE", "#EDE9FE"],
            legend: {
              position: "bottom",
              fontSize: "12px"
            },
            dataLabels: {
              enabled: true,
              formatter: function(val) {
                return Math.floor(val) + "%";
              }
            },
            tooltip: {
              y: {
                formatter: function(val) {
                  return Math.floor(val) + " " + salesLabel;
                }
              }
            }
          };

          // Payment Sent/Received Chart (Area Chart)
          this.chartPaymentSeries = [
            {
              name: paymentSentName,
              data: responseData.payments.original.payment_sent
            },
            {
              name: paymentReceivedName,
              data: responseData.payments.original.payment_received
            }
          ];
          this.chartPaymentOptions = {
            chart: {
              type: "area",
              toolbar: { show: true },
              fontFamily: "inherit"
            },
            colors: ["#EF4444", "#10B981"],
            dataLabels: {
              enabled: false
            },
            stroke: {
              curve: "smooth",
              width: 3
            },
            xaxis: {
              categories: responseData.payments.original.days,
              labels: {
                rotate: -45,
                style: {
                  fontSize: "12px"
                }
              }
            },
            yaxis: {
              title: {
                text: amountLabel
              },
              labels: {
                formatter: (value) => {
                  try {
                    return this.formatPriceDisplay(value, 2);
                  } catch (e) {
                    var n = Number(value);
                    if (isNaN(n)) return value;
                    var s = n.toFixed(2);
                    return s.replace(/\.00$/, "");
                  }
                }
              }
            },
            fill: {
              type: "gradient",
              gradient: {
                shadeIntensity: 1,
                opacityFrom: 0.7,
                opacityTo: 0.3,
                stops: [0, 90, 100]
              }
            },
            tooltip: {
              y: {
                formatter: (val) => {
                  try {
                    return this.formatPriceDisplay(val, 2);
                  } catch (e) {
                    var n = Number(val);
                    if (isNaN(n)) return val;
                    var s = n.toFixed(2);
                    return s.replace(/\.00$/, "");
                  }
                }
              }
            },
            legend: {
              position: "bottom",
              horizontalAlign: "center",
              fontSize: "14px",
              fontFamily: "inherit",
              fontWeight: 500,
              markers: {
                width: 12,
                height: 12,
                radius: 6
              },
              itemMargin: {
                horizontal: 15
              }
            },
            grid: {
              borderColor: "#e0e6ed",
              strokeDashArray: 5,
              xaxis: {
                lines: {
                  show: true
                }
              },
              yaxis: {
                lines: {
                  show: true
                }
              }
            }
          };

          // Hide loading only after all dashboard data and chart configs are ready
          this.loading = false;
        })
        .catch(() => {
          this.today_mode = false;
          // Hide loading even if the request fails
          this.loading = false;
        });
    },

    GetMonth() {
      const months = ["January", "February", "March", "April", "May", "June", "July", "August", "September", "October", "November", "December"];
      this.CurrentMonth = months[new Date().getMonth()];
    },

    formatNumber(number, dec) {
      const value = (typeof number === "string" ? number : number.toString()).split(".");
      if (dec <= 0) return value[0];
      let f = value[1] || "";
      if (f.length > dec) return `${value[0]}.${f.substr(0, dec)}`;
      while (f.length < dec) f += "0";
      return `${value[0]}.${f}`;
    },

    // Price formatting for display only (does NOT affect calculations or stored values)
    // Uses the global/system price_format setting when available; otherwise falls back
    // to the existing toLocaleString behavior to preserve current behavior.
    formatPriceDisplay(number, dec) {
      try {
        const decimals = Number.isInteger(dec) ? dec : 2;
        const n = Number(number || 0);
        const key = this.price_format_key || getPriceFormatSetting({ store: this.$store });
        if (key) {
          this.price_format_key = key;
        }
        const effectiveKey = key || null;
        return formatPriceDisplayHelper(n, decimals, effectiveKey);
      } catch (e) {
        const n = Number(number || 0);
        return n.toLocaleString(undefined, { maximumFractionDigits: dec || 2 });
      }
    },

    formatPriceWithSymbol(symbol, number, dec) {
      try {
        const safeSymbol = symbol || (this.currentUser && this.currentUser.currency) || "";
        const value = this.formatPriceDisplay(number, dec);
        return safeSymbol ? `${safeSymbol} ${value}` : value;
      } catch (e) {
        const safeSymbol = symbol || "";
        const value = this.formatPriceDisplay(number, dec);
        return safeSymbol ? `${safeSymbol} ${value}` : value;
      }
    },

    loadDefaultDateRangeSetting() {
      return axios
        .get("get_Settings_data")
        .then(response => {
          const settings = (response.data && response.data.settings) || {};
          const value = settings.default_dashboard_date_range;
          if (value === "today" || value === "week" || value === "month") {
            this.defaultDateRange = value;
          } else {
            this.defaultDateRange = "week";
          }
          // Apply dashboard widget order from System Settings
          const raw = settings.dashboard_section_order;
          let order = [];
          try {
            if (raw && typeof raw === "string") order = JSON.parse(raw);
            else if (Array.isArray(raw)) order = raw;
          } catch (e) {}
          this.dashboardSectionOrder = order;
          this.dashboardFontSize = settings.dashboard_font_size || "";
          this.dashboardFontFamily = settings.dashboard_font_family || "";
          return this.defaultDateRange;
        })
        .catch(() => {
          this.defaultDateRange = "week";
          return "week";
        });
    },
  },
  async mounted() {
    const range = await this.loadDefaultDateRangeSetting();
    this.defaultDateRange = range;
    await this.all_dashboard_data();
    this.GetMonth();
  }
};
</script>
