<template>

    <PageWrapper :rendering="rendering" noPadding>
        
        <LeafletMapVue :events="eventsExample" />

    </PageWrapper>

</template>

<script>
import { ref } from 'vue';
import LeafletMapVue from 'src/components/plugins/GeoMapping/LeafletMap.vue';


export default {
    name: 'UserMap',
    components: {
        LeafletMapVue
    },

    setup() {
        const rendering = ref(false);
        const eventsExample = [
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
                }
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
                }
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
                }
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
                }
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
                }
            },
            {
                id: 6,
                title: 'Startup Pitch Night',
                about: "A meetup for curious minds who enjoy learning, discussing new ideas, and sharing insights across science, tech, and culture.",
                type: { label: 'Business' },
                tags: ['Startup', 'Pitch'],
                datetime_start: '2026-09-02T17:00:00Z',
                datetime_end: '2026-09-02T20:00:00Z',
                location: {
                    lat: 47.5596,
                    lng: 7.5886,
                    area: 'Basel',
                    country: 'Switzerland'
                }
            },
            {
                id: 7,
                title: 'Classical Music Concert',
                about: "A meetup for curious minds who enjoy learning, discussing new ideas, and sharing insights across science, tech, and culture.",
                type: { label: 'Music' },
                tags: ['Classical', 'Live'],
                datetime_start: '2026-11-14T19:00:00Z',
                datetime_end: '2026-11-14T21:00:00Z',
                location: {
                    lat: 46.2044,
                    lng: 6.1432,
                    area: 'Geneva',
                    country: 'Switzerland'
                }
            },
            {
                id: 8,
                title: 'Yoga in the Park',
                about: "A meetup for curious minds who enjoy learning, discussing new ideas, and sharing insights across science, tech, and culture.",
                type: { label: 'Wellness' },
                tags: ['Yoga', 'Relax'],
                datetime_start: '2026-07-22T09:00:00Z',
                datetime_end: '2026-07-22T10:30:00Z',
                location: {
                    lat: 47.3763,
                    lng: 8.5480,
                    area: 'Zürich',
                    country: 'Switzerland'
                }
            },
            {
                id: 9,
                title: 'Wine Tasting Evening',
                about: "A meetup for curious minds who enjoy learning, discussing new ideas, and sharing insights across science, tech, and culture.",
                type: { label: 'Gastronomy' },
                tags: ['Wine', 'Local'],
                datetime_start: '2026-10-05T18:00:00Z',
                datetime_end: '2026-10-05T22:00:00Z',
                location: {
                    lat: 47.4239,
                    lng: 9.3748,
                    area: 'St. Gallen',
                    country: 'Switzerland'
                }
            },
            {
                id: 10,
                title: 'Photography Walk',
                about: "A meetup for curious minds who enjoy learning, discussing new ideas, and sharing insights across science, tech, and culture.",
                type: { label: 'Workshop' },
                tags: ['Photography', 'Outdoor'],
                datetime_start: '2026-08-15T14:00:00Z',
                datetime_end: '2026-08-15T17:00:00Z',
                    location: {
                    lat: 46.9470,
                    lng: 7.4474,
                    area: 'Bern',
                    country: 'Switzerland'
                }
            }
        ];

        return {
            rendering,
            eventsExample
        };
    },

    methods: {
        // Methods
    }
};
</script>
