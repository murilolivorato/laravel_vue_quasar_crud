<template>
  <q-dialog v-model="show" persistent>
    <q-card style="min-width: 400px">
      <q-card-section class="row items-center q-pb-none">
        <div class="text-h6">{{ isEdit ? 'Editar Categoria' : 'Nova Categoria' }}</div>
        <q-space />
        <q-btn icon="close" flat round dense v-close-popup />
      </q-card-section>

      <q-card-section>
        <q-form @submit="onSubmit" class="q-gutter-md">
          <q-input
            v-model="form.name"
            label="Nome da Categoria"
            :rules="[val => !!val || 'Nome é obrigatório']"
            outlined
            dense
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
import { ref, watch, computed } from 'vue'
import { useQuasar } from 'quasar'
import { useTicketCategoriesStore } from 'src/stores/ticketCategories'

const props = defineProps({
  modelValue: Boolean,
  category: {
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
const categoriesStore = useTicketCategoriesStore()

const show = computed({
  get: () => props.modelValue,
  set: (value) => emit('update:modelValue', value)
})

const form = ref({
  name: ''
})

const loading = computed(() => categoriesStore.isLoading)

watch(() => props.category, (newCategory) => {
  if (newCategory && Object.keys(newCategory).length > 0) {
    form.value = {
      name: newCategory.name || ''
    }
  } else {
    form.value = {
      name: ''
    }
  }
}, { immediate: true })

const onSubmit = async () => {
  try {
    const categoryData = {
      name: form.value.name
    }

    if (props.isEdit) {
      await categoriesStore.updateCategory(props.category.id, categoryData)
      if ($q && $q.notify) {
        $q.notify({
          type: 'positive',
          message: 'Categoria atualizada com sucesso!'
        })
      }
    } else {
      await categoriesStore.createCategory(categoryData)
      if ($q && $q.notify) {
        $q.notify({
          type: 'positive',
          message: 'Categoria criada com sucesso!'
        })
      }
    }

    emit('saved')
    show.value = false
  } catch (error) {
    console.error('Error saving category:', error)
    if ($q && $q.notify) {
      $q.notify({
        type: 'negative',
        message: 'Erro ao salvar categoria. Tente novamente.'
      })
    }
  }
}
</script> 