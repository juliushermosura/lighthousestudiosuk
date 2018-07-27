<template>
  <v-app light>
    <div v-if="!$route.meta.plainLayout">
      <v-navigation-drawer
        fixed
        :mini-variant="miniVariant"
        :clipped="clipped"
        v-model="drawer"
        app
      >
        <v-toolbar light flat class="transparent">
          <v-list class="pa-0">
            <v-list-tile avatar :to="`/profile/${username}`">
              <v-list-tile-avatar size="50" :color="getColor(role)">
                <img v-if="userImage" :src="userImage" >
                <span class="white--text headline" v-else> {{ initial }} </span>
              </v-list-tile-avatar>
              <v-list-tile-content>
                <v-list-tile-title>{{ name }}</v-list-tile-title>
                <v-list-tile-title><em> {{ role }} </em></v-list-tile-title>
              </v-list-tile-content>
            </v-list-tile>
          </v-list>
        </v-toolbar>
        <v-divider></v-divider>
        <v-list>
          <v-list-tile
            value="true"
            v-for="(item, i) in items"
            :key="i"
            exact
            :to="item.link"
          >
            <v-list-tile-action>
              <v-icon light v-html="item.icon"></v-icon>
            </v-list-tile-action>
            <v-list-tile-content>
              <v-list-tile-title v-text="item.title"></v-list-tile-title>
            </v-list-tile-content>
          </v-list-tile>
        </v-list>
      </v-navigation-drawer>
      <v-toolbar app :clipped-left="clipped">
        <v-toolbar-side-icon @click.stop="miniVariant = !miniVariant" light></v-toolbar-side-icon>
        <v-toolbar-title v-text="title"></v-toolbar-title>
        <v-spacer></v-spacer>
        <v-menu offset-y>
          <v-btn icon slot="activator">
            <v-badge color="orange" overlap>
              <span class="white--text" slot="badge">3</span>
                <v-icon light>notifications</v-icon>
            </v-badge>
          </v-btn>
          <v-list>
            <v-list-tile v-for="item in notifItems" :key="item.title">
              <v-list-tile-title>{{ item.title }}</v-list-tile-title>
            </v-list-tile>
          </v-list>
        </v-menu>
        <v-toolbar-side-icon @click.stop="rightDrawer = !rightDrawer">
          <v-badge overlap>
            <span class="white--text" slot="badge">5</span>
            <v-icon light>comment</v-icon>
          </v-badge>
        </v-toolbar-side-icon>
        <v-btn flat @click="logout">
            <v-icon light small>exit_to_app</v-icon>
            Log out
          </v-btn>
      </v-toolbar>
      <v-content>
        <div class="alert_container">
          <v-alert 
            class="notification" 
            v-if="alertNotifications"
            value="showAlertNotification" 
            v-for="alertNotification in alertNotifications" 
            :key="alertNotification.id" 
            transition="fade-transition" 
            :type="alertNotification.type"
          >
            {{ alertNotification.body }}
            <a class="alert__dismissible" @click="closeAlert(alertNotification.id)"><i aria-hidden="true" class="icon icon--right material-icons">cancel</i></a>
          </v-alert>
        </div>
        <ConfirmDialog/>
        <router-view @setRoleName="processNameRole" @receiveAlertMessage="alertMessage = $event"></router-view>
      </v-content>
      <v-navigation-drawer
        right
        temporary
        v-model="rightDrawer"
        clipped
        fixed
      >
        <v-list>
          <v-list-tile @click="right = !right">
          </v-list-tile>
        </v-list>
      </v-navigation-drawer>
    </div>
    <v-footer light :fixed="fixed" app>
        <span class="pl-2">&copy; 2018</span>
      </v-footer>
    </div>
    <v-content v-if="$route.meta.plainLayout">
      <div class="alert_container">
        <v-alert 
          class="notification" 
          v-if="alertNotifications"
          value="showAlertNotification" 
          v-for="alertNotification in alertNotifications" 
          :key="alertNotification.id" 
          transition="fade-transition" 
          :type="alertNotification.type"
        >
          {{ alertNotification.body }}
          <a class="alert__dismissible" @click="closeAlert(alertNotification.id)"><i aria-hidden="true" class="icon icon--right material-icons">cancel</i></a>
        </v-alert>
      </div>
      <router-view @setRoleName="processNameRole" @receiveAlertMessage="alertMessage = $event"/>
    </v-content>
  </v-app>
</template>

<script>
  import ConfirmDialog from './components/ConfirmDialog'
  import Vue from 'vue'
  export default {
    data () {
      return {
        fixed: true,
        alertMessage: '',
        showAlertNotification: false,
        alertNotifications: [],
        cordova: Vue.cordova,
        clipped: false,
        drawer: true,
        notifItems: [{
          title: 'Welcome!'
        }, {
          title: 'Hey its meee!'
        }, {
          title: 'the quick brown fox!'
        }],
        items: [],
        miniVariant: false,
        right: true,
        rightDrawer: false,
        // title: 'Lighthouse Studios Parcels',
        title: '',
        name: '',
        role: '',
        userImage: '',
        username: ''
      }
    },
    created () {
      let session = JSON.parse(window.localStorage.getItem('session'))
      if (session !== undefined) {
        this.name = session.name
        this.username = session.username
        this.role = session.role
        this.userImage = session.user_image
        this.getMenu()
      }
      var self = this
      this.cordova.on('deviceready', () => {
        self.onDeviceReady()
      })
    },
    computed: {
      initial () {
        if (this.name) {
          return this.name.charAt(0)
        } else {
          return ''
        }
      }
    },
    watch: {
      alertMessage (val) {
        this.alertNotifications.push(val)
        setTimeout(() => (this.closeAlert(val.id)), 10000)
      },
      role () {
        this.getMenu()
      }
    },
    methods: {
      getColor (v) {
        if (v === '') {
          return 'lightgray'
        } else {
          return window.avatarColor[v]
        }
      },
      getMenu () {
        if (this.role === 'Administrator') {
          this.items = [
            {
              icon: 'dashboard',
              title: 'Dashboard',
              link: '/dashboard'
            },
            {
              icon: 'people',
              title: 'Users',
              link: '/users'
            },
            {
              icon: 'redeem',
              title: 'Parcels',
              link: '/parcels'
            },
            {
              icon: 'forum',
              title: 'Message Board',
              link: '/messageboard'
            },
            {
              icon: 'contact_mail',
              title: 'Contacts',
              link: '/contacts'
            },
            {
              icon: 'account_circle',
              title: 'Profile',
              link: `/profile/${this.username}`
            },
            {
              icon: 'settings',
              title: 'Settings',
              link: '/settings'
            }
          ]
        } else if (this.role === 'Staff') {
          this.items = [
            {
              icon: 'dashboard',
              title: 'Dashboard',
              link: '/dashboard'
            },
            {
              icon: 'redeem',
              title: 'Parcels',
              link: '/parcels'
            },
            {
              icon: 'forum',
              title: 'Message Board',
              link: '/messageboard'
            },
            {
              icon: 'contact_mail',
              title: 'Contacts',
              link: '/contacts'
            },
            {
              icon: 'account_circle',
              title: 'Profile',
              link: `/profile/${this.username}`
            },
            {
              icon: 'settings',
              title: 'Settings',
              link: '/settings'
            }
          ]
        } else {
          this.items = [
            {
              icon: 'dashboard',
              title: 'Dashboard',
              link: '/dashboard'
            },
            {
              icon: 'redeem',
              title: 'Parcels',
              link: '/parcels'
            },
            {
              icon: 'forum',
              title: 'Message Board',
              link: '/messageboard'
            },
            {
              icon: 'contact_mail',
              title: 'Contacts',
              link: '/contacts'
            },
            {
              icon: 'account_circle',
              title: 'Profile',
              link: `/profile/${this.username}`
            },
            {
              icon: 'settings',
              title: 'Settings',
              link: '/settings'
            }
          ]
        }
      },
      logout () {
        var d = this
        this.$store.dispatch('confirmer/ask', {
          title: 'Confirm Logout',
          body: 'Are you sure you want to logout?'
        }).then(confirmation => {
          if (confirmation) {
            this.session = []
            window.localStorage.setItem('session', '[]')
            d.$router.replace({ name: 'Logout' })
          }
        })
      },
      processNameRole (val) {
        this.name = val.name
        this.role = val.role
        this.userImage = val.user_image
        this.username = val.username
      },
      closeAlert (val) {
        for (var x = 0; x < this.alertNotifications.length; x++) {
          if (val === this.alertNotifications[x].id) {
            this.alertNotifications.splice(x, 1)
          }
        }
      },
      onDeviceReady: function () {
        // Handle the device ready event.
        this.cordova.on('pause', this.onPause, false)
        this.cordova.on('resume', this.onResume, false)
        if (this.cordova.device.platform === 'Android') {
          document.addEventListener('backbutton', this.onBackKeyDown, false)
        }
      },
      onPause () {
        // Handle the pause lifecycle event.
        console.log('pause')
      },
      onResume () {
        // Handle the resume lifecycle event.
        // SetTimeout required for iOS.
        setTimeout(function () {
          console.log('resume')
        }, 0)
      },
      onBackKeyDown () {
        // Handle the back-button event on Android. By default it will exit the app.
        navigator.app.exitApp()
      }
    },
    components: {
      ConfirmDialog
    }
  }
</script>

<style>
  em {
    font-size: small
  }
	body {
    padding-top: constant(safe-area-inset-top);
    padding-top: env(safe-area-inset-top);
	}
  .footer{ /* Apply this to v-bottom-nav if necessary. */
    margin-bottom: constant(safe-area-inset-bottom);
    margin-bottom: env(safe-area-inset-bottom);
  }
  .v-badge__badge {
    top: -12px !important;
    right: -10px !important;
  }
  .alert_container {
    position: fixed;
    right: 0px;
    max-width: 50%;
    z-index: 9999
  }
  .loadingIcon {
    position: absolute;
    top: 50%;
    left: 50%;
    transform: translate(-50%, -50%);
  }
</style>
<style scoped>
  .list__tile__title {
    color: #303030
  }
</style>