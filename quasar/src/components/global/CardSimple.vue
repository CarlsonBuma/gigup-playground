<template>
    
    <q-card 
        bordered
        class="shadow-2 q-mx-sm q-my-md card-rounded" 
        :class="{
            'bg-dark-card': $q.dark.isActive,
        }"
    >
        <!-- Head -->
        <q-card-section v-if="title || actions" header>
            <div class="row">
                <div class="col-auto flex items-center">
                    
                    <!-- Navigate Back -->
                    <q-btn 
                        v-if="goBack"
                        size="sm"
                        class="q-py-none q-mr-xs"
                        icon="arrow_left" 
                        dense flat 
                        @click="$router.go(-1)"
                    />
                    
                    <!-- Title -->
                    <slot name="title">
                        <div class="flex items-center">
                            <p class="p-0 m-0 text-overline">{{ title }}</p>
                        </div>
                    </slot>

                    <!-- Tooltip -->
                    <q-icon
                        class="q-px-xs"
                        v-if="tooltip"
                        name="info"
                        size="12px"
                        :color="tooltipColor ? tooltipColor : 'primary'"
                    >
                        <q-tooltip>
                            <slot name="tooltip">
                                <span class="text-caption w-tooltip">{{ tooltip }}</span>
                            </slot>
                        </q-tooltip>
                    </q-icon>
                </div>
                <div class="col-grow flex justify-end">
                    <slot name="actions"/>
                </div>
            </div>
        </q-card-section>

        <!-- Content -->
        <q-separator v-if="subtitle || description" class="w-100"/>
        <q-card-section v-if="subtitle || description">
            <div class="col-12">
                <span class="text-overline" v-if="subtitle">{{ subtitle }}</span>
                <br v-if="subtitle">
                <span class="text-caption">{{ description }}</span>
            </div>
        </q-card-section>
        
        <!-- Content-->
        <q-separator v-if="title || actions" />
        <slot />

        <!-- Note -->
        <q-separator v-if="note" />
        <q-card-section v-if="note">
            <span class="text-caption text-grey"><b>Note:</b> {{ note }}</span>
        </q-card-section>
    </q-card>
    
</template>

<script>
export default {
    name: 'CardSimple',
    props: {
        title: String,
        subtitle: String,
        description: String,
        tooltip: String,
        tooltipColor: String,
        note: String,
        flat: Boolean,
        bordered: Boolean,
        custom: Boolean,
        width: String,
        shadow: Boolean,
        goBack: Boolean,
        actions: Boolean,
    },
};
</script>
