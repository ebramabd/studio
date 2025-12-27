<template>
    <div
        class="modal fade"
        id="kt_modal_add_role"
        ref="addRoleRef"
        tabindex="-1"
        aria-hidden="true"
    >
        <div class="modal-dialog modal-dialog-centered mw-750px">
            <div class="modal-content">
                <!-- Modal Header -->
                <div class="modal-header">
                    <h2 class="fw-bold">Add a Role</h2>
                    <div
                        id="kt_modal_add_role_close"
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
                                <el-form-item prop="name" :error="form.errors.name">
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
                                <div v-if="form.errors.permissions" class="text-danger mt-2">
                                    {{ form.errors.permissions }}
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
import { defineComponent, ref, computed } from "vue";
import Swal from "sweetalert2";
import { hideModal } from "@/core/helpers/modal";
import { useForm } from "@inertiajs/vue3";

export default defineComponent({
    name: "AddRoleModal",
    props: {
        formattedPermissions: {
            type: Object,
            default: () => ({}),
        },
    },
    setup(props, { emit }) {
        const formRef = ref(null);
        const addRoleRef = ref(null);

        const form = useForm({
            name: "",
            permissions: [],
        });

        const rules = ref({
            name: [
                {
                    required: true,
                    message: "Role name is required",
                    trigger: "blur",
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

        const submit = () => {
            if (!formRef.value) return;

            formRef.value.validate((valid) => {
                if (!valid) {
                    Swal.fire("Error", "Please correct the form errors.", "error");
                    return;
                }

                form.post("/roles", {
                    preserveScroll: true,
                    onSuccess: (res) => {
                        console.log('Success response:', res);
                        console.log('Flash data:', res.props?.flash);

                        Swal.fire("Success", "Role added successfully!", "success").then(
                            () => {
                                hideModal(addRoleRef.value);
                                resetForm();
                                const newRole = res.props?.flash?.data;
                                emit("roleAdded", newRole);
                                return;
                            }
                        );
                    },
                    onError: (errors) => {
                        console.error('Error adding role:', errors);
                        Swal.fire("Error", "Failed to add role.", "error");
                    },
                });
            });
        };

        const resetForm = () => {
            form.reset();
            formRef.value?.clearValidate();
        };

        return {
            formRef,
            addRoleRef,
            rules,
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
