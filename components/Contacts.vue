<template>
  <v-container fluid>
    <v-slide-y-transition mode="out-in">
      <v-layout column>
        <v-card class="header" flat>
          <v-card-title>
            <v-flex xs12 sm12 md6 lg8>
              <h2>Contacts Management</h2>
            </v-flex>
            <v-flex xs12 sm12 md6 lg4>
              <v-spacer></v-spacer>
              <v-text-field
                v-model="search"
                append-icon="search"
                label="Search"
                single-line
                hide-details
              ></v-text-field>
            </v-flex>
          </v-card-title>
        </v-card>
        <v-container
          fluid
          grid-list-lg
        >
          <v-layout row wrap>
            <v-flex v-if="contactItems" v-for="item in contactItems" xs12 sm6 md3 lg3>
              <v-card flat>
                <v-card-title>
                  <v-avatar size="74px" class="center">
                    <img :src="item.avatar" />
                  </v-avatar>
                  <div class="headline text-xs-center">{{ item.name }}</div>
                  <div class="position text-xs-center">{{ item.position }}</div>
                </v-card-title>
                <v-card-text>
                  <div class="company text-xs-center"><v-icon>domain</v-icon>{{ item.company }}</div>
                  <div class="studio text-xs-center"><v-icon>meeting_room</v-icon> {{ item.studio }}</div>
                </v-card-text>
                <v-divider></v-divider>
                <v-card-actions>
                  <v-tooltip bottom>
                    <v-btn slot="activator" small icon flat color="grey darken-2" target="_blank" :href="item.email"><v-icon small>mail</v-icon></v-btn>
                    <span>Send email</span>
                  </v-tooltip>
                  <v-tooltip bottom>
                    <v-btn slot="activator" small icon flat color="grey darken-2" @click="viewProfile(item)"><v-icon small>account_circle</v-icon></v-btn>
                    <span>View profile</span>
                  </v-tooltip>
                  <v-tooltip bottom>
                    <v-btn slot="activator" small icon flat color="grey darken-2" @click="deleteItem(item)"><v-icon small>delete</v-icon></v-btn>
                    <span>Remove contact</span>
                  </v-tooltip>
                </v-card-actions>
              </v-card>
            </v-flex>
            <v-flex v-else>
              <v-subheader>No contact yet.</v-subheader>
            </v-flex>
          </v-layout>
        </v-container>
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
.v-avatar.center {
  margin: 0 auto 10px auto;
}
.headline {
  margin: auto;
  min-height: 65px;
}
.position {
  width: 100%;
  font-style: italic;
  font-weight: bold;
}
</style>

<script>
  import axios from 'axios'
  import {uuid} from 'vue-uuid'
  export default {
    data () {
      return {
        search: '',
        contactItems: [],
        session: ''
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
      viewProfile (item) {
        this.$router.replace({ path: `/profile/${item.username}` })
      },

      initialize () {
        var d = this
        this.session = JSON.parse(localStorage.getItem('session'))
        axios.defaults.headers.common['Authorization'] = `bearer ${this.session.api_key}`
        axios.get(window.apiLink + 'contacts', {
          params: {
            user_id: d.session.id
          }
        }).then(function (response) {
          for (var x = 0; x < response.data.result.length; x++) {
            d.contactItems.push({
              id: response.data.result[x].id,
              name: response.data.result[x].user.name,
              username: response.data.result[x].user.username,
              avatar: response.data.result[x].user.user_image,
              position: response.data.result[x].user.position,
              company: response.data.result[x].user.company,
              studio: response.data.result[x].user.studio,
              email: response.data.result[x].user.email
            })
          }
        }).catch(function (error) {
          console.log(error)
        })
      },

      deleteItem (v) {
        var d = this
        const index = this.contactItems.indexOf(v)
        this.$store.dispatch('confirmer/ask', {
          title: 'Confirm Remove',
          body: 'Are you sure you want to remove this to your contact?'
        }).then(confirmation => {
          if (confirmation) {
            axios.delete(`${window.apiLink}contacts/${v.id}`, {
              params: {
                user_id: d.session.id
              }
            }).then(function (response) {
              d.$emit('receiveAlertMessage', {
                body: response.data.message,
                type: response.data.status,
                id: uuid.v4()
              })
              d.contactItems.splice(index, 1)
            }).catch(function (error) {
              console.log(error)
            })
          }
          // d.dialog = false
        })
      }
    }
  }
</script>
