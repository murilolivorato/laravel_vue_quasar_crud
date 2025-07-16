import { defineStore } from 'pinia'
import { api } from 'src/boot/axios'

export const useTicketCategoriesStore = defineStore('ticketCategories', {
  state: () => ({
    categories: [],
    loading: false,
    pagination: {
      current_page: 1,
      per_page: 10,
      total: 0,
      last_page: 1
    },
    filters: {
      name: '',
      created_by: ''
    }
  }),

  getters: {
    getCategories: (state) => state.categories,
    isLoading: (state) => state.loading,
    getPagination: (state) => state.pagination
  },

  actions: {
    async fetchCategories(page = 1, filters = {}) {
      this.loading = true
      try {
        const params = { page, ...filters }
        const cleanParams = this.cleanEmptyParams(params)
        const response = await api.get('/api/ticket-categories', { params: cleanParams })
        
        if (response.data.success) {
          this.categories = response.data.data
          // Configurar paginação básica para array simples
          this.pagination = {
            current_page: page,
            per_page: 10,
            total: response.data.data.length,
            last_page: Math.ceil(response.data.data.length / 10)
          }
        }
      } catch (error) {
        console.error('Error fetching categories:', error)
        throw error
      } finally {
        this.loading = false
      }
    },

    async fetchCategory(id) {
      this.loading = true
      try {
        const response = await api.get(`/api/ticket-categories/${id}`)
        if (response.data.success) {
          return response.data.data
        }
      } catch (error) {
        console.error('Error fetching category:', error)
        throw error
      } finally {
        this.loading = false
      }
    },

    async createCategory(categoryData) {
      this.loading = true
      try {
        const response = await api.post('/api/ticket-categories', categoryData)
        if (response.data.success) {
          // Recarregar a lista após criar
          await this.fetchCategories(this.pagination.current_page, this.filters)
          return response.data.data
        }
      } catch (error) {
        console.error('Error creating category:', error)
        throw error
      } finally {
        this.loading = false
      }
    },

    async updateCategory(id, categoryData) {
      this.loading = true
      try {
        const response = await api.put(`/api/ticket-categories/${id}`, categoryData)
        if (response.data.success) {
          // Recarregar a lista após atualizar
          await this.fetchCategories(this.pagination.current_page, this.filters)
          return response.data.data
        }
      } catch (error) {
        console.error('Error updating category:', error)
        throw error
      } finally {
        this.loading = false
      }
    },

    async deleteCategory(id) {
      this.loading = true
      try {
        const response = await api.delete(`/api/ticket-categories/${id}`)
        if (response.data.success) {
          // Recarregar a lista após deletar
          await this.fetchCategories(this.pagination.current_page, this.filters)
          return true
        }
      } catch (error) {
        console.error('Error deleting category:', error)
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