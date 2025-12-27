class NewJwtService {
    private static TOKEN_KEY = 'access_token';
    private static USER_KEY = 'user_data';

    // Save token to localStorage
    public static saveToken(token: string): void {
        localStorage.setItem(this.TOKEN_KEY, token);
    }

    // Get token from localStorage
    public static getToken(): string | null {
        return localStorage.getItem(this.TOKEN_KEY);
    }

    // Remove token from localStorage
    public static destroyToken(): void {
        localStorage.removeItem(this.TOKEN_KEY);
        localStorage.removeItem(this.USER_KEY);
    }

    // Save user data to localStorage
    public static saveUser(user: any): void {
        localStorage.setItem(this.USER_KEY, JSON.stringify(user));
    }

    // Get user data from localStorage
    public static getUser(): any {
        const user = localStorage.getItem(this.USER_KEY);
        return user ? JSON.parse(user) : null;
    }

    // Check if token exists and is not expired
    public static hasToken(): boolean {
        const token = this.getToken();
        if (!token) return false;

        // You can add token expiration check here
        // const payload = JSON.parse(atob(token.split('.')[1]));
        // return payload.exp > Date.now() / 1000;

        return true;
    }

    // Get token payload
    public static getTokenPayload(): any | null {
        const token = this.getToken();
        if (!token) return null;

        try {
            const payload = token.split('.')[1];
            return JSON.parse(atob(payload));
        } catch (error) {
            return null;
        }
    }
}

export default NewJwtService;
