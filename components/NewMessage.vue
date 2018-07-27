<template>
  <v-container fluid>
    <v-slide-y-transition mode="out-in">
      <v-layout column>
        <v-card class="header" flat>
          <v-card-title>
            <v-flex xs12 sm12 md6 lg8>
              <h2>New Topic</h2>
              <v-breadcrumbs>
                <v-icon slot="divider">chevron_right</v-icon>
                <v-breadcrumbs-item to="/messageboard">Message Board</v-breadcrumbs-item>
                <v-breadcrumbs-item disabled>New Topic</v-breadcrumbs-item>
              </v-breadcrumbs>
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
        <v-card flat>
          <v-toolbar
            color="primary"
            dark
          >
            <v-tooltip bottom>
              <v-btn 
                icon
                slot="activator"
                @click="dialog = true"
              >
                <v-icon>person_add</v-icon>
              </v-btn>
              <span>Invite people to join</span>
            </v-tooltip>
            <span class="pr-2">Invite</span>
            <v-avatar v-if="invited.length > 0" v-for="(item, index) in invited">
              <img
                :src="item.avatar"
                :alt="item.title"
              >
            </v-avatar>

            <v-spacer></v-spacer>
            <span v-if="!is_private">Public</span>
            <span v-if="is_private">Private</span>
            <v-tooltip bottom>
              <v-btn 
                slot="activator"
                @click="is_private = !is_private"
                icon
              >
                <v-icon v-if="!is_private">visibility</v-icon>
                <v-icon v-if="is_private">visibility_off</v-icon>
              </v-btn>
              <span v-if="!is_private">Make this post private</span>
              <span v-if="is_private">Make this post public</span>
            </v-tooltip>
             <v-tooltip bottom>
              <v-menu 
                offset-y
                slot="activator"
              >
                <v-btn 
                  slot="activator"
                  icon
                >
                  <v-icon>settings_input_component</v-icon>
                </v-btn>
                <v-list>
                  <v-list-tile
                    v-for="(item, index) in configItems"
                    :key="index"
                    @click=""
                  >
                    <v-list-tile-title>{{ item.title }}</v-list-tile-title>
                  </v-list-tile>
                </v-list>
              </v-menu>
              <span>Settings</span>
            </v-tooltip>
          </v-toolbar>
          <v-card-title>
            <v-flex xs12 sm12 md8 lg8>
              <v-text-field
                label="Title"
                v-model="title"
                value="Test 123 321"
              ></v-text-field>
            </v-flex>
            <v-flex xs12 sm12 md4 lg4>
              <v-select
                :items="items"
                label="Category"
                v-model="category"
                value="General Discussion"
              ></v-select>
            </v-flex>
            <v-flex xs12 sm12 md12 lg12>
              <v-textarea
                name="input-7-1"
                v-model="description"
                label="Description"
                value="The Woodman set to work at once, and so sharp was his axe that the tree was soon chopped nearly through."
              ></v-textarea>
            </v-flex>
          </v-card-title>
          <v-card-actions>
            <v-flex xs12 sm12 md6 lg6>
              <v-btn dark color="green" block @click="save">Post</v-btn>
            </v-flex>
          </v-card-actions>
        </v-card>
        <v-dialog
          v-model="dialog"
          max-width="600px"
        >
          <v-card>
            <v-card-title>
              <v-flex xs12 sm12 md6 lg4>
                <h2>Contact</h2>
              </v-flex>
              <v-flex xs12 sm12 md6 lg8>
                <v-spacer></v-spacer>
                <v-text-field
                  v-model="contactSearch"
                  append-icon="search"
                  label="Search"
                  single-line
                  hide-details
                ></v-text-field>
              </v-flex>
            </v-card-title>
            <v-card-text>
              <v-list two-line>
                <template v-for="(item, index) in contactItems">
                  <v-list-tile
                    :key="item.title"
                    avatar
                    @click="toggle(item)"
                  >
                    <v-list-tile-avatar>
                      <img :src="item.avatar">
                    </v-list-tile-avatar>
                    <v-list-tile-content>
                      <v-list-tile-title v-html="item.title"></v-list-tile-title>
                      <v-list-tile-sub-title v-html="item.subtitle"></v-list-tile-sub-title>
                    </v-list-tile-content>
                    <v-list-tile-action>
                    <v-icon
                      v-if="selected.indexOf(index) < 0"
                      color="grey lighten-1"
                    >
                      star_border
                    </v-icon>
                    <v-icon
                      v-else
                      color="yellow darken-2"
                    >
                      star
                    </v-icon>
                  </v-list-tile-action>
                  </v-list-tile>
                  <v-divider
                    inset
                  ></v-divider>
                </template>
              </v-list>

            </v-card-text>
            <v-card-actions>
              <v-spacer></v-spacer>
              <v-btn 
                color="blue darken-1" 
                flat
                @click="dialog = false"
              >
                Cancel
              </v-btn>
              <v-btn 
                color="blue darken-1" 
                flat
                @click="insert"
              >
                Insert
              </v-btn>
            </v-card-actions>
          </v-card>
        </v-dialog>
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
        session: '',
        selected: [],
        configItems: [
          {
            title: 'Notifications'
          },
          {
            title: 'Blocked Users'
          }
        ],
        dialog: false,
        search: '',
        contactSearch: '',
        items: ['General Discussion', 'Introductions', 'Announcements', 'Staff Discussion', 'Other'],
        title: '',
        category: '',
        description: '',
        is_private: false,
        invites: [],
        allow_comments: true,
        is_locked: false,
        invited: [],
        contactItems: []
      }
    },
    computed: {
    },
    watch: {
      dialog (val) {
        var d = this
        if (val === true) {
          // @TODO: load contact data
          axios.get(`${window.apiLink}contacts`, {
            params: {
              id: d.session.id
            }
          }).then(function (response) {
            // @TODO: parse contacts list
          }).catch(function (error) {
            // @TODO: handle it
            console.log(error)
          })
        } else {
          this.contactItems = [
            {
              id: 1,
              avatar: 'https://cdn.vuetifyjs.com/images/lists/1.jpg',
              title: 'Ali Connors',
              subtitle: "<span class='text--primary'>Acme Corp</span> &mdash; ali@acme.com"
            },
            {
              id: 2,
              avatar: 'https://cdn.vuetifyjs.com/images/lists/2.jpg',
              title: 'Scott Pilgrim',
              subtitle: "<span class='text--primary'>Umbrella Corp</span> &mdash; scott@umbrella.com"
            },
            {
              id: 3,
              avatar: 'https://cdn.vuetifyjs.com/images/lists/3.jpg',
              title: 'Sandra Adams',
              subtitle: "<span class='text--primary'>Apple Seed</span> &mdash; sandra@appleseed.com"
            }
          ]
        }
      }
    },
    created () {
      this.initialize()
    },
    methods: {
      initialize () {
        // var d = this
        this.session = JSON.parse(localStorage.getItem('session'))
        axios.defaults.headers.common['Authorization'] = `bearer ${this.session.api_key}`
      },
      insert () {
        this.dialog = false
        this.invited = this.invites
        // console.log(this.invited)
      },
      save () {
        var d = this
        axios.post(window.apiLink + 'topics', {
          title: d.title,
          description: d.description,
          category: d.category,
          invited: JSON.stringify(d.invited),
          is_private: d.is_private,
          user_id: d.session.id
        }).then(function (response) {
          d.$emit('receiveAlertMessage', {
            body: 'Your post was successful.',
            type: 'success',
            id: uuid.v4()
          })
          d.$router.replace({ name: 'MessageBoard' })
        }).catch(function (error) {
          console.log(error)
        })
      },
      toggle (item) {
        // console.log('item: ', item)
        const index = this.contactItems.indexOf(item)
        const i = this.selected.indexOf(index)
        if (i > -1) {
          this.selected.splice(i, 1)
          for (var x = 0; x < this.invites.length; x++) {
            if (this.invites[x].id === item.id) {
              this.invites.splice(x, 1)
            }
          }
        } else {
          this.selected.push(index)
          this.invites.push(item)
          // console.log(this.invited)
        }
      }
    }
  }
</script>
