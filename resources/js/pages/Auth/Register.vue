<template>
    <!--begin::Wrapper-->
    <AuthLayout>
        <div class="w-lg-500px p-10">
            <!--begin::Form-->
            <VForm
                class="form w-100 fv-plugins-bootstrap5 fv-plugins-framework"
                novalidate
                @submit="onSubmitRegister"
                id="kt_login_signup_form"
                :validation-schema="registration"
            >
                <!--begin::Heading-->
                <div class="mb-10 text-center">
                    <!--begin::Title-->
                    <h1 class="text-gray-900 mb-3">Create an Account</h1>
                    <!--end::Title-->

                    <!--begin::Link-->
                    <div class="text-gray-500 fw-semibold fs-4">
                        Already have an account?

                        <Link :href="$route('login')" class="link-primary fw-bold">
                            Sign in here
                        </Link>
                    </div>
                    <!--end::Link-->
                </div>
                <!--end::Heading-->

                <!--begin::Input group-->
                <div class="fv-row mb-7">
                    <label class="form-label fw-bold text-gray-900 fs-6">Full Name</label>
                    <Field
                        class="form-control form-control-lg form-control-solid"
                        style="background-color: var(--bs-gray-200);"
                        type="text"
                        placeholder=""
                        name="name"
                        v-model="form.name"
                        autocomplete="off"
                    />
                    <div class="fv-plugins-message-container">
                        <div class="fv-help-block">
                            <ErrorMessage name="name" />
                        </div>
                    </div>
                </div>
                <!--end::Input group-->

                <!--begin::Input group-->
                <div class="fv-row mb-7">
                    <label class="form-label fw-bold text-gray-900 fs-6">Email</label>
                    <Field
                        class="form-control form-control-lg form-control-solid"
                        style="background-color: var(--bs-gray-200);"
                        type="email"
                        placeholder=""
                        name="email"
                        v-model="form.email"
                        autocomplete="off"
                    />
                    <div class="fv-plugins-message-container">
                        <div class="fv-help-block">
                            <ErrorMessage name="email" />
                        </div>
                    </div>
                </div>
                <!--end::Input group-->

                <!--begin::Input group-->
                <div class="fv-row mb-7">
                    <label class="form-label fw-bold text-gray-900 fs-6">Phone Number</label>
                    <Field
                        class="form-control form-control-lg form-control-solid"
                        style="background-color: var(--bs-gray-200);"
                        type="text"
                        placeholder=""
                        name="phone_number"
                        v-model="form.phone_number"
                        autocomplete="off"
                    />
                    <div class="fv-plugins-message-container">
                        <div class="fv-help-block">
                            <ErrorMessage name="phone_number" />
                        </div>
                    </div>
                </div>
                <!--end::Input group-->

                <!--begin::Input group-->
                <div class="mb-10 fv-row" data-kt-password-meter="true">
                    <!--begin::Wrapper-->
                    <div class="mb-1">
                        <!--begin::Label-->
                        <label class="form-label fw-bold text-gray-900 fs-6">
                            Password
                        </label>
                        <!--end::Label-->

                        <!--begin::Input wrapper-->
                        <div class="position-relative mb-3">
                            <Field
                                class="form-control form-control-lg form-control-solid"
                                style="background-color: var(--bs-gray-200);"
                                type="password"
                                placeholder=""
                                name="password"
                                v-model="form.password"
                                autocomplete="off"
                            />
                            <div class="fv-plugins-message-container">
                                <div class="fv-help-block">
                                    <ErrorMessage name="password" />
                                </div>
                            </div>
                        </div>
                        <!--end::Input wrapper-->
                    </div>
                    <!--end::Wrapper-->
                    <!--begin::Hint-->
                    <div class="text-muted">
                        Use at least 6 characters.
                    </div>
                    <!--end::Hint-->
                </div>
                <!--end::Input group--->

                <!--begin::Input group-->
                <div class="fv-row mb-10">
                    <label class="form-label fw-bold text-gray-900 fs-6"
                    >Confirm Password</label
                    >
                    <Field
                        class="form-control form-control-lg form-control-solid"
                        style="background-color: var(--bs-gray-200);"
                        type="password"
                        placeholder=""
                        name="password_confirmation"
                        v-model="form.password_confirmation"
                        autocomplete="off"
                    />
                    <div class="fv-plugins-message-container">
                        <div class="fv-help-block">
                            <ErrorMessage name="password_confirmation" />
                        </div>
                    </div>
                </div>
                <!--end::Input group-->

                <!--begin::Actions-->
                <div class="text-center">
                    <button
                        id="kt_sign_up_submit"
                        ref="submitButton"
                        type="submit"
                        class="btn btn-lg btn-primary w-100 mb-5"
                    >
                        <span class="indicator-label"> Create Account </span>
                        <span class="indicator-progress">
              Please wait...
              <span
                  class="spinner-border spinner-border-sm align-middle ms-2"
              ></span>
            </span>
                    </button>
                </div>
                <!--end::Actions-->
            </VForm>
            <!--end::Form-->
        </div>
    </AuthLayout>
    <!--end::Wrapper-->
</template>

<script>
import { ref } from "vue";
import { ErrorMessage, Field, Form as VForm } from "vee-validate";
import { useForm, router, Link } from "@inertiajs/vue3";
import * as Yup from "yup";
import Swal from "sweetalert2/dist/sweetalert2.js";
import AuthLayout from "@/layouts/AuthLayout.vue";
import { getAssetPath } from "@/core/helpers/assets";

export default {
    name: "sign-up",
    components: {
        Link,
        Field,
        VForm,
        ErrorMessage,
        AuthLayout,
    },
    setup() {
        const submitButton = ref(null);

        // Inertia form - matches your RegisterController validation
        const form = useForm({
            name: "",
            email: "",
            password: "",
            password_confirmation: "",
            phone_number: "",
        });

        // VeeValidate schema
        const registration = Yup.object().shape({
            name: Yup.string().max(30).required().label("Name"),
            email: Yup.string().email().required().label("Email"),
            password: Yup.string().min(6).required().label("Password"),
            password_confirmation: Yup.string()
                .required()
                .oneOf([Yup.ref("password")], "Passwords must match")
                .label("Password Confirmation"),
            phone_number: Yup.string().max(20).required().label("Phone Number"),
        });

        const onSubmitRegister = () => {
            if (submitButton.value) {
                submitButton.value.disabled = true;
                submitButton.value.setAttribute("data-kt-indicator", "on");
            }

            form.post("/register", {
                preserveScroll: true,
                onSuccess: () => {
                    Swal.fire({
                        text: "Registration successful! Please login to continue.",
                        icon: "success",
                        buttonsStyling: false,
                        confirmButtonText: "Go to Login",
                        heightAuto: false,
                        customClass: {
                            confirmButton: "btn fw-semibold btn-light-primary",
                        },
                    }).then((result) => {
                        // Redirect to login page
                        if (result.isConfirmed) {
                            router.get('/login');
                        }
                    });
                },
                onError: (errors) => {
                    Swal.fire({
                        text: Object.values(errors)[0] || 'Registration failed. Please try again.',
                        icon: "error",
                        buttonsStyling: false,
                        confirmButtonText: "Try again!",
                        heightAuto: false,
                        customClass: {
                            confirmButton: "btn fw-semibold btn-light-danger",
                        },
                    });

                    if (submitButton.value) {
                        submitButton.value.disabled = false;
                        submitButton.value.removeAttribute("data-kt-indicator");
                    }
                },
                onFinish: () => {
                    if (submitButton.value) {
                        submitButton.value.disabled = false;
                        submitButton.value.removeAttribute("data-kt-indicator");
                    }
                }
            });
        };

        return {
            form,
            registration,
            onSubmitRegister,
            submitButton,
            getAssetPath,
        };
    },
};
</script>
