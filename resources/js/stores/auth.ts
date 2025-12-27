import {ref} from "vue";
import {defineStore} from "pinia";
import ApiService from "@/core/services/ApiService";
import JwtService from "@/core/services/JwtService";

export interface User {
    id: number;
    name: string;
    email: string;
    password: string;
    api_token: string;
    permissions: string[];
    roles: string[];
}

export interface AuthResponse {
    success: boolean;
    message: string;
    data: {
        user: User;
        token: string;
        token_type: string;
    };
}

export const useAuthStore = defineStore("auth", () => {
    const errors = ref({});
    const user = ref<User>({} as User);
    const isAuthenticated = ref(!!JwtService.getToken());

    // Initialize axios with token
    function init() {
        const token = JwtService.getToken();
        if (token) {
            ApiService.setHeader();
            verifyAuth().then(r => true);
        }
    }

    /*function setAuth(authData: AuthResponse['data']) {
        isAuthenticated.value = true;
        user.value = authData.user;

        // Save token
        JwtService.saveToken(authData.token);

        // Set axios Authorization header
        ApiService.setHeader();

        errors.value = {};
    }*/

    function setAuth(authData: AuthResponse['data']) {
        isAuthenticated.value = true;

        // Ensure permissions and roles are always arrays
        user.value = {
            ...authData.user,
            permissions: authData.user.permissions || [],
            roles: authData.user.roles || []
        };

        // Save token
        JwtService.saveToken(authData.token);

        // Set axios Authorization header
        ApiService.setHeader();

        errors.value = {};
    }

    function setError(error: any) {
        errors.value = error?.response?.data?.errors || {
            email: ['Invalid credentials']
        };
    }

    function purgeAuth() {
        isAuthenticated.value = false;
        errors.value = {};
        JwtService.destroyToken();
        ApiService.removeHeader();
        user.value = {} as User;
    }

    /*async function login(credentials) {
        try {
            const { data } = await ApiService.post("login", credentials);

            if (data.success) {
                JwtService.saveToken(data.data.token);
                ApiService.setHeader();
                setAuth(data.data);
                return { success: true };
            }

            setError(data.errors);
            return { success: false, errors: data.errors };

        } catch (error) {
            setError(error);
            return { success: false };
        }
    }*/

    /*async function login(credentials) {
        try {
            const { data } = await ApiService.post("login", credentials);

            if (!data.success) {
                setError({ response: { data: { errors: data.errors } } });
                return { success: false };
            }

            setAuth(data.data);

            ApiService.setHeader();
            console.log("Token stored:", JwtService.getToken());

            return { success: true, data: data.data };

        } catch (error) {
            setError(error);
            return { success: false };
        }
    }*/

    async function login(credentials) {
        try {
            console.log("Login attempt with:", credentials.email);

            const { data } = await ApiService.post("login", credentials);
            console.log("Login response:", data);

            if (!data.success) {
                console.error("Login failed:", data.errors);
                setError({ response: { data: { errors: data.errors } } });
                return { success: false };
            }

            console.log("Setting auth data...");
            setAuth(data.data);

            console.log("Token after setAuth:", JwtService.getToken());
            console.log("User after setAuth:", user.value);

            return { success: true, data: data.data };

        } catch (error) {
            console.error("Login error:", error);
            setError(error);
            return { success: false };
        }
    }

    async function logout() {
        try {
            ApiService.setHeader();
            await ApiService.post("logout");
        } catch (_) {}

        purgeAuth();
    }

    function register(credentials: User) {
        return ApiService.post("register", credentials)
            .then(({data}) => {
                setAuth(data);
            })
            .catch(({response}) => {
                setError(response.data.errors);
            });
    }

    function forgotPassword(email: string) {
        return ApiService.post("forgot_password", email)
            .then(() => {
                setError({});
            })
            .catch(({response}) => {
                setError(response.data.errors);
            });
    }

    async function verifyAuth() {
        const token = JwtService.getToken();

        if (!token) {
            purgeAuth();
            return false;
        }

        ApiService.setHeader();

        try {
            const { data } = await ApiService.get("user");

            if (data?.success) {
                user.value = {
                    ...data.data,
                    permissions: data.data.permissions || [],
                    roles: data.data.roles || []
                };
                isAuthenticated.value = true;
                return true;
            }

            purgeAuth();
            return false;

        } catch (e) {
            console.error("Auth verification failed:", e);
            purgeAuth();
            return false;
        }
    }


    function hasPermission(permission: string): boolean {
        console.log('auth user:', user.value);
        if (!user.value || !user.value.permissions) return false;
        return user.value.permissions.includes(permission);
    }

    function hasAnyPermission(permissions: string[]): boolean {
        if (!user.value || !user.value.permissions) return false;
        return permissions.some(permission => user.value!.permissions.includes(permission));
    }

    function hasAllPermissions(permissions: string[]): boolean {
        if (!user.value || !user.value.permissions) return false;
        return permissions.every(permission => user.value!.permissions.includes(permission));
    }

    function hasRole(role: string): boolean {
        if (!user.value || !user.value.roles) return false;
        return user.value.roles.includes(role);
    }

    // Initialize on store creation
    init();

    return {
        errors,
        user,
        isAuthenticated,
        setAuth,
        setError,
        purgeAuth,
        login,
        logout,
        register,
        forgotPassword,
        verifyAuth,
        hasPermission,
        hasAnyPermission,
        hasAllPermissions,
        hasRole,
    };
});
