<template>

    <PageWrapper :rendering="render">

        <!-- Header -->
        <template #nav>
            <q-tabs v-model="tab" inline-label>
                <q-tab name="index" label="Dashboard" />
                <q-tab name="members" label="Members" disable />
                <q-tab name="add" icon="add" class="text-primary" />
            </q-tabs>
            <q-separator class="w-100" />
        </template>

        <!-- Communities -->
        <q-tab-panels v-model="tab" class="bg-none w-100">
            <q-tab-panel name="index" class="flex justify-center p-0">
                <CardSimple 
                    class="w-card-xl" 
                    title="My Communities:"
                >
                    <!-- Head -->
                    <template #actions>
                        <div class="text-center text-caption">
                            <span class="text-overline">
                                Total:&nbsp;
                                <q-badge color="primary" class="shadow-1 glossy q-pa-sm">{{ $user.shortcuts.length }}</q-badge>
                            </span> 
                        </div>
                    </template>

                    <!-- Community List -->
                    <q-list separator>
                        <!-- Empty -->
                        <q-item v-if="$user.shortcuts.length === 0">
                            <q-item-section>
                                <NoData 
                                    text="No group exists"
                                    cta="Create your first Group and start building your community."
                                />
                            </q-item-section>
                        </q-item>

                        <!-- Community List -->
                        <q-item 
                            v-else
                            v-for="community, index in $user.shortcuts" 
                            :key="index" 
                            clickable  
                        >
                            <!-- Details --> 
                            <q-item-section class="q-py-md">
                        
                                <!-- Details -->
                                <q-item-label lines="1">{{ community.name }}</q-item-label>
                                <q-item-label lines="3" class="q-pt-xs" caption>{{ community.description }}</q-item-label>

                                <!-- Stats -->
                                <div class="row items-center justify-between no-wrap q-pt-md">

                                    <!-- Posting -->
                                    <div class="row items-center">
                                        <q-icon name="chat_bubble_outline" color="grey" class="q-mr-sm" size="18px" />
                                        <q-skeleton type="text" width="30px" />
                                    </div>

                                    <!-- Upcomming Events -->
                                    <div class="row items-center">
                                        <q-icon name="share_location" color="primary" class="q-mr-sm" size="18px" />
                                        <q-skeleton type="text" width="30px" />
                                    </div>

                                    <!-- Memberships -->
                                    <div class="row items-center" @click="goMemberArea(community)">
                                        <q-icon name="diversity_1" color="purple" class="q-mr-sm" size="18px">
                                            <q-tooltip>Memberarea</q-tooltip>
                                        </q-icon>
                                        <span class="text-overline text-purple"><b>{{ community.members }}</b></span>
                                    </div>
                                </div>
                            </q-item-section>

                            <!-- Manage -->
                            <q-item-section avatar>
                                <q-btn-dropdown 
                                    color="grey"
                                    outline dense size="xs"
                                    dropdown-icon="more_vert"
                                >
                                    <q-list separator>
                                        <q-item clickable>
                                            <q-item-section avatar>
                                                <q-toggle 
                                                    :disable="loading"
                                                    v-model="community.is_public"
                                                    @click="publishCommunity(community)"
                                                />
                                            </q-item-section>
                                            <q-item-section>
                                                <q-item-label overline>Is Public</q-item-label>
                                                <q-item-label caption>Publish Community for others!</q-item-label>
                                            </q-item-section>
                                        </q-item>
                                        <q-item 
                                            clickable v-close-popup
                                            @click="selectCommunity(community)"
                                        >
                                            <q-item-section avatar>
                                                <q-icon name="edit" class="q-mx-md" color="green" />
                                            </q-item-section>
                                            <q-item-section>
                                                <q-item-label overline>Edit Community</q-item-label>
                                            </q-item-section>
                                            
                                        </q-item>
                                        <q-item 
                                            clickable v-close-popup
                                            @click="confimResetToken(community)"
                                        >
                                            <q-item-section avatar>
                                                <q-icon name="qr_code" class="q-mx-md" color="orange" />
                                            </q-item-section>
                                            <q-item-section>
                                                <q-item-label overline>Reset Access-Token</q-item-label>
                                            </q-item-section>
                                        </q-item>
                                    </q-list>
                                </q-btn-dropdown>
                            </q-item-section>
                        </q-item>
                    </q-list>
                </CardSimple>
            </q-tab-panel>

            <!-- Members -->
            <q-tab-panel name="members" class="flex justify-center p-0" >
                <CardSimple 
                    class="w-card-xl" 
                    :title="selectedCommunity.name"
                    :description="selectedCommunity.description"
                >
                    <template #actions>
                        <div class="text-center text-caption">
                            <span class="text-overline">
                                Members:&nbsp;
                                <q-badge color="primary" class="shadow-1 glossy q-pa-sm">{{ members.length }}</q-badge>
                            </span> 
                        </div>
                    </template>
                    <q-list separator>
                        <!-- Empty -->
                        <q-item v-if="members.length === 0">
                            <q-item-section>
                                <NoData 
                                    text="No active members yet"
                                    cta="Share your community link or QR code to invite your first members."
                                />
                            </q-item-section>
                        </q-item>

                        <!-- Community List -->
                        <q-item 
                            v-else
                            v-for="member, index in members" 
                            :key="index" 
                            clickable  
                        >
                            <q-item-section avatar>
                                <q-avatar size="54px" class="shadow-1">
                                    <q-img
                                        v-if="member.user?.avatar" 
                                        loading="eager"
                                        alt="user-avatar"
                                        :src="member.user?.avatar"
                                        :ratio="1"
                                    />
                                    <q-icon 
                                        v-else
                                        name="face" 
                                        size="xl"
                                    />
                                </q-avatar>
                            </q-item-section>

                            <!-- Details --> 
                            <q-item-section class="q-py-md">
                                <q-item-label caption class="q-mb-xs">Member since: {{ $tp.date(member.created_at) }}</q-item-label>
                                <q-item-label overline>{{ member.user.name }}</q-item-label>
                                <q-item-label lines="1" caption>{{ member.user.email ?? 'E-Mail hidden.' }}</q-item-label>
                            </q-item-section>

                            <!-- Manage -->
                            <q-item-section avatar>
                                <q-btn-dropdown 
                                    color="grey"
                                    outline dense size="xs"
                                    dropdown-icon="more_vert"
                                >
                                    <q-list separator>
                                        <q-item 
                                            clickable v-close-popup
                                            @click="confimRemoveMembership(member)"
                                        >
                                            <q-item-section avatar>
                                                <q-icon name="delete" class="q-mx-md" color="red" />
                                            </q-item-section>
                                            <q-item-section>
                                                <q-item-label overline>Remove</q-item-label>
                                            </q-item-section>
                                        </q-item>
                                    </q-list>
                                </q-btn-dropdown>
                            </q-item-section>
                        </q-item>
                    </q-list>
                </CardSimple>
            </q-tab-panel>

            <!-- Add Community -->
            <q-tab-panel name="add" class="flex justify-center p-0">
                <CardSimple title="Create Community" class="w-card">
                    <q-card-section>
                        <q-input 
                            label="Name"
                            maxlength="99" 
                            v-model="newCommunity.name"
                        />
                        <q-input 
                            label="About"
                            type="textarea" 
                            maxlength="999" 
                            v-model="newCommunity.description" 
                        />
                    </q-card-section>

                    <!-- Actions -->
                    <q-separator />
                    <q-card-section class="flex justify-end">
                        <q-btn label="Cancel" @click="tab = 'index'" />
                        <q-btn label="Save" color="primary" @click="createCommunity(newCommunity)" />
                    </q-card-section>
                </CardSimple>
            </q-tab-panel>
        </q-tab-panels>

        <!-- Update -->
        <DialogWrapper 
            title="Community Details"
            v-model="editDialog"
            v-if="selectedCommunity"
        >
            <CardSimple title="Edit Community" class="w-card">
                <q-card-section>
                    <q-input 
                        label="Name of community"
                        v-model="selectedCommunity.name" 
                        maxlength="99" 
                    />
                    <q-input 
                        label="About our community"
                        type="textarea" 
                        maxlength="999" 
                        v-model="selectedCommunity.description" 
                    />
                </q-card-section>

                <!-- Actions -->
                <q-separator />
                <q-card-section class="flex justify-end q-gutter-sm">
                    <q-btn label="Delete" color="red" @click="confimDelete(selectedCommunity)" />
                    <q-space />
                    <q-btn label="Cancel" @click="editDialog = false" />
                    <q-btn label="Save" color="primary" @click="updateCommunity(selectedCommunity)" />
                </q-card-section>
            </CardSimple>
        </DialogWrapper>
    </PageWrapper>

</template>

<script>
import { ref } from 'vue';

export default {
    name: 'CommunityDashboard',
    components: {
        // 
    },

    props: {
        communities: Array
    },

    emits: [
        'addCommunity'
    ],
    
    setup() {
        const render = ref(false)
        const loading = ref(false)
        const tab = ref('index')
        const editDialog = ref(false)
        const selectedCommunity = ref(null)

        const newCommunity = ref({
            id: 0,
            name: '',
            description: '',
            access_token: '',
            website: '',
            members: 0
        })

        const selectCommunity =  (community) => {
            selectedCommunity.value = community
            editDialog.value = true
        }

        return {
            render,
            loading,
            tab,
            editDialog,
            newCommunity,
            selectedCommunity,
            selectCommunity
        }
    },

    data() {
        return {
            members: [],
        }
    },

    methods: {

        async goMemberArea(community) {
            try {
                this.render = true
                this.tab = 'members'
                this.selectedCommunity = community
                const response = await this.$axios.get(`api/user/community/${community.id}/memberships`)
                this.members = response.data.members
            } catch (error) {
                this.$toast.error(error.response ?? error)
            } finally {
                this.render = false
            }
        },

        async removeMembership(membership) {
            try {
                this.$toast.load()
                await this.$axios.delete(`api/user/community/${membership.community_id}/memberships/${membership.id}`)
                this.$toast.success("Membership removed.")
                this.members = this.members.filter(
                    entry => entry.id !== membership.id
                );
            } catch (error) {
                this.$toast.error(error.response ?? error)
            }
        },

        confimRemoveMembership(membership) {
            this.$q.dialog({
                title: membership.name,
                message: 'Please confirm removal of membership.',
                cancel: true,
            }).onOk(() => {
                this.removeMembership(membership)
            })
        },
        
        async createCommunity(newCommunity) {
            try {

                if(!newCommunity.name || !newCommunity.description) throw "Please provide information."
                
                this.$toast.load()
                const response = await this.$axios.post("api/user/community/create", {
                    name: newCommunity.name,
                    description: newCommunity.description,
                    website: newCommunity.website
                });

                this.$toast.success("Community created.")
                
                
                this.$user.addShortcut(response.data.community)
                this.newCommunity = {}
                this.tab = 'index'
            } catch (error) {
                this.$toast.error(error.response ?? error)
            }
        },

        async updateCommunity(community) {
            try {
                this.$toast.load()
                await this.$axios.put(`api/user/community/${community.id}`, community)
                this.$toast.success("Community updated.")
                this.editDialog = false
            } catch (error) {
                this.$toast.error(error.response ?? error)
            }
        },

        async publishCommunity(community) {
            try {
                this.$toast.load()
                this.loading = true
                await this.$axios.put(`api/user/community/${community.id}/publish`, community)
                this.$toast.success("Community updated.")
                this.editDialog = false
            } catch (error) {
                this.$toast.error(error.response ?? error)
            } finally {
                this.loading = false
            }
        },

        async resetToken(community) {
            try {
                this.$toast.load()
                const response = await this.$axios.put(`api/user/community/${community.id}/token-refresh`)
                this.$toast.success("Token has been refreshed.")
                community.access_token = response.data.token
            } catch (error) {
                this.$toast.error(error.response ?? error)
            }
        },

        confimResetToken(community) {
            this.$q.dialog({
                title: "Refresh Token",
                message: 'Resetting the access token will immediately invalidate all existing tokens (including QR codes). Your community will only be accessible using the new token. Do you want to continue?',
                cancel: true,
            }).onOk(() => {
                this.resetToken(community)
            })
        },

        async deleteCommunity(community) {
            try {
                this.$toast.load()
                await this.$axios.delete(`api/user/community/${community.id}`)
                this.$toast.success("Community deleted.")
                this.$user.removeShortcut(community.id)
                this.editDialog = false
            } catch (error) {
                this.$toast.error(error.response ?? error)
            }
        },

        confimDelete(community) {
            this.$q.dialog({
                title: community.name,
                message: 'Are you sure you want to delete your community? This action is irreversible, and all your data will be permanently removed.',
                cancel: true,
            }).onOk(() => {
                this.deleteCommunity(community)
            })
        },
    }
};
</script>
