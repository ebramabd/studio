import axios from "axios";
// or just axios if you use global axios

export default {
  async getCustomers() {
    const response = await axios.get("/users");
    return response.data;
  },

  async deleteCustomer(id) {
    return await axios.delete(`/users/${id}`);
  },

  async addCustomer(payload) {
    return await axios.post("/users", payload);
  },
};
