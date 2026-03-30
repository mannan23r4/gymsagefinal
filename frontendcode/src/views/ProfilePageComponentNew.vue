<template>
    <div class="container-fluid">
        <div class="row">
            <div class="col-md-2">
                <sidebar-footer-component />
            </div>

            <div class="col-md-8">
                <div class="col-md-12 pt-3">
                    <h1 class="fs-4">Account</h1>
                    <p class="fs-6 ">Real-time information and activites of your property</p>
                </div>
                <hr>

                <div class="col-md-12 pt-3 ">
                    <div class="row">
                        <div class="col-md-2  my-auto ">
                            <img class="imgprofile  "
                                src="https://st2.depositphotos.com/1006318/5909/v/450/depositphotos_59094701-stock-illustration-businessman-profile-icon.jpg"
                                alt="">
                            <div class="row">
                            </div>
                        </div>

                        <div class="col-md-4 p-1 ">
                            <h3 class="fs-4">{{ myData.fname }} {{ myData.lname }} </h3>
                            <h1 class="fs-6" style="font-weight: 400;"> @{{ myData.username }}</h1>
                            <div class="row">
                                <div class="col-md-12">
                                    <p class=""><span>5 Followers</span> | <span>23 Posts</span> | <span>Intermediate</span>
                                    </p>
                                    <div class="row">
                                        <div class="col-md-7">
                                            <button class="btnprofile p-2 ">
                                                <span>Edit Details</span>
                                                <i class="fa-solid fa-pen-to-square px-3 "></i>
                                            </button>
                                        </div>
                                        <div class="col-md-4 my-auto p-1 ">
                                            <!-- <i class="fa-solid fa-ellipsis-vertical icon"></i> -->
                                            <label class="popup">
                                                <input type="checkbox">
                                                <div class="burger" tabindex="0">
                                                    <span></span>
                                                    <span></span>
                                                    <span></span>
                                                </div>
                                                <nav class="popup-window">
                                                    <ul>
                                                        <li>
                                                            <button>
                                                                <svg stroke-linejoin="round" stroke-linecap="round"
                                                                    stroke-width="2" stroke="currentColor" fill="none"
                                                                    viewBox="0 0 24 24" height="14" width="14"
                                                                    xmlns="http://www.w3.org/2000/svg">
                                                                    <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2">
                                                                    </path>
                                                                    <circle r="4" cy="7" cx="9"></circle>
                                                                    <path d="M23 21v-2a4 4 0 0 0-3-3.87"></path>
                                                                    <path d="M16 3.13a4 4 0 0 1 0 7.75"></path>
                                                                </svg>
                                                                <span>Professional</span>
                                                            </button>
                                                        </li>
                                                        <li>
                                                            <button>
                                                                <svg stroke-linejoin="round" stroke-linecap="round"
                                                                    stroke-width="2" stroke="currentColor" fill="none"
                                                                    viewBox="0 0 24 24" height="14" width="14"
                                                                    xmlns="http://www.w3.org/2000/svg">
                                                                    <path
                                                                        d="M10 13a5 5 0 0 0 7.54.54l3-3a5 5 0 0 0-7.07-7.07l-1.72 1.71">
                                                                    </path>
                                                                    <path
                                                                        d="M14 11a5 5 0 0 0-7.54-.54l-3 3a5 5 0 0 0 7.07 7.07l1.71-1.71">
                                                                    </path>
                                                                </svg>
                                                                <span> Share Profile </span>
                                                            </button>
                                                        </li>
                                                    </ul>
                                                </nav>
                                            </label>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-6">

                        </div>
                    </div>
                </div>
                <hr>

                <div class="col-md-12">
                    <div class="row">
                        <div class="col-md-3">
                            <h1 class="fs-5 active  w-75 " id="activePersonal" @click="showPersonal()">
                                <i class="fa-solid fa-user-secret px-2"></i>
                                Personal Info
                            </h1>
                        </div>

                        <div class="col-md-3">
                            <h1 class="fs-5 " @click="showEmails()" id="activeEmail"> <i class="fa-solid fa-lock px-2 "></i>
                                Email &
                                Passwords</h1>
                        </div>

                        <div class="col-md-3">
                            <h1 class="fs-5 w-75 " @click="showSocials()" id="activeSocial"> <i
                                    class="fa-solid fa-link px-2 "></i> Social
                                Links</h1>
                        </div>

                        <div class="col-md-3">
                            <h1 class="fs-5 w-75" @click="showBusiness()" id="activeBuisness"> <i
                                    class="fa-solid fa-briefcase px-2"></i>
                                Business </h1>
                        </div>
                    </div>
                </div>

                <div class="row " id="personaldetails">
                    <div class="col-md-12 pt-2">
                        <div class="row pt-3 ">
                            <div class="col-md-4">
                                <label class="labelinbox  " for=""> <i class="fa-solid fa-signature"></i> First Name
                                </label><br>
                                <input type="text" class=" p-1 pe-5 px-5 text-center inputbox " placeholder="Ansari"
                                    disabled>
                            </div>

                            <div class="col-md-4">
                                <label class="labelinbox " for=""> <i class="fa-solid fa-signature"></i> Last Name
                                </label><br>
                                <input type="text" class=" p-1 pe-5 px-5 text-center inputbox " placeholder="Abdul Mannan"
                                    disabled>
                            </div>

                            <div class="col-md-4">
                                <label class="labelinbox  " for=""> <i class="fa-solid fa-envelope"></i> Email Address
                                </label><br>
                                <input type="text" class=" p-1 px-5 pe-5 text-center inputbox "
                                    placeholder="mannan23r4@gmail.com" disabled>
                            </div>
                        </div>

                        <div class="row pt-4 ">

                            <div class="col-md-4">
                                <label class="labelinbox " for=""> <i class="fa-solid fa-tag"></i> Username </label><br>
                                <input type="text" class=" p-1 pe-5 px-5 text-center inputbox " placeholder="@mannan"
                                    disabled>
                            </div>

                            <div class="col-md-4">
                                <label class="labelinbox  " for=""> <i class="fa-solid fa-globe"></i> Country </label><br>
                                <input type="text" class=" p-1 px-5 pe-5 text-center inputbox " placeholder="UAE" disabled>
                            </div>

                            <div class="col-md-4">
                                <label class="labelinbox " for=""> <i class="fa-solid fa-city"></i> City </label><br>
                                <input type="text" class=" p-1 pe-5 px-5 text-center inputbox " placeholder="Abu Dhabi"
                                    disabled>
                            </div>
                        </div>

                        <div class="row pt-4 ">
                            <div class="col-md-4">
                                <label class="labelinbox  " for=""> <i class="fa-solid fa-code-compare"></i> Zip Code
                                </label><br>
                                <input type="text" class=" p-1 px-5 pe-5 text-center inputbox " placeholder="51133"
                                    disabled>
                            </div>

                            <div class="col-md-4">
                                <label class="labelinbox " for=""> <i class="fa-solid fa-file-word"></i> Bio </label><br>
                                <input type="text" class=" p-1 pe-5 px-5 text-center inputbox " placeholder="Student"
                                    disabled>
                            </div>

                            <div class="col-md-4">
                                <label class="labelinbox " for=""> <i class="fa-regular fa-calendar"></i> Birthdate
                                </label><br>
                                <input type="text" class=" p-1 pe-5 px-5 text-center inputbox " placeholder="15/12/2005"
                                    disabled>
                            </div>
                        </div>

                        <div class="row pt-5">
                            <div class="col-md-12 p-3 deleteaccountCont ">
                                <h1 class="fs-4"> Delete Account </h1>
                                <p class="pt-2"><i class="fa-solid fa-gear"></i> After making a permanently deletion
                                    request, you will have <span style="font-weight: bold;">"2 week"</span> to gain the
                                    account back </p>

                                <div class="p-2">
                                    <p> To <span style="font-weight: bold; color: red;  ">TEMPORARILY</span> disable this
                                        GymSage Account, click <a href="">here</a> and answer us simple questions. </p>
                                    <p> To <span style="font-weight: bold; color: red;  ">PERMANENTLY</span> disable this
                                        GymSage Account, click <a href="">here</a> and answer us simple questions. </p>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>

                <div class="col-md-12">
                    <div class="row d-none" id="emaildetails">
                        <div class="col-md-12 pt-4 ">
                            <div class="row">
                                <div class="col-md-4">
                                    <label class="labelinbox" for=""> <i class="fa-solid fa-envelope px-2"></i> Email
                                        Address</label>
                                    <input type="text" class="p-1 pe-5 px-5 text-center inputbox"
                                        placeholder="mannan23r4@gmail.com" disabled="" data-v-fa44fede="">
                                </div>

                                <div class="col-md-4">
                                    <label class="labelinbox" for=""> <i class="fa-solid fa-envelope px-2"></i>Work Email
                                        Address</label>
                                    <input type="text" class="p-1 pe-5 px-5 text-center inputbox"
                                        placeholder="mannan@siriussync.io" disabled="" data-v-fa44fede="">
                                </div>
                            </div>

                            <div class="row pt-4">
                                <div class="col-md-4">
                                    <label class="labelinbox" for=""> <i class="fa-solid fa-lock px-2"></i> Password</label>
                                    <input type="password" class="p-1 pe-5 px-5 text-center inputbox"
                                        placeholder="**********" disabled="" data-v-fa44fede="">
                                </div>

                                <div class="col-md-4">
                                    <label class="labelinbox" for=""> <i class="fa-solid fa-gear px-2"></i>Enable 2FA
                                    </label>
                                    <div class="row">
                                        <div class="col-md-8">
                                            <input type="text" class="p-1 pe-5 px-5 text-center inputbox"
                                                placeholder="AE3@4#@!fL" disabled="" data-v-fa44fede="">
                                        </div>
                                        <div class="col-md-4 px-5 my-auto">
                                            <p class="fa-regular fa-copy my-auto"></p>
                                        </div>
                                    </div>
                                </div>

                            </div>

                            <div class="row pt-4">
                                <div class="col-md-4">
                                    <div class="row">
                                        <label class="labelinbox" for=""> <i class="fa-solid fa-lock px-2"></i> Change
                                            Password</label>
                                    </div>
                                    <div class="col-md-12 p-2 px-4 my-auto ">
                                        <button class="btnprofile p-2 my-auto" style="border-radius: 12px;"
                                            @click="changePass()">New
                                            Password</button>
                                    </div>
                                </div>

                                <div class="row text-center d-none" id="changePassCont">
                                    <div class="col-md-12  px-3 ">
                                        <!-- d-none -->
                                        <p class="fs-5 px-4">
                                            To change the password you'll need to enter the OTP you have recieved on
                                            *****an*2*r4@g***.*o*
                                        </p>
                                    </div>
                                    <div class="col-md-12">
                                        <input type="type" class="inputbox outline-none  text-center p-2 px-3"
                                            style="border: none ;">
                                    </div>
                                    <div class=" col-md-12 text-center pt-2"
                                        style="justify-content: center; display: flex;">
                                        <button class="btnprofile p-2 " @click="changePassword()"
                                            style="border-radius: 12px;">
                                            Submit
                                        </button>
                                    </div>
                                </div>

                                <div class="row text-center d-none pt-4 " id="changePassword">
                                    <div class="col-md-12">
                                        <label class="fs-5" for="">New Password:</label> <input type="password"
                                            class="inputbox outline-none  text-center p-2 px-3">
                                    </div>

                                    <div class="col-md-12 pt-2 ">
                                        <label class="fs-5" for="">Confirm Password:</label> <input type="password"
                                            class="inputbox outline-none  text-center p-2 px-3">
                                    </div>

                                    <div class=" col-md-12 text-center pt-2"
                                        style="justify-content: center; display: flex;">
                                        <button class="btnprofile p-2 " style="border-radius: 12px;"> Proceed
                                        </button>
                                    </div>

                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-md-12">
                    <div class="row d-none" id="socialdetails">
                        socials
                    </div>
                </div>

                <div class="col-md-12">
                    <div class="row d-none" id="businessdetails">
                        business
                    </div>
                </div>

            </div>

            <div class="col-md-2"></div>
        </div>
    </div>
</template>
    
<script>
import SidebarFooterComponent from "../components/SidebarFooterComponent.vue";
import axios from "axios";
export default {
    components: {
        SidebarFooterComponent,
    },

    data() {
        return {
            myData: "",
            result: {},
        }
    },
    mounted() {
        this.myData = JSON.parse(localStorage.getItem("myData"));
        console.log("mounted() called.......");

        var token = localStorage.getItem("token");
        axios.defaults.headers.common["Authorization"] = "Bearer" + token;
        axios.defaults.headers.common["Accept"] = "*/*";
    },

    methods: {
        showPersonal() {
            document.getElementById("personaldetails").classList.remove("d-none");
            document.getElementById("emaildetails").classList.add("d-none");
            document.getElementById("socialdetails").classList.add("d-none");
            document.getElementById("businessdetails").classList.add("d-none");

            document.getElementById("activePersonal").classList.add("active");
            document.getElementById("activeEmail").classList.remove("active");
            document.getElementById("activeSocial").classList.remove("active");
            document.getElementById("activeBuisness").classList.remove("active");
        },
        showEmails() {
            document.getElementById("emaildetails").classList.remove("d-none");
            document.getElementById("socialdetails").classList.add("d-none");
            document.getElementById("businessdetails").classList.add("d-none");
            document.getElementById("personaldetails").classList.add("d-none");

            document.getElementById("activePersonal").classList.remove("active");
            document.getElementById("activeEmail").classList.add("active");
            document.getElementById("activeSocial").classList.remove("active");
            document.getElementById("activeBuisness").classList.remove("active");
        },
        showSocials() {
            document.getElementById("socialdetails").classList.remove("d-none");
            document.getElementById("emaildetails").classList.add("d-none");
            document.getElementById("businessdetails").classList.add("d-none");
            document.getElementById("personaldetails").classList.add("d-none");

            document.getElementById("activePersonal").classList.remove("active");
            document.getElementById("activeEmail").classList.remove("active");
            document.getElementById("activeSocial").classList.add("active");
            document.getElementById("activeBuisness").classList.remove("active");
        },
        showBusiness() {
            document.getElementById("businessdetails").classList.remove("d-none");
            document.getElementById("socialdetails").classList.add("d-none");
            document.getElementById("emaildetails").classList.add("d-none");
            document.getElementById("personaldetails").classList.add("d-none");

            document.getElementById("activePersonal").classList.remove("active");
            document.getElementById("activeEmail").classList.remove("active");
            document.getElementById("activeSocial").classList.remove("active");
            document.getElementById("activeBuisness").classList.add("active");
        },
        changePassword() {
            document.getElementById("changePassword").classList.remove("d-none");
        },
        changePass() {
            document.getElementById("changePassCont").classList.remove("d-none");
        },
    },
};
</script>
    

<style scoped>
.outline-none {
    outline: 2px solid transparent;
    outline-offset: 2px;
}

.profileStatImg {
    width: 100%;
    height: 100%;
    max-width: 200px;
}

.deleteaccountCont {
    border-radius: 12px;
    background-color: #e6e5e5;
    border: 1px solid rgb(174, 172, 172);
}

.active {
    border-bottom: 2px solid red;
}

.inputbox {
    /* box-shadow: 9px 9px 33px #7b7b7b, 15px 15px 33px #ffffff; */
    background-color: #e6e5e5;
    border: 1px solid rgb(174, 172, 172);
    border-radius: 48px;
    font-size: 18px;
    font-weight: 400;
}

::placeholder {
    color: black;
}

.labelinbox {
    font-size: 18px;
    font-weight: 500;
}

.imgprofile {
    width: 100%;
    height: 100%;
    max-width: 120px;
    max-height: 120px;
    border-radius: 50%;
}

.icon {
    cursor: pointer;
}

/* The design is inspired from the mockapi.io */

.popup {
    --burger-line-width: 1.125em;
    --burger-line-height: 0.125em;
    --burger-offset: 0.625em;
    --burger-bg: rgba(0, 0, 0, .15);
    --burger-color: #333;
    --burger-line-border-radius: 0.1875em;
    --burger-diameter: 2.125em;
    --burger-btn-border-radius: calc(var(--burger-diameter) / 2);
    --burger-line-transition: .3s;
    --burger-transition: all .1s ease-in-out;
    --burger-hover-scale: 1.1;
    --burger-active-scale: .95;
    --burger-enable-outline-color: var(--burger-bg);
    --burger-enable-outline-width: 0.125em;
    --burger-enable-outline-offset: var(--burger-enable-outline-width);
    /* nav */
    --nav-padding-x: 0.25em;
    --nav-padding-y: 0.625em;
    --nav-border-radius: 0.375em;
    --nav-border-color: #ccc;
    --nav-border-width: 0.0625em;
    --nav-shadow-color: rgba(0, 0, 0, .2);
    --nav-shadow-width: 0 1px 5px;
    --nav-bg: #eee;
    --nav-font-family: Menlo, Roboto Mono, monospace;
    --nav-default-scale: .8;
    --nav-active-scale: 1;
    --nav-position-left: 0;
    --nav-position-right: unset;
    /* if you want to change sides just switch one property */
    /* from properties to "unset" and the other to 0 */
    /* title */
    --nav-title-size: 0.625em;
    --nav-title-color: #777;
    --nav-title-padding-x: 1rem;
    --nav-title-padding-y: 0.25em;
    /* nav button */
    --nav-button-padding-x: 1rem;
    --nav-button-padding-y: 0.375em;
    --nav-button-border-radius: 0.375em;
    --nav-button-font-size: 12px;
    --nav-button-hover-bg: #6495ed;
    --nav-button-hover-text-color: #fff;
    --nav-button-distance: 0.875em;
    /* underline */
    --underline-border-width: 0.0625em;
    --underline-border-color: #ccc;
    --underline-margin-y: 0.3125em;
}

/* popup settings 👆 */

.popup {
    display: inline-block;
    text-rendering: optimizeLegibility;
    position: relative;
}

.popup input {
    display: none;
}

.burger {
    display: flex;
    position: relative;
    align-items: center;
    justify-content: center;
    background: var(--burger-bg);
    width: var(--burger-diameter);
    height: var(--burger-diameter);
    border-radius: var(--burger-btn-border-radius);
    border: none;
    cursor: pointer;
    overflow: hidden;
    transition: var(--burger-transition);
    outline: var(--burger-enable-outline-width) solid transparent;
    outline-offset: 0;
}

.burger span {
    height: var(--burger-line-height);
    width: var(--burger-line-width);
    background: var(--burger-color);
    border-radius: var(--burger-line-border-radius);
    position: absolute;
    transition: var(--burger-line-transition);
}

.burger span:nth-child(1) {
    top: var(--burger-offset);
}

.burger span:nth-child(2) {
    bottom: var(--burger-offset);
}

.burger span:nth-child(3) {
    top: 50%;
    transform: translateY(-50%);
}

.popup-window {
    transform: scale(var(--nav-default-scale));
    visibility: hidden;
    opacity: 0;
    position: absolute;
    padding: var(--nav-padding-y) var(--nav-padding-x);
    background: var(--nav-bg);
    font-family: var(--nav-font-family);
    color: var(--nav-text-color);
    border-radius: var(--nav-border-radius);
    box-shadow: var(--nav-shadow-width) var(--nav-shadow-color);
    border: var(--nav-border-width) solid var(--nav-border-color);
    top: calc(var(--burger-diameter) + var(--burger-enable-outline-width) + var(--burger-enable-outline-offset));
    left: var(--nav-position-left);
    right: var(--nav-position-right);
    transition: var(--burger-transition);
}

.popup-window legend {
    padding: var(--nav-title-padding-y) var(--nav-title-padding-x);
    margin: 0;
    color: var(--nav-title-color);
    font-size: var(--nav-title-size);
    text-transform: uppercase;
}

.popup-window ul {
    margin: 0;
    padding: 0;
    list-style-type: none;
}

.popup-window ul button {
    outline: none;
    width: 100%;
    border: none;
    background: none;
    display: flex;
    align-items: center;
    color: var(--burger-color);
    font-size: var(--nav-button-font-size);
    padding: var(--nav-button-padding-y) var(--nav-button-padding-x);
    white-space: nowrap;
    border-radius: var(--nav-button-border-radius);
    cursor: pointer;
    column-gap: var(--nav-button-distance);
}

.popup-window ul li:nth-child(1) svg,
.popup-window ul li:nth-child(2) svg {
    color: cornflowerblue;
}

.popup-window ul li:nth-child(4) svg,
.popup-window ul li:nth-child(5) svg {
    color: rgb(153, 153, 153);
}

.popup-window ul li:nth-child(7) svg {
    color: red;
}

.popup-window hr {
    margin: var(--underline-margin-y) 0;
    border: none;
    border-bottom: var(--underline-border-width) solid var(--underline-border-color);
}

/* actions */

.popup-window ul button:hover,
.popup-window ul button:focus-visible,
.popup-window ul button:hover svg,
.popup-window ul button:focus-visible svg {
    color: var(--nav-button-hover-text-color);
    background: var(--nav-button-hover-bg);
}

.burger:hover {
    transform: scale(var(--burger-hover-scale));
}

.burger:active {
    transform: scale(var(--burger-active-scale));
}

.burger:focus:not(:hover) {
    outline-color: var(--burger-enable-outline-color);
    outline-offset: var(--burger-enable-outline-offset);
}

.popup input:checked+.burger span:nth-child(1) {
    top: 50%;
    transform: translateY(-50%) rotate(45deg);
}

.popup input:checked+.burger span:nth-child(2) {
    bottom: 50%;
    transform: translateY(50%) rotate(-45deg);
}

.popup input:checked+.burger span:nth-child(3) {
    transform: translateX(calc(var(--burger-diameter) * -1 - var(--burger-line-width)));
}

.popup input:checked~nav {
    transform: scale(var(--nav-active-scale));
    visibility: visible;
    opacity: 1;
}

.btnprofile {
    display: flex;
    align-items: center;
    justify-content: center;
    background-color: #eeeeee4b;
    border-radius: 3px;
    letter-spacing: 1px;
    transition: all 0.2s linear;
    cursor: pointer;
    border: none;
    background: rgb(228, 228, 228);
    color: black;
}

.btnprofile>svg {
    margin-right: 5px;
    margin-left: 5px;
    font-size: 20px;
    transition: all 0.4s ease-in;
}

.btnprofile:hover>svg {
    font-size: 1.2em;
    transform: translateX(-5px);
}

.btnprofile:hover {
    box-shadow: 9px 9px 33px #7b7b7b, -9px -9px 33px #ffffff;
    transform: translateY(-2px);
}
</style>
    