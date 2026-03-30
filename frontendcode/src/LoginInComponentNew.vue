<template>
  <div>
    <div class="container-fluid h-100" id="passwordCont">
      <!-- style="background-color: black;" -->
      <div class="row h-100 pt-5 justify-content-center">
        <div class="col-md-6"></div>
        <div class="col-md-6 pt-3">
          <!-- <form @submit.prevent="onSubmit"> -->
          <div class="row pt-5">
            <div class="login-cont px-5 pt-5 pb-3 ">
              <div class="txt4">
                <h1 class="fs-3 text-center txt4" style="color:#9A99B9">Login Page</h1>
                <p class="fs-6 px-2" style="text-align: left;"></p>
              </div>
              <div class="col-md-12">
                <div class="input-icons">
                  <i class="fa fa-envelope icon" style="color: white; opacity: 0.5;  "></i>
                  <input
                    type="email"
                    v-model="v$.student.email.$model"
                    class="py-3 px-5 input-field"
                    style=" background-color: rgb(48,48,48); color:white;"
                    placeholder="Email Or Username"
                  />
                  <!-- Error Message -->
                  <div
                    class="input-errors"
                    v-for="(error, index) of v$.student.email.$errors"
                    :key="index"
                  >
                    <div
                      class="error-msg px-2"
                      style="color:white; opacity:0.6; text-align: left; font-size: 14px"
                    >
                      <i
                        class="fa fa-info icon1"
                        title="Email can only contain letters (a-z), numbers (0-9), and periods (@)."
                        style="text-align: center; min-width: 426px; color:white; opacity:0.6; "
                      ></i>
                      {{ error.$message }}
                    </div>
                  </div>
                </div>
              </div>

              <div class="txt4 pt-1">
                <p class="fs-6 px-2" style="text-align: left;"></p>
              </div>
              <div class="col-md-12 my-auto">
                <div class="input-icons">
                  <i class="fa fa-eye icon" style="color: white; opacity: 0.5;"></i>
                  <input
                    type="password"
                    v-model="student.password"
                    class="py-3 px-5 input-field"
                    style=" background-color: rgb(48,48,48); color:white;"
                    placeholder="Password"
                  />
                </div>
              </div>

              <div class="row pt-2">
                <!-- <div class="col-md-4">
                                        <p class="txt3  ">
                                            <input type="checkbox"><span> Remember Me</span>
                                        </p>
                </div>-->

                <div class="col-md-8">
                  <p
                    class="txt3 fs-6"
                    style="color: rgb(160,160,160)"
                    @click="$router.push('../register')"
                  ></p>
                </div>
                <div class="col-md-4">
                  <p
                    class="txt3 fs-6"
                    style="color: rgb(160,160,160)"
                    @click="$router.push('../register')"
                  >Forgot Password?</p>
                </div>
              </div>

              <div class="row">
                <div class="col-md-12 txt-2">
                  <button
                    style=" font-weight: 500; color:#9A99B9; border: 0; background-color: rgb(48,48,48); color:white;"
                    class="input-field-login py-2 px-5 text-center btn-1"
                    type="submit"
                    @click="LoginData()"
                  >
                    <!-- @click=" prevstep1()"
                                            v-if="!isHidden"
                                            v-on:click="isHidden = true" 
                    -->
                    <span class="fs-6" style="color: #9A99B9;">Login</span>
                  </button>
                </div>
                <!-- <div class="col-md-12 my-auto" v-show="toggle">
                                        <div class="row justify-content-center">
                                            <div class="row justify-content-center">
                                                <div class="col-md-12 text-center my-auto pt-3">
                                                    <h1 class="txt-fa">Enter 2FA Code</h1>
                                                    <input v-model="student.facode1" id="codeBox1" style="
                                                                border-radius: 12px;
                                                                background-color: rgba(37, 37, 37, 255);
                                                                color: white;
                                                                border: 0;
                                                                " type="number" maxlength="1" />
                                                    <input v-model="student.facode2" id="codeBox2" style="
                                                                    border-radius: 12px;
                                                                    background-color: rgba(37, 37, 37, 255);
                                                                    color: white;
                                                                    border: 0;
                                                                    " type="number" maxlength="1" />
                                                    <input v-model="student.facode3" id="codeBox3" style="
                                                                        border-radius: 12px;
                                                                        background-color: rgba(37, 37, 37, 255);
                                                                        color: white;
                                                                        border: 0;
                                                                        " type="number" maxlength="1" />
                                                    <input v-model="student.facode4" id="codeBox4" style="
                                                                        border-radius: 12px;
                                                                        background-color: rgba(37, 37, 37, 255);
                                                                        color: white;
                                                                        border: 0;
                                                                        " type="number" maxlength="1" />
                                                    <input v-model="student.facode5" id="codeBox4" style="
                                                                    border-radius: 12px;
                                                                    background-color: rgba(37, 37, 37, 255);
                                                                    color: white;
                                                                    border: 0;
                                                                    " type="number" maxlength="1" />
                                                    <input v-model="student.facode6" id="codeBox4" style="
                                                                    border-radius: 12px;
                                                                    background-color: rgba(37, 37, 37, 255);
                                                                    color: white;
                                                                    border: 0;
                                                                    " type="number" maxlength="1" />
                                                </div>
                                            </div>
                                            <div class="row justify-content-center">
                                                <div class="col-md-6 pt-2 text-center txt-2-p">
                                                    <button type="submit" class=" py-2 px-5 text-center btn-1"
                                                        style="color: white; border: 0" @click="LoginData()">
                                                         @click="$router.push('../ThankYouComponent')" 
                                                        Login
                                                    </button>
                                                </div>
                                            </div>
                                        </div>
                </div>-->

                <!-- <div class="col-md-6  txt-2">
                                        <button class="input-field text-center btn-1" type="submit"
                                            style="font-weight: 500; color: ; border: 0" @click="logingesutmodal = true"
                                            v-if="!isHidden" v-on:click="isHidden = true">
                                            @click=" prevstep1()"
                                            Login As Guest
                                        </button>
                </div>-->
              </div>

              <!-- <div v-if="logingesutmodal" style="color: black">
                                    <transition name="modal">
                                        <div class="modal-mask">
                                            <div class="modal-wrapper">
                                                <div class="modal-dialog" role="document">
                                                    <div class="modal-content">
                                                        <div class="modal-header">
                                                            <h5 class="modal-title">Guest Login</h5>
                                                            <button type="button" style="border: 0; font-size: 25px"
                                                                class="close" data-dismiss="modal" aria-label="Close">
                                                                <span @click="logingesutmodal = false">&times;</span>
                                                            </button>
                                                        </div>

                                                        <div class="container">
                                                            <div class="row">
                                                                <div class="col-md-6">
                                                                    <div class="txt4 px-2 ">
                                                                        <span style="font-size: 13px;"> Name</span>
                                                                    </div>
                                                                    <p class="px-2 randomname">Random Name: {{ randomName }}
                                                                    </p>

                                                                </div>

                                                                <div class="col-md-6">
                                                                    <div class="txt4 px-2">
                                                                        <span style="font-size: 13px;"> Username</span>
                                                                    </div>
                                                                    <p class="px-2 randomname">Random Username:
                                                                        @{{ randomName1 }}</p>

                                                                </div>
                                                            </div>
                                                        </div>

                                                        <div class="container">
                                                            <div class="row">
                                                                <div class="modal-footer">
                                                                    <div class="col-md-5">
                                                                        <button type="button" class="btn2 px-3 p-1"
                                                                            @click="reloadPage">
                                                                            Take Random
                                                                        </button>
                                                                    </div>

                                                                    <div class="col-md-5">
                                                                        <button type="button" class="btn2 px-3 p-1">
                                                                            Login Now
                                                                        </button>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </transition>
              </div>-->

              <div class="row">
                <div class="col-md-12 py-2 pe-2 pt-4 txt-2" v-if="!isHidden" style="margin: auto;">
                  <button
                    class="input-field btn-1"
                    type="submit"
                    style="font-weight: 500; background-color:rgba(37, 37, 37, 255) ;opacity: 1;  border: 0; color: #9a99b9; "
                  >
                    <span class="fs-6">Or Log-in With</span>
                  </button>
                </div>
              </div>

              <!-- v-if="!isHidden" v-on:click="isHidden = true" -->
              <div class="container pt-3 pb-3">
                <div class="row justify-item-center" style="margin: auto;">
                  <div class="col-1"></div>

                  <div class="col-2">
                    <div class="circle">
                      <i class="fa fa-google iconnew"></i>
                    </div>
                  </div>

                  <div class="col-2">
                    <div class="circle">
                      <i class="fa fa-apple iconnew"></i>
                    </div>
                  </div>

                  <div class="col-2">
                    <div class="circle">
                      <i class="fa fa-twitter px-2 iconnew"></i>
                    </div>
                  </div>

                  <div class="col-2">
                    <div class="circle">
                      <i class="fa fa-instagram px-2 iconnew"></i>
                    </div>
                  </div>

                  <div class="col-2">
                    <div class="circle">
                      <i class="fa fa-linkedin iconnew"></i>
                    </div>
                  </div>
                  <div class="col-1"></div>

                </div>
              </div>
            </div>

            <!-- 
                    <div class="row">
                        <div class="col-md-12">
                            <button @click="showdata()">Show All Data</button>
                        </div>
            </div>-->
            <!-- 
                    <div class="col-md-12">
                        <div style="color: white" class="col-md-6 d-none" id="allinfo" v-for="(form, index) in details" :key="index">
                            <div class="container pt-5" >
                                <div class="row justify-content-center">
                                    <div class="col-md-10 pt-3">
                                        <div class="post-cont p-5">
                                            <div style="color: white;">

                                                <div class="row">

                                                    <div class="col-md-10">
                                                        <div class="row">
                                                            <div class="col-md-12">
                                                                <p>User Id: {{ form.id }}</p>
                                                            </div>
                                                        </div>
                                                    </div>

                                                    <div class="post-cont p-2 ">
                                                        <p class="p-3" > Name: {{ form.fname }}</p>
                                                    </div>

                                                    <button> <p  class="" > View More </p></button>

                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
            </div>-->
            <div class="row">
              <div class="col-md-12 text-center" style="width: 80%;">
                <div class="text-center span signtext pt-4" style="color: black;">
                  Don't have an account
                  <span
                    @click="$router.push('../register')"
                    style="cursor: pointer; color: #9A99B9; "
                  >
                    <ins>Sign Up</ins>
                  </span>
                </div>
              </div>
            </div>
          </div>
          <!-- </form> -->
        </div>
      </div>
    </div>
  </div>
</template>

<script>
import useVuelidate from "@vuelidate/core";
import { email } from "@vuelidate/validators";
import axios from "axios";

export default {
  setup() {
    return {
      v$: useVuelidate()
    };
  },

  validations() {
    return {
      student: {
        email: {
          email
        }
      }
    };
  },

  name: "ThankYouComponent",
  data() {
    return {
      logingesutmodal: false,
      names: [
        "John",
        "Carlos",
        "Matt",
        "James",
        "Robert",
        "Michael",
        "David",
        "William ",
        "Richard",
        "Markes",
        "Potter",
        "Johnyt",
        "Christoper",
        "Yawars"
      ],
      names1: [
        "njnbas123",
        "weq3ds",
        "hebfhd7b",
        "jbhjdsfg",
        "lkjhi76tv",
        "lkbhjyu567",
        "mbnhgyuy3v",
        "kh878vqw",
        "h52bdigvb "
      ],
      isHidden: false,
      result: {},
      // details: [],
      student: {
        email: "",
        password: "",
        // facode1: "",
        // facode2: "",
        // facode3: "",
        // facode4: "",
        // facode5: "",
        // facode6: "",
        walletbalance: "",
        role: ""
      }
    };
  },
  created() {},
  mounted() {
    console.log("mounted() called.......");
  },
  computed: {
    randomName() {
      let n = this.names.length;
      let randomNumber = Math.floor(Math.random() * n);
      return this.names[randomNumber];
    },
    randomName1() {
      let n = this.names1.length;
      let randomNumber = Math.floor(Math.random() * n);
      return this.names1[randomNumber];
    }
  },
  methods: {
    LoginData() {
      axios
        .post("http://127.0.0.1:8000/api/login", {
          data: this.student
        })
        .then(({ data }) => {
          console.log(data);
          try {
            if (data.status === true) {
              alert("Login Successfully");
              localStorage.setItem("myData", JSON.stringify(data.data));
              localStorage.setItem("token", data.authorisation.token);
              axios.defaults.headers.common["Authorization"] =
                "Bearer" + data.authorisation.token;
              axios.defaults.headers.common["Accept"] = "*/*";

              // {
              //     this.$router.push({
              //         path: "/newhome",
              //     });
              // }

              {
                if (this.student.role == 2) {
                  this.$router.push({
                    path: "/principaldashboard"
                  });
                } else {
                  this.$router.push({
                    path: "/newhome"
                  });
                }
              }
            } else {
              alert(data.message);
            }

            // if (this.student.role == 2) {
            //     this.$router.push({
            //             path: "/principaldashboard",
            //         });
            // }
          } catch (err) {
            alert("Error, please try again");
          }
        });
    },
    reloadPage() {
      window.location.reload();
    }

    // getdetails() {
    //     axios.get("http://127.0.0.1:8000/api/getdetails").then(({
    //         data
    //     }) => {
    //         console.log(data);

    //         try {
    //             this.details = data;
    //         } catch (err) {
    //             alert("Error, please try again");
    //         }
    //     });
    // },

    // showdata() {
    //     document.getElementById("allinfo").classList.remove("d-none");
    // },
  }
};
</script>

<style scoped>
@import url("https://fonts.googleapis.com/css2?family=Fira+Sans:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap");
@import url("https://fonts.googleapis.com/css2?family=Krona+One&display=swap");

.randomname {
  font-weight: 500;
  font-size: 16px;
}

/* loginguestmodal */
.modal-mask {
  position: fixed;
  z-index: 9998;
  top: 0;
  left: 0;
  width: 100%;
  height: 100%;
  background-color: rgba(0, 0, 0, 0.5);
  display: table;
  transition: opacity 0.6s ease;
}

.modal-wrapper {
  display: table-cell;
  vertical-align: middle;
  transition: opacity 0.6s ease;
}

.uploading-image {
  display: flex;
}

.btn2 {
  border-radius: 12px;
  border: 1px solid black;
  font-size: 16px;
  transition: 0.7s ease;
  cursor: pointer;
}

.btn2:hover {
  background-color: black;
  color: white;
  transition: 0.7s ease;
  border: 1px solid white;
}

.imagePreviewWrapper {
  width: 250px;
  height: 250px;
  display: block;
  cursor: pointer;
  margin: 0 auto 30px;
  background-size: cover;
  background-position: center center;
}

/* loginguestmodal */
.circle {
  border-radius: 50%;
  /* border: 1px solid black; */
  width: 100%;
  max-width: 40px;
  height: 40px;
  background-color: white;
  color: white;
  opacity: 0.6;
}

.circle:hover {
  opacity: 1;
  transition: 0.7s ease;
  color: black;
}

.login-cont {
  /* border: 1px solid white; */
  background-color: black;
  border-radius: 24px;
  width: 80%;
  /* margin: auto; */
}

.signtext {
  font-size: 18px;
  font-weight: 800;
  text-align: center;
}

.txt4 {
  font-size: 32px;
  /* font-family: "Krona One", sans-serif; */
  color: white;
}

.txt5 {
  font-size: 15px;
  font-family: "Krona One", sans-serif;
  color: black;
}

.logo {
  width: 100%;
  max-width: 300px;
}

.txt-fa {
  font-size: 20px;

  color: black;
}

input[type="number"] {
  height: 45px;
  width: 45px;
  font-size: 20px;
  text-align: center;

  border: 1px solid #000000;
}

.cont-first {
  height: 130px;
  border: 1px solid white;
  border-radius: 24px;
}

.post-cont {
  border: 1px solid white;
}

input[type="number"]::-webkit-inner-spin-button,
input[type="number"]::-webkit-outer-spin-button {
  -webkit-appearance: none;
  margin: 0;
}

.txt1 {
  font-size: 40px;
  color: white;
}

.txt2 {
  font-size: 20px;
  text-align: center;
  color: white;
  font-weight: 500;
}

::placeholder {
  color: white;
}

.txt3 {
  color: black;
  /*   */
  font-size: 14px;
  cursor: pointer;
  font-weight: 500;
  /* transition: 0.5s ease-in; */
}

/* .txt3:hover {
    color: red;
} */

.btn-1 {
  border-radius: 12px;
  border: 0;
  color: #9a99b9;
  background-color: rgba(37, 37, 37, 255);
}

/* .btn-1:hover {
    background-color: black;
    color: white;
    border: 0;
    transition: 0.5s ease-in;
} */

.inline {
  max-width: 400px;
  margin: auto;
}

.input-icons i {
  position: absolute;
}

.input-icons {
  width: 100%;
  margin-bottom: 10px;
}

.icon {
  padding: 20px;
  min-width: 40px;
  color: white;
}

.iconnew {
  padding: 8px;
  color: black;
  font-size: 25px;
  /* opacity: 0.6; */
}

.icon1 {
  padding: 8px;
  min-width: 187px;
  color: black;
}

.input-field-login {
  width: 100%;
  padding: 10px;
  margin-bottom: 3px;
  border-radius: 12px;
  /* background-color: black; */
  color: black;
  font-weight: 300;
  font-size: 14px;
  border: 0;
  opacity: 1;
}

.input-field {
  width: 100%;
  padding: 10px;
  margin-bottom: 3px;
  border-radius: 12px;
  background-color: black;
  color: white;
  font-weight: 300;
  font-size: 16px;
  border: 0;
  /* opacity: 0.6; */
}
</style>
