<template>
  <div class="main-content contracts-page">
    <breadcumb :page="$t('Contract_List') || 'Contract List'" :folder="$t('Contracts') || 'Contracts'"/>

    <div v-if="isLoading" class="loading_page spinner spinner-primary mr-3"></div>

    <div v-else class="page-wrapper">
      <!-- Dashboard counters -->
      <div class="stats-dashboard mb-4">
        <div class="stat-card active">
          <div class="stat-icon-wrapper"><i class="i-Yes stat-icon"></i></div>
          <div class="stat-content">
            <div class="stat-value">{{ count_active }}</div>
            <div class="stat-label">Active</div>
          </div>
        </div>
        <div class="stat-card expired">
          <div class="stat-icon-wrapper"><i class="i-Close stat-icon"></i></div>
          <div class="stat-content">
            <div class="stat-value">{{ count_expired }}</div>
            <div class="stat-label">Expired</div>
          </div>
        </div>
        <div class="stat-card about-to-expire">
          <div class="stat-icon-wrapper"><i class="i-Danger stat-icon"></i></div>
          <div class="stat-content">
            <div class="stat-value">{{ count_about_to_expire }}</div>
            <div class="stat-label">About to Expire</div>
          </div>
        </div>
        <div class="stat-card recently-added">
          <div class="stat-icon-wrapper"><i class="i-Add stat-icon"></i></div>
          <div class="stat-content">
            <div class="stat-value">{{ count_recently_added }}</div>
            <div class="stat-label">Recently Added</div>
          </div>
        </div>
        <div class="stat-card trash">
          <div class="stat-icon-wrapper"><i class="i-Trash stat-icon"></i></div>
          <div class="stat-content">
            <div class="stat-value">{{ count_trash }}</div>
            <div class="stat-label">Trash</div>
          </div>
        </div>
      </div>

      <!-- Charts -->
      <b-row class="mb-4">
        <b-col md="6" class="mb-3">
          <b-card title="Contracts by Type" class="chart-card">
            <apexchart v-if="chartByType.series.length" type="donut" height="280" :options="chartByType.options" :series="chartByType.series"></apexchart>
            <p v-else class="text-muted mb-0">No data</p>
          </b-card>
        </b-col>
        <b-col md="6" class="mb-3">
          <b-card title="Contract Value by Type (USD)" class="chart-card">
            <apexchart v-if="chartValueByType.series.length" type="bar" height="280" :options="chartValueByType.options" :series="chartValueByType.series"></apexchart>
            <p v-else class="text-muted mb-0">No data</p>
          </b-card>
        </b-col>
      </b-row>

      <!-- Table -->
      <div class="control-bar mb-3">
        <router-link to="/app/contracts/store" class="btn btn-primary">
          <i class="i-Add"></i> {{ $t('Add') || 'Add' }} Contract
        </router-link>
      </div>

      <div class="table-card">
        <vue-good-table
          mode="remote"
          :columns="columns"
          :totalRows="totalRows"
          :rows="contracts"
          @on-page-change="onPageChange"
          @on-per-page-change="onPerPageChange"
          @on-sort-change="onSortChange"
          @on-search="onSearch"
          :search-options="{ enabled: true, placeholder: $t('Search_this_table') || 'Search' }"
          :pagination-options="{ enabled: true, mode: 'records' }"
          styleClass="vgt-table table-hover"
        >
          <template slot="table-row" slot-scope="props">
            <span v-if="props.column.field === 'actions'">
              <router-link :to="'/app/contracts/view/' + props.row.id" class="btn btn-sm btn-info mr-1" title="View"><i class="i-Eye"></i></router-link>
              <router-link :to="'/app/contracts/edit/' + props.row.id" class="btn btn-sm btn-primary mr-1" title="Edit"><i class="i-Edit"></i></router-link>
              <b-button size="sm" variant="danger" @click="Remove_Contract(props.row.id)" title="Delete"><i class="i-Close-Window"></i></b-button>
            </span>
            <span v-else-if="props.column.field === 'status'">
              <span :class="['badge', 'status-' + props.row.status]">{{ props.row.status }}</span>
            </span>
            <span v-else-if="props.column.field === 'value'">
              ${{ Number(props.row.value).toLocaleString('en-US', { minimumFractionDigits: 2 }) }}
            </span>
            <span v-else>{{ props.formattedRow[props.column.field] }}</span>
          </template>
        </vue-good-table>
      </div>
    </div>
  </div>
</template>

<script>
import { mapGetters } from "vuex";
import NProgress from "nprogress";
import VueApexCharts from "vue-apexcharts";

export default {
  metaInfo: { title: "Contracts" },
  components: { apexchart: VueApexCharts },
  data() {
    return {
      isLoading: true,
      serverParams: { sort: { field: "id", type: "desc" }, page: 1, perPage: 10 },
      totalRows: 0,
      search: "",
      limit: "10",
      contracts: [],
      count_active: 0,
      count_expired: 0,
      count_about_to_expire: 0,
      count_recently_added: 0,
      count_trash: 0,
      chartByType: { series: [], options: { labels: [], legend: { position: 'bottom' } } },
      chartValueByType: { series: [{ name: 'Value (USD)', data: [] }], options: { chart: { type: 'bar' }, xaxis: { categories: [] }, plotOptions: { bar: { horizontal: true } } } },
    };
  },
  computed: {
    ...mapGetters(["currentUserPermissions", "currentUser"]),
    columns() {
      return [
        { label: this.$t("Contract_Number") || "Contract #", field: "contract_number", thClass: "text-left" },
        { label: this.$t("Subject") || "Subject", field: "subject", thClass: "text-left" },
        { label: this.$t("Customer") || "Customer", field: "client_name", thClass: "text-left" },
        { label: this.$t("Value") || "Value", field: "value", thClass: "text-right" },
        { label: this.$t("Type") || "Type", field: "type", thClass: "text-left" },
        { label: this.$t("start_date") || "Start", field: "start_date", thClass: "text-left" },
        { label: this.$t("Finish_Date") || "End", field: "end_date", thClass: "text-left" },
        { label: this.$t("Status") || "Status", field: "status", thClass: "text-left" },
        { label: this.$t("Action") || "Actions", field: "actions", sortable: false, thClass: "text-right" },
      ];
    },
  },
  methods: {
    updateParams(newProps) {
      this.serverParams = Object.assign({}, this.serverParams, newProps);
    },
    onPageChange({ currentPage }) {
      this.updateParams({ page: currentPage });
      this.Get_Contracts(currentPage);
    },
    onPerPageChange({ currentPerPage }) {
      this.limit = currentPerPage;
      this.updateParams({ page: 1, perPage: currentPerPage });
      this.Get_Contracts(1);
    },
    onSortChange(params) {
      const field = params[0].field === "client_name" ? "client_id" : params[0].field;
      this.updateParams({ sort: { type: params[0].type, field } });
      this.Get_Contracts(this.serverParams.page);
    },
    onSearch(value) {
      this.search = value.searchTerm || "";
      this.Get_Contracts(1);
    },
    Get_Contracts(page) {
      NProgress.start();
      const dashboardReq = axios.get("contracts/dashboard").then(r => {
        this.count_active = r.data.count_active;
        this.count_expired = r.data.count_expired;
        this.count_about_to_expire = r.data.count_about_to_expire;
        this.count_recently_added = r.data.count_recently_added;
        this.count_trash = r.data.count_trash;
        const charts = r.data.charts || {};
        this.chartByType.series = (charts.by_type || []).map(x => x.count);
        this.chartByType.options.labels = (charts.by_type || []).map(x => x.type);
        this.chartValueByType.series[0].data = (charts.value_by_type || []).map(x => x.value);
        this.chartValueByType.options.xaxis.categories = (charts.value_by_type || []).map(x => x.type);
      }).catch(() => {});
      const listReq = axios.get(
        "contracts?page=" + page +
        "&SortField=" + this.serverParams.sort.field +
        "&SortType=" + this.serverParams.sort.type +
        "&search=" + encodeURIComponent(this.search) +
        "&limit=" + this.limit
      ).then(response => {
        this.contracts = response.data.contracts;
        this.totalRows = response.data.totalRows;
      }).catch(() => {});
      Promise.all([dashboardReq, listReq]).finally(() => {
        this.isLoading = false;
        NProgress.done();
      });
    },
    Remove_Contract(id) {
      this.$bvModal.msgBoxConfirm(this.$t("Confirm_delete") || "Are you sure?", {
        title: this.$t("Confirm"),
        size: "sm",
        buttonSize: "sm",
        okVariant: "danger",
        okTitle: this.$t("yes"),
        cancelTitle: this.$t("no"),
        footerClass: "p-2",
        hideHeaderClose: false,
      }).then(ok => {
        if (ok) {
          axios.delete("contracts/" + id).then(() => {
            this.$toast.success(this.$t("Deleted_in_successfully"));
            this.Get_Contracts(this.serverParams.page);
          }).catch(() => this.$toast.error(this.$t("Something_went_wrong")));
        }
      });
    },
  },
  mounted() {
    this.Get_Contracts(this.serverParams.page);
  },
};
</script>
