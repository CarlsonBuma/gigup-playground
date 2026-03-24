<template>

    <q-card class="q-ma-xs flex justify-around app-bordered-bottom shadow-3">
            
        <!-- Filter Date -->
        <div class="flex q-pa-xs">
            <q-btn 
                color="primary" 
                icon="chevron_left" 
                @click="changeDate(-1)" 
            />
            <q-input
                class="q-mx-sm"
                dense
                label="Event Start:"
                :disable="loading"
                v-model="filter_date"
                type="date"
            />
            <q-btn 
                color="primary" 
                icon="chevron_right" 
                @click="changeDate(1)" 
            />
        </div>
        
        <!-- Timerange -->
        <div class="flex q-pa-xs"> 
            <q-btn icon="remove_circle_outline" @click="filter_date_range_days > 1 ? filter_date_range_days-- : 0"/>
            <div class="q-mx-sm">
                <q-input
                    v-model.number="filter_date_range_days"
                    label="Time Range:"
                    prefix="+"
                    suffix="Days"
                    type="number"
                    :max="365"
                    :min="1"
                    dense
                    :disable="loading"
                    class="input-filter-range"
                />
            </div> 
            <q-btn icon="add_circle_outline" @click="filter_date_range_days++"/>
        </div>
    </q-card>
    
</template>

<script>
import { ref } from 'vue'
import { date } from 'quasar'

export default {
    name: 'FilterDates',
    props: {
        loading: Boolean
    },

    emits: [
        'filter'
    ],

    watch: {
        filter_date_range_days(value) {
            if(!value) {
                this.filter_date_range_days = 1;
                return;
            }

            this.debouncedEmitSearch(this.filter_date, value)
        },

        filter_date(dateStart) {
            if(!dateStart) {
                this.filter_date = this.dateToday
                return;
            }

            // Validate
            if (dateStart >= this.dateToday) {
                this.debouncedEmitSearch(dateStart, this.filter_date_range_days)
            }
        },
    },

    setup(props, { emit }) {

        const debounceTime = 600;
        const dateFormat = 'YYYY-MM-DD'
        const dateToday = date.formatDate(new Date(), dateFormat)
        const filter_date = ref(dateToday)
        const filter_date_range_days = ref(1)

        const changeDate = (step) => {
            // Apply Range
            const parsedDate = new Date(filter_date.value)
            parsedDate.setDate(parsedDate.getDate() + step)
            const formattedDate = date.formatDate(parsedDate, dateFormat)

            // Validate
            if (formattedDate >= dateToday) {
                filter_date.value = formattedDate
            }
        }

        const emitSearch = (startDate, rangeDays) => {
            
            // Set EndDate (YYYY-MM-DDDD)
            const parsedDate = new Date(startDate)
            parsedDate.setDate(parsedDate.getDate() + rangeDays)
            const endDate = date.formatDate(parsedDate, dateFormat)

            // Set Starttime - Reconsider Time-Filter on current Day
            // Ignore Past Events on current Day.
            const today = date.formatDate(new Date(), dateFormat)
            let startDateTime = new Date(startDate)
            if (date.formatDate(startDateTime, dateFormat) <= today) {
                const now = new Date()
                startDateTime.setHours(now.getHours(), now.getMinutes(), now.getSeconds())
                startDateTime = date.formatDate(startDateTime, 'YYYY-MM-DD HH:mm:ss')
            } else {
                startDateTime = date.formatDate(startDateTime, 'YYYY-MM-DD')
            }
            
            emit('filter', startDateTime, endDate)
        }

        const resetSearch = () => {
            filter_date.value = dateToday;
            filter_date_range_days.value = 1;
        }

        const debounceUserInput = (fn, delay = 300) => {
            let timeout
            return (...args) => {
                clearTimeout(timeout)
                timeout = setTimeout(() => {
                    fn(...args)
                }, delay)
            }
        }

        return {
            dateToday,
            filter_date,
            filter_date_range_days,
            changeDate,
            resetSearch,
            emitSearch,
            debouncedEmitSearch: debounceUserInput(emitSearch, debounceTime),
        }
    },

    mounted() {
        this.emitSearch(this.filter_date, this.filter_date_range_days)
    }
};
</script>

<style scoped>
.input-filter-range {
    max-width: 100px;
}
</style>