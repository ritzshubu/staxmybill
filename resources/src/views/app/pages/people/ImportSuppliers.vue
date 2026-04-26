<template>
  <div class="main-content import-suppliers">
    <!-- Hero -->
    <div class="import-hero shadow-sm mb-4">
      <div class="import-hero-bg"></div>
      <div class="import-hero-body d-flex align-items-center justify-content-between flex-wrap">
        <div class="d-flex align-items-center">
          <div class="import-hero-icon mr-3"><i class="i-Upload"></i></div>
          <div>
            <h3 class="mb-1">Import Suppliers</h3>
            <div class="text-muted small">Bulk add suppliers from an Excel file.</div>
          </div>
        </div>
        <router-link :to="{ name: 'Suppliers' }" class="btn btn-outline-secondary btn-sm mt-3 mt-sm-0">
          <i class="i-Left"></i> Back to list
        </router-link>
      </div>
    </div>

    <b-card class="shadow-sm">
      <b-row>
        <!-- Upload -->
        <b-col md="7" class="mb-4">
          <div
            class="import-dropzone"
            :class="{ 'is-dragover': isDragOver, 'has-file': !!file }"
            @dragover.prevent="onDragOver"
            @dragleave.prevent="onDragLeave"
            @drop.prevent="onDrop"
            @click="browse"
          >
            <input ref="file" type="file" class="d-none" @change="onFileSelected"
                   :accept="accept" />
            <div class="dz-inner text-center">
              <div class="import-dz-icon mb-2"><i class="i-Download-Window"></i></div>
              <h5 class="mb-2">Click or drop your Excel file here</h5>
              <div class="text-muted small">Allowed formats: XLSX, XLS · Max size: 20MB</div>

              <!-- Selected file pill -->
              <div v-if="file" class="import-file-pill mt-3 d-inline-flex align-items-center">
                <div class="import-file-dot mr-2"></div>
                <div class="file-meta mr-3">
                  <div class="import-file-name">{{ fileName }}</div>
                  <div class="file-size text-muted small">{{ prettySize }}</div>
                </div>
                <b-button size="sm" variant="outline-danger" @click.stop="clearFile">Remove</b-button>
              </div>
            </div>
          </div>

          <!-- Example format -->
          <b-card class="mt-3">
            <div class="d-flex align-items-center mb-2">
              <i class="i-Information mr-2 text-primary"></i>
              <h6 class="mb-0">Example format</h6>
            </div>

            <p class="small text-muted mb-2">
              One row per supplier. Columns in <span class="badge badge-success-soft">green</span> are required.
            </p>

            <div class="table-responsive">
              <table class="table table-sm table-bordered import-example-table">
                <thead class="thead-light">
                  <tr>
                    <th class="req">name</th>
                    <th class="req">code (integer)</th>
                    <th>email</th>
                    <th>phone</th>
                    <th>tax_number</th>
                    <th>country</th>
                    <th>city</th>
                    <th>Address</th>
                  </tr>
                </thead>
                <tbody>
                  <tr>
                    <td>ACME Supplies</td>
                    <td>2001</td>
                    <td>contact@acmesupplies.com</td>
                    <td>+1 555 0100</td>
                    <td>VAT-4455</td>
                    <td>USA</td>
                    <td>New York</td>
                    <td>5th Ave</td>
                  </tr>
                  <tr>
                    <td>Global Vendor</td>
                    <td>2002</td>
                    <td></td>
                    <td>+44 20 7946 0000</td>
                    <td></td>
                    <td>UK</td>
                    <td>London</td>
                    <td>221B Baker Street</td>
                  </tr>
                </tbody>
              </table>
            </div>

            <ul class="import-mini-notes mt-2">
              <li><strong>code</strong> must be an integer and unique (DB column is INT).</li>
              <li><strong>name</strong> is required.</li>
              <li><strong>Address</strong> is the address field expected by the backend.</li>
            </ul>
          </b-card>

          <!-- Error panel -->
          <b-alert v-if="errorMessages.length" show variant="danger" class="mt-3">
            <div class="d-flex align-items-start">
              <i class="i-Close-Window mr-2 mt-1"></i>
              <div>
                <div class="font-weight-bold mb-1">Import failed. Fix the issues below:</div>
                <ul class="mb-0 pl-3">
                  <li v-for="(err, idx) in errorMessages" :key="'err-'+idx">{{ err }}</li>
                </ul>
              </div>
            </div>
          </b-alert>

          <!-- Optional warnings -->
          <b-alert v-if="warningMessages.length" show variant="warning" class="mt-3">
            <div class="d-flex align-items-start">
              <i class="i-Information mr-2 mt-1"></i>
              <div>
                <div class="font-weight-bold mb-1">Warnings</div>
                <ul class="mb-0 pl-3">
                  <li v-for="(w, idx) in warningMessages" :key="'warn-'+idx">{{ w }}</li>
                </ul>
              </div>
            </div>
          </b-alert>

          <!-- Progress -->
          <div v-if="uploading" class="mt-3">
            <div class="d-flex justify-content-between mb-1">
              <small class="text-muted">Uploading</small>
              <small>{{ progress }}%</small>
            </div>
            <b-progress :value="progress" height="8px"></b-progress>
          </div>

          <!-- Actions -->
          <div class="d-flex flex-wrap align-items-center mt-3">
            <b-button
              variant="primary"
              size="sm"
              class="mr-2 mb-2"
              :disabled="!canSubmit || uploading"
              @click="submit"
            >
              <span v-if="!uploading"><i class="i-Upload mr-1"></i>Import now</span>
              <span v-else class="d-inline-flex align-items-center">
                <span class="spinner sm spinner-white mr-2"></span>Processing…
              </span>
            </b-button>

            <a :href="exampleHref" class="btn btn-outline-info btn-sm mr-2 mb-2" target="_blank" rel="noopener">
              <i class="i-File-Excel mr-1"></i>Download example
            </a>

            <b-button
              variant="outline-secondary"
              size="sm"
              class="mb-2"
              :disabled="!file || uploading"
              @click="clearFile"
            >
              <i class="i-Power-2 mr-1"></i>Reset
            </b-button>
          </div>
        </b-col>

        <!-- Guide -->
        <b-col md="5" class="mb-4">
          <b-card class="mb-3">
            <h6 class="mb-2">Required & optional columns</h6>
            <div class="import-chip-grid">
              <span v-for="c in columnsGuide" :key="c.key" class="import-chip" :class="c.required ? 'chip-req' : 'chip-opt'">
                {{ c.label }}
              </span>
            </div>
            <ul class="import-mini-notes mt-3">
              <li><strong>code</strong> — Integer only.</li>
              <li><strong>email</strong> — Must be valid if provided.</li>
              <li><strong>phone</strong> — Prefer including country code.</li>
            </ul>
          </b-card>

          <b-alert show variant="light" class="border">
            <div class="d-flex">
              <div class="import-tip-badge mr-2"><i class="i-Information"></i></div>
              <div>
                <strong>Heads up</strong>
                <div class="small text-muted">Large files may take longer to process.</div>
              </div>
            </div>
          </b-alert>
        </b-col>
      </b-row>
    </b-card>
  </div>
</template>

<script>
import NProgress from 'nprogress';
// axios assumed global

export default {
  name: 'ImportSuppliersPage',
  data: function () {
    return {
      endpoint: 'suppliers/import',

      // file state
      file: null,
      fileName: '',
      fileSize: 0,

      // ui state
      uploading: false,
      progress: 0,

      // messages
      errorMessages: [],
      warningMessages: [],

      // dnd
      isDragOver: false,

      // limits
      maxSize: 20 * 1024 * 1024, // 20MB
      accept: 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet,application/vnd.ms-excel,.xlsx,.xls',

      // guide chips
      columnsGuide: [
        { key: 'name',       label: 'name',           required: true  },
        { key: 'code',       label: 'code (integer)', required: true  },
        { key: 'email',      label: 'email',          required: false },
        { key: 'phone',      label: 'phone',          required: false },
        { key: 'tax_number', label: 'tax_number',     required: false },
        { key: 'country',    label: 'country',        required: false },
        { key: 'city',       label: 'city',           required: false },
        { key: 'adresse',    label: 'adresse',        required: false }
      ]
    };
  },
  computed: {
    canSubmit: function () {
      return !!this.file && this.errorMessages.length === 0;
    },
    prettySize: function () {
      return this.formatBytes(this.fileSize);
    },
    exampleHref: function () {
      return '/import/exemples/suppliers.xlsx';
    }
  },
  methods: {
    // UI helpers
    toast: function (msg, title, variant) {
      if (this.$root && this.$root.$bvToast) {
        this.$root.$bvToast.toast(msg, { title: title, variant: variant, solid: true });
      }
    },

    // DnD + browse
    onDragOver: function () { this.isDragOver = true; },
    onDragLeave: function () { this.isDragOver = false; },
    onDrop: function (e) {
      this.isDragOver = false;
      var f = (e && e.dataTransfer && e.dataTransfer.files && e.dataTransfer.files[0]) ? e.dataTransfer.files[0] : null;
      if (f) this.loadFile(f);
    },
    browse: function () {
      if (this.uploading) return;
      if (this.$refs && this.$refs.file) this.$refs.file.click();
    },
    onFileSelected: function (e) {
      var f = (e && e.target && e.target.files && e.target.files[0]) ? e.target.files[0] : null;
      if (f) this.loadFile(f);
    },

    // File load + checks
    loadFile: function (f) {
      this.clearErrors();
      var msgs = [];
      if (f.size > this.maxSize) msgs.push('File is too large. Please upload a file under the 20MB limit.');
      var name = f.name || '';
      var ext = name.split('.').pop().toLowerCase();
      if (['xlsx','xls'].indexOf(ext) === -1) msgs.push('Unsupported file type. Please upload an .xlsx or .xls file.');
      if (msgs.length) {
        this.errorMessages = msgs;
        this.clearFile(false);
        return;
      }
      this.file = f;
      this.fileName = f.name;
      this.fileSize = f.size;
    },
    clearFile: function (resetInput) {
      if (typeof resetInput === 'undefined') resetInput = true;
      this.file = null; this.fileName = ''; this.fileSize = 0;
      if (resetInput && this.$refs && this.$refs.file) this.$refs.file.value = '';
    },
    clearErrors: function () {
      this.errorMessages = [];
      this.warningMessages = [];
    },
    formatBytes: function (bytes) {
      if (!bytes || bytes <= 0) return '0 B';
      var k = 1024; var sizes = ['B','KB','MB','GB','TB'];
      var i = Math.floor(Math.log(bytes) / Math.log(k));
      var v = (bytes / Math.pow(k, i)).toFixed(2);
      return v + ' ' + sizes[i];
    },

    // errors: return ONLY errors[] if present
    onlyErrorsArray: function (data) {
      if (!data || !data.errors) return [];
      var e = data.errors;
      var out = [];
      if (Array.isArray(e)) {
        for (var i = 0; i < e.length; i++) if (e[i]) out.push(String(e[i]));
      } else if (typeof e === 'object') {
        for (var k in e) {
          if (!Object.prototype.hasOwnProperty.call(e, k)) continue;
          var v = e[k];
          if (Array.isArray(v)) {
            for (var j = 0; j < v.length; j++) if (v[j]) out.push(String(v[j]));
          } else if (v) out.push(String(v));
        }
      } else if (typeof e === 'string') {
        out.push(e);
      }
      var seen = {};
      var filtered = [];
      for (var x = 0; x < out.length; x++) {
        var s = String(out[x]).trim();
        if (s && !seen[s]) { seen[s] = true; filtered.push(s); }
      }
      return filtered;
    },

    // Submit (async/await; accept 422 in then)
    async submit () {
      if (!this.file) {
        this.errorMessages = ['Please choose a file to import.'];
        return;
      }

      this.clearErrors();
      this.uploading = true;
      this.progress = 0;
      NProgress.start(); NProgress.set(0.2);

      try {
        var fd = new FormData();
        fd.append('suppliers', this.file);

        var resp = await axios.post(this.endpoint, fd, {
          headers: {
            'Content-Type': 'multipart/form-data',
            'Accept': 'application/json'
          },
          onUploadProgress: (pe) => {
            if (pe && pe.total) this.progress = Math.round((pe.loaded * 100) / pe.total);
          },
          validateStatus: function () { return true; } // handle 422 here
        });

        var data = resp && resp.data ? resp.data : {};
        var http = resp && resp.status ? resp.status : 0;

        if (http === 422 || data.status === false) {
          var errs = this.onlyErrorsArray(data);
          if (!errs.length && data && typeof data.message === 'string' &&
              data.message.trim().toLowerCase() !== 'validation failed') {
            errs = [data.message];
          }
          if (!errs.length) {
            errs = ['Please fix the highlighted errors in your file and try again.'];
          }
          this.errorMessages = errs;
          this.toast('Check the error list and fix your file.', 'Import failed', 'danger');
          return;
        }

        // success
        if (Array.isArray(data.warnings) && data.warnings.length) {
          this.warningMessages = data.warnings;
        }
        var count = data.imported || 0;
        this.toast(count + ' suppliers imported successfully.', 'Success', 'success');
        this.$router.push({ name: 'Suppliers' });
      } catch (e) {
        var msg = (e && e.message) ? String(e.message) : 'Network error. Please try again.';
        this.errorMessages = [msg];
        this.toast('Upload failed due to a network error.', 'Error', 'danger');
      } finally {
        NProgress.done();
        this.uploading = false;
        this.progress = 0;
      }
    }
  }
};
</script>
