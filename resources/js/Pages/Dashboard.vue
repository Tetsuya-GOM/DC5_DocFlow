<script setup>
import { Head, Link } from '@inertiajs/vue3'
import AppLayout from '@/Layouts/AppLayout.vue'
import Badge from '@/Components/Badge.vue'

const props = defineProps({
  stats: Object,
  recentDocuments: Array,
  recentActivity: Array,
})

const statusColor = (status) => ({
  draft: 'gray', pending: 'yellow', under_review: 'blue',
  approved: 'green', rejected: 'red', recalled: 'purple',
}[status] || 'gray')

const statusLabel = (status) => status?.replace('_', ' ').replace(/\b\w/g, l => l.toUpperCase())

const actionColor = (action) => ({
  approved: 'green', rejected: 'red', recalled: 'purple', requested_revision: 'yellow',
}[action] || 'gray')

const formatDate = (d) => d ? new Date(d).toLocaleDateString('en-PH', { month: 'short', day: 'numeric', year: 'numeric' }) : '—'
</script>

<template>
  <Head>
    <title>Dashboard — DocFlow</title>
    <meta name="description" content="DocFlow dashboard showing document statistics, pending approvals, and recent activity." />
    <meta name="keywords" content="dashboard, document workflow, approvals, DocFlow" />
  </Head>

  <AppLayout>
    <template #header>
      <h1 class="text-xl font-semibold text-gray-900">Dashboard</h1>
    </template>

    <!-- Stat Cards -->
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-8">
      <div class="bg-white rounded-xl border border-gray-200 p-5">
        <div class="text-2xl font-bold text-gray-900">{{ stats.totalDocuments }}</div>
        <div class="text-gray-500 text-sm mt-1">Total Documents</div>
      </div>
      <div class="bg-white rounded-xl border border-gray-200 p-5">
        <div class="text-2xl font-bold text-yellow-600">{{ stats.pendingApprovals }}</div>
        <div class="text-gray-500 text-sm mt-1">Pending Approvals</div>
      </div>
      <div class="bg-white rounded-xl border border-gray-200 p-5">
        <div class="text-2xl font-bold text-green-600">{{ stats.approvedToday }}</div>
        <div class="text-gray-500 text-sm mt-1">Approved Today</div>
      </div>
      <div class="bg-white rounded-xl border border-gray-200 p-5">
        <div class="text-2xl font-bold text-indigo-600">{{ stats.myPending }}</div>
        <div class="text-gray-500 text-sm mt-1">My Pending Actions</div>
      </div>
    </div>

    <div class="grid lg:grid-cols-5 gap-6">
      <!-- Recent Documents -->
      <div class="lg:col-span-3 bg-white rounded-xl border border-gray-200">
        <div class="px-5 py-4 border-b border-gray-100 flex items-center justify-between">
          <h2 class="font-semibold text-gray-900">Recent Documents</h2>
          <Link :href="route('documents.index')" class="text-indigo-600 text-sm hover:text-indigo-700">View all</Link>
        </div>
        <div v-if="recentDocuments.length === 0" class="px-5 py-8 text-center text-gray-400 text-sm">
          No documents yet.
        </div>
        <div v-else>
          <div v-for="doc in recentDocuments" :key="doc.id"
            class="px-5 py-3.5 border-b border-gray-50 last:border-0 flex items-center justify-between gap-4 hover:bg-gray-50 transition-colors">
            <div class="min-w-0">
              <Link :href="route('documents.show', doc.id)"
                class="text-sm font-medium text-gray-900 hover:text-indigo-600 truncate block">
                {{ doc.title }}
              </Link>
              <div class="text-xs text-gray-400 mt-0.5">{{ doc.document_number }} · {{ doc.submitter?.name }}</div>
            </div>
            <Badge :color="statusColor(doc.status)">{{ statusLabel(doc.status) }}</Badge>
          </div>
        </div>
      </div>

      <!-- Recent Activity -->
      <div class="lg:col-span-2 bg-white rounded-xl border border-gray-200">
        <div class="px-5 py-4 border-b border-gray-100">
          <h2 class="font-semibold text-gray-900">Recent Activity</h2>
        </div>
        <div v-if="recentActivity.length === 0" class="px-5 py-8 text-center text-gray-400 text-sm">
          No activity yet.
        </div>
        <div v-else class="divide-y divide-gray-50">
          <div v-for="log in recentActivity" :key="log.id" class="px-5 py-3">
            <div class="flex items-start gap-3">
              <div :class="['w-2 h-2 rounded-full mt-1.5 flex-shrink-0', {
                'bg-green-500': log.action === 'approved',
                'bg-red-500': log.action === 'rejected',
                'bg-purple-500': log.action === 'recalled',
                'bg-yellow-500': log.action === 'requested_revision',
              }]"></div>
              <div class="min-w-0">
                <div class="text-xs text-gray-900 font-medium truncate">
                  {{ log.approver?.name }} <span class="font-normal text-gray-500">{{ log.action }}</span>
                </div>
                <div class="text-xs text-gray-400 truncate">{{ log.document?.title }}</div>
                <div class="text-xs text-gray-300 mt-0.5">{{ formatDate(log.created_at) }}</div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Quick Actions -->
    <div class="mt-6 flex flex-wrap gap-3">
      <Link :href="route('documents.create')"
        class="bg-indigo-600 hover:bg-indigo-700 text-white text-sm px-5 py-2.5 rounded-lg font-medium transition-colors flex items-center gap-2">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
        </svg>
        New Document
      </Link>
      <Link :href="route('documents.index')"
        class="border border-gray-200 hover:border-gray-300 text-gray-700 text-sm px-5 py-2.5 rounded-lg font-medium transition-colors">
        Browse Documents
      </Link>
    </div>
  </AppLayout>
</template>
