<template>
    
    <div :class="{'bg-design': bgDesign}">
        <q-pull-to-refresh 
            class="w-100"
            :disable="!allowRefresh" 
            @refresh="(done) => refresh(done)" 
        >
            <!-- Page Navigation -->
            <slot name="nav" />

            <!-- Content -->
            <div 
                :class="noPadding ? 'p-0' : 'q-py-xl'"
                class="w-100 flex justify-center" 
            >
                
                <!-- Rendering -->
                <slot name="render" v-if="rendering" >
                    <LoadingData 
                        class=""
                        :text="renderText ?? 'Processing data...'"
                        :colorIcon="bgDesign ? 'white' : 'primary'"
                        :colorText="bgDesign ? 'text-white' : 'text-grey'"
                    />
                </slot>

                <!-- Content -->
                <slot v-else />
            </div>
        </q-pull-to-refresh>

        <!-- Bottom -->
        <slot name="bottom" />

        <!-- Fixed Navigation -->
        <div class="w-100 flex justify-center">
            <div class="fixed-bottom w-100 page-wrapper-navigation-fixed">
                <div class="row flex justify-center w-100">
                    <slot name="navigation-fixed" />
                </div>
            </div>
        </div>

        <!-- Footer -->
        <q-footer
            id="app-footer"
            v-if="showFooter"
            bordered 
            :class="{
                'bg-dark': $q.dark.isActive,
                'bg-grey-1': !$q.dark.isActive,
                'text-white': $q.dark.isActive,
                'text-dark': !$q.dark.isActive,
            }"
        >
            <NavFoot />
        </q-footer>
    </div>

</template>

<script>
import { QSpinnerGears } from 'quasar'
import NavFoot from 'layouts/navigation/NavFoot.vue'

export default {
    name: 'PageWrapper',
    components: {
        NavFoot
    },

    emits: [
        'refresh',
    ],

    props: {
        rendering: Boolean,         // Render content
        renderText: String,
        loading: Boolean,           // Loading data
        allowRefresh: Boolean,      // Reloading Site

        // Navigation
        navBottom: Boolean,
        showFooter: Boolean,
        
        // Design
        bgDesign: Boolean,
        navBottomClass: String,
        noPadding: Boolean,
    },

    setup() {
        return {
            //
        };
    },

    watch: {
        loading(value) {
            value ? this.startRendering() : this.stopRendering();
        },
    },

    methods: {

        refresh(done) {
            this.$emit('refresh');
            done();
        },

        startRendering() {
            this.$q.loading.show({
                boxClass: 'page-loading-block',
                spinner: QSpinnerGears,
                message: 'Loading data. Please wait...',
            })
        },

        stopRendering() {
            this.$q.loading.hide()
        }
    }
};
</script>

<style scoped>
.page-wrapper-navigation-fixed {
    z-index: 999;
    left:auto; 
    right: auto;
}
</style>
