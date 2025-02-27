<template>
  <div class="container">
    <form @submit.prevent="submitForm">
      <div>
        <label for="propertyName">Property Name:</label> <br>
        <input type="text" id="propertyName" class="form-control" v-model="propertyName" required>
      </div>
      <div>
        <label for="propertyDescription">Property Description:</label> <br>
        <textarea id="propertyDescription" class="form-control" v-model="propertyDescription" required></textarea>
      </div>
      <div>
        <label for="propertyType">Property Type:</label> <br>
        <input type="text" id="propertyType" class="form-control" v-model="propertyType" required>
      </div>
      <div>
        <label for="propertyLocation">Property Location:</label> <br>
        <input type="text" id="propertyLocation" class="form-control" v-model="propertyLocation" required>
      </div>
      <div>
        <label for="propertyPrice">Property Price:</label> <br>
        <input type="number" id="propertyPrice" class="form-control" v-model="propertyPrice" required>
      </div>
      <div>
        <label for="bedrooms">Bedrooms:</label> <br>
        <input type="number" id="bedrooms" class="form-control" v-model="bedrooms" required>
      </div>
      <div>
        <label for="bathrooms">Bathrooms:</label> <br>
        <input type="number" id="bathrooms" class="form-control" v-model="bathrooms" required>
      </div>
      <div v-if="property && !newPrimaryImagePreview" class="image">
        <label for="primaryImage:">Primary Image:</label> <br>
        <img :src="`https://admin.dasipsventures.com${property.image_url}`" alt="Primary Property Image" class="img-fluid d-flex">
        <div style="position: absolute; bottom: 10px; right: 10px; left: 10px; padding: 1rem; color: white;" class="text-center">
          <input type="file" id="propertyImage" class="form-control d-none" @change="handleImageUpload" accept="image/*">
          <button class="btn bg-primary text-white" @click="clickOnPropertyImageInput">Change</button>
        </div>
        </img>
      </div>
      <div v-if="property && newPrimaryImagePreview" class="image">
        <label for="primaryImage:">Primary Image:</label> <br>
        <img :src="newPrimaryImagePreview" alt="Primary Property Image" class="img-fluid d-flex">
        <div style="position: absolute; bottom: 10px; right: 10px; left: 10px; padding: 1rem; color: white;" class="text-center">
          <input type="file" id="propertyImage" class="form-control d-none" @change="handleImageUpload" accept="image/*">
          <button class="btn bg-primary text-white" @click="clickOnPropertyImageInput">Change</button>
        </div>
        </img>
      </div>
      <div>
        <div class="d-flex align-items-center">
          <label for="secondaryImages">Old Secondary Images:</label>
          <input type="file" id="secondaryImages" class="form-control d-none" @change="handleSecondaryImagesUpload" accept="image/*" multiple>
          <button class="btn btn-primary text-white mx-2" @click="clickOnSecondaryPropertyImagesInput">Add</button>
        </div>
        <div class="d-flex row">
          <div
            v-if="property" 
            class="image col-md-3"
            v-for="image in property_images"
          >
            <img
              :src="`https://admin.dasipsventures.com${image}`"
              alt="Primary Property Image"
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
            v-if="property"
            class="image col-md-3"
            v-for="image in removedSecondaryImages"
          >
            <img
              :src="`https://admin.dasipsventures.com${image}`"
              alt="Primary Property Image"
              class="img-fluid d-flex"
              style="position: relatdive; background: pink; z-index: 1;"
            >
              <div style="position: absolute; bottom: 10px; right: 10px; left: 10px; padding: 1rem; color: white; z-index: 9;" class="text-center">
                <button class="btn bg-danger text-white" @click="restoreSecondaryImage(image)">Restore</button>
              </div>
            </img>
          </div>
        </div>
      </div>
      <div v-if="newSecondaryImagesPreview[0]">
        <div class="d-flex align-items-center">
        <label for="secondaryImages">Secondary Images To be Added:</label>
          <input type="file" id="secondaryImages" class="form-control d-none" @change="handleSecondaryImagesUpload" accept="image/*">
          <button class="btn btn-primary text-white mx-2" @click="clickOnSecondaryPropertyImagesInput">Change</button>
        </div>
        <div class="d-flex row">
          <div
            v-if="property"
            class="image col-md-3"
            v-for="image in newSecondaryImagesPreview"
          >
            <img
              :src="image"
              alt="Secondary Property Image to be Added"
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
    name: 'EditPropertyPage',
    data() {
      return {
        property: null,
        formData: new FormData(),
        propertyName: '',
        propertyDescription: '',
        propertyType: '',
        propertyLocation: '',
        propertyPrice: null,
        bedrooms: null,
        bathrooms: null,
        primaryImage: null,
        secondaryImages: [],
        is_loading: false,
        newPrimaryImagePreview: null,
        removedSecondaryImages: [],
        newSecondaryImagesPreview: []
      };
    },
    computed: {
      property_images() {
        if(!this.property.property_images){
          return
        }

        const image_urls = this.property.property_images.map(image => image.image_url);
        return image_urls.filter(image_url => !this.removedSecondaryImages.includes(image_url));
      }
    },
    methods: {
      fetchProperty() {
        const propertyId = new URLSearchParams(window.location.search).get('property_id');
        const url = `api/properties/view?property_id=${propertyId}`;
        fetch(`${url}`)
          .then(response => response.json())
          .then(data => {
            this.property = data;
            this.deconstructPropertyDetails()
            console.log(data)
          })
          .then(json => console.log(json))
      },

      deconstructPropertyDetails(){
        this.propertyName = this.property.title
        this.propertyDescription = this.property.description
        this.propertyType = this.property.property_type
        this.propertyLocation = this.property.location
        this.propertyPrice = this.property.price
        this.bedrooms = this.property.bedrooms
        this.bathrooms = this.property.bathrooms
        this.primaryImage = this.property.image_url
        this.secondaryImages = this.property.property_images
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
      clickOnPropertyImageInput(event) {
        event.preventDefault();
        document.getElementById('propertyImage').click();
      },
      clickOnSecondaryPropertyImagesInput(event){
        event.preventDefault();
        document.getElementById('secondaryImages').click()
      },
      removeSecondaryImage(image_url){
        event.preventDefault();

        if (!this.removedSecondaryImages.includes(image_url)) {
          this.removedSecondaryImages.push(image_url);
        }
      },
      restoreSecondaryImage(image_url, event){
        event.preventDefault();

        const index = this.removedSecondaryImages.indexOf(image_url);
        if (index > -1) {
          this.removedSecondaryImages.splice(index, 1);
        }
      },
      submitForm() {
        // Handle form submission
        this.formData.append('property_id', this.property.id);
        this.formData.append('title', this.propertyName);
        this.formData.append('description', this.propertyDescription);
        this.formData.append('property_type', this.propertyType);
        this.formData.append('location', this.propertyLocation);
        this.formData.append('price', this.propertyPrice);
        this.formData.append('bedrooms', this.bedrooms);
        this.formData.append('bathrooms', this.bathrooms);
        this.formData.append('removedSecondaryImages', this.removedSecondaryImages);
        this.is_loading = true

        // You can now send this.formData to your server using an HTTP request, e.g., axios or fetch
        axios.post('/api/properties/update', this.formData)
          .then(response => {
            console.log('Property successfully edited:', response.data);
            alert('Property successfully edited!');
            this.is_loading = false
            window.location.reload();
          })
          .catch(error => {
            this.is_loading = false
            alert('There was an error editing the property!');
          });
      }
    },
    mounted() {
      this.fetchProperty()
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

  