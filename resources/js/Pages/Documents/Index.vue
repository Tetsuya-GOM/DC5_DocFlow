<script setup>
import { Head, Link, router } from '@inertiajs/vue3'
import { ref, watch } from 'vue'
import AppLayout from '@/Layouts/AppLayout.vue'
import Badge from '@/Components/Badge.vue'

const props = defineProps({
  documents: Object,
  stats: Object,
  filters: Object,
})

const search   = ref(props.filters?.search || '')
const status   = ref(props.filters?.status || '')
const type     = ref(props.filters?.type || '')
const priority = ref(props.filters?.priority || '')

// Debounce search
let searchTimer = null
watch(search, (val) => {
  clearTimeout(searchTimer)
  searchTimer = setTimeout(() => applyFilters(), 400)
})
watch([status, type, priority], () => applyFilters())

function applyFilters() {
  router.get(route('documents.index'), {
    search: search.value || undefined,
    status: status.value || undefined,
    type: type.value || undefined,
    priority: priority.value || undefined,
  }, { preserveState: true, replace: true })
}

function clearFilters() {
  search.value = ''
  status.value = ''
  type.value = ''
  priority.value = ''
}

const statusColor = (s) => ({ draft:'gray', pending:'yellow', under_review:'blue', approved:'green', rejected:'red', recalled:'purple' }[s] || 'gray')
const priorityColor = (p) => ({ low:'gray', normal:'blue', high:'orange', urgent:'red' }[p] || 'gray')
const statusLabel = (s) => s?.replace('_', ' ').replace(/\b\w/g, l => l.toUpperCase())
const formatDate = (d) => d ? new Date(d).toLocaleDateString('en-PH', { month: 'short', day: 'numeric', year: 'numeric' }) : '—'

function deleteDocument(doc) {
  if (confirm(`Delete "${doc.title}"? This cannot be undone.`)) {
    router.delete(route('documents.destroy', doc.id))
  }
}
</script>

<template>
  <Head>
    <title>Documents — DocFlow</title>
    <meta name="description" content="Manage and track all your documents in the DocFlow approval workflow system." />
    <meta name="keywords" content="documents, approval, workflow, manage, DocFlow" />
  </Head>

  <AppLayout>
    <template #header>
      <h1 class="text-xl font-semibold text-gray-900">Documents</h1>
    </template>

    <!-- Stats row -->
    <div class="grid grid-cols-4 gap-3 mb-6">
      <div class="bg-white border border-gray-200 rounded-lg px-4 py-3 text-center">
        <div class="text-lg font-bold text-gray-800">{{ stats.total }}</div>
        <div class="text-xs text-gray-400">Total</div>
      </div>
      <div class="bg-white border border-gray-200 rounded-lg px-4 py-3 text-center">
        <div class="text-lg font-bold text-yellow-600">{{ stats.pending }}</div>
        <div class="text-xs text-gray-400">Pending</div>
      </div>
      <div class="bg-white border border-gray-200 rounded-lg px-4 py-3 text-center">
        <div class="text-lg font-bold text-green-600">{{ stats.approved }}</div>
        <div class="text-xs text-gray-400">Approved</div>
      </div>
      <div class="bg-white border border-gray-200 rounded-lg px-4 py-3 text-center">
        <div class="text-lg font-bold text-red-600">{{ stats.rejected }}</div>
        <div class="text-xs text-gray-400">Rejected</div>
      </div>
    </div>

    <!-- Filters & Action -->
    <div class="bg-white border border-gray-200 rounded-xl p-4 mb-4 flex flex-wrap gap-3 items-center justify-between">
      <div class="flex flex-wrap gap-3 flex-1">
        <!-- Search -->
        <div class="relative">
          <svg class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
          </svg>
          <input v-model="search" type="text" placeholder="Search documents..."
            class="pl-9 pr-4 py-2 border border-gray-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 w-56" />
        </div>

        <!-- Status filter -->
        <select v-model="status" class="border border-gray-200 rounded-lg text-sm px-3 py-2 focus:outline-none focus:ring-2 focus:ring-indigo-500">
          <option value="">All Statuses</option>
          <option value="draft">Draft</option>
          <option value="pending">Pending</option>
          <option value="under_review">Under Review</option>
          <option value="approved">Approved</option>
          <option value="rejected">Rejected</option>
        </select>

        <!-- Type filter -->
        <select v-model="type" class="border border-gray-200 rounded-lg text-sm px-3 py-2 focus:outline-none focus:ring-2 focus:ring-indigo-500">
          <option value="">All Types</option>
          <option value="memo">Memo</option>
          <option value="report">Report</option>
          <option value="request">Request</option>
          <option value="contract">Contract</option>
          <option value="policy">Policy</option>
        </select>

        <!-- Priority filter -->
        <select v-model="priority" class="border border-gray-200 rounded-lg text-sm px-3 py-2 focus:outline-none focus:ring-2 focus:ring-indigo-500">
          <option value="">All Priorities</option>
          <option value="urgent">Urgent</option>
          <option value="high">High</option>
          <option value="normal">Normal</option>
          <option value="low">Low</option>
        </select>

        <button v-if="search || status || type || priority" @click="clearFilters"
          class="text-sm text-gray-400 hover:text-gray-600 flex items-center gap-1">
          <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
          </svg>
          Clear
        </button>
      </div>

      <Link :href="route('documents.create')"
        class="bg-indigo-600 hover:bg-indigo-700 text-white text-sm px-4 py-2 rounded-lg font-medium transition-colors flex items-center gap-2 flex-shrink-0">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
        </svg>
        New Document
      </Link>
    </div>

    <!-- Table -->
    <div class="bg-white border border-gray-200 rounded-xl overflow-hidden">
      <div v-if="documents.data.length === 0" class="py-16 text-center text-gray-400">
        <svg class="w-12 h-12 mx-auto mb-3 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
            d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
        </svg>
        <p class="text-sm">No documents found.</p>
        <Link :href="route('documents.create')" class="text-indigo-600 text-sm mt-2 inline-block hover:underline">Create your first document</Link>
      </div>

      <table v-else class="w-full text-sm">
        <thead class="bg-gray-50 border-b border-gray-200">
          <tr>
            <th class="text-left px-5 py-3 text-xs font-medium text-gray-500 uppercase tracking-wider">Document</th>
            <th class="text-left px-4 py-3 text-xs font-medium text-gray-500 uppercase tracking-wider hidden md:table-cell">Type</th>
            <th class="text-left px-4 py-3 text-xs font-medium text-gray-500 uppercase tracking-wider hidden lg:table-cell">Priority</th>
            <th class="text-left px-4 py-3 text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
            <th class="text-left px-4 py-3 text-xs font-medium text-gray-500 uppercase tracking-wider hidden lg:table-cell">Submitted By</th>
            <th class="text-left px-4 py-3 text-xs font-medium text-gray-500 uppercase tracking-wider hidden xl:table-cell">Date</th>
            <th class="text-right px-5 py-3 text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-gray-100">
          <tr v-for="doc in documents.data" :key="doc.id" class="hover:bg-gray-50 transition-colors">
            <td class="px-5 py-3.5">
              <Link :href="route('documents.show', doc.id)" class="font-medium text-gray-900 hover:text-indigo-600 block">
                {{ doc.title }}
              </Link>
              <div class="text-xs text-gray-400">{{ doc.document_number }}</div>
            </td>
            <td class="px-4 py-3.5 hidden md:table-cell">
              <span class="capitalize text-gray-600">{{ doc.type }}</span>
            </td>
            <td class="px-4 py-3.5 hidden lg:table-cell">
              <Badge :color="priorityColor(doc.priority)" class="capitalize">{{ doc.priority }}</Badge>
            </td>
            <td class="px-4 py-3.5">
              <Badge :color="statusColor(doc.status)">{{ statusLabel(doc.status) }}</Badge>
            </td>
            <td class="px-4 py-3.5 text-gray-500 hidden lg:table-cell">{{ doc.submitter?.name }}</td>
            <td class="px-4 py-3.5 text-gray-400 text-xs hidden xl:table-cell">{{ formatDate(doc.created_at) }}</td>
            <td class="px-5 py-3.5 text-right">
              <div class="flex items-center justify-end gap-2">
                <Link :href="route('documents.show', doc.id)"
                  class="text-xs text-indigo-600 hover:text-indigo-700 font-medium">View</Link>
                <Link v-if="doc.status === 'draft'" :href="route('documents.edit', doc.id)"
                  class="text-xs text-gray-500 hover:text-gray-700 font-medium">Edit</Link>
                <button v-if="doc.status === 'draft'" @click="deleteDocument(doc)"
                  class="text-xs text-red-500 hover:text-red-700 font-medium">Delete</button>
              </div>
            </td>
          </tr>
        </tbody>
      </table>

      <!-- Pagination -->
      <div v-if="documents.last_page > 1" class="px-5 py-4 border-t border-gray-100 flex items-center justify-between text-sm text-gray-500">
        <div>Showing {{ documents.from }}–{{ documents.to }} of {{ documents.total }}</div>
        <div class="flex gap-2">
          <Link v-if="documents.prev_page_url" :href="documents.prev_page_url"
            class="px-3 py-1.5 border border-gray-200 rounded hover:bg-gray-50">Prev</Link>
          <Link v-if="documents.next_page_url" :href="documents.next_page_url"
            class="px-3 py-1.5 border border-gray-200 rounded hover:bg-gray-50">Next</Link>
        </div>
      </div>
    </div>
  </AppLayout>
</template>
