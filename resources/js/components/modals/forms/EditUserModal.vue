<template>
    <div
        class="modal fade"
        id="kt_modal_edit_customer"
        ref="modalRef"
        tabindex="-1"
        aria-hidden="true"
    >
        <div class="modal-dialog modal-dialog-centered mw-650px">
            <div class="modal-content">
                <!-- Modal Header -->
                <div class="modal-header">
                    <h2 class="fw-bold">Edit a User</h2>
                    <div
                        id="kt_modal_edit_customer_close"
                        data-bs-dismiss="modal"
                        class="btn btn-icon btn-sm btn-active-icon-primary"
                    >
                        <KTIcon icon-name="cross" icon-class="fs-1"/>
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
                            <!-- Name -->
                            <div class="fv-row mb-7">
                                <label class="required fs-6 fw-semibold mb-2">Name</label>
                                <el-form-item prop="name">
                                    <el-input v-model="form.name"/>
                                </el-form-item>
                            </div>

                            <!-- Email -->
                            <div class="fv-row mb-7">
                                <label class="required fs-6 fw-semibold mb-2">Email</label>
                                <el-form-item prop="email">
                                    <el-input v-model="form.email"/>
                                </el-form-item>
                            </div>


                            <!-- role -->
                            <div class="d-flex flex-column mb-7 fv-row">
                                <label class="fs-6 fw-semibold mb-2">
                                    <span class="required">Role</span>
                                </label>

                                <!-- ADD el-form-item with prop="role" -->
                                <el-form-item prop="role">
                                    <el-select v-model="form.role" placeholder="Select a role">
                                        <el-option :value="''" label="Select a role..."/>

                                        <el-option
                                            v-for="(item, i) in roles"
                                            :key="`role-${i}`"
                                            :value="item.name"
                                            :label="item.name"
                                        />
                                    </el-select>

                                </el-form-item>
                            </div>

                            <!-- phone -->
                            <div class="fv-row mb-7">
                                <label class="required fs-6 fw-semibold mb-2">Phone Number</label>
                                <el-form-item prop="phone_number">
                                    <el-input v-model="form.phone_number"/>
                                </el-form-item>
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
                            :disabled="loading"
                        >
                            <span v-if="!loading">Submit <KTIcon icon-name="arrow-right"
                                                                 icon-class="fs-2 me-2 me-0"/></span>
                            <span v-else>
                Please wait...
                <span class="spinner-border spinner-border-sm align-middle ms-2"></span>
              </span>
                        </button>
                    </div>
                </el-form>
            </div>
        </div>
    </div>
</template>

<script>
import {defineComponent, ref, watch} from "vue";
import axios from "axios";
import Swal from "sweetalert2";
import {hideModal} from "@/core/helpers/modal";
import { useForm, router } from "@inertiajs/vue3";

export default defineComponent({
    name: "EditCustomerModal",
    props: {
        user: {type: Object, default: null},
        roles: {type: Object, default: null},
    },

    setup(props, {emit}) {
        const formRef = ref(null);
        const modalRef = ref(null);
        const loading = ref(false);

        const roles = ref([]);
        roles.value = props.roles;

        const form = useForm({
            id: "",
            name: "",
            email: "",
            role: "",
            phone_number: "",
        });

        const rules = ref({
            name: [{required: true, message: "Name is required", trigger: "change"}],
            email: [{required: true, message: "Email is required", trigger: "change"}],
            phone_number: [{required: true, message: "phone Number is required", trigger: "change"}],
            role: [{required: true, message: "Role is required", trigger: "change"}],
        });

        watch(
            () => props.user,
            (user) => {
                if (user) {
                    form.id = user.id;
                    form.name = user.name;
                    form.email = user.email;
                    form.role = user.roles?.[0]?.name ?? null;
                    form.phone_number = user.phone_number;
                }
            },
            {immediate: true}
        );

        // Submit update
        const submit = async () => {
            if (!formRef.value) return;

            formRef.value.validate((valid) => {
                if (!valid) return;

                form.put(`/users/${form.id}`, {
                    preserveState: true,
                    preserveScroll: true,
                    onSuccess: (res) => {
                        Swal.fire(
                            "Success",
                            "User updated successfully",
                            "success"
                        ).then(() => {
                            hideModal(modalRef.value);
                            emit("userUpdated", res.props.flash.data);
                            return;
                        });
                    },
                    onError: (errors) => {
                        Swal.fire(
                            "Validation Error",
                            Object.values(errors).flat().join("\n"),
                            "error"
                        );
                    },
                });
            });
        };

        return {
            formRef,
            rules,
            modalRef,
            form,
            submit,
            roles,
            loading,
        };
    },
});
</script>


