<template>
  <div class="container">
    <form @submit.prevent="submitForm">
      <div>
        <label for="landStatus">Land Status:</label> <br>
        <select id="landStatus" class="form-control" v-model="landStatus" required>
          <option value="" disabled>Select Status</option>
          <option value="available">Available</option>
          <option value="sold">Sold</option>
        </select>
      </div>
      <div>
        <label for="landName">Land Name:</label> <br>
        <input type="text" id="landName" class="form-control" v-model="landName" required>
      </div>
      <div>
        <label for="landDescription">Land Description:</label> <br>
        <textarea id="landDescription" class="form-control" v-model="landDescription" required></textarea>
      </div>
      <div>
        <label for="landLocation">Land Location:</label> <br>
        <input type="text" id="landLocation" class="form-control" v-model="landLocation" required>
      </div>
      <div>
        <label for="landPrice">Land Price:</label> <br>
        <input type="number" id="landPrice" class="form-control" v-model="landPrice" required>
      </div>
      
      <div v-if="land && !newPrimaryImagePreview" class="image">
        <label for="primaryImage:">Primary Image:</label> <br>
        <img :src="`https://admin.dasipsventures.com${land.image_url}`" alt="Primary Land Image" class="img-fluid d-flex">
        <div style="position: absolute; bottom: 10px; right: 10px; left: 10px; padding: 1rem; color: white;" class="text-center">
          <input type="file" id="landImage" class="form-control d-none" @change="handleImageUpload" accept="image/*">
          <button class="btn bg-primary text-white" @click.stop="clickOnLandImageInput">Change</button>
        </div>
        </img>
      </div>
      <div v-if="land && newPrimaryImagePreview" class="image">
        <label for="primaryImage:">Primary Image:</label> <br>
        <img :src="newPrimaryImagePreview" alt="Primary Land Image" class="img-fluid d-flex">
        <div style="position: absolute; bottom: 10px; right: 10px; left: 10px; padding: 1rem; color: white;" class="text-center">
          <input type="file" id="landImage" class="form-control d-none" @change="handleImageUpload" accept="image/*">
          <button type="button" class="btn bg-primary text-white" @click.stop="clickOnLandImageInput">Change</button>
        </div>
        </img>
      </div>
      <div>
        <div class="d-flex align-items-center">
          <label for="secondaryImages">Old Secondary Images:</label>
          <input type="file" id="secondaryImages" class="form-control d-none" @change="handleSecondaryImagesUpload" accept="image/*" multiple>
          <button type="button" class="btn btn-primary text-white mx-2" @click.stop="clickOnSecondaryLandImagesInput">Add</button>
        </div>
        <div class="d-flex row">
          <div
            v-if="land" 
            class="image col-md-3"
            v-for="image in land_images"
          >
            <img
              :src="`https://admin.dasipsventures.com${image}`"
              alt="Primary Land Image"
              class="img-fluid d-flex"
              style="position: relatdive; background: pink; z-index: 1;"
            >
              <div style="position: absolute; bottom: 10px; right: 10px; left: 10px; padding: 1rem; color: white; z-index: 9;" class="text-center">
                <button type="button" class="btn bg-danger text-white" @click.stop="removeSecondaryImage(image)">Remove</button>
              </div>
            </img>
          </div>
        </div>
      </div>
      <div v-if="removedSecondaryImages[0]">
        <label for="secondaryImages">Deleted Secondary Images:</label>
        <div class="d-flex row">
          <div
            v-if="land"
            class="image col-md-3"
            v-for="image in removedSecondaryImages"
          >
            <img
              :src="`https://admin.dasipsventures.com${image}`"
              alt="Primary Land Image"
              class="img-fluid d-flex"
              style="position: relatdive; background: pink; z-index: 1;"
            >
              <div style="position: absolute; bottom: 10px; right: 10px; left: 10px; padding: 1rem; color: white; z-index: 9;" class="text-center">
                <button type="button" class="btn bg-danger text-white" @click.stop="restoreSecondaryImage(image)">Restore</button>
              </div>
            </img>
          </div>
        </div>
      </div>
      <div v-if="newSecondaryImagesPreview[0]">
        <div class="d-flex align-items-center">
        <label for="secondaryImages">Secondary Images To be Added:</label>
          <input type="file" id="secondaryImages" class="form-control d-none" @change="handleSecondaryImagesUpload" accept="image/*">
          <button type="button" class="btn btn-primary text-white mx-2" @click.stop="clickOnSecondaryLandImagesInput">Change</button>
        </div>
        <div class="d-flex row">
          <div
            v-if="land"
            class="image col-md-3"
            v-for="image in newSecondaryImagesPreview"
          >
            <img
              :src="image"
              alt="Secondary Land Image to be Added"
              class="img-fluid d-flex"
              style="position: relatdive; background: pink; z-index: 1;"
            >
            </img>
          </div>
        </div>
      </div> 
      <button type="submit" class="btn btn-success mt-4" :class="{'disabled': is_loading}">
        <span v-if="is_loading">
          <span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>
          Submitting...
        </span>
        <span v-else>
          Submit
        </span>
      </button>
    </form>
  </div>
</template>
<script>
  export default {
    name: 'EditLandPage',
    data() {
      return {
        land: null,
        formData: new FormData(),

        landStatus: '',
        landName: '',
        landDescription: '',
        landLocation: '',
        landPrice: null,

        primaryImage: null,
        secondaryImages: [],
        is_loading: false,
        newPrimaryImagePreview: null,
        removedSecondaryImages: [],
        newSecondaryImagesPreview: []
      };
    },
    computed: {
      land_images() {
        if(!this.land.land_images){
          return
        }

        const image_urls = this.land.land_images.map(image => image.image_url);
        return image_urls.filter(image_url => !this.removedSecondaryImages.includes(image_url));
      }
    },
    methods: {
      fetchLand() {
        const landId = new URLSearchParams(window.location.search).get('land_id');
        const url = `api/land/view?land_id=${landId}`;
        fetch(`${url}`)
          .then(response => response.json())
          .then(data => {
            this.land=data
            this.deconstructLandDetails()
            console.log(data)
          })
          .then(json => console.log(json))
      },
      deconstructLandDetails(){
        this.landName = this.land.title
        this.landStatus = this.land.is_active
        this.landDescription = this.land.description
        this.landLocation = this.land.location
        this.landPrice = this.land.price
      },
      handleImageUpload(event) {
        const confirmations = confirm('Are you sure you want to change the primary image?')
        if(!confirmations){
          return
        }
        // Handle primary image upload
        const file = event.target.files[0];
        if (file) {
          this.formData.append('primaryImage', file);

          // Read the file and set the image preview
          const reader = new FileReader();
          reader.onload = (e) => {
            this.newPrimaryImagePreview = e.target.result; // Set the data URL to imagePreview
          };
          reader.readAsDataURL(file); // Read the file as a data URL
          
        }
      },
      handleSecondaryImagesUpload(event) {
        // Handle secondary images upload
        const files = event.target.files;
        if (files) {
          for (let i = 0; i < files.length; i++) {
            this.formData.append('secondaryImages[]', files[i]);
            this.newSecondaryImagesPreview = []
            const reader = new FileReader();
            reader.onload = (e) => {
              this.newSecondaryImagesPreview.push(e.target.result); // Set the data URL to imagePreview
            };
            reader.readAsDataURL(files[i]); // Read the file as a data URL
          }
        }
      },
      clickOnLandImageInput(event) {
        document.getElementById('landImage').click();
      },
      clickOnSecondaryLandImagesInput(event){
        document.getElementById('secondaryImages').click()
      },
      removeSecondaryImage(image_url){
        if (!this.removedSecondaryImages.includes(image_url)) {
          this.removedSecondaryImages.push(image_url);
        }
      },
      restoreSecondaryImage(image_url, event){
        const index = this.removedSecondaryImages.indexOf(image_url);
        if (index > -1) {
          this.removedSecondaryImages.splice(index, 1);
        }
      },
      submitForm() {
        // Handle form submission
        this.formData.append('land_id', this.land.id);
        this.formData.append('status', this.landStatus);
        this.formData.append('title', this.landName);
        this.formData.append('description', this.landDescription);
        this.formData.append('location', this.landLocation);
        this.formData.append('price', this.landPrice);
        this.formData.append('removedSecondaryImages', this.removedSecondaryImages)

        this.is_loading = true

        // You can now send this.formData to your server using an HTTP request, e.g., axios or fetch
        axios.post('/api/land/edit', this.formData)
          .then(response => {
            console.log('Land successfully edited:', response.data);
            alert('Land successfully edited!');
            this.is_loading = false
            window.location.reload();
          })
          .catch(error => {
            this.is_loading = false
            alert('There was an error editing the land!');
          });
      }
    },
    mounted() {
      this.fetchLand()
    }
  }
</script>
<style scoped>
.image{
  max-width: 300px; 
  max-height: 300px;
  margin-top: 2rem;
  margin-bottom: 2rem;
  margin-right: 2rem;
  position: relative;
}
.secondary-image{
  width: 300px; 
  height: 300px;
  margin-top: 2rem;
  margin-bottom: 2rem;
  margin-right: 2rem;
}
</style>

  