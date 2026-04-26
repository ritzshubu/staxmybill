<template>
  <div class="main-content due-assets-page">
    <breadcumb :page="$t('Due_Assets')" :folder="$t('Assets')"/>

    <div v-if="isLoading" class="loading_page spinner spinner-primary mr-3"></div>

    <div v-else class="page-wrapper">
      <!-- Header & quick actions -->
      <div class="due-assets-header mb-4">
        <div class="row align-items-center">
          <div class="col-md-6">
            <h2 class="due-assets-title mb-1">{{ $t('Due_Assets') }}</h2>
            <p class="due-assets-subtitle text-muted mb-0">
              {{ $t('Due_assets_subtitle') || 'Assets due for validation within the next 5 working days or overdue' }}
            </p>
          </div>
          <div class="col-md-6 text-md-right mt-3 mt-md-0">
            <router-link to="/app/assets/list" class="btn btn-outline-primary btn-sm">
              <i class="i-Files mr-1"></i>{{ $t('Assets_List') }}
            </router-link>
          </div>
        </div>
      </div>

      <!-- Summary stat cards -->
      <b-row class="due-assets-stats mb-4">
        <b-col md="4" sm="6" class="mb-3">
          <div class="due-stat-card due-stat-total">
            <div class="due-stat-icon"><i class="i-Clock"></i></div>
            <div class="due-stat-body">
              <span class="due-stat-value">{{ assets.length }}</span>
              <span class="due-stat-label">{{ $t('Total_Due') || 'Total due' }}</span>
            </div>
          </div>
        </b-col>
        <b-col md="4" sm="6" class="mb-3">
          <div class="due-stat-card due-stat-overdue">
            <div class="due-stat-icon"><i class="i-Close-Window"></i></div>
            <div class="due-stat-body">
              <span class="due-stat-value">{{ overdueCount }}</span>
              <span class="due-stat-label">{{ $t('Overdue') || 'Overdue' }}</span>
            </div>
          </div>
        </b-col>
        <b-col md="4" sm="6" class="mb-3">
          <div class="due-stat-card due-stat-soon">
            <div class="due-stat-icon"><i class="i-Calendar-4"></i></div>
            <div class="due-stat-body">
              <span class="due-stat-value">{{ dueSoonCount }}</span>
              <span class="due-stat-label">{{ $t('Due_soon') || 'Due soon' }}</span>
            </div>
          </div>
        </b-col>
      </b-row>

      <!-- Cron / Schedule configuration -->
      <div class="card due-cron-card mb-4 shadow-sm">
        <div class="card-header due-cron-header">
          <i class="i-Clock due-cron-header-icon"></i>
          <div>
            <h5 class="mb-0">{{ $t('Cron_Schedule_Config') || 'Cron / Schedule configuration' }}</h5>
            <small class="text-white-50">{{ $t('Automatic_notifications_setup') || 'Set up automatic notifications' }}</small>
          </div>
        </div>
        <div class="card-body">
          <p class="due-cron-desc text-muted mb-3">
            {{ $t('Asset_validation_cron_description') || 'To send automatic notifications when assets are due for validation, the Laravel scheduler must run every minute. Add this line to your server crontab:' }}
          </p>
          <div class="form-group mb-3">
            <label class="due-label">{{ $t('Crontab_line') || 'Crontab line' }}</label>
            <div class="input-group due-cron-input-group">
              <input
                type="text"
                readonly
                class="form-control due-cron-input font-monospace"
                :value="scheduleInfo.cron_line"
              >
              <div class="input-group-append">
                <b-button variant="primary" size="sm" @click="copyCronLine" class="due-cron-copy-btn">
                  <i class="i-Files mr-1"></i>{{ $t('Copy') || 'Copy' }}
                </b-button>
              </div>
            </div>
          </div>
          <p class="small text-muted mb-3">
            {{ $t('Asset_validation_schedule_detail') || 'The command "assets:check-validation-due" runs daily. It finds assets whose next validation is within 5 working days (or overdue) and sends email and in-app notifications to users with Assets permission.' }}
          </p>
          <b-button
            variant="outline-primary"
            size="sm"
            :disabled="runCheckLoading"
            @click="runValidationDueNow"
            class="due-run-btn"
          >
            <span v-if="runCheckLoading" class="spinner-border spinner-border-sm mr-1" role="status"></span>
            <i v-else class="i-Play-Music mr-1"></i>
            {{ $t('Run_check_now') || 'Run check now' }}
          </b-button>
        </div>
      </div>

      <!-- Due assets table -->
      <div class="card due-table-card shadow-sm">
        <div class="card-header due-table-header">
          <h5 class="mb-0">
            <i class="i-Files mr-2"></i>{{ $t('Due_Assets') }} ({{ assets.length }})
          </h5>
        </div>
        <div class="card-body p-0">
          <!-- Empty state -->
          <div v-if="assets.length === 0" class="due-empty-state">
            <div class="due-empty-icon"><i class="i-Check"></i></div>
            <h5 class="due-empty-title">{{ $t('All_caught_up') || 'All caught up' }}</h5>
            <p class="due-empty-text text-muted">
              {{ $t('No_assets_due_for_validation') || 'No assets due for validation within the next 5 working days.' }}
            </p>
            <router-link to="/app/assets/list" class="btn btn-outline-primary btn-sm mt-2">
              {{ $t('View_all_assets') || 'View all assets' }}
            </router-link>
          </div>

          <vue-good-table
            v-else
            :columns="columns"
            :rows="assets"
            :pagination-options="{ enabled: true, perPage: 10, perPageDropdown: [10, 20, 50] }"
            styleClass="tableOne vgt-table due-assets-table">

            <template slot="table-row" slot-scope="props">
              <span v-if="props.column.field == 'next_validation'">
                <span :class="getValidationBadgeClass(props)">
                  {{ getValidationBadgeLabel(props) }}
                </span>
                <span class="due-date-text">{{ props.formattedRow[props.column.field] || '—' }}</span>
              </span>
              <span v-else-if="props.column.field == 'actions'">
                <router-link :to="'/app/assets/edit/' + props.row.id" class="btn btn-sm btn-primary due-edit-btn">
                  <i class="i-Pen-2"></i> {{ $t('Edit') }}
                </router-link>
              </span>
              <span v-else>{{ props.formattedRow[props.column.field] }}</span>
            </template>

          </vue-good-table>
        </div>
      </div>
    </div>
  </div>
</template>

<script>
export default {
  name: 'DueAssets',
  data() {
    return {
      isLoading: true,
      assets: [],
      scheduleInfo: {
        cron_line: '',
        base_path: '',
        command: '',
        schedule: '',
        description: ''
      },
      runCheckLoading: false,
      columns: [
        { label: this.$t('Tag'), field: 'tag' },
        { label: this.$t('Name'), field: 'name' },
        { label: this.$t('Category'), field: 'asset_category_name' },
        { label: this.$t('Serial'), field: 'serial_number' },
        { label: this.$t('Status'), field: 'status' },
        { label: this.$t('Warehouse'), field: 'warehouse_name' },
        { label: this.$t('Last_Verification'), field: 'last_verification' },
        { label: this.$t('Next_Validation'), field: 'next_validation' },
        { label: this.$t('Actions'), field: 'actions', sortable: false }
      ]
    }
  },
  computed: {
    overdueCount() {
      const today = new Date();
      today.setHours(0, 0, 0, 0);
      return this.assets.filter(a => {
        if (!a.next_validation) return false;
        const d = new Date(a.next_validation);
        d.setHours(0, 0, 0, 0);
        return d < today;
      }).length;
    },
    dueSoonCount() {
      return this.assets.length - this.overdueCount;
    }
  },
  mounted() {
    this.getDueAssets();
    this.getScheduleInfo();
  },
  methods: {
    async getScheduleInfo() {
      try {
        const { data } = await axios.get('assets/schedule-info');
        this.scheduleInfo = data;
      } catch (e) {
        this.scheduleInfo.cron_line = '* * * * * cd /path/to/your/project && php artisan schedule:run >> /dev/null 2>&1';
      }
    },
    copyCronLine() {
      const line = this.scheduleInfo.cron_line || '';
      if (!line) return;
      if (navigator.clipboard && navigator.clipboard.writeText) {
        navigator.clipboard.writeText(line).then(() => {
          this.makeToast('success', this.$t('Copied') || 'Copied to clipboard', this.$t('Success') || 'Success');
        }).catch(() => this.fallbackCopy(line));
      } else {
        this.fallbackCopy(line);
      }
    },
    fallbackCopy(text) {
      const el = document.createElement('textarea');
      el.value = text;
      document.body.appendChild(el);
      el.select();
      document.execCommand('copy');
      document.body.removeChild(el);
      this.makeToast('success', this.$t('Copied') || 'Copied to clipboard', this.$t('Success') || 'Success');
    },
    makeToast(variant, msg, title) {
      this.$root.$bvToast && this.$root.$bvToast.toast(msg, { title, variant, solid: true });
    },
    async runValidationDueNow() {
      this.runCheckLoading = true;
      try {
        const { data } = await axios.post('assets/run-validation-due');
        this.makeToast('success', data.message || 'Check completed.', this.$t('Success') || 'Success');
      } catch (e) {
        const msg = (e.response && e.response.data && e.response.data.message) || e.message || 'Request failed';
        this.makeToast('danger', msg, this.$t('Failed') || 'Failed');
      } finally {
        this.runCheckLoading = false;
      }
    },
    async getDueAssets() {
      this.isLoading = true;
      try {
        const { data } = await axios.get('assets/due');
        this.assets = data.assets || [];
      } finally {
        this.isLoading = false;
      }
    },
    getValidationBadgeClass(props) {
      if (props.column.field !== 'next_validation' || !props.row.next_validation) return '';
      const d = new Date(props.row.next_validation);
      const today = new Date();
      today.setHours(0, 0, 0, 0);
      d.setHours(0, 0, 0, 0);
      if (d < today) return 'due-badge due-badge-overdue';
      return 'due-badge due-badge-soon';
    },
    getValidationBadgeLabel(props) {
      if (props.column.field !== 'next_validation' || !props.row.next_validation) return '';
      const d = new Date(props.row.next_validation);
      const today = new Date();
      today.setHours(0, 0, 0, 0);
      d.setHours(0, 0, 0, 0);
      if (d < today) return this.$t('Overdue') || 'Overdue';
      return this.$t('Due_soon') || 'Due soon';
    }
  }
}
</script>
