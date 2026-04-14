<script setup>
import { Head, Link } from '@inertiajs/vue3'
import { ref, onMounted } from 'vue'
import axios from 'axios'

// Public API stats fetched via Axios
const stats = ref(null)
const recentDocs = ref([])
const loadingStats = ref(true)

onMounted(async () => {
  try {
    const [statsRes, recentRes] = await Promise.all([
      axios.get('/api/documents/stats'),
      axios.get('/api/documents/recent'),
    ])
    stats.value = statsRes.data.data
    recentDocs.value = recentRes.data.data
  } catch (e) {
    console.error('Failed to load stats:', e)
  } finally {
    loadingStats.value = false
  }
})

const features = [
  {
    icon: 'M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4',
    title: 'Multi-Level Approval',
    desc: 'Route documents through up to 3 sequential approval levels with full audit trail.'
  },
  {
    icon: 'M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z',
    title: 'Role-Based Access',
    desc: 'Admin, Approver, and Submitter roles with strict middleware-enforced permissions.'
  },
  {
    icon: 'M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z',
    title: 'Real-Time Dashboard',
    desc: 'Live statistics and approval queue so every stakeholder knows exactly what needs action.'
  },
  {
    icon: 'M7 8h10M7 12h4m1 8l-4-4H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-3l-4 4z',
    title: 'Remarks & Audit Log',
    desc: 'Every approval or rejection is logged with remarks, timestamp, and approver details.'
  },
]

const typeLabel = (type) => type ? type.charAt(0).toUpperCase() + type.slice(1) : '—'
</script>

<template>
  <Head>
    <title>DocFlow — Document Approval Workflow</title>
    <meta name="description" content="DocFlow is a multi-level document approval workflow system built with Laravel, Vue 3, and Inertia.js. Streamline your document review process." />
    <meta name="keywords" content="document approval, workflow, multi-level, Laravel, Vue, Inertia, document management" />
  </Head>

  <div class="min-h-screen bg-slate-950 text-white">

    <!-- Navbar -->
    <nav class="border-b border-slate-800 px-6 lg:px-12 py-4 flex items-center justify-between">
      <div class="flex items-center gap-3">
        <div class="w-9 h-9 bg-indigo-500 rounded-lg flex items-center justify-center">
          <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
              d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
          </svg>
        </div>
        <span class="text-xl font-bold">DocFlow</span>
      </div>
      <div class="flex items-center gap-4">
        <Link :href="route('login')" class="text-slate-400 hover:text-white text-sm transition-colors">
          Sign In
        </Link>
        <Link :href="route('login')" class="bg-indigo-600 hover:bg-indigo-500 text-white text-sm px-4 py-2 rounded-lg transition-colors font-medium">
          Open Dashboard
        </Link>
      </div>
    </nav>

    <!-- Hero -->
    <section class="px-6 lg:px-12 py-24 text-center max-w-4xl mx-auto">
      <h1 class="text-5xl lg:text-6xl font-bold leading-tight mb-6">
        Document Approvals,
        <span class="text-indigo-400">Streamlined</span>
      </h1>
      <p class="text-slate-400 text-xl leading-relaxed mb-10 max-w-2xl mx-auto">
        Route documents through multi-level approval chains, track every decision, and keep your team aligned — all in one clean interface.
      </p>
      <div class="flex flex-wrap items-center justify-center gap-4">
        <Link :href="route('login')" class="bg-indigo-600 hover:bg-indigo-500 text-white px-8 py-3 rounded-xl font-semibold text-lg transition-colors">
          Open Dashboard
        </Link>
        <Link :href="route('login')" class="border border-slate-700 hover:border-slate-500 text-slate-300 hover:text-white px-8 py-3 rounded-xl font-semibold text-lg transition-colors">
          Sign In
        </Link>
      </div>
    </section>

    <!-- Live API Stats (fetched via Axios) -->
    <section class="px-6 lg:px-12 py-12 max-w-5xl mx-auto">
      <div class="text-center mb-8">
        <p class="text-slate-500 text-sm uppercase tracking-widest font-medium">Live System Stats · Fetched via Public API</p>
      </div>
      <div v-if="loadingStats" class="grid grid-cols-2 lg:grid-cols-4 gap-4">
        <div v-for="i in 4" :key="i" class="bg-slate-800/50 border border-slate-700 rounded-xl p-6 animate-pulse">
          <div class="h-8 bg-slate-700 rounded w-16 mb-2"></div>
          <div class="h-4 bg-slate-700 rounded w-24"></div>
        </div>
      </div>
      <div v-else-if="stats" class="grid grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="bg-slate-800/50 border border-slate-700 rounded-xl p-6 text-center">
          <div class="text-3xl font-bold text-white mb-1">{{ stats.total_documents }}</div>
          <div class="text-slate-400 text-sm">Total Documents</div>
        </div>
        <div class="bg-slate-800/50 border border-slate-700 rounded-xl p-6 text-center">
          <div class="text-3xl font-bold text-green-400 mb-1">{{ stats.approved }}</div>
          <div class="text-slate-400 text-sm">Approved</div>
        </div>
        <div class="bg-slate-800/50 border border-slate-700 rounded-xl p-6 text-center">
          <div class="text-3xl font-bold text-yellow-400 mb-1">{{ stats.pending }}</div>
          <div class="text-slate-400 text-sm">Pending Review</div>
        </div>
        <div class="bg-slate-800/50 border border-slate-700 rounded-xl p-6 text-center">
          <div class="text-3xl font-bold text-indigo-400 mb-1">{{ stats.total_users }}</div>
          <div class="text-slate-400 text-sm">Active Users</div>
        </div>
      </div>
    </section>

    <!-- Features -->
    <section class="px-6 lg:px-12 py-16 max-w-5xl mx-auto">
      <h2 class="text-3xl font-bold text-center mb-12">Everything you need for document governance</h2>
      <div class="grid md:grid-cols-2 gap-6">
        <div v-for="feature in features" :key="feature.title"
          class="bg-slate-800/30 border border-slate-700/50 rounded-xl p-6 hover:border-indigo-500/30 transition-colors">
          <div class="w-10 h-10 bg-indigo-500/15 rounded-lg flex items-center justify-center mb-4">
            <svg class="w-5 h-5 text-indigo-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" :d="feature.icon" />
            </svg>
          </div>
          <h3 class="font-semibold text-lg mb-2">{{ feature.title }}</h3>
          <p class="text-slate-400 text-sm leading-relaxed">{{ feature.desc }}</p>
        </div>
      </div>
    </section>

    <!-- Recent Approved Documents from API -->
    <section v-if="recentDocs.length" class="px-6 lg:px-12 py-12 max-w-5xl mx-auto">
      <h2 class="text-xl font-semibold mb-6 text-slate-300">Recently Approved Documents</h2>
      <div class="bg-slate-800/30 border border-slate-700/50 rounded-xl overflow-hidden">
        <div v-for="(doc, i) in recentDocs" :key="doc.id"
          :class="['flex items-center justify-between px-6 py-4', i < recentDocs.length - 1 ? 'border-b border-slate-700/50' : '']">
          <div>
            <div class="text-sm font-medium text-white">{{ doc.title }}</div>
            <div class="text-xs text-slate-500 mt-0.5">{{ doc.document_number }}</div>
          </div>
          <span class="text-xs bg-slate-700 text-slate-300 px-2 py-1 rounded font-medium capitalize">
            {{ typeLabel(doc.type) }}
          </span>
        </div>
      </div>
    </section>

    <!-- Workflow Steps -->
    <section class="px-6 lg:px-12 py-16 max-w-4xl mx-auto">
      <h2 class="text-3xl font-bold text-center mb-12">How the approval flow works</h2>
      <div class="relative">
        <div class="hidden lg:block absolute top-6 left-0 right-0 h-px bg-slate-700"></div>
        <div class="grid lg:grid-cols-4 gap-8 relative">
          <div v-for="(step, i) in ['Submit Document', 'Level 1 Review', 'Level 2+ Review', 'Final Approval']" :key="step"
            class="text-center">
            <div class="w-12 h-12 bg-indigo-600 rounded-full flex items-center justify-center mx-auto mb-4 relative z-10 text-lg font-bold">
              {{ i + 1 }}
            </div>
            <div class="font-medium text-sm text-white">{{ step }}</div>
          </div>
        </div>
      </div>
    </section>

    <!-- CTA -->
    <section class="px-6 lg:px-12 py-16 text-center border-t border-slate-800">
      <h2 class="text-3xl font-bold mb-4">Ready to streamline your approvals?</h2>
      <p class="text-slate-400 mb-8">Sign in with the demo account and explore the workflow right away.</p>
      <Link :href="route('login')" class="bg-indigo-600 hover:bg-indigo-500 text-white px-10 py-3 rounded-xl font-semibold transition-colors">
        Sign In
      </Link>
    </section>

    <!-- Footer -->
    <footer class="border-t border-slate-800 px-6 py-6 text-center text-slate-500 text-sm">
      DocFlow · Built with Laravel 12, Vue 3, Inertia.js · Domain Course 5 Final Project
    </footer>
  </div>
</template>
