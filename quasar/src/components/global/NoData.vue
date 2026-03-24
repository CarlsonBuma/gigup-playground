<template>

    <div class="row w-100 flex justify-center">
        <div class="q-py-lg text-center">
            <div class="col-12 q-py-sm">
                <q-icon 
                    :name="icon ?? 'festival'" 
                    :size="size ?? '96px'" 
                    :color="color ? color : 'primary'" 
                />
            </div>
            <div class="col-12" v-if="!noText">
                <span :class="'text-' + color" class="text-overline text-grey">{{ text }}</span><br>
                <span v-if="cta" class="text-caption text-grey">{{ cta }}</span>
            </div>
        </div>
    </div>
    
</template>

<script>
export default {
    name: 'NoData',
    props: {
        icon: String,
        size: String,
        text: String,
        color: String,
        cta: String,
        noText: Boolean,
    },
};
</script>
