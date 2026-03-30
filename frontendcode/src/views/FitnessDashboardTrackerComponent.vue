<template>
    <div class="container-fluid">
        <div class="row">
            <div class="col-md-2">
                <sidebar-footer-component />
            </div>
            <div class="col-md-8">
                <div class="row px-3 pt-4  ">
                    <div class="col-md-6">
                        <div class="input-icons">
                            <i class="fa-solid fa-magnifying-glass p-3 iconss "></i>
                            <input class="searchinput p-2 outline-none  px-5" placeholder="Search" type="text">
                        </div>
                    </div>

                    <div class="col-md-1 pt-1 ">
                        <div class="nav-icon">
                            <i class="fa-solid fa-wallet p-1 pt-2"
                                style="display: flex; font-size:18px; align-items: center; flex-direction: column; flex-wrap: nowrap;align-content: center;justify-content: center;"></i>
                        </div>
                    </div>

                    <div class="col-md-1 pt-1">
                        <div class="nav-icon">
                            <i class="fa-regular fa-bell p-1 pt-2"
                                style="display: flex; font-size:18px; align-items: center; flex-direction: column; flex-wrap: nowrap;align-content: center;justify-content: center;"></i>
                        </div>
                    </div>

                    <div class="col-md-2">
                        <h5 class="pt-2 text-truncate">Hi, {{ myData.fname }} {{ myData.lname }} </h5>
                    </div>

                    <div class="col-md-2">
                        <img src="https://cdn.pixabay.com/photo/2019/08/11/18/59/icon-4399701_1280.png"
                            class="profilepicnav" alt=""> <i class="fa-solid fa-chevron-down px-2 pt-2"></i>
                    </div>
                </div>
                <hr>

                <div class="col-md-12">
                    <div class="row pt-5">
                        <div class="col-md-7 ">
                            <div class="row">
                                <div class="col-md-8">
                                    <h4 class="fs-4">Activity</h4>
                                </div>

                                <div class="col-md-1">
                                    <i class="fa-solid fa-filter"></i>
                                </div>

                                <div class="col-md-3">
                                    <div class="row">
                                        <div class="col-md-6">
                                            <p class="fs-6">Monthly</p>
                                        </div>
                                        <div class="col-md-3">
                                            <i class="fa-solid fa-chevron-down"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="row p-4 activityCont">
                                <div class="col-md-1 smallActCont ">
                                    <div class="col-md-12 pt-3 ">
                                        <h1 class="fs-6 pt-2">50%</h1>
                                        <div class="moreSmallActCont"></div>
                                    </div>
                                </div>

                                <div class="col-md-1"></div>

                                <div class="col-md-1 smallActCont ">
                                    <div class="col-md-12 pt-3 ">
                                        <h1 class="fs-6  pt-2 ">30%</h1>
                                        <div class="moreSmallActCont"></div>
                                    </div>
                                </div>

                                <div class="col-md-1"></div>

                                <div class="col-md-1 smallActCont ">
                                    <div class="col-md-12 pt-3 ">
                                        <h1 class="fs-6  pt-2 ">80%</h1>
                                        <div class="moreSmallActCont"></div>
                                    </div>
                                </div>

                                <div class="col-md-1"></div>

                                <div class="col-md-1 smallActCont ">
                                    <div class="col-md-12 pt-3 ">
                                        <h1 class="fs-6  pt-2 ">60%</h1>
                                        <div class="moreSmallActCont"></div>
                                    </div>
                                </div>

                                <div class="col-md-1"></div>

                                <div class="col-md-1 smallActCont ">
                                    <div class="col-md-12 pt-3 ">
                                        <h1 class="fs-6  pt-2 ">60%</h1>
                                        <div class="moreSmallActCont"></div>
                                    </div>
                                </div>

                                <div class="col-md-1"></div>

                                <div class="col-md-1 smallActCont ">
                                    <div class="col-md-12 pt-3 ">
                                        <h1 class="fs-6  pt-2 ">100%</h1>
                                        <div class="moreSmallActCont"></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-5 px-4">
                            <div class="row">
                                <div class="col-md-8">
                                    <h4 class="fs-4">Overview</h4>
                                </div>

                                <div class="col-md-4">
                                    <div class="row  ">
                                        <div class="col-md-6">
                                            <p class="fs-6">Monthly</p>
                                        </div>
                                        <div class="col-md-3">
                                            <i class="fa-solid fa-chevron-down"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>


                            <div class="row pt-4 pb-3 activityCont">
                                <div class="col-md-12">
                                    <div class="row">
                                        <div class="col-md-6 my-auto">
                                            <apexchart width="200" class="my-auto" :options="options" :series="series">
                                            </apexchart>

                                        </div>

                                        <div class="col-md-6 my-auto">
                                            <div class="col-md-12">
                                                <div class="row my-auto ">
                                                    <div class="col-md-1 my-auto">
                                                        <p class="dot my-auto " style="background-color:rgb(0, 143, 251);">
                                                        </p>
                                                    </div>

                                                    <div class="col-md-10 my-auto">
                                                        <h1 class="fs-5 my-auto" style="color:rgb(0, 143, 251);"> {{
                                                            this.options.labels[0] }}</h1>
                                                    </div>
                                                    <div class="col-md-12">
                                                        <div class="row pt-2 px-3 ">
                                                            <div class="col-md-6">
                                                                <h1 class="fs-6" style="color:rgb(0, 143, 251);">{{
                                                                    this.series[0] }}%</h1>
                                                            </div>

                                                            <div class="col-md-6">
                                                                <h1 class="fs-6" style="color:white;">+14.6%</h1>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="col-md-12">
                                                <div class="row my-auto ">
                                                    <div class="col-md-1 my-auto">
                                                        <p class="dot my-auto " style="background-color:rgb(0, 227, 150);">
                                                        </p>
                                                    </div>

                                                    <div class="col-md-10 my-auto">
                                                        <h1 class="fs-5 my-auto" style="color:rgb(0, 227, 150);"> {{
                                                            this.options.labels[1] }}</h1>
                                                    </div>
                                                    <div class="col-md-12">
                                                        <div class="row px-3">
                                                            <div class="col-md-6">
                                                                <h1 class="fs-6" style="color:rgb(0, 227, 150);">{{
                                                                    this.series[1] }}%</h1>
                                                            </div>

                                                            <div class="col-md-6">
                                                                <h1 class="fs-6" style="color:white;">+10.21%</h1>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="col-md-12">
                                                <div class="row my-auto ">
                                                    <div class="col-md-1 my-auto">
                                                        <p class="dot my-auto " style="background-color:rgb(254, 176, 25);">
                                                        </p>
                                                    </div>

                                                    <div class="col-md-10 my-auto">
                                                        <h1 class="fs-5 my-auto" style="color:rgb(254, 176, 25);"> {{
                                                            this.options.labels[2] }}</h1>
                                                    </div>
                                                    <div class="col-md-12">
                                                        <div class="row px-3">
                                                            <div class="col-md-6">
                                                                <h1 class="fs-6" style="color:rgb(254, 176, 25);">{{
                                                                    this.series[2] }}%</h1>
                                                            </div>

                                                            <div class="col-md-6">
                                                                <h1 class="fs-6" style="color:white;">+43.69%</h1>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>
                <hr>
                <div class="col-md-12">
                    <div class="row  ">
                        <div class="col-md-4 ">
                            <div class="row">
                                <div class="col-md-7">
                                    <h4 class="fs-4">Heart Rate</h4>
                                </div>

                                <div class="col-md-5">
                                    <div class="row">
                                        <div class="col-md-6">
                                            <p class="fs-6">Monthly</p>
                                        </div>
                                        <div class="col-md-3">
                                            <i class="fa-solid fa-chevron-down"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="row pt-4  activityCont">
                                <div class="col-md-12">
                                    <apexchart width="300" :options="options1" :series="series1"></apexchart>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-6">
                            
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-2">
            </div>
        </div>
    </div>
</template>

<script>
import SidebarFooterComponent from "../components/SidebarFooterComponent.vue";
import VueApexCharts from 'vue3-apexcharts';
import axios from "axios";
export default {
    components: {
        SidebarFooterComponent,
        apexchart: VueApexCharts,
    },

    data() {
        return {
            myData: "",
            result: {},
            options: {
                chart: {
                    id: 'donut-chart',
                    type: 'donut', // Set the chart type (e.g., 'pie', 'donut', etc.)
                },
                labels: ['Calories Burn', 'Protein', 'Carbs',],
                legend: {
                    show: false, // Set to false to hide the legend
                },
                stroke: {
                    colors: 'none'
                },
            },
            series: [20, 40, 40],
            options1: {
                chart: {
                    id: 'line-chart',
                    type: 'line', // Set the chart type (e.g., 'line', 'bar', etc.)
                },
                xaxis: {
                    categories: ['Sun', 'Mon', 'Tues', 'Wed', 'Thurs', 'Fri', 'Sat'],
                    labels: {
                        style: {
                            colors: 'white' // Change 'your-x-axis-label-color' to the desired color
                        }
                    },
                },

                yaxis: {
                    labels: {
                        style: {
                            colors: 'white' // Change 'your-y-axis-label-color' to the desired color
                        }
                    }
                },
            },
            series1: [
                {
                    name: 'series-1',
                    data: [30, 40, 45, 50, 49, 60, 70, 91],
                },
            ],
        };
    },
    mounted() {
        this.myData = JSON.parse(localStorage.getItem("myData"));
        console.log("mounted() called.......");

        var token = localStorage.getItem("token");
        axios.defaults.headers.common["Authorization"] = "Bearer" + token;
        axios.defaults.headers.common["Accept"] = "*/*";
    },

};
</script>

<style scoped >
.dot {
    background-color: #E3474F;
    height: 10px;
    width: 10px;
    border-radius: 50%;
}

.searchinput {
    width: 100%;
    border-radius: 24px;
    border: none;
    background-color: rgb(218, 214, 214);
}

.input-icons i {
    position: absolute;
}

.outline-none {
    outline: 2px solid transparent;
    outline-offset: 2px;
}

.input-icons {
    width: 100%;
    margin-bottom: 10px;
}

.iconss {
    /* padding: 10px; */
    /* color: green; */
    min-width: 50px;
    text-align: center;
}

.nav-icon {
    border-radius: 50%;
    width: 35px;
    height: 35px;
    background-color: rgb(218, 214, 214);
}

.profilepicnav {
    border-radius: 50%;
    width: 45px;
    height: 45px;
}

.activityCont {
    box-shadow: rgba(0, 0, 0, 0.2) 0px 12px 28px 0px,
        rgba(0, 0, 0, 0.2) 0px 0px 28px 0px, rgba(0, 0, 0, 0.1) 0px 2px 4px 0px, rgba(255, 255, 255, 0.05) 0px 0px 0px 1px inset;
    background-color: rgb(40, 40, 40);
    /* border: 1px solid black; */
    /* height: 100%; */
    /* min-height: 100px; */
    border-radius: 20px;
}

.smallActCont {
    border-radius: 24px;
    height: 100%;
    min-height: 154px;
    border: none;
    background-color: black;
    max-width: 52px;
    width: 100%;
}

.moreSmallActCont {
    border: none;
    background-color: #E3474F;
    height: 100%;
    min-height: 50px;
    border-radius: 18px;
    width: 100%;
    max-width: 100%;
}
</style>