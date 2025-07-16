<template>
  <q-page class="q-pa-md">
    <div class="row q-mb-md">
      <div class="col">
        <h4 class="q-my-none">Gerenciar Tickets</h4>
      </div>
      <div class="col-auto">
        <q-btn 
          color="primary" 
          icon="add" 
          label="Novo Ticket"
          @click="openCreateModal"
        />
      </div>
    </div>

    <!-- Filtros -->
    <q-card class="q-mb-md">
      <q-card-section>
        <div class="row q-gutter-md">
          <q-input
            v-model="filters.title"
            label="Filtrar por título"
            outlined
            dense
            clearable
            @update:model-value="applyFilters"
          />
          <q-select
            v-model="filters.status"
            :options="statusOptions"
            label="Filtrar por status"
            outlined
            dense
            clearable
            emit-value
            map-options
            @update:model-value="applyFilters"
          />
          <q-select
            v-model="filters.category_id"
            :options="categoryOptions"
            label="Filtrar por categoria"
            outlined
            dense
            clearable
            emit-value
            map-options
            @update:model-value="applyFilters"
          />
          <q-btn 
            label="Limpar Filtros" 
            color="grey" 
            @click="clearFilters"
          />
        </div>
      </q-card-section>
    </q-card>

    <!-- Tabela -->
    <q-card>
      <q-card-section>
        <q-table
          :rows="tickets"
          :columns="columns"
          :loading="loading"
          :pagination="pagination"
          row-key="id"
          @request="onRequest"
        >
          <template v-slot:body-cell-status="props">
            <q-td :props="props">
              <q-chip
                :color="getStatusColor(props.value)"
                text-color="white"
                :label="getStatusLabel(props.value)"
                size="sm"
              />
            </q-td>
          </template>

          <template v-slot:body-cell-actions="props">
            <q-td :props="props">
              <q-btn-group flat>
                <q-btn
                  flat
                  round
                  color="primary"
                  icon="visibility"
                  @click="viewTicket(props.row)"
                  size="sm"
                >
                  <q-tooltip>Visualizar</q-tooltip>
                </q-btn>
                <q-btn
                  flat
                  round
                  color="orange"
                  icon="edit"
                  @click="editTicket(props.row)"
                  size="sm"
                >
                  <q-tooltip>Editar</q-tooltip>
                </q-btn>
                <q-btn
                  flat
                  round
                  color="negative"
                  icon="delete"
                  @click="() => { console.log('Delete button clicked for ticket:', props.row); confirmDelete(props.row); }"
                  size="sm"
                >
                  <q-tooltip>Excluir</q-tooltip>
                </q-btn>
              </q-btn-group>
            </q-td>
          </template>
        </q-table>
      </q-card-section>
    </q-card>

    <!-- Modais -->
    <TicketModal
      v-model="showTicketModal"
      :ticket="selectedTicket"
      :is-edit="isEditMode"
      @saved="onTicketSaved"
    />

    <!-- Modal de Visualização -->
    <q-dialog v-model="showViewModal">
      <q-card style="min-width: 500px">
        <q-card-section class="row items-center q-pb-none">
          <div class="text-h6">Detalhes do Ticket</div>
          <q-space />
          <q-btn icon="close" flat round dense v-close-popup />
        </q-card-section>

        <q-card-section v-if="selectedTicket">
          <div class="q-gutter-y-md">
            <div>
              <strong>Título:</strong> {{ selectedTicket.title }}
            </div>
            <div>
              <strong>Descrição:</strong> {{ selectedTicket.description }}
            </div>
            <div>
              <strong>Status:</strong> 
              <q-chip
                :color="getStatusColor(selectedTicket.status)"
                text-color="white"
                :label="getStatusLabel(selectedTicket.status)"
                size="sm"
              />
            </div>
            <div v-if="selectedTicket.category">
              <strong>Categoria:</strong> {{ selectedTicket.category.name }}
            </div>
            <div v-if="selectedTicket.creator">
              <strong>Criado por:</strong> {{ selectedTicket.creator.name }}
            </div>
            <div>
              <strong>Criado em:</strong> {{ formatDate(selectedTicket.created_at) }}
            </div>
            <div>
              <strong>Atualizado em:</strong> {{ formatDate(selectedTicket.updated_at) }}
            </div>
          </div>
        </q-card-section>
      </q-card>
    </q-dialog>
  </q-page>
</template>

<script setup>
import { ref, computed, onMounted } from 'vue'
import { useQuasar } from 'quasar'
import { useTicketsStore } from 'src/stores/tickets'
import { useTicketCategoriesStore } from 'src/stores/ticketCategories'
import TicketModal from 'src/components/TicketModal.vue'

const $q = useQuasar()
const ticketsStore = useTicketsStore()
const categoriesStore = useTicketCategoriesStore()

// Estado local
const showTicketModal = ref(false)
const showViewModal = ref(false)
const selectedTicket = ref({})
const isEditMode = ref(false)
const filters = ref({
  title: '',
  status: '',
  category_id: ''
})

// Computed
const tickets = computed(() => ticketsStore.getTickets)
const loading = computed(() => ticketsStore.isLoading)
const pagination = computed(() => ticketsStore.getPagination)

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

// Colunas da tabela
const columns = [
  {
    name: 'id',
    label: 'ID',
    field: 'id',
    sortable: true,
    align: 'left'
  },
  {
    name: 'title',
    label: 'Título',
    field: 'title',
    sortable: true,
    align: 'left'
  },
  {
    name: 'status',
    label: 'Status',
    field: 'status',
    sortable: true,
    align: 'left'
  },
  {
    name: 'category',
    label: 'Categoria',
    field: row => row.category?.name || '-',
    sortable: false,
    align: 'left'
  },
  {
    name: 'creator',
    label: 'Criado por',
    field: row => row.creator?.name || '-',
    sortable: false,
    align: 'left'
  },
  {
    name: 'created_at',
    label: 'Criado em',
    field: 'created_at',
    sortable: true,
    align: 'left',
    format: (val) => formatDate(val)
  },
  {
    name: 'actions',
    label: 'Ações',
    field: 'actions',
    align: 'center'
  }
]

const loadTickets = async () => {
  try {
    console.log('Loading tickets...')
    await ticketsStore.fetchTickets(1, filters.value)
    console.log('Tickets loaded successfully')
  } catch (error) {
    console.error('Error loading tickets:', error)
    if ($q && $q.notify) {
      $q.notify({
        type: 'negative',
        message: 'Erro ao carregar tickets'
      })
    }
  }
}

const loadCategories = async () => {
  try {
    console.log('Loading categories...')
    await categoriesStore.fetchCategories()
    console.log('Categories loaded successfully')
  } catch (error) {
    console.error('Error loading categories:', error)
  }
}

const onRequest = async (props) => {
  await ticketsStore.fetchTickets(props.pagination.page, filters.value)
}

const openCreateModal = () => {
  selectedTicket.value = {}
  isEditMode.value = false
  showTicketModal.value = true
}

const editTicket = (ticket) => {
  selectedTicket.value = { ...ticket }
  isEditMode.value = true
  showTicketModal.value = true
}

const viewTicket = async (ticket) => {
  try {
    const fullTicket = await ticketsStore.fetchTicket(ticket.id)
    selectedTicket.value = fullTicket
    showViewModal.value = true
  } catch (error) {
    console.error('Error loading ticket details:', error)
    if ($q && $q.notify) {
      $q.notify({
        type: 'negative',
        message: 'Erro ao carregar detalhes do ticket'
      })
    }
  }
}

const confirmDelete = (ticket) => {
  console.log('confirmDelete called with ticket:', ticket)
  console.log('$q available:', !!$q)
  console.log('$q.dialog available:', !!(($q && $q.dialog)))
  
  if ($q && $q.dialog) {
    console.log('Opening delete dialog...')
    $q.dialog({
      title: 'Confirmar Exclusão',
      message: `Tem certeza que deseja excluir o ticket "${ticket.title}"?`,
      cancel: true,
      persistent: true
    }).onOk(async () => {
      console.log('Delete confirmed, calling deleteTicket...')
      try {
        await ticketsStore.deleteTicket(ticket.id)
        console.log('Ticket deleted successfully')
        if ($q && $q.notify) {
          $q.notify({
            type: 'positive',
            message: 'Ticket excluído com sucesso!'
          })
        }
      } catch (error) {
        console.error('Error deleting ticket:', error)
        if ($q && $q.notify) {
          $q.notify({
            type: 'negative',
            message: 'Erro ao excluir ticket'
          })
        }
      }
    })
  } else {
    console.error('$q or $q.dialog not available')
  }
}

const onTicketSaved = () => {
  loadTickets()
}

const applyFilters = () => {
  ticketsStore.setFilters(filters.value)
  loadTickets()
}

const clearFilters = () => {
  filters.value = {
    title: '',
    status: '',
    category_id: ''
  }
  ticketsStore.clearFilters()
  loadTickets()
}

const getStatusColor = (status) => {
  const colors = {
    open: 'blue',
    in_progress: 'orange',
    resolved: 'green',
    closed: 'grey'
  }
  return colors[status] || 'grey'
}

const getStatusLabel = (status) => {
  const labels = {
    open: 'Aberto',
    in_progress: 'Em Progresso',
    resolved: 'Resolvido',
    closed: 'Fechado'
  }
  return labels[status] || status
}

const formatDate = (dateString) => {
  if (!dateString) return '-'
  return new Date(dateString).toLocaleDateString('pt-BR')
}

// Carregar dados iniciais
onMounted(async () => {
  try {
    console.log('TicketsPage mounted')
    await loadTickets()
    await loadCategories()
  } catch (error) {
    console.error('Error in TicketsPage onMounted:', error)
  }
})
</script> 