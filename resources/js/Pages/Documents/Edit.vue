<script setup>
import { Head, Link, useForm } from '@inertiajs/vue3'
import AppLayout from '@/Layouts/AppLayout.vue'

const props = defineProps({
  document: Object,
  approvers: Array,
})

const form = useForm({
  title:           props.document.title,
  description:     props.document.description || '',
  type:            props.document.type,
  priority:        props.document.priority,
  required_levels: props.document.required_levels,
  approvers:       props.document.approval_assignments?.map(a => a.approver_id) || [],
  file:            null,
  _method:         'PUT',
})

function addApprover(id) {
  const numId = Number(id)
  if (!form.approvers.includes(numId)) form.approvers.push(numId)
}
function removeApprover(index) { form.approvers.splice(index, 1) }
function getApproverName(id)   { return props.approvers.find(a => a.id === id)?.name || '—' }

function submit() {
  form.post(route('documents.update', props.document.id), { forceFormData: true })
}
</script>

<template>
  <Head>
    <title>Edit {{ document.title }} — DocFlow</title>
    <meta name="description" :content="`Edit document ${document.document_number} in DocFlow.`" />
    <meta name="keywords" content="edit document, update, DocFlow" />
  </Head>

  <AppLayout>
    <template #header>
      <div class="flex items-center gap-3">
        <Link :href="route('documents.show', document.id)" class="text-gray-400 hover:text-gray-600">
          <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
          </svg>
        </Link>
        <h1 class="text-xl font-semibold text-gray-900">Edit Document</h1>
      </div>
    </template>

    <form @submit.prevent="submit" class="max-w-3xl">
      <div class="bg-amber-50 border border-amber-200 text-amber-800 text-sm px-4 py-3 rounded-lg mb-5 flex items-center gap-2">
        <svg class="w-4 h-4 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
          <path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd" />
        </svg>
        Editing is only allowed while the document is in Draft status.
      </div>

      <div class="space-y-6">
        <div class="bg-white border border-gray-200 rounded-xl p-6">
          <h2 class="font-semibold text-gray-900 mb-5">Document Information</h2>

          <div class="mb-4">
            <label class="block text-sm font-medium text-gray-700 mb-1.5">Title *</label>
            <input v-model="form.title" type="text"
              class="w-full border border-gray-200 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500"
              :class="{ 'border-red-400': form.errors.title }" />
            <div v-if="form.errors.title" class="text-red-500 text-xs mt-1">{{ form.errors.title }}</div>
          </div>

          <div class="mb-4">
            <label class="block text-sm font-medium text-gray-700 mb-1.5">Description</label>
            <textarea v-model="form.description" rows="3"
              class="w-full border border-gray-200 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 resize-none" />
          </div>

          <div class="grid grid-cols-2 gap-4 mb-4">
            <div>
              <label class="block text-sm font-medium text-gray-700 mb-1.5">Type *</label>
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
              <label class="block text-sm font-medium text-gray-700 mb-1.5">Priority *</label>
              <select v-model="form.priority"
                class="w-full border border-gray-200 rounded-lg px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500">
                <option value="low">Low</option>
                <option value="normal">Normal</option>
                <option value="high">High</option>
                <option value="urgent">Urgent</option>
              </select>
            </div>
          </div>

          <div class="mb-4">
            <label class="block text-sm font-medium text-gray-700 mb-1.5">Required Levels</label>
            <select v-model="form.required_levels"
              class="border border-gray-200 rounded-lg px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500">
              <option :value="1">1 Level</option>
              <option :value="2">2 Levels</option>
              <option :value="3">3 Levels</option>
            </select>
          </div>

          <div>
            <label class="block text-sm font-medium text-gray-700 mb-1.5">Replace Attachment</label>
            <input type="file" @change="e => form.file = e.target.files[0]"
              accept=".pdf,.doc,.docx,.xlsx,.xls,.png,.jpg"
              class="block w-full text-sm text-gray-600 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-medium file:bg-indigo-50 file:text-indigo-600 hover:file:bg-indigo-100" />
          </div>
        </div>

        <div class="bg-white border border-gray-200 rounded-xl p-6">
          <h2 class="font-semibold text-gray-900 mb-4">Approval Chain *</h2>
          <div v-if="form.approvers.length" class="mb-4 space-y-2">
            <div v-for="(id, index) in form.approvers" :key="id"
              class="flex items-center gap-3 bg-indigo-50 border border-indigo-100 rounded-lg px-4 py-2.5">
              <div class="w-6 h-6 bg-indigo-600 text-white text-xs rounded-full flex items-center justify-center font-bold">{{ index + 1 }}</div>
              <div class="flex-1 text-sm font-medium text-gray-800">{{ getApproverName(id) }}</div>
              <button type="button" @click="removeApprover(index)" class="p-1 text-red-400 hover:text-red-600">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                </svg>
              </button>
            </div>
          </div>
          <select @change="e => { addApprover(e.target.value); e.target.value = '' }"
            class="w-full border border-gray-200 rounded-lg px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500">
            <option value="">— Add an approver —</option>
            <option v-for="a in approvers" :key="a.id" :value="a.id" :disabled="form.approvers.includes(a.id)">
              {{ a.name }} ({{ a.department || a.role }})
            </option>
          </select>
        </div>

        <div class="flex items-center gap-4">
          <button type="submit" :disabled="form.processing"
            class="bg-indigo-600 hover:bg-indigo-700 disabled:opacity-60 text-white px-6 py-2.5 rounded-lg font-medium text-sm transition-colors">
            {{ form.processing ? 'Saving...' : 'Save Changes' }}
          </button>
          <Link :href="route('documents.show', document.id)" class="text-sm text-gray-500 hover:text-gray-700">Cancel</Link>
        </div>
      </div>
    </form>
  </AppLayout>
</template>
