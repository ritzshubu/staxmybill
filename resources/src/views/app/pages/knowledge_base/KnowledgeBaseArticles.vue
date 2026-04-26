<template>
  <div class="main-content kb-page">
    <breadcumb :page="$t('Articles')" :folder="$t('Knowledge_Base') || 'Knowledge Base'" />

    <b-card class="kb-card shadow-sm">
      <div class="kb-toolbar">
        <div class="kb-search-row">
          <b-input-group class="kb-search-input">
            <b-input-group-prepend is-text><i class="i-Search-People"></i></b-input-group-prepend>
            <b-form-input v-model.trim="searchQ" :placeholder="$t('Search') + '…'" @keyup.enter="fetch" />
          </b-input-group>
          <b-form-select v-model="filterGroupId" :options="groupOptions" value-field="id" text-field="name" class="kb-group-select">
            <template #first>
              <b-form-select-option :value="null">{{ $t('All_Groups') || 'All groups' }}</b-form-select-option>
            </template>
          </b-form-select>
          <b-button variant="outline-primary" size="sm" @click="fetch">{{ $t('Search') }}</b-button>
        </div>
        <div class="kb-actions">
          <router-link :to="{ name: 'KnowledgeBaseArticleCreate' }" class="btn btn-primary btn-sm">
            <i class="i-Add"></i> {{ $t('New_Article') || 'New article' }}
          </router-link>
          <router-link :to="{ name: 'KnowledgeBaseList' }" class="btn btn-outline-secondary btn-sm">
            <i class="i-Left"></i> {{ $t('Back') }}
          </router-link>
        </div>
      </div>

      <div v-if="isLoading" class="loading_page spinner spinner-primary"></div>

      <div v-else class="kb-articles-list" v-if="articles.length">
        <div v-for="a in articles" :key="a.id" class="kb-article-item">
          <div class="kb-article-item-body">
            <span class="kb-article-title-text">{{ a.title }}</span>
            <div class="kb-article-meta">
              <span class="kb-article-group">{{ a.group ? a.group.name : '—' }}</span>
              <b-badge v-if="a.is_internal" variant="warning" class="kb-badge-internal">{{ $t('Internal') }}</b-badge>
            </div>
          </div>
          <div class="kb-article-item-actions">
            <router-link :to="{ name: 'KnowledgeBaseArticleView', params: { id: a.id } }" class="btn btn-sm btn-outline-info" title="View">
              <i class="i-Eye"></i>
            </router-link>
            <router-link :to="{ name: 'KnowledgeBaseArticleEdit', params: { id: a.id } }" class="btn btn-sm btn-outline-primary" title="Edit">
              <i class="i-Pen-2"></i>
            </router-link>
            <b-button variant="outline-danger" size="sm" :disabled="busyId === a.id" @click="destroy(a)" title="Delete">
              <i class="i-Close"></i>
            </b-button>
          </div>
        </div>
      </div>

      <div v-else class="kb-empty">
        <div class="kb-empty-icon"><i class="i-Files"></i></div>
        <p class="kb-empty-title">{{ $t('No_items') }}</p>
        <router-link :to="{ name: 'KnowledgeBaseArticleCreate' }" class="btn btn-primary"><i class="i-Add"></i> {{ $t('New_Article') }}</router-link>
      </div>
    </b-card>
  </div>
</template>

<script>
export default {
  name: 'KnowledgeBaseArticles',
  metaInfo: { title: 'Knowledge Base - Articles' },
  data() {
    return {
      isLoading: true,
      articles: [],
      groups: [],
      searchQ: '',
      filterGroupId: null,
      busyId: null
    };
  },
  computed: {
    groupOptions() {
      return this.groups;
    }
  },
  watch: {
    filterGroupId() {
      this.fetch();
    }
  },
  mounted() {
    this.fetchGroups();
    this.fetch();
  },
  methods: {
    async fetchGroups() {
      try {
        const res = await axios.get('/knowledge-base/groups');
        this.groups = Array.isArray(res.data) ? res.data : (res.data.data || []);
      } catch (e) {
        this.groups = [];
      }
    },
    async fetch() {
      this.isLoading = true;
      try {
        const params = { per_page: 100 };
        if (this.searchQ) params.q = this.searchQ;
        if (this.filterGroupId) params.group_id = this.filterGroupId;
        const res = await axios.get('/knowledge-base/articles', { params });
        const data = res.data;
        this.articles = data.data || data;
        if (!Array.isArray(this.articles)) this.articles = [];
      } catch (e) {
        this.articles = [];
      } finally {
        this.isLoading = false;
      }
    },
    async destroy(a) {
      if (!confirm(this.$t('Confirm_Delete_This_Item'))) return;
      try {
        this.busyId = a.id;
        await axios.delete('/knowledge-base/articles/' + a.id);
        if (this.$root && this.$root.$bvToast) {
          this.$root.$bvToast.toast(this.$t('Deleted_successfully'), { variant: 'success', solid: true });
        }
        this.articles = this.articles.filter(x => x.id !== a.id);
      } catch (e) {
        if (this.$root && this.$root.$bvToast) {
          this.$root.$bvToast.toast(this.$t('Delete_failed'), { variant: 'danger', solid: true });
        }
      } finally {
        this.busyId = null;
      }
    }
  }
};
</script>
