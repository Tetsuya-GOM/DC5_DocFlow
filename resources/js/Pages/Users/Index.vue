<script setup>
import { Head, Link, router } from '@inertiajs/vue3'
import AppLayout from '@/Layouts/AppLayout.vue'
import Badge from '@/Components/Badge.vue'

const props = defineProps({
  users: Object,
})

const roleColor = (r) => ({ admin:'red', approver:'indigo', submitter:'gray' }[r] || 'gray')

function deleteUser(user) {
  if (confirm(`Delete user "${user.name}"? This cannot be undone.`)) {
    router.delete(route('users.destroy', user.id))
  }
}
</script>

<template>
  <Head>
    <title>Users — DocFlow</title>
    <meta name="description" content="Manage system users, roles, and departments in DocFlow." />
    <meta name="keywords" content="users, admin, roles, manage, DocFlow" />
  </Head>

  <AppLayout>
    <template #header>
      <div class="flex items-center justify-between w-full">
        <h1 class="text-xl font-semibold text-gray-900">User Management</h1>
        <Link :href="route('users.create')"
          class="bg-indigo-600 hover:bg-indigo-700 text-white text-sm px-4 py-2 rounded-lg font-medium transition-colors flex items-center gap-2">
          <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
          </svg>
          Add User
        </Link>
      </div>
    </template>

    <div class="bg-white border border-gray-200 rounded-xl overflow-hidden">
      <table class="w-full text-sm">
        <thead class="bg-gray-50 border-b border-gray-200">
          <tr>
            <th class="text-left px-5 py-3 text-xs font-medium text-gray-500 uppercase tracking-wider">User</th>
            <th class="text-left px-4 py-3 text-xs font-medium text-gray-500 uppercase tracking-wider hidden md:table-cell">Department</th>
            <th class="text-left px-4 py-3 text-xs font-medium text-gray-500 uppercase tracking-wider">Role</th>
            <th class="text-left px-4 py-3 text-xs font-medium text-gray-500 uppercase tracking-wider hidden lg:table-cell">Documents</th>
            <th class="text-right px-5 py-3 text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-gray-100">
          <tr v-for="user in users.data" :key="user.id" class="hover:bg-gray-50 transition-colors">
            <td class="px-5 py-3.5">
              <div class="flex items-center gap-3">
                <div class="w-8 h-8 bg-indigo-100 text-indigo-700 rounded-full flex items-center justify-center font-semibold text-xs flex-shrink-0">
                  {{ user.name?.charAt(0).toUpperCase() }}
                </div>
                <div>
                  <div class="font-medium text-gray-900">{{ user.name }}</div>
                  <div class="text-xs text-gray-400">{{ user.email }}</div>
                </div>
              </div>
            </td>
            <td class="px-4 py-3.5 text-gray-500 hidden md:table-cell">{{ user.department || '—' }}</td>
            <td class="px-4 py-3.5">
              <Badge :color="roleColor(user.role)" class="capitalize">{{ user.role }}</Badge>
            </td>
            <td class="px-4 py-3.5 text-gray-500 hidden lg:table-cell">{{ user.submitted_documents_count }}</td>
            <td class="px-5 py-3.5 text-right">
              <div class="flex items-center justify-end gap-3">
                <Link :href="route('users.edit', user.id)"
                  class="text-xs text-indigo-600 hover:text-indigo-700 font-medium">Edit</Link>
                <button @click="deleteUser(user)"
                  class="text-xs text-red-500 hover:text-red-700 font-medium">Delete</button>
              </div>
            </td>
          </tr>
        </tbody>
      </table>

      <!-- Pagination -->
      <div v-if="users.last_page > 1" class="px-5 py-4 border-t border-gray-100 flex items-center justify-between text-sm text-gray-500">
        <div>Showing {{ users.from }}–{{ users.to }} of {{ users.total }}</div>
        <div class="flex gap-2">
          <Link v-if="users.prev_page_url" :href="users.prev_page_url"
            class="px-3 py-1.5 border border-gray-200 rounded hover:bg-gray-50">Prev</Link>
          <Link v-if="users.next_page_url" :href="users.next_page_url"
            class="px-3 py-1.5 border border-gray-200 rounded hover:bg-gray-50">Next</Link>
        </div>
      </div>
    </div>
  </AppLayout>
</template>
