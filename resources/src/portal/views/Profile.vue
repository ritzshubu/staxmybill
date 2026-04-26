<template>
  <div class="portal-page portal-profile">
    <header class="page-header">
      <h1 class="page-title">Profile</h1>
      <p class="page-subtitle">Your account and security settings</p>
    </header>
    <div v-if="profile" class="profile-grid">
      <section class="page-card profile-card">
        <h2 class="card-heading">Account information</h2>
        <div class="info-list">
          <div class="info-row">
            <span class="info-label">Portal email</span>
            <span class="info-value">{{ profile.portal_email }}</span>
          </div>
          <div class="info-row">
            <span class="info-label">Client</span>
            <span class="info-value">{{ profile.client && profile.client.name }}</span>
          </div>
          <div class="info-row">
            <span class="info-label">Email</span>
            <span class="info-value">{{ profile.client && profile.client.email || '—' }}</span>
          </div>
          <div class="info-row">
            <span class="info-label">Phone</span>
            <span class="info-value">{{ profile.client && profile.client.phone || '—' }}</span>
          </div>
          <div class="info-row">
            <span class="info-label">Address</span>
            <span class="info-value">{{ profile.client && profile.client.adresse || '—' }}</span>
          </div>
        </div>
      </section>
      <section class="page-card profile-card">
        <h2 class="card-heading">Change password</h2>
        <form @submit.prevent="changePassword" class="profile-form">
          <div class="form-group">
            <label>Current password</label>
            <input v-model="currentPassword" type="password" required placeholder="••••••••" />
          </div>
          <div class="form-group">
            <label>New password</label>
            <input v-model="newPassword" type="password" required minlength="8" placeholder="Min 8 characters" />
          </div>
          <div class="form-group">
            <label>Confirm new password</label>
            <input v-model="confirmPassword" type="password" required placeholder="••••••••" />
          </div>
          <p v-if="pwError" class="error-msg">{{ pwError }}</p>
          <p v-if="pwSuccess" class="success-msg">Password updated successfully.</p>
          <button type="submit" class="btn-primary" :disabled="pwLoading">
            <span v-if="pwLoading" class="btn-spinner"></span>
            {{ pwLoading ? 'Updating...' : 'Update password' }}
          </button>
        </form>
      </section>
    </div>
    <div v-else class="loading-block">
      <div class="spinner"></div>
      <span>Loading profile...</span>
    </div>
  </div>
</template>

<script>
export default {
  data() {
    return {
      profile: null,
      currentPassword: '',
      newPassword: '',
      confirmPassword: '',
      pwError: '',
      pwSuccess: false,
      pwLoading: false,
    };
  },
  mounted() {
    this.fetch();
  },
  methods: {
    async fetch() {
      try {
        const { data } = await axios.get('/portal/profile');
        this.profile = data;
      } catch (_) {}
    },
    async changePassword() {
      if (this.newPassword !== this.confirmPassword) {
        this.pwError = 'Passwords do not match';
        return;
      }
      this.pwError = '';
      this.pwSuccess = false;
      this.pwLoading = true;
      try {
        await axios.put('/portal/profile/password', {
          current_password: this.currentPassword,
          password: this.newPassword,
          password_confirmation: this.confirmPassword,
        });
        this.pwSuccess = true;
        this.currentPassword = this.newPassword = this.confirmPassword = '';
      } catch (e) {
        const data = e && e.response && e.response.data ? e.response.data : e;
        this.pwError = (data && data.message) || 'Failed to update password';
      }
      this.pwLoading = false;
    },
  },
};
</script>

<style scoped>
.portal-profile { padding-bottom: 2rem; }
.page-header { margin-bottom: 1.5rem; }
.page-title { font-size: 1.75rem; font-weight: 700; color: #0f172a; margin: 0 0 0.25rem 0; }
.page-subtitle { font-size: 1rem; color: #64748b; margin: 0; }
.profile-grid {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(320px, 1fr));
  gap: 1.5rem;
  max-width: 800px;
}
.page-card {
  background: #fff;
  border-radius: 12px;
  border: 1px solid #e2e8f0;
  box-shadow: 0 1px 3px rgba(0, 0, 0, 0.06);
  overflow: hidden;
}
.profile-card { padding: 1.5rem 1.75rem; }
.card-heading {
  font-size: 1.1rem;
  font-weight: 600;
  color: #0f172a;
  margin: 0 0 1.25rem 0;
  padding-bottom: 0.75rem;
  border-bottom: 1px solid #e2e8f0;
}
.info-list { display: flex; flex-direction: column; gap: 0.75rem; }
.info-row { display: flex; flex-direction: column; gap: 0.2rem; }
.info-label { font-size: 0.8rem; color: #64748b; text-transform: uppercase; letter-spacing: 0.02em; }
.info-value { font-size: 0.95rem; color: #0f172a; }
.profile-form { margin-top: 0.5rem; }
.form-group { margin-bottom: 1.25rem; }
.form-group label {
  display: block;
  font-size: 0.875rem;
  font-weight: 500;
  margin-bottom: 0.35rem;
  color: #334155;
}
.form-group input {
  width: 100%;
  padding: 0.65rem 0.9rem;
  border: 1px solid #cbd5e1;
  border-radius: 8px;
  font-size: 1rem;
  box-sizing: border-box;
  transition: border-color 0.2s, box-shadow 0.2s;
}
.form-group input:focus {
  outline: none;
  border-color: #1e293b;
  box-shadow: 0 0 0 3px rgba(30, 41, 59, 0.15);
}
.error-msg {
  color: #dc2626;
  font-size: 0.9rem;
  margin: 0 0 1rem;
  padding: 0.5rem 0.75rem;
  background: #fef2f2;
  border-radius: 6px;
  border: 1px solid #fecaca;
}
.success-msg {
  color: #059669;
  font-size: 0.9rem;
  margin: 0 0 1rem;
  padding: 0.5rem 0.75rem;
  background: #ecfdf5;
  border-radius: 6px;
  border: 1px solid #a7f3d0;
}
.btn-primary {
  padding: 0.65rem 1.25rem;
  background: #1e293b;
  color: #fff;
  border: none;
  border-radius: 8px;
  font-size: 0.95rem;
  font-weight: 600;
  cursor: pointer;
  transition: background 0.2s;
  position: relative;
}
.btn-primary:hover:not(:disabled) { background: #334155; }
.btn-primary:disabled { opacity: 0.7; cursor: not-allowed; }
.btn-spinner {
  display: inline-block;
  width: 0.9rem;
  height: 0.9rem;
  border: 2px solid rgba(255,255,255,0.3);
  border-top-color: #fff;
  border-radius: 50%;
  animation: spin 0.7s linear infinite;
  margin-right: 0.5rem;
  vertical-align: middle;
}
@keyframes spin { to { transform: rotate(360deg); } }
.loading-block {
  display: flex;
  align-items: center;
  gap: 0.75rem;
  padding: 3rem;
  color: #64748b;
}
.spinner {
  width: 28px;
  height: 28px;
  border: 2px solid #e2e8f0;
  border-top-color: #1e293b;
  border-radius: 50%;
  animation: spin 0.7s linear infinite;
}
</style>
