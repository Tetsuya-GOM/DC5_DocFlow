<script setup>
import { Head, Link, useForm } from '@inertiajs/vue3'
import AppLayout from '@/Layouts/AppLayout.vue'

const props = defineProps({
  approvers: Array,
})

const form = useForm({
  title: '',
  description: '',
  type: 'memo',
  priority: 'normal',
  required_levels: 2,
  approvers: [],   // array of user IDs ordered by level
  file: null,
})

function addApprover(id) {
  const numId = Number(id)
  if (!form.approvers.includes(numId)) {
    form.approvers.push(numId)
  }
}

function removeApprover(index) {
  form.approvers.splice(index, 1)
}

function moveUp(index) {
  if (index === 0) return
  const tmp = form.approvers[index]
  form.approvers[index] = form.approvers[index - 1]
  form.approvers[index - 1] = tmp
}

function moveDown(index) {
  if (index === form.approvers.length - 1) return
  const tmp = form.approvers[index]
  form.approvers[index] = form.approvers[index + 1]
  form.approvers[index + 1] = tmp
}

function getApproverName(id) {
  return props.approvers.find(a => a.id === id)?.name || '—'
}

function submit() {
  form.post(route('documents.store'), {
    forceFormData: true, // required for file upload
  })
}
</script>

<template>
  <Head>
    <title>Create Document — DocFlow</title>
    <meta name="description" content="Submit a new document for multi-level approval review in DocFlow." />
    <meta name="keywords" content="create document, submit, approval, DocFlow" />
  </Head>

  <AppLayout>
    <template #header>
      <div class="flex items-center gap-3">
        <Link :href="route('documents.index')" class="text-gray-400 hover:text-gray-600">
          <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
          </svg>
        </Link>
        <h1 class="text-xl font-semibold text-gray-900">Create Document</h1>
      </div>
    </template>

    <form @submit.prevent="submit" class="max-w-3xl">
      <div class="space-y-6">

        <!-- Basic Info -->
        <div class="bg-white border border-gray-200 rounded-xl p-6">
          <h2 class="font-semibold text-gray-900 mb-5">Document Information</h2>

          <!-- Title -->
          <div class="mb-4">
            <label class="block text-sm font-medium text-gray-700 mb-1.5">Title <span class="text-red-500">*</span></label>
            <input v-model="form.title" type="text" placeholder="Enter document title..."
              class="w-full border border-gray-200 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500"
              :class="{ 'border-red-400': form.errors.title }" />
            <div v-if="form.errors.title" class="text-red-500 text-xs mt-1">{{ form.errors.title }}</div>
          </div>

          <!-- Description -->
          <div class="mb-4">
            <label class="block text-sm font-medium text-gray-700 mb-1.5">Description</label>
            <textarea v-model="form.description" rows="3" placeholder="Briefly describe the purpose of this document..."
              class="w-full border border-gray-200 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 resize-none" />
          </div>

          <!-- Type + Priority -->
          <div class="grid grid-cols-2 gap-4 mb-4">
            <div>
              <label class="block text-sm font-medium text-gray-700 mb-1.5">Type <span class="text-red-500">*</span></label>
              <select v-model="form.type"
                class="w-full border border-gray-200 rounded-lg px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500">
                <option value="memo">Memo</option>
                <option value="report">Report</option>
                <option value="request">Request</option>
                <option value="contract">Contract</option>
                <option value="policy">Policy</option>
              </select>
            </div>
            <div>
              <label class="block text-sm font-medium text-gray-700 mb-1.5">Priority <span class="text-red-500">*</span></label>
              <select v-model="form.priority"
                class="w-full border border-gray-200 rounded-lg px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500">
                <option value="low">Low</option>
                <option value="normal">Normal</option>
                <option value="high">High</option>
                <option value="urgent">Urgent</option>
              </select>
            </div>
          </div>

          <!-- Approval Levels -->
          <div class="mb-4">
            <label class="block text-sm font-medium text-gray-700 mb-1.5">Required Approval Levels</label>
            <select v-model="form.required_levels"
              class="border border-gray-200 rounded-lg px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500">
              <option :value="1">1 Level</option>
              <option :value="2">2 Levels</option>
              <option :value="3">3 Levels</option>
            </select>
          </div>

          <!-- File Upload -->
          <div>
            <label class="block text-sm font-medium text-gray-700 mb-1.5">Attach File</label>
            <input type="file" @change="e => form.file = e.target.files[0]"
              accept=".pdf,.doc,.docx,.xlsx,.xls,.png,.jpg"
              class="block w-full text-sm text-gray-600 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-medium file:bg-indigo-50 file:text-indigo-600 hover:file:bg-indigo-100" />
            <p class="text-xs text-gray-400 mt-1">PDF, DOC, DOCX, XLSX, PNG, JPG up to 10MB</p>
          </div>
        </div>

        <!-- Approvers -->
        <div class="bg-white border border-gray-200 rounded-xl p-6">
          <h2 class="font-semibold text-gray-900 mb-1">Approval Chain <span class="text-red-500">*</span></h2>
          <p class="text-sm text-gray-500 mb-5">Add approvers in order. Level 1 approves first, then Level 2, and so on.</p>

          <div v-if="form.errors.approvers" class="text-red-500 text-xs mb-3">{{ form.errors.approvers }}</div>

          <!-- Selected approvers list -->
          <div v-if="form.approvers.length" class="mb-4 space-y-2">
            <div v-for="(id, index) in form.approvers" :key="id"
              class="flex items-center gap-3 bg-indigo-50 border border-indigo-100 rounded-lg px-4 py-2.5">
              <div class="w-6 h-6 bg-indigo-600 text-white text-xs rounded-full flex items-center justify-center font-bold flex-shrink-0">
                {{ index + 1 }}
              </div>
              <div class="flex-1 text-sm font-medium text-gray-800">{{ getApproverName(id) }}</div>
              <div class="flex gap-1">
                <button type="button" @click="moveUp(index)" :disabled="index === 0"
                  class="p-1 text-gray-400 hover:text-gray-600 disabled:opacity-30">
                  <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 15l7-7 7 7" />
                  </svg>
                </button>
                <button type="button" @click="moveDown(index)" :disabled="index === form.approvers.length - 1"
                  class="p-1 text-gray-400 hover:text-gray-600 disabled:opacity-30">
                  <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                  </svg>
                </button>
                <button type="button" @click="removeApprover(index)" class="p-1 text-red-400 hover:text-red-600">
                  <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                  </svg>
                </button>
              </div>
            </div>
          </div>

          <!-- Add approver dropdown -->
          <div>
            <label class="block text-sm text-gray-600 mb-1.5">Add an approver</label>
            <select @change="e => { addApprover(e.target.value); e.target.value = '' }"
              class="w-full border border-gray-200 rounded-lg px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500">
              <option value="">— Select an approver —</option>
              <option v-for="a in approvers" :key="a.id" :value="a.id"
                :disabled="form.approvers.includes(a.id)">
                {{ a.name }} ({{ a.department || a.role }})
              </option>
            </select>
          </div>
        </div>

        <!-- Submit -->
        <div class="flex items-center gap-4">
          <button type="submit" :disabled="form.processing"
            class="bg-indigo-600 hover:bg-indigo-700 disabled:opacity-60 text-white px-6 py-2.5 rounded-lg font-medium text-sm transition-colors">
            {{ form.processing ? 'Creating...' : 'Create Document' }}
          </button>
          <Link :href="route('documents.index')" class="text-sm text-gray-500 hover:text-gray-700">Cancel</Link>
        </div>
      </div>
    </form>
  </AppLayout>
</template>
