<template>
    <div
        class="modal fade"
        id="kt_modal_edit_role"
        ref="modalRef"
        tabindex="-1"
        aria-hidden="true"
    >
        <div class="modal-dialog modal-dialog-centered mw-750px">
            <div class="modal-content">
                <!-- Modal Header -->
                <div class="modal-header">
                    <h2 class="fw-bold">Update Role</h2>
                    <div
                        id="kt_modal_edit_role_close"
                        data-bs-dismiss="modal"
                        class="btn btn-icon btn-sm btn-active-icon-primary"
                    >
                        <KTIcon icon-name="cross" icon-class="fs-1" />
                    </div>
                </div>

                <!-- Form -->
                <el-form ref="formRef" :model="form" :rules="rules" @submit.prevent="submit">
                    <div class="modal-body py-10 px-lg-17">
                        <div class="scroll-y me-n7 pe-7">
                            <!-- Role Name -->
                            <div class="fv-row mb-10">
                                <label class="fs-5 fw-bold form-label mb-2">
                                    <span class="required">Role name</span>
                                </label>
                                <el-form-item prop="name">
                                    <el-input
                                        v-model="form.name"
                                        placeholder="Enter a role name"
                                    />
                                </el-form-item>
                            </div>

                            <!-- Permissions Section -->
                            <div class="fv-row">
                                <label class="fs-5 fw-bold form-label mb-2"
                                >Role Permissions</label
                                >
                                <div class="table-responsive">
                                    <table class="table align-middle table-row-dashed fs-6 gy-5">
                                        <tbody class="text-gray-600 fw-semibold">
                                        <!-- Select All Row -->
                                        <tr>
                                            <td class="text-gray-800">
                                                Administrator Access
                                                <i
                                                    class="fas fa-exclamation-circle ms-1 fs-7"
                                                    data-bs-toggle="tooltip"
                                                    title="Allows a full access to the system"
                                                ></i>
                                            </td>
                                            <td>
                                                <label
                                                    class="form-check form-check-custom form-check-solid me-9"
                                                >
                                                    <input
                                                        class="form-check-input"
                                                        type="checkbox"
                                                        @change="toggleAllPermissions"
                                                        :checked="allSelected"
                                                    />
                                                    <span class="form-check-label">Select all</span>
                                                </label>
                                            </td>
                                        </tr>

                                        <!-- Permission Categories -->
                                        <tr
                                            v-for="(permissions, category) in formattedPermissions"
                                            :key="category"
                                        >
                                            <td class="text-gray-800">{{ category }}</td>
                                            <td>
                                                <div class="d-flex flex-wrap gap-3">
                                                    <label
                                                        v-for="permission in permissions"
                                                        :key="permission?.id || Math.random()"
                                                        class="form-check form-check-sm form-check-custom form-check-solid"
                                                    >
                                                        <input
                                                            v-if="permission && permission.id"
                                                            class="form-check-input"
                                                            type="checkbox"
                                                            :value="permission.id"
                                                            v-model="form.permissions"
                                                        />
                                                        <span class="form-check-label">{{
                                                                getPermissionDisplayName(permission?.name)
                                                            }}</span>
                                                    </label>
                                                </div>
                                            </td>
                                        </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Footer -->
                    <div class="modal-footer flex-center">
                        <button type="reset" class="btn btn-light me-3" @click="resetForm">
                            Discard
                        </button>
                        <button
                            type="submit"
                            class="btn btn-lg btn-primary"
                            :disabled="form.processing"
                        >
              <span v-if="!form.processing"
              >Submit
                <KTIcon icon-name="arrow-right" icon-class="fs-2 me-2 me-0"
                /></span>
                            <span v-else>
                Please wait...
                <span
                    class="spinner-border spinner-border-sm align-middle ms-2"
                ></span>
              </span>
                        </button>
                    </div>
                </el-form>
            </div>
        </div>
    </div>
</template>

<script>
import { defineComponent, ref, watch, computed } from "vue";
import Swal from "sweetalert2";
import { hideModal } from "@/core/helpers/modal";
import { useForm } from "@inertiajs/vue3";

export default defineComponent({
    name: "EditRoleModal",
    props: {
        role: {
            type: Object,
            default: null,
        },
        formattedPermissions: {
            type: Object,
            default: () => ({}),
        },
    },
    setup(props, { emit }) {
        const formRef = ref(null);
        const modalRef = ref(null);

        const form = useForm({
            id: null,
            name: "",
            permissions: [],
        });

        watch(
            () => props.role,
            (role) => {
                if (role) {
                    form.id = role.id;
                    form.name = role.name;
                    form.permissions = role.permissions
                        ? role.permissions.map((p) => p.id)
                        : [];
                }
            }
        );

        const rules = ref({
            name: [
                {
                    required: true,
                    message: "Role name is required",
                    trigger: "change",
                },
            ],
        });

        // Format permissions by category
        const formattedPermissions = computed(() => {
            return props.formattedPermissions;
        });

        // Get all permission IDs for "select all"
        const allPermissionIds = computed(() => {
            const ids = [];
            if (!props.formattedPermissions) return ids;

            Object.values(props.formattedPermissions).forEach((permissions) => {
                if (Array.isArray(permissions)) {
                    permissions.forEach((permission) => {
                        if (permission && permission.id) {
                            ids.push(permission.id);
                        }
                    });
                }
            });
            return ids;
        });

        // Check if all permissions are selected
        const allSelected = computed(() => {
            return form.permissions.length === allPermissionIds.value.length;
        });

        // Toggle all permissions
        const toggleAllPermissions = () => {
            if (allSelected.value) {
                form.permissions = [];
            } else {
                form.permissions = [...allPermissionIds.value];
            }
        };

        // Get display name for permission
        const getPermissionDisplayName = (name) => {
            if (!name) return "";
            return name;
        };

        // Submit update
        const submit = () => {
            if (!formRef.value) return;

            formRef.value.validate((valid) => {
                if (!valid) return;

                form.put(`/roles/${form.id}`, {
                    preserveScroll: true,
                    onSuccess: (res) => {
                        Swal.fire("Success", "Role updated successfully", "success").then(
                            () => {
                                hideModal(modalRef.value);
                                emit("roleUpdated", res.props.flash.data);
                                return;
                            }
                        );
                    },
                    onError: () => {
                        Swal.fire("Error", "Update failed", "error");
                    },
                });
            });
        };

        const resetForm = () => {
            if (props.role) {
                form.name = props.role.name;
                form.permissions = props.role.permissions
                    ? props.role.permissions.map((p) => p.id)
                    : [];
            }
            formRef.value?.clearValidate();
        };

        return {
            formRef,
            rules,
            modalRef,
            form,
            formattedPermissions,
            allSelected,
            toggleAllPermissions,
            getPermissionDisplayName,
            submit,
            resetForm,
        };
    },
});
</script>
