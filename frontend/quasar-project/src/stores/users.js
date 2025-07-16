import { defineStore } from 'pinia'
import { api } from 'src/boot/axios'

export const useUsersStore = defineStore('users', {
  state: () => ({
    users: [],
    loading: false,
    pagination: {
      current_page: 1,
      per_page: 10,
      total: 0,
      last_page: 1
    },
    filters: {
      name: '',
      email: ''
    }
  }),

  getters: {
    getUsers: (state) => state.users,
    isLoading: (state) => state.loading,
    getPagination: (state) => state.pagination
  },

  actions: {
    async fetchUsers(page = 1, filters = {}) {
      this.loading = true
      try {
        const params = { page, ...filters }
        const cleanParams = this.cleanEmptyParams(params)
        console.log('Fetching users with params:', cleanParams)
        const response = await api.get('/api/users', { params: cleanParams })
        console.log('Users response:', response.data)
        
        if (response.data.success) {
          this.users = response.data.data
          // Configurar paginação básica para array simples
          this.pagination = {
            current_page: page,
            per_page: 10,
            total: response.data.data.length,
            last_page: Math.ceil(response.data.data.length / 10)
          }
        }
      } catch (error) {
        console.error('Error fetching users:', error)
        throw error
      } finally {
        this.loading = false
      }
    },

    async fetchUser(id) {
      this.loading = true
      try {
        const response = await api.get(`/api/users/${id}`)
        if (response.data.success) {
          return response.data.data
        }
      } catch (error) {
        console.error('Error fetching user:', error)
        throw error
      } finally {
        this.loading = false
      }
    },

    async createUser(userData) {
      this.loading = true
      try {
        const response = await api.post('/api/users', userData)
        if (response.data.success) {
          // Recarregar a lista após criar
          await this.fetchUsers(this.pagination.current_page, this.filters)
          return response.data.data
        }
      } catch (error) {
        console.error('Error creating user:', error)
        throw error
      } finally {
        this.loading = false
      }
    },

    async updateUser(id, userData) {
      this.loading = true
      try {
        const response = await api.put(`/api/users/${id}`, userData)
        if (response.data.success) {
          // Recarregar a lista após atualizar
          await this.fetchUsers(this.pagination.current_page, this.filters)
          return response.data.data
        }
      } catch (error) {
        console.error('Error updating user:', error)
        throw error
      } finally {
        this.loading = false
      }
    },

    async deleteUser(id) {
      this.loading = true
      try {
        const response = await api.delete(`/api/users/${id}`)
        if (response.data.success) {
          // Recarregar a lista após deletar
          await this.fetchUsers(this.pagination.current_page, this.filters)
          return true
        }
      } catch (error) {
        console.error('Error deleting user:', error)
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
        name: '',
        email: ''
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