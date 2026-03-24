import { defineBoot } from '#q-app/wrappers'
import axios from 'axios'

export default defineBoot(({ app }) => {

    // Axios App Setup
    axios.defaults.baseURL = process.env.APP_ENDPOINT_URL,
    axios.defaults.withCredentials = true;
    axios.defaults.withXSRFToken = true;

    // SPA CSRF Protection
    requestCsrfCookie(axios)

    // Make available globally
    app.config.globalProperties.$axios = axios
})

// Initialize CSRF cookie from Laravel Sanctum
// https://laravel.com/docs/12.x/sanctum#spa-authenticating
const requestCsrfCookie = async (axios) => {
    try {
        await axios.get('/sanctum/csrf-cookie')
        console.log("CSRF Protection enabled.")
    } catch (error) {
        console.error('CSRF init failed:', error)
    }
}
