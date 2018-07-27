<template>
  <v-container fluid>
    <v-slide-y-transition mode="out-in">
      <v-layout column>
        <v-card class="header" flat>
          <v-card-title>
            <h2>Profile</h2>
          </v-card-title>
        </v-card>
        <v-card flat color="transparent">
          <v-card-title>
            <v-flex xs12 sm6 md2 lg2>
              <v-avatar
                slot="activator"
                size="120"
                style="background: #fff;"
                light
                :color="getColor(role)"
              >
                <img
                  style="border: 5px solid #fff"
                  v-if="avatar"
                  :src="avatar"
                  alt=""
                >
                <span class="white--text" style="font-size: 84px" v-else-if="name">{{ initials(name) }}</span>
              </v-avatar>
            </v-flex>
            <v-flex xs12 sm6 md2 lg2>
              <h2 class="heading">{{ name }}</h2>
              <div v-show="company && position"><strong>{{ position }} of {{ company }}</strong></div>
              <div><v-icon>meeting_room</v-icon>{{ studio }}</div>
            </v-flex>
            <v-flex xs12 sm12 md86 lg6>
              <div class="pl-5" v-show="facebook"><i class="fab fa-facebook"></i> <a target="_blank" :href="`https://fb.me/${facebook}`">{{ facebook }}</a></div>
              <div class="pl-5" v-show="twitter"><i class="fab fa-twitter"></i> <a target="_blank" :href="`https://t.co/${twitter}`">{{ twitter }}</a></div>
              <div class="pl-5" v-show="instagram"><i class="fab fa-instagram"></i> <a target="_blank" :href="`https://instagram.com/${instagram}`">{{ instagram }}</a></div>
            </v-flex>
            <v-flex xs12 sm12 md2 lg2>
              <v-btn class="primary" @click="addContact" v-show="session.id != id">Add to contact</v-btn>
              <v-btn class="primary" to="/editprofile" v-show="session.id === id">Edit Profile</v-btn>
            </v-flex>
          </v-card-title>
        </v-card>
        <v-card flat>
          <v-card-text>
            <v-list two-line v-if="items.length > 0">
              <template v-for="(itm, idx) in items">
                <v-subheader v-if="itm.header" :key="itm.header">{{ itm.header }}</v-subheader>
                <v-divider v-else-if="itm.divider" :inset="itm.inset" :key="idx"></v-divider>
                <v-list-tile :to="itm.slug" v-else :key="itm.title" avatar @click="">
                  <v-list-tile-avatar slot="activator" :color="getColor(itm.role)">
                    <img :src="itm.avatar">
                  </v-list-tile-avatar>
                  <v-list-tile-content>
                    <v-list-tile-title v-html="itm.title"></v-list-tile-title>
                    <v-list-tile-sub-title v-html="itm.subtitle"></v-list-tile-sub-title>
                  </v-list-tile-content>
                  <v-list-tile-action>
                    <v-list-tile-title class="text-lg-center text-md-center text-sm-center text-xs-center" v-html="itm.repliesCount"></v-list-tile-title>
                    <v-list-tile-sub-title class="text-lg-center text-md-center text-sm-center text-xs-center">replies</v-list-tile-sub-title>
                  </v-list-tile-action>
                  <v-list-tile-action>
                    <v-list-tile-title class="text-lg-center text-md-center text-sm-center text-xs-center" v-html="itm.viewsCount"></v-list-tile-title>
                    <v-list-tile-sub-title class="text-lg-center text-md-center text-sm-center text-xs-center">views</v-list-tile-sub-title>
                  </v-list-tile-action> 
                </v-list-tile>
              </template>
            </v-list>
          </v-card-text>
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
</style>

<script>
  import axios from 'axios'
  import {uuid} from 'vue-uuid'
  export default {
    data () {
      return {
        name: '',
        avatar: '',
        role: '',
        id: '',
        instagram: '',
        facebook: '',
        twitter: '',
        email: '',
        company: '',
        position: '',
        studio: '',
        username: '',
        params: [],
        session: '',
        items: []
      }
    },
    computed: {
    },
    watch: {
      '$route.params' () {
        this.initialize()
      }
    },
    created () {
      this.initialize()
    },
    methods: {
      addContact (item) {
        var d = this
        axios.post(`${window.apiLink}contacts`, {
          user_id: d.session.id,
          contact_id: d.id
        }).then(function (response) {
          d.$emit('receiveAlertMessage', {
            body: response.data.message,
            type: response.data.status,
            id: uuid.v4()
          })
        }).catch(function (error) {
          console.log(error)
        })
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
        d.items = []
        this.session = JSON.parse(localStorage.getItem('session'))
        // console.log(this.session)
        axios.defaults.headers.common['Authorization'] = `bearer ${this.session.api_key}`
        d.params = d.$route.params
        axios.get(`${window.apiLink}profile/`, {
          params: {
            username: d.params[0]
          }
        }).then(function (response) {
          d.name = response.data.results[0].name
          d.avatar = response.data.results[0].user_image
          d.role = response.data.results[0].role
          d.studio = response.data.results[0].studio
          d.company = response.data.results[0].company
          d.position = response.data.results[0].position
          d.id = response.data.results[0].id
          d.email = response.data.results[0].email
          d.facebook = response.data.results[0].facebook
          d.instagram = response.data.results[0].instagram
          d.twitter = response.data.results[0].twitter
          d.loadTopics(response.data.results[0].id)
        }).catch(function (error) {
          console.log(error)
        })
      },

      loadTopics (id) {
        var d = this
        axios.get(`${window.apiLink}mytopics/${id}`).then(function (response) {
          d.items.push({
            role: response.data.result[0].user.role,
            name: response.data.result[0].user.name,
            username: response.data.result[0].user.username,
            avatar: response.data.result[0].user.user_image,
            user_id: response.data.result[0].user.id,
            title: response.data.result[0].title,
            category: response.data.result[0].category,
            description: response.data.result[0].description
          })
        }).catch(function (error) {
          console.log(error)
        })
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