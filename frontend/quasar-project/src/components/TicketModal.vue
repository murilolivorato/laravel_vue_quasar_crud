<template>
  <q-dialog v-model="show" persistent>
    <q-card style="min-width: 500px">
      <q-card-section class="row items-center q-pb-none">
        <div class="text-h6">{{ isEdit ? 'Editar Ticket' : 'Novo Ticket' }}</div>
        <q-space />
        <q-btn icon="close" flat round dense v-close-popup />
      </q-card-section>

      <q-card-section>
        <q-form @submit="onSubmit" class="q-gutter-md">
          <q-input
            v-model="form.title"
            label="Título"
            :rules="[val => !!val || 'Título é obrigatório']"
            outlined
            dense
          />

          <q-textarea
            v-model="form.description"
            label="Descrição"
            :rules="[val => !!val || 'Descrição é obrigatória']"
            outlined
            dense
            rows="3"
          />

          <q-select
            v-model="form.status"
            :options="statusOptions"
            label="Status"
            :rules="[val => !!val || 'Status é obrigatório']"
            outlined
            dense
            emit-value
            map-options
          />

          <q-select
            v-model="form.category_id"
            :options="categoryOptions"
            label="Categoria"
            :rules="[val => !!val || 'Categoria é obrigatória']"
            outlined
            dense
            emit-value
            map-options
            :loading="categoriesLoading"
          />

          <div class="row justify-end q-gutter-sm">
            <q-btn label="Cancelar" color="grey" v-close-popup />
            <q-btn 
              :label="isEdit ? 'Atualizar' : 'Criar'" 
              type="submit" 
              color="primary"
              :loading="loading"
            />
          </div>
        </q-form>
      </q-card-section>
    </q-card>
  </q-dialog>
</template>

<script setup>
import { ref, watch, computed, onMounted } from 'vue'
import { useQuasar } from 'quasar'
import { useTicketsStore } from 'src/stores/tickets'
import { useTicketCategoriesStore } from 'src/stores/ticketCategories'

const props = defineProps({
  modelValue: Boolean,
  ticket: {
    type: Object,
    default: () => ({})
  },
  isEdit: {
    type: Boolean,
    default: false
  }
})

const emit = defineEmits(['update:modelValue', 'saved'])

const $q = useQuasar()
const ticketsStore = useTicketsStore()
const categoriesStore = useTicketCategoriesStore()

const show = computed({
  get: () => props.modelValue,
  set: (value) => emit('update:modelValue', value)
})

const form = ref({
  title: '',
  description: '',
  status: '',
  category_id: ''
})

const loading = computed(() => ticketsStore.isLoading)
const categoriesLoading = computed(() => categoriesStore.isLoading)

const statusOptions = [
  { label: 'Aberto', value: 'open' },
  { label: 'Em Progresso', value: 'in_progress' },
  { label: 'Resolvido', value: 'resolved' },
  { label: 'Fechado', value: 'closed' }
]

const categoryOptions = computed(() => {
  return categoriesStore.getCategories.map(category => ({
    label: category.name,
    value: category.id
  }))
})

onMounted(async () => {
  await categoriesStore.fetchCategories()
})

watch(() => props.ticket, (newTicket) => {
  if (newTicket && Object.keys(newTicket).length > 0) {
    form.value = {
      title: newTicket.title || '',
      description: newTicket.description || '',
      status: newTicket.status || '',
      category_id: newTicket.category_id || ''
    }
  } else {
    form.value = {
      title: '',
      description: '',
      status: '',
      category_id: ''
    }
  }
}, { immediate: true })

const onSubmit = async () => {
  try {
    const ticketData = {
      title: form.value.title,
      description: form.value.description,
      status: form.value.status,
      category_id: form.value.category_id
    }

    if (props.isEdit) {
      await ticketsStore.updateTicket(props.ticket.id, ticketData)
      if ($q && $q.notify) {
        $q.notify({
          type: 'positive',
          message: 'Ticket atualizado com sucesso!'
        })
      }
    } else {
      await ticketsStore.createTicket(ticketData)
      if ($q && $q.notify) {
        $q.notify({
          type: 'positive',
          message: 'Ticket criado com sucesso!'
        })
      }
    }

    emit('saved')
    show.value = false
  } catch (error) {
    console.error('Error saving ticket:', error)
    if ($q && $q.notify) {
      $q.notify({
        type: 'negative',
        message: 'Erro ao salvar ticket. Tente novamente.'
      })
    }
  }
}
</script> 