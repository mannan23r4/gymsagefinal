<template>
<post-create inline-template>
    <div>
        <form @submit.prevent="submitForm">
            <div class="form-group">
                <label for="title">Post Title</label>
                <input type="text" name="title" class="form-control" id="title" placeholder="Enter Post Title" v-model="formData.title">
            </div>

            <div class="form-group">
                <label for="description">Post Description</label>
                <textarea name="description" class="form-control" v-model="formData.description"></textarea>
            </div>

            <div class="form-group">
                <label for="description">Picture</label>
                <input type="file" name="picture" class="form-control-file" id="picture" @change="onFileChange">
                <img v-bind:src="imagePreview" width="100" height="100" v-show="showPreview" />
            </div>

            <div class="form-group">
                <input type="submit" class="btn btn-success" />
            </div>
        </form>
    </div>
</post-create>
</template>

<script>
export default {
    name: 'post-create',
    data() {
        return {
            formFields: {
                title: null,
                description: null,
                picture: null
            },
            imagePreview: null,
            showPreview: false,
        }
    },

    methods: {
        onFileChange(event) {
        /*
        Set the local file variable to what the user has selected.
        */
        this.formData.picture = event.target.files[0];

        /*
        Initialize a File Reader object
        */
        let reader = new FileReader();

        /*
        Add an event listener to the reader that when the file
        has been loaded, we flag the show preview as true and set the
        image to be what was read from the reader.
        */
        reader.addEventListener("load", function () {
            this.showPreview = true;
            this.imagePreview = reader.result;
        }.bind(this), false);

        /*
        Check to see if the file is not empty.
        */
        if (this.formData.picture) {
            /*
                Ensure the file is an image file.
            */
            if (/\.(jpe?g|png|gif)$/i.test(this.formData.picture.name)) {

                console.log("here");
                /*
                Fire the readAsDataURL method which will read the file in and
                upon completion fire a 'load' event which we will listen to and
                display the image in the preview.
                */
                reader.readAsDataURL(this.formData.picture);
            }
        }
    },
        submitForm() {
            let formData = new FormData();

            formData.append("picture", this.formFields.picture);
            formData.append("title", this.formFields.title);
            formData.append("description", this.formFields.description);

            axios.post('/posts', formData1)
                .then((res) => {
                    console.log(res);
                })
                .catch((error) => {
                    console.log(error);
                });
        },
    },

}
</script>

<style>

</style>
