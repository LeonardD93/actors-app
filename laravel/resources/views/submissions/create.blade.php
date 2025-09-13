<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>Submit an Actor Description</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <!-- Tailwind CDN -->
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gradient-to-b from-gray-50 to-gray-100 text-gray-900 min-h-screen">
<div id="app" class="max-w-2xl mx-auto p-6">
  <div class="mb-6">
    <h1 class="text-2xl font-semibold">Submit an Actor Description</h1>
    <p class="mt-1 text-sm text-gray-600">Provide an email and a natural description; the AI will extract the fields.</p>
  </div>

  <!-- Global error -->
  <div v-if="globalError"
       class="mb-4 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
    @{{ globalError }}
  </div>

  <div class="rounded-2xl bg-white shadow-lg ring-1 ring-gray-200">
    <form class="p-6 space-y-6" @submit.prevent="onSubmit">
      <!-- Email -->
      <div>
        <label class="block text-sm font-medium text-gray-800">
          Email <span class="text-red-500">*</span>
        </label>
        <input
          type="email"
          v-model.trim="form.email"
          required
          :aria-invalid="!!errors.email"
          :class="[
            'mt-2 block w-full rounded-xl px-4 py-3 bg-white border-2 focus:outline-none transition',
            errors.email
              ? 'border-red-400 focus:border-red-500 focus:ring-2 focus:ring-red-500'
              : 'border-gray-300 focus:border-indigo-600 focus:ring-2 focus:ring-indigo-600'
          ]"
          placeholder="you@example.com"
        />
        <p v-if="errors.email" class="mt-2 text-sm text-red-600">@{{ errors.email }}</p>
      </div>

      <!-- Description -->
      <div>
        <label class="block text-sm font-medium text-gray-800">
          Actor Description <span class="text-red-500">*</span>
        </label>
        <textarea
          rows="6"
          v-model.trim="form.description"
          required
          :aria-invalid="!!errors.description"
          :class="[
            'mt-2 block w-full rounded-xl px-4 py-3 bg-white border-2 focus:outline-none transition',
            errors.description
              ? 'border-red-400 focus:border-red-500 focus:ring-2 focus:ring-red-500'
              : 'border-gray-300 focus:border-indigo-600 focus:ring-2 focus:ring-indigo-600'
          ]"
          placeholder="e.g. John Doe, 31, male, lives at 123 Main St, Rome. Height 190 cm, weight 90 kg."
        ></textarea>

        <!-- helper richiesto dallo spec -->
        <div class="mt-3 rounded-lg border border-amber-200 bg-amber-50 px-3 py-2 text-sm text-amber-800">
          Please enter your first name and last name, and also provide your address.
        </div>

        <p v-if="errors.description" class="mt-2 text-sm text-red-600">@{{ errors.description }}</p>
      </div>

      <!-- Actions -->
      <div class="flex items-center gap-4">
        <button type="submit" :disabled="loading"
                class="inline-flex items-center rounded-xl bg-indigo-600 px-5 py-2.5 text-white shadow-sm
                       hover:bg-indigo-500 disabled:opacity-60 disabled:cursor-not-allowed">
          <svg v-if="loading" class="mr-2 h-4 w-4 animate-spin" viewBox="0 0 24 24" fill="none">
            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v4A4 4 0 004 12z"></path>
          </svg>
          @{{ loading ? 'Submitting…' : 'Submit' }}
        </button>

        <a href="/submissions" class="text-sm text-gray-600 hover:text-gray-800">View submissions &rarr;</a>

        <div v-if="apiPrompt" class="ml-auto text-sm text-gray-600">
          Prompt – <a href="#" @click.prevent="togglePrompt" class="text-indigo-600 hover:underline">show/hide</a>
        </div>
      </div>

      <pre v-if="showPrompt"
           class="mt-2 overflow-x-auto rounded-xl border border-gray-200 bg-gray-50 p-3 text-xs text-gray-800 whitespace-pre-wrap">@{{ apiPrompt }}</pre>
    </form>
  </div>

  <p class="mt-4 text-sm text-gray-600">
    After a successful submission you’ll be redirected to the table page.
  </p>
</div>

<!-- Vue 3 CDN -->
<script src="https://unpkg.com/vue@3/dist/vue.global.prod.js"></script>
<script>
const { createApp, onMounted, reactive, ref } = Vue;

createApp({
  setup() {
    const form = reactive({ email: '', description: '' });
    const errors = reactive({ email: '', description: '' });
    const globalError = ref('');
    const loading = ref(false);

    const apiPrompt = ref('');
    const showPrompt = ref(false);

    const fetchPrompt = async () => {
      try {
        const r = await fetch('/api/actors/prompt-validation', { headers: { 'Accept': 'application/json' }});
        const j = await r.json();
        apiPrompt.value = j.message || '';
      } catch (e) {
        // non bloccare la pagina se il prompt non arriva
      }
    };

    const togglePrompt = () => { showPrompt.value = !showPrompt.value; };

    const onSubmit = async () => {
      loading.value = true;
      globalError.value = '';
      errors.email = '';
      errors.description = '';

      try {
        const r = await fetch('/api/submissions', {
          method: 'POST',
          headers: { 'Content-Type': 'application/json', 'Accept': 'application/json' },
          body: JSON.stringify(form)
        });

        if (r.ok) {
          window.location = '/submissions';
          return;
        }

        const j = await r.json().catch(() => ({}));

        if (j && j.error) globalError.value = j.error;

        if (j && j.errors) {
          errors.email = Array.isArray(j.errors.email) ? j.errors.email[0] : '';
          errors.description = Array.isArray(j.errors.description) ? j.errors.description[0] : '';
        }

        if (!globalError.value && !errors.email && !errors.description) {
          globalError.value = 'Submission failed.';
        }
      } catch (e) {
        globalError.value = 'Network error.';
      } finally {
        loading.value = false;
      }
    };

    onMounted(fetchPrompt);

    return { form, errors, globalError, loading, apiPrompt, showPrompt, togglePrompt, onSubmit };
  }
}).mount('#app');
</script>
</body>
</html>
