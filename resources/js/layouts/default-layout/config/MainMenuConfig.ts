// @ts-ignore
import type {MenuItem} from "@/layouts/default-layout/config/types";

const MainMenuConfig: Array<MenuItem> = [
    {
        heading: "dashboard",
        route: "admin.dashboard",
        keenthemesIcon: "black-right",
        bootstrapIcon: "bi-arrow-right",
    },
    {
        heading: "Users",
        route: "admin.users.index",
        keenthemesIcon: "black-right",
        bootstrapIcon: "bi-arrow-right",
        permission: ["List Users"],
         requireAllPermissions: false,
    },
    {
        heading: "Cars",
        route: "admin.dashboard",
        keenthemesIcon: "black-right",
        bootstrapIcon: "bi-arrow-right",
        permission: ["List Cars"],
         requireAllPermissions: false,
    },
    {
        sectionTitle: "System Settings",
        route: "admin.roles.index",
        keenthemesIcon: "element-7",
        bootstrapIcon: "bi-arrow-right",
        permission: ["List Roles", "List Permissions"],
        requireAllPermissions: false,
        pages: [
            {
                heading: "Roles",
                route: "admin.roles.index",
                keenthemesIcon: "element-7",
                bootstrapIcon: "bi-arrow-right",
            },
            {
                heading: "Permissions",
                route: "admin.permissions.index",
                keenthemesIcon: "user-square",
                bootstrapIcon: "bi-person-badge",
            },
        ],
    },
];

export default MainMenuConfig;
