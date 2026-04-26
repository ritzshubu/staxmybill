<template>
  <div class="main-content kb-article-page">
    <breadcumb
      :page="article.title"
      :folder="$t('Knowledge_Base') || 'Knowledge Base'"
    />
    <div v-if="isLoading" class="loading_page spinner spinner-primary mr-3"></div>

    <div v-else class="kb-article-wrap">
      <b-card class="kb-article-card shadow-sm">
        <!-- Header -->
        <div class="kb-article-header">
          <div class="kb-article-header-content">
            <h1 class="kb-article-title">{{ article.title }}</h1>
            <div class="kb-article-badges">
              <span class="kb-badge-group">{{ article.group ? article.group.name : '' }}</span>
            </div>
          </div>
          <router-link :to="{ name: 'KnowledgeBaseList' }" class="btn btn-outline-secondary btn-sm kb-back-btn">
            <i class="i-Left"></i> {{ $t('Back') }}
          </router-link>
        </div>

        <!-- Content -->
        <div class="kb-article-content ql-editor" v-html="article.content"></div>

        <!-- Feedback section -->
        <div class="kb-feedback-box">
          <p class="kb-feedback-question">{{ $t('Was_this_helpful') || 'Was this helpful?' }}</p>
          <div class="kb-feedback-buttons">
            <b-button
              :variant="feedbackSent && userFeedback === true ? 'success' : 'outline-success'"
              size="sm"
              class="kb-feedback-btn"
              :disabled="feedbackSent && userFeedback !== null"
              @click="submitFeedback(true)"
            >
              <i class="i-Yes"></i> {{ $t('Yes') }}
            </b-button>
            <b-button
              :variant="feedbackSent && userFeedback === false ? 'danger' : 'outline-danger'"
              size="sm"
              class="kb-feedback-btn"
              :disabled="feedbackSent && userFeedback !== null"
              @click="submitFeedback(false)"
            >
              <i class="i-Close"></i> {{ $t('No') }}
            </b-button>
            <span v-if="feedbackSent" class="kb-feedback-thanks">{{ $t('Thank_you_for_feedback') || 'Thank you for your feedback.' }}</span>
          </div>
          <p class="kb-feedback-stats text-muted small mb-0" v-if="article.feedback_helpful_count != null || article.feedback_not_helpful_count != null">
            {{ (article.feedback_helpful_count || 0) }} {{ $t('Yes') }} · {{ (article.feedback_not_helpful_count || 0) }} {{ $t('No') }}
          </p>
        </div>
      </b-card>
    </div>
  </div>
</template>

<script>
export default {
  name: 'KnowledgeBaseArticleView',
  metaInfo() {
    return { title: this.article.title || 'Article' };
  },
  props: {
    id: { type: [String, Number], required: true }
  },
  data() {
    return {
      isLoading: true,
      article: {},
      feedbackSent: false,
      userFeedback: null
    };
  },
  mounted() {
    this.fetch();
  },
  methods: {
    async fetch() {
      this.isLoading = true;
      try {
        const res = await axios.get('/knowledge-base/articles/' + this.id);
        this.article = res.data;
      } catch (e) {
        if (e.response && e.response.status === 403) {
          if (this.$root && this.$root.$bvToast) {
            this.$root.$bvToast.toast(this.$t('Access_denied') || 'Access denied', { variant: 'danger', solid: true });
          }
          this.$router.replace({ name: 'KnowledgeBaseList' });
          return;
        }
        this.article = {};
        if (this.$root && this.$root.$bvToast) {
          this.$root.$bvToast.toast(this.$t('Failed_to_load') || 'Failed to load', { variant: 'danger', solid: true });
        }
      } finally {
        this.isLoading = false;
      }
    },
    async submitFeedback(helpful) {
      try {
        await axios.post('/knowledge-base/articles/' + this.id + '/feedback', { helpful });
        this.feedbackSent = true;
        this.userFeedback = helpful;
        if (helpful) this.article.feedback_helpful_count = (this.article.feedback_helpful_count || 0) + 1;
        else this.article.feedback_not_helpful_count = (this.article.feedback_not_helpful_count || 0) + 1;
        if (this.$root && this.$root.$bvToast) {
          this.$root.$bvToast.toast(this.$t('Thank_you_for_feedback') || 'Thank you for your feedback.', { variant: 'success', solid: true });
        }
      } catch (e) {
        if (this.$root && this.$root.$bvToast) {
          this.$root.$bvToast.toast(this.$t('Failed_to_save') || 'Failed to save', { variant: 'danger', solid: true });
        }
      }
    }
  }
};
</script>
