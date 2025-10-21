<template>
  <nav :class="[
    'fixed top-0 left-0 right-0 z-50 transition-all duration-300',
    hasScrolled || isMobileMenuOpen ? 'bg-[#151829]' : 'bg-transparent',
  ]">
    <div class="max-w-7xl mx-auto px-4 flex items-center justify-between h-16">
      <!-- Logo & Mobile Menu Toggle -->
      <div class="flex items-center">
        <button
          class="flex flex-col justify-center items-center mr-4 md:hidden text-white"
          @click="isMobileMenuOpen = !isMobileMenuOpen"
          aria-label="Toggle mobile menu"
        >
          <span :class="['w-6 h-0.5 bg-white transition-transform duration-300', isMobileMenuOpen ? 'rotate-45 translate-y-1.5' : '']"></span>
          <span :class="['w-6 h-0.5 bg-white my-1 transition-opacity duration-300', isMobileMenuOpen ? 'opacity-0' : '']"></span>
          <span :class="['w-6 h-0.5 bg-white transition-transform duration-300', isMobileMenuOpen ? '-rotate-45 -translate-y-1.5' : '']"></span>
        </button>
        <Link :href="route('home')" class="flex-shrink-0">
          <img
            class="h-10 cursor-pointer"
            :src="siteConfig.logo || '/assets/images/futurelogo.png'"
            alt="Future Starr Logo"
          />
        </Link>
      </div>

      <!-- Desktop Navigation -->
      <div class="hidden md:flex items-center space-x-4 bg-black rounded-full px-4 h-12">
        <NavLink :href="route('home')" :active="route().current('home')">HOME</NavLink>
        <NavLink :href="route('search.index')" :active="route().current('search.index')">STARR SEARCH</NavLink>
        <NavLink :href="route('social-buzz.index')" :active="route().current('social-buzz.index')">SOCIAL BUZZ</NavLink>
        <NavLink :href="route('talent.index')" :active="route().current('talent.index')">TALENT MALL</NavLink>
        <NavLink :href="route('blog.index')" :active="route().current('blog.index')">BLOG</NavLink>
        <NavLink :href="route('contact-us.index')" :active="route().current('contact-us.index')">CONTACT US</NavLink>

        <!-- Account Dropdown -->
        <div v-if="user" class="relative group">
          <button class="text-white text-sm hover:text-yellow-400 flex items-center cursor-pointer focus:outline-none">
            <img v-if="user.profile_pic" :src="user.profile_pic" class="w-8 h-8 rounded-full mr-2 border-2 border-amber-400 object-cover"/>
            <span v-else class="w-8 h-8 rounded-full mr-2 bg-gray-700 flex items-center justify-center">
              <font-awesome-icon icon="user" />
            </span>
            <span>My Account</span>
            <font-awesome-icon icon="chevron-down" class="w-3 h-3 ml-2" />
          </button>
          <ul class="absolute top-full right-0 mt-2 bg-white text-black rounded-md shadow-lg p-2 w-56 z-20 hidden group-hover:block">
            <li><Link class="block px-4 py-2 text-sm hover:bg-gray-100 rounded" :href="manageProfileLink">Manage Public Profile</Link></li>
            <li v-if="user.role_id === 3"><Link class="block px-4 py-2 text-sm hover:bg-gray-100 rounded" :href="route('buyer.edit')">Account Info</Link></li>
            <li v-if="user.role_id === 3"><Link class="block px-4 py-2 text-sm hover:bg-gray-100 rounded" :href="route('buyer.billing.account')">Billing Account</Link></li>
            <li v-if="user.role_id === 3"><Link class="block px-4 py-2 text-sm hover:bg-gray-100 rounded" :href="route('buyer.changePassword')">Security</Link></li>
            <li v-if="user.role_id === 4"><Link class="block px-4 py-2 text-sm hover:bg-gray-100 rounded" :href="route('seller.edit')">Account Info</Link></li>
            <li v-if="user.role_id === 4"><Link class="block px-4 py-2 text-sm hover:bg-gray-100 rounded" :href="route('seller.changePassword')">Security</Link></li>
             <li><Link class="block px-4 py-2 text-sm hover:bg-gray-100 rounded" :href="route('user.delete-account')">Delete Account</Link></li>
            <li class="border-t border-gray-200 my-1"></li>
            <li><a class="block w-full text-left px-4 py-2 text-sm hover:bg-gray-100 rounded cursor-pointer" href="#" @click.prevent="logout">Logout</a></li>
          </ul>
        </div>
        
        <!-- Login/Register Buttons -->
        <div v-else class="flex items-center space-x-2">
            <Link :href="route('login')" class="px-4 py-2 text-sm text-white bg-red-600 hover:bg-red-700 rounded-full transition-colors">Login</Link>
            <Link :href="route('register')" class="px-4 py-2 text-sm text-black bg-amber-400 hover:bg-amber-500 rounded-full transition-colors">Register</Link>
        </div>

        <!-- Search -->
        <SearchDropdown />
      </div>
       <!-- Mobile Search (appears next to logo on mobile when menu is closed) -->
      <div class="md:hidden" v-if="!isMobileMenuOpen">
          <SearchDropdown />
      </div>
    </div>

    <!-- Mobile Menu -->
    <transition name="fade">
        <div v-if="isMobileMenuOpen" class="md:hidden bg-[#151829] absolute top-16 left-0 w-full p-4">
            <ul class="flex flex-col space-y-4">
                <li><NavLink :href="route('home')" :active="route().current('home')">HOME</NavLink></li>
                <li><NavLink :href="route('search.index')" :active="route().current('search.index')">STARR SEARCH</NavLink></li>
                <li><NavLink :href="route('social-buzz.index')" :active="route().current('social-buzz.index')">SOCIAL BUZZ</NavLink></li>
                <li><NavLink :href="route('talent.index')" :active="route().current('talent.index')">TALENT MALL</NavLink></li>
                <li><NavLink :href="route('blog.index')" :active="route().current('blog.index')">BLOG</NavLink></li>
                <li><NavLink :href="route('contact-us.index')" :active="route().current('contact-us.index')">CONTACT US</NavLink></li>

                <!-- Mobile Account Links -->
                <li v-if="user" class="border-t border-gray-700 pt-4">
                    <h3 class="text-gray-400 text-sm font-bold mb-2 px-4">My Account</h3>
                    <ul class="space-y-2">
                         <li><Link class="block px-4 py-2 text-sm hover:bg-gray-700 rounded" :href="manageProfileLink">Manage Public Profile</Link></li>
                        <li v-if="user.role_id === 3"><Link class="block px-4 py-2 text-sm hover:bg-gray-700 rounded" :href="route('buyer.edit')">Account Info</Link></li>
                        <li v-if="user.role_id === 3"><Link class="block px-4 py-2 text-sm hover:bg-gray-700 rounded" :href="route('buyer.billing.account')">Billing Account</Link></li>
                        <li v-if="user.role_id === 3"><Link class="block px-4 py-2 text-sm hover:bg-gray-700 rounded" :href="route('buyer.changePassword')">Security</Link></li>
                        <li v-if="user.role_id === 4"><Link class="block px-4 py-2 text-sm hover:bg-gray-700 rounded" :href="route('seller.edit')">Account Info</Link></li>
                        <li v-if="user.role_id === 4"><Link class="block px-4 py-2 text-sm hover:bg-gray-700 rounded" :href="route('seller.changePassword')">Security</Link></li>
                        <li><Link class="block px-4 py-2 text-sm hover:bg-gray-700 rounded" :href="route('user.delete-account')">Delete Account</Link></li>
                        <li><a class="block w-full text-left px-4 py-2 text-sm hover:bg-gray-700 rounded cursor-pointer" href="#" @click.prevent="logout">Logout</a></li>
                    </ul>
                </li>

                 <!-- Mobile Login/Register -->
                <li v-else class="border-t border-gray-700 pt-4 flex space-x-2">
                    <Link :href="route('login')" class="flex-1 text-center px-4 py-2 text-sm text-white bg-red-600 hover:bg-red-700 rounded-full transition-colors">Login</Link>
                    <Link :href="route('register')" class="flex-1 text-center px-4 py-2 text-sm text-black bg-amber-400 hover:bg-amber-500 rounded-full transition-colors">Register</Link>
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

// Components
import SearchDropdown from '../SearchDropdown.vue';
import NavLink from '../NavLink.vue'; // A new component for cleaner nav links

// --- State ---
const isMobileMenuOpen = ref(false);
const hasScrolled = ref(false);

// --- Composables ---
const page = usePage();

// --- Computed Properties ---
const user = computed(() => page.props.auth?.user || null);
const siteConfig = computed(() => page.props.site_config || {});

// Dynamically generate the correct profile link based on user role
const manageProfileLink = computed(() => {
  if (!user.value) return '#';
  return user.value.role_id === 4
    ? route('seller.public.profile')
    : route('buyer.public.profile');
});

// --- Methods ---
/**
 * Handles the logout process by submitting a hidden form.
 */
const logout = () => {
  const form = document.createElement('form');
  form.method = 'POST';
  form.action = route('logout');

  const token = document.createElement('input');
  token.type = 'hidden';
  token.name = '_token';
  token.value = page.props.csrf || '';

  form.appendChild(token);
  document.body.appendChild(form);
  form.submit();
};

/**
 * Updates the `hasScrolled` state based on window scroll position.
 */
const handleScroll = () => {
  hasScrolled.value = window.scrollY > 10;
};

// --- Lifecycle Hooks ---
onMounted(() => {
  window.addEventListener('scroll', handleScroll);
  handleScroll(); // Check scroll position on initial load
});

onBeforeUnmount(() => {
  window.removeEventListener('scroll', handleScroll);
});
</script>

<style scoped>
.fade-enter-active,
.fade-leave-active {
  transition: opacity 0.3s ease, transform 0.3s ease;
}

.fade-enter-from,
.fade-leave-to {
  opacity: 0;
  transform: translateY(-10px);
}
</style>
