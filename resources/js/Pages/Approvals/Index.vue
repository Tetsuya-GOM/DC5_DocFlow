<script setup>
import { Head, Link } from '@inertiajs/vue3'
import AppLayout from '@/Layouts/AppLayout.vue'
import Badge from '@/Components/Badge.vue'

const props = defineProps({
  pendingApprovals:   Array,
  completedApprovals: Array,
})

const priorityColor = (p) => ({ low:'gray', normal:'blue', high:'orange', urgent:'red' }[p] || 'gray')
const actionColor   = (a) => ({ approved:'green', rejected:'red', recalled:'purple', requested_revision:'yellow' }[a] || 'gray')
const formatDate    = (d) => d ? new Date(d).toLocaleDateString('en-PH', { month: 'short', day: 'numeric', year: 'numeric' }) : '—'
const typeLabel     = (t) => t?.charAt(0).toUpperCase() + t?.slice(1)
</script>

<template>
  <Head>
    <title>Approvals — DocFlow</title>
    <meta name="description" content="Review and act on documents awaiting your approval in DocFlow." />
    <meta name="keywords" content="approvals, review, pending, DocFlow" />
  </Head>

  <AppLayout>
    <template #header>
      <h1 class="text-xl font-semibold text-gray-900">My Approval Queue</h1>
    </template>

    <!-- Pending Approvals -->
    <div class="mb-8">
      <div class="flex items-center gap-3 mb-4">
        <h2 class="font-semibold text-gray-900">Awaiting Your Action</h2>
        <span v-if="pendingApprovals.length"
          class="bg-indigo-100 text-indigo-700 text-xs font-bold px-2 py-0.5 rounded-full">
          {{ pendingApprovals.length }}
        </span>
      </div>

      <div v-if="!pendingApprovals.length"
        class="bg-white border border-gray-200 rounded-xl py-14 text-center">
        <svg class="w-12 h-12 mx-auto mb-3 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
            d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4" />
        </svg>
        <p class="text-gray-400 text-sm">No documents awaiting your approval.</p>
      </div>

      <div v-else class="space-y-3">
        <div v-for="doc in pendingApprovals" :key="doc.id"
          class="bg-white border border-gray-200 hover:border-indigo-300 rounded-xl p-5 transition-colors">
          <div class="flex items-start justify-between gap-4 flex-wrap">
            <div class="flex-1 min-w-0">
              <div class="flex items-center gap-2 flex-wrap mb-1">
                <Link :href="route('documents.show', doc.id)"
                  class="font-semibold text-gray-900 hover:text-indigo-600 transition-colors">
                  {{ doc.title }}
                </Link>
                <Badge :color="priorityColor(doc.priority)" class="capitalize">{{ doc.priority }}</Badge>
              </div>
              <div class="text-xs text-gray-400">
                {{ doc.document_number }} · {{ typeLabel(doc.type) }} · Submitted by {{ doc.submitter?.name }}
              </div>
              <p v-if="doc.description" class="text-sm text-gray-500 mt-2 line-clamp-2">{{ doc.description }}</p>

              <!-- Approval progress -->
              <div class="flex items-center gap-2 mt-3">
                <div class="flex gap-1">
                  <div v-for="a in doc.approval_assignments" :key="a.id"
                    :class="['w-6 h-1.5 rounded-full', {
                      'bg-green-500': a.status === 'approved',
                      'bg-red-500':   a.status === 'rejected',
                      'bg-indigo-500': a.level === doc.current_level,
                      'bg-gray-200':  a.status === 'pending' && a.level !== doc.current_level,
                    }]"></div>
                </div>
                <span class="text-xs text-gray-400">Level {{ doc.current_level }} of {{ doc.required_levels }}</span>
              </div>
            </div>

            <!-- Action buttons -->
            <div class="flex gap-2 flex-shrink-0">
              <Link :href="route('documents.show', doc.id)"
                class="border border-indigo-200 text-indigo-700 text-sm px-4 py-2 rounded-lg font-medium hover:bg-indigo-50 transition-colors">
                Review &amp; Act
              </Link>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Completed -->
    <div>
      <h2 class="font-semibold text-gray-900 mb-4">Recent Actions</h2>
      <div v-if="!completedApprovals.length" class="text-sm text-gray-400">No approval actions recorded yet.</div>
      <div v-else class="bg-white border border-gray-200 rounded-xl overflow-hidden">
        <div v-for="(log, i) in completedApprovals" :key="log.id"
          :class="['flex items-center gap-4 px-5 py-3.5', i < completedApprovals.length - 1 ? 'border-b border-gray-100' : '']">
          <div :class="['w-2 h-2 rounded-full flex-shrink-0', {
            'bg-green-500': log.action === 'approved',
            'bg-red-500':   log.action === 'rejected',
            'bg-purple-500': log.action === 'recalled',
          }]"></div>
          <div class="flex-1 min-w-0">
            <Link :href="route('documents.show', log.document?.id)"
              class="text-sm font-medium text-gray-800 hover:text-indigo-600 truncate block">
              {{ log.document?.title }}
            </Link>
            <div class="text-xs text-gray-400">{{ log.document?.document_number }}</div>
          </div>
          <Badge :color="actionColor(log.action)" class="capitalize flex-shrink-0">
            {{ log.action?.replace('_', ' ') }}
          </Badge>
          <span class="text-xs text-gray-400 flex-shrink-0">{{ formatDate(log.created_at) }}</span>
        </div>
      </div>
    </div>
  </AppLayout>
</template>
