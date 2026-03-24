<template>

    <PageWrapper>
        <CardSimple
            class="w-card"
            title="Transfer Account"
            iconHeader="switch_account"
            note="After verify your account, you will be able to login with your new credentials."
        >
            <q-card-section>
                <!-- From Email -->  
                <q-input
                    label="New E-Mail:"
                    v-model="email"
                    type="email"
                    filled
                    readonly
                >
                    <template #prepend>
                        <q-icon name="email" />
                    </template>
                </q-input>

                <!-- Token -->
                <q-input
                    class="q-mt-none"
                    label="Access Token:"
                    v-model="token"
                    disable readonly
                    filled
                >
                    <template #prepend>
                        <q-icon name="key" />
                    </template>
                </q-input>
            </q-card-section>

            <!-- Set Credits-->
            <q-separator />
            <q-card-section>
                <FormWrapper
                    buttonText="Transfer Account"
                    buttonIcon="supervisor_account"
                    @submit="makeValidationRequest(password, password_confirm, agreed)"
                > 
                    <!-- Set New Password -->
                    <p>Choose your password:</p>
                    <div>
                        <q-input
                            label="Enter password"
                            v-model="password"
                            type="password"
                            filled
                        >
                            <!-- Icon -->
                            <template v-slot:prepend>
                                <q-icon name="lock" />
                            </template>
                            
                            <!-- Validation -->
                            <template v-slot:append>
                                <q-icon name="info">
                                    <q-tooltip>
                                        <PasswordCheck
                                            :password="password"
                                            :password_confirm="password_confirm"
                                        />
                                    </q-tooltip>
                                </q-icon>
                            </template>
                        </q-input>
                        <q-input
                            v-model="password_confirm"
                            label="Confirm password"
                            type="password"
                            filled
                        >
                            <template v-slot:prepend>
                                <q-icon name="lock" />
                            </template>
                        </q-input>
                    </div>
                </FormWrapper>
            </q-card-section>
            
            <!-- Terms & Conditions -->
            <q-card-section>
                <p>Please agree Terms-of-use:</p>
                <div class="flex items-center">
                    <q-checkbox v-model="agreed.terms"/>I agree with&nbsp;
                    <router-link target="_blank" to="/legal">Terms &amp; Conditions</router-link>.
                </div>
                <div class="flex items-center">
                    <q-checkbox v-model="agreed.privacy" />I agree with&nbsp;
                    <router-link  target="_blank" to="/legal">Data Privacy</router-link>.
                </div>
            </q-card-section>
        </CardSimple>
    </PageWrapper>

</template>

<script>
import { ref } from 'vue';
import FormWrapper from 'src/components/global/FormWrapper.vue';
import PasswordCheck from 'components/PasswordCheck.vue';

export default {
    name: 'TransferAccount',
    components: {
        FormWrapper, PasswordCheck
    },

    emits: [
        'setSession'
    ],

    setup() {
        return {
            loading: ref(false),
            showTerms: ref(false)
        };
    },
    
    data() {
        return {
            id: this.$route.params.id,
            email: this.$route.params.email,
            token: this.$route.params.token,
            password: '',
            password_confirm: '',
            agreed: {
                terms: false,
                privacy: false,
            }
        };
    },
    
    methods: {
        async makeValidationRequest(pw, pw_confirm, agreed) {
            try {
                // Validate
                const passwordCheck = this.$globals.checkPasswordRequirements(pw, pw_confirm);
                if(passwordCheck) throw passwordCheck;
                if(!agreed.terms || !agreed.privacy) throw 'Please agree to our terms-of-use.'

                // Transfer
                // Fullpath includes Token to verify its user
                this.$toast.load();
                const response = await this.$axios.put(this.$route.fullPath, {
                    'password': pw,
                    'password_confirmation': pw_confirm,
                    'terms': agreed.terms,
                    'privacy': agreed.privacy
                });
                
                // Login
                this.$toast.success(response.data.message)
                this.$emit('setSession');
                this.password = '';
                this.password_confirm = '';
            } catch (error) {
                this.$toast.error(error.response ?? error);
            }
        }
    }
};
</script>
