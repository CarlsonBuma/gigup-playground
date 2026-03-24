<template>

    <PageWrapper :rendering="render">
        <CardSimple goBack class="w-card" title="Login" >

            <!-- Google Authentication -->
            <q-card-section class="flex justify-center">
                <q-btn 
                    outline 
                    color="primary" 
                    label="Sign-In with Google"
                    icon="add_moderator" 
                    @click="redirectToGoogle"  
                />
            </q-card-section>
            
            <!-- Login -->
            <q-separator />
            <q-card-section>
                <FormWrapper
                    buttonText="Login"
                    buttonIcon="verified_user"
                    @submit="loginUser(email, password)"
                >
                    <q-input filled v-model="email" type="email" label="Enter email" autofocus />
                    <q-input filled v-model="password" type="password" label="Enter password" />
                </FormWrapper>
            </q-card-section>

            <!-- Account Access -->
            <q-separator />
            <q-card-section class="row">
                <q-btn 
                    flat class="col-12" 
                    label="Reset password"
                    @click="$router.push('account/password-reset-request')" 
                />
                <q-btn 
                    flat 
                    class="col-12" 
                    label="Create New Account"
                    @click="$router.push('/account/register')" 
                />
                <q-btn 
                    flat 
                    class="col-12" 
                    label="Terms &amp; Conditions"
                    @click="$router.push('legal')" 
                />
            </q-card-section>
        </CardSimple>
    </PageWrapper>

</template>

<script>
import { openURL } from 'quasar';
import { useRoute } from 'vue-router';

export default {
    name: 'UserLogin',
    components: {
        //
    },

    props: {
        render: Boolean,
    },

    emits: [
        'setSession'
    ],

    setup () {
        const route = useRoute();
        const redirect = route.query.redirect || ''
        const googleLogin = process.env.APP_ENDPOINT_URL 
            + "/google-auth/redirect?redirect=" 
            + encodeURIComponent(route.query.redirect || '');

        return {
            redirect,
            googleLogin,
            openURL,
        }
    },
    
    data() {
        return {
            email: '',
            password: '',
        };
    },

    mounted() {

        // Login automatically
        // if login-redirection is required
        this.$emit('setSession', this.redirect)
    },
    
    methods: {

        // Login User - CSRF Protected
        async loginUser(email, password) {
            try {
                this.$toast.load();
                if(!password || !email) throw "Please enter credentials."
                await this.$axios.post("/login", {
                    'email': this.email,
                    'password': this.password,
                });
                
                this.$toast.done()
                this.$emit('setSession', this.redirect)
            } catch (error) {
                // No Error processing
                this.$toast.error(error.response ?? error);
            } finally {
                this.password = '';
            }
        },

        redirectToGoogle() {
            window.location.href = this.googleLogin; // Redirect in the same tab
        },
    }
};
</script>
