<template>

    <div class="w-content-lg">

        <!-- Navigation Example -->
        <div class="flex w-100 justify-center q-my-md">
            <q-btn label="save" @click="$emit('save', formEditor.saveSchema(schema), formTitle, formDescription)" />
            <q-btn label="load" @click="$emit('load')" />
            <q-btn label="update" @click="$emit('update', formEditor.saveSchema(schema), formTitle, formDescription)" />
        </div>

        <!-- Form Editor -->
        <div id="form-editor" class="w-100"></div>
    </div>
    
</template>

<script>
import { ref, onMounted, watch } from 'vue';

/**
 **  Package Dependencies
 *   > npm install @bpmn-io/form-js-editor
 *   > Other dependencies are installed via need
 *      > Form Viewer
 *      > Form Sumbitter
 * 
 ** References:
 *  Provider: https://bpmn.io/toolkit/form-js/
 *  Doks: https://github.com/bpmn-io/form-js/tree/develop/packages/form-js-editor
 *  Form Schema: https://github.com/bpmn-io/form-js/blob/develop/docs/FORM_SCHEMA.md
 */
import { FormEditor } from '@bpmn-io/form-js-editor';
import '@bpmn-io/form-js/dist/assets/form-js.css';
import '@bpmn-io/form-js-editor/dist/assets/form-js-editor.css';


export default {
    name: 'FormEditor',

    props: {
        modelValue: {
            type: Object,
            default: ref(null)
        }
    },

    computed: {
        schema: {
            get() {
                return this.modelValue ?? '';
            },
            set(value) {
                this.$emit('update:modelValue', value);
            },
        }
    },

    emits: [
        'update:modelValue',
        'init',
        'load',
        'save',
        'update',
        'delete'
    ],

    setup(props, { emit }) {

        const formEditor = ref(null);
        const formTitle = ref('')
        const formDescription = ref('')

        // Apply changes to FormEditor
        watch(
            () => props.modelValue,
            async (newSchema) => {
                if (!formEditor.value) return;

                const schema = newSchema ?? { type: 'default', components: [] };
                await formEditor.value.importSchema(schema);
            },
            { deep: true }
        );


        // Mounted
        onMounted(async () => {
            // Create editor AFTER DOM is mounted
            formEditor.value = new FormEditor({
                container: document.querySelector('#form-editor')
            });

            // Ensure schema is always valid 
            const schema = props.modelValue ?? { type: 'default', components: [] };

            // Init FormEditor
            await formEditor.value.importSchema(schema);
            emit('init', formEditor.value)
        });

        return {
            formTitle,
            formDescription,
            formEditor
        };
    },

    methods: {
        // Methods
    }
};
</script>