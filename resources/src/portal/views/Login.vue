<template>
  <div class="portal-login">
    <div class="login-card">
      <div class="login-brand">
        <span class="login-icon">🔐</span>
        <h1>Client Portal</h1>
        <p class="subtitle">Sign in to view your invoices and payments</p>
      </div>
      <form @submit.prevent="login">
        <div class="form-group">
          <label>Email</label>
          <input v-model="email" type="email" required placeholder="your@email.com" />
        </div>
        <div class="form-group">
          <label>Password</label>
          <input v-model="password" type="password" required placeholder="••••••••" />
        </div>
        <p v-if="error" class="error-msg">{{ error }}</p>
        <button type="submit" class="btn-primary" :disabled="loading">
          <span v-if="loading" class="btn-spinner"></span>
          {{ loading ? 'Signing in...' : 'Sign in' }}
        </button>
      </form>
    </div>
  </div>
</template>

<script>
export default {
  data() {
    return { email: '', password: '', error: '', loading: false };
  },
  methods: {
    async login() {
      this.error = '';
      this.loading = true;
      try {
        await axios.post('/portal/login', { email: this.email, password: this.password });
        window.location.href = '/portal/dashboard';
      } catch (e) {
        const data = e && e.response && e.response.data ? e.response.data : e;
        this.error = (data && data.message) || (e && e.message) || 'Login failed';
      } finally {
        this.loading = false;
      }
    },
  },
};
</script>

<style scoped>
.portal-login {
  min-height: 100vh;
  display: flex;
  align-items: center;
  justify-content: center;
  padding: 2rem;
  background: linear-gradient(135deg, #f1f5f9 0%, #e2e8f0 100%);
}
.login-card {
  background: #fff;
  padding: 2.5rem;
  border-radius: 12px;
  box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08), 0 1px 3px rgba(0, 0, 0, 0.05);
  width: 100%;
  max-width: 400px;
  border: 1px solid #e2e8f0;
}
.login-brand {
  text-align: center;
  margin-bottom: 2rem;
}
.login-icon {
  font-size: 2.5rem;
  display: block;
  margin-bottom: 0.75rem;
}
.login-card h1 {
  margin: 0 0 0.5rem;
  font-size: 1.5rem;
  font-weight: 700;
  color: #0f172a;
}
.subtitle {
  color: #64748b;
  font-size: 0.95rem;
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
  transition: border-color 0.2s, box-shadow 0.2s;
  box-sizing: border-box;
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
  position: relative;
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
