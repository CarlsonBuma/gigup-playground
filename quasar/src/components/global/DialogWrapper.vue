<style scoped>
.btn-dialog-wrapper {
    position: absolute; 
    top: 0;
    right: 0; 
    z-index: 9999999 !important;
}
</style>


<template>

    <div class="absolute w-100"> <!-- Div Required! -->
        <q-dialog 
            :full-width="fullWidth"
            :model-value="showDialog"
            :maximized="(!minimized && $q.screen.lt.sm) || maximized"
            :position="position"
            :class="scopedClass"
            @hide="$emit('close', showDialog = false)"
        >
            <div class="w-100 items-center justify-center flex" @click.self="showDialog = false"> 
                
                <!-- Close -->
                <div class="btn-dialog-wrapper q-pa-md">
                    <q-btn icon="close" dense flat v-close-popup />
                </div>

                <!-- Content -->
                <slot />
            </div>
        </q-dialog>
    </div>
    
</template>

<script>
export default {
    name: 'DialogWrapper',

    props: {
        scopedClass: String,
        maximized: Boolean,
        fullWidth: Boolean,
        minimized: Boolean,
        title: String,
        position: String,
        modelValue: {
            type: Boolean,
            required: true
        }
    },

    computed: {
        showDialog: {
            get() {
                return this.modelValue;
            },
            set(value) {
                this.$emit('update:modelValue', value);
            }
        }
    },

    mounted() { 
        // this.componentRendered = true;
    },
    
    emits: [
        'update:modelValue',
        'close'
    ],
};
</script>
