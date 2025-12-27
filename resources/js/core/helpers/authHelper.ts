import { Ref } from "vue";

import { type User } from "@/types/user";

export class AuthHelper {
    private user: Ref<User | null>;
    private permissions: Ref<string[] | []>;

    constructor(user: Ref<User | null>, permissions: Ref<string[] | []>) {
        this.user = user;
        this.permissions = permissions || [];
    }

    // Flatten all permissions (user + role permissions)
    private getAllPermissions(): string[] {
        if (this.permissions.value?.length == 0) return [];
        return this.permissions.value;
    }

    hasPermission(permission: string): boolean {
        return this.getAllPermissions().includes(permission);
    }

    hasAnyPermission(permissions: string[]): boolean {
        return permissions.some((p) => this.hasPermission(p));
    }

    hasAllPermissions(permissions: string[]): boolean {
        return permissions.every((p) => this.hasPermission(p));
    }

    hasRole(role: string): boolean {
        if (!this.user.value || !this.user.value.roles) return false;
        return this.user.value.roles.some((r) => r.name === role);
    }
}
