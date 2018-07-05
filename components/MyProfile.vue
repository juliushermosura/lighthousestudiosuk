<template>
  <v-container fluid>
    <v-slide-y-transition mode="out-in">
      <v-layout column>
        <v-card class="header" flat>
          <v-card-title>
            <h2>My Profile</h2>
          </v-card-title>
        </v-card>
        <v-card flat color="transparent">
          <v-card-title>
            <v-avatar
              slot="activator"
              size="120"
              style="background: #fff;"
              light
              @click="uploadPhoto"
            >
              <img
                style="border: 5px solid #fff"
                title="click here to change photo"
                v-if="avatar"
                :src="avatar"
                alt=""
              >
              <span title="click here to upload photo" class="white--text" style="font-size: 84px" v-else-if="name">{{ initials(name) }}</span>
            </v-avatar>
            <v-spacer></v-spacer>
            <span class="headline">{{ name }}</span>
            <v-spacer></v-spacer>
            <span>Instagram</span>
            <upload-btn :fileChangedCallback="loadPhoto" style="display:none"></upload-btn>
          </v-card-title>
        </v-card>
      </v-layout>
    </v-slide-y-transition>
  </v-container>
</template>

<!-- Add "scoped" attribute to limit CSS to this component only -->
<style scoped>
@-moz-keyframes loader {
  from {
    transform: rotate(0);
  }
  to {
    transform: rotate(360deg);
  }
}
@-webkit-keyframes loader {
  from {
    transform: rotate(0);
  }
  to {
    transform: rotate(360deg);
  }
}
@-o-keyframes loader {
  from {
    transform: rotate(0);
  }
  to {
    transform: rotate(360deg);
  }
}
@keyframes loader {
  from {
    transform: rotate(0);
  }
  to {
    transform: rotate(360deg);
  }
}
.header {
  background: #fff;
  margin: -10px -16px 20px -16px;
  padding: 0px;
}
.header>.card__title {
  /* padding: 0 16px */
}
.content--wrap .container {
  background: #f5f5f5;
}
.content-container {
  padding: 20px;
  background: #fff;
}
h1, h2 {
  font-weight: normal;
}
ul {
  list-style-type: none;
  padding: 0;
}
li {
  display: inline-block;
  margin: 0 10px;
}
a {
  color: #42b983;
}
</style>

<script>
  // import UploadButton from 'vuetify-upload-button'
  // import axios from 'axios'
  // import {uuid} from 'vue-uuid'
  export default {
    data () {
      return {
        name: 'John Wick',
        avatar: 'https://randomuser.me/api/portraits/women/90.jpg',
        role: 'Member',
        instagram: '',
        facebook: '',
        twitter: '',
        email: ''
      }
    },
    computed: {
    },
    watch: {
    },
    created () {
      this.initialize()
    },
    methods: {
      uploadPhoto () {
        document.getElementById('uploadFile').click()
      },

      getColor (v) {
        if (v === '') {
          return 'lightgray'
        } else {
          return window.avatarColor[v]
        }
      },

      initialize () {
      },

      initials (f = 'f') {
        if (f !== null || f !== undefined) {
          return f.charAt(0).toUpperCase()
        } else {
          return '?'
        }
      }
    }
  }
</script>