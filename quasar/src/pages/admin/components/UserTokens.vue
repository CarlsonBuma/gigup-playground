<template>
    
    <div class="flex justify-center q-gutter-md">
        <!-- Search user -->
        <q-input 
            class="col-grow q-mx-md"
            label="Search by email"
            v-model="searchString" 
            @keyup.enter="$emit('search', searchString)"
        >
            <template v-slot:append>
                <q-btn 
                    icon="search" 
                    color="primary" 
                    @click="$emit('search', searchString)"
                />
            </template>
        </q-input>

        <!-- Add access -->
        <q-select
            class="w-card-sm"
            filled
            option-value="token"
            option-label="token"
            v-model="selectedToken"
            :options="tokens"
            label="Available Tokens"
            color="orange"
            clearable
        >
            <template v-slot:option="scope">
                <q-item v-bind="scope.itemProps">
                    <q-item-section>
                        <q-item-label caption>Access Level: {{ scope.opt.access_level }}</q-item-label>
                        <q-item-label overline>{{ scope.opt.token }}</q-item-label>
                        <q-item-label caption>{{ scope.opt.about }}</q-item-label>
                    </q-item-section>
                    <q-item-section avatar>
                        <q-item-label caption>Expires at: {{ scope.opt.expiration_date ?? '-' }}</q-item-label>
                        <q-item-label caption>Access Quantity: {{ scope.opt.access_quantity }}</q-item-label>
                        <q-item-label caption>Storage Limit (GB): {{ scope.opt.storage_limit_gb }}</q-item-label>
                    </q-item-section>
                </q-item>
            </template>
        </q-select>
        
        <q-btn 
            icon="add" 
            color="orange" 
            :disable="!searchString || !selectedToken" 
            outline 
            @click="$emit('add', searchString, selectedToken)"
        />
    </div>

</template>

<script>
import { ref } from 'vue';

export default {
    name: 'UserTokens',

    props: {
        tokens: Array
    },

    emits: [
        'add',
        'search',
    ],

    setup() {
        const selectedToken = ref(null)
        const searchString = ref('')
        return {
            selectedToken,
            searchString,
        };
    },
};
</script>