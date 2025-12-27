import axios, { AxiosInstance, AxiosRequestConfig, AxiosResponse } from 'axios';
import { useAuthStore } from '@/stores/auth'

class NewApiService {
    private static instance: NewApiService;
    private api: AxiosInstance;
    private baseURL: string = import.meta.env.VITE_API_URL || 'http://localhost:8000/api';

    private constructor() {
        this.api = axios.create({
            baseURL: this.baseURL,
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
            },
        });

        // Request interceptor
        this.api.interceptors.request.use(
            (config: AxiosRequestConfig) => {
                // You can add auth headers here if needed
                return config;
            },
            (error) => {
                return Promise.reject(error);
            }
        );

        // Response interceptor
        this.api.interceptors.response.use(
            (response: AxiosResponse) => response,
            (error) => {
                if (error.response?.status === 401) {
                    // Handle unauthorized
                    const authStore = useAuthStore();
                    authStore.purgeAuth();
                    window.location.href = '/sign-in';
                }
                return Promise.reject(error);
            }
        );
    }

    public static getInstance(): NewApiService {
        if (!NewApiService.instance) {
            NewApiService.instance = new NewApiService();
        }
        return NewApiService.instance;
    }

    // Set Authorization header
    public setHeader(token: string): void {
        this.api.defaults.headers.common['Authorization'] = `Bearer ${token}`;
    }

    // Remove Authorization header
    public removeHeader(): void {
        delete this.api.defaults.headers.common['Authorization'];
    }

    // HTTP methods
    public get(url: string, config?: AxiosRequestConfig): Promise<AxiosResponse> {
        return this.api.get(url, config);
    }

    public post(url: string, data?: any, config?: AxiosRequestConfig): Promise<AxiosResponse> {
        return this.api.post(url, data, config);
    }

    public put(url: string, data?: any, config?: AxiosRequestConfig): Promise<AxiosResponse> {
        return this.api.put(url, data, config);
    }

    public delete(url: string, config?: AxiosRequestConfig): Promise<AxiosResponse> {
        return this.api.delete(url, config);
    }

    public patch(url: string, data?: any, config?: AxiosRequestConfig): Promise<AxiosResponse> {
        return this.api.patch(url, data, config);
    }
}

export default NewApiService.getInstance();
