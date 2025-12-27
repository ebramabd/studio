<template>
    <div class="modal fade show d-block" tabindex="-1" role="dialog" style="background-color: rgba(0,0,0,0.5);">
        <div class="modal-dialog modal-dialog-centered mw-650px">
            <div class="modal-content">
                <div class="modal-header">
                    <h2 class="fw-bold">{{ isEditing ? 'Update' : 'Add a' }} Permission</h2>
                    <button type="button" class="btn btn-icon btn-sm btn-active-icon-primary" @click="close">
                        <KTIcon icon-name="cross" icon-class="fs-1" />
                    </button>
                </div>
                <div class="modal-body scroll-y mx-5 mx-xl-15 my-7">
                    <form @submit.prevent="submitForm">
                        <div class="fv-row mb-7">
                            <label class="fs-6 fw-semibold form-label mb-2">
                                <span class="required">Permission Name</span>
                                <i class="fas fa-exclamation-circle ms-2 fs-7"
                                   data-bs-toggle="popover"
                                   data-bs-trigger="hover"
                                   data-bs-html="true"
                                   data-bs-content="Permission names is required to be unique."></i>
                            </label>
                            <input
                                v-model="form.name"
                                class="form-control form-control-solid"
                                autocomplete="off"
                                placeholder="Enter a permission name"
                                required
                            />
                            <div v-if="errors.name" class="text-danger mt-2">{{ errors.name[0] }}</div>
                        </div>
                        <div class="text-center pt-15">
                            <button type="button" class="btn btn-light me-3" @click="close">Discard</button>
                            <button type="submit" class="btn btn-primary" :disabled="loading">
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
import { ref, computed } from 'vue'
import permissionApi from '@/core/data/api/permission.js'

export default {
    name: 'PermissionModal',
    props: {
        permission: {
            type: Object,
            default: null
        }
    },
    emits: ['close', 'saved'],
    setup(props, { emit }) {
        const loading = ref(false)
        const errors = ref({})

        const form = ref({
            name: props.permission?.name || ''
        })

        const isEditing = computed(() => !!props.permission)

        const submitForm = async () => {
            loading.value = true
            errors.value = {}

            try {
                if (isEditing.value) {
                    await permissionApi.updatePermission(props.permission.id, form.value)
                    showSuccessToast('Permission updated successfully')
                } else {
                    await permissionApi.createPermission(form.value)
                    showSuccessToast('Permission created successfully')
                }
                emit('saved')
            } catch (error) {
                if (error.response?.status === 422) {
                    errors.value = error.response.data.errors
                }
                showErrorToast(error.response?.data?.message || 'Failed to save permission')
            } finally {
                loading.value = false
            }
        }

        const close = () => {
            emit('close')
        }

        const showSuccessToast = (message) => {
            // Use your toast notification system
            console.log('Success:', message)
        }

        const showErrorToast = (message) => {
            // Use your toast notification system
            console.error('Error:', message)
        }

        return {
            form,
            loading,
            errors,
            isEditing,
            submitForm,
            close
        }
    }
}
</script>
