import Vue from 'vue'
import Router from 'vue-router'
import Dashboard from '@/components/Dashboard'
import Users from '@/components/Users'
import EditProfile from '@/components/EditProfile'
import Profile from '@/components/Profile'
import Settings from '@/components/Settings'
import Parcels from '@/components/Parcels'
import MessageBoard from '@/components/MessageBoards'
import Login from '@/components/Login'
import Register from '@/components/Register'
import Messages from '@/components/Messages'
import PageNotFound from '@/components/404'
import NewTopic from '@/components/NewMessage'
import Contacts from '@/components/Contacts'

Vue.use(Router)

function requireAuth (to, from, next) {
  var authenticated = localStorage.getItem('session')
  if (authenticated === null) {
    next({
      path: '/login',
      query: { redirect: to.fullPath }
    })
  } else {
    next()
  }
}

export default new Router({
  routes: [
    {
      path: '/',
      name: 'Home',
      component: Dashboard,
      beforeEnter: requireAuth
    },
    {
      path: '/login',
      name: 'Login',
      component: Login,
      meta: {
        plainLayout: true
      }
    },
    {
      path: '/register',
      name: 'Register',
      component: Register,
      meta: {
        plainLayout: true
      }
    },
    {
      path: '/logout',
      name: 'Logout',
      component: Login,
      meta: {
        plainLayout: true
      }
    },
    {
      path: '/dashboard',
      name: 'Dashboard',
      component: Dashboard,
      beforeEnter: requireAuth
    },
    {
      path: '/editprofile',
      name: 'EditProfile',
      component: EditProfile,
      beforeEnter: requireAuth
    },
    {
      path: '/profile/*',
      name: 'Profile',
      component: Profile,
      beforeEnter: requireAuth
    },
    {
      path: '/topics/*/*',
      name: 'Messages',
      component: Messages,
      beforeEnter: requireAuth
    },
    {
      path: '/users',
      name: 'Users',
      component: Users,
      beforeEnter: requireAuth
    },
    {
      path: '/new/topic',
      name: 'NewMessage',
      component: NewTopic,
      beforeEnter: requireAuth
    },
    {
      path: '/parcels',
      name: 'Parcels',
      component: Parcels,
      beforeEnter: requireAuth
    },
    {
      path: '/messageboard',
      name: 'MessageBoard',
      component: MessageBoard,
      beforeEnter: requireAuth
    },
    {
      path: '/contacts',
      name: 'Contacts',
      component: Contacts,
      beforeEnter: requireAuth
    },
    {
      path: '/settings',
      name: 'Settings',
      component: Settings,
      beforeEnter: requireAuth
    },
    {
      path: '*',
      name: 'PageNotFound',
      component: PageNotFound
    }
  ]
})
