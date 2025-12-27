<template>
    <DefaultLayout>
        <div class="d-flex flex-column flex-column-fluid">
            <!-- Toolbar -->
            <div id="kt_app_toolbar" class="app-toolbar py-3 py-lg-6">
                <div id="kt_app_toolbar_container" class="app-container container-xxl d-flex flex-stack">
                    <div class="page-title d-flex flex-column justify-content-center flex-wrap me-3">
                        <h1 class="page-heading d-flex text-dark fw-bold fs-3 flex-column justify-content-center my-0">
                            View Role Details
                        </h1>
                        <ul class="breadcrumb breadcrumb-separatorless fw-semibold fs-7 my-0 pt-1">
                            <li class="breadcrumb-item text-muted">
                                <router-link to="/admin/dashboard" class="text-muted text-hover-primary">Home
                                </router-link>
                            </li>
                            <li class="breadcrumb-item">
                                <span class="bullet bg-gray-400 w-5px h-2px"></span>
                            </li>
                            <li class="breadcrumb-item text-muted">System Management</li>
                            <li class="breadcrumb-item">
                                <span class="bullet bg-gray-400 w-5px h-2px"></span>
                            </li>
                            <li class="breadcrumb-item text-muted">Roles</li>
                        </ul>
                    </div>
                </div>
            </div>

            <!-- Content -->
            <div id="kt_app_content" class="app-content flex-column-fluid">
                <div id="kt_app_content_container" class="app-container container-xxl">
                    <!-- Loading State -->
<!--                    <div v-if="loading" class="d-flex justify-content-center py-10">
                        <div class="spinner-border text-primary" role="status">
                            <span class="visually-hidden">Loading...</span>
                        </div>
                    </div>-->

                    <!-- Role Details -->
                    <div class="d-flex flex-column flex-lg-row">
                        <!-- Sidebar -->
                        <div class="flex-column flex-lg-row-auto w-100 w-lg-200px w-xl-300px mb-10">
                            <div class="card card-flush">
                                <div class="card-header">
                                    <div class="card-title">
                                        <h2 class="mb-0">{{ role.name }}</h2>
                                    </div>
                                </div>
                                <div class="card-body pt-0">
                                    <!-- Users Count -->
                                    <div class="mb-5">
                                        <div class="text-gray-600 fw-semibold">Total Users</div>
                                        <div class="fw-bold fs-3 text-primary">{{ role.users?.length || 0 }}</div>
                                    </div>

                                    <!-- Permissions -->
                                    <div class="mb-3">
                                        <div class="text-gray-600 fw-semibold">Permissions</div>
                                    </div>
                                    <div class="d-flex flex-column text-gray-600">
                                        <div v-if="role.permissions && role.permissions.length">
                                            <div v-for="permission in role.permissions" :key="permission.id"
                                                 class="d-flex align-items-center py-2">
                                                <span class="bullet bg-primary me-3"></span>
                                                {{ getPermissionDisplayName(permission.name) }}
                                            </div>
                                        </div>
                                        <div v-else class="text-muted">
                                            No permissions assigned
                                        </div>
                                    </div>

                                    <!-- Role Info -->
                                    <div class="mt-5 pt-5 border-top">
                                        <div class="text-gray-600 fw-semibold mb-2">Role Information</div>
                                        <div class="d-flex flex-column fs-7">
                                            <div class="d-flex justify-content-between py-2">
                                                <span class="text-gray-600">Created:</span>
                                                <span class="fw-semibold">{{ formatDate(role.created_at) }}</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Content -->
                        <div class="flex-lg-row-fluid ms-lg-10">
                            <div class="card card-flush mb-6 mb-xl-9">
                                <div class="card-header pt-5">
                                    <div class="card-title">
                                        <h2 class="d-flex align-items-center">
                                            Users Assigned
                                            <span class="text-gray-600 fs-6 ms-1">({{ role.users?.length || 0 }})</span>
                                        </h2>
                                    </div>
                                    <div class="card-toolbar">
                                        <div class="d-flex align-items-center position-relative my-1">
                                            <KTIcon icon-name="magnifier" icon-class="fs-1 position-absolute ms-6"/>
                                            <input
                                                type="text"
                                                v-model="search"
                                                @input="searchUsers()"
                                                class="form-control form-control-solid w-250px ps-15"
                                                placeholder="Search Users"
                                            />
                                        </div>
                                    </div>
                                </div>
                                <div class="card-body pt-0">
                                    <!-- Users Table -->
                                    <div>
                                        <Datatable
                                            @on-sort="onSort"
                                            @on-items-select="onItemSelect"
                                            @page-change="onPageChange"
                                            :data="users"
                                            :header="userTableHeader"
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
                                                <div class="d-flex align-items-center">
                                                    <div class="symbol symbol-circle symbol-50px overflow-hidden me-3">
                                                        <div class="symbol-label">
                                                            <img v-if="user.avatar" :src="user.avatar" class="w-100"
                                                                 alt="User">
                                                            <div v-else
                                                                 class="symbol-label fs-3 bg-light-primary text-primary">
                                                                {{ getUserInitials(user.name) }}
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="d-flex flex-column">
                                                        <span class="text-gray-800 fw-bold">{{ user.name }}</span>
                                                        <span class="text-muted fs-7">{{ user.email }}</span>
                                                        <span v-if="user.roles" class="badge badge-light-primary mt-1"
                                                              style="width: fit-content;">
                                                        {{ user.roles[0]?.name || 'User' }}
                                                    </span>
                                                    </div>
                                                </div>
                                            </template>
                                            <template v-slot:created_at="{ row: user }">
                                                {{ formatDate(user.created_at) }}
                                            </template>
                                            <template v-slot:actions="{ row: user, index: i }">
                                                <button
                                                    class="btn btn-sm btn-danger btn-active-light-danger"
                                                    @click="deleteUser(user.id, i)"
                                                    :disabled="deletingUser"
                                                >
                                                    <span v-if="deletingUser && deletingUserId === user.id"
                                                          class="spinner-border spinner-border-sm me-2"></span>
                                                    <i v-else class="bi bi-trash delete-icon fs-5 me-2"></i>
                                                    {{
                                                        deletingUser && deletingUserId === user.id ? 'Removing...' : 'Remove'
                                                    }}
                                                </button>
                                            </template>
                                        </Datatable>

                                        <!-- Empty State -->
                                        <div v-if="!users.length" class="text-center py-10">
                                            <div class="text-muted fs-5">
                                                <div v-if="search">
                                                    No users found matching "{{ search }}"
                                                </div>
                                                <div v-else>
                                                    No users assigned to this role
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </DefaultLayout>
</template>

<script>
import { ref, onMounted, computed } from 'vue'
import { usePage, router, Link } from '@inertiajs/vue3'
import Datatable from '@/components/kt-datatable/KTDataTable.vue'
import ConfirmModal from '@/components/modals/ConfirmModal.vue'
import Swal from 'sweetalert2'
import DeleteModal from "@/components/modals/DeleteModal.vue";
import DefaultLayout from "@/layouts/default-layout/DefaultLayout.vue";
import {route} from "ziggy-js";
import debounce from "lodash.debounce";

export default {
    name: 'RolesShow',
    components: {
        Link,
        DefaultLayout,
        DeleteModal,
        ConfirmModal,
        Datatable
    },
    setup() {
        const page = usePage()

        const role = computed(() => page.props.role)
        const users = ref([...page.props.users])

        const search = ref('')
        const deletingUser = ref(false)
        const deletingUserId = ref(null)
        const tableLoading = ref(false);
        const sort = ref({ label: "", order: "" });
        const selectedIds = ref([]);

        const pagination = ref({
            total: page.props.pagination.total,
            perPage: page.props.pagination.per_page,
            currentPage: page.props.pagination.current_page,
            lastPage: page.props.pagination.last_page,
        });

        const userTableHeader = [
            { columnName: 'User', columnLabel: 'name', sortEnabled: true, columnWidth: 300 },
            { columnName: 'Joined Date', columnLabel: 'created_at', sortEnabled: true, columnWidth: 150 },
            { columnName: 'Actions', columnLabel: 'actions', sortEnabled: false, columnWidth: 150 },
        ]

        const deleteUser = (id, index) => {
            Swal.fire({
                title: "Are you sure?",
                text: "This user will be removed from the role.",
                icon: "warning",
                showCancelButton: true,
                confirmButtonText: "Yes, remove",
            }).then((result) => {
                if (!result.isConfirmed) return

                router.delete(
                    route('admin.roles.users.destroy', {
                        role: role.value.id,
                        user: id,
                    }),
                    {
                        preserveState: true,
                        preserveScroll: true,
                        onSuccess: () => {
                            const deletedUser = users.value.splice(index, 1)[0];
                            selectedIds.value = selectedIds.value.filter((id) => id !== deletedUser.id);

                            Swal.fire({
                                title: "Removed!",
                                text: "User removed successfully.",
                                icon: "success",
                            })
                        },
                        onError: () => {
                            Swal.fire("Error", "Failed to remove user.", "error")
                        },
                    }
                )
            })
        }

        const searchUsers = () => {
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
            if (!date) return 'N/A'
            return new Date(date).toLocaleDateString('en-US', {
                year: 'numeric',
                month: 'short',
                day: 'numeric'
            })
        }

        const getUserInitials = (name) => {
            if (!name) return 'U'
            return name.split(' ').map(n => n[0]).join('').slice(0, 2)
        }

        const getPermissionDisplayName = (name) => {
            return name?.replace(/_/g, ' ')
                .replace(/\b\w/g, l => l.toUpperCase())
        }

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
            router.get(route('admin.roles.show', role.value.id), query, {
                preserveState: true,
                preserveScroll: true,
                onSuccess: (res) => {
                    users.value = res.props.users;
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
            role,
            users,
            search,
            userTableHeader,
            deletingUser,
            deletingUserId,
            deleteUser,
            formatDate,
            getUserInitials,
            getPermissionDisplayName,
            onSort,
            onPageChange,
            itemsPerPageChange,
            pagination,
            tableLoading,
            searchUsers,
            onItemSelect,
            selectedIds,
        }
    }
}
</script>

<style scoped>
.bullet {
    width: 8px;
    height: 8px;
    border-radius: 50%;
    display: inline-block;
}

.symbol {
    flex-shrink: 0;
}

.badge {
    font-size: 0.75rem;
    padding: 0.25em 0.5em;
}

.card {
    box-shadow: 0 0 20px rgba(0, 0, 0, 0.05);
}

.card-header {
    border-bottom: 1px solid #e4e6ef;
}

.btn-danger:disabled {
    opacity: 0.6;
    cursor: not-allowed;
}
</style>
