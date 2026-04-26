<template>
  <div class="main-content import-products">
    <!-- Hero -->
    <div class="import-hero shadow-sm mb-4">
      <div class="import-hero-bg"></div>
      <div class="import-hero-body d-flex align-items-center justify-content-between flex-wrap">
        <div class="d-flex align-items-center">
          <div class="import-hero-icon mr-3"><i class="i-Upload"></i></div>
          <div>
            <h3 class="mb-1">Opening Stock Import</h3>
            <div class="text-muted small">Add initial quantities from an Excel file.</div>
          </div>
        </div>
        <router-link :to="{ name: 'index_products' }" class="btn btn-outline-secondary btn-sm mt-3 mt-sm-0">
          <i class="i-Left"></i> Back to list
        </router-link>
      </div>
    </div>

    <b-card class="shadow-sm">
      <!-- Type selector -->
      <div class="d-flex justify-content-center mb-3">
        <b-button-group size="sm" class="import-seg">
          <!-- Single is ALWAYS outline-primary (as requested) -->
          <b-button :variant="importType==='single' ? 'primary' : 'outline-primary'" @click="switchType('single')">
            <i class="i-Shop mr-1"></i>Single Products
          </b-button>
          <!-- Variant toggles to solid when active -->
          <b-button :variant="importType==='variant' ? 'primary' : 'outline-primary'" @click="switchType('variant')">
            <i class="i-Library mr-1"></i>Variant Products
          </b-button>
        </b-button-group>
      </div>

      <b-row>
        <!-- Left column: Warehouse + Dropzone + Examples + Errors + Actions -->
        <b-col md="7" class="mb-4">
          <!-- Warehouse selector -->
          <b-card class="mb-3">
            <label class="font-weight-600 mb-1">Warehouse <span class="text-danger">*</span></label>
            <v-select
              :reduce="function (opt) { return opt.value }"
              :options="warehouseOptions"
              :placeholder="'Choose a warehouse...'"
              v-model="warehouse_id"
              :class="{'is-invalid': warehouseTouched && !warehouse_id}"
            />
            <small class="text-muted d-block mt-1">Stock will be added to this warehouse.</small>
            <div v-if="warehouseTouched && !warehouse_id" class="invalid-feedback d-block">Please choose a warehouse.</div>
          </b-card>

          <!-- Dropzone -->
          <div
            class="import-dropzone"
            :class="{ 'is-dragover': isDragOver, 'has-file': !!file }"
            @dragover.prevent="onDragOver"
            @dragleave.prevent="onDragLeave"
            @drop.prevent="onDrop"
            @click="browse"
          >
            <input ref="file" type="file" class="d-none" @change="onFileSelected" :accept="accept" />
            <div class="dz-inner text-center">
              <div class="import-dz-icon mb-2"><i class="i-Download-Window"></i></div>
              <h5 class="mb-2">Click or drop your Excel file here</h5>
              <div class="text-muted small">
                Allowed formats: XLSX, XLS · Max size: 20MB
              </div>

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

            <!-- Single example -->
            <div v-if="importType==='single'">
              <p class="small text-muted mb-2">
                One row per product. Columns in <span class="badge badge-success-soft">green</span> are required.
              </p>
              <div class="table-responsive">
                <table class="table table-sm table-bordered import-example-table">
                  <thead class="thead-light">
                    <tr>
                      <th class="req">product_code</th>
                      <th class="req">qty</th>
                    </tr>
                  </thead>
                  <tbody>
                    <tr>
                      <td>TSHIRT-BLUE</td>
                      <td>10</td>
                    </tr>
                    <tr>
                      <td>MUG-COF-01</td>
                      <td>25</td>
                    </tr>
                  </tbody>
                </table>
              </div>
              <ul class="import-mini-notes mt-2">
                <li><strong>product_code</strong> :must already exist.</li>
                <li><strong>qty</strong> : Quantity to added to current stock.</li>
              </ul>
            </div>

            <!-- Variants example -->
            <div v-else>
              <p class="small text-muted mb-2">
                One row per variant. Columns in <span class="badge badge-success-soft">green</span> are required.
              </p>
              <div class="table-responsive">
                <table class="table table-sm table-bordered import-example-table">
                  <thead class="thead-light">
                    <tr>
                      <th class="req">product_code</th>
                      <th class="req">variant_code</th>
                      <th class="req">qty</th>
                    </tr>
                  </thead>
                  <tbody>
                    <tr>
                      <td>TSHIRT-100</td>
                      <td>TSHIRT-100-S</td>
                      <td>5</td>
                    </tr>
                    <tr>
                      <td>TSHIRT-100</td>
                      <td>TSHIRT-100-M</td>
                      <td>8</td>
                    </tr>
                    <tr>
                      <td>TSHIRT-100</td>
                      <td>TSHIRT-100-L</td>
                      <td>7</td>
                    </tr>
                  </tbody>
                </table>
              </div>
              <ul class="import-mini-notes mt-2">
                <li><strong>product_code</strong> and <strong>variant_code</strong>  : must exist, and must match.</li>
                <li><strong>qty</strong>  : Quantity to added to the variant’s stock.</li>
              </ul>
            </div>

            <div class="mt-2">
              <a :href="exampleHref" class="btn btn-outline-info btn-sm" target="_blank" rel="noopener">
                <i class="i-File-Excel mr-1"></i>Download example
              </a>
            </div>
          </b-card>

          <!-- Errors panel -->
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

          <!-- Warnings panel -->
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

            <b-button
              variant="outline-secondary"
              size="sm"
              class="mb-2"
              :disabled="(!file && !warehouse_id) || uploading"
              @click="resetAll"
            >
              <i class="i-Power-2 mr-1"></i>Reset
            </b-button>
          </div>
        </b-col>

        <!-- Right column: Guide -->
        <b-col md="5" class="mb-4">
          <b-card class="mb-3">
            <h6 class="mb-2">Required & optional columns</h6>

            <!-- Singles -->
            <div v-if="importType==='single'">
              <div class="import-chip-grid">
                <span class="import-chip chip-req">product_code</span>
                <span class="import-chip chip-req">qty</span>
              </div>
              <ul class="import-mini-notes mt-3">
                <li><strong>product_code</strong> — Must exist in Products.</li>
                <li><strong>qty</strong> — Positive number.</li>
              </ul>
            </div>

            <!-- Variants -->
            <div v-else>
              <div class="import-chip-grid">
                <span class="import-chip chip-req">product_code</span>
                <span class="import-chip chip-req">variant_code</span>
                <span class="import-chip chip-req">qty</span>
              </div>
              <ul class="import-mini-notes mt-3">
                <li><strong>product_code</strong> — Must exist in Products.</li>
                <li><strong>variant_code</strong> — Must exist in Product Variants and belong to the product.</li>
                <li><strong>qty</strong> — Positive number.</li>
              </ul>
            </div>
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
// axios assumed globally available

export default {
  name: 'OpeningStockImportPage',
  data: function () {
    return {
      // endpoints
      metaEndpoint: 'opening-stock/import/meta',
      singleEndpoint: 'opening-stock/import/single',
      variantEndpoint: 'opening-stock/import/variants',

      // selection
      importType: 'single',     // single is default (and stays outline-primary)
      warehouse_id: '',
      warehouseTouched: false,
      warehouses: [],

      // file state
      file: null,
      fileName: '',
      fileSize: 0,

      // ui state
      uploading: false,
      progress: 0,

      // multi-error support
      errorMessages: [],
      warningMessages: [],

      // dnd
      isDragOver: false,

      // limits
      maxSize: 20 * 1024 * 1024, // 20MB
      accept: 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet,application/vnd.ms-excel,.xlsx,.xls'
    };
  },
  computed: {
    warehouseOptions: function () {
      var out = [];
      for (var i = 0; i < this.warehouses.length; i++) {
        var w = this.warehouses[i];
        out.push({ label: w.name, value: w.id });
      }
      return out;
    },
    canSubmit: function () {
      return !!this.file && !!this.warehouse_id && this.errorMessages.length === 0;
    },
    prettySize: function () {
      return this.formatBytes(this.fileSize);
    },
    exampleHref: function () {
      return this.importType === 'single'
        ? '/import/exemples/opening_stock_single.xlsx'
        : '/import/exemples/opening_stock_variants.xlsx';
    }
  },
  methods: {
    toast: function (msg, title, variant) {
      if (this.$root && this.$root.$bvToast) {
        this.$root.$bvToast.toast(msg, { title: title, variant: variant, solid: true });
      }
    },
    switchType: function (type) {
      this.importType = type;
      this.clearErrors();
    },
    // DnD + browse
    onDragOver: function () { this.isDragOver = true; },
    onDragLeave: function () { this.isDragOver = false; },
    onDrop: function (e) {
      this.isDragOver = false;
      var files = e && e.dataTransfer && e.dataTransfer.files;
      var f = files && files[0] ? files[0] : null;
      if (f) this.loadFile(f);
    },
    browse: function () {
      if (this.uploading) return;
      if (this.$refs && this.$refs.file) this.$refs.file.click();
    },
    onFileSelected: function (e) {
      var files = e && e.target && e.target.files;
      var f = files && files[0] ? files[0] : null;
      if (!f) return;
      this.loadFile(f);
    },

    // File load + checks
    loadFile: function (f) {
      this.clearErrors();
      var msgs = [];
      if (f.size > this.maxSize) msgs.push('File is too large. Please upload a file under the 20MB limit.');
      var name = f.name || '';
      var ext = name.split('.').pop().toLowerCase();
      if (['xlsx','xls'].indexOf(ext) === -1) msgs.push('Unsupported file type. Please upload an .xlsx or .xls file.');
      if (msgs.length) { this.errorMessages = msgs; this.clearFile(false); return; }
      this.file = f; this.fileName = f.name; this.fileSize = f.size;
    },
    clearFile: function (resetInput) {
      if (typeof resetInput === 'undefined') resetInput = true;
      this.file = null; this.fileName = ''; this.fileSize = 0;
      if (resetInput && this.$refs && this.$refs.file) this.$refs.file.value = '';
    },
    resetAll: function () {
      this.clearFile(true);
      this.warehouse_id = '';
      this.warehouseTouched = false;
      this.clearErrors();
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

    // Error collectors (works with object OR array)
    flattenLaravelErrorsObject: function (errorsObj) {
      var out = [];
      if (!errorsObj || typeof errorsObj !== 'object') return out;
      for (var k in errorsObj) {
        if (!errorsObj.hasOwnProperty(k)) continue;
        var v = errorsObj[k];
        if (Array.isArray(v)) {
          for (var i = 0; i < v.length; i++) if (v[i]) out.push(String(v[i]));
        } else if (v) out.push(String(v));
      }
      return out;
    },
    collectErrorsFromResponse: function (data) {
      var out = [];
      if (!data || typeof data !== 'object') return out;

      // message
      if (data.message && typeof data.message === 'string') out.push(data.message);

      // errors as array of strings
      if (Array.isArray(data.errors)) {
        for (var i = 0; i < data.errors.length; i++) {
          if (data.errors[i]) out.push(String(data.errors[i]));
        }
      }
      // errors as object {field: [..]}
      else if (data.errors && typeof data.errors === 'object') {
        out = out.concat(this.flattenLaravelErrorsObject(data.errors));
      }

      // details (sometimes)
      if (Array.isArray(data.details)) {
        for (var j = 0; j < data.details.length; j++) {
          if (data.details[j]) out.push(String(data.details[j]));
        }
      } else if (data.details && typeof data.details === 'string') {
        out.push(data.details);
      }

      // error
      if (data.error && typeof data.error === 'string') out.push(data.error);

      // unique
      var seen = {};
      var unique = [];
      for (var u = 0; u < out.length; u++) {
        if (!seen[out[u]]) { seen[out[u]] = true; unique.push(out[u]); }
      }
      return unique;
    },
    collectErrorsFromAxios: function (err) {
      // Prefer 422
      if (err && err.response && err.response.status === 422) {
        var payload = err.response.data || {};
        var list = [];

        if (Array.isArray(payload.errors)) {
          list = list.concat(payload.errors);
        } else if (payload.errors && typeof payload.errors === 'object') {
          list = list.concat(this.flattenLaravelErrorsObject(payload.errors));
        }
        if (payload.message) list.push(String(payload.message));

        return list.length ? list : ['Validation failed. Please check your file and try again.'];
      }

      // Generic
      var payload2 = err && err.response ? err.response.data : null;
      var list2 = this.collectErrorsFromResponse(payload2);
      if (list2.length) return list2;

      if (err && err.message) return [String(err.message)];
      return ['Something went wrong while uploading. Please try again.'];
    },

    // Submit
    async submit () {
      this.warehouseTouched = true;
      if (!this.warehouse_id) {
        this.errorMessages = ['Please choose a warehouse.'];
        return;
      }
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
        fd.append('warehouse_id', this.warehouse_id);
        fd.append('products', this.file);

        var endpoint = this.importType === 'single' ? this.singleEndpoint : this.variantEndpoint;
        var self = this;

        var response = await axios.post(endpoint, fd, {
          headers: { 'Content-Type': 'multipart/form-data' },
          onUploadProgress: function (pe) {
            if (pe && pe.total) self.progress = Math.round((pe.loaded * 100) / pe.total);
          }
        });

        var data = response && response.data ? response.data : null;
        var ok = data && (data.status === true || data.success === true);

        if (!ok) {
          var msgs = this.collectErrorsFromResponse(data);
          this.errorMessages = msgs.length ? msgs : ['Import failed. Please review your file and try again.'];
          this.toast('Check the error list and fix your file.', 'Import failed', 'danger');
          return;
        }

        this.toast('Opening stock imported successfully.', 'Success', 'success');
        this.$router.push({ name: 'index_products' });
      } catch (err) {
        this.errorMessages = this.collectErrorsFromAxios(err);
        this.toast('Check the error list and fix your file.', 'Import failed', 'danger');
      } finally {
        NProgress.done();
        this.uploading = false;
        this.progress = 0;
      }
    },

    // Load warehouses
    async loadWarehouses () {
      try {
        var { data } = await axios.get(this.metaEndpoint);
        this.warehouses = data && data.warehouses ? data.warehouses : [];
      } catch (e) {
        this.warehouses = [];
      }
    }
  },
  created: function () {
    this.loadWarehouses();
  }
};
</script>
