<template>

    <q-banner
        v-if="visible"
        class="bg-grey-9 text-white q-pa-md fixed-bottom"
        rounded
    >
        <!-- Banner -->
        <div class="row items-center justify-between full-width">
            <div class="col-12 col-md q-my-md">
                This website uses cookies to improve your experience.
            </div>

            <div class="col-auto q-gutter-sm">
                <q-btn
                    flat
                    color="white"
                    label="Settings"
                    @click="showDialog = true"
                />
                <q-btn
                    unelevated
                    color="primary"
                    label="Accept"
                    @click="accept(cookieOptions)"
                />
            </div>
        </div>

        <DialogWrapper v-model="showDialog" >
            <CardSimple title="Cookie Settings" class="w-card-xl">
                <q-card-section>
                    <span class="">
                        Hi there, this website uses essential cookies to ensure its proper operation and tracking cookies to understand how you interact with it. 
                        The latter will be set only after consent.
                    </span>
                </q-card-section>
                <q-separator />
                <q-card-section>
                    <q-list bordered separator>
                        <q-item 
                            class="q-py-md"
                            v-for="cookie, index in cookieOptions"
                            :key="index"
                            clickable v-ripple
                        >
                            <q-item-section>
                                <q-item-label class="q-mb-xs" overline>{{ cookie.name }} - {{ cookie.type }}</q-item-label>
                                <q-item-label caption>{{ cookie.description }}</q-item-label>
                            </q-item-section>
                            <q-item-section avatar>
                                <q-checkbox 
                                    v-model="cookie.value" 
                                    :disable="cookie.required"
                                />
                            </q-item-section>
                        </q-item>
                    </q-list>
                </q-card-section>

                <!-- Accept / Deny -->
                <q-separator />
                <q-card-section class="flex q-flex-right">
                    <q-btn
                        flat
                        color="primary"
                        label="Accept Selected"
                        @click="accept(cookieOptions)"
                    />
                </q-card-section>
            </CardSimple>
        </DialogWrapper>
    </q-banner>
    
</template>

<script setup>
import { ref, onMounted } from 'vue'
import { Cookies } from 'quasar'
import { googleAnalytics } from 'src/boot/modules/cookieProviders';

const COOKIE_KEY = 'cookie_consent'
const visible = ref(false)
const showDialog = ref(false);
const cookieOptions = ref([
    
    {   // System
        name: 'XSRF-TOKEN',
        description: 'Protects your session from cross‑site request forgery attacks by verifying form and API requests.',
        type: 'System Cookie',
        value: true,
        required: true,
        duration: "Session",
        setCookie: () => {
            return
        }
    }, {
        name: 'App Preferences',
        description: 'Saves settings you choose on this website, such as dark mode, language, date format, or location preferences.',
        type: 'Browser Cookie',
        value: true,
        required: true,
        duration: "160",
        setCookie: () => {
            return
        }
    },

    {   // Bowser
        name: COOKIE_KEY,
        description: 'Stores your choice about whether this website may use cookies that require consent.',
        type: 'Browser Cookie',
        value: true,
        required: true,
        duration: "160",
        setCookie: () => {
            Cookies.set(COOKIE_KEY, 'agreed', {
                expires: 160,
                sameSite: 'None',
                secure: true
            })
        }
    },

    {   // Optional Cookies
        name: '^_ga',
        description: 'Google Analytics (GA4). Helps us understand how the website is used, including page views, device information, approximate location, and general usage statistics.',
        type: 'Analytics Cookie',
        value: true,
        required: false,
        setCookie: () => {
            googleAnalytics()
        }
    }
])

onMounted(() => {
    const consent = Cookies.get(COOKIE_KEY)
    if (!consent) {
        visible.value = true
    }
})

function accept(cookies) {
    // Apply cookie settings
    cookies.forEach(cookie => {
        if ((cookie.required || cookie.value === true)) {
            cookie.setCookie();
        }
    })

    visible.value = false
    showDialog.value = false
}
</script>

<style scoped>
    .fixed-bottom {
        bottom: 0;
        left: 0;
        right: 0;
        z-index: 2000;
    }
</style>
