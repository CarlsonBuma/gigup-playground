<template>
    <q-carousel
        swipeable arrows navigation
        class="h-auto"
        v-model="slideIndex"
        control-color="white"
    >
        <!-- Flyer -->
        <q-carousel-slide name="gallery-flyer" class="p-0">
            <q-img 
                loading="eager" 
                fit="fill" 
                :src="buckets?.flyer?.url ?? '/img/localbeat-logo.png'"
                :alt="buckets?.flyer?.name ?? 'event-flyer'"
            >
                <div class="absolute-bottom text-subtitle1 text-center" />
            </q-img>
        </q-carousel-slide>

        <!-- Gallery -->
        <q-carousel-slide 
            v-for="img, index in buckets?.gallery"
            :key="index"
            :name="'gallery-img-' + img.id"
            class="p-0"
        >
            <q-img 
                loading="eager" 
                fit="fill" 
                :src="img.url ?? '/img/localbeat-logo.png'" 
                :alt="img?.name ?? 'event-gallery'"
            >
                <div class="absolute-bottom text-subtitle1 text-center" />
            </q-img>
        </q-carousel-slide>
    </q-carousel>
</template>

<script>
import { ref } from 'vue'

export default {
    name: 'GalleryCarousel',
    props: {
        buckets: Object
    },

    components: {
        //
    },

    setup() {
        return {
            slideIndex: ref('gallery-flyer'),
        }
    },
};
</script>