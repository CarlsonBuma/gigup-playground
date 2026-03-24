<template>

    <CardSimple class="w-card-sm">
        
        <!-- QR Code-->
        <q-card-section class="text-center">
            <qrcode-vue :value="baseURL + redirect" :size="249" level="H" render-as="svg" />
        </q-card-section>

        <!-- Copy To Clipboard -->
        <q-separator />
        <q-card-section>
            <CopyClipboard label="Join community via:" :value="baseURL + redirect"/>
        </q-card-section>

        <!-- CTA -->
        <q-separator v-if="cta"/>
        <q-card-section v-if="cta">
            <span class="text-caption">
                {{ cta }}
            </span>
        </q-card-section>
    </CardSimple>
    
</template>

<script>

/**
 ** QR Code Component
 *  Doks: https://github.com/scopewu/qrcode.vue
 *  Install
 *      > npm install --save qrcode.vue
 */
import QrcodeVue from 'qrcode.vue'
import CopyClipboard from 'components/CopyClipboard.vue';

export default {
    name: 'CommunitySharing',
    props: {
        redirect: String,
        cta: String
    },

    components: {
        QrcodeVue, CopyClipboard
    },

    setup() {
        return {
            baseURL: process.env.APP_BASE_URL,
        };
    },
};
</script>
