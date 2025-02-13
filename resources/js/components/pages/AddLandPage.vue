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
      <div>
        <label for="landImage">Primary Image:</label> <br>
        <input type="file" id="landImage" class="form-control" @change="handleImageUpload" accept="image/*" required>
      </div>
      <div>
        <label for="secondaryImages">Secondary Images:</label> <br>
        <input type="file" id="secondaryImages" class="form-control" @change="handleSecondaryImagesUpload" accept="image/*" multiple>
      </div>
      <button type="submit" class="btn btn-success mt-4" :class="{
        'disabled': is_loading || !landStatus || !landName || !landDescription || !landLocation || !landPrice
      }">
        <span v-if="is_loading">
          <span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>
          Adding...
        </span>
        <span v-else>
          Add Land
        </span>
      </button>
    </form>
  </div>
</template>
<script>
    export default {
      name: 'AddLandPage',
      data() {
        return {
          formData: new FormData(),
          landStatus: '',
          landName: '',
          landDescription: '',
          landLocation: '',
          landPrice: null,
          is_loading: false
        };
      },
      methods: {
        handleImageUpload(event) {
          // Handle primary image upload
          const file = event.target.files[0];
          if (file) {
            this.formData.append('primaryImage', file);
          }
        },
        handleSecondaryImagesUpload(event) {
          // Handle secondary images upload
          const files = event.target.files;
          if (files) {
            for (let i = 0; i < files.length; i++) {
              this.formData.append('secondaryImages[]', files[i]);
            }
          }
        },
        submitForm() {
          // Handle form submission
          
          this.formData.append('status', this.landStatus);
          this.formData.append('title', this.landName);
          this.formData.append('description', this.landDescription);
          this.formData.append('location', this.landLocation);
          this.formData.append('price', this.landPrice);

          this.is_loading = true;
          // You can now send this.formData to your server using an HTTP request, e.g., axios or fetch
          axios.post('/api/land/create', this.formData)
            .then(response => {
              console.log('Land successfully added:', response.data);
              alert('Land successfully added!');
              this.is_loading = false;
              window.location.reload();
            })
            .catch(error => {
              alert("There was an error adding the land!")
              this.is_loading = false;
            });
        }
      }
    }
    </script>