<template>
    <div
        class="modal fade"
        id="kt_modal_car_type"
        ref="addPermissionRef"
        tabindex="-1"
        aria-hidden="true"
    >
        <div class="modal-dialog modal-dialog-centered mw-650px">
            <div class="modal-content">
                <!-- Modal Header -->
                <div class="modal-header">
                    <h2 class="fw-bold">Add a Car</h2>
                    <div
                        id="kt_modal_add_customer_close"
                        data-bs-dismiss="modal"
                        class="btn btn-icon btn-sm btn-active-icon-primary"
                    >
                        <KTIcon icon-name="cross" icon-class="fs-1" />
                    </div>
                </div>

                <!-- Form -->
                <el-form
                    ref="formRef"
                    :model="form"
                    :rules="rules"
                    @submit.prevent="submit"
                >
                    <div class="modal-body py-10 px-lg-17">
                        <div class="scroll-y me-n7 pe-7">
                            <!-- chassis_number -->
                            <div class="fv-row mb-7">
                                <label class="required fs-6 fw-semibold mb-2">Permission Name</label>
                                <el-form-item
                                    prop="permission_name"
                                    aria-placeholder=""
                                    :error="form.errors.permission_name"
                                    required
                                >
                                    <el-input
                                        v-model="form.permission_name"
                                        placeholder="Enter a permission name (e.g., View Dashboard)"
                                    />
                                </el-form-item>

                                <div class="text-muted fs-7 mt-1">
                                    Format: Action Resource (Create, Edit, Delete, View, List)
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Footer -->
                    <div class="modal-footer flex-center">
                        <button
                            type="reset"
                            class="btn btn-light me-3"
                            @click="resetForm"
                        >
                            Discard
                        </button>
                        <button
                            type="submit"
                            class="btn btn-lg btn-primary"
                            :disabled="form.processing"
                        >
                            <span v-if="!form.processing"
                            >Submit
                                <KTIcon
                                    icon-name="arrow-right"
                                    icon-class="fs-2 me-2 me-0"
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
import { defineComponent, ref, onMounted, onBeforeUnmount, nextTick } from "vue";
import Swal from "sweetalert2";
import { hideModal } from "@/core/helpers/modal";
import { getAssetPath } from "@/core/helpers/assets";
import { useForm, router } from "@inertiajs/vue3";

export default defineComponent({
    name: "AddPermissionModal",
    setup(_, { emit }) {
        const formRef = ref(null);
        const addPermissionRef = ref(null);

        const form = useForm({
            permission_name: "",
        });

        const rules = ref({
            permission_name: [
                {
                    required: true,
                    message: "Permission Name is required",
                    trigger: "blur",
                },
            ],
        });

        const hardResetForm = async () => {
            form.permission_name = "";
            form.clearErrors();
            await nextTick();
            formRef.value?.clearValidate();
        };

        const submit = () => {
            if (!formRef.value) return;

            formRef.value.validate((valid) => {
                if (!valid) {
                    Swal.fire(
                        "Error",
                        "Please correct the form errors.",
                        "error"
                    );
                    return;
                }

                form.post("/permissions", {
                    preserveScroll: true,
                    onSuccess: (res) => {
                        Swal.fire(
                            "Success",
                            "Permission added successfully!",
                            "success"
                        ).then(() => {
                            hideModal(addPermissionRef.value);
                            // resetForm();
                            const data = res.props.flash.data;
                            emit("permissionAdded", data);
                            return;
                        });
                    },
                    onError: () => {
                        Swal.fire("Error", "Failed to add car.", "error");
                    },
                });
            });
        };

        const onModalHidden = () => {
            hardResetForm();
        };

        onMounted(() => {
            addPermissionRef.value?.addEventListener(
                "hidden.bs.modal",
                onModalHidden
            );
        });

        onBeforeUnmount(() => {
            addPermissionRef.value?.removeEventListener(
                "hidden.bs.modal",
                onModalHidden
            );
        });

        const resetForm = () => {
            form.reset();
            formRef.value?.clearValidate();
        };

        return {
            formRef,
            addPermissionRef,
            rules,
            form,
            submit,
            resetForm,
            getAssetPath,
        };
    },
});
</script>
