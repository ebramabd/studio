<template>
    <DefaultLayout>
        <div class="d-flex flex-column flex-column-fluid">
            <!-- Toolbar -->
            <div id="kt_app_toolbar" class="app-toolbar py-3 py-lg-6">
                <div id="kt_app_toolbar_container" class="app-container container-xxl d-flex flex-stack">
                    <div class="page-title d-flex flex-column justify-content-center flex-wrap me-3">
                        <h1 class="page-heading d-flex text-dark fw-bold fs-3 flex-column justify-content-center my-0">
                            Permissions List
                        </h1>
                        <ul class="breadcrumb breadcrumb-separatorless fw-semibold fs-7 my-0 pt-1">
                            <li class="breadcrumb-item text-muted">
                                <router-link to="/admin/dashboard" class="text-muted text-hover-primary">Home
                                </router-link>
                            </li>
                            <li class="breadcrumb-item">
                                <span class="bullet bg-gray-400 w-5px h-2px"></span>
                            </li>
                            <li class="breadcrumb-item text-muted">User Management</li>
                        </ul>
                    </div>
                </div>
            </div>

            <!-- Content -->
            <div id="kt_app_content" class="app-content flex-column-fluid">
                <div id="kt_app_content_container" class="app-container container-xxl">
                    <!-- Card -->
                    <div class="card card-flush">
                        <!-- Card Header -->
                        <div class="card-header mt-6">
                            <div class="card-title">
                                <div class="d-flex align-items-center position-relative my-1 me-5">
                                    <KTIcon icon-name="magnifier" icon-class="fs-1 position-absolute ms-6"/>
                                    <input
                                        type="text"
                                        v-model="search"
                                        @input="searchItems()"
                                        class="form-control form-control-solid w-250px ps-15"
                                        placeholder="Search Permissions"
                                    />
                                </div>
                            </div>
                            <div class="card-toolbar">
                                <!--                                v-if="hasPermission('create_permissions')"-->
                                <button
                                    type="button"
                                    class="btn btn-primary"
                                    data-bs-toggle="modal"
                                    data-bs-target="#kt_modal_car_type"
                                >
                                    <KTIcon icon-name="plus" icon-class="fs-2"/>
                                    Add Permission
                                </button>
                            </div>
                        </div>

                        <!-- Card Body -->
                        <div class="card-body pt-0">
                            <!-- Permissions Table -->
                            <div>
                                <Datatable
                                    @on-sort="onSort"
                                    @on-items-select="onItemSelect"
                                    @page-change="onPageChange"
                                    :data="permissions"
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
                                    <template v-slot:name="{ row: permission }">
                                        <div>
                                        <span class="text-gray-800 fw-bold d-block">
                                            {{ getPermissionDisplayName(permission.name) }}
                                        </span>
                                        </div>
                                    </template>

                                    <template v-slot:assigned_to="{ row: permission }">
                                        <div class="d-flex flex-wrap gap-2">
                                            <template v-if="permission.roles && permission.roles.length > 0">
                                            <span
                                                v-for="role in permission.roles"
                                                :key="role.id"
                                                class="badge badge-light-primary"
                                            >
                                                {{ role.name }}
                                            </span>
                                            </template>
                                            <span v-else class="text-muted fs-7">
                                            Not assigned to any roles
                                        </span>
                                        </div>
                                    </template>

                                    <template v-slot:created_at="{ row: permission }">
                                        {{ formatDate(permission.created_at) }}
                                    </template>

                                    <template v-slot:actions="{ row: permission, index: i }">
                                        <div class="dropdown">
                                            <!--                                            :disabled="!hasPermission('delete_permissions')"-->
                                            <button
                                                class="btn btn-sm btn-danger btn-active-light-primary"
                                                type="button"
                                                @click="deletePermission(permission, i)"
                                            >
                                                <i class="bi bi-trash me-2"></i>
                                                Delete
                                            </button>
                                        </div>
                                    </template>
                                </Datatable>

                                <!-- Empty State -->
                                <div v-if="!permissions.length" class="text-center py-10">
                                    <div class="text-muted fs-5">
                                        <div v-if="search">
                                            No permissions found matching "{{ search }}"
                                        </div>
                                        <div v-else>
                                            No permissions found
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <AddPermissionModel @permissionAdded="pushPermission" />
        </div>
    </DefaultLayout>
</template>

<script>
import { ref, computed, onMounted } from 'vue'
import { usePage, router } from '@inertiajs/vue3'
import Datatable from '@/components/kt-datatable/KTDataTable.vue'
import ConfirmModal from '@/components/modals/ConfirmModal.vue'
import Swal from 'sweetalert2'
import arraySort from 'array-sort'
import {route} from "ziggy-js";
import DefaultLayout from "@/layouts/default-layout/DefaultLayout.vue";
import AddPermissionModel from "@/components/modals/permissions/AddPermissionModel.vue";
import debounce from "lodash.debounce";

export default {
    name: 'PermissionsListing',

    components: {
        AddPermissionModel,
        DefaultLayout,
        Datatable,
        ConfirmModal,
    },

    setup() {
        const page = usePage()
        const permissions = ref([...page.props.permissions])
        const search = ref('')
        const errors = ref({})
        const permissionToDelete = ref(null)
        const tableLoading = ref(false);
        const sort = ref({ label: "", order: "" });
        const selectedIds = ref([]);

        const newPermission = ref({ name: '' })

        const pagination = ref({
            total: page.props.pagination.total,
            perPage: page.props.pagination.per_page,
            currentPage: page.props.pagination.current_page,
            lastPage: page.props.pagination.last_page,
        });

        const tableHeader = [
            { columnName: 'Name', columnLabel: 'name', sortEnabled: true, columnWidth: 250 },
            { columnName: 'Assigned to Roles', columnLabel: 'assigned_to', sortEnabled: false, columnWidth: 300 },
            { columnName: 'Created Date', columnLabel: 'created_at', sortEnabled: true, columnWidth: 150 },
            { columnName: 'Actions', columnLabel: 'actions', sortEnabled: false, columnWidth: 125 },
        ]

        const filteredPermissions = computed(() => {
            if (!search.value) return permissions.value

            const term = search.value.toLowerCase()
            return permissions.value.filter(p =>
                p.name.toLowerCase().includes(term) ||
                getPermissionDisplayName(p.name).toLowerCase().includes(term) ||
                p.roles?.some(r => r.name.toLowerCase().includes(term))
            )
        })

        const pushPermission = (p) => {
            permissions.value.unshift(p);
        };

        const deletePermission = (permission, i) => {
            Swal.fire({
                title: "Are you sure?",
                text: "You will delete this permission",
                icon: "warning",
                showCancelButton: true,
                confirmButtonText: "Yes, remove",
            }).then((result) => {
                if (!result.isConfirmed) return;

                router.delete(
                    route('admin.permissions.destroy', {
                        permission: permission.id,
                    }),
                    {
                        preserveScroll: true,
                        onSuccess: (page) => {
                            const flash = page.props.flash;
                            if (page && flash.success === false) {
                                Swal.fire({
                                    title: "Error",
                                    text: flash.message || "Failed to delete permission.",
                                    icon: "error",
                                });
                                return;
                            }

                            const deletedPermission = permissions.value.splice(i, 1)[0];
                            selectedIds.value = selectedIds.value.filter((id) => id !== deletedPermission.id);

                            Swal.fire({
                                title: "Removed!",
                                text: flash?.message || "Permission deleted successfully.",
                                icon: "success",
                            });
                        },
                        onError: (errors) => {
                            Swal.fire({
                                title: "Error",
                                text: "Failed to delete permission.",
                                icon: "error",
                            });
                        },
                    }
                );
            });
        };

        const searchItems = () => {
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

        const getPermissionDisplayName = (name) =>
            name.replace(/_/g, ' ').replace(/\b\w/g, l => l.toUpperCase())

        const formatDate = (date) =>
            new Date(date).toLocaleDateString('en-US', {
                year: 'numeric',
                month: 'short',
                day: 'numeric',
            })

        const toast = (text) =>
            Swal.fire({
                icon: 'success',
                text,
                confirmButtonClass: 'btn btn-primary',
            })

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
                    permissions.value = res.props.permissions;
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

        return {
            pushPermission,
            search,
            permissions,
            filteredPermissions,
            tableHeader,
            selectedIds,
            errors,
            newPermission,
            permissionToDelete,
            deletePermission,
            getPermissionDisplayName,
            formatDate,
            onSort,
            onPageChange,
            itemsPerPageChange,
            pagination,
            tableLoading,
            searchItems,
            onItemSelect
        }
    },
}
</script>

<style scoped>
.modal-backdrop {
    opacity: 0.5;
}

.badge {
    font-size: 0.85rem;
    padding: 0.35em 0.65em;
}

.dropdown-menu {
    min-width: 150px;
}

.dropdown-item {
    cursor: pointer;
}

.dropdown-item.disabled {
    cursor: not-allowed;
    opacity: 0.6;
}

.table td {
    vertical-align: middle;
}
</style>
