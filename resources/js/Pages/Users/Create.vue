<script setup>
import { Head, Link, useForm } from '@inertiajs/vue3'
import AppLayout from '@/Layouts/AppLayout.vue'

const form = useForm({
  name: '',
  email: '',
  password: '',
  password_confirmation: '',
  role: 'submitter',
  department: '',
})

function submit() {
  form.post(route('users.store'))
}
</script>

<template>
  <Head>
    <title>Create User — DocFlow</title>
    <meta name="description" content="Create a new user account in DocFlow." />
    <meta name="keywords" content="create user, admin, DocFlow" />
  </Head>

  <AppLayout>
    <template #header>
      <div class="flex items-center gap-3">
        <Link :href="route('users.index')" class="text-gray-400 hover:text-gray-600">
          <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
          </svg>
        </Link>
        <h1 class="text-xl font-semibold text-gray-900">Create User</h1>
      </div>
    </template>

    <form @submit.prevent="submit" class="max-w-xl">
      <div class="bg-white border border-gray-200 rounded-xl p-6 space-y-4">

        <div>
          <label class="block text-sm font-medium text-gray-700 mb-1.5">Full Name *</label>
          <input v-model="form.name" type="text"
            class="w-full border border-gray-200 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500"
            :class="{ 'border-red-400': form.errors.name }" />
          <div v-if="form.errors.name" class="text-red-500 text-xs mt-1">{{ form.errors.name }}</div>
        </div>

        <div>
          <label class="block text-sm font-medium text-gray-700 mb-1.5">Email Address *</label>
          <input v-model="form.email" type="email"
            class="w-full border border-gray-200 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500"
            :class="{ 'border-red-400': form.errors.email }" />
          <div v-if="form.errors.email" class="text-red-500 text-xs mt-1">{{ form.errors.email }}</div>
        </div>

        <div class="grid grid-cols-2 gap-4">
          <div>
            <label class="block text-sm font-medium text-gray-700 mb-1.5">Role *</label>
            <select v-model="form.role"
              class="w-full border border-gray-200 rounded-lg px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500">
              <option value="submitter">Submitter</option>
              <option value="approver">Approver</option>
              <option value="admin">Admin</option>
            </select>
          </div>
          <div>
            <label class="block text-sm font-medium text-gray-700 mb-1.5">Department</label>
            <input v-model="form.department" type="text"
              class="w-full border border-gray-200 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500" />
          </div>
        </div>

        <div>
          <label class="block text-sm font-medium text-gray-700 mb-1.5">Password *</label>
          <input v-model="form.password" type="password"
            class="w-full border border-gray-200 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500"
            :class="{ 'border-red-400': form.errors.password }" />
          <div v-if="form.errors.password" class="text-red-500 text-xs mt-1">{{ form.errors.password }}</div>
        </div>

        <div>
          <label class="block text-sm font-medium text-gray-700 mb-1.5">Confirm Password *</label>
          <input v-model="form.password_confirmation" type="password"
            class="w-full border border-gray-200 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500" />
        </div>

        <div class="flex gap-4 pt-2">
          <button type="submit" :disabled="form.processing"
            class="bg-indigo-600 hover:bg-indigo-700 disabled:opacity-60 text-white px-6 py-2.5 rounded-lg font-medium text-sm transition-colors">
            {{ form.processing ? 'Creating...' : 'Create User' }}
          </button>
          <Link :href="route('users.index')" class="text-sm text-gray-500 hover:text-gray-700 py-2.5">Cancel</Link>
        </div>
      </div>
    </form>
  </AppLayout>
</template>
