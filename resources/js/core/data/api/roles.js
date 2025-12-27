// roles.js
import axios from 'axios'

export default {
    async getRoles(params = {}) {
        return axios.get('/roles', { params })
    },

    async getRole(id) {
        return axios.get(`/roles/${id}`)
    },

    async getPermissionsForForm() {
        return axios.get('/permissions/formatted')
    },

    async createRole(data) {
        const transformedData = {
            role_name: data.name,
            permissions: Array.isArray(data.permissions) ? data.permissions : []
        }

        return axios.post('/roles', transformedData)
    },

    async getRoleForEdit(id) {
        return axios.get(`/roles/${id}/edit`)
    },

    async updateRole(id, data) {
        // Transform data to match API expectations
        const transformedData = {
            role_name: data.name,
            permissions: Array.isArray(data.permissions) ? data.permissions : []
        }

        return axios.put(`/roles/${id}`, transformedData)
    },

    async deleteRole(id, force = false) {
        return axios.delete(`/roles/${id}`, {
            params: { force }
        })
    },

    async deleteUserFromRole(roleId, userId) {
        return axios.delete(`/roles/${roleId}/users/${userId}`)
    },

    async getRoleUsers(roleId, params = {}) {
        return axios.get(`/roles/${roleId}/users`, { params })
    }
}
