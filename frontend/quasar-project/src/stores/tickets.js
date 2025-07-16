import { defineStore } from 'pinia'
import { api } from 'src/boot/axios'

export const useTicketsStore = defineStore('tickets', {
  state: () => ({
    tickets: [],
    loading: false,
    pagination: {
      current_page: 1,
      per_page: 10,
      total: 0,
      last_page: 1
    },
    filters: {
      title: '',
      description: '',
      status: '',
      category_id: '',
      created_by: ''
    }
  }),

  getters: {
    getTickets: (state) => state.tickets,
    isLoading: (state) => state.loading,
    getPagination: (state) => state.pagination
  },

  actions: {
    async fetchTickets(page = 1, filters = {}) {
      this.loading = true
      try {
        const params = { page, ...filters }
        const cleanParams = this.cleanEmptyParams(params)
        console.log('Fetching tickets with params:', cleanParams)
        const response = await api.get('/api/tickets', { params: cleanParams })
        console.log('Tickets response:', response.data)
        console.log(response.data)
        if (response.data.success) {
          this.tickets = response.data.data
          // Configurar paginação básica para array simples
          this.pagination = {
            current_page: page,
            per_page: 10,
            total: response.data.data.length,
            last_page: Math.ceil(response.data.data.length / 10)
          }
        }
      } catch (error) {
        console.error('Error fetching tickets:', error)
        throw error
      } finally {
        this.loading = false
      }
    },

    async fetchTicket(id) {
      this.loading = true
      try {
        const response = await api.get(`/api/tickets/${id}`)
        if (response.data.success) {
          return response.data.data
        }
      } catch (error) {
        console.error('Error fetching ticket:', error)
        throw error
      } finally {
        this.loading = false
      }
    },

    async createTicket(ticketData) {
      this.loading = true
      try {
        const response = await api.post('/api/tickets', ticketData)
        if (response.data.success) {
          // Recarregar a lista após criar
          await this.fetchTickets(this.pagination.current_page, this.filters)
          return response.data.data
        }
      } catch (error) {
        console.error('Error creating ticket:', error)
        throw error
      } finally {
        this.loading = false
      }
    },

    async updateTicket(id, ticketData) {
      this.loading = true
      try {
        const response = await api.put(`/api/tickets/${id}`, ticketData)
        if (response.data.success) {
          // Recarregar a lista após atualizar
          await this.fetchTickets(this.pagination.current_page, this.filters)
          return response.data.data
        }
      } catch (error) {
        console.error('Error updating ticket:', error)
        throw error
      } finally {
        this.loading = false
      }
    },

    async deleteTicket(id) {
      console.log('deleteTicket called with id:', id)
      this.loading = true
      try {
        console.log('Making DELETE request to:', `/api/tickets/${id}`)
        const response = await api.delete(`/api/tickets/${id}`)
        console.log('Delete response:', response.data)
        if (response.data.success) {
          console.log('Delete successful, reloading tickets...')
          // Recarregar a lista após deletar
          await this.fetchTickets(this.pagination.current_page, this.filters)
          return true
        }
      } catch (error) {
        console.error('Error deleting ticket:', error)
        throw error
      } finally {
        this.loading = false
      }
    },

    setFilters(filters) {
      this.filters = { ...this.filters, ...filters }
    },

    clearFilters() {
      this.filters = {
        title: '',
        description: '',
        status: '',
        category_id: '',
        created_by: ''
      }
    },

    cleanEmptyParams(params) {
      const clean = {}
      Object.keys(params).forEach(key => {
        const value = params[key]
        if (value !== '' && value !== null && value !== undefined) {
          clean[key] = value
        }
      })
      return clean
    }
  }
}) 