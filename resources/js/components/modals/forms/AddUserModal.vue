<template>
  <div
    class="modal fade"
    id="kt_modal_add_customer"
    ref="addCustomerModalRef"
    tabindex="-1"
    aria-hidden="true"
  >
    <div class="modal-dialog modal-dialog-centered mw-650px">
      <div class="modal-content">
        <!-- Modal Header -->
        <div class="modal-header">
          <h2 class="fw-bold">Add a User</h2>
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
              <!-- Name -->
              <div class="fv-row mb-7">
                <label class="required fs-6 fw-semibold mb-2">Name</label>
                <el-form-item prop="name">
                  <el-input v-model="form.name" />
                </el-form-item>
              </div>

              <!-- Email -->
              <div class="fv-row mb-7">
                <label class="required fs-6 fw-semibold mb-2">Email</label>
                <el-form-item prop="email">
                  <el-input v-model="form.email" />
                </el-form-item>
              </div>


                <!-- role   -->
                <div class="d-flex flex-column mb-7 fv-row">
                    <label class="fs-6 fw-semibold mb-2">
                        <span class="required">Role</span>
                    </label>

                    <el-form-item prop="role">
                        <el-select
                            v-model="form.role"
                            placeholder="Select a role"
                        >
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
                  <el-input v-model="form.phone_number" />
                </el-form-item>
              </div>

                <!-- password -->
              <div class="fv-row mb-7">
                <label class="required fs-6 fw-semibold mb-2">Password</label>
                <el-form-item prop="password">
                  <el-input v-model="form.password" />
                </el-form-item>
              </div>

                  <!-- Confirm Password -->
              <div class="fv-row mb-7">
                <label class="required fs-6 fw-semibold mb-2">Confirm Password</label>
                <el-form-item prop="password_confirmation">
                  <el-input v-model="form.password_confirmation" />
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
import { defineComponent, ref, onMounted } from "vue";
import axios from "axios";
import Swal from "sweetalert2";
import { hideModal } from "@/core/helpers/modal";
import { getAssetPath } from "@/core/helpers/assets";
import { useForm, router } from "@inertiajs/vue3";

export default defineComponent({
    name: "AddCustomerModal",
     props: {
        roles: {type: Object, default: null},
    },
    setup(props, { emit }) {
        const formRef = ref(null);
        const addCustomerModalRef = ref(null);
        const roles = ref([]);
        roles.value = props.roles;

        const form = useForm({
            name: "",
            email: "",
            phone_number: "",
            role: "",
            password: "",
            password_confirmation: "",
        });

        const rules = ref({
            name: [
                {required: true, message: "Name is required", trigger: "blur"}
            ],
            email: [
                {required: true, message: "Email is required", trigger: "blur"},
                {type: "email", message: "Please input a valid email", trigger: "blur"}
            ],
            phone_number: [
                {required: true, message: "Phone number is required", trigger: "blur"}
            ],
            role: [
                {required: true, message: "Role is required", trigger: "change"} // correct
            ],
            password: [
                {required: true, message: "Password is required", trigger: "blur"},
                {min: 6, message: "Password must be at least 6 characters", trigger: "blur"}
            ],
            password_confirmation: [
                {required: true, message: "Please confirm your password", trigger: "blur"}
            ],
        });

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

                form.post("/users", {
                      preserveState: true,
                      preserveScroll: true,
                    onSuccess: (res) => {
                        Swal.fire(
                            "Success",
                            "User added successfully!",
                            "success"
                        ).then(() => {
                            hideModal(addCustomerModalRef.value);
                            resetForm();
                            const data = res.props.flash.data;
                            console.log(data)
                            emit("userAdded", data);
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

        const resetForm = () => {
            form.reset();
            formRef.value?.clearValidate();
        };

        return {
            formRef,
            addCustomerModalRef,
            form,
            rules,
            roles,
            submit,
            resetForm,
            getAssetPath,
        };
    },
});
</script>

