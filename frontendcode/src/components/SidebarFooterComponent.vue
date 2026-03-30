<template>
    <div class="container-fluid ">

        <div class="row">
            <div class="px-3 pt-4 pb-3 ">
                <img src="https://pbs.twimg.com/profile_images/1678690894520926208/jcvxoMxL_400x400.jpg"
                    class="sidenavlogo " alt="">
            </div>
            <hr>
            <div class="sidebar">
                <ul style="list-style-type: none;" class="p-2">
                    <li class="p-2 red" @click="$router.push('../newhome')" style="cursor:pointer; "> <i
                            class="fa-solid fa-house icon px-2 "></i> Home</li>
                    <li class="p-2" @click="$router.push('../traning')" style="cursor:pointer; "> <i
                            class="fa-regular fa-compass icon px-2 "></i> Traning</li>
                    <li class="p-2"> <i class="fa-regular fa-message icon px-2"></i> Message</li>
                    <li class="p-2" @click="$router.push('../walletx')" style="cursor:pointer; "> <i
                            class="fa-solid fa-wallet icon px-2 "></i> Wallet</li>
                    <li class="p-2" @click="$router.push('../profilenew')" style="cursor:pointer; "> <i
                            class="fa-solid fa-user icon px-2 "></i>My Profile</li>
                </ul>
            </div>

            <hr>

            <div class="row px-2 ">
                <div class="col-md-6">
                    <h5 style="color: white;" >Messages</h5>
                </div>
                <div class="col-md-6 px-4 ">
                    <p class="red ">See All</p>
                </div>
            </div>

            <div class="px-1 pt-1" style="color: white;">
                <div class="row" >
                    <div class="col-md-3">
                        <img src="https://cdn.pixabay.com/photo/2019/08/11/18/59/icon-4399701_1280.png" class="messageuser"
                            alt="">
                    </div>
                    <div class="col-md-6">
                        <h5 style="font-size: 16px;" class="text-truncate">Ansari Abdul Mannan</h5>
                        <p style="font-size: 12px;" class="text-truncate">All Set to go, I'm ordering the cab.</p>
                    </div>
                    <div class="col-md-1">
                        <p>1</p>
                    </div>
                </div>
            </div>

            <div class="px-1 pt-1" style="color: white;">
                <div class="row">
                    <div class="col-md-3">
                        <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcSUz5EWKDu-QHOR3ym0eWBSQenc69_kODInRA&usqp=CAU"
                            class="messageuser" alt="">
                    </div>
                    <div class="col-md-6">
                        <h5 style="font-size: 16px;" class="text-truncate">Badiwale Abdur Rehman</h5>
                        <p style="font-size: 12px;" class="text-truncate">📞 Give me a call when ready!</p>
                    </div>

                </div>
            </div>

            <div class="px-1 pt-1" style="color: white;">
                <div class="row">
                    <div class="col-md-3">
                        <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcTIY3mOQ9RyRtyy1IF5OA5OKVxxo9_cCAyTlAHpbAhtVenVNPmXJXQnWa_us9mOXqf9ivA&usqp=CAU"
                            class="messageuser" alt="">
                    </div>
                    <div class="col-md-6">
                        <h5 style="font-size: 16px;" class="text-truncate">Khan Faisal</h5>
                        <p style="font-size: 12px;" class="text-truncate">Looking Forward to the Reply</p>
                    </div>
                    <div class="col-md-1">
                        <p>1</p>
                    </div>
                </div>
            </div>
            <hr>

            <div class="col-md-12 px-1 pt-1" style="list-style-type: none; ">
                <li class="p-2"> <i class="fa-solid fa-gear icon px-2 "></i> Settings </li>
                <li class="p-2 red" style="cursor:pointer" @click="logout()"> <i
                        class="fa-solid fa-right-from-bracket icon px-2 "></i> Logout </li>
            </div>
        </div>

    </div>
</template>

<script>
export default {

    data() {
        return {
            myData: '',
        }
    },
    mounted() {
        this.myData = JSON.parse(localStorage.getItem('myData'));

    },
    methods: {
        logout() {
            localStorage.removeItem('myData')
            this.$router.push({
                path: '/loginnew'
            })
        }
    }

};
</script>

<style scoped>
.sidebar {
    /* height: 706px; */
    background-color: transparent;
    color: black;
}

.icon {
    font-size: 18px;
}

.red {
    color: red;
}

.sidenavlogo {
    width: 100%;
    max-width: 50px;
    height: 50px;
    border-radius: 24px;
}

.messageuser {
    width: 38px;
    height: 38px;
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
    width: 45px;
    height: 45px;
    background-color: rgb(218, 214, 214);
}

.profilepicnav {
    border-radius: 50%;
    width: 45px;
    height: 45px;
}

.post-cont {
    border: 1px solid rgb(214, 209, 209);
    border-radius: 12px;
}

.post-continput {
    width: 100%;
    border: none;
}

.iconpost {
    font-size: 20px;
}

.draftbtn {
    border-radius: 20px;
    border: 1px solid rgb(115, 114, 114);
}

.postbtn {
    border-radius: 20px;
    background-color: rgb(238, 47, 93);
    color: white;
    border: 1px solid white;
}

.postprofileimg {
    width: 50px;
    height: 50px;
    border-radius: 50%;
}

li{
    color: white;
}
</style>
