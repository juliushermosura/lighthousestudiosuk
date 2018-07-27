<template>
  <v-container fluid>
    <v-slide-y-transition mode="out-in">
      <v-layout column>
        <v-card class="header" flat>
          <v-card-title>
            <h2>Edit Profile</h2>
          </v-card-title>
        </v-card>
        <v-card flat>
          <v-card-title>
            <v-avatar
              class="float_atop text-xs-center"
              slot="activator"
              :color="getColor(editedItem.role)"
              size="120"
              style="background: #fff"
              light
              @click="uploadPhoto"
            >
              <img
                title="click here to change photo"
                v-if="editedItem.avatar"
                :src="editedItem.avatar"
                alt=""
              >
              <span title="click here to upload photo" class="white--text" style="font-size: 84px" v-else-if="editedItem.name">{{ initials(editedItem.name) }}</span>
              <span title="click here to upload photo" class="black--text" v-else><v-icon size="120">account_circle</v-icon></span>
            </v-avatar>
            <upload-btn :fileChangedCallback="loadPhoto" style="display:none"></upload-btn>
          </v-card-title>
          <v-card-text>
            <v-container grid-list-md>
              <v-layout wrap>
                <v-flex xs12 sm12 md6>
                  <v-text-field 
                    v-model="editedItem.username" 
                    label="Username"
                    prepend-icon="alternate_email" 
                  ></v-text-field>
                </v-flex>
                <v-flex xs12 sm12 md6>
                  <v-text-field 
                    v-model="editedItem.name" 
                    label="Name"
                    prepend-icon="person" 
                  ></v-text-field>
                </v-flex>
                <v-flex xs12 sm12 md6>
                  <v-text-field 
                    v-model="editedItem.email" 
                    label="Email"
                    prepend-icon="mail" 
                  ></v-text-field>
                </v-flex>
                <!-- <v-flex xs12 sm12 md6>
                  <v-select
                    :items="roleItems"
                    v-model="editedItem.role"
                    label="Select Role"
                    prepend-icon="assignment_ind"
                    single-line
                  ></v-select> -->
                </v-flex>
                <v-flex xs12 sm12 md6>
                  <v-select
                    :items="studioItems"
                    v-model="editedItem.studio"
                    label="Select Studio"
                    prepend-icon="room" 
                    single-line
                  ></v-select>
                </v-flex>
                <v-flex xs12 sm12 md6>
                  <v-text-field 
                    v-model="editedItem.company" 
                    label="Company"
                    prepend-icon="business" 
                  ></v-text-field>
                </v-flex>
                <v-flex xs12 sm12 md6>
                  <v-text-field 
                    v-model="editedItem.position" 
                    label="Position"
                    prepend-icon="how_to_reg" 
                  ></v-text-field>
                </v-flex>
                <v-flex xs12 sm12 md6>
                  <v-text-field 
                    v-model="editedItem.facebook" 
                    label="Facebook username"
                    prepend-icon="fab fa-facebook" 
                  ></v-text-field>
                </v-flex>
                <v-flex xs12 sm12 md6>
                  <v-text-field 
                    v-model="editedItem.twitter" 
                    label="Twitter username"
                    prepend-icon="fab fa-twitter" 
                  ></v-text-field>
                </v-flex>
                <v-flex xs12 sm12 md6>
                  <v-text-field 
                    v-model="editedItem.instagram" 
                    label="Instagram username"
                    prepend-icon="fab fa-instagram" 
                  ></v-text-field>
                </v-flex>
              </v-layout>
            </v-container>
          </v-card-text>
          <v-card-actions>
            <v-spacer></v-spacer>
            <v-btn color="blue darken-1" flat @click.native="save">Save</v-btn>
          </v-card-actions>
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
  margin: -23px -23px 20px -23px;
  padding: 0px;
}
.header h2 {
  margin: 0 8px;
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
.float_atop {
  cursor: pointer;
  position: absolute;
  left: 50%;
  top: -60px;
  transform: translateX(-50%);
}
</style>

<script>
  import UploadButton from 'vuetify-upload-button'
  import axios from 'axios'
  import {uuid} from 'vue-uuid'
  export default {
    data () {
      return {
        // roleItems: ['Administrator', 'Staff', 'Member'],
        studioItems: [
          'Basement',
          'A001',
          'A002',
          'A003',
          'A004',
          'A005',
          'A006',
          'A007',
          'A101',
          'A102',
          'A103',
          'A104',
          'A105',
          'A106',
          'A107',
          'A108',
          'A109',
          'A110',
          'A111',
          'A112',
          'B001A',
          'B001B',
          'B001C',
          'B002A',
          'B002B',
          'B003',
          'B101',
          'B102',
          'B103',
          'B104',
          'B105',
          'B106',
          'B107',
          'B201',
          'B202',
          'B203',
          'B204',
          'B205',
          'B206',
          'B207',
          'B208',
          'B209',
          'B210',
          'B211',
          'B212',
          'C001',
          'C002',
          'C003',
          'C003A',
          'C004',
          'C005',
          'C006A',
          'C006B',
          'C101',
          'C102',
          'C103',
          'C104',
          'C105',
          'C106',
          'C107',
          'C108',
          'C109',
          'C110',
          'C111',
          'C112',
          'C201',
          'C202',
          'C203',
          'C204',
          'C205',
          'C206'
        ],
        editedItem: {
          username: '',
          name: '',
          email: '',
          studio: '',
          role: '',
          company: '',
          position: '',
          instagram: '',
          facebook: '',
          twitter: '',
          avatar: ''
        },
        photoIsLoaded: false,
        session: '',
        loadPhoto: function (val) {
          var reader = new FileReader()
          var d = this
          reader.onload = function (event) {
            d.$parent.$parent.editedItem.avatar = event.target.result
          }
          reader.readAsDataURL(val)
          d.$parent.$parent.photoIsLoaded = true
        }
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
        var d = this
        this.session = JSON.parse(localStorage.getItem('session'))
        axios.defaults.headers.common['Authorization'] = `bearer ${this.session.api_key}`
        axios.get(`${window.apiLink}users/${d.session.id}`).then(function (response) {
          var x = 0
          d.editedItem = {
            id: response.data.result[x].id,
            name: response.data.result[x].name,
            username: response.data.result[x].username,
            avatar: response.data.result[x].user_image,
            email: response.data.result[x].email,
            studio: response.data.result[x].studio,
            company: response.data.result[x].company,
            position: response.data.result[x].position,
            instagram: response.data.result[x].instagram,
            facebook: response.data.result[x].facebook,
            twitter: response.data.result[x].twitter,
            role: response.data.result[x].role
          }
          d.loading = false
        }).catch(function (error) {
          console.log(error)
          if (error.response !== undefined && error.response.status === 422) {
            d.error = true
            d.errorMessage = error.response.data.username
          } else {
            d.$emit('receiveAlertMessage', {
              body: error.response.statusText,
              type: 'error',
              id: uuid.v4()
            })
          }
          d.loading = false
        })
      },

      initials (f = 'f') {
        if (f !== null || f !== undefined) {
          return f.charAt(0).toUpperCase()
        } else {
          return '?'
        }
      },

      save () {
        var data = new FormData()
        var d = this
        // var O = Object
        data.append('file', document.getElementById('uploadFile').files[0])
        axios.put(`${window.apiLink}users/${d.editedItem.id}`, {
          email: d.editedItem.email,
          name: d.editedItem.name,
          username: d.editedItem.username,
          company: d.editedItem.company,
          position: d.editedItem.position,
          facebook: d.editedItem.facebook,
          twitter: d.editedItem.twitter,
          instagram: d.editedItem.instagram,
          studio: d.editedItem.studio
        }).then(function (res) {
          // O.assign(d.items[d.editedIndex], d.editedItem)
          d.$emit('receiveAlertMessage', {
            body: 'User has been successfully save.',
            type: 'success',
            id: uuid.v4()
          })
          if (d.photoIsLoaded === true) {
            axios.post(
              `${window.apiLink}users/photo/${d.editedItem.id}`,
              data
            ).then(function (res2) {
            }).catch(function (error2) {
              console.log('error: ', error2)
            })
            d.photoIsLoaded = false
          }
          // d.close()
        }).catch(function (error) {
          console.log('error: ', error)
        })
      }
    },
    components: {
      'upload-btn': UploadButton
    }
  }
</script>