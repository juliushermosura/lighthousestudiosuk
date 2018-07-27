<template>
  <v-container fluid>
    <v-slide-y-transition mode="out-in">
      <v-layout column>
        <v-card class="header" flat>
          <v-card-title>
            <v-flex xs12 sm12 md6 lg8>
              <h2>{{ category }}</h2>
              <v-breadcrumbs>
                <v-icon slot="divider">chevron_right</v-icon>
                <v-breadcrumbs-item to="/messageboard">Message Board</v-breadcrumbs-item>
                <v-breadcrumbs-item disabled>{{ category }}</v-breadcrumbs-item>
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
        <v-card flat class="mb-2 conversations-head">
          <v-card-title>
            <h2>{{ title }}</h2>
          </v-card-title>
          <v-card-text v-show="conHead">
            <v-list two-line>
              <v-list-tile avatar>
                <v-list-tile-content style="flex: none; overflow: unset; display: block;">
                  <v-menu open-on-hover right offset-x>
                    <v-list-tile-avatar slot="activator" size=60 :color="getColor(op.role)">
                      <img :src="op.avatar">
                    </v-list-tile-avatar>
                    <v-list v-if="op.id !== session.id">
                      <v-list-tile @click="addContact(op)">
                        <v-list-tile-title>Add to contact</v-list-tile-title>
                      </v-list-tile>
                      <v-list-tile @click="viewProfile(op)">
                        <v-list-tile-title>View profile</v-list-tile-title>
                      </v-list-tile>
                    </v-list>
                  </v-menu>
                  <v-list-tile-sub-title class="mt-2" style="">{{ op.name }}</v-list-tile-sub-title>
                </v-list-tile-content>
                <v-list-tile-content class="ml-5" style="">
                  <v-list-tile-title v-html="description" style=""></v-list-tile-title>
                </v-list-tile-content>
              </v-list-tile>
            </v-list>
          </v-card-text>
        </v-card>

        <v-card flat class="mb-2 conversations">
          <v-card-text>
            <v-list two-line v-if="items.length > 0" style="height: auto;">
              <template v-for="(itm, idx) in items">
                <v-list-tile>
                  <v-list-tile-content style="height: auto; overflow: initial; display: block; max-width: 40px; min-height: 100px;">
                    <v-menu open-on-hover right offset-x>
                      <v-list-tile-avatar slot="activator" size="60" :color="getColor(itm.role)">
                        <img v-if="itm.avatar" :src="itm.avatar">
                        <span class="white--text headline" v-else>{{ initials(itm.name) }}</span>
                      </v-list-tile-avatar>
                      <v-list v-if="itm.id !== session.id">
                        <v-list-tile @click="addContact(itm)">
                          <v-list-tile-title>Add to contact</v-list-tile-title>
                        </v-list-tile>
                        <v-list-tile @click="viewProfile(itm)">
                          <v-list-tile-title>View profile</v-list-tile-title>
                        </v-list-tile>
                      </v-list>
                    </v-menu>
                    <v-list-tile-sub-title class="mt-2" style="white-space: nowrap">{{ itm.name }}</v-list-tile-sub-title>
                  </v-list-tile-content>
                  <v-list-tile-content class="ml-5" style="overflow: initial;">
                    <v-list-tile-title v-html="itm.description" style="height: auto; white-space: normal; margin-top: 20px; margin-bottom: 20px"></v-list-tile-title>
                    <!-- <v-list-tile-sub-title v-html="itm.subtitle"></v-list-tile-sub-title> -->
                  </v-list-tile-content>
                </v-list-tile>
                <v-divider></v-divider>
              </template>
              <div class="pagination text-xs-center pt-2">
                <v-pagination @input="switchPage" @next="switchPage" v-model="pagination.page" :length="pages"></v-pagination>
              </div>
            </v-list>
            <v-list v-else>
              <v-subheader>Nothing yet. Be the first to post.</v-subheader>
            </v-list>
          </v-card-text>
        </v-card>

        <v-card flat>
          <v-card-text class="pb-0">
            <markdown-editor v-model="content" ref="markdownEditor"></markdown-editor>
          </v-card-text>
          <v-card-actions>
            <v-spacer></v-spacer>
            <v-flex xs4>
              <v-btn block color="primary" @click="post">Post</v-btn>
            </v-flex>
          </v-card-actions>
        </v-card>
      </v-layout>
    </v-slide-y-transition>
  </v-container>  
</template>

<!-- Add "scoped" attribute to limit CSS to this component only -->
<style>
  .conversations .v-list__tile {
    min-height: 72px;
    height: auto !important;
  }
</style>
<style scoped>
  @import '~simplemde/dist/simplemde.min.css';
  .v-avatar {
    margin: auto;
  }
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
  import markdownEditor from 'vue-simplemde/src/markdown-editor'
  import axios from 'axios'
  import {uuid} from 'vue-uuid'
  export default {
    data () {
      return {
        conHead: true,
        pagination: {},
        pages: 1,
        // currentPage: 1,
        content: '',
        search: '',
        title: '',
        category: '',
        session: '',
        description: '',
        items: [],
        params: [],
        op: {
          avatar: '',
          name: '',
          role: ''
        }
      }
    },
    computed: {
      simplemde () {
        return this.$refs.markdownEditor.simplemde
      }
    },
    watch: {
      'pagination.totalItems' (v) {
        // console.log('av: ', v)
        if (v == null) {
          this.pages = 1
        } else {
          this.pages = Math.ceil(v / 10)
        }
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
          contact_id: item.id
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

      switchPage (page) {
        // console.log('page: ', page)
        if (page === 1) {
          this.conHead = true
        } else {
          this.conHead = false
        }
        this.loadComments(page)
      },

      initials (f = 'f') {
        if (f !== null || f !== undefined) {
          return f.charAt(0).toUpperCase()
        } else {
          return '?'
        }
      },

      post () {
        var d = this
        axios.post(`${window.apiLink}comments`, {
          user_id: d.session.id,
          message: d.content,
          topic_id: d.params[0]
        }).then(function (response) {
          d.items.push({
            name: d.session.name,
            username: d.session.username,
            avatar: d.session.user_image,
            role: d.session.role,
            description: d.simplemde.markdown(d.content)
          })
          var updateTotalItems = d.pagination.totalItems++
          d.pagination = {
            totalItems: updateTotalItems
          }
          d.content = ''
        }).catch(function (error) {
          console.log(error)
        })
      },

      initialize () {
        var d = this
        this.session = JSON.parse(localStorage.getItem('session'))
        // console.log(this.session)
        axios.defaults.headers.common['Authorization'] = `bearer ${this.session.api_key}`
        this.params = this.$route.params
        axios.get(`${window.apiLink}topics/${d.params[0]}/${d.params[1]}`).then(function (response) {
          d.op.role = response.data.result[0].user.role
          d.op.name = response.data.result[0].user.name
          d.op.username = response.data.result[0].user.username
          d.op.avatar = response.data.result[0].user.user_image
          d.op.id = response.data.result[0].user.id
          d.title = response.data.result[0].title
          d.category = response.data.result[0].category
          d.description = response.data.result[0].description
          d.loadComments(1)
        }).catch(function (error) {
          console.log(error)
        })
      },

      loadComments (page) {
        var d = this
        axios.get(`${window.apiLink}comments/${d.params[0]}`, {
          params: {
            page: page
          }
        }).then(function (response) {
          d.items = []
          for (var x = 0; x < response.data.result.length; x++) {
            d.items.push({
              id: response.data.result[x].user.id,
              name: response.data.result[x].user.name,
              username: response.data.result[x].user.username,
              avatar: response.data.result[x].user.user_image,
              role: response.data.result[x].user.role,
              description: d.simplemde.markdown(response.data.result[x].message)
            })
          }
          if (d.pages === 1) {
            d.pagination = {
              totalItems: response.data.total
            }
            // console.log(d.pagination)
          }
          // d.pages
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
      }
    },
    components: {
      markdownEditor
    }
  }
</script>
