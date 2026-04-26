<template>
  <div class="main-content kb-page kb-groups-page">
    <breadcumb :page="$t('Article_Groups') || 'Article groups'" :folder="$t('Knowledge_Base') || 'Knowledge Base'" />

    <b-card class="kb-card shadow-sm">
      <div class="kb-toolbar">
        <div class="kb-search-row">
          <b-input-group class="kb-search-input">
            <b-input-group-prepend is-text><i class="i-Search-People"></i></b-input-group-prepend>
            <b-form-input v-model.trim="q" :placeholder="$t('Search') + '…'" />
          </b-input-group>
        </div>
        <div class="kb-actions">
          <router-link :to="{ name: 'KnowledgeBaseGroupCreate' }" class="btn btn-primary btn-sm">
            <i class="i-Add"></i> {{ $t('New') }}
          </router-link>
          <router-link :to="{ name: 'KnowledgeBaseList' }" class="btn btn-outline-secondary btn-sm">
            <i class="i-Left"></i> {{ $t('Back') }}
          </router-link>
        </div>
      </div>

      <div v-if="isLoading" class="loading_page spinner spinner-primary"></div>

      <div v-else class="kb-groups-list" v-if="filtered.length">
        <div v-for="(g, idx) in filtered" :key="g.id" class="kb-group-item">
          <div class="kb-group-order">#{{ idx + 1 }}</div>
          <div class="kb-group-icon"><i class="i-Folder"></i></div>
          <div class="kb-group-body">
            <div class="kb-group-name">{{ g.name }}</div>
            <div class="kb-group-desc text-muted small" v-if="g.description">{{ g.description }}</div>
            <span class="kb-group-slug">{{ g.slug }}</span>
          </div>
          <div class="kb-group-count">
            <span class="badge badge-pill badge-light">{{ g.articles_count != null ? g.articles_count : '0' }}</span>
            <span class="small text-muted">{{ $t('Articles') }}</span>
          </div>
          <div class="kb-group-actions">
            <router-link :to="{ name: 'KnowledgeBaseGroupEdit', params: { id: g.id } }" class="btn btn-sm btn-outline-primary" title="Edit">
              <i class="i-Pen-2"></i>
            </router-link>
            <b-button variant="outline-danger" size="sm" :disabled="busyId === g.id" @click="destroy(g)" title="Delete">
              <i class="i-Close"></i>
            </b-button>
          </div>
        </div>
      </div>

      <div v-else-if="!isLoading" class="kb-empty">
        <div class="kb-empty-icon"><i class="i-Folder"></i></div>
        <p class="kb-empty-title">{{ $t('No_items') }}</p>
        <router-link :to="{ name: 'KnowledgeBaseGroupCreate' }" class="btn btn-primary"><i class="i-Add"></i> {{ $t('New') }}</router-link>
      </div>
    </b-card>
  </div>
</template>

<script>
export default {
  name: 'KnowledgeBaseGroups',
  metaInfo: { title: 'Knowledge Base - Groups' },
  data() {
    return { isLoading: true, busyId: null, q: '', groups: [] };
  },
  computed: {
    filtered() {
      const term = (this.q || '').toLowerCase();
      if (!term) return this.groups;
      return this.groups.filter(g =>
        String(g.name || '').toLowerCase().includes(term) ||
        String(g.slug || '').toLowerCase().includes(term)
      );
    }
  },
  mounted() {
    this.fetch();
  },
  methods: {
    makeToast(variant, msg) {
      if (this.$root && this.$root.$bvToast) this.$root.$bvToast.toast(msg, { variant, solid: true });
    },
    async fetch() {
      this.isLoading = true;
      try {
        const res = await axios.get('/knowledge-base/groups');
        this.groups = Array.isArray(res.data) ? res.data : (res.data.data || []);
      } catch (e) {
        this.makeToast('danger', this.$t('Failed_to_load'));
        this.groups = [];
      } finally {
        this.isLoading = false;
      }
    },
    async destroy(g) {
      if (!confirm(this.$t('Confirm_Delete_This_Item'))) return;
      try {
        this.busyId = g.id;
        await axios.delete('/knowledge-base/groups/' + g.id);
        this.makeToast('success', this.$t('Deleted_successfully'));
        this.groups = this.groups.filter(x => x.id !== g.id);
      } catch (e) {
        this.makeToast('danger', this.$t('Delete_failed'));
      } finally {
        this.busyId = null;
      }
    }
  }
};
</script>
