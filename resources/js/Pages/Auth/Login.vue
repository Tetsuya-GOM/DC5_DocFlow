<script setup>
import { Head, Link, useForm } from '@inertiajs/vue3'

const form = useForm({
  email: '',
  password: '',
  remember: false,
})

const submit = () => {
  form.transform((data) => ({
    ...data,
    remember: data.remember ? 'on' : '',
  })).post(route('login.store'), {
    onFinish: () => form.reset('password'),
  })
}
</script>

<template>
  <Head title="Sign In" />

  <div class="min-h-screen bg-slate-950 text-white flex items-center justify-center px-6 py-16">
    <div class="w-full max-w-md">
      <Link :href="route('home')" class="inline-flex items-center gap-3 mb-8 text-slate-300 hover:text-white transition-colors">
        <div class="w-10 h-10 rounded-xl bg-indigo-600 flex items-center justify-center font-bold">
          D
        </div>
        <span class="text-lg font-semibold">DocFlow</span>
      </Link>

      <div class="bg-slate-900/80 border border-slate-800 rounded-2xl p-8 shadow-2xl shadow-slate-950/30">
        <h1 class="text-3xl font-bold mb-2">Sign in</h1>
        <p class="text-slate-400 mb-8">Use one of the seeded accounts to access the workflow dashboard.</p>

        <form @submit.prevent="submit" class="space-y-5">
          <div>
            <label for="email" class="block text-sm font-medium text-slate-200 mb-2">Email</label>
            <input
              id="email"
              v-model="form.email"
              type="email"
              autocomplete="username"
              class="w-full rounded-xl border border-slate-700 bg-slate-950 px-4 py-3 text-white placeholder-slate-500 focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500/20"
              placeholder="admin@docflow.test"
            >
            <p v-if="form.errors.email" class="mt-2 text-sm text-rose-400">{{ form.errors.email }}</p>
          </div>

          <div>
            <label for="password" class="block text-sm font-medium text-slate-200 mb-2">Password</label>
            <input
              id="password"
              v-model="form.password"
              type="password"
              autocomplete="current-password"
              class="w-full rounded-xl border border-slate-700 bg-slate-950 px-4 py-3 text-white placeholder-slate-500 focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500/20"
              placeholder="password"
            >
            <p v-if="form.errors.password" class="mt-2 text-sm text-rose-400">{{ form.errors.password }}</p>
          </div>

          <label class="flex items-center gap-3 text-sm text-slate-300">
            <input
              v-model="form.remember"
              type="checkbox"
              class="h-4 w-4 rounded border-slate-600 bg-slate-950 text-indigo-600 focus:ring-indigo-500"
            >
            <span>Keep me signed in</span>
          </label>

          <button
            type="submit"
            :disabled="form.processing"
            class="w-full rounded-xl bg-indigo-600 px-4 py-3 font-semibold text-white transition hover:bg-indigo-500 disabled:cursor-not-allowed disabled:opacity-70"
          >
            {{ form.processing ? 'Signing in...' : 'Sign In' }}
          </button>
        </form>

        <div class="mt-8 rounded-xl border border-slate-800 bg-slate-950/70 p-4 text-sm text-slate-300">
          <p class="font-medium text-white">Demo account</p>
          <p class="mt-1">Email: <span class="text-indigo-300">admin@docflow.test</span></p>
          <p>Password: <span class="text-indigo-300">password</span></p>
        </div>
      </div>
    </div>
  </div>
</template>
