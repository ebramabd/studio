<template>
    <!--begin::Wrapper-->
    <AuthLayout>
        <div class="w-lg-500px p-10">
            <!--begin::Form-->
            <VForm
                class="form w-100"
                id="kt_login_signin_form"
                @submit="onSubmitLogin"
                :validation-schema="login"
                :initial-values="{
                    email: 'admin@demo.com',
                    password: 'demo',
                }"
            >
                <!--begin::Heading-->
                <div class="text-center mb-10">
                    <!--begin::Title-->
                    <h1 class="text-gray-900 mb-3">Sign In</h1>
                    <!--end::Title-->

                    <!--begin::Link-->
                    <div class="text-gray-500 fw-semibold fs-4">
                        New Here?

                        <Link :href="$route('register')" class="link-primary fw-bold">
                            Create an Account
                        </Link>
                    </div>
                    <!--end::Link-->
                </div>
                <!--begin::Heading-->

                <div class="mb-10 bg-light-info p-8 rounded">
                    <div class="text-info">
                        Use account <strong>admin@demo.com</strong> and password
                        <strong>demo</strong> to continue.
                    </div>
                </div>

                <!--begin::Input group-->
                <div class="fv-row mb-10">
                    <!--begin::Label-->
                    <label class="form-label fs-6 fw-bold text-gray-900"
                        >Email</label
                    >
                    <!--end::Label-->

                    <!--begin::Input-->
                    <Field
                        tabindex="1"
                        class="form-control form-control-lg form-control-solid"
                        type="text"
                        v-model="form.email"
                        name="email"
                        autocomplete="off"
                    />
                    <!--end::Input-->
                    <div class="fv-plugins-message-container">
                        <div class="fv-help-block">
                            <ErrorMessage name="email" />
                        </div>
                    </div>
                </div>
                <!--end::Input group-->

                <!--begin::Input group-->
                <div class="fv-row mb-10">
                    <!--begin::Wrapper-->
                    <div class="d-flex flex-stack mb-2">
                        <!--begin::Label-->
                        <label
                            class="form-label fw-bold text-gray-900 fs-6 mb-0"
                            >Password</label
                        >
                        <!--end::Label-->

                        <!--begin::Link-->
                        <a
                            href="/password-reset"
                            class="link-primary fs-6 fw-bold"
                        >
                            Forgot Password ?
                        </a>
                        <!--end::Link-->
                    </div>
                    <!--end::Wrapper-->

                    <!--begin::Input-->
                    <Field
                        tabindex="2"
                        class="form-control form-control-lg form-control-solid"
                        type="password"
                        name="password"
                        v-model="form.password"
                        autocomplete="off"
                    />
                    <!--end::Input-->
                    <div class="fv-plugins-message-container">
                        <div class="fv-help-block">
                            <ErrorMessage name="password" />
                        </div>
                    </div>
                </div>
                <!--end::Input group-->

                <!--begin::Actions-->
                <div class="text-center">
                    <!--begin::Submit button-->
                    <button
                        tabindex="3"
                        type="submit"
                        ref="submitButton"
                        id="kt_sign_in_submit"
                        class="btn btn-lg btn-primary w-100 mb-5"
                    >
                        <span class="indicator-label"> Continue </span>

                        <span class="indicator-progress">
                            Please wait...
                            <span
                                class="spinner-border spinner-border-sm align-middle ms-2"
                            ></span>
                        </span>
                    </button>
                    <!--end::Submit button-->

                    <!--begin::Separator-->
                    <div
                        class="text-center text-muted text-uppercase fw-bold mb-5"
                    >
                        or
                    </div>
                    <!--end::Separator-->

                    <!--begin::Google link-->
                    <a
                        href="#"
                        class="btn btn-flex flex-center btn-light btn-lg w-100 mb-5"
                    >
                        <img
                            alt="Logo"
                            :src="
                                getAssetPath(
                                    'media/svg/brand-logos/google-icon.svg'
                                )
                            "
                            class="h-20px me-3"
                        />
                        Continue with Google
                    </a>
                    <!--end::Google link-->

                    <!--begin::Google link-->
                    <a
                        href="#"
                        class="btn btn-flex flex-center btn-light btn-lg w-100 mb-5"
                    >
                        <img
                            alt="Logo"
                            :src="
                                getAssetPath(
                                    'media/svg/brand-logos/facebook-4.svg'
                                )
                            "
                            class="h-20px me-3"
                        />
                        Continue with Facebook
                    </a>
                    <!--end::Google link-->

                    <!--begin::Google link-->
                    <a
                        href="#"
                        class="btn btn-flex flex-center btn-light btn-lg w-100"
                    >
                        <img
                            alt="Logo"
                            :src="
                                getAssetPath(
                                    'media/svg/brand-logos/apple-black.svg'
                                )
                            "
                            class="h-20px me-3"
                        />
                        Continue with Apple
                    </a>
                    <!--end::Google link-->
                </div>
                <!--end::Actions-->
            </VForm>
            <!--end::Form-->
        </div>
    </AuthLayout>
    <!--end::Wrapper-->
</template>

<script lang="ts">
import { defineComponent, ref } from "vue";
import { ErrorMessage, Field, Form as VForm } from "vee-validate";
import { useForm, Link } from "@inertiajs/vue3";
import * as Yup from "yup";
import Swal from "sweetalert2/dist/sweetalert2.js";
import AuthLayout from "@/layouts/AuthLayout.vue";
import { getAssetPath } from "@/core/helpers/assets";

export default defineComponent({
    name: "sign-in",
    components: {
        Link,
        Field,
        VForm,
        ErrorMessage,
        AuthLayout,
    },
    setup() {
        const submitButton = ref<HTMLButtonElement | null>(null);

        // Inertia form
        const form = useForm({
            email: "admin@demo.com",
            password: "demo",
        });

        // VeeValidate schema
        const login = Yup.object().shape({
            email: Yup.string().email().required().label("Email"),
            password: Yup.string().min(4).required().label("Password"),
        });

        const onSubmitLogin = () => {
            if (submitButton.value) {
                submitButton.value.disabled = true;
                submitButton.value.setAttribute("data-kt-indicator", "on");
            }

            form.post(route("login.post"), {
                preserveScroll: true,
                onSuccess: () => {
                    Swal.fire({
                        text: "You have successfully logged in!",
                        icon: "success",
                        buttonsStyling: false,
                        confirmButtonText: "Ok, got it!",
                        heightAuto: false,
                        customClass: {
                            confirmButton: "btn fw-semibold btn-light-primary",
                        },
                    });
                },
                onError: () => {
                    Swal.fire({
                        text: Object.values(form.errors)[0],
                        icon: "error",
                        buttonsStyling: false,
                        confirmButtonText: "Try again!",
                        heightAuto: false,
                        customClass: {
                            confirmButton: "btn fw-semibold btn-light-danger",
                        },
                    });
                }
            });
        };

        return {
            form,
            login,
            onSubmitLogin,
            submitButton,
            getAssetPath,
        };
    },
});
</script>
