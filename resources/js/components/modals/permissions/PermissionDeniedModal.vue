<template>
    <div v-if="visible" class="modal fade show d-block" tabindex="-1" style="background-color: rgba(0,0,0,0.5)">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header border-0 pb-0">
                    <h5 class="modal-title">Access Denied</h5>
                    <button type="button" class="btn-close" @click="close"></button>
                </div>

                <div class="modal-body pt-0">
                    <div class="text-center mb-4">
                        <i class="bi bi-shield-exclamation text-danger" style="font-size: 4rem;"></i>
                    </div>

                    <h4 class="text-center mb-3">Sorry, you don't have this permission.</h4>

                    <div v-if="requiredPermission" class="alert alert-light-primary mb-4">
                        <i class="bi bi-info-circle me-2"></i>
                        <span v-if="Array.isArray(requiredPermission)">
              Required: <strong>{{ requiredPermission.join(' OR ') }}</strong>
            </span>
                        <span v-else>
              Required: <strong>{{ requiredPermission }}</strong>
            </span>
                    </div>

                    <p class="text-muted text-center">
                        Please contact your administrator if you need access to this feature.
                    </p>
                </div>

                <div class="modal-footer border-0 pt-0">
                    <button type="button" class="btn btn-light" @click="goBack">Go Back</button>
                    <button type="button" class="btn btn-primary" @click="close">OK</button>
                </div>
            </div>
        </div>
    </div>
</template>

<script>
import { useRouter } from 'vue-router';

export default {
    name: 'PermissionDeniedModal',
    props: {
        visible: Boolean,
        requiredPermission: [String, Array]
    },
    emits: ['close'],
    setup(props, { emit }) {
        const router = useRouter();

        const close = () => {
            emit('close');
        };

        const goBack = () => {
            router.push({ name: "dashboard" });
            close();
        };

        return {
            close,
            goBack
        };
    }
}
</script>

<style scoped>
.modal {
    backdrop-filter: blur(2px);
}

.modal-content {
    border-radius: 10px;
    box-shadow: 0 10px 30px rgba(0,0,0,0.3);
}
</style>
