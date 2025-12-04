<template>
  <nav
    :class="[
      'fixed top-0 left-0 right-0 z-50 transition-all duration-300',
      hasScrolled || isMobileMenuOpen
        ? 'bg-white/95 shadow-md backdrop-blur-lg'
        : 'bg-white/80 backdrop-blur-md border-b border-gray-100'
    ]"
  >
    <div class="max-w-7xl mx-auto px-4 flex items-center justify-between h-16">
      <!-- Left: Logo + Mobile Toggle -->
      <div class="flex items-center">
        <!-- Mobile menu button -->
        <button
          class="flex flex-col justify-center items-center mr-4 md:hidden text-gray-900 focus:outline-none"
          @click="isMobileMenuOpen = !isMobileMenuOpen"
          aria-label="Toggle mobile menu"
        >
          <span
            :class="[
              'w-6 h-0.5 bg-gray-900 transition-transform duration-300',
              isMobileMenuOpen ? 'rotate-45 translate-y-1.5' : ''
            ]"
          ></span>
          <span
            :class="[
              'w-6 h-0.5 bg-gray-900 my-1 transition-opacity duration-300',
              isMobileMenuOpen ? 'opacity-0' : ''
            ]"
          ></span>
          <span
            :class="[
              'w-6 h-0.5 bg-gray-900 transition-transform duration-300',
              isMobileMenuOpen ? '-rotate-45 -translate-y-1.5' : ''
            ]"
          ></span>
        </button>

        <!-- Logo -->
        <Link :href="route('home')" class="flex-shrink-0">
          <img
            class="h-10 md:h-12 cursor-pointer rounded-lg"
            :src="siteConfig.logo || '/assets/images/futurestarr-logo.png'"
            alt="Future Starr Logo"
          />
        </Link>
      </div>

      <!-- Desktop Nav -->
      <div
        class="hidden md:flex items-center space-x-4 bg-black/80 backdrop-blur-sm rounded-full px-6 h-12"
      >
        <NavLink :href="route('home')" :active="route().current('home')">HOME</NavLink>
        <NavLink :href="route('search.index')" :active="route().current('search.index')">
          STARR SEARCH
        </NavLink>
        <NavLink
          :href="route('social-buzz.index')"
          :active="route().current('social-buzz.index')"
        >
          SOCIAL BUZZ
        </NavLink>
        <NavLink :href="route('talent.index')" :active="route().current('talent.index')">
          TALENT MALL
        </NavLink>
        <NavLink :href="route('blog.index')" :active="route().current('blog.index')">
          BLOG
        </NavLink>
        <NavLink
          :href="route('contact.index')"
          :active="route().current('contact.index')"
        >
          CONTACT US
        </NavLink>

        <!-- AUTH: Logged-in -->
        <div v-if="user" class="relative group ml-4">
          <button
            class="text-white text-sm hover:text-amber-300 flex items-center cursor-pointer focus:outline-none py-2"
          >
            <img
              v-if="user.profile_pic"
              :src="user.profile_pic"
              class="w-8 h-8 rounded-full mr-2 border-2 border-amber-400 object-cover"
            />
            <span
              v-else
              class="w-8 h-8 rounded-full mr-2 bg-gray-700 flex items-center justify-center text-amber-400"
            >
              <font-awesome-icon icon="user" />
            </span>
            <span class="font-medium">
              {{ user.username || 'My Account' }}
            </span>
            <font-awesome-icon
              icon="chevron-down"
              class="w-3 h-3 ml-2 opacity-75"
            />
          </button>

          <ul
            class="absolute top-full right-0 mt-2 bg-white text-gray-800 rounded-lg shadow-xl p-2 w-56 z-20 hidden group-hover:block animate-fade-in"
          >
            <!-- HARDCODED PROFILE LINK (Ziggy-safe) -->
            <li>
              <a
                class="block px-4 py-2 text-sm hover:bg-gray-100 rounded transition-colors"
                :href="'/profile/' + (user.public_profile || '')"
              >
                Manage Public Profile
              </a>
            </li>

            <template v-if="user.role_id === 3">
              <li>
                <Link
                  class="block px-4 py-2 text-sm hover:bg-gray-100 rounded transition-colors"
                  :href="route('buyer.edit')"
                  >Account Info</Link
                >
              </li>
              <li>
                <Link
                  class="block px-4 py-2 text-sm hover:bg-gray-100 rounded transition-colors"
                  :href="route('buyer.billing.account')"
                  >Billing Account</Link
                >
              </li>
              <li>
                <Link
                  class="block px-4 py-2 text-sm hover:bg-gray-100 rounded transition-colors"
                  :href="route('buyer.changePassword')"
                  >Security</Link
                >
              </li>
            </template>

            <template v-if="user.role_id === 4">
              <li>
                <Link
                  class="block px-4 py-2 text-sm hover:bg-gray-100 rounded transition-colors"
                  :href="route('seller.edit')"
                  >Account Info</Link
                >
              </li>
              <li>
                <Link
                  class="block px-4 py-2 text-sm hover:bg-gray-100 rounded transition-colors"
                  :href="route('seller.changePassword')"
                  >Security</Link
                >
              </li>
            </template>

            <li>
              <Link
                class="block px-4 py-2 text-sm hover:bg-gray-100 rounded transition-colors"
                :href="route('user.delete-account.view')"
              >
                Delete Account
              </Link>
            </li>

            <li class="border-t border-gray-200 my-1"></li>
            <li>
              <a
                class="block w-full text-left px-4 py-2 text-sm text-red-600 hover:bg-red-50 rounded cursor-pointer transition-colors"
                href="#"
                @click.prevent="logout"
              >
                Logout
              </a>
            </li>
          </ul>
        </div>

        <!-- AUTH: Guest -->
        <div v-else class="flex items-center space-x-3 ml-4">
          <Link
            :href="route('login')"
            class="px-5 py-2 text-sm font-bold text-gray-900 bg-white/90 border border-gray-200 hover:bg-gray-100 rounded-full transition-colors shadow-sm"
          >
            Login
          </Link>
          <Link
            :href="route('register')"
            class="px-5 py-2 text-sm font-bold text-black bg-amber-400 hover:bg-amber-500 rounded-full transition-colors shadow-md"
          >
            Register
          </Link>
        </div>

        <SearchDropdown class="ml-2" />
      </div>

      <!-- Mobile search icon (optional) -->
      <div class="md:hidden text-gray-900" v-if="!isMobileMenuOpen">
        <font-awesome-icon icon="search" class="w-5 h-5" />
      </div>
    </div>

    <!-- Mobile Menu -->
    <transition name="slide-fade">
      <div
        v-if="isMobileMenuOpen"
        class="md:hidden bg-white/95 backdrop-blur-md absolute top-16 left-0 w-full p-6 border-t border-gray-200 shadow-2xl h-[calc(100vh-4rem)] overflow-y-auto"
      >
        <ul class="flex flex-col space-y-4 text-center text-gray-900">
          <li>
            <NavLink :href="route('home')" :active="route().current('home')" mobile>
              HOME
            </NavLink>
          </li>
          <li>
            <NavLink
              :href="route('search.index')"
              :active="route().current('search.index')"
              mobile
            >
              STARR SEARCH
            </NavLink>
          </li>
          <li>
            <NavLink
              :href="route('social-buzz.index')"
              :active="route().current('social-buzz.index')"
              mobile
            >
              SOCIAL BUZZ
            </NavLink>
          </li>
          <li>
            <NavLink
              :href="route('talent.index')"
              :active="route().current('talent.index')"
              mobile
            >
              TALENT MALL
            </NavLink>
          </li>
          <li>
            <NavLink
              :href="route('blog.index')"
              :active="route().current('blog.index')"
              mobile
            >
              BLOG
            </NavLink>
          </li>
          <li>
            <NavLink
              :href="route('contact.index')"
              :active="route().current('contact.index')"
              mobile
            >
              CONTACT US
            </NavLink>
          </li>

          <!-- Mobile user section -->
          <li v-if="user" class="border-t border-gray-300 pt-6 mt-2">
            <div class="flex items-center justify-center mb-4">
              <img
                v-if="user.profile_pic"
                :src="user.profile_pic"
                class="w-10 h-10 rounded-full mr-3 border-2 border-amber-400"
              />
              <span class="text-gray-900 font-bold text-lg">
                {{ user.username }}
              </span>
            </div>
            <ul class="space-y-3 text-gray-700">
              <li>
                <a
                  class="block py-2 hover:text-gray-900"
                  :href="'/profile/' + (user.public_profile || '')"
                >
                  Manage Public Profile
                </a>
              </li>

              <template v-if="user.role_id === 3">
                <li>
                  <Link class="block py-2 hover:text-gray-900" :href="route('buyer.edit')">
                    Account Info
                  </Link>
                </li>
                <li>
                  <Link
                    class="block py-2 hover:text-gray-900"
                    :href="route('buyer.billing.account')"
                  >
                    Billing Account
                  </Link>
                </li>
              </template>

              <template v-if="user.role_id === 4">
                <li>
                  <Link class="block py-2 hover:text-gray-900" :href="route('seller.edit')">
                    Account Info
                  </Link>
                </li>
              </template>

              <li>
                <Link
                  class="block py-2 hover:text-gray-900"
                  :href="route('user.delete-account.view')"
                >
                  Delete Account
                </Link>
              </li>
              <li>
                <a
                  class="block py-2 text-red-600 font-bold"
                  href="#"
                  @click.prevent="logout"
                >
                  Logout
                </a>
              </li>
            </ul>
          </li>

          <!-- Mobile guest auth -->
          <li
            v-else
            class="border-t border-gray-300 pt-6 flex flex-col space-y-3 px-8"
          >
            <Link
              :href="route('login')"
              class="w-full py-3 text-center font-bold text-gray-900 bg-white border border-gray-200 hover:bg-gray-100 rounded-lg transition-colors"
            >
              Login
            </Link>
            <Link
              :href="route('register')"
              class="w-full py-3 text-center font-bold text-black bg-amber-400 hover:bg-amber-500 rounded-lg transition-colors"
            >
              Register
            </Link>
          </li>
        </ul>
      </div>
    </transition>
  </nav>
</template>

<script setup>
import { ref, computed, onMounted, onBeforeUnmount } from 'vue';
import { Link, usePage } from '@inertiajs/vue3';
import { FontAwesomeIcon } from '@fortawesome/vue-fontawesome';
import SearchDropdown from '../SearchDropdown.vue';
import NavLink from '../NavLink.vue';

const isMobileMenuOpen = ref(false);
const hasScrolled = ref(false);

const page = usePage();

const user = computed(() => page.props.auth?.user || null);
const siteConfig = computed(() => page.props.site_config || {});

// Logout form POST
const logout = () => {
  const form = document.createElement('form');
  form.method = 'POST';
  form.action = route('logout');

  const token = document.createElement('input');
  token.type = 'hidden';
  token.name = '_token';
  token.value =
    page.props.csrf_token ||
    document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');

  form.appendChild(token);
  document.body.appendChild(form);
  form.submit();
};

const handleScroll = () => {
  hasScrolled.value = window.scrollY > 10;
};

onMounted(() => {
  window.addEventListener('scroll', handleScroll);
  handleScroll();
});

onBeforeUnmount(() => {
  window.removeEventListener('scroll', handleScroll);
});
</script>

<style scoped>
.animate-fade-in {
  animation: fadeIn 0.2s ease-out;
}

@keyframes fadeIn {
  from {
    opacity: 0;
    transform: translateY(5px);
  }
  to {
    opacity: 1;
    transform: translateY(0);
  }
}

.slide-fade-enter-active,
.slide-fade-leave-active {
  transition: all 0.3s ease-out;
}

.slide-fade-enter-from,
.slide-fade-leave-to {
  transform: translateY(-20px);
  opacity: 0;
}
</style>
