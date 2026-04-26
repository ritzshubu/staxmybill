<template>
  <div class="main-content bookings-page-modern">
    <breadcumb :page="$t('Booking_List')" :folder="$t('Bookings')" />

    <div v-if="isLoading" class="loading_page spinner spinner-primary mr-3"></div>

    <!-- Full Page Loading Overlay for PDF Download -->
    <div v-if="isPdfLoading" class="pdf-loading-overlay">
      <div class="pdf-loading-content">
        <div class="pdf-spinner-wrapper">
          <div class="pdf-spinner"></div>
        </div>
        <h3 class="pdf-loading-title">{{ $t('Generating_PDF') || 'Generating PDF' }}</h3>
        <p class="pdf-loading-message">{{ $t('Please_wait') || 'Please wait while we prepare your document...' }}</p>
      </div>
    </div>

    <div v-else class="page-wrapper">
      <!-- Control Bar -->
      <div class="control-bar">
        <div class="control-left">
          <h5 class="mb-0 page-title">
            {{ $t('Bookings') || 'Bookings' }}
          </h5>
        </div>
        <div class="control-right">
          <button class="action-btn filter-btn" v-b-toggle.booking-filter-sidebar>
            <i class="i-Filter-2"></i>
            <span>{{ $t('Filter') }}</span>
          </button>

          <router-link
            :to="{ name: 'calendar_booking' }"
            class="action-btn"
          >
            <i class="i-Calendar-4"></i>
            <span>{{ $t('Calendar_View') || 'Calendar' }}</span>
          </router-link>

          <router-link to="/app/bookings/store" class="action-btn add-btn">
            <i class="i-Add"></i>
            <span>{{ $t('Add') }}</span>
          </router-link>
        </div>
      </div>

      <!-- Table -->
      <div class="table-card">
        <vue-good-table
          mode="remote"
          :columns="columns"
          :totalRows="totalRows"
          :rows="bookings"
          @on-page-change="onPageChange"
          @on-per-page-change="onPerPageChange"
          @on-sort-change="onSortChange"
          @on-search="onSearch"
          :search-options="{
            enabled: true,
            placeholder: $t('Search_this_table'),
          }"
          :pagination-options="{
            enabled: true,
            mode: 'records',
            nextLabel: 'next',
            prevLabel: 'prev',
          }"
          styleClass="modern-table table-hover vgt-table"
        >
          <template slot="table-row" slot-scope="props">
            <!-- Actions -->
            <span v-if="props.column.field === 'actions'">
              <div class="action-buttons-cell">
                <a
                  class="action-icon view"
                  v-b-tooltip.hover
                  :title="$t('Details')"
                  @click="showBookingDetails(props.row)"
                >
                  <i class="i-Eye"></i>
                </a>

                <router-link
                  v-b-tooltip.hover
                  :title="$t('Edit')"
                  :to="`/app/bookings/edit/${props.row.id}`"
                  class="action-icon edit"
                >
                  <i class="i-Edit"></i>
                </router-link>

                <a
                  class="action-icon email"
                  v-b-tooltip.hover
                  :title="$t('Send_Email') || 'Send Email'"
                  @click="sendBookingEmail(props.row)"
                >
                  <i class="i-Envelope-2"></i>
                </a>

                <a
                  class="action-icon delete"
                  v-b-tooltip.hover
                  :title="$t('Delete')"
                  @click="removeBooking(props.row.id)"
                >
                  <i class="i-Close-Window"></i>
                </a>
              </div>
            </span>

            <!-- Status with colors -->
            <span v-else-if="props.column.field === 'status'">
              <span
                class="status-badge"
                :class="statusClass(props.row.status)"
              >
                {{ statusLabel(props.row.status) }}
              </span>
            </span>

            <!-- Price formatting -->
            <span v-else-if="props.column.field === 'price'">
              {{ formatPrice(props.row.price) }}
            </span>

            <!-- Default cell rendering -->
            <span v-else>
              {{ props.formattedRow[props.column.field] }}
            </span>
          </template>
        </vue-good-table>
      </div>
    </div>

    <!-- Filter Sidebar -->
    <b-sidebar
      id="booking-filter-sidebar"
      :title="$t('Filter')"
      bg-variant="white"
      right
      shadow
      sidebar-class="modern-sidebar"
    >
      <div class="sidebar-content">
        <b-row>
          <!-- Booking Date -->
          <b-col md="12">
            <b-form-group :label="$t('Date') || 'Date'" class="modern-form-group">
              <b-form-input
                type="date"
                v-model="filterDate"
                class="modern-input"
              />
            </b-form-group>
          </b-col>

          <!-- Status -->
          <b-col md="12">
            <b-form-group :label="$t('Status')" class="modern-form-group">
              <v-select
                v-model="filterStatus"
                :reduce="option => option.value"
                :placeholder="$t('Choose_Status')"
                :options="statusOptions"
                class="modern-select"
              />
            </b-form-group>
          </b-col>

          <b-col md="6" sm="12">
            <b-button
              @click="getBookings(serverParams.page)"
              variant="primary"
              size="md"
              block
              class="modern-btn"
            >
              <i class="i-Filter-2"></i>
              {{ $t('Filter') }}
            </b-button>
          </b-col>
          <b-col md="6" sm="12">
            <b-button
              @click="resetFilter"
              variant="danger"
              size="md"
              block
              class="modern-btn"
            >
              <i class="i-Power-2"></i>
              {{ $t('Reset') }}
            </b-button>
          </b-col>
        </b-row>
      </div>
    </b-sidebar>

    <!-- Booking Detail Modal -->
    <b-modal
      id="booking-detail-modal"
      hide-header
      hide-footer
      size="xl"
      body-class="p-0"
      modal-class="booking-detail-modal-wrapper"
      centered
    >
      <div v-if="selectedBooking" class="booking-detail-container">
        <!-- Modern Header -->
        <div class="booking-header">
          <div class="header-content">
            <div class="header-icon">
              <i class="i-Calendar-4"></i>
            </div>
            <div class="header-text">
              <h2 class="booking-title">{{ $t('Booking_Details') || 'Booking Details' }}</h2>
              <p class="booking-id">{{ selectedBooking.Ref || '#' + selectedBooking.id }}</p>
            </div>
          </div>
          <div class="header-actions">
            <button @click="Booking_PDF(selectedBooking.id)" class="action-btn pdf-btn" title="Download PDF">
              <i class="i-File-TXT"></i>
            </button>
            <button @click="printBooking()" class="action-btn print-btn" title="Print">
              <i class="i-Billing"></i>
            </button>
            <button @click="$bvModal.hide('booking-detail-modal')" class="action-btn close-btn" title="Close">
              <i class="i-Close"></i>
            </button>
          </div>
        </div>

        <!-- Content -->
        <div class="booking-content" id="booking-display-view">
          <div class="booking-grid">
            <!-- Customer Card -->
            <div class="info-card customer-card">
              <div class="card-header">
                <div class="card-icon customer-icon">
                  <i class="i-Administrator"></i>
                </div>
                <h3 class="card-title">{{ $t('Customer') || 'Customer' }}</h3>
              </div>
              <div class="card-body">
                <div class="info-value">{{ selectedBooking.customer_name || '-' }}</div>
              </div>
            </div>

            <!-- Service Card -->
            <div class="info-card service-card">
              <div class="card-header">
                <div class="card-icon service-icon">
                  <i class="i-Box-Full"></i>
                </div>
                <h3 class="card-title">{{ $t('Service') || 'Service' }}</h3>
              </div>
              <div class="card-body">
                <div class="info-value">{{ selectedBooking.product_name || $t('Not_Applicable') || '-' }}</div>
              </div>
            </div>

            <!-- Price Card -->
            <div class="info-card price-card">
              <div class="card-header">
                <div class="card-icon price-icon">
                  <i class="i-Money-Bag"></i>
                </div>
                <h3 class="card-title">{{ $t('Price') || 'Price' }}</h3>
              </div>
              <div class="card-body">
                <div class="price-value">
                  <span class="currency-symbol">$</span>
                  <span class="price-amount">{{ formatPrice(selectedBooking.price) }}</span>
                </div>
              </div>
            </div>

            <!-- Reference Card -->
            <div class="info-card reference-card">
              <div class="card-header">
                <div class="card-icon reference-icon">
                  <i class="i-Tag"></i>
                </div>
                <h3 class="card-title">{{ $t('Reference') || 'Reference' }}</h3>
              </div>
              <div class="card-body">
                <div class="info-value">{{ selectedBooking.Ref || 'N/A' }}</div>
              </div>
            </div>

            <!-- Status Card -->
            <div class="info-card status-card">
              <div class="card-header">
                <div class="card-icon status-icon">
                  <i class="i-Flag"></i>
                </div>
                <h3 class="card-title">{{ $t('Status') || 'Status' }}</h3>
              </div>
              <div class="card-body">
                <span
                  class="status-badge-modern"
                  :class="statusClass(selectedBooking.status)"
                >
                  <span class="status-dot"></span>
                  {{ statusLabel(selectedBooking.status) }}
                </span>
              </div>
            </div>

            <!-- Date & Time Card -->
            <div class="info-card datetime-card">
              <div class="card-header">
                <div class="card-icon datetime-icon">
                  <i class="i-Calendar"></i>
            </div>
                <h3 class="card-title">{{ $t('Date_Time') || 'Date & Time' }}</h3>
              </div>
              <div class="card-body">
                <div class="datetime-grid">
                  <div class="datetime-item">
                    <div class="datetime-label">{{ $t('Date') || 'Date' }}</div>
                    <div class="datetime-value">{{ selectedBooking.booking_date }}</div>
                  </div>
                  <div class="datetime-item">
                    <div class="datetime-label">{{ $t('Start_Time') || 'Start Time' }}</div>
                    <div class="datetime-value">{{ selectedBooking.booking_time }}</div>
                  </div>
                  <div class="datetime-item" v-if="selectedBooking.booking_end_time">
                    <div class="datetime-label">{{ $t('End_Time') || 'End Time' }}</div>
                    <div class="datetime-value">{{ selectedBooking.booking_end_time }}</div>
                  </div>
                </div>
              </div>
            </div>

            <!-- Notes Card -->
            <div class="info-card notes-card" v-if="selectedBooking.notes">
              <div class="card-header">
                <div class="card-icon notes-icon">
                  <i class="i-File-Clipboard-File--Text"></i>
                </div>
                <h3 class="card-title">{{ $t('Details') || 'Notes' }}</h3>
              </div>
              <div class="card-body">
                <div class="notes-content white-space-preline">{{ selectedBooking.notes }}</div>
              </div>
            </div>
          </div>
        </div>

        <!-- Print View (Hidden) -->
        <div id="print_Booking" class="print-export-hidden">
          <div class="invoice-print">
            <div class="booking-print-header">
              <h2 class="booking-print-title">{{ $t('Booking_Details') || 'Booking Details' }}</h2>
              <p class="booking-print-ref">{{ selectedBooking.Ref || '#' + selectedBooking.id }}</p>
            </div>
            
            <div class="booking-print-grid">
              <div class="booking-print-info-box">
                <h3 class="booking-print-section-title">{{ $t('Customer_Info') || 'Customer Information' }}</h3>
                <p class="booking-print-customer-name">{{ selectedBooking.customer_name || '-' }}</p>
              </div>
              
              <div class="booking-print-info-box booking-info">
                <h3 class="booking-print-section-title">{{ $t('Booking_Info') || 'Booking Information' }}</h3>
                <div class="booking-print-info-text">
                  <div><strong>Reference:</strong> #{{ selectedBooking.id }}</div>
                  <div><strong>Date:</strong> {{ selectedBooking.booking_date }}</div>
                  <div><strong>Status:</strong> {{ statusLabel(selectedBooking.status) }}</div>
                </div>
              </div>
            </div>
            
            <div class="booking-print-service-card">
              <h3 class="booking-print-service-title">{{ $t('Service_Details') || 'Service Details' }}</h3>
              <table class="booking-print-table">
                <tbody>
                  <tr class="booking-print-row">
                    <td class="booking-print-td-label">{{ $t('Service') || 'Service' }}</td>
                    <td class="booking-print-td-value">{{ selectedBooking.product_name || $t('Not_Applicable') || '-' }}</td>
                  </tr>
                  <tr class="booking-print-row">
                    <td class="booking-print-td-label">{{ $t('Price') }}</td>
                    <td class="booking-print-price">${{ formatPrice(selectedBooking.price) }}</td>
                  </tr>
                  <tr class="booking-print-row">
                    <td class="booking-print-td-label">{{ $t('Date') }}</td>
                    <td class="booking-print-td-value">{{ selectedBooking.booking_date }}</td>
                  </tr>
                  <tr class="booking-print-row">
                    <td class="booking-print-td-label">{{ $t('Start_Time') || 'Start Time' }}</td>
                    <td class="booking-print-td-value">{{ selectedBooking.booking_time }}</td>
                  </tr>
                  <tr v-if="selectedBooking.booking_end_time" class="booking-print-row">
                    <td class="booking-print-td-label">{{ $t('End_Time') || 'End Time' }}</td>
                    <td class="booking-print-td-value">{{ selectedBooking.booking_end_time }}</td>
                  </tr>
                  <tr>
                    <td class="booking-print-td-label">{{ $t('Status') }}</td>
                    <td class="booking-print-td-value">
                      <span class="booking-print-status-badge" :class="'status-' + selectedBooking.status">
                        {{ statusLabel(selectedBooking.status) }}
                      </span>
                    </td>
                  </tr>
                </tbody>
              </table>
            </div>
            
            <div v-if="selectedBooking.notes" class="booking-print-notes">
              <h3 class="booking-print-notes-title">{{ $t('Details') || 'Notes' }}</h3>
              <p class="booking-print-notes-text">{{ selectedBooking.notes }}</p>
            </div>
          </div>
        </div>
      </div>
    </b-modal>
  </div>
</template>

<script>
import NProgress from "nprogress";

export default {
  metaInfo: {
    title: "Bookings"
  },
  data() {
    return {
      isLoading: true,
      isPdfLoading: false,
      bookings: [],
      totalRows: 0,
      serverParams: {
        sort: {
          field: "id",
          type: "desc"
        },
        page: 1,
        perPage: 10
      },
      search: "",
      limit: "10",
      filterDate: "",
      filterStatus: "",
      selectedBooking: null,
      statusOptions: [
        { label: this.$t("Pending") || "Pending", value: "pending" },
        { label: this.$t("Confirmed") || "Confirmed", value: "confirmed" },
        { label: this.$t("Cancelled") || "Cancelled", value: "cancelled" },
        { label: this.$t("complete") || "Completed", value: "completed" }
      ]
    };
  },
  computed: {
    columns() {
      return [
        {
          label: this.$t("Reference") || "Reference",
          field: "Ref",
          tdClass: "text-left",
          thClass: "text-left"
        },
        {
          label: this.$t("Customer"),
          field: "customer_name",
          tdClass: "text-left",
          thClass: "text-left"
        },
        {
          label: this.$t("Product"),
          field: "product_name",
          tdClass: "text-left",
          thClass: "text-left"
        },
        {
          label: this.$t("Price"),
          field: "price",
          tdClass: "text-left",
          thClass: "text-left"
        },
        {
          label: this.$t("Date"),
          field: "booking_date",
          tdClass: "text-left",
          thClass: "text-left"
        },
        {
          label: this.$t("Start_Time") || "Start Time",
          field: "booking_time",
          tdClass: "text-left",
          thClass: "text-left"
        },
        {
          label: this.$t("End_Time") || "End Time",
          field: "booking_end_time",
          tdClass: "text-left",
          thClass: "text-left"
        },
        {
          label: this.$t("Status"),
          field: "status",
          tdClass: "text-left",
          thClass: "text-left"
        },
        {
          label: this.$t("Action"),
          field: "actions",
          tdClass: "text-right",
          thClass: "text-right",
          sortable: false
        }
      ];
    }
  },
  methods: {
    updateParams(newProps) {
      this.serverParams = Object.assign({}, this.serverParams, newProps);
    },
    onPageChange({ currentPage }) {
      if (this.serverParams.page !== currentPage) {
        this.updateParams({ page: currentPage });
        this.getBookings(currentPage);
      }
    },
    onPerPageChange({ currentPerPage }) {
      if (this.limit !== currentPerPage) {
        this.limit = currentPerPage;
        this.updateParams({ page: 1, perPage: currentPerPage });
        this.getBookings(1);
      }
    },
    onSortChange(params) {
      const field = params[0].field || "id";
      this.updateParams({
        sort: {
          type: params[0].type,
          field: field
        }
      });
      this.getBookings(this.serverParams.page);
    },
    onSearch(value) {
      this.search = value.searchTerm;
      this.getBookings(this.serverParams.page);
    },
    resetFilter() {
      this.search = "";
      this.filterDate = "";
      this.filterStatus = "";
      this.getBookings(this.serverParams.page);
    },
    statusLabel(status) {
      if (status === "pending") {
        return this.$t("Pending") || "Pending";
      }
      if (status === "confirmed") {
        return this.$t("Confirmed") || "Confirmed";
      }
      if (status === "cancelled") {
        return this.$t("Cancelled") || "Cancelled";
      }
      if (status === "completed") {
        return this.$t("complete") || "Completed";
      }
      return status;
    },
    statusClass(status) {
      if (status === "pending") return "pending";
      if (status === "confirmed") return "confirmed";
      if (status === "cancelled") return "cancelled";
      if (status === "completed") return "completed";
      return "";
    },
    getBookings(page) {
      NProgress.start();
      NProgress.set(0.1);

      const params =
        "page=" +
        page +
        "&status=" +
        (this.filterStatus || "") +
        "&date=" +
        (this.filterDate || "") +
        "&SortField=" +
        this.serverParams.sort.field +
        "&SortType=" +
        this.serverParams.sort.type +
        "&search=" +
        this.search +
        "&limit=" +
        this.limit;

      axios
        .get("bookings?" + params)
        .then(response => {
          this.bookings = response.data.bookings || [];
          this.totalRows = response.data.totalRows || 0;

          NProgress.done();
          this.isLoading = false;
        })
        .catch(() => {
          NProgress.done();
          setTimeout(() => {
            this.isLoading = false;
          }, 500);
        });
    },
    removeBooking(id) {
      this.$swal({
        title: this.$t("Delete_Title"),
        text: this.$t("Delete_Text"),
        type: "warning",
        showCancelButton: true,
        confirmButtonColor: "#3085d6",
        cancelButtonColor: "#d33",
        cancelButtonText: this.$t("Delete_cancelButtonText"),
        confirmButtonText: this.$t("Delete_confirmButtonText")
      }).then(result => {
        if (result.value) {
          NProgress.start();
          NProgress.set(0.1);
          axios
            .delete("bookings/" + id)
            .then(() => {
              this.$swal(
                this.$t("Delete_Deleted"),
                this.$t("Deleted_in_successfully"),
                "success"
              );
              this.getBookings(this.serverParams.page);
            })
            .catch(() => {
              setTimeout(() => NProgress.done(), 500);
              this.$swal(
                this.$t("Delete_Failed"),
                this.$t("Delete_Therewassomethingwronge"),
                "warning"
              );
            });
        }
      });
    },
    showBookingDetails(row) {
      this.selectedBooking = Object.assign({}, row);
      this.$bvModal.show("booking-detail-modal");
    },
    formatPrice(price) {
      if (price === null || price === undefined || price === '') {
        return '-';
      }
      // Format as currency with 2 decimal places
      return parseFloat(price).toFixed(2);
    },
    //----------------------------------- Booking PDF  -------------------------\\
    Booking_PDF(id) {
      // Show full page loading overlay
      this.isPdfLoading = true;
      NProgress.start();
      NProgress.set(0.1);
     
      axios
        .get(`booking_pdf/${id}`, {
          responseType: "blob", // important
          headers: {
            "Content-Type": "application/json"
          }
        })
        .then(response => {
          const url = window.URL.createObjectURL(new Blob([response.data]));
          const link = document.createElement("a");
          link.href = url;
          link.setAttribute("download", "Booking_" + id + ".pdf");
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
    printBooking() {
      this.$htmlToPaper('print_Booking');
    },
    makeToast(variant, msg, title) {
      this.$root.$bvToast.toast(msg, {
        title: title,
        variant: variant,
        solid: true
      });
    },
    sendBookingEmail(row) {
      NProgress.start();
      NProgress.set(0.1);
      axios
        .post("bookings_send_email", { id: row.id })
        .then((response) => {
          NProgress.done();
          const msg = (response.data && response.data.message) || this.$t("SendEmail") || this.$t("Send_Email") || "Email sent successfully";
          this.makeToast("success", msg, this.$t("Success") || "Success");
        })
        .catch((err) => {
          NProgress.done();
          const msg = (err.response && err.response.data && err.response.data.message) || this.$t("InvalidData");
          this.makeToast("danger", msg, this.$t("Failed"));
        });
    }
  },
  created() {
    this.getBookings(1);
  }
};
</script>
