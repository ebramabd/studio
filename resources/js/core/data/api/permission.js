import axios from "axios";

export default {
    async getPermissions() {
        return axios.get('/permissions')
    },

    async createPermission(data) {
        const transformedData = {
            permission_name: data.name,
        }

        return axios.post('/permissions', transformedData)
    },

    async deletePermission(id) {
        return axios.delete(`/permissions/${id}`)
    }
}
