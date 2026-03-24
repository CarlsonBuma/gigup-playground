<template>

    <PageWrapper :rendering="loading">

        <!-- Header -->
        <template #nav>
            <q-tabs v-model="tab" inline-label>
                <q-tab name="index" label="Dashboard" />
                <q-tab name="members" icon="add" class="text-primary" />
            </q-tabs>
            <q-separator class="w-100" />
        </template>

        <q-tab-panels v-model="tab" class="bg-none w-100">

            <!-- Dashboard -->
            <q-tab-panel name="index" class="flex justify-center p-0">
                <CardSimple 
                    class="w-card-xl" 
                    title="Upcomming Events:"
                >
                    <template #actions>
                        <q-btn icon="map" @click="showMap = true" color="primary"/>
                    </template>

                    <!-- Create -->
                    <q-list separator>

                        <!-- Empty -->
                        <q-item v-if="eventsExample.length === 0">
                            <q-item-section>
                                <NoData 
                                    text="No upcomming events"
                                    cta="Create a new event for your community."
                                />
                            </q-item-section>
                        </q-item>

                        <!-- Details --> 
                        <q-expansion-item
                            v-else
                            class="m-0 p-0"
                            v-for="event, index in eventsExample" 
                            :key="index"
                        >
                            <template v-slot:header>
                                <q-item-section class="q-py-md">

                                    <!-- Details -->
                                    <q-item-label caption class="text-right flex justify-end">
                                        <q-icon name="my_location" color="primary" class="q-mx-xs"/>{{ event.location.area }}, {{ event.location.country }}
                                    </q-item-label>
                                    <q-item-label caption class="text-right"><b>Start:</b> {{ $tp.datetime(event.datetime_start) }}</q-item-label>
                                    <q-item-label caption class="text-right"><b>End:</b> {{ $tp.datetime(event.datetime_end) }}</q-item-label>
                                    
                                    <!-- About -->
                                    <q-item-label overline class="q-pt-md">{{ event.title }}</q-item-label>
                                    <q-item-label lines="3" class="q-pt-xs" caption>{{ event.about }}</q-item-label>
                                
                                    <q-skeleton height="150px" class="q-mt-md" />
                                    
                                    <!-- Reviews -->
                                    <div class="row items-center justify-between no-wrap q-pt-md">
                                        <div class="row items-center">
                                            <q-icon name="chat_bubble_outline" color="grey" class="q-mr-sm" size="18px" />
                                            <q-skeleton type="text" width="30px" />
                                        </div>

                                        <div class="row items-center">
                                            <q-icon name="repeat" color="primary" class="q-mr-sm" size="18px" />
                                            <q-skeleton type="text" width="30px" />
                                        </div>

                                        <div class="row items-center">
                                            <q-icon name="favorite_border" color="red" class="q-mr-sm" size="18px" />
                                            <q-skeleton type="text" width="30px" />
                                        </div>
                                    </div>
                                </q-item-section>
                            </template>

                            <!-- Settings -->
                            <CardSimple class="m-0">
                                <q-select
                                    filled
                                    v-model="event.communities"
                                    :options="$user.shortcuts"
                                    option-value="id"
                                    option-label="name"
                                    label="Linked Communities:"
                                    multiple use-chips
                                    clearable
                                >
                                    <template v-slot:option="scope" >
                                        <q-item v-bind="scope.itemProps" class="w-card-xl q-py-sm">
                                            <q-item-section>
                                                <q-item-label>{{ scope.opt.name }}</q-item-label>
                                                <q-item-label caption lines="3">{{ scope.opt.description }}</q-item-label>
                                            </q-item-section>
                                        </q-item>
                                    </template>
                                </q-select>

                                <q-separator />
                                <q-card-section class="text-right">
                                    <q-toggle 
                                        dense 
                                        class="text-caption"
                                        v-model="event.is_public" 
                                        label="Public Access"
                                    />
                                </q-card-section>
                            </CardSimple>
                        </q-expansion-item>
                    </q-list>
                </CardSimple>
            </q-tab-panel>
        </q-tab-panels>

        <!-- Leafletmap -->
        <DialogWrapper v-model="showMap">
            <LeafletMapVue :events="eventsExample" />
        </DialogWrapper>
     </PageWrapper>

</template>

<script>
import { ref } from 'vue';
import LeafletMapVue from 'src/components/plugins/GeoMapping/LeafletMap.vue';

export default {
    name: 'EventDashboard',
    components: {
        LeafletMapVue
    },

    setup() {
        const showMap = ref(false)
        const eventsExample = ref([
            {
                id: 1,
                title: '🌱 Urban Pulse',
                about: "A community for city explorers who love discovering hidden cafés, street art, local events, and unique urban experiences.",
                type: { label: 'Outdoor' },
                tags: ['Sports', 'Festival', 'Family'],
                datetime_start: '2026-06-12T10:00:00Z',
                datetime_end: '2026-06-12T18:00:00Z',
                location: {
                    lat: 46.7275,
                    lng: 9.5570,
                    area: 'Lenzerheide',
                    country: 'Switzerland'
                },
                communities: [],
                is_public: true
            },
            {
                id: 2,
                title: '🎨 Creative Minds Meetup',
                about: "A gathering for designers, illustrators, and creators who want to exchange ideas, collaborate, and spark new inspiration.",
                type: { label: 'Networking' },
                tags: ['Tech', 'Developers'],
                datetime_start: '2026-03-20T18:30:00Z',
                datetime_end: '2026-03-20T21:00:00Z',
                location: {
                    lat: 47.3769,
                    lng: 8.5417,
                    area: 'Zürich',
                    country: 'Switzerland'
                },
                communities: [],
                is_public: false
            },
            {
                id: 3,
                title: '🌿 Art Exhibition Chur',
                about: "A community focused on sustainability, eco‑friendly habits, and urban gardening. Share tips and help make your city greener.",
                type: { label: 'Culture' },
                tags: ['Art', 'Gallery'],
                datetime_start: '2026-04-05T09:00:00Z',
                datetime_end: '2026-04-05T17:00:00Z',
                location: {
                    lat: 46.8508,
                    lng: 9.5328,
                    area: 'Chur',
                    country: 'Switzerland'
                },
                communities: [],
                is_public: true
            },
            {
                id: 4,
                title: '🎧 Nightwave Sessions',
                about: "A social event for music lovers who enjoy discovering underground DJs, electronic beats, and late‑night creative energy.",
                type: { label: 'Market' },
                tags: ['Food', 'Local'],
                datetime_start: '2026-05-10T08:00:00Z',
                datetime_end: '2026-05-10T14:00:00Z',
                location: {
                    lat: 47.0502,
                    lng: 8.3093,
                    area: 'Luzern',
                    country: 'Switzerland'
                },
                communities: [],
                is_public: false
            },
            {
                id: 5,
                title: "📚 Knowledge Exchange Hub",
                about: "A meetup for curious minds who enjoy learning, discussing new ideas, and sharing insights across science, tech, and culture.",
                type: { label: 'Outdoor' },
                tags: ['Ski', 'Training'],
                datetime_start: '2026-01-18T07:00:00Z',
                datetime_end: '2026-01-18T12:00:00Z',
                location: {
                    lat: 46.7730,
                    lng: 9.6570,
                    area: 'Arosa',
                    country: 'Switzerland'
                },
                communities: [],
                is_public: false
            }
        ]);

        return {
            loading: ref(false),
            tab: ref('index'),
            showMap,
            eventsExample
        }
    },

    data() {
        return {
            events: [
                {
                    name: "🌱 Urban Pulse",
                    about: "A community for city explorers who love discovering hidden cafés, street art, local events, and unique urban experiences.",
                    date_start: "2027-07-12:20:00",
                    date_end: "2027-07-12:22:00",
                    location: {
                        lat: 47.3769,
                        lng: 8.5417,
                        name: "Zürich, Switzerland"
                    }
                },
                {
                    name: "🎨 Creative Minds Meetup",
                    about: "A gathering for designers, illustrators, and creators who want to exchange ideas, collaborate, and spark new inspiration.",
                    date_start: "2027-08-05:18:30",
                    date_end: "2027-08-05:21:00",
                    location: {
                        lat: 52.5200,
                        lng: 13.4050,
                        name: "Berlin, Germany"
                    }
                },
                {
                    name: "🌿 Green Living Circle",
                    about: "A community focused on sustainability, eco‑friendly habits, and urban gardening. Share tips and help make your city greener.",
                    date_start: "2027-09-10:10:00",
                    date_end: "2027-09-10:12:00",
                    location: {
                        lat: 48.8566,
                        lng: 2.3522,
                        name: "Paris, France"
                    }
                },
                {
                    name: "🎧 Nightwave Sessions",
                    about: "A social event for music lovers who enjoy discovering underground DJs, electronic beats, and late‑night creative energy.",
                    date_start: "2027-10-21:22:00",
                    date_end: "2027-10-22:02:00",
                    location: {
                        lat: 40.7128,
                        lng: -74.0060,
                        name: "New York City, USA"
                    }
                },
                {
                    name: "📚 Knowledge Exchange Hub",
                    about: "A meetup for curious minds who enjoy learning, discussing new ideas, and sharing insights across science, tech, and culture.",
                    date_start: "2027-11-03:17:00",
                    date_end: "2027-11-03:19:00",
                    location: {
                        lat: 51.5074,
                        lng: -0.1278,
                        name: "London, United Kingdom"
                    }
                }
            ]
        }
    },



    mounted() {
        //
    },

    methods: {
        // async joinCommunity(token) {
        //     try {
        //         this.loading = true
        //         await this.$axios.put(`api/membership/join/${token}`)
        //         this.$toast.success("Membership added.")
        //         this.success = true;
        //     } catch (error) {
        //         this.$toast.error(error.response ?? error)
        //         this.success = false
        //     } finally {
        //         this.loading = false
        //     }
        // },
    }
};
</script>
