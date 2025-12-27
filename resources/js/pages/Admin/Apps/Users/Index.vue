<template>
    <DefaultLayout>
        <div class="card">
            <div class="card-header border-0 pt-6">
                <!--begin::Card title-->
                <div class="card-title">
                    <!--begin::Search-->
                    <div
                        class="d-flex align-items-center position-relative my-1"
                    >
                        <KTIcon
                            icon-name="magnifier"
                            icon-class="fs-1 position-absolute ms-6"
                        />
                        <input
                            type="text"
                            v-model="search"
                            @input="searchItems()"
                            class="form-control form-control-solid w-250px ps-15"
                            placeholder="Search Users"
                        />
                    </div>
                    <!--end::Search-->
                </div>
                <!--begin::Card title-->
                <!--begin::Card toolbar-->
                <div class="card-toolbar">
                    <!--begin::Toolbar-->
                    <div
                        v-if="selectedIds.length === 0"
                        class="d-flex justify-content-end"
                        data-kt-customer-table-toolbar="base"
                    >
                        <!--begin::Export-->
                        <button
                            type="button"
                            class="btn btn-light-primary me-3"
                            data-bs-toggle="modal"
                            data-bs-target="#kt_customers_export_modal"
                        >
                            <KTIcon icon-name="exit-up" icon-class="fs-2" />
                            Export
                        </button>
                        <!--end::Export-->
                        <!--begin::Add customer-->
                        <button
                            v-if="hasPermission('Create Users')"
                            type="button"
                            class="btn btn-primary"
                            data-bs-toggle="modal"
                            data-bs-target="#kt_modal_add_customer"
                        >
                            <KTIcon icon-name="plus" icon-class="fs-2" />
                            Add User
                        </button>
                        <!--end::Add customer-->
                    </div>
                    <!--end::Toolbar-->
                    <!--begin::Group actions-->
                    <div
                        v-else
                        class="d-flex justify-content-end align-items-center"
                        data-kt-customer-table-toolbar="selected"
                    >
                        <div class="fw-bold me-5">
                            <span class="me-2">{{ selectedIds.length }}</span
                            >Selected
                        </div>
                        <button
                            v-if="hasPermission('Delete Users')"
                            type="button"
                            class="btn btn-danger"
                            @click="deleteFewUsers()"
                        >
                            Delete Selected
                        </button>
                    </div>
                    <!--end::Group actions-->
                    <!--begin::Group actions-->
                    <div
                        class="d-flex justify-content-end align-items-center d-none"
                        data-kt-customer-table-toolbar="selected"
                    >
                        <div class="fw-bold me-5">
                            <span
                                class="me-2"
                                data-kt-customer-table-select="selected_count"
                            ></span
                            >Selected
                        </div>
                        <button
                            v-if="hasPermission('Delete Users')"
                            type="button"
                            class="btn btn-danger"
                            data-kt-customer-table-select="delete_selected"
                        >
                            Delete Selected
                        </button>
                    </div>
                    <!--end::Group actions-->
                </div>
                <!--end::Card toolbar-->
            </div>
            <div class="card-body pt-0">
                <Datatable
                    @on-sort="onSort"
                    @on-items-select="onItemSelect"
                    @page-change="onPageChange"
                    :data="tableData"
                    :header="tableHeader"
                    :enable-items-per-page-dropdown="true"
                    :checkbox-enabled="true"
                    checkbox-label="id"
                    @on-items-per-page-change="itemsPerPageChange"
                    :currentPage="pagination.currentPage"
                    :itemsPerPage="pagination.perPage"
                    :total="pagination.total"
                    :loading="tableLoading"
                >
                    <template v-slot:name="{ row: user }">
                        {{ user.name }}
                    </template>
                    <template v-slot:email="{ row: user }">
                        <a
                            href="#"
                            class="text-gray-600 text-hover-primary mb-1"
                        >
                            {{ user.email }}
                        </a>
                    </template>
                    <template v-slot:phone_number="{ row: user }">
                        <a
                            href="#"
                            class="text-gray-600 text-hover-primary mb-1"
                        >
                            {{ user.phone_number }}
                        </a>
                    </template>
                    <template v-slot:created_at="{ row: user }">
                        <a
                            href="#"
                            class="text-gray-600 text-hover-primary mb-1"
                        >
                            {{ formatDate(user.created_at) }}
                        </a>
                    </template>
                    <template v-slot:actions="{ row: user, index: i }">
                        <a
                            href="javascript:;"
                            class="btn btn-sm btn-light btn-active-light-primary"
                            data-kt-menu-trigger="click"
                            data-kt-menu-placement="bottom-end"
                            data-kt-menu-boundary="viewport"
                            data-kt-menu-popper="off"
                        >
                            Actions
                            <KTIcon icon-name="down" icon-class="fs-5 m-0" />
                        </a>

                        <div
                            class="menu menu-sub menu-sub-dropdown menu-column menu-rounded menu-gray-600 menu-state-bg-light-primary fw-semibold fs-7 w-125px py-4"
                            data-kt-menu="true"
                        >
                            <div class="menu-item px-3">
                                <a
                                    @click="editUser(i)"
                                    class="menu-link px-3"
                                    data-bs-toggle="modal"
                                    data-bs-target="#kt_modal_edit_customer"
                                    >Edit</a
                                >
                            </div>

                            <div class="menu-item px-3">
                                <a
                                    @click="deleteUser(user.id, i)"
                                    class="menu-link px-3"
                                    >Delete</a
                                >
                            </div>
                        </div>
                    </template>
                </Datatable>
            </div>
        </div>

        <ExportCustomerModal></ExportCustomerModal>
        <AddUserModal
            @userAdded="pushUser"
            :roles="roles"
        ></AddUserModal>
        <EditUserModal
            :user="selectedUser"
            :roles="roles"
            @userUpdated="updateUser"
        ></EditUserModal>
    </DefaultLayout>
</template>

<script>
import { getAssetPath } from "@/core/helpers/assets";
import { defineComponent, onMounted, ref } from "vue";
import Datatable from "@/components/kt-datatable/KTDataTable.vue";
import ExportCustomerModal from "@/components/modals/forms/ExportCustomerModal.vue";
import AddUserModal from "@/components/modals/forms/AddUserModal.vue";
import EditUserModal from "@/components/modals/forms/EditUserModal.vue";

import { MenuComponent } from "@/assets/ts/components";
import { nextTick } from "vue";
import { useAuthStore } from "@/stores/auth";
import DefaultLayout from "@/layouts/default-layout/DefaultLayout.vue";
import Swal from "sweetalert2";
import { useForm, router, usePage } from "@inertiajs/vue3";
import debounce from "lodash.debounce";

export default defineComponent({
    name: "users-listing",
    components: {
        Datatable,
        ExportCustomerModal,
        AddUserModal,
        EditUserModal,
        DefaultLayout,
    },
    setup() {

        const tableHeader = ref([
            {
                columnName: "User Name",
                columnLabel: "name",
                sortEnabled: true,
                columnWidth: 175,
            },
            {
                columnName: "Email",
                columnLabel: "email",
                sortEnabled: true,
                columnWidth: 230,
            },
            {
                columnName: "Phone",
                columnLabel: "phone_number",
                sortEnabled: true,
                columnWidth: 230,
            },
            {
                columnName: "Created at",
                columnLabel: "created_at",
                sortEnabled: true,
                columnWidth: 230,
            },
            {
                columnName: "Actions",
                columnLabel: "actions",
                sortEnabled: false,
                columnWidth: 135,
            },
        ]);
        const page = usePage();
        const tableData = ref([...page.props.data]);
        // const initUsers = ref([]);
        const selectedIds = ref([]);
        const search = ref("");
        const selectedUser = ref(null);
        const authStore = useAuthStore();
        const selectedIndex = ref(null);
        const roles = ref("");

        roles.value = page.props.roles;

        const data = page.props.data;
        const tableLoading = ref(false);
        const sort = ref({ label: "", order: "" });
        const pagination = ref({
            total: page.props.pagination.total,
            perPage: page.props.pagination.per_page,
            currentPage: page.props.pagination.current_page,
            lastPage: page.props.pagination.last_page,
        });

        // initUsers.value = [...data];

        const pushUser = (user) => {
            tableData.value.unshift(user);
        };

        const editUser = (i) => {

            selectedUser.value = tableData.value[i];
            selectedIndex.value = i;
        };

        const updateUser = (updateUser) => {
             if (selectedIndex.value !== null) {
                tableData.value[selectedIndex.value] = { ...updateUser };
            }
        };

        const deleteUser = (id, i) => {
            Swal.fire({
                title: "Are you sure?",
                text: "You won't be able to revert this!",
                icon: "warning",
            }).then((result) => {
                if (result.isConfirmed) {
                    router.delete(`/users/${id}`, {
                        preserveState: true,
                        preserveScroll: true,
                        onSuccess: () => {
                            const deletedUser = tableData.value.splice(i, 1)[0];
                             selectedIds.value = selectedIds.value.filter(
                                (id) => id != deletedUser.id
                            );
                            Swal.fire({
                                title: "Deleted!",
                                text: "Your file has been deleted.",
                                icon: "success",
                            });
                        },
                        onError: () => {
                            Swal.fire(
                                "Error",
                                "Failed to delete car.",
                                "error"
                            );
                        },
                    });
                }
            });
        };

        const deleteFewUsers = () => {
            Swal.fire({
                title: "Are you sure?",
                text: "You won't be able to revert this!",
                icon: "warning",
            }).then((result) => {
                if (result.isConfirmed) {
                    selectedIds.value.forEach((id) => {
                        router.delete(`/users/${id}`, {
                            preserveScroll: true,
                            preserveState: false,
                            onSuccess: () => {
                                tableData.value = tableData.value.filter(
                                    (item) => item.id !== id
                                );
                                nextTick(() => MenuComponent.reinitialization());
                                selectedIds.value = [];
                                return;
                            },
                            onError: () => {
                                Swal.fire(
                                    "Error",
                                    "Failed to delete one or more cars.",
                                    "error"
                                );
                            },
                        });
                    });
                }
            });
        };



          /*const deleteFewUsers = () => {
            if (!confirm("Are you sure you want to delete selected cars?"))
                return;

            selectedIds.value.forEach((id) => {
                router.delete(`/users/${id}`, {
                    preserveScroll: true,
                    preserveState: false,
                    onSuccess: () => {
                        tableData.value = tableData.value.filter(
                            (item) => item.id !== id
                        );
                        nextTick(() => MenuComponent.reinitialization());
                        selectedIds.value = [];
                        return;
                    },
                    onError: () => {
                        Swal.fire(
                            "Error",
                            "Failed to delete one or more cars.",
                            "error"
                        );
                    },
                });
            });
        };*/


        const searchItems = async () => {
            debounceSearch();
        };

        const debounceSearch = debounce(() => {
            fetchData(1);
        }, 1000);


        const onSort = (_sort) => {
            if (_sort?.label && _sort?.order) {
                sort.value.label = _sort.label;
                sort.value.order = _sort.order;
                fetchData(1);
            }
        };

        const onItemSelect = (items) => {
            selectedIds.value = items;
        };

        const onPageChange = async (pageNumber) => {
            fetchData(pageNumber);
        };

        const itemsPerPageChange = async (perPage) => {
            pagination.value.perPage = perPage;
            fetchData(1);
        };

        const formatDate = (date) => {
            if (!date) return "";
            const d = new Date(date);

            const day = d.getDate();
            const month = d.getMonth() + 1;
            const year = d.getFullYear();

            return `${day}-${month}-${year}`;
        };


        const updatePaginationData = (data) => {
            pagination.value.currentPage = data.current_page;
            pagination.value.perPage = data.per_page;
            pagination.value.lastPage = data.last_page;
            pagination.value.total = data.total;
        };

        const fetchData = (_page = 1) => {
            const _perPage = pagination.value.perPage;
            const _search = search.value;
            const query = {
                page: _page,
                per_page: _perPage,
                search: _search,
            };
            if (sort.value) {
                query.sort_by = sort.value.label;
                query.sort_direction = sort.value.order;
            }
            tableLoading.value = true;
            router.get(`${page.url}`, query, {
                preserveState: true,
                preserveScroll: true,
                onSuccess: (res) => {
                    tableData.value = res.props.data;
                    updatePaginationData(res.props.pagination);
                },
                onError: (err) => {
                    console.log(err);
                },
                onFinish: () => {
                    tableLoading.value = false;
                },
            });
        };

        onMounted(() => {
            const urlParams = new URLSearchParams(window.location.search);
            const searchTerm = urlParams.get("search"); // Get a specific parameter
            if (searchTerm) {
                search.value = searchTerm;
            }
        });

          const hasPermission = (permission) => {
            return page.props.auth?.permissions?.includes(permission);
        };

        return {
            tableData,
            tableHeader,
            deleteUser,
            editUser,
            selectedUser,
            roles,
            onSort,
            pushUser,
            updateUser,
            deleteFewUsers,
            search,
            searchItems,
            selectedIds,
            // sort,
            itemsPerPageChange,
            onPageChange,
            onItemSelect,
            getAssetPath,
            formatDate,
            hasPermission,
            pagination,
            tableLoading,
        };
    },
});
</script>
