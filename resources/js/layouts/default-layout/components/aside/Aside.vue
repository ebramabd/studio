<template>
    <!--begin::Aside-->
    <div
        id="kt_aside"
        class="aside py-9"
        data-kt-drawer="true"
        data-kt-drawer-name="aside"
        data-kt-drawer-activate="{default: true, lg: false}"
        data-kt-drawer-overlay="true"
        data-kt-drawer-width="{default:'200px', '300px': '250px'}"
        data-kt-drawer-direction="start"
        data-kt-drawer-toggle="#kt_aside_toggle"
    >
        <!--begin::Aside logo-->
        <div
            class="flex-column-auto px-9 mb-9"
            id="kt_aside_logo"
            style="text-align: center"
        >
            <!--begin::Logo-->
            <Link :href="$route('admin.dashboard')">
                <img
                    style="border-radius: 20px"
                    alt="Logo"
                    :src="getAssetPath('media/logos/com-logo.png')"
                    class="h-100px logo theme-light-show"
                />
                <img
                    style="border-radius: 20px"
                    alt="Logo"
                    :src="getAssetPath('media/logos/com-logo.png')"
                    class="h-100px logo theme-dark-show"
                />
            </Link>
            <!--end::Logo-->
        </div>
        <!--end::Aside logo-->

        <!--begin::Aside menu-->
        <div class="aside-menu flex-column-fluid ps-5 pe-3">
            <KTMenu></KTMenu>
        </div>
        <!--end::Aside menu-->

        <!--begin::Footer-->
        <div class="aside-footer flex-column-auto px-9" id="kt_aside_footer">
            <!--begin::User panel-->
            <div class="d-flex flex-stack">
                <!--begin::Wrapper-->
                <div class="d-flex align-items-center">
                    <!--begin::Avatar-->
                    <div class="symbol symbol-circle symbol-40px">
                        <img
                            :src="userAvatar"
                            alt="photo"
                            v-if="user && user.avatar"
                        />
                        <img
                            :src="getAssetPath('media/avatars/300-1.jpg')"
                            alt="photo"
                            v-else
                        />
                    </div>
                    <!--end::Avatar-->

                    <!--begin::User info-->
                    <div class="ms-2">
                        <!--begin::Name-->
                        <a
                            href="#"
                            class="text-gray-800 text-hover-primary fs-6 fw-bold lh-1"
                        >
                            {{ userName }}
                        </a>
                        <!--end::Name-->

                        <!--begin::Major-->
                        <span class="text-muted fw-semibold d-block fs-7 lh-1">
                            {{ userRole }}
                        </span>
                        <!--end::Major-->
                    </div>
                    <!--end::User info-->
                </div>
                <!--end::Wrapper-->

                <!--begin::User menu-->
                <div class="ms-1">
                    <div
                        class="btn btn-sm btn-icon btn-active-color-primary position-relative me-n2"
                        data-kt-menu-trigger="click"
                        data-kt-menu-overflow="true"
                        data-kt-menu-placement="top-end"
                    >
                        <KTIcon icon-name="setting-2" icon-class="fs-1" />
                    </div>
                    <UserMenu :userName="userName" :userRole="userRole" />
                </div>
                <!--end::User menu-->
            </div>
            <!--end::User panel-->
        </div>
        <!--end::Footer-->
    </div>
    <!--end::Aside-->
</template>

<script lang="ts">
import { getAssetPath } from "@/core/helpers/assets";
import { defineComponent, computed, ref } from "vue";
import { useI18n } from "vue-i18n";
import KTMenu from "@/layouts/default-layout/components/aside/Menu.vue";
import UserMenu from "@/layouts/default-layout/components/menus/UserAccountMenu.vue";
import { asideTheme } from "@/layouts/default-layout/config/helper";
import { usePage, Link } from "@inertiajs/vue3";

import { type User } from "@/types/user";
import { AuthHelper } from "@/core/helpers/authHelper";

export default defineComponent({
    name: "KTAside",
    components: {
        KTMenu,
        UserMenu,
        Link,
    },
    props: {
        lightLogo: String,
        darkLogo: String,
    },
    setup() {
        const { t } = useI18n();
        const page = usePage();
        // Computed properties for user data
        const user = ref<User | null>(page.props.auth?.user || null);
        const permissionsData = ref<string[] | []>(
            page.props.auth?.permissions || []
        );
        // Initialize the helper
        const auth = new AuthHelper(user, permissionsData);
        const permissions = computed(() => auth.getAllPermissions());

        const userName = computed(() => {
            return user.value?.name || user.value?.email || "Guest User";
        });

        const userRole = computed(() => {
            // Use the first role if available, or a default title
            if (user.value?.roles && user.value.roles.length > 0) {
                return user.value.roles[0].name;
            }

            // You can also map roles to display names if needed
            // or use permissions to determine role display
            return permissions.value?.length > 0 ? "Authorized User" : "User";
        });

        const userAvatar = computed(() => {
            // If user has an avatar property in your backend response
            if (user.value?.avatar) {
                return user.value.avatar;
            }

            // Generate initials avatar as fallback
            if (user.value?.name) {
                const initials = user.value.name
                    .split(" ")
                    .map((n) => n[0])
                    .join("")
                    .toUpperCase();
                return `https://ui-avatars.com/api/?name=${initials}&background=random&color=fff`;
            }

            return getAssetPath("media/avatars/300-1.jpg");
        });

        return {
            asideTheme,
            t,
            getAssetPath,
            user,
            userName,
            userRole,
            userAvatar,
        };
    },
});
</script>
