<template>
    
    <q-table
        flat
        row-key="id"
        :rows="access"
        :columns="columnsTransaction"
        :title="title"
        :pagination="{
            rowsPerPage: 7
        }"
    >
        <template v-slot:body="props">
            <q-tr :props="props">
                <q-td key="id" :props="props">
                    {{ props.rowIndex + 1 }}
                </q-td>
                <q-td key="is_active" :props="props">
                    <q-checkbox v-model="props.row.is_active"/>
                </q-td>
                <q-td key="name" :props="props">
                    <span class="text-overline">{{ props.row.access_token }}</span>
                </q-td>
                <q-td key="quantity" :props="props">
                    {{ props.row.quantity }}<br>
                </q-td>
                <q-td key="expiration_date" :props="props">
                    {{ $tp.date(props.row.expiration_date ?? '-') }}
                </q-td>
                <q-td key="storage_limit_gb" :props="props">
                    {{ props.row.storage_limit_gb ?? '0' }} GB<br>
                </q-td>
                <q-td key="status" :props="props">
                    {{ props.row.status }}<br>
                    <span class="text-caption">{{ $tp.datetime(props.row.updated_at) }}</span>
                </q-td>
                <q-td key="actions" :props="props">
                    <q-btn outline icon="update" size="sm" color="primary" @click="$emit('update', props.row)" />
                </q-td>
            </q-tr>
        </template>
    </q-table>

</template>

<script>
export default {
    name: 'TokensTable',

    props: {
        title: String,
        access: Array,
    },

    emits: [
        'update'
    ],

    setup() {
        const columnsTransaction = [
            {
                name: 'id',
                label: 'ID',
                field: 'id',
                align: 'left',
            }, {
                name: 'is_active',
                label: 'Active',
                field: 'is_active',
                align: 'left',
            }, {
                name: 'name',
                label: 'Access Token',
                field: 'name',
                align: 'left',
                sortable: true
            }, {
                name: 'quantity',
                label: 'Quantity',
                field: 'quantity',
                align: 'left',
            }, {
                name: 'expiration_date',
                label: 'Expiration',
                field: 'expiration_date',
                align: 'left',
            }, {
                name: 'storage_limit_gb',
                label: 'Storage Space',
                field: 'storage_limit_gb',
                align: 'left',
            }, {
                name: 'status',
                label: 'Status',
                field: 'status',
                align: 'left',
                sortable: true
            }, {
                name: 'actions',
                label: 'Actions',
                field: 'actions',
            },
        ];

        return {
            columnsTransaction
        };
    },
};
</script>