<template>
  <div class="container">
    <form @submit.prevent="submitForm">
      <div>
        <label for="projectName">Project Name:</label> <br>
        <input type="text" id="projectName" class="form-control" v-model="projectName" required>
      </div>
      <div>
        <label for="projectType">Project Type:</label> <br>
        <input type="text" id="projectType" class="form-control" v-model="projectType" required>
      </div>
      <div>
        <label for="projectDescription">Project Description:</label> <br>
        <textarea id="projectDescription" class="form-control" v-model="projectDescription" required></textarea>
      </div>
      <div>
        <label for="projectLocation">Project Location:</label> <br>
        <input type="text" id="projectLocation" class="form-control" v-model="projectLocation" required>
      </div>
      <div v-if="project && !newPrimaryImagePreview" class="image">
        <label for="primaryImage:">Primary Image:</label> <br>
        <img :src="`https://admin.dasipsventures.com${project.image_url}`" alt="Primary Project Image" class="img-fluid d-flex">
        <div style="position: absolute; bottom: 10px; right: 10px; left: 10px; padding: 1rem; color: white;" class="text-center">
          <input type="file" id="projectImage" class="form-control d-none" @change="handleImageUpload" accept="image/*">
          <button type="button" class="btn bg-primary text-white" @click.stop="clickOnProjectImageInput">Change</button>
        </div>
        </img>
      </div>
      <div v-if="project && newPrimaryImagePreview" class="image">
        <label for="primaryImage:">Primary Image:</label> <br>
        <img :src="newPrimaryImagePreview" alt="Primary Land Image" class="img-fluid d-flex">
        <div style="position: absolute; bottom: 10px; right: 10px; left: 10px; padding: 1rem; color: white;" class="text-center">
          <input type="file" id="projectImage" class="form-control d-none" @change="handleImageUpload" accept="image/*">
          <button type="button" class="btn bg-primary text-white" @click.stop="clickOnProjectImageInput">Change</button>
        </div>
        </img>
      </div>

      <button type="submit" class="btn btn-success mt-4" :class="{'disabled': is_loading}">
        <span v-if="is_loading">
          <span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>
          Updating...
        </span>
        <span v-else>
          Update Project
        </span>
      </button>
    </form>
  </div>
</template>
<script>
  export default {
    name: 'EditProjectPage',
    data() {
      return {
        formData: new FormData(),
        project: {},
        projectName: '',
        projectType: '',
        projectDescription: '',
        projectLocation: '',
        is_loading: false,
        newPrimaryImagePreview: null
      };
    },
    methods: {
      fetchProject() {
        const projectId = new URLSearchParams(window.location.search).get('project_id');
        const url = `api/projects/view?project_id=${projectId}`;
        fetch(`${url}`)
          .then(response => response.json())
          .then(data => {
            this.project = data;
            this.deconstructProjectDetails();
            console.log(data)
          })
          .then(json => console.log(json))
      },

      deconstructProjectDetails() {
        this.projectName = this.project.name;
        this.projectType = this.project.type;
        this.projectDescription = this.project.description;
        this.projectLocation = this.project.location;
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

      clickOnProjectImageInput() {
        document.getElementById('projectImage').click();
      },

      submitForm() {
        // Handle form submission
        this.formData.append('project_id', this.project.id);
        this.formData.append('name', this.projectName);
        this.formData.append('description', this.projectDescription);
        this.formData.append('location', this.projectLocation);
        this.formData.append('type', this.projectType);
        this.is_loading = true

        // You can now send this.formData to your server using an HTTP request, e.g., axios or fetch
        axios.post('/api/projects/update', this.formData)
          .then(response => {
            console.log('Project successfully added:', response.data);
            alert('Project successfully added!');
            this.is_loading = false
            window.location.reload();
          })
          .catch(error => {
            this.is_loading = false
            alert('There was an error adding the project!');
          });
      },
    },
    
    mounted() {
      this.fetchProject()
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

