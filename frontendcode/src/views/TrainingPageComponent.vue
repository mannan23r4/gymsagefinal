<template>
    <div class="container-fluid">
        <div class="row">
            <div class="col-md-2 fixed-top">
                <sidebar-footer-component />
            </div>


            <div class="col-md-8 offset-sm-2 ">
                <div class="row pt-3 ">
                    <div class="col-md-12  ">
                        <p class="pt-3" style="color: transparent;" ref="text"> hello </p>
                    </div>
                </div>
                <hr>


                <div class="row">
                    <div class="col-md-12">
                        <h1>Workout</h1>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-3">
                        <h1 class="fs-4 pt-4">Quick Start</h1>
                        <div class="pt-2">
                            <!-- @click="showQuick" -->
                            <button @click="startTimer(); showQuick()" :disabled="timerRunning" class="startBtn p-2 w-100">
                                <i class="fa-solid fa-plus "></i> <span class="px-3">Start
                                    A New
                                    Workout</span>
                            </button>
                        </div>
                    </div>

                    <div class="col-md-3">
                        <h1 class="fs-4 pt-4">Workout</h1>
                        <div class="pt-2">
                            <button class="startBtn p-2 w-100 "> <i class="fa-solid fa-plus "></i> <span class="px-3">New
                                    Workout</span>
                            </button>
                        </div>
                    </div>

                    <div class="col-md-3">
                        <h1 class="fs-4 pt-4">My Workouts</h1>
                        <div class="pt-2">
                            <button class="startBtn p-2 w-100"> <i class="fa-solid fa-ban"></i><span class="px-3"> No Wokout
                                </span>
                            </button>
                        </div>
                    </div>

                    <div class="col-md-3">
                        <h1 class="fs-4 pt-4">Explore Workouts</h1>
                        <div class="pt-2">
                            <button class="startBtn p-2 w-100"> <i class="fa-solid fa-magnifying-glass"></i> <span
                                    class="px-3">Inspiration for Workouts</span>
                            </button>
                        </div>
                    </div>
                </div>

                <div class="col-md-12 p-4  " id="QuickWorkout">
                    <!-- d-none  -->
                    <div class="row p-4 " style="color: black;">
                        <div class="col-md-2">
                            <p class="fs-5 text-center"><i class="fa-solid fa-clock"></i> Duration</p>
                            <p class="text-center" style="font-weight: bold; color:blue; "> {{ formattedTime }} </p>
                        </div>

                        <div class="col-md-3">
                            <p class="fs-5 text-center"> <i class="fa-solid fa-fire"></i> Calories Burned</p>
                            <p class="text-center" style="font-weight: bold; color: red; "> 0 </p>
                        </div>

                        <div class="col-md-2">
                            <p class="fs-5 text-center"> <i class="fa-solid fa-heart"></i> Heart Rate</p>
                            <p class="text-center" style="font-weight: bold; color: rgb(28, 114, 28); "> 0 </p>
                        </div>

                        <div class="col-md-1">
                        </div>

                        <div class="col-md-2 my-auto">
                            <i class=" fs-3 fa-regular fa-clock"></i>
                        </div>

                        <div class="col-md-2 my-auto px-3 ">
                            <button class="startBtn p-2 px-3 " :disabled="!timerRunning" @click="stopTimer(); hideQuick()"
                                style="background-color: cyan;">Finish</button>
                        </div>
                    </div>

                    <div class="row" style="color: black;">
                        <div class="col-md-12">
                            <h1 class="text-center"><i class="fa-solid fa-dumbbell"></i></h1>
                            <h1 class="text-center fs-3">Get Started</h1>
                            <h1 class="text-center text-muted fs-5"> Add an exercise to start your workout </h1>
                        </div>

                        <div class="col-md-12 text-center">
                            <button class="px-5 pe-5 fs-5 addworkBtn" data-bs-toggle="modal" data-bs-target="#sendModal"
                                data-bs-backdrop="static"> <i class="fa-solid fa-plus"></i> Add
                                Exercise</button>
                        </div>

                        <div class="row">
                            <div class="col-md-3"></div>
                            <div class="col-md-3 text-center pt-2">
                                <button class="px-4 pe-5 fs-5 otherworkBtn"> <i class="fa-solid fa-gear"></i>
                                    Settings</button>
                            </div>

                            <div class="col-md-3 text-center pt-2">
                                <button class="px-4 pe-3 fs-5 otherworkBtn"> <i class="fa-solid fa-ban"></i> Discard
                                    Workout</button>
                            </div>
                            <div class="col-md-3"></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade " id="sendModal" tabindex="-1" aria-labelledby="sendLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered  modal-md  ">
            <div class=" p-2  modal-content">
                <div class="row justify-content-center p-3 ">

                    <div class="col-md-6">
                        Select Exercise
                    </div>

                    <div class="col-md-6  " style="text-align: right;">
                        <div class="" style="border: none; ">
                            <h5 class="modal-title" id="sendLabel">
                                <i class="fa-solid fa-x" aria-hidden="true" data-bs-dismiss="modal" aria-label="Close"
                                    focusable="false"></i>
                            </h5>
                        </div>
                    </div>
                </div>

                <div class="modal-body">
                    <div class="container">
                        <div class="row justify-content-center ">

                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>

<script>
import SidebarFooterComponent from "../components/SidebarFooterComponent.vue";
export default {
    components: {
        SidebarFooterComponent,
    },

    data() {
        return {
            timerRunning: false,
            startTime: 0,
            currentTime: 0,
        }
    },

    computed: {
        formattedTime() {
            const seconds = this.currentTime;
            const minutes = Math.floor(seconds / 60);
            const remainingSeconds = seconds % 60;
            return `${minutes} min ${remainingSeconds} sec`;
        },
    },

    mounted() {
        this.animateText();
    },

    methods: {
        startTimer() {
            this.timerRunning = true;
            this.startTime = Date.now() - this.currentTime * 1000;
            this.updateTimer();
        },
        stopTimer() {
            this.timerRunning = false;
            this.currentTime = 0;
        },
        updateTimer() {
            if (this.timerRunning) {
                this.currentTime = Math.floor((Date.now() - this.startTime) / 1000);
                requestAnimationFrame(this.updateTimer);
            }
        },
        animateText() {
            const string =
                "";
            const str = string.split("");
            const el = this.$refs.text;
            let running;

            (function animate() {
                str.length > 0 ? (el.innerHTML += str.shift()) : clearTimeout(running);
                running = setTimeout(animate, 40);
            })();
        },

        showQuick() {
            document.getElementById("QuickWorkout").classList.remove("d-none");
        },
        hideQuick() {
            // document.getElementById("QuickWorkout").classList.add("d-none");
        },


    },
};
</script>

<style scoped>
.startBtn {
    border: none;
    background-color: bisque;
    font-size: 15px;
}

.quickCont {
    box-shadow: 30px 30px 100px rgba(0, 0, 0, 0.2);
}

.addworkBtn {
    border-radius: 10px;
    background-color: #E3474F;
    color: white;
    border: none;
}

.otherworkBtn {
    border: 1px solid black;
    background-color: white;
    color: black;
    border-radius: 10px;
}
</style>
