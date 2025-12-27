import { ref } from 'vue';
import { defineStore } from 'pinia';

export const usePermissionStore = defineStore('permission', () => {
    const showPermissionDeniedModal = ref(false);
    const requiredPermission = ref<string | string[] | null>(null);

    const showModal = (permission: string | string[]) => {
        requiredPermission.value = permission;
        showPermissionDeniedModal.value = true;
    };

    const hideModal = () => {
        showPermissionDeniedModal.value = false;
        requiredPermission.value = null;
    };

    return {
        showPermissionDeniedModal,
        requiredPermission,
        showModal,
        hideModal
    };
});
