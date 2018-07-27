<template>
  <v-container fluid>
    <v-slide-y-transition mode="out-in">
      <v-layout column>
        <v-card class="header" flat>
          <v-card-title>
          <!-- <v-flex xs12 sm6 md6> -->
            <h2 v-if="session.role == 'Staff' || session.role == 'Administrator'">List of Tenants</h2>
            <h2 v-else>Parcel Logs</h2>
            <!-- <v-spacer></v-spacer> -->
          </v-card-title>
        </v-card>
        <div v-if="session.role == 'Staff' || session.role == 'Administrator'">
          <v-tabs
            v-model="active"
            color="transparent"
            slider-color="red"
            grow
          >
            <v-tab
              key="parcel"
              ripple
            >
              Add Parcel &nbsp;&nbsp;&nbsp; <v-icon>move_to_inbox</v-icon>
            </v-tab>
            <v-tab-item
              key="parcel"
            >
              <v-card flat>
                <v-card-title>
                  <v-spacer></v-spacer>
                  <v-text-field
                    v-model="search1"
                    append-icon="search"
                    label="Search"
                    single-line
                    hide-details
                  ></v-text-field>
                </v-card-title>
                <v-data-table
                  :headers="headers1"
                  :items="items"
                  :loading="loading"
                  :search="search1"
                >
                  <v-progress-linear slot="progress" color="blue" indeterminate></v-progress-linear>
                  <template slot="items" slot-scope="props">
                    <td class="text-xs-right">{{ props.item.studio }}</td>
                    <td>
                      <v-chip>
                        <v-avatar
                          size="36px"
                          :color="getColor(props.item.role)"
                        >
                          <img
                            v-if="props.item.avatar"
                            :src="props.item.avatar"
                            alt=""
                          >
                          <span class="white--text headline" v-else>{{ initials(props.item.name) }}</span>
                        </v-avatar>
                    <!-- </td>
                    <td> -->
                        {{ props.item.name }}
                      </v-chip>
                    </td>
                    <td class="text-xs-right">{{ props.item.email }}</td>
                    <td class="justify-center px-0">
                      <v-btn small icon :disabled="props.item.parcelCount > 0" @click="props.item.parcel <= 0 ? props.item.parcel = 0 : props.item.parcel -= 1"><v-icon>remove</v-icon></v-btn>
                      {{ props.item.parcelCount }}
                      <span class="headline"> {{ props.item.parcel }} </span>
                      <v-btn small icon @click="props.item.parcel += 1"><v-icon>add</v-icon></v-btn>
                      <v-btn 
                        :disabled="props.item.parcel == props.item.oldParcelCount"
                        class="mx-0" 
                        color="success" 
                        @click="submitUpdate(props.item)"
                      >Submit</v-btn>
                    </td>
                    <td class="justify-center px-0">
                      <v-btn class="mx-0" color="info" @click="moreInfo(props.item, 1)">More Info</v-btn>
                    </td>
                  </template>
                  <v-alert slot="no-results" :value="true" color="error" icon="warning">
                    Your search for "{{ search1 }}" found no results.
                  </v-alert>
                </v-data-table>
              </v-card>
            </v-tab-item>
            <v-tab
              key="collection"
              ripple
            >
              Collection &nbsp;&nbsp;&nbsp; <v-icon>inbox</v-icon>
            </v-tab>
            <v-tab-item
              key="collection"
            >
              <v-card flat>
                <v-card-title>
                  <v-spacer></v-spacer>
                  <v-text-field
                    v-model="search2"
                    append-icon="search"
                    label="Search"
                    single-line
                    hide-details
                  ></v-text-field>
                </v-card-title>
                <v-data-table
                  :headers="headers2"
                  :items="items"
                  :loading="loading"
                  :search="search2"
                >
                  <v-progress-linear slot="progress" color="blue" indeterminate></v-progress-linear>
                  <template slot="items" slot-scope="props">
                    <td class="text-xs-right">{{ props.item.studio }}</td>
                    <td>
                      <v-chip>
                        <v-avatar
                          size="36px"
                          :color="getColor(props.item.role)"
                        >
                          <img
                            v-if="props.item.avatar"
                            :src="props.item.avatar"
                            alt=""
                          >
                          <span class="white--text headline" v-else>{{ initials(props.item.name) }}</span>
                        </v-avatar>
                    <!-- </td>
                    <td> -->
                        {{ props.item.name }}
                      </v-chip>
                    </td>
                    <td class="text-xs-right">{{ props.item.email }}</td>
                    <td class="justify-center px-0">
                      <v-btn
                        :disabled="props.item.parcel == 0 || props.item.oldParcelCount != props.item.parcel"
                        class="mx-0"
                        color="success"
                        @click="markCollected(props.item)"
                      >Mark as collected</v-btn>
                        <v-badge color="red">
                          <span v-if="props.item.oldParcelCount > 1" slot="badge">{{ props.item.oldParcelCount }}</span>
                        </v-badge>
                    </td>
                    <td class="justify-center px-0">
                      <v-btn class="mx-0" color="info" @click="moreInfo(props.item, 2)">More Info</v-btn>
                    </td>
                  </template>
                  <v-alert slot="no-results" :value="true" color="error" icon="warning">
                    Your search for "{{ search2 }}" found no results.
                  </v-alert>
                </v-data-table>
              </v-card>
            </v-tab-item>
          </v-tabs>
          <v-dialog 
            v-model="dialog" 
            max-width="700px"
            content-class="overflow_visible"
            scrollable
          >
            <v-card>
              <v-card-title>
                <v-menu
                  v-model="showMenu"
                  absolute
                  offset-y
                  style="max-width: 600px"
                  class="float_atop clickable"
                >
                  <v-avatar
                    slot="activator"
                    :color="getColor(activeInfo.role)"
                    size="120"
                    style="background: #fff"
                    light
                  >
                    <img
                      v-if="activeInfo.avatar"
                      :src="activeInfo.avatar"
                      alt=""
                    >
                    <span class="white--text" style="font-size: 84px" v-else-if="activeInfo.name">{{ initials(activeInfo.name) }}</span>
                    <span class="black--text" v-else><v-icon size="120">account_circle</v-icon></span>
                  </v-avatar>
                  <v-list>
                    <v-list-tile
                      @click="gotoProfile"
                    >
                      <v-list-tile-title>View Profile</v-list-tile-title>
                    </v-list-tile>
                  </v-list>
                </v-menu>
                <span class="headline"><v-icon>person</v-icon> {{ activeInfo.name }}</span>
                <v-spacer></v-spacer>
                <span class="headline"><v-icon>room</v-icon> {{ activeInfo.studio }}</span>
              </v-card-title>
              <v-card-text>
                <v-data-table
                  :headers="headers3"
                  :items="historyItems"
                  :loading="loading3"
                >
                  <v-progress-linear slot="progress" color="blue" indeterminate></v-progress-linear>
                  <template slot="items" slot-scope="props">
                    <td>
                      <v-btn v-if="isReceiverCollector == 1 && props.item.is_redeemed == 0" icon class="mx-0" @click="removeItem(props.item)">
                        <v-icon color="red">remove_circle</v-icon>
                      </v-btn>
                      <v-btn v-else-if="props.item.is_redeemed == 0" icon class="mx-0" @click="claimItem(props.item)">
                        <v-icon color="light_gray">check</v-icon>
                      </v-btn>
                    </td>
                    <td>{{ props.item.received_on }}</td>
                    <td>
                      <v-chip>
                        <v-avatar
                          size="36px"
                          :color="getColor(props.item.receiver.role)"
                        >
                          <img
                            v-if="props.item.receiver.avatar"
                            :src="props.item.receiver.avatar"
                            alt=""
                          >
                          <span class="white--text headline" v-else>{{ initials(props.item.receiver.name) }}</span>
                        </v-avatar>
                        {{ props.item.receiver.name }}
                      </v-chip>
                    </td>
                    <td>
                      <v-edit-dialog
                        :return-value.sync="props.item.notes"
                        lazy
                      >
                        <v-icon v-if="props.item.notes != null" class="clickable" title="edit notes">comment</v-icon>
                        <v-icon v-else class="clickable" title="add notes">add_comment</v-icon>
                        <v-text-field
                          slot="input"
                          v-model="props.item.notes"
                          label="Enter notes"
                          single-line
                          counter
                          @change="saveNote(props.item)"
                        ></v-text-field>
                      </v-edit-dialog>
                      <v-spacer></v-spacer>
                    </td>
                    <td><v-chip outline :color="(props.item.is_redeemed) ? 'green' : 'red'"><span :color="(props.item.is_redeemed) ? 'green' : 'red'">{{ props.item.is_redeemed == 0 ? 'NO' : 'YES' }}</span></v-chip></td>
                    <td><span v-if="props.item.is_redeemed == 1">{{ props.item.collected_on }}</span></td>
                    <td>
                      <v-chip v-if="props.item.collected">
                        <v-avatar
                          size="36px"
                          :color="getColor(props.item.collected.role)"
                        >
                          <img
                            v-if="props.item.collected.avatar"
                            :src="props.item.collected.avatar"
                            alt=""
                          >
                          <span class="white--text headline" v-else>{{ initials(props.item.collected.name) }}</span>
                        </v-avatar>
                        {{ props.item.collected.name }}
                      </v-chip>
                    </td>
                  </template>
                </v-data-table>
              </v-card-text>
            </v-card>
          </v-dialog>
        </div>
        <div v-else>
          <v-card>
            <v-card-text>
              <v-data-table
                :headers="headers4"
                :items="historyItems"
                :loading="loading3"
              >
                <v-progress-linear slot="progress" color="blue" indeterminate></v-progress-linear>
                <template slot="items" slot-scope="props">
                  <td>{{ props.item.received_on }}</td>
                  <td>
                    <v-chip>
                      <v-avatar
                        size="36px"
                        :color="getColor(props.item.receiver.role)"
                      >
                        <img
                          v-if="props.item.receiver.avatar"
                          :src="props.item.receiver.avatar"
                          alt=""
                        >
                        <span class="white--text headline" v-else>{{ initials(props.item.receiver.name) }}</span>
                      </v-avatar>
                      {{ props.item.receiver.name }}
                    </v-chip>
                  </td>
                  <td><v-chip outline :color="(props.item.is_redeemed) ? 'green' : 'red'"><span :color="(props.item.is_redeemed) ? 'green' : 'red'">{{ props.item.is_redeemed == 0 ? 'NO' : 'YES' }}</span></v-chip></td>
                  <td><span v-if="props.item.is_redeemed == 1">{{ props.item.collected_on }}</span></td>
                  <td>
                    <v-chip v-if="props.item.collected">
                      <v-avatar
                        size="36px"
                        :color="getColor(props.item.collected.role)"
                      >
                        <img
                          v-if="props.item.collected.avatar"
                          :src="props.item.collected.avatar"
                          alt=""
                        >
                        <span class="white--text headline" v-else>{{ initials(props.item.collected.name) }}</span>
                      </v-avatar>
                      {{ props.item.collected.name }}
                    </v-chip>
                  </td>
                </template>
              </v-data-table>
            </v-card-text>
          </v-card>
        </div>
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
.clickable {
  cursor: pointer;
}
.float_atop {
  position: absolute;
  left: 50%;
  top: -60px;
  transform: translateX(-50%);
  z-index: 999999999999
}
</style>
<style>
.overflow_visible {
  overflow: visible;
}
</style>

<script>
  import axios from 'axios'
  import {uuid} from 'vue-uuid'

  export default {
    data () {
      return {
        activeIndex: -1,
        isReceiverCollector: 1,
        showMenu: false,
        dialog: false,
        loading: true,
        loading3: true,
        active: null,
        search1: '',
        search2: '',
        // search3: '',
        items: [],
        headers1: [
          { text: 'Studio No.', value: 'studio' },
          // { text: 'Avatar', value: 'avatar' },
          {
            text: 'Name',
            align: 'left',
            value: 'name'
          },
          { text: 'Email', value: 'email' },
          { text: 'Status', value: 'name', sortable: false },
          { text: 'More Info', value: 'name', sortable: false }
        ],
        headers2: [
          { text: 'Studio No.', value: 'studio' },
          // { text: 'Avatar', value: 'avatar' },
          {
            text: 'Name',
            align: 'left',
            value: 'name'
          },
          { text: 'Email', value: 'email' },
          { text: 'Status', value: 'name', sortable: false },
          { text: 'More Info', value: 'name', sortable: false }
        ],
        headers3: [
          { text: 'Action', value: 'name', sortable: false },
          { text: 'Date/Time Received', value: 'received_on' },
          { text: 'Parcel Receiver', value: 'receiver' },
          { text: 'Notes', value: 'notes' },
          { text: 'Claimed', value: 'is_redeemed' },
          { text: 'Date/Time Claimed', value: 'collected_on' },
          { text: 'Claimed From', value: 'collected' }
        ],
        headers4: [
          { text: 'Date/Time Received', value: 'received_on' },
          { text: 'Parcel Receiver', value: 'receiver' },
          { text: 'Claimed', value: 'is_redeemed' },
          { text: 'Date/Time Claimed', value: 'collected_on' },
          { text: 'Claimed From', value: 'collected' }
        ],
        historyItems: [],
        activeInfo: []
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
      saveNote (item) {
        var d = this
        axios.put(`${window.apiLink}parcels/notes/${item.id}`, {
          notes: item.notes
        }).then(function (res) {
          d.$emit('receiveAlertMessage', {
            body: 'Note has been saved.',
            type: 'success',
            id: uuid.v4()
          })
        })
      },

      cancel () {
      },

      claimItem (item) {
        var index = this.historyItems.indexOf(item)
        var updatedItem = Object.assign({}, item)
        var now = new Date()
        var O = Object
        var d = this
        // console.log('before: ', this.historyItems[index])
        updatedItem.is_redeemed = 1
        updatedItem.collected_on = now.toString()
        updatedItem.collected = {
          name: this.session.name,
          avatar: this.session.user_image,
          role: this.session.role
        }
        axios.put(`${window.apiLink}parcels/single/${item.id}`, {
          user_id: d.session.id
        }).then(function (res) {
          // d.activeInfo.oldParcelCount = d.activeInfo.oldParcelCount - 2
          // d.activeInfo.parcel = d.activeInfo.parcel - 2
          var co = {
            oldParcelCount: d.items[d.activeIndex].oldParcelCount - 1,
            parcel: d.items[d.activeIndex].parcel - 1
          }
          O.assign(d.items[d.activeIndex], co)
          // O.assign(d.items[d.editedIndex], d.editedItem)
          O.assign(d.historyItems[index], updatedItem)
          d.$emit('receiveAlertMessage', {
            body: 'Parcel has been claimed.',
            type: 'success',
            id: uuid.v4()
          })
        })
        // console.log('after: ', this.historyItems[index])
      },

      removeItem (item) {
        const index = this.historyItems.indexOf(item)
        var d = this
        this.$store.dispatch('confirmer/ask', {
          title: 'Confirm remove',
          body: 'Are you sure you want to remove this item?'
        }).then(confirmation => {
          if (confirmation) {
            axios.delete(`${window.apiLink}parcels/${item.id}`, {
              params: {
                user_id: d.session.id
              }
            }).then(function (res) {
              d.historyItems.splice(index, 1)
              d.$emit('receiveAlertMessage', {
                body: 'Parcel has been deleted.',
                type: 'success',
                id: uuid.v4()
              })
            })
          }
          // d.dialog = false
        })
      },

      gotoProfile () {
        this.$router.replace({ path: `/profile/${this.activeInfo.id}` })
      },

      moreInfo (item, ref) {
        var d = this
        this.dialog = true
        this.isReceiverCollector = ref
        this.activeIndex = this.items.indexOf(item)
        this.activeInfo = Object.assign({}, item)
        axios.get(`${window.apiLink}parcels/${item.id}`).then(function (response) {
          var items = []
          for (var x = 0; x < response.data.result.length; x++) {
            items.push({
              id: response.data.result[x].id,
              is_redeemed: response.data.result[x].is_redeemed,
              receiver: response.data.result[x].receiver,
              notes: response.data.result[x].notes,
              received_on: response.data.result[x].created_at,
              collected: response.data.result[x].collected,
              collected_on: response.data.result[x].collected_at
            })
          }
          d.loading3 = false
          d.historyItems = items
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
          d.loading3 = false
        })
      },

      submitUpdate (item) {
        var d = this
        item.oldParcelCount = item.parcel
        axios.post(`${window.apiLink}parcels/`, {
          parcel: item.parcel,
          received_by: d.session.id,
          user_id: item.id
        }).then(function (res) {
          // O.assign(d.items[d.editedIndex], d.editedItem)
          d.$emit('receiveAlertMessage', {
            body: 'Saved successfully.',
            type: 'success',
            id: uuid.v4()
          })
          d.close()
        }).catch(function (error) {
          console.log('error: ', error)
        })
      },

      markCollected (item) {
        var d = this
        var msg
        if (item.oldParcelCount > 1) {
          msg = 'Are you sure you want to `mark as collected` all the items? You can partially mark them by clicking `More Info` button.'
        } else {
          msg = 'Are you sure you want to `mark as collected` this item?'
        }
        this.$store.dispatch('confirmer/ask', {
          title: 'Confirm collect',
          body: msg
        }).then(confirmation => {
          if (confirmation) {
            axios.put(`${window.apiLink}parcels/${item.id}`, {
              collected_by: d.session.id
            }).then(function (res) {
              item.parcel = 0
              item.oldParcelCount = 0
              d.$emit('receiveAlertMessage', {
                body: 'Collected successfully.',
                type: 'success',
                id: uuid.v4()
              })
              d.close()
            }).catch(function (error) {
              console.log('error: ', error)
            })
          }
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
        this.session = JSON.parse(localStorage.getItem('session'))
        axios.defaults.headers.common['Authorization'] = `bearer ${this.session.api_key}`
        if (this.session.role === 'Staff' || this.session.role === 'Administrator') {
          axios.get(window.apiLink + 'parcels').then(function (response) {
            // localStorage.setItem('session', JSON.stringify(response.data))
            // d.$emit('setRoleName', response.data)
            var items = []
            for (var x = 0; x < response.data.result.length; x++) {
              items.push({
                id: response.data.result[x].id,
                name: response.data.result[x].name,
                avatar: response.data.result[x].user_image,
                email: response.data.result[x].email,
                studio: response.data.result[x].studio,
                role: response.data.result[x].role,
                parcel: response.data.result[x].parcels_count || 0,
                oldParcelCount: response.data.result[x].parcels_count || 0
              })
            }
            d.loading = false
            d.items = items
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
        } else {
          axios.get(`${window.apiLink}parcels/${d.session.id}`).then(function (response) {
            var items = []
            for (var x = 0; x < response.data.result.length; x++) {
              items.push({
                id: response.data.result[x].id,
                is_redeemed: response.data.result[x].is_redeemed,
                receiver: response.data.result[x].receiver,
                notes: response.data.result[x].notes,
                received_on: response.data.result[x].created_at,
                collected: response.data.result[x].collected,
                collected_on: response.data.result[x].collected_at
              })
            }
            d.loading3 = false
            d.historyItems = items
          }).catch(function (error) {
            console.log(error)
            if (error.response !== undefined && error.response.status === 422) {
              d.error = true
              d.errorMessage = error.response.data.username
            } else {
              d.$emit('receiveAlertMessage', {
                body: error.response.message,
                type: 'error',
                id: uuid.v4()
              })
            }
            d.loading3 = false
          })
        }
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
