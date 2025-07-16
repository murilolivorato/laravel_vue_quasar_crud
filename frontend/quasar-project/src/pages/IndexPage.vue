<template>
  <q-page class="q-pa-md">
    <div class="row q-mb-lg">
      <div class="col">
        <h3 class="q-my-none">Dashboard</h3>
        <p class="text-grey-6 q-mt-sm">Bem-vindo ao sistema de gerenciamento de tickets</p>
      </div>
    </div>

    <!-- Cards de estatísticas -->
    <div class="row q-gutter-md q-mb-lg">
      <q-card class="col-12 col-sm-6 col-md-3">
        <q-card-section class="text-center">
          <div class="text-h4 text-primary">{{ stats.users }}</div>
          <div class="text-subtitle2">Usuários</div>
        </q-card-section>
      </q-card>

      <q-card class="col-12 col-sm-6 col-md-3">
        <q-card-section class="text-center">
          <div class="text-h4 text-orange">{{ stats.categories }}</div>
          <div class="text-subtitle2">Categorias</div>
        </q-card-section>
      </q-card>

      <q-card class="col-12 col-sm-6 col-md-3">
        <q-card-section class="text-center">
          <div class="text-h4 text-green">{{ stats.tickets }}</div>
          <div class="text-subtitle2">Tickets</div>
        </q-card-section>
      </q-card>

      <q-card class="col-12 col-sm-6 col-md-3">
        <q-card-section class="text-center">
          <div class="text-h4 text-blue">{{ stats.openTickets }}</div>
          <div class="text-subtitle2">Tickets Abertos</div>
        </q-card-section>
      </q-card>
    </div>

    <!-- Cards de navegação rápida -->
    <div class="row q-gutter-md">
      <q-card class="col-12 col-sm-6 col-md-4" clickable @click="$router.push('/users')">
        <q-card-section class="text-center">
          <q-icon name="people" size="4rem" color="primary" />
          <div class="text-h6 q-mt-md">Gerenciar Usuários</div>
          <div class="text-caption text-grey-6">Criar, editar e excluir usuários do sistema</div>
        </q-card-section>
      </q-card>

      <q-card class="col-12 col-sm-6 col-md-4" clickable @click="$router.push('/categories')">
        <q-card-section class="text-center">
          <q-icon name="category" size="4rem" color="orange" />
          <div class="text-h6 q-mt-md">Gerenciar Categorias</div>
          <div class="text-caption text-grey-6">Organizar tickets por categorias</div>
        </q-card-section>
      </q-card>

      <q-card class="col-12 col-sm-6 col-md-4" clickable @click="$router.push('/tickets')">
        <q-card-section class="text-center">
          <q-icon name="confirmation_number" size="4rem" color="green" />
          <div class="text-h6 q-mt-md">Gerenciar Tickets</div>
          <div class="text-caption text-grey-6">Criar e acompanhar tickets</div>
        </q-card-section>
      </q-card>
    </div>
  </q-page>
</template>

<script setup>
import { ref, onMounted } from 'vue'
import { useUsersStore } from 'src/stores/users'
import { useTicketCategoriesStore } from 'src/stores/ticketCategories'
import { useTicketsStore } from 'src/stores/tickets'

const usersStore = useUsersStore()
const categoriesStore = useTicketCategoriesStore()
const ticketsStore = useTicketsStore()

const stats = ref({
  users: 0,
  categories: 0,
  tickets: 0,
  openTickets: 0
})

const loadStats = async () => {
  try {
    await Promise.all([
      usersStore.fetchUsers(),
      categoriesStore.fetchCategories(),
      ticketsStore.fetchTickets()
    ])

    stats.value = {
      users: usersStore.getUsers.length,
      categories: categoriesStore.getCategories.length,
      tickets: ticketsStore.getTickets.length,
      openTickets: ticketsStore.getTickets.filter(ticket => ticket.status === 'open').length
    }
  } catch (error) {
    console.error('Error loading stats:', error)
  }
}

onMounted(() => {
  loadStats()
})
</script>
