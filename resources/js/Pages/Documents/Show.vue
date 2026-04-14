<script setup>
import { Head, Link, router, useForm } from '@inertiajs/vue3'
import { ref } from 'vue'
import AppLayout from '@/Layouts/AppLayout.vue'
import Badge from '@/Components/Badge.vue'

const props = defineProps({
  document: Object,
  canApprove: Boolean,
  canEdit: Boolean,
  canSubmit: Boolean,
  canRecall: Boolean,
})

const showApproveModal  = ref(false)
const showRejectModal   = ref(false)
const approveRemarks    = ref('')
const rejectRemarks     = ref('')

const statusColor   = (s) => ({ draft:'gray', pending:'yellow', under_review:'blue', approved:'green', rejected:'red', recalled:'purple' }[s] || 'gray')
const priorityColor = (p) => ({ low:'gray', normal:'blue', high:'orange', urgent:'red' }[p] || 'gray')
const statusLabel   = (s) => s?.replace('_', ' ').replace(/\b\w/g, l => l.toUpperCase())
const formatDate    = (d) => d ? new Date(d).toLocaleString('en-PH', { dateStyle: 'medium', timeStyle: 'short' }) : '—'
const actionColor   = (a) => ({ approved:'green', rejected:'red', recalled:'purple', requested_revision:'yellow' }[a] || 'gray')

function submitDocument() {
  if (confirm('Submit this document for approval?')) {
    router.post(route('documents.submit', props.document.id))
  }
}

function recallDocument() {
  if (confirm('Recall this document? It will be returned to draft status.')) {
    router.post(route('documents.recall', props.document.id))
  }
}

function deleteDocument() {
  if (confirm('Permanently delete this document?')) {
    router.delete(route('documents.destroy', props.document.id))
  }
}

function approveDocument() {
  router.post(route('approvals.approve', props.document.id), {
    remarks: approveRemarks.value,
  }, {
    onSuccess: () => { showApproveModal.value = false; approveRemarks.value = '' }
  })
}

function rejectDocument() {
  router.post(route('approvals.reject', props.document.id), {
    remarks: rejectRemarks.value,
  }, {
    onSuccess: () => { showRejectModal.value = false; rejectRemarks.value = '' }
  })
}

// Approval step display helper
function stepStatus(assignment) {
  if (assignment.status === 'approved') return 'approved'
  if (assignment.status === 'rejected') return 'rejected'
  if (assignment.level === props.document.current_level
    && ['pending', 'under_review'].includes(props.document.status)) return 'active'
  return 'waiting'
}
</script>

<template>
  <Head>
    <title>{{ document.title }} — DocFlow</title>
    <meta name="description" :content="`View and track document ${document.document_number}: ${document.title}`" />
    <meta name="keywords" content="document detail, approval status, audit trail, DocFlow" />
  </Head>

  <AppLayout>
    <template #header>
      <div class="flex items-center gap-3 flex-1">
        <Link :href="route('documents.index')" class="text-gray-400 hover:text-gray-600">
          <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
          </svg>
        </Link>
        <div class="flex-1 flex items-center gap-3 flex-wrap">
          <h1 class="text-xl font-semibold text-gray-900 truncate">{{ document.title }}</h1>
          <Badge :color="statusColor(document.status)">{{ statusLabel(document.status) }}</Badge>
          <Badge :color="priorityColor(document.priority)" class="capitalize">{{ document.priority }}</Badge>
        </div>
      </div>
    </template>

    <div class="grid lg:grid-cols-3 gap-6">

      <!-- Main info -->
      <div class="lg:col-span-2 space-y-5">

        <!-- Document Card -->
        <div class="bg-white border border-gray-200 rounded-xl p-6">
          <div class="grid grid-cols-2 gap-4 mb-5 text-sm">
            <div>
              <div class="text-gray-400 text-xs mb-1">Document Number</div>
              <div class="font-mono font-medium text-gray-800">{{ document.document_number }}</div>
            </div>
            <div>
              <div class="text-gray-400 text-xs mb-1">Type</div>
              <div class="capitalize text-gray-800">{{ document.type }}</div>
            </div>
            <div>
              <div class="text-gray-400 text-xs mb-1">Submitted By</div>
              <div class="text-gray-800">{{ document.submitter?.name }}</div>
            </div>
            <div>
              <div class="text-gray-400 text-xs mb-1">Submitted At</div>
              <div class="text-gray-800">{{ document.submitted_at ? formatDate(document.submitted_at) : 'Not yet submitted' }}</div>
            </div>
          </div>
          <div v-if="document.description">
            <div class="text-gray-400 text-xs mb-1">Description</div>
            <p class="text-sm text-gray-700 leading-relaxed">{{ document.description }}</p>
          </div>
          <div v-if="document.file_name" class="mt-4 flex items-center gap-2 bg-gray-50 rounded-lg px-4 py-3 text-sm">
            <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.172 7l-6.586 6.586a2 2 0 102.828 2.828l6.414-6.586a4 4 0 00-5.656-5.656l-6.415 6.585a6 6 0 108.486 8.486L20.5 13" />
            </svg>
            <span class="text-gray-600">{{ document.file_name }}</span>
          </div>
        </div>

        <!-- Approval Trail -->
        <div class="bg-white border border-gray-200 rounded-xl p-6">
          <h2 class="font-semibold text-gray-900 mb-5">Approval Trail</h2>
          <div class="relative">
            <div class="absolute left-4 top-0 bottom-0 w-px bg-gray-200"></div>
            <div class="space-y-5">
              <div v-for="log in document.approval_logs" :key="log.id" class="flex gap-4 pl-10 relative">
                <div :class="['absolute left-2 top-1 w-4 h-4 rounded-full border-2 border-white flex items-center justify-center', {
                  'bg-green-500': log.action === 'approved',
                  'bg-red-500': log.action === 'rejected',
                  'bg-purple-500': log.action === 'recalled',
                  'bg-yellow-500': log.action === 'requested_revision',
                }]"></div>
                <div class="flex-1">
                  <div class="text-sm font-medium text-gray-900">
                    {{ log.approver?.name }}
                    <span class="text-gray-400 font-normal"> — Level {{ log.level }}</span>
                  </div>
                  <div class="flex items-center gap-2 mt-0.5">
                    <Badge :color="actionColor(log.action)" size="xs">{{ log.action?.replace('_', ' ') }}</Badge>
                    <span class="text-xs text-gray-400">{{ formatDate(log.created_at) }}</span>
                  </div>
                  <p v-if="log.remarks" class="text-xs text-gray-500 mt-1 italic">"{{ log.remarks }}"</p>
                </div>
              </div>
              <div v-if="!document.approval_logs?.length" class="pl-10 text-sm text-gray-400">
                No approval actions yet.
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- Right panel -->
      <div class="space-y-5">

        <!-- Actions -->
        <div class="bg-white border border-gray-200 rounded-xl p-5">
          <h2 class="font-semibold text-gray-900 mb-4">Actions</h2>
          <div class="space-y-2">
            <!-- Submit -->
            <button v-if="canSubmit" @click="submitDocument"
              class="w-full bg-indigo-600 hover:bg-indigo-700 text-white text-sm py-2.5 rounded-lg font-medium transition-colors">
              Submit for Approval
            </button>
            <!-- Approve -->
            <button v-if="canApprove" @click="showApproveModal = true"
              class="w-full bg-green-600 hover:bg-green-700 text-white text-sm py-2.5 rounded-lg font-medium transition-colors">
              Approve Document
            </button>
            <!-- Reject -->
            <button v-if="canApprove" @click="showRejectModal = true"
              class="w-full bg-red-50 hover:bg-red-100 text-red-700 text-sm py-2.5 rounded-lg font-medium transition-colors border border-red-200">
              Reject Document
            </button>
            <!-- Edit -->
            <Link v-if="canEdit" :href="route('documents.edit', document.id)"
              class="w-full border border-gray-200 hover:border-gray-300 text-gray-700 text-sm py-2.5 rounded-lg font-medium transition-colors flex items-center justify-center">
              Edit Document
            </Link>
            <!-- Recall -->
            <button v-if="canRecall" @click="recallDocument"
              class="w-full text-purple-600 hover:text-purple-700 text-sm py-2.5 rounded-lg font-medium border border-purple-200 hover:bg-purple-50 transition-colors">
              Recall Document
            </button>
            <!-- Delete -->
            <button v-if="canEdit" @click="deleteDocument"
              class="w-full text-red-500 hover:text-red-600 text-sm py-2 font-medium">
              Delete Document
            </button>
          </div>
        </div>

        <!-- Approval Steps -->
        <div class="bg-white border border-gray-200 rounded-xl p-5">
          <h2 class="font-semibold text-gray-900 mb-4">Approval Steps</h2>
          <div class="space-y-3">
            <div v-for="assignment in document.approval_assignments" :key="assignment.id"
              class="flex items-center gap-3">
              <!-- Step indicator -->
              <div :class="['w-7 h-7 rounded-full flex items-center justify-center text-xs font-bold flex-shrink-0', {
                'bg-green-100 text-green-700': stepStatus(assignment) === 'approved',
                'bg-red-100 text-red-700':    stepStatus(assignment) === 'rejected',
                'bg-indigo-600 text-white':   stepStatus(assignment) === 'active',
                'bg-gray-100 text-gray-400':  stepStatus(assignment) === 'waiting',
              }]">
                <svg v-if="stepStatus(assignment) === 'approved'" class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                  <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd" />
                </svg>
                <svg v-else-if="stepStatus(assignment) === 'rejected'" class="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 20 20">
                  <path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd" />
                </svg>
                <span v-else>{{ assignment.level }}</span>
              </div>
              <div class="flex-1 min-w-0">
                <div class="text-sm font-medium text-gray-800 truncate">{{ assignment.approver?.name }}</div>
                <div class="text-xs text-gray-400 capitalize">{{ stepStatus(assignment) }}</div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Approve Modal -->
    <div v-if="showApproveModal" class="fixed inset-0 z-50 flex items-center justify-center bg-black/40 p-4">
      <div class="bg-white rounded-xl shadow-xl w-full max-w-md p-6">
        <h3 class="font-semibold text-gray-900 mb-4">Approve Document</h3>
        <p class="text-sm text-gray-500 mb-4">Add remarks (optional) and confirm your approval.</p>
        <textarea v-model="approveRemarks" rows="3" placeholder="Add remarks..."
          class="w-full border border-gray-200 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-green-500 mb-4 resize-none" />
        <div class="flex gap-3">
          <button @click="approveDocument"
            class="flex-1 bg-green-600 hover:bg-green-700 text-white py-2.5 rounded-lg text-sm font-medium transition-colors">
            Confirm Approval
          </button>
          <button @click="showApproveModal = false"
            class="flex-1 border border-gray-200 text-gray-600 py-2.5 rounded-lg text-sm font-medium hover:bg-gray-50 transition-colors">
            Cancel
          </button>
        </div>
      </div>
    </div>

    <!-- Reject Modal -->
    <div v-if="showRejectModal" class="fixed inset-0 z-50 flex items-center justify-center bg-black/40 p-4">
      <div class="bg-white rounded-xl shadow-xl w-full max-w-md p-6">
        <h3 class="font-semibold text-gray-900 mb-4">Reject Document</h3>
        <p class="text-sm text-gray-500 mb-4">Rejection reason is required.</p>
        <textarea v-model="rejectRemarks" rows="3" placeholder="State the reason for rejection (required)..."
          class="w-full border border-gray-200 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-red-500 mb-4 resize-none" />
        <div class="flex gap-3">
          <button @click="rejectDocument" :disabled="rejectRemarks.trim().length < 10"
            class="flex-1 bg-red-600 hover:bg-red-700 disabled:opacity-50 text-white py-2.5 rounded-lg text-sm font-medium transition-colors">
            Confirm Rejection
          </button>
          <button @click="showRejectModal = false"
            class="flex-1 border border-gray-200 text-gray-600 py-2.5 rounded-lg text-sm font-medium hover:bg-gray-50 transition-colors">
            Cancel
          </button>
        </div>
      </div>
    </div>
  </AppLayout>
</template>
