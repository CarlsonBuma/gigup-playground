<template>

    <PageWrapper>

        <!-- Header -->
        <template #nav>
            <q-tabs v-model="tab">
                <q-tab name="settings" label="Account Settings" />
            </q-tabs>
            <q-separator class="w-100" />
        </template>
        
        <!-- Account Details -->
        
        <div class="w-card-sm">

            <!-- Avatar -->
            <ImageUpload 
                :ratio="1" 
                :url="$user.user.avatar_src"
                fit="cover"
                @submit="(src) => saveAvatar(src)"
            />

            <!-- Credentials -->
            <CardSimple title="Ownership">
                <q-card-section>
                    <span class="text-caption"><b>ID:</b>&nbsp;#{{ $user.user.id }}</span><br>
                    <span class="text-caption"><b>Username:</b>&nbsp;{{ $user.user.name }}</span><br>
                    <span class="text-caption"><b>E-Mail:</b>&nbsp;{{ $user.user.email }}</span>
                </q-card-section>
            </CardSimple>
        </div>

        <div class="w-avatar">
            <!-- Username -->
            <CardSimple title="Username">
                <template #actions>
                    <q-btn 
                        label="Update"
                        outline
                        color="primary"
                        size="sm"
                        @click="submitUsername()"
                    />
                </template>
                <q-card-section >
                    <q-input 
                        v-model="$user.user.name"
                        dense 
                    />
                </q-card-section>
            </CardSimple> 

            <!-- Password Reset -->
            <CardSimple title="Change password" >
                <template #actions>
                    <q-btn 
                        label="Update"
                        outline
                        color="primary"
                        size="sm"
                        @click="resetPassword()"
                    />
                </template>
                <q-card-section>
                    <q-input
                        label="Current password"
                        type="password"
                        v-model="password.current"
                    />
                    <q-input
                        label="Set password"
                        type="password"
                        v-model="password.new"
                    />
                    <q-input
                        label="Confirm password"
                        type="password"
                        v-model="password.confirm"
                    />
                </q-card-section>
            </CardSimple> 

            <!-- Invalidate -->
            <CardSimple 
                title="Invalidate tokens" 
                note="Selecting this option will remove access from all devices and log you out."
            >
                <template #actions>
                    <q-btn 
                        label="Invalidate"
                        outline
                        color="orange"
                        size="sm"
                        @click="invalidateTokenConfirmation()"
                    />
                </template>
            </CardSimple> 

            <!-- Invalidate -->
            <CardSimple 
                title="Invalidate E-Mail" 
                note="This option is recommended only if you wish to connect your account with one of our login providers."
            >
                <template #actions>
                    <q-btn 
                        label="Invalidate"
                        size="sm" 
                        color="orange" outline
                        @click="invalidateEmailConfirmation()"
                    />
                </template>
            </CardSimple> 
        </div>

        <!-- Account Managment -->
        <div class="w-avatar">
            <!-- Transfer Account -->
            <CardSimple 
                title="Transfer account" 
                tooltipColor="orange"
                note="Update the email address associated with your account. The new email must be verified by its owner to complete the update."
            >
                <template #actions>
                    <q-btn 
                        label="Change owner"
                        size="sm" 
                        color="red" outline
                        @click="transferAccountConfirm(transferEmail, emailPassword)"
                    />
                </template>
                <q-card-section>
                    <q-input
                        label="E-Mail Reference"
                        type="email"
                        v-model="$user.user.email"
                        disable
                    />
                    <q-input
                        label="Transfer account to:"
                        type="email"
                        placeholder="Enter email"
                        v-model="transferEmail"
                    />
                    <q-input
                        label="Confirm by password:"
                        type="password"
                        v-model="emailPassword"
                    />
                </q-card-section>
            </CardSimple>

            <!-- Delete Account -->
            <CardSimple 
                title="Delete Account"
                note="Once the account is deleted, all your personal data and any associated information will be permanently removed from our system."
            >
                <template #actions>
                    <q-btn 
                        label="Delete Account"
                        outline
                        color="red"
                        size="sm"
                        @click="deleteAccountConfirm(deletePassword)"
                    />
                </template>
                <q-card-section >
                    <q-input 
                        label="Confirm by password:" 
                        type="password" 
                        v-model="deletePassword" 
                    />
                </q-card-section>
            </CardSimple>
        </div>
    </PageWrapper>

</template>

<script>
import ImageUpload from 'components/ImageUpload.vue';

export default {
    name: 'UserAccount',
    components: {
        ImageUpload
    },
    
    emits: [
        'removeSession'
    ],

    data() {
        return {
            tab: 'settings',

            password: {
                current: '',
                new: '',
                confirm: ''
            },

            emailPassword: '',
            transferEmail: '',
            deletePassword: ''
        };
    },

    methods: {

        async saveAvatar(image) {
            try {
                const formData = new FormData;
                if(image.file) formData.append("file", image.file);
                this.$toast.load();
                const response = await this.$axios.post('/account/update-avatar', formData);
                this.$toast.success(response.data.message);
                this.$user.user.avatar_src = image.img_src;
            } catch (error) {
                this.$toast.error(error.response ?? error);
            }
        },

        async submitUsername() {
            try {
                if(this.$user.user.name.length === 0) throw ('Please enter name.');
                this.$toast.load();
                const response = await this.$axios.post('/account/update-name', {
                    name: this.$user.user.name
                });
                this.$toast.success(response.data.message);
            } catch (error) {
                this.$toast.error(error.response ?? error);
            }
        },

        async resetPassword() {
            try {

                // Validate Password
                const passwordCheck = this.$globals.checkPasswordRequirements(this.password.new, this.password.confirm);
                if(passwordCheck) throw passwordCheck;

                // Reset Password
                this.$toast.load();
                const response = await this.$axios.post('/account/reset-password', {
                    current_password: this.password.current,
                    new_password: this.password.new,
                    password_confirm: this.password.confirm
                });
                this.$toast.success(response.data.message)
            } catch (error) {
                this.$toast.error(error.response ?? error);
            } finally {
                this.password.current = '';
                this.password.new = '';
                this.password.confirm = '';
            }
        },

        async invalidateTokens() {
            try {
                this.$toast.load();
                const response = await this.$axios.post('/account/invalidate-tokens');
                this.$toast.success(response.data.message)
                this.$user.removeSession()
                this.$router.push('/')
            } catch (error) {
                this.$toast.error(error.response ?? error);
            } finally {
                this.password.current = '';
                this.password.new = '';
                this.password.confirm = '';
            }
        },

        invalidateTokenConfirmation() {
            this.$q.dialog({
                title: 'Invalidation your Tokens',
                message: 'This action will remove access from all your devices. Are you sure you want to proceed?',
                cancel: true,
            }).onOk(() => {
                this.invalidateTokens()
            })
        },

        async invalidateEmail() {
            try {
                this.$toast.load();
                const response = await this.$axios.post('/account/invalidate-email');
                this.$toast.success(response.data.message)
                this.$user.removeSession()
                this.$router.push('/')
            } catch (error) {
                this.$toast.error(error.response ?? error);
            }
        },

        invalidateEmailConfirmation() {
            this.$q.dialog({
                title: 'Email Invalidation',
                message: 'You will need to verify your account again, either using the token sent to your email or through one of our login providers.',
                cancel: true,
            }).onOk(() => {
                this.invalidateEmail()
            })
        },

        async transferAccount(transferMail, password) {
            try {
                if(!transferMail) throw 'Email field is required.';
                if(!password) throw 'Please cofirm by password.';
                this.$toast.load();
                const response = await this.$axios.post('/account/transfer-email', {
                    'email': transferMail,
                    'password': password,
                })
                this.$toast.success(response.data.message);
                this.$user.removeSession()
                this.$router.push('/')
            } catch (error) {
                this.$toast.error(error.response ?? error);
            } finally {
                this.emailPassword = '';
            }
        },

        transferAccountConfirm(transferMail, password) {
            this.$q.dialog({
                title: 'Transfer Account to New Owner',
                message: 'A token will be sent to the new owner for validation. You can continue using your account with your current credentials until the new owner verifies the transfer.',
                cancel: true,
            }).onOk(() => {
                this.transferAccount(transferMail, password)
            })
        },
        
        async deleteAccount(deletePassword) {
            try {
                if(!deletePassword) throw 'Please confirm by your password.'
                this.$toast.load();
                const response = await this.$axios.post('/account/delete', {
                    'password': deletePassword,
                });
                this.$toast.success(response.data.message);
                this.$user.removeSession()
                this.$router.push('/')
            } catch (error) {
                this.$toast.error(error.response ?? error);
            } finally {
                this.deletePassword = '';
            }
        },

        deleteAccountConfirm(deletePassword) {
            this.$q.dialog({
                title: 'Delete Account',
                message: 'Are you sure you want to delete your account? This action is irreversible, and all your data will be permanently removed.',
                cancel: true,
            }).onOk(() => {
                this.deleteAccount(deletePassword)
            })
        }
    }
};
</script>
