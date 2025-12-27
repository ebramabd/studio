import { PiniaPluginContext } from 'pinia'

export function piniaPersist({ store }: PiniaPluginContext) {
    // Read from localStorage on store creation
    const savedState = localStorage.getItem(`pinia-${store.$id}`)
    if (savedState) {
        store.$patch(JSON.parse(savedState))
    }

    // Save to localStorage on state changes
    store.$subscribe((mutation, state) => {
        // Don't persist everything - be selective
        if (store.$id === 'auth') {
            const stateToPersist = {
                user: state.user,
                isAuthenticated: state.isAuthenticated
            }
            localStorage.setItem(`pinia-${store.$id}`, JSON.stringify(stateToPersist))
        }
    })
}
