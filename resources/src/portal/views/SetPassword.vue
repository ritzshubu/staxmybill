<template>
  <div class="portal-set-password">
    <div class="card">
      <div class="card-brand">
        <span class="card-icon">🔑</span>
        <h1>Set Your Password</h1>
        <p v-if="email" class="email">{{ email }}</p>
      </div>
      <form v-if="valid" @submit.prevent="submit">
        <div class="form-group">
          <label>New password</label>
          <input v-model="password" type="password" required minlength="8" placeholder="Min 8 characters" />
        </div>
        <div class="form-group">
          <label>Confirm password</label>
          <input v-model="confirm" type="password" required placeholder="Confirm" />
        </div>
        <p v-if="error" class="error-msg">{{ error }}</p>
        <button type="submit" class="btn-primary" :disabled="loading">
          <span v-if="loading" class="btn-spinner"></span>
          {{ loading ? 'Setting...' : 'Set password & sign in' }}
        </button>
      </form>
      <div v-else class="invalid-box">
        <span class="invalid-icon">⚠</span>
        <p class="invalid">{{ invalidMsg }}</p>
      </div>
    </div>
  </div>
</template>

<script>
export default {
  data() {
    return { token: '', email: '', password: '', confirm: '', valid: false, error: '', loading: false, invalidMsg: '' };
  },
  mounted() {
    this.token = new URLSearchParams(window.location.search).get('token') || '';
    if (!this.token) {
      this.invalidMsg = 'Invalid or missing invitation link.';
      return;
    }
    this.validate();
  },
  methods: {
    async validate() {
      try {
        const { data } = await axios.get('/portal/validate-invite', { params: { token: this.token } });
        this.valid = data.valid;
        this.email = data.email || '';
        if (!this.valid) this.invalidMsg = data.message || 'Invalid or expired link.';
      } catch (_) {
        this.invalidMsg = 'Invalid or expired invitation link.';
      }
    },
    async submit() {
      if (this.password !== this.confirm) {
        this.error = 'Passwords do not match';
        return;
      }
      this.error = '';
      this.loading = true;
      try {
        await axios.post('/portal/set-password', { token: this.token, password: this.password, password_confirmation: this.confirm });
        window.location.href = '/portal/dashboard';
      } catch (e) {
        const data = e && e.response && e.response.data ? e.response.data : e;
        this.error = (data && data.message) || 'Failed to set password';
      } finally {
        this.loading = false;
      }
    },
  },
};
</script>

<style scoped>
.portal-set-password {
  min-height: 100vh;
  display: flex;
  align-items: center;
  justify-content: center;
  padding: 2rem;
  background: linear-gradient(135deg, #f1f5f9 0%, #e2e8f0 100%);
}
.card {
  background: #fff;
  padding: 2.5rem;
  border-radius: 12px;
  box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08), 0 1px 3px rgba(0, 0, 0, 0.05);
  max-width: 420px;
  width: 100%;
  border: 1px solid #e2e8f0;
}
.card-brand {
  text-align: center;
  margin-bottom: 1.5rem;
}
.card-icon {
  font-size: 2.25rem;
  display: block;
  margin-bottom: 0.5rem;
}
.card h1 {
  margin: 0 0 0.5rem;
  font-size: 1.35rem;
  font-weight: 700;
  color: #0f172a;
}
.email {
  color: #64748b;
  font-size: 0.9rem;
  margin: 0;
}
.form-group {
  margin-bottom: 1.25rem;
}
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
.invalid-box {
  text-align: center;
  padding: 1rem;
}
.invalid-icon {
  font-size: 2rem;
  display: block;
  margin-bottom: 0.5rem;
  color: #b91c1c;
}
.invalid {
  color: #b91c1c;
  font-size: 0.95rem;
  margin: 0;
}
.btn-primary {
  width: 100%;
  padding: 0.75rem 1rem;
  background: #1e293b;
  color: #fff;
  border: none;
  border-radius: 8px;
  font-size: 1rem;
  font-weight: 600;
  cursor: pointer;
  transition: background 0.2s;
}
.btn-primary:hover:not(:disabled) {
  background: #334155;
}
.btn-primary:disabled {
  opacity: 0.7;
  cursor: not-allowed;
}
.btn-spinner {
  display: inline-block;
  width: 1rem;
  height: 1rem;
  border: 2px solid rgba(255,255,255,0.3);
  border-top-color: #fff;
  border-radius: 50%;
  animation: spin 0.7s linear infinite;
  margin-right: 0.5rem;
  vertical-align: middle;
}
@keyframes spin {
  to { transform: rotate(360deg); }
}
</style>
