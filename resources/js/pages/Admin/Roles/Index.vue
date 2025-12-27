<template>
    <DefaultLayout>
        <div class="d-flex flex-column flex-column-fluid">
            <!-- Toolbar -->
            <div id="kt_app_toolbar" class="app-toolbar py-3 py-lg-6">
                <div
                    id="kt_app_toolbar_container"
                    class="app-container container-xxl d-flex flex-stack"
                >
                    <div
                        class="page-title d-flex flex-column justify-content-center flex-wrap me-3"
                    >
                        <h1
                            class="page-heading d-flex text-dark fw-bold fs-3 flex-column justify-content-center my-0"
                        >
                            Roles List
                        </h1>
                        <ul
                            class="breadcrumb breadcrumb-separatorless fw-semibold fs-7 my-0 pt-1"
                        >
                            <li class="breadcrumb-item text-muted">
                                <a href="/admin/dashboard" class="text-muted text-hover-primary"
                                >Home
                                </a>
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
                    <!-- Row with Cards -->
                    <div class="row row-cols-1 row-cols-md-2 row-cols-xl-3 g-5 g-xl-9">
                        <!-- Role Cards -->
                        <div v-for="(role, index) in rolesData" :key="role.id" class="col-md-4">
                            <div class="card card-flush h-md-100">
                                <!-- Card Header -->
                                <div
                                    class="card-header d-flex justify-content-between align-items-center"
                                >
                                    <div class="card-title">
                                        <h2 class="mb-0">{{ role.name }}</h2>
                                    </div>
                                    <!-- Delete Button -->
                                    <button
                                        v-if="hasPermission('Delete Roles')"
                                        class="btn p-2 d-flex align-items-center delete-role-btn"
                                        @click="deleteItem(role.id, index)"
                                    >
                                        <i
                                            class="bi bi-trash delete-icon fs-5 text-hover-danger"
                                            style="color: #ff6666"
                                        ></i>
                                    </button>
                                </div>

                                <!-- Card Body -->
                                <div class="card-body pt-1">
                                    <!-- Users Count -->
                                    <div class="fw-bold text-gray-600 mb-5">
                                        Total users with this role: {{ role.users_count || 0 }}
                                    </div>

                                    <!-- Permissions -->
                                    <div class="d-flex flex-column text-gray-600">
                                        <template
                                            v-if="role.permissions && role.permissions.length > 0"
                                        >
                                            <div
                                                v-for="permission in role.permissions.slice(0, 5)"
                                                :key="permission?.id || Math.random()"
                                                class="d-flex align-items-center py-2"
                                            >
                                                <span class="bullet bg-primary me-3"></span>
                                                {{ permission?.name || 'Unknown' }}
                                            </div>
                                            <div
                                                v-if="role.permissions.length > 5"
                                                class="d-flex align-items-center py-2"
                                            >
                                                <span class="bullet bg-primary me-3"></span>
                                                <em>and {{ role.permissions.length - 5 }} more...</em>
                                            </div>
                                        </template>
                                        <div v-else class="text-muted">No permissions assigned</div>
                                    </div>
                                </div>

                                <!-- Card Footer -->
                                <div class="card-footer flex-wrap pt-0">
                                    <button
                                        v-if="hasPermission('View Roles')"
                                        class="btn btn-light btn-active-primary my-1 me-2"
                                        @click="viewRole(role)"
                                    >
                                        View Role
                                    </button>

                                    <button
                                        v-if="hasPermission('Update Roles')"
                                        class="btn btn-light btn-active-light-primary my-1"
                                        @click="editItem(index)"
                                    >
                                        Edit Role
                                    </button>
                                </div>
                            </div>
                        </div>

                        <!-- Add Role Card -->
                        <div class="col-md-4" v-if="hasPermission('Create Roles')">
                            <div class="card h-md-100">
                                <div class="card-body d-flex flex-center">
                                    <button
                                        type="button"
                                        class="btn btn-clear d-flex flex-column flex-center"
                                        @click="openAddModal"
                                    >
                                        <div class="fw-bold fs-3 text-gray-600 text-hover-primary">
                                            Add New Role
                                        </div>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <AddRole @roleAdded="pushRole" :formattedPermissions="formattedPermissions" />
        <EditRole
            :role="selectedRole"
            :formattedPermissions="formattedPermissions"
            @roleUpdated="updateRole"
        />
    </DefaultLayout>
</template>

<script>
import { defineComponent, ref, nextTick } from "vue";
import { usePage } from "@inertiajs/vue3";
import { router } from "@inertiajs/vue3";
import DefaultLayout from "@/layouts/default-layout/DefaultLayout.vue";
import AddRole from "@/components/modals/roles/AddRoleModal.vue";
import EditRole from "@/components/modals/roles/EditRoleModal.vue";
import Swal from "sweetalert2";
import { Modal } from "bootstrap";
import {route} from "ziggy-js";

export default defineComponent({
    name: "role-listing",
    components: {
        DefaultLayout,
        AddRole,
        EditRole,
    },
    setup() {
        const page = usePage();
        const rolesData = ref([...page.props.roles]);
        const formattedPermissions = ref(page.props.formattedPermissions || {});

        const selectedRole = ref(null);
        const selectedIndex = ref(null);
        const addModalInstance = ref(null);
        const editModalInstance = ref(null);

        const pushRole = (role) => {
            // Check if role exists
            if (!role) {
                console.error('Role data is null or undefined');
                return;
            }

            // Ensure the role has a users_count property
            if (!role.users_count) {
                role.users_count = 0;
            }
            // Ensure permissions is an array
            if (!role.permissions) {
                role.permissions = [];
            }

            rolesData.value.unshift(role);
        };

        const updateRole = (updatedRole) => {
            if (selectedIndex.value !== null) {
                // Ensure the updated role has required properties
                if (!updatedRole.users_count) {
                    updatedRole.users_count = rolesData.value[selectedIndex.value].users_count || 0;
                }
                if (!updatedRole.permissions) {
                    updatedRole.permissions = [];
                }
                rolesData.value[selectedIndex.value] = { ...updatedRole };
            }
        };

        const hasPermission = (permission) => {
            return page.props.auth?.permissions?.includes(permission);
        };

        const viewRole = (role) => {
            router.visit(route('admin.roles.show', role.id))
        }

        const openAddModal = () => {
            selectedRole.value = null;
            selectedIndex.value = null;

            nextTick(() => {
                const modalEl = document.getElementById('kt_modal_add_role');
                if (modalEl) {
                    if (!addModalInstance.value) {
                        addModalInstance.value = new Modal(modalEl);
                    }
                    addModalInstance.value.show();
                }
            });
        };

        const editItem = (i) => {
            selectedRole.value = rolesData.value[i];
            selectedIndex.value = i;

            nextTick(() => {
                const modalEl = document.getElementById('kt_modal_edit_role');
                if (modalEl) {
                    if (!editModalInstance.value) {
                        editModalInstance.value = new Modal(modalEl);
                    }
                    editModalInstance.value.show();
                }
            });
        };

        const deleteItem = (id, i) => {
            Swal.fire({
                title: "Are you sure?",
                text: "You won't be able to revert this!",
                icon: "warning",
                showCancelButton: true,
                confirmButtonText: "Yes, delete it!",
                cancelButtonText: "Cancel",
            }).then((result) => {
                if (result.isConfirmed) {
                    router.delete(`/roles/${id}`, {
                        preserveScroll: true,
                        onSuccess: () => {
                            rolesData.value.splice(i, 1);
                            Swal.fire({
                                title: "Deleted!",
                                text: "Role has been deleted.",
                                icon: "success",
                            });
                        },
                        onError: () => {
                            Swal.fire("Error", "Failed to delete role.", "error");
                        },
                    });
                }
            });
        };

        return {
            rolesData,
            formattedPermissions,
            selectedRole,
            openAddModal,
            editItem,
            viewRole,
            deleteItem,
            hasPermission,
            pushRole,
            updateRole,
        };
    },
});
</script>

<style scoped>
.delete-role-btn {
    background: transparent;
    border: none;
    cursor: pointer;
}

.delete-icon {
    transition: color 0.2s;
}

.delete-role-btn:hover .delete-icon {
    color: #f1416c !important;
}
</style>
