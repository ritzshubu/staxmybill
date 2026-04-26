<template>
  <div class="main-content contracts-view-page">
    <breadcumb :page="$t('Contract') || 'Contract'" :folder="$t('Contracts') || 'Contracts'"/>
    <div v-if="isLoading" class="loading_page spinner spinner-primary mr-3"></div>

    <template v-else-if="contract">
      <!-- Summary panel -->
      <b-card class="summary-panel mb-4">
        <b-row>
          <b-col md="8">
            <h4 class="mb-3">{{ contract.contract_number }} — {{ contract.subject }}</h4>
            <b-row>
              <b-col sm="6" md="4"><strong>Customer:</strong> {{ contract.client_name }}</b-col>
              <b-col sm="6" md="4" v-if="contract.project_name"><strong>Project:</strong> {{ contract.project_name }}</b-col>
              <b-col sm="6" md="4"><strong>Value:</strong> ${{ Number(contract.value).toLocaleString('en-US', { minimumFractionDigits: 2 }) }}</b-col>
              <b-col sm="6" md="4"><strong>Type:</strong> {{ contract.type || '-' }}</b-col>
              <b-col sm="6" md="4"><strong>Start:</strong> {{ contract.start_date }}</b-col>
              <b-col sm="6" md="4"><strong>End:</strong> {{ contract.end_date }}</b-col>
              <b-col sm="6" md="4"><strong>Status:</strong> <span :class="['badge', 'status-' + contract.status]">{{ contract.status }}</span></b-col>
            </b-row>
            <!-- Signature info -->
            <div v-if="contract.signer_name || contract.signed_at || contract.signed_ip" class="signature-info mt-3 p-3 bg-light rounded">
              <strong>Signature:</strong>
              <span v-if="contract.signer_name"> {{ contract.signer_name }}</span>
              <span v-if="contract.signed_at"> — {{ formatDate(contract.signed_at) }}</span>
              <span v-if="contract.signed_ip"> — IP: {{ contract.signed_ip }}</span>
            </div>
          </b-col>
          <b-col md="4" class="text-right">
            <b-button variant="primary" @click="downloadPdf" class="mb-2">
              <i class="i-Download"></i> Download PDF
            </b-button>
            <br />
            <router-link :to="'/app/contracts/edit/' + contract.id" class="btn btn-outline-primary">Edit Contract</router-link>
          </b-col>
        </b-row>
      </b-card>

      <!-- Tabs -->
      <b-tabs v-model="tabIndex" content-class="mt-3">
        <b-tab title="Contract" active>
          <b-card>
            <p v-if="contract.description" class="mb-0 contract-text-pre-line">{{ contract.description }}</p>
            <p v-else class="text-muted">No description.</p>
            <p class="text-muted small mt-2">Hide from customer: {{ contract.hide_from_customer ? 'Yes' : 'No' }}</p>
          </b-card>
        </b-tab>

        <b-tab title="Attachments">
          <b-card>
            <b-form-group v-if="canEdit">
              <input type="file" ref="fileInput" class="contract-attachment-input-hidden" @change="uploadAttachment" />
              <b-button variant="outline-primary" size="sm" @click="$refs.fileInput.click()"><i class="i-Add"></i> Upload</b-button>
            </b-form-group>
            <b-list-group>
              <b-list-group-item v-for="a in contract.attachments" :key="a.id" class="d-flex justify-content-between align-items-center">
                <span>{{ a.file_name }}</span>
                <span>
                  <b-button size="sm" variant="outline-info" @click="downloadAttachment(a)">Download</b-button>
                  <b-button v-if="canEdit" size="sm" variant="outline-danger" class="ml-1" @click="deleteAttachment(a.id)">Delete</b-button>
                </span>
              </b-list-group-item>
              <b-list-group-item v-if="!contract.attachments || !contract.attachments.length" class="text-muted">No attachments.</b-list-group-item>
            </b-list-group>
          </b-card>
        </b-tab>

        <b-tab title="Comments">
          <b-card>
            <b-form-group v-if="canEdit || true">
              <b-form-textarea v-model="newComment" rows="2" placeholder="Add a comment..." />
              <b-button size="sm" variant="primary" class="mt-2" @click="addComment" :disabled="!newComment.trim()">Post</b-button>
            </b-form-group>
            <div v-for="c in contract.comments" :key="c.id" class="border-bottom pb-2 mb-2">
              <small class="text-muted">{{ c.user_name }} — {{ formatDate(c.created_at) }}</small>
              <p class="mb-0">{{ c.body }}</p>
              <b-button v-if="canEdit" size="sm" variant="link" class="text-danger p-0" @click="deleteComment(c.id)">Delete</b-button>
            </div>
            <p v-if="!contract.comments || !contract.comments.length" class="text-muted">No comments.</p>
          </b-card>
        </b-tab>

        <b-tab title="Renewal History">
          <b-card>
            <b-form-group v-if="canEdit">
              <b-row>
                <b-col md="4"><b-form-input v-model="renewalForm.renewal_date" type="date" placeholder="Renewal date" /></b-col>
                <b-col md="4"><b-form-input v-model="renewalForm.new_end_date" type="date" placeholder="New end date" /></b-col>
                <b-col md="4"><b-button size="sm" variant="primary" @click="addRenewal">Add renewal</b-button></b-col>
              </b-row>
              <b-form-input v-model="renewalForm.notes" class="mt-2" placeholder="Notes (optional)" />
            </b-form-group>
            <b-list-group>
              <b-list-group-item v-for="r in contract.renewals" :key="r.id">
                {{ r.renewal_date }} → End: {{ r.new_end_date }} <span v-if="r.notes">— {{ r.notes }}</span>
              </b-list-group-item>
              <b-list-group-item v-if="!contract.renewals || !contract.renewals.length" class="text-muted">No renewals.</b-list-group-item>
            </b-list-group>
          </b-card>
        </b-tab>

        <b-tab title="Tasks">
          <b-card>
            <b-form-group v-if="canEdit">
              <b-input-group>
                <b-form-input v-model="taskForm.title" placeholder="Task title" />
                <b-form-input v-model="taskForm.due_date" type="date" />
                <b-button variant="primary" @click="addTask">Add task</b-button>
              </b-input-group>
            </b-form-group>
            <b-table :items="contract.tasks" :fields="taskFields" small>
              <template #cell(status)="row">
                <b-badge :variant="row.value === 'completed' ? 'success' : 'secondary'">{{ row.value }}</b-badge>
              </template>
              <template #cell(actions)="row" v-if="canEdit">
                <b-button size="sm" variant="outline-danger" @click="deleteTask(row.item.id)">Delete</b-button>
              </template>
            </b-table>
            <p v-if="!contract.tasks || !contract.tasks.length" class="text-muted">No tasks.</p>
          </b-card>
        </b-tab>

        <b-tab title="Notes">
          <b-card>
            <b-form-group v-if="canEdit || true">
              <b-form-textarea v-model="newNote" rows="2" placeholder="Add a note..." />
              <b-button size="sm" variant="primary" class="mt-2" @click="addNote" :disabled="!newNote.trim()">Add note</b-button>
            </b-form-group>
            <div v-for="n in contract.notes" :key="n.id" class="border-bottom pb-2 mb-2">
              <small class="text-muted">{{ n.user_name }} — {{ formatDate(n.created_at) }}</small>
              <p class="mb-0 contract-text-pre-line">{{ n.content }}</p>
              <b-button v-if="canEdit" size="sm" variant="link" class="text-danger p-0" @click="deleteNote(n.id)">Delete</b-button>
            </div>
            <p v-if="!contract.notes || !contract.notes.length" class="text-muted">No notes.</p>
          </b-card>
        </b-tab>

        <b-tab title="Templates">
          <b-card>
            <p class="text-muted small">Use merge fields in templates: {contract_number}, {customer_name}, {start_date}, {end_date}, {contract_value}, etc.</p>
            <b-link @click="loadMergeFields">View available merge fields</b-link>
            <div v-if="mergeFields.length" class="mt-2 p-2 bg-light rounded">
              <div v-for="f in mergeFields" :key="f.key" class="small">{{ f.key }} — {{ f.label }}</div>
            </div>
            <div class="mt-3">
              <b-form-select v-model="selectedTemplateId" :options="templateOptions" class="mb-2" @change="loadTemplatePreview" />
              <div v-if="templatePreview" class="p-3 border rounded bg-white" v-html="templatePreview"></div>
            </div>
          </b-card>
        </b-tab>
      </b-tabs>
    </template>
  </div>
</template>

<script>
import { mapGetters } from "vuex";

export default {
  metaInfo: { title: "View Contract" },
  data() {
    return {
      contractId: this.$route.params.id,
      contract: null,
      isLoading: true,
      tabIndex: 0,
      newComment: "",
      newNote: "",
      renewalForm: { renewal_date: "", new_end_date: "", notes: "" },
      taskForm: { title: "", due_date: "" },
      taskFields: [{ key: "title", label: "Title" }, { key: "due_date", label: "Due" }, { key: "status", label: "Status" }, { key: "actions", label: "" }],
      mergeFields: [],
      templates: [],
      selectedTemplateId: null,
      templatePreview: "",
    };
  },
  computed: {
    ...mapGetters(["currentUserPermissions"]),
    canEdit() {
      return this.currentUserPermissions && this.currentUserPermissions.includes("contracts");
    },
    templateOptions() {
      const opts = [{ value: null, text: "Select a template" }];
      (this.templates || []).forEach(t => opts.push({ value: t.id, text: t.name }));
      return opts;
    },
  },
  mounted() {
    this.fetchContract();
    axios.get("contracts/merge-fields").then(r => { this.mergeFields = r.data.merge_fields || []; }).catch(() => {});
    axios.get("contracts-templates").then(r => { this.templates = r.data.templates || []; }).catch(() => {});
  },
  methods: {
    formatDate(val) {
      if (!val) return "";
      try {
        const d = new Date(val);
        return isNaN(d.getTime()) ? val : d.toLocaleString();
      } catch (e) { return val; }
    },
    fetchContract() {
      this.isLoading = true;
      axios.get("contracts/" + this.contractId).then(r => {
        this.contract = r.data.contract;
        this.isLoading = false;
      }).catch(() => { this.isLoading = false; });
    },
    downloadPdf() {
      axios.get(`contracts/${this.contractId}/pdf`, { responseType: "blob" }).then(r => {
        const url = window.URL.createObjectURL(r.data);
        const a = document.createElement("a");
        a.href = url;
        a.download = `Contract_${this.contract.contract_number || this.contractId}.pdf`;
        a.click();
        window.URL.revokeObjectURL(url);
      }).catch(() => this.$toast.error("Download failed"));
    },
    loadMergeFields() {
      if (this.mergeFields.length) return;
      axios.get("contracts/merge-fields").then(r => { this.mergeFields = r.data.merge_fields || []; });
    },
    loadTemplatePreview() {
      if (!this.selectedTemplateId) { this.templatePreview = ""; return; }
      axios.get(`contracts/${this.contractId}/templates/${this.selectedTemplateId}/render`).then(r => {
        this.templatePreview = r.data.content || "";
      }).catch(() => { this.templatePreview = "Error loading preview."; });
    },
    uploadAttachment() {
      const file = this.$refs.fileInput && this.$refs.fileInput.files[0];
      if (!file) return;
      const fd = new FormData();
      fd.append("file", file);
      axios.post(`contracts/${this.contractId}/attachments`, fd, { headers: { "Content-Type": "multipart/form-data" } }).then(() => {
        this.$toast.success("Uploaded");
        this.fetchContract();
      }).catch(() => this.$toast.error("Upload failed"));
    },
    downloadAttachment(a) {
      axios.get(`contracts/${this.contractId}/attachments/${a.id}/download`, { responseType: "blob" }).then(r => {
        const url = window.URL.createObjectURL(r.data);
        const link = document.createElement("a");
        link.href = url;
        link.download = a.file_name;
        link.click();
        window.URL.revokeObjectURL(url);
      }).catch(() => this.$toast.error("Download failed"));
    },
    deleteAttachment(id) {
      if (!confirm("Delete this attachment?")) return;
      axios.delete(`contracts/${this.contractId}/attachments/${id}`).then(() => { this.fetchContract(); });
    },
    addComment() {
      if (!this.newComment.trim()) return;
      axios.post(`contracts/${this.contractId}/comments`, { body: this.newComment }).then(() => {
        this.newComment = "";
        this.fetchContract();
      });
    },
    deleteComment(id) {
      axios.delete(`contracts/${this.contractId}/comments/${id}`).then(() => this.fetchContract());
    },
    addRenewal() {
      if (!this.renewalForm.renewal_date || !this.renewalForm.new_end_date) return;
      axios.post(`contracts/${this.contractId}/renewals`, this.renewalForm).then(() => {
        this.renewalForm = { renewal_date: "", new_end_date: "", notes: "" };
        this.fetchContract();
      });
    },
    addTask() {
      if (!this.taskForm.title.trim()) return;
      axios.post(`contracts/${this.contractId}/tasks`, this.taskForm).then(() => {
        this.taskForm = { title: "", due_date: "" };
        this.fetchContract();
      });
    },
    deleteTask(id) {
      axios.delete(`contracts/${this.contractId}/tasks/${id}`).then(() => this.fetchContract());
    },
    addNote() {
      if (!this.newNote.trim()) return;
      axios.post(`contracts/${this.contractId}/notes`, { content: this.newNote }).then(() => {
        this.newNote = "";
        this.fetchContract();
      });
    },
    deleteNote(id) {
      axios.delete(`contracts/${this.contractId}/notes/${id}`).then(() => this.fetchContract());
    },
  },
};
</script>
