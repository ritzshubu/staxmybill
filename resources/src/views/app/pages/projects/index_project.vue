<template>
  <div class="main-content projects-page-modern">
    <breadcumb :page="$t('Project_List')" :folder="$t('Projects')"/>

    <div v-if="isLoading" class="loading_page spinner spinner-primary mr-3"></div>

    <div v-else class="page-wrapper">

      <!-- Enhanced Stats Dashboard -->
      <div class="stats-dashboard">
        <div class="stat-card completed">
          <div class="stat-icon-wrapper">
            <i class="i-Yes stat-icon"></i>
          </div>
          <div class="stat-content">
            <div class="stat-value">{{count_completed}}</div>
            <div class="stat-label">{{$t('complete')}}</div>
          </div>
          <div class="stat-decoration"></div>
        </div>

        <div class="stat-card not-started">
          <div class="stat-icon-wrapper">
            <i class="i-Pause stat-icon"></i>
          </div>
          <div class="stat-content">
            <div class="stat-value">{{count_not_started}}</div>
            <div class="stat-label">{{$t('Not_Started')}}</div>
          </div>
          <div class="stat-decoration"></div>
        </div>

        <div class="stat-card in-progress">
          <div class="stat-icon-wrapper">
            <i class="i-Loading-3 stat-icon"></i>
          </div>
          <div class="stat-content">
            <div class="stat-value">{{count_in_progress}}</div>
            <div class="stat-label">{{$t('In_Progress')}}</div>
          </div>
          <div class="stat-decoration"></div>
        </div>

        <div class="stat-card cancelled">
          <div class="stat-icon-wrapper">
            <i class="i-Close stat-icon"></i>
          </div>
          <div class="stat-content">
            <div class="stat-value">{{count_cancelled}}</div>
            <div class="stat-label">{{$t('Cancelled')}}</div>
          </div>
          <div class="stat-decoration"></div>
        </div>
      </div>

      <!-- Modern Control Bar -->
      <div class="control-bar">
        <div class="control-left">
          <div class="view-switcher">
            <button 
              @click="viewMode = 'list'"
              :class="['view-btn', { active: viewMode === 'list' }]"
            >
              <i class="i-List"></i>
              <span>{{ $t('List') || 'List' }}</span>
            </button>
            <button 
              @click="viewMode = 'kanban'"
              :class="['view-btn', { active: viewMode === 'kanban' }]"
            >
              <i class="i-Columns"></i>
              <span>{{ $t('Kanban') || 'Kanban' }}</span>
            </button>
            <div class="active-indicator" :style="{ transform: viewMode === 'kanban' ? 'translateX(100%)' : 'translateX(0)' }"></div>
          </div>
        </div>

        <div class="control-right">
          <button class="action-btn filter-btn" v-b-toggle.sidebar-right>
            <i class="i-Filter-2"></i>
            <span>{{ $t("Filter") }}</span>
          </button>
          <button @click="Project_PDF()" class="action-btn pdf-btn">
            <i class="i-File-Copy"></i>
            <span>PDF</span>
          </button>
          <vue-excel-xlsx
            class="action-btn excel-btn"
            :data="projects"
            :columns="columns"
            :file-name="'Projects'"
            :file-type="'xlsx'"
            :sheet-name="'Projects'"
          >
            <i class="i-File-Excel"></i>
            <span>EXCEL</span>
          </vue-excel-xlsx>
          <router-link to="/app/projects/store" class="action-btn add-btn">
            <i class="i-Add"></i>
            <span>{{$t('Add')}}</span>
          </router-link>
        </div>
      </div>

      <!-- List View -->
      <transition name="fade-slide">
        <div v-if="viewMode === 'list'" class="list-view-container">
          <div class="table-card">
            <vue-good-table
              mode="remote"
              :columns="columns"
              :totalRows="totalRows"
              :rows="projects"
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
                <span v-if="props.column.field == 'actions'">
                  <div class="action-buttons-cell">
                    <router-link
                      title="Edit"
                      v-b-tooltip.hover
                      :to="'/app/projects/edit/'+props.row.id"
                      class="action-icon edit"
                    >
                      <i class="i-Edit"></i>
                    </router-link>

                    <a
                      title="Delete"
                      class="action-icon delete"
                      v-b-tooltip.hover
                      @click="Remove_Project(props.row.id)"
                    >
                      <i class="i-Close-Window"></i>
                    </a>
                  </div>
                </span>

                <div v-else-if="props.column.field == 'status'">
                  <span
                    v-if="props.row.status == 'completed'"
                    class="status-badge completed"
                  >{{$t('complete')}}</span>
                  <span
                    v-else-if="props.row.status == 'not_started'"
                    class="status-badge not-started"
                  >{{$t('Not_Started')}}</span>
                  <span
                    v-else-if="props.row.status == 'progress'"
                    class="status-badge in-progress"
                  >{{$t('In_Progress')}}</span>

                  <span
                    v-else-if="props.row.status == 'cancelled'"
                    class="status-badge cancelled"
                  >{{$t('Cancelled')}}</span>

                  <span
                    v-else-if="props.row.status == 'hold'"
                    class="status-badge on-hold"
                  >{{$t('On_Hold')}}</span>
                </div>
              </template>
            </vue-good-table>
          </div>
        </div>
      </transition>

      <!-- Kanban View -->
      <transition name="fade-slide">
        <div v-if="viewMode === 'kanban'" class="kanban-container">
          <div class="kanban-board">
            <!-- Not Started Column -->
            <div class="kanban-column not-started-col">
              <div class="column-header">
                <div class="header-left">
                  <div class="header-icon">
                    <i class="i-Pause"></i>
                  </div>
                  <h3 class="header-title">{{$t('Not_Started')}}</h3>
                </div>
                <span class="header-count">{{getProjectsByStatus('not_started').length}}</span>
              </div>
              <div class="column-body">
                <transition-group name="card-list" tag="div" class="cards-wrapper">
                  <div 
                    v-for="project in getProjectsByStatus('not_started')" 
                    :key="project.id"
                    class="project-card"
                  >
                    <div class="card-top">
                      <h4 class="card-title">{{project.title}}</h4>
                      <div class="card-menu">
                        <router-link
                          :to="'/app/projects/edit/'+project.id"
                          class="card-action edit"
                          v-b-tooltip.hover
                          title="Edit"
                        >
                          <i class="i-Edit"></i>
                        </router-link>
                        <a
                          @click="Remove_Project(project.id)"
                          class="card-action delete"
                          v-b-tooltip.hover
                          title="Delete"
                        >
                          <i class="i-Close-Window"></i>
                        </a>
                      </div>
                    </div>
                    <div class="card-body">
                      <div class="info-row">
                        <span class="info-label">
                          <i class="i-Business-Man"></i>
                          {{$t('Customer')}}
                        </span>
                        <span class="info-value">{{project.client_name}}</span>
                      </div>
                      <div class="info-row">
                        <span class="info-label">
                          <i class="i-Building"></i>
                          {{$t('Company')}}
                        </span>
                        <span class="info-value">{{project.company_name}}</span>
                      </div>
                      <div class="date-range">
                        <div class="date-item start">
                          <i class="i-Calendar-4"></i>
                          <span>{{project.start_date}}</span>
                        </div>
                        <div class="date-separator">→</div>
                        <div class="date-item end">
                          <i class="i-Clock"></i>
                          <span>{{project.end_date}}</span>
                        </div>
                      </div>
                    </div>
                    <div class="card-footer">
                      <span class="status-tag not-started">{{$t('Not_Started')}}</span>
                    </div>
                  </div>
                </transition-group>
                <div v-if="getProjectsByStatus('not_started').length === 0" class="empty-column">
                  <i class="i-Empty-Box"></i>
                  <p>No projects yet</p>
                </div>
              </div>
            </div>

            <!-- In Progress Column -->
            <div class="kanban-column in-progress-col">
              <div class="column-header">
                <div class="header-left">
                  <div class="header-icon">
                    <i class="i-Loading-3"></i>
                  </div>
                  <h3 class="header-title">{{$t('In_Progress')}}</h3>
                </div>
                <span class="header-count">{{getProjectsByStatus('progress').length}}</span>
              </div>
              <div class="column-body">
                <transition-group name="card-list" tag="div" class="cards-wrapper">
                  <div 
                    v-for="project in getProjectsByStatus('progress')" 
                    :key="project.id"
                    class="project-card"
                  >
                    <div class="card-top">
                      <h4 class="card-title">{{project.title}}</h4>
                      <div class="card-menu">
                        <router-link
                          :to="'/app/projects/edit/'+project.id"
                          class="card-action edit"
                          v-b-tooltip.hover
                          title="Edit"
                        >
                          <i class="i-Edit"></i>
                        </router-link>
                        <a
                          @click="Remove_Project(project.id)"
                          class="card-action delete"
                          v-b-tooltip.hover
                          title="Delete"
                        >
                          <i class="i-Close-Window"></i>
                        </a>
                      </div>
                    </div>
                    <div class="card-body">
                      <div class="info-row">
                        <span class="info-label">
                          <i class="i-Business-Man"></i>
                          {{$t('Customer')}}
                        </span>
                        <span class="info-value">{{project.client_name}}</span>
                      </div>
                      <div class="info-row">
                        <span class="info-label">
                          <i class="i-Building"></i>
                          {{$t('Company')}}
                        </span>
                        <span class="info-value">{{project.company_name}}</span>
                      </div>
                      <div class="date-range">
                        <div class="date-item start">
                          <i class="i-Calendar-4"></i>
                          <span>{{project.start_date}}</span>
                        </div>
                        <div class="date-separator">→</div>
                        <div class="date-item end">
                          <i class="i-Clock"></i>
                          <span>{{project.end_date}}</span>
                        </div>
                      </div>
                    </div>
                    <div class="card-footer">
                      <span class="status-tag in-progress">{{$t('In_Progress')}}</span>
                    </div>
                  </div>
                </transition-group>
                <div v-if="getProjectsByStatus('progress').length === 0" class="empty-column">
                  <i class="i-Empty-Box"></i>
                  <p>No projects yet</p>
                </div>
              </div>
            </div>

            <!-- On Hold Column -->
            <div class="kanban-column on-hold-col">
              <div class="column-header">
                <div class="header-left">
                  <div class="header-icon">
                    <i class="i-Pause"></i>
                  </div>
                  <h3 class="header-title">{{$t('On_Hold')}}</h3>
                </div>
                <span class="header-count">{{getProjectsByStatus('hold').length}}</span>
              </div>
              <div class="column-body">
                <transition-group name="card-list" tag="div" class="cards-wrapper">
                  <div 
                    v-for="project in getProjectsByStatus('hold')" 
                    :key="project.id"
                    class="project-card"
                  >
                    <div class="card-top">
                      <h4 class="card-title">{{project.title}}</h4>
                      <div class="card-menu">
                        <router-link
                          :to="'/app/projects/edit/'+project.id"
                          class="card-action edit"
                          v-b-tooltip.hover
                          title="Edit"
                        >
                          <i class="i-Edit"></i>
                        </router-link>
                        <a
                          @click="Remove_Project(project.id)"
                          class="card-action delete"
                          v-b-tooltip.hover
                          title="Delete"
                        >
                          <i class="i-Close-Window"></i>
                        </a>
                      </div>
                    </div>
                    <div class="card-body">
                      <div class="info-row">
                        <span class="info-label">
                          <i class="i-Business-Man"></i>
                          {{$t('Customer')}}
                        </span>
                        <span class="info-value">{{project.client_name}}</span>
                      </div>
                      <div class="info-row">
                        <span class="info-label">
                          <i class="i-Building"></i>
                          {{$t('Company')}}
                        </span>
                        <span class="info-value">{{project.company_name}}</span>
                      </div>
                      <div class="date-range">
                        <div class="date-item start">
                          <i class="i-Calendar-4"></i>
                          <span>{{project.start_date}}</span>
                        </div>
                        <div class="date-separator">→</div>
                        <div class="date-item end">
                          <i class="i-Clock"></i>
                          <span>{{project.end_date}}</span>
                        </div>
                      </div>
                    </div>
                    <div class="card-footer">
                      <span class="status-tag on-hold">{{$t('On_Hold')}}</span>
                    </div>
                  </div>
                </transition-group>
                <div v-if="getProjectsByStatus('hold').length === 0" class="empty-column">
                  <i class="i-Empty-Box"></i>
                  <p>No projects yet</p>
                </div>
              </div>
            </div>

            <!-- Completed Column -->
            <div class="kanban-column completed-col">
              <div class="column-header">
                <div class="header-left">
                  <div class="header-icon">
                    <i class="i-Yes"></i>
                  </div>
                  <h3 class="header-title">{{$t('complete')}}</h3>
                </div>
                <span class="header-count">{{getProjectsByStatus('completed').length}}</span>
              </div>
              <div class="column-body">
                <transition-group name="card-list" tag="div" class="cards-wrapper">
                  <div 
                    v-for="project in getProjectsByStatus('completed')" 
                    :key="project.id"
                    class="project-card"
                  >
                    <div class="card-top">
                      <h4 class="card-title">{{project.title}}</h4>
                      <div class="card-menu">
                        <router-link
                          :to="'/app/projects/edit/'+project.id"
                          class="card-action edit"
                          v-b-tooltip.hover
                          title="Edit"
                        >
                          <i class="i-Edit"></i>
                        </router-link>
                        <a
                          @click="Remove_Project(project.id)"
                          class="card-action delete"
                          v-b-tooltip.hover
                          title="Delete"
                        >
                          <i class="i-Close-Window"></i>
                        </a>
                      </div>
                    </div>
                    <div class="card-body">
                      <div class="info-row">
                        <span class="info-label">
                          <i class="i-Business-Man"></i>
                          {{$t('Customer')}}
                        </span>
                        <span class="info-value">{{project.client_name}}</span>
                      </div>
                      <div class="info-row">
                        <span class="info-label">
                          <i class="i-Building"></i>
                          {{$t('Company')}}
                        </span>
                        <span class="info-value">{{project.company_name}}</span>
                      </div>
                      <div class="date-range">
                        <div class="date-item start">
                          <i class="i-Calendar-4"></i>
                          <span>{{project.start_date}}</span>
                        </div>
                        <div class="date-separator">→</div>
                        <div class="date-item end">
                          <i class="i-Clock"></i>
                          <span>{{project.end_date}}</span>
                        </div>
                      </div>
                    </div>
                    <div class="card-footer">
                      <span class="status-tag completed">{{$t('complete')}}</span>
                    </div>
                  </div>
                </transition-group>
                <div v-if="getProjectsByStatus('completed').length === 0" class="empty-column">
                  <i class="i-Empty-Box"></i>
                  <p>No projects yet</p>
                </div>
              </div>
            </div>

            <!-- Cancelled Column -->
            <div class="kanban-column cancelled-col">
              <div class="column-header">
                <div class="header-left">
                  <div class="header-icon">
                    <i class="i-Close"></i>
                  </div>
                  <h3 class="header-title">{{$t('Cancelled')}}</h3>
                </div>
                <span class="header-count">{{getProjectsByStatus('cancelled').length}}</span>
              </div>
              <div class="column-body">
                <transition-group name="card-list" tag="div" class="cards-wrapper">
                  <div 
                    v-for="project in getProjectsByStatus('cancelled')" 
                    :key="project.id"
                    class="project-card"
                  >
                    <div class="card-top">
                      <h4 class="card-title">{{project.title}}</h4>
                      <div class="card-menu">
                        <router-link
                          :to="'/app/projects/edit/'+project.id"
                          class="card-action edit"
                          v-b-tooltip.hover
                          title="Edit"
                        >
                          <i class="i-Edit"></i>
                        </router-link>
                        <a
                          @click="Remove_Project(project.id)"
                          class="card-action delete"
                          v-b-tooltip.hover
                          title="Delete"
                        >
                          <i class="i-Close-Window"></i>
                        </a>
                      </div>
                    </div>
                    <div class="card-body">
                      <div class="info-row">
                        <span class="info-label">
                          <i class="i-Business-Man"></i>
                          {{$t('Customer')}}
                        </span>
                        <span class="info-value">{{project.client_name}}</span>
                      </div>
                      <div class="info-row">
                        <span class="info-label">
                          <i class="i-Building"></i>
                          {{$t('Company')}}
                        </span>
                        <span class="info-value">{{project.company_name}}</span>
                      </div>
                      <div class="date-range">
                        <div class="date-item start">
                          <i class="i-Calendar-4"></i>
                          <span>{{project.start_date}}</span>
                        </div>
                        <div class="date-separator">→</div>
                        <div class="date-item end">
                          <i class="i-Clock"></i>
                          <span>{{project.end_date}}</span>
                        </div>
                      </div>
                    </div>
                    <div class="card-footer">
                      <span class="status-tag cancelled">{{$t('Cancelled')}}</span>
                    </div>
                  </div>
                </transition-group>
                <div v-if="getProjectsByStatus('cancelled').length === 0" class="empty-column">
                  <i class="i-Empty-Box"></i>
                  <p>No projects yet</p>
                </div>
              </div>
            </div>
          </div>
        </div>
      </transition>
    </div>

    <!-- Enhanced Filter Sidebar -->
    <b-sidebar id="sidebar-right" :title="$t('Filter')" bg-variant="white" right shadow sidebar-class="modern-sidebar">
      <div class="sidebar-content">
        <b-row>
          <!-- Start Date  -->
          <b-col md="12">
            <b-form-group :label="$t('start_date')" class="modern-form-group">
              <b-form-input type="date" v-model="Filter_start_date" class="modern-input"></b-form-input>
            </b-form-group>
          </b-col>

           <!-- End Date  -->
           <b-col md="12">
            <b-form-group :label="$t('Finish_Date')" class="modern-form-group">
              <b-form-input type="date" v-model="Filter_end_date" class="modern-input"></b-form-input>
            </b-form-group>
          </b-col>

          <!-- Client  -->
          <b-col md="12">
            <b-form-group :label="$t('Customer')" class="modern-form-group">
              <v-select
                :reduce="label => label.value"
                :placeholder="$t('Choose_Customer')"
                v-model="Filter_Client"
                :options="clients.map(clients => ({label: clients.name, value: clients.id}))"
                class="modern-select"
              />
            </b-form-group>
          </b-col>

          <!-- company  -->
          <b-col md="12">
            <b-form-group :label="$t('Company')" class="modern-form-group">
              <v-select
                :reduce="label => label.value"
                :placeholder="$t('Choose_Company')"
                v-model="Filter_Company"
                :options="companies.map(companies => ({label: companies.name, value: companies.id}))"
                class="modern-select"
              />
            </b-form-group>
          </b-col>

           <!-- Status  -->
           <b-col md="12">
            <b-form-group :label="$t('Status')" class="modern-form-group">
              <v-select
                v-model="Filter_status"
                :reduce="label => label.value"
                :placeholder="$t('Choose_Status')"
                :options="
                      [
                        {label: 'Completed', value: 'completed'},
                        {label: 'Not Started', value: 'not_started'},
                        {label: 'In Progress', value: 'progress'},
                        {label: 'Cancelled', value: 'cancelled'},
                        {label: 'On Hold', value: 'hold'},
                      ]"
                class="modern-select"
              ></v-select>
            </b-form-group>
          </b-col>

          <b-col md="6" sm="12">
            <b-button
              @click="Get_Projects(serverParams.page)"
              variant="primary"
              size="md"
              block
              class="modern-btn"
            >
              <i class="i-Filter-2"></i>
              {{ $t("Filter") }}
            </b-button>
          </b-col>
          <b-col md="6" sm="12">
            <b-button @click="Reset_Filter()" variant="danger" size="md" block class="modern-btn">
              <i class="i-Power-2"></i>
              {{ $t("Reset") }}
            </b-button>
          </b-col>
        </b-row>
      </div>
    </b-sidebar>
  </div>
</template>

<script>
import { mapActions, mapGetters } from "vuex";
import NProgress from "nprogress";
import jsPDF from "jspdf";
import autoTable from "jspdf-autotable";

export default {
  metaInfo: {
    title: "Projects"
  },
  data() {
    return {
      isLoading: true,
      viewMode: 'kanban', // 'list' or 'kanban'
      serverParams: {
        columnFilters: {},
        sort: {
          field: "id",
          type: "desc"
        },
        page: 1,
        perPage: 10
      },
      selectedIds: [],
      totalRows: "",
      search: "",
      limit: "10",
      Filter_start_date: "",
      Filter_end_date: "",
      Filter_status: "",
      Filter_Client: "",
      Filter_Company: "",
      projects: [],
      clients: [],
      companies: [],
      count_not_started: "",
      count_in_progress: "",
      count_cancelled: "",
      count_completed: "",
    };
  },

  computed: {
    ...mapGetters(["currentUserPermissions", "currentUser"]),
    columns() {
      return [
        {
          label: this.$t("title"),
          field: "title",
          tdClass: "text-left",
          thClass: "text-left"
        },
        {
          label: this.$t("Customer"),
          field: "client_name",
          tdClass: "text-left",
          thClass: "text-left"
        },
        {
          label:  this.$t("Company"),
          field: "company_name",
          tdClass: "text-left",
          thClass: "text-left"
        },
        {
          label: this.$t("start_date"),
          field: "start_date",
          tdClass: "text-left",
          thClass: "text-left"
        },
        {
          label: this.$t("Finish_Date"),
          field: "end_date",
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
    // Get projects by status for Kanban view
    getProjectsByStatus(status) {
      return this.projects.filter(project => project.status === status);
    },

    //---------------------- Projects PDF -------------------------------\\
    Project_PDF() {
      var self = this;
      let pdf = new jsPDF("p", "pt");

      const fontPath = "/fonts/Vazirmatn-Bold.ttf";
      try {
        pdf.addFont(fontPath, "Vazirmatn", "normal");
        pdf.addFont(fontPath, "Vazirmatn", "bold");
      } catch(e) {}
      pdf.setFont("Vazirmatn", "normal");

      const headers = [
        self.$t("title"),
        self.$t("Customer"),
        self.$t("Company"),
        self.$t("start_date"),
        self.$t("Finish_Date")
      ];

      const body = (self.projects || []).map(project => ([
        project.title,
        project.client_name,
        project.company_name,
        project.start_date,
        project.end_date
      ]));

      const marginX = 40;
      const rtl =
        (self.$i18n && ['ar','fa','ur','he'].includes(self.$i18n.locale)) ||
        (typeof document !== 'undefined' && document.documentElement.dir === 'rtl');

      autoTable(pdf, {
        head: [headers],
        body: body,
        startY: 110,
        theme: 'striped',
        margin: { left: marginX, right: marginX },
        styles: { font: 'Vazirmatn', fontSize: 9, cellPadding: 4, halign: rtl ? 'right' : 'left', textColor: 33 },
        headStyles: { font: 'Vazirmatn', fontStyle: 'bold', fillColor: [63,81,181], textColor: 255 },
        alternateRowStyles: { fillColor: [245,247,250] },
        didDrawPage: (d) => {
          const pageW = pdf.internal.pageSize.getWidth();
          const pageH = pdf.internal.pageSize.getHeight();

          // Header banner
          pdf.setFillColor(63,81,181);
          pdf.rect(0, 0, pageW, 60, 'F');

          // Title
          pdf.setTextColor(255);
          pdf.setFont('Vazirmatn', 'bold');
          pdf.setFontSize(16);
          const title = self.$t('Project_List') || 'Project List';
          rtl ? pdf.text(title, pageW - marginX, 38, { align: 'right' })
              : pdf.text(title, marginX, 38);

          // Reset text color
          pdf.setTextColor(33);

          // Footer page numbers
          pdf.setFontSize(8);
          const pn = `${d.pageNumber} / ${pdf.internal.getNumberOfPages()}`;
          rtl ? pdf.text(pn, marginX, pageH - 14, { align: 'left' })
              : pdf.text(pn, pageW - marginX, pageH - 14, { align: 'right' });
        }
      });

      pdf.save("Project_List.pdf");
    },

    //------ update Params Table
    updateParams(newProps) {
      this.serverParams = Object.assign({}, this.serverParams, newProps);
    },

    //---- Event Page Change
    onPageChange({ currentPage }) {
      if (this.serverParams.page !== currentPage) {
        this.updateParams({ page: currentPage });
        this.Get_Projects(currentPage);
      }
    },

    //---- Event Per Page Change
    onPerPageChange({ currentPerPage }) {
      if (this.limit !== currentPerPage) {
        this.limit = currentPerPage;
        this.updateParams({ page: 1, perPage: currentPerPage });
        this.Get_Projects(1);
      }
    },


    //------ Event Sort Change
    onSortChange(params) {
      let field = "";
      if (params[0].field == "client_name") {
        field = "client_id";
      } else if (params[0].field == "company_name") {
        field = "company_id";
      } else {
        field = params[0].field;
      }
      this.updateParams({
        sort: {
          type: params[0].type,
          field: field
        }
      });
      this.Get_Projects(this.serverParams.page);
    },

    //------ Event Search
    onSearch(value) {
      this.search = value.searchTerm;
      this.Get_Projects(this.serverParams.page);
    },

    //------ Reset Filter
    Reset_Filter() {
      this.search = "";
      this.Filter_start_date = "";
      this.Filter_end_date = "";
      this.Filter_status = "";
      this.Filter_Client = "";
      this.Filter_Company = "";
      this.Get_Projects(this.serverParams.page);
    },

    // Simply replaces null values with strings=''
    setToStrings() {
      if (this.Filter_Client === null) {
        this.Filter_Client = "";
      } else if (this.Filter_Company === null) {
        this.Filter_Company = "";
      }
    },

    //------------------------------------------------ Get All projects -------------------------------\\
    Get_Projects(page) {
      // Start the progress bar.
      NProgress.start();
      NProgress.set(0.1);
      this.setToStrings();
      axios
        .get(
          "projects?page=" +
            page +
            "&status=" +
            this.Filter_status +
            "&client_id=" +
            this.Filter_Client +
            "&start_date=" +
            this.Filter_start_date +
            "&end_date=" +
            this.Filter_end_date +
            "&company_id=" +
            this.Filter_Company +
            "&SortField=" +
            this.serverParams.sort.field +
            "&SortType=" +
            this.serverParams.sort.type +
            "&search=" +
            this.search +
            "&limit=" +
            this.limit
        )
        .then(response => {
          this.projects = response.data.projects;
          this.companies = response.data.companies;
          this.clients = response.data.clients;
          this.totalRows = response.data.totalRows;
          this.count_not_started = response.data.count_not_started;
          this.count_in_progress = response.data.count_in_progress;
          this.count_cancelled = response.data.count_cancelled;
          this.count_completed = response.data.count_completed;

          // Complete the animation of theprogress bar.
          NProgress.done();
          this.isLoading = false;
        })
        .catch(response => {
          // Complete the animation of theprogress bar.
          NProgress.done();
          setTimeout(() => {
            this.isLoading = false;
          }, 500);
        });
    },

    //------------------------------- Remove projects -------------------------\\

    Remove_Project(id) {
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
          // Start the progress bar.
          NProgress.start();
          NProgress.set(0.1);
          axios
            .delete("projects/" + id)
            .then(() => {
              this.$swal(
                this.$t("Delete_Deleted"),
                this.$t("Deleted_in_successfully"),
                "success"
              );
              Fire.$emit("event_delete_projects");
            })
            .catch(() => {
              // Complete the animation of theprogress bar.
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

  },

  //----------------------------- Created function-------------------
  created: function() {
    this.Get_Projects(1);

    Fire.$on("event_delete_projects", () => {
      setTimeout(() => {
        // Complete the animation of theprogress bar.
        NProgress.done();
        this.Get_Projects(this.serverParams.page);
      }, 500);
    });
  }
};
</script>
