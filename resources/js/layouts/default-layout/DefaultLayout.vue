<template>
    <!-- begin:: Body -->
    <App>
        <div class="page d-flex flex-row flex-column-fluid">
            <div
                id="kt_wrapper"
                class="wrapper d-flex flex-column flex-row-fluid"
            >
                <KTHeader />

                <!-- begin:: Content -->
                <div
                    id="kt_content"
                    class="d-flex flex-column-fluid align-items-start"
                    style="max-width: none !important"
                    :class="{
                        'container-fluid': contentWidthFluid,
                        'container-xxl': !contentWidthFluid,
                    }"
                >
                    <KTAside
                        v-if="asideEnabled"
                        :lightLogo="themeLightLogo"
                        :darkLogo="themeDarkLogo"
                    />
                    <div
                        class="content flex-row-fluid"
                        id="kt_content_container"
                    >
                        <slot></slot>
                    </div>

                    <KTSidebar v-if="displaySidebar" />
                </div>
                <!-- end:: Content -->
                <KTFooter />
            </div>

            <PermissionDeniedModal
                v-if="showPermissionDeniedModal"
                :visible="showPermissionDeniedModal"
                :required-permission="requiredPermission"
                @close="hidePermissionModal"
            />
        </div>
        <!-- end:: Body -->
        <KTScrollTop />
        <KTMessengerDrawer />
        <KTActivityDrawer />
        <KTCreateApp />
        <KTInviteFriendsModal />

        <KTToolbarButtons />
        <KTHelpDrawer />
    </App>
</template>

<script lang="ts">
import {
    computed,
    defineComponent,
    nextTick,
    onBeforeMount,
    onMounted,
} from "vue";
import App from "@/App.vue";
import KTAside from "@/layouts/default-layout/components/aside/Aside.vue";
import KTSidebar from "@/layouts/default-layout/components/sidebar/Sidebar.vue";
import KTHeader from "@/layouts/default-layout/components/header/Header.vue";
import KTFooter from "@/layouts/default-layout/components/footer/Footer.vue";
import KTScrollTop from "@/layouts/default-layout/components/extras/ScrollTop.vue";
import KTActivityDrawer from "@/layouts/default-layout/components/drawers/ActivityDrawer.vue";
import KTCreateApp from "@/components/modals/wizards/CreateAppModal.vue";
import KTInviteFriendsModal from "@/components/modals/general/InviteFriendsModal.vue";
import KTToolbarButtons from "@/layouts/default-layout/components/extras/ToolbarButtons.vue";
import KTHelpDrawer from "@/layouts/default-layout/components/extras/HelpDrawer.vue";
import KTMessengerDrawer from "@/layouts/default-layout/components/extras/MessengerDrawer.vue";
import { reinitializeComponents } from "@/core/plugins/keenthemes";
import {
    asideEnabled,
    contentWidthFluid,
    displaySidebar,
    loaderEnabled,
    loaderLogo,
    subheaderDisplay,
    themeDarkLogo,
    themeLightLogo,
    toolbarDisplay,
} from "@/layouts/default-layout/config/helper";
import LayoutService from "@/core/services/LayoutService";
import { usePermissionStore } from "@/stores/permission";
import PermissionDeniedModal from "@/components/modals/permissions/PermissionDeniedModal.vue";

export default defineComponent({
    name: "default-layout",
    components: {
        KTAside,
        KTSidebar,
        KTHeader,
        KTFooter,
        KTScrollTop,
        KTCreateApp,
        KTInviteFriendsModal,
        KTActivityDrawer,
        KTToolbarButtons,
        KTHelpDrawer,
        KTMessengerDrawer,
        PermissionDeniedModal,
        App,
    },
    setup() {
        const permissionStore = usePermissionStore();

        const showPermissionDeniedModal = computed(
            () => permissionStore.showPermissionDeniedModal
        );

        const requiredPermission = computed(
            () => permissionStore.requiredPermission
        );

        const hidePermissionModal = () => {
            permissionStore.hideModal();
        };

        onBeforeMount(() => {
            LayoutService.init();
        });

        onMounted(() => {
            nextTick(() => {
                reinitializeComponents();
            });
        });

        return {
            toolbarDisplay,
            loaderEnabled,
            contentWidthFluid,
            loaderLogo,
            asideEnabled,
            subheaderDisplay,
            displaySidebar,
            themeLightLogo,
            themeDarkLogo,
            showPermissionDeniedModal,
            requiredPermission,
            hidePermissionModal,
        };
    },
});
</script>
