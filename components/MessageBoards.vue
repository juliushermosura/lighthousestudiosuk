<template>
  <v-container fluid>
    <v-slide-y-transition mode="out-in">
      <v-layout column>
        <v-card class="header" flat>
          <v-card-title>
            <v-flex xs12 sm12 md6 lg8>
              <h2>Message Board</h2>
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
        <v-tabs
          slot="extension"
          v-model="currentItem"
          color="transparent"
          fixed-tabs
          slider-color="red"
          show-arrows
        >
          <v-tab
            v-for="item in items"
            :href="'#tab-' + item"
            :key="item"
            @click="loadTabContent(item)"
          >
            {{ item }}
          </v-tab>

          <v-menu
            v-if="more.length"
            bottom
            class="v-tabs__div"
            left
          >
            <a slot="activator" class="v-tabs__item">
              By Category
              <v-icon>arrow_drop_down</v-icon>
            </a>

            <v-list class="grey lighten-3">
              <v-list-tile
                v-for="item in more"
                :key="item"
                @click="addItem(item)"
              >
                {{ item }}
              </v-list-tile>
            </v-list>
          </v-menu>
          <v-spacer></v-spacer>
          <v-btn to="/new/topic" round block color="red" dark>+ New Topic</v-btn>
        </v-tabs>
        <v-tabs-items v-model="currentItem">
          <v-tab-item
            v-for="item in items.concat(more)"
            :id="'tab-' + item"
            :key="item"
          >
            <v-card v-if="item === 'All'" flat>
              <v-card-title>
                <h2>General subjects</h2>
              </v-card-title>
              <v-card-text>
                <v-list two-line>
                  <v-list-tile avatar @click="gotoBoard('General Discussion')">
                    <v-list-tile-content>
                      <v-list-tile-title><h3>General Discussion</h3></v-list-tile-title>
                      <v-list-tile-sub-title>Talk about sports, entertainment, music, movies, your favorite color, talk about enything.</v-list-tile-sub-title>
                    </v-list-tile-content>
                    <v-list-tile-action>
                      <v-list-tile-title class="text-lg-center text-md-center text-sm-center text-xs-center">11</v-list-tile-title>
                      <v-list-tile-sub-title class="text-lg-center text-md-center text-sm-center text-xs-center">topics</v-list-tile-sub-title>
                    </v-list-tile-action>
                    <v-list-tile-action>
                      <v-list-tile-title class="text-lg-center text-md-center text-sm-center text-xs-center">22</v-list-tile-title>
                      <v-list-tile-sub-title class="text-lg-center text-md-center text-sm-center text-xs-center">views</v-list-tile-sub-title>
                    </v-list-tile-action> 
                  </v-list-tile>
                  <v-divider></v-divider>
                </v-list>

                <v-list two-line>
                  <v-list-tile two-line avatar @click="gotoBoard('Introductions')">
                    <v-list-tile-content>
                      <v-list-tile-title><h3>Introductions</h3></v-list-tile-title>
                      <v-list-tile-sub-title>New to the community? Please stop by, say hi and tell us a bit about yourself.</v-list-tile-sub-title>
                    </v-list-tile-content>
                    <v-list-tile-action>
                      <v-list-tile-title class="text-lg-center text-md-center text-sm-center text-xs-center">11</v-list-tile-title>
                      <v-list-tile-sub-title class="text-lg-center text-md-center text-sm-center text-xs-center">topics</v-list-tile-sub-title>
                    </v-list-tile-action>
                    <v-list-tile-action>
                      <v-list-tile-title class="text-lg-center text-md-center text-sm-center text-xs-center">22</v-list-tile-title>
                      <v-list-tile-sub-title class="text-lg-center text-md-center text-sm-center text-xs-center">views</v-list-tile-sub-title>
                    </v-list-tile-action> 
                  </v-list-tile>
                  <v-divider></v-divider>
                </v-list>

                <v-list two-line>
                  <v-list-tile two-line avatar @click="gotoBoard('Announcements')">
                    <v-list-tile-content>
                      <v-list-tile-title><h3>Announcements</h3></v-list-tile-title>
                      <v-list-tile-sub-title>This forum features announcements from the community staff. If there is a new post in this forum, please check it out.</v-list-tile-sub-title>
                    </v-list-tile-content>
                    <v-list-tile-action>
                      <v-list-tile-title class="text-lg-center text-md-center text-sm-center text-xs-center">11</v-list-tile-title>
                      <v-list-tile-sub-title class="text-lg-center text-md-center text-sm-center text-xs-center">topics</v-list-tile-sub-title>
                    </v-list-tile-action>
                    <v-list-tile-action>
                      <v-list-tile-title class="text-lg-center text-md-center text-sm-center text-xs-center">22</v-list-tile-title>
                      <v-list-tile-sub-title class="text-lg-center text-md-center text-sm-center text-xs-center">views</v-list-tile-sub-title>
                    </v-list-tile-action> 
                  </v-list-tile>
                  <v-divider></v-divider>
                </v-list>

                <v-list two-line>
                  <v-list-tile two-line avatar @click="gotoBoard('Staff Discussion')">
                    <v-list-tile-content>
                      <v-list-tile-title><h3>Staff Discussion</h3></v-list-tile-title>
                      <v-list-tile-sub-title>This forum is for private, staff member only discussions, usually pertaining to the community itself.</v-list-tile-sub-title>
                    </v-list-tile-content>
                    <v-list-tile-action>
                      <v-list-tile-title class="text-lg-center text-md-center text-sm-center text-xs-center">11</v-list-tile-title>
                      <v-list-tile-sub-title class="text-lg-center text-md-center text-sm-center text-xs-center">topics</v-list-tile-sub-title>
                    </v-list-tile-action>
                    <v-list-tile-action>
                      <v-list-tile-title class="text-lg-center text-md-center text-sm-center text-xs-center">22</v-list-tile-title>
                      <v-list-tile-sub-title class="text-lg-center text-md-center text-sm-center text-xs-center">views</v-list-tile-sub-title>
                    </v-list-tile-action> 
                  </v-list-tile>
                </v-list>
              </v-card-text>
              <v-card-title>
                <h2>Other subjects</h2>
              </v-card-title>
            </v-card>
            <v-card v-else flat>
              <v-card-title>
                <h2>{{ item }}</h2>
              </v-card-title>
              <v-card-text>
                <v-list two-line v-if="activeTabItem.length > 0">
                  <template v-for="(itm, idx) in activeTabItem">
                    <v-subheader v-if="itm.header" :key="itm.header">{{ itm.header }}</v-subheader>
                    <v-divider v-else-if="itm.divider" :inset="itm.inset" :key="idx"></v-divider>
                    <v-list-tile :to="itm.slug" v-else :key="itm.title" avatar @click="">
                      <v-menu open-on-hover right offset-x>
                        <v-list-tile-avatar slot="activator" :color="getColor(itm.role)">
                          <img :src="itm.avatar">
                        </v-list-tile-avatar>
                        <v-list v-if="itm.user_id !== session.id">
                          <v-list-tile @click="addContact(itm)">
                            <v-list-tile-title>Add to contact</v-list-tile-title>
                          </v-list-tile>
                          <v-list-tile @click="viewProfile(itm)">
                            <v-list-tile-title>View profile</v-list-tile-title>
                          </v-list-tile>
                        </v-list>
                      </v-menu>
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
          </v-tab-item>
        </v-tabs-items>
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
  padding: 0px 16px;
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
.v-menu__activator a.v-tabs__item {
  color: rgba(0,0,0,0.87);
}
</style>

<script>
  import axios from 'axios'
  import {uuid} from 'vue-uuid'
  export default {
    data () {
      return {
        session: '',
        activeTabItem: [],
        search: '',
        currentItem: 'tab-All',
        items: [
          'All', 'Recent', 'Popular'
        ],
        more: [
          'General Discussion', 'Introductions', 'Announcements', 'Staff Discussion', 'Other'
        ]
      }
    },
    computed: {
    },
    watch: {
    },
    created () {
      this.loadTabContent('All')
      this.session = JSON.parse(localStorage.getItem('session'))
      axios.defaults.headers.common['Authorization'] = `bearer ${this.session.api_key}`
    },
    methods: {
      addContact (item) {
        var d = this
        axios.post(`${window.apiLink}contacts`, {
          user_id: d.session.id,
          contact_id: item.user_id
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

      viewProfile (item) {
        this.$router.replace({ path: `/profile/${item.username}` })
      },

      gotoBoard (val) {
        // var d = this
        this.addItem(val)
        this.currentItem = `tab-${val}`
        this.loadTabContent(val)
      },

      loadTabContent (val) {
        var d = this
        if (val !== 'All') {
          axios.get(`${window.apiLink}category/${val}`).then(function (response) {
            var items = []
            for (var x = 0; x < response.data.result.length; x++) {
              items.push({
                id: response.data.result[x].id,
                slug: `/topics/${response.data.result[x].id}/${response.data.result[x].slug}`,
                user_id: response.data.result[x].user.id,
                username: response.data.result[x].user.username,
                avatar: response.data.result[x].user.user_image,
                role: response.data.result[x].user.role,
                title: response.data.result[x].title,
                subtitle: response.data.result[x].description,
                viewsCount: response.data.result[x].viewsCount,
                repliesCount: response.data.result[x].repliesCount
              })
            }
            // console.log(items)
            d.activeTabItem = items
          }).catch(function (error) {
            console.log(error)
          })
        }
      },

      getColor (v) {
        if (v === '') {
          return 'lightgray'
        } else {
          return window.avatarColor[v]
        }
      },

      addItem (item) {
        const removed = this.items.splice(0, 1)
        this.items.push(
          ...this.more.splice(this.more.indexOf(item), 1)
        )
        this.more.push(...removed)
        this.$nextTick(() => { this.currentItem = 'tab-' + item })
        this.loadTabContent(item)
      }
    }
  }
</script>
