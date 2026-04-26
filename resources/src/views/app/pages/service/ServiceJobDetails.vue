<template>
  <div class="main-content">
    <breadcumb
      :page="$t('Service_Job_Details') || 'Service Job Details'"
      :folder="$t('Service_Maintenance')"
    />

    <div v-if="isLoading" class="loading_page spinner spinner-primary mr-3"></div>

    <div v-else-if="job" class="service-job-details-container">
      <!-- Header Section -->
      <div class="job-header">
        <div class="header-content">
          <div class="header-icon">
            <i class="i-Wrench"></i>
          </div>
          <div class="header-text">
            <h1 class="job-title">{{ $t('Service_Job_Details') || 'Service Job Details' }}</h1>
            <p class="job-ref">Reference: {{ job.Ref }}</p>
          </div>
        </div>
        <div class="header-actions">
          <button
            class="action-btn pdf-btn"
            @click="Service_Job_PDF(job.id)"
            :title="$t('Download_PDF') || 'Download PDF'"
            :disabled="isPdfLoading"
          >
            <i class="i-File-Download"></i>
          </button>
          <button
            class="action-btn print-btn"
            @click="printJob"
            :title="$t('Print') || 'Print'"
          >
            <i class="i-Printer"></i>
          </button>
          <router-link
            :to="`/app/service/jobs/edit/${job.id}`"
            class="action-btn edit-btn"
            :title="$t('Edit') || 'Edit'"
          >
            <i class="i-Edit"></i>
          </router-link>
          <button
            class="action-btn close-btn"
            @click="$router.back()"
            :title="$t('Close') || 'Close'"
          >
            <i class="i-Close"></i>
          </button>
        </div>
      </div>

      <!-- Content Section -->
      <div class="job-content">
        <div class="job-grid">
          <!-- Reference Card -->
          <div class="info-card">
            <div class="card-header">
              <div class="card-icon reference-icon">
                <i class="i-Tag"></i>
              </div>
              <h3 class="card-title">{{ $t('Reference') || 'Reference' }}</h3>
            </div>
            <div class="card-body">
              <div class="info-value">{{ job.Ref }}</div>
            </div>
          </div>

          <!-- Customer Card -->
          <div class="info-card">
            <div class="card-header">
              <div class="card-icon customer-icon">
                <i class="i-User"></i>
              </div>
              <h3 class="card-title">{{ $t('Customer') || 'Customer' }}</h3>
            </div>
            <div class="card-body">
              <div class="info-value">{{ job.client_name || '-' }}</div>
            </div>
          </div>

          <!-- Technician Card -->
          <div class="info-card">
            <div class="card-header">
              <div class="card-icon technician-icon">
                <i class="i-Engineering"></i>
              </div>
              <h3 class="card-title">{{ $t('Technician') || 'Technician' }}</h3>
            </div>
            <div class="card-body">
              <div class="info-value">{{ job.technician_name || '-' }}</div>
            </div>
          </div>

          <!-- Service Item Card -->
          <div class="info-card">
            <div class="card-header">
              <div class="card-icon service-icon">
                <i class="i-Box-Full"></i>
              </div>
              <h3 class="card-title">{{ $t('Service_Item') || 'Service Item' }}</h3>
            </div>
            <div class="card-body">
              <div class="info-value">{{ job.service_item || '-' }}</div>
            </div>
          </div>

          <!-- Job Type Card -->
          <div class="info-card" v-if="job.job_type">
            <div class="card-header">
              <div class="card-icon job-type-icon">
                <i class="i-File-Clipboard-File--Text"></i>
              </div>
              <h3 class="card-title">{{ $t('Job_Type') || 'Job Type' }}</h3>
            </div>
            <div class="card-body">
              <div class="info-value">{{ job.job_type }}</div>
            </div>
          </div>

          <!-- Status Card -->
          <div class="info-card">
            <div class="card-header">
              <div class="card-icon status-icon">
                <i class="i-Check-Circle"></i>
              </div>
              <h3 class="card-title">{{ $t('Status') || 'Status' }}</h3>
            </div>
            <div class="card-body">
              <span :class="['status-badge-modern', statusClass(job.status)]">
                <span class="status-dot"></span>
                {{ statusLabel(job.status) }}
              </span>
            </div>
          </div>

          <!-- Scheduled Date Card -->
          <div class="info-card" v-if="job.scheduled_date">
            <div class="card-header">
              <div class="card-icon datetime-icon">
                <i class="i-Calendar-4"></i>
              </div>
              <h3 class="card-title">{{ $t('Scheduled_Date') || 'Scheduled Date' }}</h3>
            </div>
            <div class="card-body">
              <div class="info-value">{{ formatDate(job.scheduled_date) }}</div>
            </div>
          </div>

          <!-- Started At Card -->
          <div class="info-card" v-if="job.started_at">
            <div class="card-header">
              <div class="card-icon datetime-icon">
                <i class="i-Clock"></i>
              </div>
              <h3 class="card-title">{{ $t('Started_At') || 'Started At' }}</h3>
            </div>
            <div class="card-body">
              <div class="info-value">{{ formatDateTime(job.started_at) }}</div>
            </div>
          </div>

          <!-- Completed At Card -->
          <div class="info-card" v-if="job.completed_at">
            <div class="card-header">
              <div class="card-icon datetime-icon">
                <i class="i-Check"></i>
              </div>
              <h3 class="card-title">{{ $t('Completed_At') || 'Completed At' }}</h3>
            </div>
            <div class="card-body">
              <div class="info-value">{{ formatDateTime(job.completed_at) }}</div>
            </div>
          </div>
        </div>

        <!-- Notes Section -->
        <div v-if="job.notes" class="notes-section">
          <h3 class="notes-title">
            <i class="i-File-Text"></i>
            {{ $t('Notes') || 'Notes' }}
          </h3>
          <div class="notes-content">
            <p>{{ job.notes }}</p>
          </div>
        </div>

        <!-- Checklist Section -->
        <div v-if="checklist && checklist.length > 0" class="checklist-section">
          <h3 class="checklist-title">
            <i class="i-Check"></i>
            {{ $t('Checklist') || 'Checklist' }}
          </h3>
          <div class="checklist-grid">
            <div
              v-for="item in checklist"
              :key="item.id"
              :class="['checklist-item', { 'completed': item.is_completed }]"
            >
              <div class="checklist-item-header">
                <div class="checklist-checkbox">
                  <i
                    :class="item.is_completed ? 'i-Check-Circle text-success' : 'i-Circle text-muted'"
                  ></i>
                </div>
                <div class="checklist-item-name">{{ item.item_name }}</div>
              </div>
              <div v-if="item.category_name" class="checklist-category">
                <i class="i-Folder"></i>
                {{ item.category_name }}
              </div>
            </div>
          </div>
        </div>

        <!-- Empty Checklist Message -->
        <div v-else class="empty-checklist">
          <i class="i-Info"></i>
          <p>{{ $t('No_checklist_items_defined') || 'No checklist items defined for this job.' }}</p>
        </div>
      </div>
    </div>

    <!-- Error State -->
    <div v-else class="error-state">
      <i class="i-Close-Window"></i>
      <p>{{ $t('Job_not_found') || 'Service job not found.' }}</p>
      <router-link to="/app/service/jobs" class="btn btn-primary">
        {{ $t('Back_to_Jobs') || 'Back to Jobs' }}
      </router-link>
    </div>

    <!-- PDF Loading Overlay -->
    <div v-if="isPdfLoading" class="pdf-loading-overlay">
      <div class="loading-content">
        <div class="spinner spinner-primary"></div>
        <p>{{ $t('Generating_PDF') || 'Generating PDF...' }}</p>
      </div>
    </div>

    <!-- Print Template -->
    <div id="print_Service_Job" class="print-export-hidden">
      <div class="sj-print-wrapper">
        <div class="sj-print-header">
          <h1 class="sj-print-title">SERVICE JOB</h1>
          <h2 class="sj-print-ref">{{ job ? job.Ref : '' }}</h2>
        </div>

        <table class="sj-print-info-table" cellpadding="5" cellspacing="0">
          <tr>
            <td class="sj-print-info-cell">
              <h3 class="sj-print-section-title">CUSTOMER</h3>
              <p class="sj-print-field"><strong>Name:</strong> {{ job ? job.client_name : '-' }}</p>
              <p class="sj-print-field" v-if="job && job.client_phone"><strong>Phone:</strong> {{ job.client_phone }}</p>
              <p class="sj-print-field" v-if="job && job.client_email"><strong>Email:</strong> {{ job.client_email }}</p>
            </td>
            <td class="sj-print-info-cell">
              <h3 class="sj-print-section-title">JOB INFORMATION</h3>
              <p class="sj-print-field"><strong>Service Item:</strong> {{ job ? job.service_item : '-' }}</p>
              <p class="sj-print-field" v-if="job && job.job_type"><strong>Job Type:</strong> {{ job.job_type }}</p>
              <p class="sj-print-field"><strong>Technician:</strong> {{ job ? job.technician_name : '-' }}</p>
              <p class="sj-print-field" v-if="job && job.scheduled_date"><strong>Scheduled Date:</strong> {{ formatDate(job.scheduled_date) }}</p>
              <p class="sj-print-field"><strong>Status:</strong> {{ job ? statusLabel(job.status) : '-' }}</p>
            </td>
          </tr>
        </table>

        <div v-if="job && job.notes" class="sj-print-notes">
          <h3 class="sj-print-section-title">NOTES</h3>
          <p class="sj-print-notes-text">{{ job.notes }}</p>
        </div>

        <div v-if="checklist && checklist.length > 0" class="sj-print-checklist-wrapper">
          <h3 class="sj-print-section-title">CHECKLIST</h3>
          <table class="sj-print-checklist-table" cellpadding="5" cellspacing="0" border="1">
            <thead>
              <tr class="sj-print-checklist-header">
                <th class="sj-print-th">Status</th>
                <th class="sj-print-th">Category</th>
                <th class="sj-print-th">Item</th>
              </tr>
            </thead>
            <tbody>
              <tr v-for="item in checklist" :key="item.id">
                <td class="sj-print-td">{{ item.is_completed ? '✓ Completed' : '○ Pending' }}</td>
                <td class="sj-print-td">{{ item.category_name || '-' }}</td>
                <td class="sj-print-td">{{ item.item_name }}</td>
              </tr>
            </tbody>
          </table>
        </div>

        <div class="sj-print-footer">
          <p class="sj-print-footer-text">Thank you for your business!</p>
        </div>
      </div>
    </div>
  </div>
</template>

<script>
import NProgress from "nprogress";

export default {
  name: 'ServiceJobDetails',
  metaInfo: {
    title: 'Service Job Details'
  },
  data() {
    return {
      isLoading: true,
      isPdfLoading: false,
      job: null,
      checklist: []
    };
  },
  computed: {
    jobId() {
      return this.$route.params.id ? Number(this.$route.params.id) : null;
    }
  },
  async mounted() {
    if (this.jobId) {
      await this.loadJobDetails();
    } else {
      this.isLoading = false;
    }
  },
  methods: {
    async loadJobDetails() {
      this.isLoading = true;
      try {
        const { data } = await axios.get(`service_jobs/${this.jobId}`);
        this.job = data.job || null;
        this.checklist = data.checklist || [];
      } catch (error) {
        console.error('Error loading job details:', error);
        this.makeToast('danger', this.$t('InvalidData') || 'Failed to load job details', this.$t('Failed') || 'Failed');
      } finally {
        this.isLoading = false;
      }
    },
    statusLabel(status) {
      const statusMap = {
        pending: this.$t('Pending') || 'Pending',
        in_progress: this.$t('In_Progress') || 'In Progress',
        completed: this.$t('complete') || 'Completed',
        cancelled: this.$t('Cancelled') || 'Cancelled'
      };
      return statusMap[status] || status;
    },
    statusClass(status) {
      if (status === 'pending') return 'pending';
      if (status === 'in_progress') return 'in-progress';
      if (status === 'completed') return 'completed';
      if (status === 'cancelled') return 'cancelled';
      return '';
    },
    formatDate(date) {
      if (!date) return '-';
      return new Date(date).toLocaleDateString();
    },
    formatDateTime(dateTime) {
      if (!dateTime) return '-';
      const date = new Date(dateTime);
      return date.toLocaleString();
    },
    makeToast(variant, msg, title) {
      this.$root.$bvToast.toast(msg, {
        title: title,
        variant: variant,
        solid: true
      });
    },
    //----------------------------------- Service Job PDF  -------------------------\\
    Service_Job_PDF(id) {
      // Show full page loading overlay
      this.isPdfLoading = true;
      NProgress.start();
      NProgress.set(0.1);
     
      axios
        .get(`service_job_pdf/${id}`, {
          responseType: "blob", // important
          headers: {
            "Content-Type": "application/json"
          }
        })
        .then(response => {
          const url = window.URL.createObjectURL(new Blob([response.data]));
          const link = document.createElement("a");
          link.href = url;
          link.setAttribute("download", "Service_Job_" + id + ".pdf");
          document.body.appendChild(link);
          link.click();
          
          // Clean up
          document.body.removeChild(link);
          window.URL.revokeObjectURL(url);
          
          // Hide loading overlay after a short delay
          setTimeout(() => {
            this.isPdfLoading = false;
            NProgress.done();
            this.makeToast("success", this.$t("PDF_downloaded_successfully") || "PDF downloaded successfully", this.$t("Success") || "Success");
          }, 500);
        })
        .catch(() => {
          // Hide loading overlay on error
          this.isPdfLoading = false;
          NProgress.done();
          this.makeToast("danger", this.$t("InvalidData"), this.$t("Failed"));
        });
    },
    //------------------------------ Print -------------------------\\
    printJob() {
      this.$htmlToPaper('print_Service_Job');
    }
  }
};
</script>
