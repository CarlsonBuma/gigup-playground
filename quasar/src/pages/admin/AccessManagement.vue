<template>

    <PageWrapper :rendering="loading" >

        <template #nav>
            <q-tabs v-model="tab">
                <q-tab name="access" label="Access Management" />
            </q-tabs>
            <q-separator class="w-100"/>
        </template>

        <!-- Access -->
        <div class="w-content q-px-md">
            <UserTokens 
                :tokens="appTokens" 
                @search="(email) => searchUser(email)"
                @add="(email, token) => addAccess(email, token)"
            />
            <AccessTable 
                class="q-mt-lg"
                title="APP Access Tokens:"
                :access="userAccess"
                @update="(access) => updateAccess(access.id, access.is_active)"
            />
        </div>
    </PageWrapper>

</template>

<script>
import { ref } from 'vue';
import AccessTable from './components/TokensTable.vue';
import UserTokens from './components/UserTokens.vue';

export default {
    name: 'AdminAccessManagement',
    components: {
        AccessTable, UserTokens
    },

    setup() {
        const loading = ref(false);
        const showAddUserAccessPopup = ref(false);
        const requestedAccessEmail = ref('');

        const prepareAddNewAccess = (email) => {
            showAddUserAccessPopup.value = true;
            requestedAccessEmail.value = email; 
        }

        return {
            tab: ref('access'),
            loading,
            showAddUserAccessPopup,
            requestedAccessEmail,
            prepareAddNewAccess,
        };
    },

    data() {
        return {
            query_email: '-',
            appTokens: [],
            userAccess: [],
            newAccess: {},
        }
    },

    methods: { 
        async searchUser(email) {
            try {
                if(!email) throw 'Email field is required.'
                this.$toast.load();
                const response = await this.$axios.get("/admin/get-user-access", { params: { 
                    email: email
                }});

                this.$toast.success(response.data.message)
                this.appTokens = response.data.app_tokens
                this.userAccess = response.data.access_tokens;
                this.query_email = email
            } catch (error) {
                this.$toast.error(error.response ?? error);
            }
        },

        async addAccess(email, access) {
            try {
                if(!email) throw 'Invalid email.'
                if(!access?.token) throw 'Access toke is required.'

                this.$toast.load();
                const response = await this.$axios.post("/admin/create-user-access", {
                    email: email,
                    access_token: access.token,
                });

                this.$toast.success(response.data.message);
                this.userAccess.unshift(response.data.access);
            } catch (error) {
                this.$toast.error(error.response ?? error);
            }
        },

        async updateAccess(accessID, status){
            try {
                this.$toast.load();
                const response = await this.$axios.post("/admin/update-user-access", {
                    access_id: accessID,
                    is_active: status
                });
                this.$toast.success(response.data.message)
            } catch (error) {
                this.$toast.error(error.response ?? error);
            }
        },
    },
};
</script>
