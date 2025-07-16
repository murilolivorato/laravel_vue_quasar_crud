<template>
  <q-dialog v-model="show" persistent>
    <q-card style="min-width: 400px">
      <q-card-section class="row items-center q-pb-none">
        <div class="text-h6">{{ isEdit ? 'Editar Usuário' : 'Novo Usuário' }}</div>
        <q-space />
        <q-btn icon="close" flat round dense v-close-popup />
      </q-card-section>

      <q-card-section>
        <q-form @submit="onSubmit" class="q-gutter-md">
          <q-input
            v-model="form.name"
            label="Nome"
            :rules="[val => !!val || 'Nome é obrigatório']"
            outlined
            dense
          />

          <q-input
            v-model="form.email"
            label="Email"
            type="email"
            :rules="[
              val => !!val || 'Email é obrigatório',
              val => /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(val) || 'Email inválido'
            ]"
            outlined
            dense
          />

          <q-input
            v-model="form.password"
            label="Senha"
            type="password"
            :rules="isEdit ? [] : [val => !!val || 'Senha é obrigatória']"
            outlined
            dense
            :hint="isEdit ? 'Deixe em branco para manter a senha atual' : ''"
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
import { useUsersStore } from 'src/stores/users'

const props = defineProps({
  modelValue: Boolean,
  user: {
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
const usersStore = useUsersStore()

const show = computed({
  get: () => props.modelValue,
  set: (value) => emit('update:modelValue', value)
})

const form = ref({
  name: '',
  email: '',
  password: ''
})

const loading = computed(() => usersStore.isLoading)

watch(() => props.user, (newUser) => {
  if (newUser && Object.keys(newUser).length > 0) {
    form.value = {
      name: newUser.name || '',
      email: newUser.email || '',
      password: ''
    }
  } else {
    form.value = {
      name: '',
      email: '',
      password: ''
    }
  }
}, { immediate: true })

const onSubmit = async () => {
  try {
    const userData = {
      name: form.value.name,
      email: form.value.email
    }

    if (form.value.password) {
      userData.password = form.value.password
    }

    if (props.isEdit) {
      await usersStore.updateUser(props.user.id, userData)
      if ($q && $q.notify) {
        $q.notify({
          type: 'positive',
          message: 'Usuário atualizado com sucesso!'
        })
      }
    } else {
      await usersStore.createUser(userData)
      if ($q && $q.notify) {
        $q.notify({
          type: 'positive',
          message: 'Usuário criado com sucesso!'
        })
      }
    }

    emit('saved')
    show.value = false
  } catch (error) {
    console.error('Error saving user:', error)
    if ($q && $q.notify) {
      $q.notify({
        type: 'negative',
        message: 'Erro ao salvar usuário. Tente novamente.'
      })
    }
  }
}
</script> 