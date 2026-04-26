<template>
  <div class="portal-layout">
    <header class="portal-header">
      <div class="portal-header-inner">
        <h1 class="portal-logo">Client Portal</h1>
        <nav class="portal-nav">
          <router-link to="/dashboard">Dashboard</router-link>
          <router-link to="/invoices">Invoices</router-link>
          <router-link to="/payments">Payments</router-link>
          <router-link to="/statement">Statement</router-link>
          <router-link to="/profile">Profile</router-link>
        </nav>
        <div class="portal-user">
          <span>{{ clientName }}</span>
          <button type="button" class="btn-logout" @click="logout">Logout</button>
        </div>
      </div>
    </header>
    <main class="portal-main">
      <router-view />
    </main>
  </div>
</template>

<script>
export default {
  data() {
    return { clientName: '' };
  },
  async mounted() {
    try {
      const { data } = await axios.get('/portal/me');
      this.clientName = (data && data.portal_client && data.portal_client.client && data.portal_client.client.name) || 'Account';
    } catch (_) {
      this.clientName = 'Account';
    }
  },
  methods: {
    async logout() {
      await axios.post('/portal/logout');
      window.location.href = '/portal/login';
    },
  },
};
</script>

<style scoped>
.portal-layout { min-height: 100vh; display: flex; flex-direction: column; background: #f1f5f9; }
.portal-header {
  background: #1e293b;
  color: #f8fafc;
  padding: 0.85rem 1.5rem;
  box-shadow: 0 1px 4px rgba(0, 0, 0, 0.12);
}
.portal-header-inner {
  max-width: 1200px;
  margin: 0 auto;
  display: flex;
  align-items: center;
  justify-content: space-between;
  flex-wrap: wrap;
  gap: 1rem;
}
.portal-logo { font-size: 1.25rem; font-weight: 700; margin: 0; letter-spacing: -0.02em; }
.portal-nav { display: flex; gap: 0.25rem; }
.portal-nav a {
  color: #94a3b8;
  text-decoration: none;
  font-size: 0.9rem;
  font-weight: 500;
  padding: 0.4rem 0.75rem;
  border-radius: 6px;
  transition: color 0.2s, background 0.2s;
}
.portal-nav a:hover { color: #f8fafc; background: rgba(255, 255, 255, 0.08); }
.portal-nav a.router-link-active { color: #f8fafc; background: rgba(255, 255, 255, 0.12); }
.portal-user { display: flex; align-items: center; gap: 1rem; font-size: 0.9rem; color: #cbd5e1; }
.btn-logout {
  background: #475569;
  color: #fff;
  border: none;
  padding: 0.45rem 0.9rem;
  border-radius: 6px;
  cursor: pointer;
  font-size: 0.85rem;
  font-weight: 500;
  transition: background 0.2s;
}
.btn-logout:hover { background: #64748b; }
.portal-main {
  flex: 1;
  padding: 1.5rem;
  max-width: 1200px;
  margin: 0 auto;
  width: 100%;
  box-sizing: border-box;
}
</style>
