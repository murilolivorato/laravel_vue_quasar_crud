<template>
  <q-page class="q-pa-md">
    <div class="row q-mb-md">
      <div class="col">
        <h4 class="q-my-none">Gerenciar Usuários</h4>
      </div>
      <div class="col-auto">
        <q-btn 
          color="primary" 
          icon="add" 
          label="Novo Usuário"
          @click="openCreateModal"
        />
      </div>
    </div>

    <!-- Filtros -->
    <q-card class="q-mb-md">
      <q-card-section>
        <div class="row q-gutter-md">
          <q-input
            v-model="filters.name"
            label="Filtrar por nome"
            outlined
            dense
            clearable
            @update:model-value="applyFilters"
          />
          <q-input
            v-model="filters.email"
            label="Filtrar por email"
            outlined
            dense
            clearable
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
          :rows="users"
          :columns="columns"
          :loading="loading"
          :pagination="pagination"
          row-key="id"
          @request="onRequest"
        >
          <template v-slot:body-cell-actions="props">
            <q-td :props="props">
              <q-btn-group flat>
                <q-btn
                  flat
                  round
                  color="primary"
                  icon="visibility"
                  @click="viewUser(props.row)"
                  size="sm"
                >
                  <q-tooltip>Visualizar</q-tooltip>
                </q-btn>
                <q-btn
                  flat
                  round
                  color="orange"
                  icon="edit"
                  @click="editUser(props.row)"
                  size="sm"
                >
                  <q-tooltip>Editar</q-tooltip>
                </q-btn>
                <q-btn
                  flat
                  round
                  color="negative"
                  icon="delete"
                  @click="() => { console.log('Delete button clicked for user:', props.row); confirmDelete(props.row); }"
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
    <UserModal
      v-model="showUserModal"
      :user="selectedUser"
      :is-edit="isEditMode"
      @saved="onUserSaved"
    />

    <!-- Modal de Visualização -->
    <q-dialog v-model="showViewModal">
      <q-card style="min-width: 400px">
        <q-card-section class="row items-center q-pb-none">
          <div class="text-h6">Detalhes do Usuário</div>
          <q-space />
          <q-btn icon="close" flat round dense v-close-popup />
        </q-card-section>

        <q-card-section v-if="selectedUser">
          <div class="q-gutter-y-md">
            <div>
              <strong>Nome:</strong> {{ selectedUser.name }}
            </div>
            <div>
              <strong>Email:</strong> {{ selectedUser.email }}
            </div>
            <div>
              <strong>Criado em:</strong> {{ formatDate(selectedUser.created_at) }}
            </div>
            <div>
              <strong>Atualizado em:</strong> {{ formatDate(selectedUser.updated_at) }}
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
import { useUsersStore } from 'src/stores/users'
import UserModal from 'src/components/UserModal.vue'

const $q = useQuasar()
const usersStore = useUsersStore()

// Estado local
const showUserModal = ref(false)
const showViewModal = ref(false)
const selectedUser = ref({})
const isEditMode = ref(false)
const filters = ref({
  name: '',
  email: ''
})

// Computed
const users = computed(() => usersStore.getUsers)
const loading = computed(() => usersStore.isLoading)
const pagination = computed(() => usersStore.getPagination)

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
    name: 'name',
    label: 'Nome',
    field: 'name',
    sortable: true,
    align: 'left'
  },
  {
    name: 'email',
    label: 'Email',
    field: 'email',
    sortable: true,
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

const loadUsers = async () => {
  try {
    await usersStore.fetchUsers(1, filters.value)
  } catch (error) {
    console.error('Error loading users:', error)
    if ($q && $q.notify) {
      $q.notify({
        type: 'negative',
        message: 'Erro ao carregar usuários'
      })
    }
  }
}

const onRequest = async (props) => {
  await usersStore.fetchUsers(props.pagination.page, filters.value)
}

const openCreateModal = () => {
  selectedUser.value = {}
  isEditMode.value = false
  showUserModal.value = true
}

const editUser = (user) => {
  selectedUser.value = { ...user }
  isEditMode.value = true
  showUserModal.value = true
}

const viewUser = (user) => {
  selectedUser.value = { ...user }
  showViewModal.value = true
}

const confirmDelete = (user) => {
  if ($q && $q.dialog) {
    $q.dialog({
      title: 'Confirmar Exclusão',
      message: `Tem certeza que deseja excluir o usuário "${user.name}"?`,
      cancel: true,
      persistent: true
    }).onOk(async () => {
      try {
        await usersStore.deleteUser(user.id)
        if ($q && $q.notify) {
          $q.notify({
            type: 'positive',
            message: 'Usuário excluído com sucesso!'
          })
        }
      } catch (error) {
        console.error('Error deleting user:', error)
        if ($q && $q.notify) {
          $q.notify({
            type: 'negative',
            message: 'Erro ao excluir usuário'
          })
        }
      }
    })
  }
}

const onUserSaved = () => {
  loadUsers()
}

const applyFilters = () => {
  usersStore.setFilters(filters.value)
  loadUsers()
}

const clearFilters = () => {
  filters.value = {
    name: '',
    email: ''
  }
  usersStore.clearFilters()
  loadUsers()
}

const formatDate = (dateString) => {
  if (!dateString) return '-'
  return new Date(dateString).toLocaleDateString('pt-BR')
}

// Carregar dados iniciais
onMounted(() => {
  loadUsers()
})
</script> 