<template>
  <div class="main-content kb-page kb-list-page">
    <breadcumb :page="$t('Knowledge_Base') || 'Knowledge Base'" :folder="$t('App')" />

    <!-- Hero header -->
    <div class="kb-hero mb-4">
      <div class="kb-hero-inner">
        <div class="kb-hero-icon">
          <i class="i-Book"></i>
        </div>
        <h1 class="kb-hero-title">{{ $t('Knowledge_Base') || 'Knowledge Base' }}</h1>
        <p class="kb-hero-subtitle">{{ $t('Search_articles') || 'Search articles and find answers' }}</p>
      </div>
    </div>

    <div v-if="isLoading" class="loading_page spinner spinner-primary mr-3"></div>

    <b-card v-else class="kb-card shadow-sm">
      <!-- Search & filters -->
      <div class="kb-toolbar">
        <div class="kb-search-row">
          <b-input-group class="kb-search-input">
            <b-input-group-prepend is-text>
              <i class="i-Search-People"></i>
            </b-input-group-prepend>
            <b-form-input
              v-model.trim="searchQ"
              :placeholder="$t('Search_articles_placeholder') || 'Search by title or content…'"
              @keyup.enter="fetchArticles"
            />
          </b-input-group>
          <b-form-select
            v-model="filterGroupId"
            :options="groupOptions"
            value-field="id"
            text-field="name"
            class="kb-group-select"
          >
            <template #first>
              <b-form-select-option :value="null">{{ $t('All_Groups') || 'All categories' }}</b-form-select-option>
            </template>
          </b-form-select>
          <b-button variant="primary" class="kb-search-btn" @click="fetchArticles" :disabled="loading">
            <i class="i-Search-People"></i> {{ $t('Search') }}
          </b-button>
        </div>
      </div>

      <!-- Articles list -->
      <div class="kb-articles-list" v-if="articles.length">
        <div
          v-for="article in articles"
          :key="article.id"
          class="kb-article-item"
        >
          <div class="kb-article-item-body">
            <router-link :to="{ name: 'KnowledgeBaseArticleView', params: { id: article.id } }" class="kb-article-title">
              {{ article.title }}
            </router-link>
            <div class="kb-article-meta">
              <span class="kb-article-group">{{ article.group ? article.group.name : '—' }}</span>
            </div>
          </div>
          <div class="kb-article-item-actions">
            <router-link
              :to="{ name: 'KnowledgeBaseArticleView', params: { id: article.id } }"
              class="btn btn-sm btn-outline-primary"
              title="View"
            >
              <i class="i-Eye"></i> {{ $t('Read') || 'Read' }}
            </router-link>
          </div>
        </div>
      </div>

      <!-- Empty state -->
      <div v-else-if="!loading" class="kb-empty">
        <div class="kb-empty-icon"><i class="i-Files"></i></div>
        <p class="kb-empty-title">{{ $t('No_items') || 'No articles found' }}</p>
        <p class="kb-empty-text text-muted">{{ $t('Try_different_search') || 'Try a different search or filter.' }}</p>
      </div>

      <!-- Pagination -->
      <div v-if="totalPages > 1" class="kb-pagination">
        <span class="text-muted small">{{ $t('Page') }} {{ currentPage }} {{ $t('of') }} {{ totalPages }}</span>
        <div>
          <b-button size="sm" variant="outline-secondary" :disabled="currentPage <= 1" @click="goPage(currentPage - 1)">
            {{ $t('Previous') }}
          </b-button>
          <b-button size="sm" variant="outline-secondary" class="ml-2" :disabled="currentPage >= totalPages" @click="goPage(currentPage + 1)">
            {{ $t('Next') }}
          </b-button>
        </div>
      </div>
    </b-card>
  </div>
</template>

<script>
export default {
  name: 'KnowledgeBaseList',
  metaInfo: { title: 'Knowledge Base' },
  data() {
    return {
      isLoading: true,
      loading: false,
      articles: [],
      groups: [],
      searchQ: '',
      filterGroupId: null,
      currentPage: 1,
      perPage: 15,
      total: 0
    };
  },
  computed: {
    groupOptions() {
      return this.groups;
    },
    totalPages() {
      return Math.max(1, Math.ceil(this.total / this.perPage));
    }
  },
  watch: {
    filterGroupId() {
      this.currentPage = 1;
      this.fetchArticles();
    }
  },
  mounted() {
    this.fetchGroups();
    this.fetchArticles();
  },
  methods: {
    async fetchGroups() {
      try {
        const res = await axios.get('/knowledge-base/groups/for-filter');
        this.groups = Array.isArray(res.data) ? res.data : (res.data.data || []);
      } catch (e) {
        this.groups = [];
      }
    },
    async fetchArticles() {
      this.loading = true;
      if (this.articles.length === 0) this.isLoading = true;
      try {
        const params = { per_page: this.perPage, page: this.currentPage };
        if (this.searchQ) params.q = this.searchQ;
        if (this.filterGroupId) params.group_id = this.filterGroupId;
        const res = await axios.get('/knowledge-base/articles', { params });
        const data = res.data;
        this.articles = data.data || data;
        if (data.total !== undefined) this.total = data.total;
        else if (Array.isArray(data)) this.total = data.length;
        else this.total = (data.data || []).length;
      } catch (e) {
        this.articles = [];
        this.total = 0;
        if (this.$root && this.$root.$bvToast) {
          this.$root.$bvToast.toast(this.$t('Failed_to_load') || 'Failed to load', { variant: 'danger', solid: true });
        }
      } finally {
        this.loading = false;
        this.isLoading = false;
      }
    },
    goPage(p) {
      this.currentPage = p;
      this.fetchArticles();
    }
  }
};
</script>
