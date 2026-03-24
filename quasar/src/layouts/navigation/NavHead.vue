<template>

    <q-toolbar>
                
        <!-- App Navigation -->
        <q-toolbar-title>
            
            <!-- User -->
            <q-item 
                v-if="$user.access.authenticated"
                class="rounded-bottom" 
                clickable v-ripple 
                @click="$emit('logoClick')"
            >
                <q-item-section side class="q-py-xs">
                    <q-avatar  class="shadow-1">
                        <q-icon 
                            v-if="!$user.user?.avatar_src" 
                            name="contacts" 
                            color="white"
                        />
                        <q-img
                            v-else
                            loading="eager"
                            alt="user-avatar"
                            :src="$user.user.avatar_src"
                            :ratio="1"
                        />
                    </q-avatar>
                </q-item-section>
                <q-item-section>
                    <q-item-label class="text-subtitle2 text-white">
                        {{ $user.user?.name ? $user.user.name : 'Unnamed.'}}
                    </q-item-label>
                    <q-item-label class="text-white" caption>Member</q-item-label>
                </q-item-section>
            </q-item>
            
            <!-- Guest -->
            <q-btn
                v-else
                flat
                size="lg"
                icon="menu_open"
                @click="$emit('logoClick')"
            />
        </q-toolbar-title>

        <!-- App Settings -->
        <q-btn flat round icon="settings">
            <q-menu class="w-card-sm">
                <q-list separator>
                    
                    <q-item>
                        <q-item-section>
                            <q-item-label overline>App Preferences</q-item-label>
                        </q-item-section>
                    </q-item>

                    <!-- Dateformat -->
                    <q-item>
                        <q-select 
                            class="w-100" 
                            label="Datetime format" 
                            v-model="$tp.client_preferences.value.dateFormat" 
                            :options="$tp.client_options.date" 
                            @update:model-value="(value) => $tp.set_cookie('client_dateformat', value)"
                        />
                    </q-item>

                    <!-- Geolocation -->
                    <q-item>
                        <q-item-section>
                            <q-item-label caption><b>Current Location:</b></q-item-label>
                            <q-item-label caption>Save your current location on this device for a more personalized experience.</q-item-label>
                        </q-item-section>
                    </q-item>
                    
                    <q-item clickable>
                        <q-item-section avatar>
                            <q-btn @click="updateLocationCookie()" size="sm" outline color="primary" dense icon="share_location">
                                <q-tooltip :offset="[10, 10]">Set Location.</q-tooltip>
                            </q-btn>
                        </q-item-section>
                        <q-item-section >
                            <q-item-label caption lines="1">
                                Lat: {{ location_lat ?? '-' }}<br>
                                Lng: {{ location_lng ?? '-' }}<br>
                            </q-item-label>
                        </q-item-section>
                    </q-item>

                    <!-- Darkmode -->
                    <q-item class="flex justify-start">
                        <q-toggle 
                            dense
                            class="text-caption text-grey"
                            label="Darkmode"
                            :model-value="$tp.client_preferences.value.darkmode"
                            @update:model-value="(value) => $tp.set_darkmode(value)"
                        />
                    </q-item>

                    <!-- Cookies -->
                    <q-item>
                        <q-item-section>
                            <q-item-label caption>
                                <b>Note:</b> Preferences are stored via client cookies.
                                <a class="link" href="#" @click.prevent="removeCookies()">Reset preferences</a>.
                            </q-item-label>
                        </q-item-section>
                    </q-item>
                </q-list>
            </q-menu>
        </q-btn>

        <!-- Shortcut: User Communities-->
        <q-separator vertical color="white" class="q-my-md q-mx-sm" />
        <q-btn 
            flat round 
            icon="diversity_1"
            :disable="!$user.access.authenticated"
            @click="$emit('setSession')" 
        >
            <q-tooltip v-if="!$user.access.authenticated">Please Login.</q-tooltip>
            <q-menu class="w-card">
                <q-list separator>
                    
                    <!-- Head -->
                    <q-item>
                        <q-item-section>
                            <q-item-label overline>My Communities:</q-item-label>
                        </q-item-section>
                        <q-item-section avatar>
                            <q-btn 
                                size="sm"
                                color="primary"
                                label="Manage" 
                                v-if="!render"
                                @click="$router.push('/community/dashboard')"
                            />
                        </q-item-section>
                    </q-item>

                    <!-- Rendering / Loading Data -->
                    <q-item v-if="render">
                        <q-item-section>
                            <LoadingData />
                        </q-item-section>
                    </q-item>

                    <!-- Empty -->
                    <q-item v-else-if="$user.shortcuts.length === 0">
                        <q-item-section>
                            <NoData 
                                text="No community exists." 
                                cta="Create your first Collaboration and begin shaping your community."
                            />
                        </q-item-section>
                    </q-item>

                    <!-- Community List-->
                    <q-item 
                        v-else
                        v-for="community, index in $user.shortcuts" 
                        :key="index"
                        clickable
                    >
                        <q-item-section class="q-py-md">
                            <q-item-label lines="1">{{ community.name }}</q-item-label>
                            <q-item-label lines="3" caption>{{ community.description }}</q-item-label>
                        </q-item-section>
                        <q-item-section avatar>
                            <q-btn 
                                icon="qr_code" 
                                flat dense 
                                size="lg"
                                @click="shareCommunity(community)" 
                            />
                        </q-item-section>
                    </q-item>
                </q-list>
            </q-menu>
        </q-btn>

        <DialogWrapper v-model="openDialog" v-if="selectedCommunity?.id">
            <QrCode 
                cta="Build your community by sharing this QR code or link 🤖." 
                :redirect="redirectCommunityLink + selectedCommunity.access_token" 
            />
        </DialogWrapper>
    </q-toolbar>

</template>

<script>
import { ref, getCurrentInstance } from 'vue';
import QrCode from 'components/plugins/QrCode.vue';

export default {
    name: 'NavHead',
    props: {
        render: Boolean,
    },

    components: {
        QrCode
    },

    emits: [
        'logoClick',
        'setSession'
    ],

    setup() {

        // Init
        const { proxy } = getCurrentInstance();
        const cookieLocation = proxy.$tp.get_cookie('client_location');
        const location_lat = ref(cookieLocation?.lat)
        const location_lng = ref(cookieLocation?.lng)

        // Redirects
        const redirectCommunityLink = proxy.$globals.redirects.communityQrCode

        // Community
        const openDialog = ref(false)
        const selectedCommunity = ref(null)
        const shareCommunity = (community) => {
            selectedCommunity.value = community
            openDialog.value = true
        }
        
        // Cookies
        const updateLocationCookie = async() => {
            const location = await proxy.$tp.set_client_location();
            location_lat.value = location.lat
            location_lng.value = location.lng
        }

        const removeCookies = () => {
            proxy.$tp.remove_cookies()
            location_lat.value = '-'
            location_lng.value = '-'
        }
        
        return {
            redirectCommunityLink,
            openDialog,
            selectedCommunity,
            shareCommunity,

            location_lat,
            location_lng,
            updateLocationCookie,
            removeCookies
        };
    },
};
</script>
