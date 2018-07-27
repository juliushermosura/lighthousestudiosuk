<template>
  <v-container fluid>
    <!-- <v-slide-y-transition mode="out-in"> -->
      <v-layout column align-center v-if="session.role === 'Member'">
        <v-flex xs12 sm6 md6 lg6>
          <v-card flat>
            <v-card-title>
              <h2 class="headings">Recent Parcels</h2>
            </v-card-title>
            <v-card-text>
              <v-list two-line>
                <template v-for="(item, index) in parcelItems">
                  <v-subheader
                    v-if="item.header"
                    :key="item.header"
                  >
                    {{ item.header }}
                  </v-subheader>

                  <v-divider
                    v-else-if="item.divider"
                    :inset="item.inset"
                    :key="index"
                  ></v-divider>

                  <v-list-tile
                    v-else
                    :key="item.title"
                    avatar
                    @click=""
                  >
                    <v-list-tile-avatar>
                      <img :src="item.avatar">
                    </v-list-tile-avatar>

                    <v-list-tile-content>
                      <v-list-tile-title v-html="item.title"></v-list-tile-title>
                      <v-list-tile-sub-title v-html="item.subtitle"></v-list-tile-sub-title>
                    </v-list-tile-content>
                  </v-list-tile>
                </template>
              </v-list>
            </v-card-text>
          </v-card>
        </v-flex>
        <v-flex xs12 sm6 md6 lg6>
          <v-card flat>
            <v-card-title>
              Recent Messageboard
            </v-card-title>
            <v-card-text>
              <v-list two-line>
                <template v-for="(item, index) in parcelItems">
                  <v-subheader
                    v-if="item.header"
                    :key="item.header"
                  >
                    {{ item.header }}
                  </v-subheader>

                  <v-divider
                    v-else-if="item.divider"
                    :inset="item.inset"
                    :key="index"
                  ></v-divider>

                  <v-list-tile
                    v-else
                    :key="item.title"
                    avatar
                    @click=""
                  >
                    <v-list-tile-avatar>
                      <img :src="item.avatar">
                    </v-list-tile-avatar>

                    <v-list-tile-content>
                      <v-list-tile-title v-html="item.title"></v-list-tile-title>
                      <v-list-tile-sub-title v-html="item.subtitle"></v-list-tile-sub-title>
                    </v-list-tile-content>
                  </v-list-tile>
                </template>
              </v-list>
            </v-card-text>
          </v-card>
        </v-flex>
        <v-flex xs12 sm12 md6 lg6>
          <v-card flat>
            <v-card-title>
              Recent Activity
            </v-card-title>
            <v-card-text>
              <v-list two-line>
                <template v-for="(item, index) in parcelItems">
                  <v-subheader
                    v-if="item.header"
                    :key="item.header"
                  >
                    {{ item.header }}
                  </v-subheader>

                  <v-divider
                    v-else-if="item.divider"
                    :inset="item.inset"
                    :key="index"
                  ></v-divider>

                  <v-list-tile
                    v-else
                    :key="item.title"
                    avatar
                    @click=""
                  >
                    <v-list-tile-avatar>
                      <img :src="item.avatar">
                    </v-list-tile-avatar>

                    <v-list-tile-content>
                      <v-list-tile-title v-html="item.title"></v-list-tile-title>
                      <v-list-tile-sub-title v-html="item.subtitle"></v-list-tile-sub-title>
                    </v-list-tile-content>
                  </v-list-tile>
                </template>
              </v-list>
            </v-card-text>
          </v-card>
        </v-flex>
      </v-layout>
      
      <v-layout column align-center v-if="session.role === 'Administrator'">
        <v-flex xs12 sm12 md6 lg6>
          <v-card flat>
            <v-card-title>
            </v-card-title>
            <v-card-text>
            </v-card-text>
          </v-card>
        </v-flex>
        <v-flex xs12 sm12 md6 lg6>
          <v-card flat>
            <v-card-title>
            </v-card-title>
            <v-card-text>
            </v-card-text>
          </v-card>
        </v-flex>
        <v-flex xs12 sm12 md6 lg6>
          <v-card flat>
            <v-card-title>
            </v-card-title>
            <v-card-text>
            </v-card-text>
          </v-card>
        </v-flex>
        <v-flex xs12 sm12 md6 lg6>
          <v-card flat>
            <v-card-title>
            </v-card-title>
            <v-card-text>
            </v-card-text>
          </v-card>
        </v-flex>
        <v-flex xs12 sm12 md6 lg6>
          <v-card flat>
            <v-card-title>
            </v-card-title>
            <v-card-text>
            </v-card-text>
          </v-card>
        </v-flex>
        <v-flex xs12 sm12 md6 lg6>
          <v-card flat>
            <v-card-title>
            </v-card-title>
            <v-card-text>
            </v-card-text>
          </v-card>
        </v-flex>
      </v-layout>
      <v-layout column align-center v-if="session.role === 'Staff'">
        <v-card color="transparent">
          <v-flex xs12 sm6 md4 lg4>
            <v-card flat>
              <v-card-title>
                No. Parcels in Reception
              </v-card-title>
              <v-card-text>
              </v-card-text>
            </v-card>
          </v-flex>
          <v-flex xs12 sm6 md4 lg4>
            <v-card flat>
              <v-card-title>
                No. of Parcels in Storage
              </v-card-title>
              <v-card-text>
              </v-card-text>
            </v-card>
          </v-flex>
          <v-flex xs12 sm6 md4 lg4>
            <v-card flat>
              <v-card-title>
                No. of Parcels Current  Staff User Logged in past 30/90/120/365 Days
              </v-card-title>
              <v-card-text>
              </v-card-text>
            </v-card>
          </v-flex>
          <v-flex xs12 sm6 md4 lg4>
            <v-card flat>
              <v-card-title>
                No. of Parcels Current  Staff User Given Out (marked as collected) in past 30/90/120/365 days
              </v-card-title>
              <v-card-text>
              </v-card-text>
            </v-card>
          </v-flex>
          <v-flex xs12 sm12 md6 lg6>
            <v-card flat>
              <v-card-title>
              </v-card-title>
              <v-card-text>
              </v-card-text>
            </v-card>
          </v-flex>
          <v-flex xs12 sm12 md6 lg6>
            <v-card flat>
              <v-card-title>
              </v-card-title>
              <v-card-text>
              </v-card-text>
            </v-card>
          </v-flex>
        </v-card>
      </v-layout>
    <!-- </v-slide-y-transition> -->
  </v-container>
</template>

<!-- Add "scoped" attribute to limit CSS to this component only -->
<style scoped>
h2.header {
  background: #fff;
  margin: -23px -23px 20px -23px;
  padding: 20px;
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
  // import axios from 'axios'
  // import {uuid} from 'vue-uuid'
  export default {
    data () {
      return {
        session: '',
        parcelItems: [
          { header: 'Today' },
          {
            avatar: 'https://cdn.vuetifyjs.com/images/lists/1.jpg',
            title: 'Brunch this weekend?',
            subtitle: "<span class='text--primary'>Ali Connors</span> &mdash; I'll be in your neighborhood doing errands this weekend. Do you want to hang out?"
          },
          { divider: true, inset: true },
          {
            avatar: 'https://cdn.vuetifyjs.com/images/lists/2.jpg',
            title: 'Summer BBQ <span class="grey--text text--lighten-1">4</span>',
            subtitle: "<span class='text--primary'>to Alex, Scott, Jennifer</span> &mdash; Wish I could come, but I'm out of town this weekend."
          },
          { divider: true, inset: true },
          {
            avatar: 'https://cdn.vuetifyjs.com/images/lists/3.jpg',
            title: 'Oui oui',
            subtitle: "<span class='text--primary'>Sandra Adams</span> &mdash; Do you have Paris recommendations? Have you ever been?"
          }
        ]
      }
    },
    computed: {
    },
    watch: {
    },
    created () {
      this.session = JSON.parse(localStorage.getItem('session'))
      console.log(this.session)
    },
    methods: {
    }
  }
</script>
