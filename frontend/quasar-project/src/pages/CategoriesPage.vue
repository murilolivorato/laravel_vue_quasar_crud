<template>
  <q-page class="q-pa-md">
    <div class="row q-mb-md">
      <div class="col">
        <h4 class="q-my-none">Gerenciar Categorias</h4>
      </div>
      <div class="col-auto">
        <q-btn 
          color="primary" 
          icon="add" 
          label="Nova Categoria"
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
          :rows="categories"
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
                  @click="viewCategory(props.row)"
                  size="sm"
                >
                  <q-tooltip>Visualizar</q-tooltip>
                </q-btn>
                <q-btn
                  flat
                  round
                  color="orange"
                  icon="edit"
                  @click="editCategory(props.row)"
                  size="sm"
                >
                  <q-tooltip>Editar</q-tooltip>
                </q-btn>
                <q-btn
                  flat
                  round
                  color="negative"
                  icon="delete"
                  @click="() => { console.log('Delete button clicked for category:', props.row); confirmDelete(props.row); }"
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
    <CategoryModal
      v-model="showCategoryModal"
      :category="selectedCategory"
      :is-edit="isEditMode"
      @saved="onCategorySaved"
    />

    <!-- Modal de Visualização -->
    <q-dialog v-model="showViewModal">
      <q-card style="min-width: 400px">
        <q-card-section class="row items-center q-pb-none">
          <div class="text-h6">Detalhes da Categoria</div>
          <q-space />
          <q-btn icon="close" flat round dense v-close-popup />
        </q-card-section>

        <q-card-section v-if="selectedCategory">
          <div class="q-gutter-y-md">
            <div>
              <strong>Nome:</strong> {{ selectedCategory.name }}
            </div>
            <div v-if="selectedCategory.creator">
              <strong>Criado por:</strong> {{ selectedCategory.creator.name }}
            </div>
            <div>
              <strong>Criado em:</strong> {{ formatDate(selectedCategory.created_at) }}
            </div>
            <div>
              <strong>Atualizado em:</strong> {{ formatDate(selectedCategory.updated_at) }}
            </div>
            <div v-if="selectedCategory.tickets">
              <strong>Total de Tickets:</strong> {{ selectedCategory.tickets.length }}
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
import { useTicketCategoriesStore } from 'src/stores/ticketCategories'
import CategoryModal from 'src/components/CategoryModal.vue'

const $q = useQuasar()
const categoriesStore = useTicketCategoriesStore()

// Estado local
const showCategoryModal = ref(false)
const showViewModal = ref(false)
const selectedCategory = ref({})
const isEditMode = ref(false)
const filters = ref({
  name: ''
})

// Computed
const categories = computed(() => categoriesStore.getCategories)
const loading = computed(() => categoriesStore.isLoading)
const pagination = computed(() => categoriesStore.getPagination)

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

const loadCategories = async () => {
  try {
    await categoriesStore.fetchCategories(1, filters.value)
  } catch (error) {
    console.error('Error loading categories:', error)
    if ($q && $q.notify) {
      $q.notify({
        type: 'negative',
        message: 'Erro ao carregar categorias'
      })
    }
  }
}

const onRequest = async (props) => {
  await categoriesStore.fetchCategories(props.pagination.page, filters.value)
}

const openCreateModal = () => {
  selectedCategory.value = {}
  isEditMode.value = false
  showCategoryModal.value = true
}

const editCategory = (category) => {
  selectedCategory.value = { ...category }
  isEditMode.value = true
  showCategoryModal.value = true
}

const viewCategory = async (category) => {
  try {
    const fullCategory = await categoriesStore.fetchCategory(category.id)
    selectedCategory.value = fullCategory
    showViewModal.value = true
  } catch (error) {
    console.error('Error loading category details:', error)
    if ($q && $q.notify) {
      $q.notify({
        type: 'negative',
        message: 'Erro ao carregar detalhes da categoria'
      })
    }
  }
}

const confirmDelete = (category) => {
  if ($q && $q.dialog) {
    $q.dialog({
      title: 'Confirmar Exclusão',
      message: `Tem certeza que deseja excluir a categoria "${category.name}"?`,
      cancel: true,
      persistent: true
    }).onOk(async () => {
      try {
        await categoriesStore.deleteCategory(category.id)
        if ($q && $q.notify) {
          $q.notify({
            type: 'positive',
            message: 'Categoria excluída com sucesso!'
          })
        }
      } catch (error) {
        console.error('Error deleting category:', error)
        if ($q && $q.notify) {
          $q.notify({
            type: 'negative',
            message: 'Erro ao excluir categoria'
          })
        }
      }
    })
  }
}

const onCategorySaved = () => {
  loadCategories()
}

const applyFilters = () => {
  categoriesStore.setFilters(filters.value)
  loadCategories()
}

const clearFilters = () => {
  filters.value = {
    name: ''
  }
  categoriesStore.clearFilters()
  loadCategories()
}

const formatDate = (dateString) => {
  if (!dateString) return '-'
  return new Date(dateString).toLocaleDateString('pt-BR')
}

// Carregar dados iniciais
onMounted(() => {
  loadCategories()
})
</script> 