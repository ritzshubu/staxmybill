import Vue from 'vue';
import Router from 'vue-router';

Vue.use(Router);

const router = new Router({
  mode: 'history',
  base: '/portal',
  routes: [
    { path: '/login', name: 'PortalLogin', component: () => import('./views/Login.vue'), meta: { guest: true } },
    { path: '/set-password', name: 'PortalSetPassword', component: () => import('./views/SetPassword.vue'), meta: { guest: true } },
    {
      path: '/',
      component: () => import('./components/AuthGate.vue'),
      meta: { requiresAuth: true },
      children: [
        {
          path: '',
          component: () => import('./layouts/PortalLayout.vue'),
          redirect: 'dashboard',
          children: [
            { path: 'dashboard', name: 'PortalDashboard', component: () => import('./views/Dashboard.vue') },
            { path: 'invoices', name: 'PortalInvoices', component: () => import('./views/Invoices.vue') },
            { path: 'invoices/:id', name: 'PortalInvoiceDetail', component: () => import('./views/InvoiceDetail.vue') },
            { path: 'payments', name: 'PortalPayments', component: () => import('./views/Payments.vue') },
            { path: 'statement', name: 'PortalStatement', component: () => import('./views/Statement.vue') },
            { path: 'profile', name: 'PortalProfile', component: () => import('./views/Profile.vue') },
          ],
        },
      ],
    },
  ],
});

router.beforeEach(function (to, from, next) {
  if (to.meta.guest) {
    next();
    return;
  }
  if (to.meta.requiresAuth) {
    next();
    return;
  }
  next();
});

export default router;
