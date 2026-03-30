<template>
<navbar-sidebar-footer-component />

<div class="container">
    <div class="row">
        <div class="col-md-6">
            <h3 style="color: black;" class="pt-5">Welcome Back <i>{{ myData.fname }} {{ myData.lname }} </i> </h3>
        </div>
    </div>
</div>

<div class="container">
    <div class="row pt-4 ">
        <div class="col-md-2 ">
            <button class="btn1">
                <div class="svg-wrapper-1">
                    <div class="svg-wrapper">
                        <svg height="24px" width="24px" style="color: white" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 640 512">
                            <path d="M104 96h-48C42.75 96 32 106.8 32 120V224C14.33 224 0 238.3 0 256c0 17.67 14.33 32 31.1 32L32 392C32 405.3 42.75 416 56 416h48C117.3 416 128 405.3 128 392v-272C128 106.8 117.3 96 104 96zM456 32h-48C394.8 32 384 42.75 384 56V224H256V56C256 42.75 245.3 32 232 32h-48C170.8 32 160 42.75 160 56v400C160 469.3 170.8 480 184 480h48C245.3 480 256 469.3 256 456V288h128v168c0 13.25 10.75 24 24 24h48c13.25 0 24-10.75 24-24V56C480 42.75 469.3 32 456 32zM608 224V120C608 106.8 597.3 96 584 96h-48C522.8 96 512 106.8 512 120v272c0 13.25 10.75 24 24 24h48c13.25 0 24-10.75 24-24V288c17.67 0 32-14.33 32-32C640 238.3 625.7 224 608 224z" fill="white"></path>
                        </svg> </div>
                </div>
                <span>New Workout</span>
            </button>
        </div>

        <div class="col-md-3">
            <button class="btn1">
                <div class="svg-wrapper-1">
                    <div class="svg-wrapper">
                        <svg height="24px" width="24px" style="color: white" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 640 512">
                            <path d="M104 96h-48C42.75 96 32 106.8 32 120V224C14.33 224 0 238.3 0 256c0 17.67 14.33 32 31.1 32L32 392C32 405.3 42.75 416 56 416h48C117.3 416 128 405.3 128 392v-272C128 106.8 117.3 96 104 96zM456 32h-48C394.8 32 384 42.75 384 56V224H256V56C256 42.75 245.3 32 232 32h-48C170.8 32 160 42.75 160 56v400C160 469.3 170.8 480 184 480h48C245.3 480 256 469.3 256 456V288h128v168c0 13.25 10.75 24 24 24h48c13.25 0 24-10.75 24-24V56C480 42.75 469.3 32 456 32zM608 224V120C608 106.8 597.3 96 584 96h-48C522.8 96 512 106.8 512 120v272c0 13.25 10.75 24 24 24h48c13.25 0 24-10.75 24-24V288c17.67 0 32-14.33 32-32C640 238.3 625.7 224 608 224z" fill="white"></path>
                        </svg> </div>
                </div>
                <span>Old Workout</span>
            </button>
        </div>
    </div>
</div>

<div class="container">
    <div class="row">
        <div class="col-md-12 ">
            <p>Quick Start</p>
        </div>

        <div class="col-md-12 ">
            <button data-bs-backdrop="static" data-bs-toggle="modal" data-bs-target="#sendModal">Start A New Workout</button>
        </div>

        <div class="modal fade" id="sendModal" tabindex="-1" aria-labelledby="sendLabel" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="sendLabel">Workout Name: <input type="text"  > </h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">

                        <div class="container">
                            <div class="row">
                                <div class="col-md-12">
                                    <p></p>
                                </div>
                            </div>
                        </div>
                        
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="button" class="btn btn-primary">Confirm & Send</button>
                    </div>
                </div>
            </div>
        </div>

    </div>
</div>



<!-- <div class="container pt-3">
    <div class="row">
        <div class="col-md-12">
            <p class="midtxt">Select Date</p>
            <div class="calendar">
                <div v-for="(day, index) in days" :key="index" :class="{ day: true, selected: selectedDate === day }" @click="selectDate(day)">
                    {{ day }}
                </div>
            </div>
            <p v-if="selectedDate" class="midtxt">Selected Date: <b>{{ formatDate(selectedDate) }}</b></p>

        </div>
    </div>
</div> -->
</template>

<script>
import NavbarSidebarFooterComponent from "../components/NavbarSidebarFooterComponent.vue";
import axios from "axios";
export default {
    components: {
        NavbarSidebarFooterComponent,
    },

    data() {
        return {
            myData: "",
            result: {},
            days: [],
            selectedDate: null,
        };
    },

    mounted() {
        this.myData = JSON.parse(localStorage.getItem("myData"));
        console.log("mounted() called.......");

        var token = localStorage.getItem("token");
        axios.defaults.headers.common["Authorization"] = "Bearer" + token;
        axios.defaults.headers.common["Accept"] = "*/*";
        // this.generateCalendar();
    },

    methods: {
        generateCalendar() {
            const currentDate = new Date();
            const year = currentDate.getFullYear();
            const month = currentDate.getMonth();
            const lastDayOfMonth = new Date(year, month + 1, 0).getDate(); // Get the last day of the current month
            for (let i = 1; i <= lastDayOfMonth; i++) {
                this.days.push(i);
            }
        },
        selectDate(day) {
            this.selectedDate = day;
        },
        formatDate(date) {
            const currentDate = new Date();
            currentDate.setDate(date);
            return currentDate.toDateString();
        }
    }

};
</script>

<style scoped>
.btn1 {
    font-family: inherit;
    font-size: 20px;
    background: royalblue;
    color: white;
    padding: 0.4em 1em;
    padding-left: 0.9em;
    display: flex;
    align-items: center;
    border: none;
    border-radius: 16px;
    overflow: hidden;
    transition: all 0.2s;
}

.btn1 span {
    display: block;
    margin-left: 0.3em;
    transition: all 0.3s ease-in-out;
}

.btn1 svg {
    display: block;
    transform-origin: center center;
    transition: transform 0.3s ease-in-out;
}

.btn1:hover .svg-wrapper {
    animation: fly-1 0.6s ease-in-out infinite alternate;
}

.btn1:hover svg {
    transform: translateX(3em) rotate(45deg) scale(1.1);
}

.btn1:hover span {
    transform: translateX(7em);
}

.btn1:active {
    transform: scale(0.95);
}

@keyframes fly-1 {
    from {
        transform: translateY(0.1em);
    }

    to {
        transform: translateY(-0.1em);
    }
}

.midtxt {
    font-size: 18px;
    color: black;
}

.calendar {
    display: grid;
    grid-template-columns: repeat(7, 1fr);
    gap: 5px;
}

.day {
    padding: 10px;
    text-align: center;
    border: 1px solid #ccc;
    cursor: pointer;
}

.selected {
    background-color: #007BFF;
    color: #fff;
}
</style>
