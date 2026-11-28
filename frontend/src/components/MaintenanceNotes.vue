<script setup lang="ts">
import { computed, onMounted, ref } from 'vue'
import { api } from '../api/client'
import { errorMessage } from '../api/errors'
import { formatDate } from '../lib/gear'
import type { Gear } from '../types'

interface MaintenanceNote {
  id: number
  body: string
  author_id: number
  author_name: string
  created_at: string
}

const props = defineProps<{ item: Gear }>()
const notes = ref<MaintenanceNote[]>([])
const draft = ref('')
const loading = ref(true)
const saving = ref(false)
const loadError = ref('')
const saveError = ref('')
const saved = ref(false)
const endpoint = computed(() => `/gear/${props.item.id}/maintenance-notes`)
const trimmed = computed(() => draft.value.trim())
const characterCount = computed(() => Array.from(trimmed.value).length)

async function loadNotes() {
  loading.value = true
  loadError.value = ''
  try {
    notes.value = (await api.get<{ data: MaintenanceNote[] }>(endpoint.value)).data.data
  } catch (error) {
    loadError.value = errorMessage(error)
  } finally {
    loading.value = false
  }
}

async function saveNote() {
  if (
    props.item.status !== 'maintenance' ||
    saving.value ||
    loading.value ||
    loadError.value ||
    characterCount.value === 0 ||
    characterCount.value > 500
  )
    return

  saving.value = true
  saved.value = false
  saveError.value = ''
  try {
    const response = await api.post<{ data: MaintenanceNote }>(endpoint.value, {
      body: trimmed.value,
    })
    notes.value.unshift(response.data.data)
    draft.value = ''
    saved.value = true
  } catch (error) {
    saveError.value = errorMessage(error)
  } finally {
    saving.value = false
  }
}

onMounted(loadNotes)
</script>

<template>
  <section class="detail-notes maintenance-notes" aria-labelledby="maintenance-heading">
    <h2 id="maintenance-heading">Maintenance history</h2>
    <p v-if="loading" role="status">Loading maintenance notes…</p>
    <template v-else-if="loadError">
      <p role="alert">{{ loadError }}</p>
      <button type="button" class="button" @click="loadNotes">Retry</button>
    </template>
    <template v-else>
      <form v-if="item.status === 'maintenance'" class="field" @submit.prevent="saveNote">
        <label for="maintenance-body">Maintenance note</label>
        <textarea
          id="maintenance-body"
          v-model="draft"
          rows="3"
          required
          :disabled="saving"
          aria-describedby="maintenance-count"
          @input="saved = false"
        />
        <p id="maintenance-count">{{ characterCount }} / 500 characters</p>
        <div v-if="saveError" role="alert">{{ saveError }}</div>
        <div v-if="saved" role="status">Maintenance note saved.</div>
        <div>
          <button
            class="button primary"
            :disabled="saving || characterCount === 0 || characterCount > 500"
          >
            {{ saving ? 'Saving…' : 'Add maintenance note' }}
          </button>
        </div>
      </form>
      <p v-else>Set the equipment status to In maintenance to add a note.</p>

      <ol v-if="notes.length" class="maintenance-entries">
        <li v-for="note in notes" :key="note.id">
          <div>
            <strong>{{ note.author_name }}</strong> ·
            <time :datetime="note.created_at">{{ formatDate(note.created_at, true) }}</time>
          </div>
          <p class="maintenance-body">{{ note.body }}</p>
        </li>
      </ol>
      <p v-else>No maintenance notes yet.</p>
    </template>
  </section>
</template>

<style scoped>
.maintenance-notes form {
  margin-block: 1rem;
}

.maintenance-entries {
  list-style: none;
  padding: 0;
  margin-block: 1rem 0;
}

.maintenance-entries li {
  padding-block: 0.75rem;
  border-top: 1px solid currentColor;
}

.maintenance-body {
  white-space: pre-wrap;
  overflow-wrap: anywhere;
}
</style>
