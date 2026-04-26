<template>
  <div class="main-content">
    <breadcumb :page="$t('Create_Contract') || 'Create Contract'" :folder="$t('Contracts') || 'Contracts'"/>
    <div v-if="isLoading" class="loading_page spinner spinner-primary mr-3"></div>

    <validation-observer ref="ref_create_contract" v-if="!isLoading">
      <b-form @submit.prevent="Submit_Contract">
        <b-row>
          <b-col lg="12" md="12" sm="12">
            <b-card>
              <b-row>
                <b-col lg="4" md="6" sm="12">
                  <validation-provider name="Customer" rules="required" v-slot="{ errors }">
                    <b-form-group :label="$t('Customer') + ' *'">
                      <v-select
                        v-model="contract.client_id"
                        :reduce="label => label.value"
                        :options="clients.map(c => ({ label: c.name, value: c.id }))"
                        :placeholder="$t('Choose_Customer')"
                        :class="{ 'is-invalid': errors[0] }"
                      />
                      <b-form-invalid-feedback>{{ errors[0] }}</b-form-invalid-feedback>
                    </b-form-group>
                  </validation-provider>
                </b-col>
                <b-col lg="4" md="6" sm="12">
                  <b-form-group :label="$t('Project') || 'Project'">
                    <v-select
                      v-model="contract.project_id"
                      :reduce="label => label.value"
                      :options="projects.map(p => ({ label: p.title, value: p.id }))"
                      :placeholder="$t('Choose_Project') || 'Optional'"
                      clearable
                    />
                  </b-form-group>
                </b-col>
                <b-col lg="4" md="6" sm="12">
                  <b-form-group label="Contract Number">
                    <b-form-input v-model="contract.contract_number" placeholder="Auto-generated if empty" />
                  </b-form-group>
                </b-col>

                <b-col lg="6" md="6" sm="12">
                  <validation-provider name="Subject" rules="required" v-slot="{ errors }">
                    <b-form-group :label="$t('Subject') + ' *'">
                      <b-form-input v-model="contract.subject" :state="errors[0] ? false : null" />
                      <b-form-invalid-feedback>{{ errors[0] }}</b-form-invalid-feedback>
                    </b-form-group>
                  </validation-provider>
                </b-col>
                <b-col lg="3" md="6" sm="12">
                  <validation-provider name="Value" rules="required" v-slot="{ errors }">
                    <b-form-group label="Value (USD) *">
                      <b-form-input v-model.number="contract.value" type="number" step="0.01" min="0" :state="errors[0] ? false : null" />
                      <b-form-invalid-feedback>{{ errors[0] }}</b-form-invalid-feedback>
                    </b-form-group>
                  </validation-provider>
                </b-col>
                <b-col lg="3" md="6" sm="12">
                  <b-form-group :label="$t('Type') || 'Type'">
                    <v-select
                      v-model="contract.type"
                      :reduce="label => label.value"
                      :options="typeOptions"
                      placeholder="Select type"
                      clearable
                    />
                  </b-form-group>
                </b-col>

                <b-col lg="4" md="6" sm="12">
                  <validation-provider name="Start date" rules="required" v-slot="{ errors }">
                    <b-form-group :label="$t('start_date') + ' *'">
                      <b-form-input v-model="contract.start_date" type="date" :state="errors[0] ? false : null" />
                      <b-form-invalid-feedback>{{ errors[0] }}</b-form-invalid-feedback>
                    </b-form-group>
                  </validation-provider>
                </b-col>
                <b-col lg="4" md="6" sm="12">
                  <validation-provider name="End date" rules="required" v-slot="{ errors }">
                    <b-form-group :label="$t('Finish_Date') + ' *'">
                      <b-form-input v-model="contract.end_date" type="date" :state="errors[0] ? false : null" />
                      <b-form-invalid-feedback>{{ errors[0] }}</b-form-invalid-feedback>
                    </b-form-group>
                  </validation-provider>
                </b-col>
                <b-col lg="4" md="6" sm="12">
                  <validation-provider name="Status" rules="required" v-slot="{ errors }">
                    <b-form-group :label="$t('Status') + ' *'">
                      <v-select
                        v-model="contract.status"
                        :reduce="label => label.value"
                        :options="statusOptions"
                        :state="errors[0] ? false : null"
                      />
                      <b-form-invalid-feedback>{{ errors[0] }}</b-form-invalid-feedback>
                    </b-form-group>
                  </validation-provider>
                </b-col>

                <b-col lg="12" md="12" sm="12">
                  <b-form-group :label="$t('Details') || 'Description'">
                    <b-form-textarea v-model="contract.description" rows="4" />
                  </b-form-group>
                </b-col>
                <b-col lg="12">
                  <b-form-group>
                    <b-form-checkbox v-model="contract.hide_from_customer">Hide from customer</b-form-checkbox>
                  </b-form-group>
                </b-col>
                <b-col md="12">
                  <b-button variant="primary" type="submit" :disabled="SubmitProcessing">
                    <i class="i-Yes me-2"></i> {{ $t('submit') }}
                  </b-button>
                  <div v-if="SubmitProcessing" class="spinner sm spinner-primary mt-3"></div>
                </b-col>
              </b-row>
            </b-card>
          </b-col>
        </b-row>
      </b-form>
    </validation-observer>
  </div>
</template>

<script>
export default {
  metaInfo: { title: "Create Contract" },
  data() {
    return {
      isLoading: true,
      SubmitProcessing: false,
      contract: {
        client_id: null,
        project_id: null,
        contract_number: "",
        subject: "",
        value: 0,
        type: null,
        start_date: "",
        end_date: "",
        description: "",
        hide_from_customer: false,
        status: "draft",
      },
      clients: [],
      projects: [],
      typeOptions: [
        { label: "Service", value: "service" },
        { label: "Lease", value: "lease" },
        { label: "Sales", value: "sales" },
        { label: "NDA", value: "nda" },
        { label: "Other", value: "other" },
      ],
      statusOptions: [
        { label: "Draft", value: "draft" },
        { label: "Active", value: "active" },
        { label: "Expired", value: "expired" },
        { label: "Cancelled", value: "cancelled" },
      ],
    };
  },
  mounted() {
    axios.get("contracts/create").then(r => {
      this.clients = r.data.clients || [];
      this.projects = r.data.projects || [];
      this.contract.contract_number = r.data.next_contract_number || "";
      this.isLoading = false;
    }).catch(() => { this.isLoading = false; });
  },
  methods: {
    Submit_Contract() {
      this.$refs.ref_create_contract.validate().then(success => {
        if (!success) return;
        this.SubmitProcessing = true;
        const payload = { ...this.contract };
        if (!payload.contract_number) delete payload.contract_number;
        axios.post("contracts", payload).then(() => {
          this.$toast.success(this.$t("Created_in_successfully"));
          this.$router.push("/app/contracts/list");
        }).catch(() => this.$toast.error(this.$t("Something_went_wrong"))).finally(() => { this.SubmitProcessing = false; });
      });
    },
  },
};
</script>
