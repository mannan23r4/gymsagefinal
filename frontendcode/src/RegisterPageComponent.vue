<template>
  <div class="container h-100" id="otherCont">
    <div class="row h-100">
      <div class="col-md-6"></div>
      <div
        class="col-md-6 pt-5 pb-5 my-auto"
        style="background-color:black; border-radius:24px; opacity:0.7;  "
      >
        <div class="row" style="justify-content: center">
          <div class="row" style="justify-content: center; ">
            <div class="col-md-12 pb-3">
              <h1 class="text-center" style="font-size: 30px; color: #9A99B9; opacity:10; ">Sign-Up</h1>
              <p
                class="text-center"
                style="font-size: 18px; color: white; opacity:10; "
              >Ready to unlock a world of fitness inspiration, motivation, and community?</p>
            </div>

            <div class="col-md-5 text-center" style="opacity:1">
              <div class="input-icons">
                <i class="fa fa-user icon"></i>
                <input
                  v-model="v$.form.fname.$model"
                  type="text"
                  class="py-3 px-5 input-field"
                  style="
                    border-radius: 12px;
                    background-color: rgba(37, 37, 37, 255);
                    color: white;
                    border: 0;
                  "
                  placeholder="First Name"
                  name="fname"
                />
                <!-- Error Message -->
                <div
                  class="input-errors"
                  v-for="(error, index) of v$.form.fname.$errors"
                  :key="index"
                >
                  <div class="error-msg" style="color: white; text-align: left; font-size: 14px">
                    <i
                      class="fa fa-info icon1"
                      title="Names can only contain letters (a-z)."
                      style="text-align: center"
                    ></i>
                    {{ error.$message }}
                  </div>
                </div>
              </div>
            </div>

            <div class="col-md-5 text-center">
              <div class="input-icons">
                <i class="fa fa-user icon"></i>
                <input
                  v-model="v$.form.lname.$model"
                  type="text"
                  class="py-3 px-5 input-field"
                  style="
                    border-radius: 12px;
                    background-color: rgba(37, 37, 37, 255);
                    color: white;
                    border: 0;
                  "
                  placeholder="Last Name"
                  name="lname"
                />
                <!-- Error Message -->
                <div
                  class="input-errors"
                  v-for="(error, index) of v$.form.lname.$errors"
                  :key="index"
                >
                  <div class="error-msg" style="color: white; text-align: left; font-size: 14px">
                    <i
                      class="fa fa-info icon1"
                      title="Names can only contain letters (a-z)."
                      style="text-align: center"
                    ></i>
                    {{ error.$message }}
                  </div>
                </div>
              </div>
            </div>
          </div>

          <div class="row" style="justify-content: center">
            <div class="col-md-10 my-auto pt-3">
              <div class="input-icons">
                <i class="fa fa-envelope icon"></i>
                <input
                  v-model="v$.form.email.$model"
                  type="email"
                  class="py-3 px-5 input-field"
                  style="
                    border-radius: 12px;
                    background-color: rgba(37, 37, 37, 255);
                    color: white;
                    border: 0;
                  "
                  placeholder="Email Address"
                  name="email"
                />
                <!-- Error Message -->
                <div
                  class="input-errors"
                  v-for="(error, index) of v$.form.email.$errors"
                  :key="index"
                >
                  <div class="error-msg" style="color: white; font-size: 14px">
                    <i
                      class="fa fa-info icon1"
                      title="Email can only contain letters (a-z), numbers (0-9), and periods (@)."
                      style="text-align: center; min-width: 426px"
                    ></i>
                    {{ error.$message }}
                  </div>
                </div>
              </div>
            </div>

            <div class="col-md-10 my-auto pt-3">
              <div class="input-icons">
                <i class="fa fa-globe icon"></i>
                <input
                  v-model="v$.form.username.$model"
                  type="text"
                  class="py-3 px-5 input-field"
                  style="
                    border-radius: 12px;
                    background-color: rgba(37, 37, 37, 255);
                    color: white;
                    border: 0;
                  "
                  placeholder="User Name"
                  name="username"
                />
                <!-- Error Message -->
                <div
                  class="input-errors"
                  v-for="(error, index) of v$.form.username.$errors"
                  :key="index"
                >
                  <div class="error-msg" style="color: white; font-size: 14px">
                    <i
                      class="fa fa-info icon1"
                      title="Usernames can only contain Aplhabets (a-z), Numbers(0-9) and @."
                      style="text-align: center; min-width: 235px"
                    ></i>
                    {{ error.$message }}
                  </div>
                </div>
              </div>
            </div>
          </div>

          <div class="row pt-3" style="justify-content: center">
            <div class="col-md-5 text-center">
              <div class="input-icons">
                <i class="fa fa-eye icon"></i>
                <input
                  type="password"
                  v-model="v$.form.password.$model"
                  @input="validateForm"
                  class="py-3 px-5 input-field"
                  style="
                    border-radius: 12px;
                    background-color: rgba(37, 37, 37, 255);
                    color: white;
                    border: 0;
                  "
                  placeholder="Password"
                />
                <div
                  class="input-errors"
                  v-for="(error, index) of v$.form.password.$errors"
                  :key="index"
                >
                  <div class="error-msg" style="color: white; font-size: 14px">
                    <i
                      class="fa fa-info icon1"
                      title="Password should be atleast 8 elements."
                      style="text-align: center; min-width: 235px"
                    ></i>
                    {{ error.$message }}
                  </div>
                </div>
              </div>
            </div>

            <div class="col-md-5 text-center">
              <div class="input-icons">
                <i class="fa fa-eye icon"></i>
                <input
                  type="password"
                  v-model="form.confirmpassword"
                  @input="validateForm"
                  class="py-3 px-5 input-field"
                  style="
                    border-radius: 12px;
                    background-color: rgba(37, 37, 37, 255);
                    color: white;
                    border: 0;
                  "
                  placeholder="Confirm Password"
                />
                <p
                  v-if="form.errorMessage"
                  style="color: #9A99B9; font-size: 15px; font-weight: bold"
                >
                  {{
                  form.errorMessage }}
                </p>
              </div>
            </div>
          </div>

          <div class="row">
            <div class="col-md-1"></div>
            <div class="col-md-8 px-3">
              <input
                type="checkbox"
                class="py-3 px-5"
                style="
                    border-radius: 12px;
                    background-color: rgba(37, 37, 37, 255);
                    color: white;
                    border: 0;
                  "
              />
              <label for class="px-1" style="color: white;">
                I agree to
                <a
                  data-bs-toggle="modal"
                  data-bs-target="#termsandconditionmodal"
                  style="color: #9A99B9;"
                  href
                >terms and conditions</a>
              </label>
              <!-- Error Message -->
              <!-- <div
                  class="input-errors"
                  v-for="(error, index) of v$.form.email.$errors"
                  :key="index"
                >
                  <div class="error-msg" style="color: white; font-size: 14px">
                    <i
                      class="fa fa-info icon1"
                      title="Email can only contain letters (a-z), numbers (0-9), and periods (@)."
                      style="text-align: center; min-width: 426px"
                    ></i>
                    {{ error.$message }}
                  </div>
              </div>-->
            </div>
          </div>

          <div class="row" style="justify-content: center">
            <div class="col-md-10 py-2 px-3 txt-2">
              <!-- <button type="submit" class="input-field py-2 px-5 text-center btn-1" :disabled="v$.form.$invalid" @click="$router.push('../EnterPasswordComponent')">
                                Next
              </button>-->
              <button
                type="submit"
                class="input-field py-2 px-5 text-center btn-1"
                style="color: #9A99B9; border: 0"
                id="passwordSubmitbtn"
                disabled
                @click="saveData()"
              >Sign-Up</button>
            </div>
          </div>

          <div class="col-md-10">
            <p class="px-3" style="color:white">
              Already a member?
              <a @click="$router.push('../loginnew')" style="color:#9A99B9">Login</a>
            </p>
          </div>

          <!-- <div class="col-md-6 px-4">
            <p class="txt3 px-5" @click="$router.push('../register')">Admin Login</p>
          </div>-->
        </div>
      </div>
      <!-- <div class="col-md-6 my-auto">
        <img class="mainimg-2" src="https://images.unsplash.com/photo-1515446808777-87f69cb475aa?q=80&w=2940&auto=format&fit=crop&ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D" alt="">
      </div>-->
    </div>
  </div>

  <div
    class="modal fade"
    id="termsandconditionmodal"
    tabindex="-1"
    aria-labelledby="termsandconditionModalLabel"
    aria-hidden="true"
  >
    <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content">
        <div class="modal-header">
          <h1 class="modal-title fs-5" id="exampleModalLabel">Terms and Conditions</h1>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <b>Welcome to GYMSAGE!</b>
          <br />By using this site, you agree to the following terms:
          <br />
          <b>Use of Cookies:</b> We use cookies to enhance your experience. By continuing to browse, you consent to our use of cookies.
          <br />
          <b>Intellectual Property:</b> All content on this site is owned by [Your Company Name]. You may not reproduce, distribute, or create derivative works without permission.
          <br />
          <b>User Comments:</b> You are responsible for any content you post. Comments do not reflect our views, and we reserve the right to remove inappropriate content.
          <br />
          <b>External Links:</b> We are not responsible for the content of external sites linked from our website.
          <br />
          <b>Content Liability:</b> We are not liable for any content appearing on your website. You agree to protect us from all claims arising from your website.
          <br />
          <b>Disclaimer:</b> The information on our site is provided "as is" without warranties of any kind. We are not liable for any damages arising from the use of our site.
          <br />
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
        </div>
      </div>
    </div>
  </div>

  <div></div>
</template>

<script>
import useVuelidate from "@vuelidate/core";
import { email } from "@vuelidate/validators";

import axios from "axios";

export function validName(name) {
  let validNamePattern = new RegExp("^[a-zA-Z]+(?:[-'\\s][a-zA-Z]+)*$");
  if (validNamePattern.test(name)) {
    return true;
  }
  return false;
}

export function validUserName(username) {
  let validUserNamePattern = /^[a-zA-Z0-9_]+$/;
  if (validUserNamePattern.test(username)) {
    return true;
  }
  return false;
}

export function validPassword(password) {
  let validPasswordPattern = /^[\s\S]{8,}$/;
  if (validPasswordPattern.test(password)) {
    return true;
  }
  return false;
}

export default {
  setup() {
    return {
      v$: useVuelidate()
    };
  },

  data() {
    return {
      showModalphoto: false,
      previewImage: null,
      form: {
        fname: "",
        lname: "",
        email: "",
        username: "",
        password: "",
        confirmpassword: "",
        facode1: "",
        facode2: "",
        facode3: "",
        facode4: "",
        facode5: "",
        facode6: "",
        errorMessage: "",
        walletbalance: "",
        profilepic: "",
        role: "",
        active2fa: ""
      }
    };
  },

  validations() {
    return {
      form: {
        fname: {
          name_validation: {
            $validator: validName,
            $message: "Invalid Name."
          }
        },
        lname: {
          name_validation: {
            $validator: validName,
            $message: "Invalid Name."
          }
        },
        username: {
          name_validation: {
            $validator: validUserName,
            $message: "Invalid Username. "
          }
        },
        password: {
          name_validation: {
            $validator: validPassword,
            $message: "Invalid Password. "
          }
        },
        email: {
          email
        }
      }
    };
  },

  name: "EnterNameComponent",
  data1() {
    return {
      result: {},
      student: {
        fname: "",
        lname: "",
        email: "",
        username: "",
        password: "",
        confirmpassword: "",
        facode1: "",
        facode2: "",
        facode3: "",
        facode4: "",
        facode5: "",
        facode6: "",
        errorMessage: "",
        walletbalance: "",
        profilepic: "",
        role: "",
        active2fa: ""
      }
    };
  },
  created() {},
  mounted() {
    console.log("mounted() called.......");
  },
  methods: {
    saveData() {
      axios
        .post("http://127.0.0.1:8000/api/register", this.form)
        .then(({ data }) => {
          console.log(data);
          try {
            if (data.status === true) {
              alert("Account Created.");
              this.$router.push({
                path: "/registered"
              });
            } else {
              alert("Email or Username is Already in Use.");
            }
          } catch (err) {
            alert("Error, please try again");
          }
        });
    },

    selectImage() {
      this.$refs.fileInput.click();
    },
    pickFile() {
      let input = this.$refs.fileInput;
      let file = input.files;
      if (file && file[0]) {
        let reader = new FileReader();
        reader.onload = e => {
          this.previewImage = e.target.result;
        };
        reader.readAsDataURL(file[0]);
        this.$emit("input", file[0]);
      }
    },
    nextstep() {
      document.getElementById("otherCont").classList.add("d-none");
      document.getElementById("passwordCont").classList.remove("d-none");
    },
    prevstep() {
      document.getElementById("otherCont").classList.remove("d-none");
      document.getElementById("passwordCont").classList.add("d-none");
    },
    nextsteppic() {
      document.getElementById("passwordCont").classList.add("d-none");
      document.getElementById("picCont").classList.remove("d-none");
    },

    validateForm() {
      if (this.form.password !== this.form.confirmpassword) {
        this.form.errorMessage = "Passwords do not match";
        return false;
      } else {
        document.getElementById("passwordSubmitbtn").disabled = false;
      }
      this.form.errorMessage = "";
      return true;
    }
  }
};
</script>

<style scoped>
@import url("https://fonts.googleapis.com/css2?family=Fira+Sans:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap");

.mainimg-2 {
  width: 100%;
  max-width: 100%;
  height: 100%;
}

.img1 {
  width: 100%;
  max-width: 200px;
}

.main-cont {
  background-color: black;
  border-radius: 24px;
  opacity: 0.5;
}

input[type="number"] {
  height: 45px;
  width: 45px;
  font-size: 20px;
  text-align: center;
  font-family: "Fira Sans", sans-serif;
  border: 1px solid #000000;
}

input[type="number"]::-webkit-inner-spin-button,
input[type="number"]::-webkit-outer-spin-button {
  -webkit-appearance: none;
  margin: 0;
}

.txt-1-p {
  overflow: hidden;
  color: white;
  font-size: 33px;
  white-space: nowrap;
  border-right: 2px solid;
  font-family: "Fira Sans", sans-serif;
  width: 0;
  animation: typing 1.5s steps(30, end) forwards, blinking 1s infinite;
}

@keyframes typing {
  from {
    width: 0;
  }

  to {
    width: 100%;
  }
}

@keyframes blinking {
  0% {
    border-right-color: transparent;
  }

  50% {
    border-right-color: black;
  }

  100% {
    border-right-color: transparent;
  }
}

.txt-1 {
  overflow: hidden;
  color: white;
  white-space: nowrap;
  border-right: 2px solid;
  font-family: "Fira Sans", sans-serif;
  width: 0;
  animation: typing 1.5s steps(30, end) forwards, blinking 1s infinite;
}

@keyframes typing {
  from {
    width: 0;
  }

  to {
    width: 100%;
  }
}

@keyframes blinking {
  0% {
    border-right-color: transparent;
  }

  50% {
    border-right-color: black;
  }

  100% {
    border-right-color: transparent;
  }
}

.txt-2 {
  font-size: 18px;
  font-family: "Fira Sans", sans-serif;
  color: white;
  font-weight: 600;
}

::placeholder {
  color: white;
}

.btn-1 {
  border-radius: 12px;
  font-family: "Fira Sans", sans-serif;
  border: 0;
  color: #9a99b9;
  background-color: rgba(37, 37, 37, 255);
}

.btn-1:hover {
  background-color: white;
  color: #9a99b9;
  border: 0;
  transition: 0.5s ease-in;
}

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
  color: black;
}

.input-field {
  width: 100%;
  padding: 10px;
  margin-bottom: 3px;
}

.icon1 {
  padding: 8px;
  min-width: 187px;
  color: white;
}

/* IMAGE UPLOAD MODAL */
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

.imagePreviewWrapper {
  width: 250px;
  height: 250px;
  display: block;
  cursor: pointer;
  margin: 0 auto 30px;
  background-size: cover;
  background-position: center center;
}

/* IMAGE UPLOAD MODAL */

.txt3 {
  color: white;
  font-family: "Fira Sans", sans-serif;
  font-size: 18px;
  cursor: pointer;
  font-weight: 500;
  transition: 0.5s ease-in;
}

.txt3:hover {
  color: #9a99b9;
}
</style>
