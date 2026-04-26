<template>
  <div class="main-content kb-page kb-article-form-page">
    <breadcumb
      :page="isEdit ? ($t('Edit') + ' ' + $t('Article')) : ($t('New') + ' ' + $t('Article'))"
      :folder="$t('Knowledge_Base') || 'Knowledge Base'"
    />
    <b-card class="kb-card shadow-sm">
      <div class="card-body">
        <div class="kb-form-header">
          <h5 class="kb-form-title">{{ isEdit ? ($t('Edit') + ' ' + $t('Article')) : ($t('New') + ' ' + $t('Article')) }}</h5>
        </div>
        <b-form @submit.prevent="save" class="kb-form">
          <b-row>
            <b-col cols="12" md="8">
            <b-form-group :label="$t('Group')" label-for="group_id">
              <b-form-select
                id="group_id"
                v-model="form.knowledge_base_article_group_id"
                :options="groupOptions"
                value-field="id"
                text-field="name"
                class="kb-input"
                required
              />
            </b-form-group>
            <b-form-group :label="$t('Title')" label-for="title">
              <b-form-input id="title" v-model.trim="form.title" class="kb-input" required />
            </b-form-group>
            <b-form-group :label="$t('Slug')" label-for="slug">
              <b-form-input id="slug" v-model.trim="form.slug" class="kb-input" required />
            </b-form-group>
            <b-form-group :label="$t('Content')" label-for="content">
              <div class="kb-editor-wrap">
                <RichTextEditor
                  :value="form.content"
                  @input="form.content = $event"
                  editor-id="kb-article-editor"
                />
              </div>
            </b-form-group>
            <b-form-group>
              <b-form-checkbox v-model="form.is_internal" class="kb-checkbox">
                {{ $t('Internal_Article') || 'Internal article (visible only to users with Knowledge Base manage permission)' }}
              </b-form-checkbox>
            </b-form-group>
            <b-form-group :label="$t('Sort_order') || 'Sort order'" label-for="sort_order">
              <b-form-input id="sort_order" type="number" v-model.number="form.sort_order" min="0" class="kb-input kb-input-sort" />
            </b-form-group>
          </b-col>
          </b-row>
          <div class="kb-form-actions">
            <b-button type="submit" variant="primary" :disabled="saving" class="kb-btn-primary">
              <span v-if="saving" class="spinner-border spinner-border-sm mr-2"></span>
              {{ $t('Save') }}
            </b-button>
            <router-link :to="{ name: 'KnowledgeBaseArticles' }" class="btn btn-outline-secondary">{{ $t('Cancel') }}</router-link>
            <router-link v-if="isEdit" :to="{ name: 'KnowledgeBaseArticleView', params: { id: id } }" class="btn btn-outline-info">{{ $t('View') }}</router-link>
          </div>
        </b-form>
      </div>
    </b-card>
  </div>
</template>

<script>
import RichTextEditor from '@/components/RichTextEditor.vue';

export default {
  name: 'KnowledgeBaseArticleForm',
  components: { RichTextEditor },
  props: {
    id: { type: [String, Number], default: null }
  },
  data() {
    return {
      form: {
        knowledge_base_article_group_id: null,
        title: '',
        slug: '',
        content: '',
        is_internal: false,
        sort_order: 0
      },
      groups: [],
      saving: false
    };
  },
  computed: {
    isEdit() {
      return this.id != null && this.id !== '';
    },
    groupOptions() {
      return this.groups;
    }
  },
  mounted() {
    this.fetchGroups();
    if (this.isEdit) this.fetch();
  },
  methods: {
    async fetchGroups() {
      try {
        const res = await axios.get('/knowledge-base/groups');
        this.groups = Array.isArray(res.data) ? res.data : (res.data.data || []);
        if (this.groups.length && !this.form.knowledge_base_article_group_id) {
          this.form.knowledge_base_article_group_id = this.groups[0].id;
        }
      } catch (e) {
        this.groups = [];
      }
    },
    async fetch() {
      try {
        const res = await axios.get('/knowledge-base/articles/' + this.id);
        const a = res.data;
        this.form = {
          knowledge_base_article_group_id: a.knowledge_base_article_group_id,
          title: a.title,
          slug: a.slug,
          content: a.content || '',
          is_internal: !!a.is_internal,
          sort_order: a.sort_order ?? 0
        };
      } catch (e) {
        if (this.$root && this.$root.$bvToast) {
          this.$root.$bvToast.toast(this.$t('Failed_to_load') || 'Failed to load', { variant: 'danger', solid: true });
        }
      }
    },
    async save() {
      this.saving = true;
      try {
        const payload = { ...this.form };
        if (this.isEdit) {
          await axios.put('/knowledge-base/articles/' + this.id, payload);
          if (this.$root && this.$root.$bvToast) {
            this.$root.$bvToast.toast(this.$t('Updated') || 'Updated', { variant: 'success', solid: true });
          }
        } else {
          await axios.post('/knowledge-base/articles', payload);
          if (this.$root && this.$root.$bvToast) {
            this.$root.$bvToast.toast(this.$t('Saved') || 'Saved', { variant: 'success', solid: true });
          }
        }
        this.$router.push({ name: 'KnowledgeBaseArticles' });
      } catch (e) {
        const msg = (e.response && e.response.data && (e.response.data.message || (e.response.data.errors && Object.values(e.response.data.errors).flat()[0]))) || this.$t('InvalidData') || 'Invalid data';
        if (this.$root && this.$root.$bvToast) {
          this.$root.$bvToast.toast(msg, { variant: 'danger', solid: true });
        }
      } finally {
        this.saving = false;
      }
    }
  }
};
</script>
