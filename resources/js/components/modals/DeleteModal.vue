<template>
    <div class="modal fade show d-block" tabindex="-1" role="dialog" style="background-color: rgba(0,0,0,0.5);">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <!-- Warning Icon -->
                <div class="modal-body text-center">
                    <div class="mb-4">
                        <div class="symbol symbol-100px symbol-circle mb-5">
                            <div class="swal2-icon swal2-warning swal2-icon-show" style="display:flex;">
                                <div class="swal2-icon-content">!</div>
                            </div>
                        </div>
                        <h4 class="text-gray-800 fw-bold mb-3">Are You Sure?</h4>
                        <div class="fs-6">
                            {{ message }}
                        </div>
                    </div>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" @click="$emit('cancel')">
                        No, cancel
                    </button>

                    <button type="button" class="btn btn-danger" @click="$emit('confirm')">
                        Yes, remove
                    </button>
                </div>
            </div>
        </div>
    </div>
</template>

<script>
export default {
    name: 'DeleteModal',
    props: {
        message: {
            type: String,
            default: 'Are you sure you want to proceed?'
        },
    },
    emits: ['confirm', 'cancel']
}
</script>

<style scoped>
.symbol {
    display: inline-flex;
    align-items: center;
    justify-content: center;
}

.symbol-100px {
    width: 100px;
    height: 100px;
}

.symbol-circle {
    border-radius: 50%;
}

.symbol-label {
    width: 100%;
    height: 100%;
    display: flex;
    align-items: center;
    justify-content: center;
}

.bg-light-warning {
    background-color: rgba(255, 193, 7, 0.1) !important;
}

.text-warning {
    color: #ffc107 !important;
}

.fs-2x {
    font-size: 2.5rem !important;
}

.bi-question-lg {
    font-size: 3rem;
}
</style>
