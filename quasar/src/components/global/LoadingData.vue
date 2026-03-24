<template>

    <div :class="'w-100 flex justify-center q-pt-sm z-index-highest ' + cclass">
        
        <!-- Spinner -->
        <q-spinner-bars 
            :size="size ? size : 'md'" 
            :color="colorIcon ? colorIcon : 'primary'" 
        /><br>
        
        <div class="w-100 flex justify-center">
            <span class="text-overline" :class="colorText ? colorText : 'text-grey'">
                {{ text ?? 'Loading data...' }}
            </span>
        </div>
    </div>
    
</template>

<script>
export default {
    name: 'LoadingData',
    props: {
        text: String,
        colorIcon: String,
        colorText: String,
        size: String,
        cclass: String,
    },
};
</script>
