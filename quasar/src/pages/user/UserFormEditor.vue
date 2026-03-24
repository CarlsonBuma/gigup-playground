<template>
    <PageWrapper :rendering="rendering" noPadding>
        
        <FormEditor
            v-model="schema"
            @load="loadForm(1)"
            @save="(schema, title, description) => saveForm(schema, 'title', 'description')"
            @update="(schema, title, description) => updateForm(1, schema, 'title', 'description')"
        />
    </PageWrapper>
</template>

<script>
import { ref } from 'vue';
import FormEditor from 'src/components/plugins/BpmnForms/FormEditor.vue';

export default {
    name: 'UserDashboard',
    components: {
        FormEditor
    },

    setup() {
        const rendering = ref(false);
        const formID = ref(0)
        const schema = ref(null)

        return {
            rendering,
            formID,
            schema,
        };
    },

    methods: {
        async loadForm(formId) {
            try {
                this.$toast.load()
                const res = await this.$axios.get(`api/user/forms/${formId}`);
                this.schema = res.data.schema_json;
                this.$toast.success(res.data.message)
            } catch (error) {
                this.$toast.error(error.response ?? error)
            }
        },

        async saveForm(schema, title, description) {
            try {
                this.$toast.load()
                const payload = {
                    name: title,
                    description: description,
                    schema_json: schema
                };

                const res = await this.$axios.post('api/user/form', payload);
                this.$toast.success(res.data.message)
            } catch (error) {
                this.$toast.error(error.response ?? error)
            }
        },

        async updateForm(formId, schema, title, description) {
            try {
                this.$toast.load()
                const payload = {
                    name: title,
                    description: description,
                    schema_json: schema
                };

                const res = await this.$axios.put(`api/user/forms/${formId}`, payload);
                this.$toast.success(res.data.message)
            } catch (error) {
                this.$toast.error(error.response ?? error)
            }
        }
    }
};
</script>
