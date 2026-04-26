<template>
  <div>
    <validation-observer ref="form">
      <b-card class="settings-form-card shadow-sm mb-4">
        <template #header>
          <div class="d-flex align-items-center">
            <i class="i-Gear mr-2 text-primary"></i>
            <h5 class="mb-0 font-weight-bold">Connection Settings</h5>
          </div>
        </template>
        <b-form @submit.prevent="onSubmit">
          <b-row>
            <b-col lg="6" md="6" sm="12" class="mb-3">
              <validation-provider :name="$t('Store_URL')" :rules="{ required: true, regex: urlPattern }" v-slot="v">
                <b-form-group :label="$t('Store_URL') + ' *'" class="form-group-modern">
                  <div class="input-icon-wrapper">
                    <i class="i-Globe input-icon"></i>
                    <b-form-input 
                      v-model="form.store_url" 
                      :state="getState(v)" 
                      :placeholder="$t('Enter_Store_URL')"
                      class="form-control-modern"
                    />
                  </div>
                  <b-form-invalid-feedback>{{ v.errors[0] }}</b-form-invalid-feedback>
                </b-form-group>
              </validation-provider>
            </b-col>

            <b-col lg="6" md="6" sm="12" class="mb-3">
              <validation-provider :name="$t('Consumer_Key')" :rules="{ required: true }" v-slot="v">
                <b-form-group :label="$t('Consumer_Key') + ' *'" class="form-group-modern">
                  <div class="input-icon-wrapper">
                    <i class="i-Key input-icon"></i>
                    <b-form-input 
                      v-model="form.consumer_key" 
                      :state="getState(v)"
                      class="form-control-modern"
                    />
                  </div>
                  <b-form-invalid-feedback>{{ v.errors[0] }}</b-form-invalid-feedback>
                </b-form-group>
              </validation-provider>
            </b-col>

            <b-col lg="6" md="6" sm="12" class="mb-3">
              <validation-provider :name="$t('Consumer_Secret')" :rules="{ required: true }" v-slot="v">
                <b-form-group :label="$t('Consumer_Secret') + ' *'" class="form-group-modern">
                  <div class="input-icon-wrapper">
                    <i class="i-Lock input-icon"></i>
                    <b-form-input 
                      type="password" 
                      v-model="form.consumer_secret" 
                      :state="getState(v)"
                      class="form-control-modern"
                    />
                  </div>
                  <b-form-invalid-feedback>{{ v.errors[0] }}</b-form-invalid-feedback>
                </b-form-group>
              </validation-provider>
            </b-col>

            <b-col lg="6" md="6" sm="12" class="mb-3">
              <b-form-group :label="$t('WP_Username_Optional')" class="form-group-modern">
                <div class="input-icon-wrapper">
                  <i class="i-User input-icon"></i>
                  <b-form-input 
                    v-model="form.wp_username" 
                    :placeholder="$t('Enter_WP_Username')"
                    class="form-control-modern"
                  />
                </div>
                <small class="text-muted form-help-text">
                  <i class="i-Information mr-1"></i>
                  {{ $t('Used_for_media_upload_fallback') }}
                </small>
              </b-form-group>
            </b-col>

            <b-col lg="6" md="6" sm="12" class="mb-3">
              <b-form-group :label="$t('WP_Application_Password_Optional')" class="form-group-modern">
                <div class="input-icon-wrapper">
                  <i class="i-Password input-icon"></i>
                  <b-form-input 
                    type="password" 
                    v-model="form.wp_app_password" 
                    :placeholder="$t('Enter_WP_Application_Password')"
                    class="form-control-modern"
                  />
                </div>
                <small class="text-muted form-help-text">
                  <i class="i-Information mr-1"></i>
                  {{ $t('Create_from_WordPress_Profile') }}
                </small>
              </b-form-group>
            </b-col>

            <b-col lg="6" md="6" sm="12" class="mb-3">
              <b-form-group :label="$t('Connection_Status')" class="form-group-modern">
                <div class="connection-status-wrapper">
                  <b-badge :variant="connectionBadgeVariant" class="connection-status-badge px-3 py-2">
                    <i :class="connectionIcon" class="mr-2"></i>
                    {{ connectionBadgeText }}
                  </b-badge>
                  <span class="mini-spinner ml-3" v-if="connecting"></span>
                </div>
              </b-form-group>
            </b-col>

            <b-col lg="12" md="12" sm="12" class="mt-2">
              <div class="d-flex flex-wrap align-items-center">
                <b-button variant="primary" type="submit" class="btn-modern-primary mr-3 mb-2">
                  <i class="i-Yes mr-2"></i> {{ $t('Save') }}
                </b-button>

                <b-button 
                  variant="outline-success" 
                  class="btn-modern-outline mr-2 mb-2 d-inline-flex align-items-center" 
                  @click="testConnection" 
                  :disabled="connecting"
                >
                  <template v-if="!connecting">
                    <i class="i-Cloud-Check mr-2"></i> {{ $t('Test_Connection') }}
                  </template>
                  <template v-else>
                    <span class="mini-spinner mr-2"></span>
                    {{ $t('Testing') }}
                  </template>
                </b-button>
              </div>
            </b-col>

            <b-col lg="12" md="12" sm="12" class="mt-3" v-if="last_sync_at">
              <b-alert show variant="light" class="sync-alert-modern">
                <i class="i-Clock mr-2"></i>
                {{ $t('Last_Sync') }}: {{ lastSyncAtFromNow }}
              </b-alert>
            </b-col>
          </b-row>
        </b-form>
      </b-card>
    </validation-observer>

    <b-card class="guide-card shadow-sm">
      <template #header>
        <div class="d-flex align-items-center">
          <i class="i-Book mr-2 text-info"></i>
          <h5 class="mb-0 font-weight-bold">WooCommerce Sync Guide</h5>
        </div>
      </template>
      <b-card-text>
        <div class="guide-section mb-4">
          <h6 class="guide-title">
            <i class="i-Key mr-2 text-info"></i>
            Getting API keys
          </h6>
          <ul class="guide-list">
            <li><i class="i-Cursor-Select mr-2 text-primary"></i>In WooCommerce: WooCommerce → Settings → Advanced → REST API.</li>
            <li><i class="i-Add mr-2 text-primary"></i>Add key, choose Read/Write, then copy Consumer key and Consumer secret.</li>
            <li><i class="i-Globe mr-2 text-primary"></i>Store URL: your site URL with no trailing slash (e.g. <code>https://yoursite.com</code>).</li>
          </ul>
        </div>

        <div class="guide-section mb-4">
          <h6 class="guide-title">
            <i class="i-User mr-2 text-info"></i>
            WP Username and Application Password (optional)
          </h6>
          <p class="guide-intro mb-2">These fields are used only for product images. The WooCommerce API (Store URL + Consumer key/secret) handles sync for products, stock, categories, brands, customers, and orders; the WordPress REST API handles the Media Library (search and upload images).</p>
          <ul class="guide-list mb-2">
            <li><i class="i-Image mr-2 text-primary"></i>When syncing products or stock, Stocky can attach product images: it first searches the WordPress Media Library for an existing image by filename; if not found, it uploads the image via the WordPress API.</li>
            <li><i class="i-Key mr-2 text-primary"></i>Use a WordPress user that can manage media (e.g. Administrator). Create an Application Password in WordPress: Users → Profile (or your user) → Application Passwords — add a new one and paste it here.</li>
            <li><i class="i-Information mr-2 text-primary"></i>If you leave these blank, sync still works for all data (products, stock, categories, brands, customers, orders); only product image attachment (search/upload) is skipped.</li>
          </ul>
        </div>

        <div class="guide-section mb-4">
          <h6 class="guide-title">
            <i class="i-Gear mr-2 text-info"></i>
            How to enable
          </h6>
          <ul class="guide-list">
            <li><i class="i-Check mr-2 text-success"></i>Enter Store URL, Consumer key, and Consumer secret above, then click Save.</li>
            <li><i class="i-Cloud-Check mr-2 text-success"></i>Use Test Connection to verify credentials.</li>
            <li><i class="i-Clock mr-2 text-success"></i>Use manual sync from any tab when you need to sync.</li>
          </ul>
        </div>

        <div class="guide-section mb-4">
          <h6 class="guide-title">
            <i class="i-Cursor-Click mr-2 text-primary"></i>
            Manual sync (on demand)
          </h6>
          <ul class="guide-list">
            <li><i class="i-Arrows-Right-Left mr-2 text-primary"></i>Sync works in both directions: Stocky → WooCommerce and WooCommerce → Stocky.</li>
            <li><i class="i-Menu mr-2 text-primary"></i>Manual sync is available in all WooCommerce tabs (Products, Stock, etc.); use the sync actions in each tab to run sync on demand.</li>
          </ul>
        </div>

        <div class="guide-section">
          <h6 class="guide-title">
            <i class="i-Information mr-2 text-info"></i>
            Notes
          </h6>
          <ul class="guide-list mb-0">
            <li><i class="i-Warning-2 mr-2 text-warning"></i>Changing Store URL or API keys resets mappings (products, categories, brands, customers); items will sync again to the (new) store.</li>
            <li><i class="i-Warning-2 mr-2 text-warning"></i>Keep SKUs consistent between Stocky and WooCommerce to avoid duplicate products and to relink safely.</li>
          </ul>
        </div>
      </b-card-text>
    </b-card>
  </div>
</template>

<script>
import NProgress from 'nprogress';
import moment from 'moment';

export default {
  data() {
    return {
      connecting: false,
      connectionOk: null,
      last_sync_at: null,
      form: {
        store_url: '',
        consumer_key: '',
        consumer_secret: '',
        wp_username: '',
        wp_app_password: '',
      },
      
      urlPattern: /^https?:\/\//,
    };
  },
  computed: {
    lastSyncAtFromNow() {
      return this.last_sync_at ? moment(this.last_sync_at).fromNow() : null;
    },
    connectionBadgeVariant() {
      if (this.connectionOk === true) return 'success';
      if (this.connectionOk === false) return 'danger';
      return 'secondary';
    },
    connectionBadgeText() {
      if (this.connectionOk === true) return this.$t('Connected');
      if (this.connectionOk === false) return this.$t('Disconnected');
      return this.$t('Unknown');
    },
    connectionIcon() {
      if (this.connectionOk === true) return 'i-Check-Circle';
      if (this.connectionOk === false) return 'i-Close-Circle';
      return 'i-Question-Circle';
    },
  },
  methods: {
    getState(v) { return v.validated ? v.valid : null; },
    loadSettings() {
      return axios.get('woocommerce/settings').then(({ data }) => {
        if (data.settings) {
          this.form = Object.assign(this.form, data.settings);
          this.last_sync_at = data.settings.last_sync_at;
        }
      });
    },
    onSubmit() {
      this.$refs.form.validate().then(valid => {
        if (!valid) {
          this.toast('danger', this.$t('Please_fill_the_form_correctly'));
          return;
        }
        NProgress.start(); NProgress.set(0.1);
        axios.post('woocommerce/settings', this.form).then(() => {
          this.toast('success', this.$t('Successfully_Updated'));
          NProgress.done();
          this.$emit('updated');
          this.testConnection();
        }).catch(() => {
          this.toast('danger', this.$t('InvalidData'));
          NProgress.done();
        });
      });
    },
    testConnection() {
      this.connecting = true;
      axios.post('woocommerce/test-connection').then(({ data }) => {
        this.connectionOk = !!data.ok;
        this.$emit('connection', this.connectionOk);
        if (data.ok) this.toast('success', this.$t('Connection_successful'));
        else this.toast('danger', this.$t('Connection_failed'));
      }).catch(() => {
        this.connectionOk = false;
        this.$emit('connection', false);
        this.toast('danger', this.$t('Connection_failed'));
      }).finally(() => { this.connecting = false; });
    },
    toast(variant, msg) {
      this.$root.$bvToast.toast(msg, { title: this.$t('WooCommerce'), variant, solid: true });
    }
  },
  created() {
    this.loadSettings().then(() => this.testConnection()).finally(() => { this.$emit('ready'); });
  }
};
</script>
