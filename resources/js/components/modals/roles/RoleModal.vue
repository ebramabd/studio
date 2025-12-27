<template>
    <div class="modal fade show d-block" tabindex="-1" role="dialog" style="background-color: rgba(0,0,0,0.5);">
        <div class="modal-dialog modal-dialog-centered mw-750px">
            <div class="modal-content">
                <div class="modal-header">
                    <h2 class="fw-bold">{{ isEditing ? 'Update' : 'Add a' }} Role</h2>
                    <button type="button" class="btn btn-icon btn-sm btn-active-icon-primary" @click="close" :disabled="loading">
                        <i class="ki-duotone ki-cross fs-1">
                            <span class="path1"></span>
                            <span class="path2"></span>
                        </i>
                    </button>
                </div>
                <div class="modal-body scroll-y mx-lg-5 my-7">
                    <form @submit.prevent="submitForm">
                        <div class="d-flex flex-column scroll-y me-n7 pe-7">
                            <!-- Role Name Field -->
                            <div class="fv-row mb-10">
                                <label class="fs-5 fw-bold form-label mb-2">
                                    <span class="required">Role name</span>
                                </label>
                                <input
                                    v-model="form.name"
                                    class="form-control form-control-solid"
                                    placeholder="Enter a role name"
                                    required
                                    :disabled="loading"
                                />
                                <div v-if="errors.name" class="text-danger mt-2">{{ errors.name[0] }}</div>
                            </div>
                            <!-- Permissions Section -->
                            <div class="fv-row" v-if="localFormattedPermissions && Object.keys(localFormattedPermissions).length > 0">
                                <label class="fs-5 fw-bold form-label mb-2">Role Permissions</label>
                                <div class="table-responsive">
                                    <table class="table align-middle table-row-dashed fs-6 gy-5">
                                        <tbody class="text-gray-600 fw-semibold">
                                        <!-- Select All Row -->
                                        <tr>
                                            <td class="text-gray-800">
                                                Administrator Access
                                                <i class="fas fa-exclamation-circle ms-1 fs-7" data-bs-toggle="tooltip" title="Allows a full access to the system"></i>
                                            </td>
                                            <td>
                                                <label class="form-check form-check-custom form-check-solid me-9">
                                                    <input
                                                        class="form-check-input"
                                                        type="checkbox"
                                                        @change="toggleAllPermissions"
                                                        :checked="allSelected"
                                                        :disabled="loading"
                                                    />
                                                    <span class="form-check-label">Select all</span>
                                                </label>
                                            </td>
                                        </tr>
                                        <!-- Permission Categories -->
                                        <tr v-for="(permissions, category) in localFormattedPermissions" :key="category">
                                            <td class="text-gray-800">{{ category }}</td>
                                            <td>
                                                <div class="d-flex flex-wrap gap-3">
                                                    <label
                                                        v-for="permission in permissions"
                                                        :key="permission.id"
                                                        class="form-check form-check-sm form-check-custom form-check-solid"
                                                    >
                                                        <input
                                                            class="form-check-input"
                                                            type="checkbox"
                                                            :value="permission.id"
                                                            v-model="selectedPermissionIds"
                                                            :disabled="loading"
                                                        />
                                                        <span class="form-check-label">{{ getPermissionDisplayName(permission.name) }}</span>
                                                    </label>
                                                </div>
                                            </td>
                                        </tr>
                                        </tbody>
                                    </table>
                                </div>
                                <div v-if="errors.permissions" class="text-danger mt-2">{{ errors.permissions[0] }}</div>
                            </div>
                            <div v-else class="text-center py-5">
                                <div class="spinner-border text-primary" role="status">
                                    <span class="visually-hidden">Loading permissions...</span>
                                </div>
                            </div>
                        </div>
                        <div class="text-center pt-15">
                            <button type="button" class="btn btn-light me-3" @click="close" :disabled="loading">
                                Discard
                            </button>
                            <button type="submit" class="btn btn-primary" :disabled="loading || !localFormattedPermissions || Object.keys(localFormattedPermissions).length === 0">
                                <span v-if="!loading">{{ isEditing ? 'Update' : 'Submit' }}</span>
                                <span v-else class="indicator-progress">
                  Please wait...
                  <span class="spinner-border spinner-border-sm align-middle ms-2"></span>
                </span>
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</template>

<script>
import { defineComponent, ref, computed, watch, onMounted } from "vue";
import { useForm } from "@inertiajs/vue3";
import Swal from "sweetalert2";
import axios from "axios";

export default defineComponent({
    name: "RoleModal",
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
    emits: ["close", "saved"],
    setup(props, { emit }) {
        const isEditing = computed(() => !!props.role);
        const loading = ref(false);
        const errors = ref({});
        const permissionsLoading = ref(false);

        const form = useForm({
            name: "",
            permissions: [],
        });

        // Local formatted permissions
        const localFormattedPermissions = ref({});

        // Computed for selectedPermissionIds to match template v-model
        const selectedPermissionIds = computed({
            get: () => form.permissions,
            set: (value) => {
                form.permissions = value;
            },
        });

        // Function to format permissions
        const formatPermissions = (perms) => {
            const groups = {};
            if (perms && Array.isArray(perms) && perms.length > 0) {
                perms.forEach((perm) => {
                    if (!perm || !perm.name) return;
                    const parts = perm.name.split(".");
                    const category = parts[0] || "General";
                    if (!groups[category]) {
                        groups[category] = [];
                    }
                    groups[category].push(perm);
                });
            }
            return groups;
        };

        // Function to fetch permissions
        const fetchPermissions = async () => {
            if (permissionsLoading.value) return;
            permissionsLoading.value = true;
            try {
                const response = await axios.get("/api/permissions"); // Adjust endpoint as needed
                localFormattedPermissions.value = formatPermissions(response.data);
            } catch (error) {
                console.error("Failed to fetch permissions:", error);
                Swal.fire("Error", "Failed to load permissions.", "error");
            } finally {
                permissionsLoading.value = false;
            }
        };

        // Watch prop role to populate form
        watch(
            () => props.role,
            (role) => {
                if (role) {
                    form.name = role.name || "";
                    form.permissions = role.permissions ? role.permissions.map((p) => p.id).filter(id => id) : [];
                } else {
                    form.reset();
                    form.name = "";
                    form.permissions = [];
                }
                errors.value = {};
            },
            { immediate: true }
        );

        // Watch formattedPermissions prop and load if empty
        watch(
            () => props.formattedPermissions,
            (formatted) => {
                if (formatted && Object.keys(formatted).length > 0) {
                    localFormattedPermissions.value = formatted;
                } else {
                    // Fetch if not provided or empty
                    fetchPermissions();
                }
            },
            { immediate: true }
        );

        const toggleAllPermissions = (event) => {
            if (event.target.checked) {
                const allIds = [];
                Object.values(localFormattedPermissions.value).forEach(perms => {
                    perms.forEach(perm => {
                        if (perm && perm.id) allIds.push(perm.id);
                    });
                });
                form.permissions = [...new Set(allIds)]; // Dedupe if any
            } else {
                form.permissions = [];
            }
        };

        const allSelected = computed(() => {
            let allIds = [];
            Object.values(localFormattedPermissions.value).forEach(perms => {
                perms.forEach(perm => {
                    if (perm && perm.id) allIds.push(perm.id);
                });
            });
            allIds = [...new Set(allIds)];
            return allIds.length > 0 && allIds.every((id) => form.permissions.includes(id));
        });

        const getPermissionDisplayName = (name) => {
            if (!name) return "";
            return name
                .split(".")
                .slice(1)
                .join(" ")
                .replace(/_/g, " ")
                .toUpperCase();
        };

        const submitForm = () => {
            if (form.name.trim() === "") {
                errors.value.name = ["Role name is required."];
                Swal.fire("Error", "Please correct the form errors.", "error");
                return;
            }

            loading.value = true;
            const url = isEditing.value ? `/roles/${props.role.id}` : "/roles";
            const method = isEditing.value ? form.put : form.post;

            method.call(form, url, {
                preserveScroll: true,
                onSuccess: (page) => {
                    const savedRole = page.props.flash?.data || {
                        ...form.data(),
                        id: isEditing.value ? props.role.id : Date.now(), // Fallback ID
                        permissions: localFormattedPermissions.value
                            ? (() => {
                                let perms = [];
                                Object.values(localFormattedPermissions.value).forEach(group => {
                                    group.forEach(perm => {
                                        if (perm && form.permissions.includes(perm.id)) {
                                            perms.push(perm);
                                        }
                                    });
                                });
                                return perms;
                            })()
                            : [],
                    };
                    emit("saved", savedRole);
                    emit("close");
                    loading.value = false;
                    Swal.fire("Success!", `Role ${isEditing.value ? "updated" : "added"} successfully!`, "success");
                },
                onError: (err) => {
                    errors.value = err;
                    loading.value = false;
                    Swal.fire("Error", "Failed to save role.", "error");
                },
            });
        };

        const close = () => {
            emit("close");
        };

        return {
            isEditing,
            form,
            errors,
            loading,
            localFormattedPermissions,
            selectedPermissionIds,
            toggleAllPermissions,
            allSelected,
            getPermissionDisplayName,
            submitForm,
            close,
        };
    },
});
</script>
