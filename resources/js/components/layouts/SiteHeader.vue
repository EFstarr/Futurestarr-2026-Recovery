<template>
  <nav class="fixed top-0 left-0 right-0 z-50 transition-all duration-300">
    <div class="container mx-auto px-4 flex items-center justify-between h-16">
      <div class="flex items-center">
        <button
          class="flex flex-col justify-center items-center mr-4 md:hidden"
          @click="isMobileMenuOpen = !isMobileMenuOpen"
        >
          <span class="w-6 h-0.5 bg-white mb-1"></span>
          <span class="w-6 h-0.5 bg-white mb-1"></span>
          <span class="w-6 h-0.5 bg-white"></span>
        </button>
        <a :href="'/'" :class="user ? 'text-white font-bold' : 'text-white'">
          <img
            class="h-10 cursor-pointer"
            :src="siteConfig.logo || '/assets/images/futurelogo.png'"
            :class="user ? 'mt-1' : 'ml-2'"
            alt="futurestarr logo"
          />
        </a>
      </div>

      <!-- Nav Items -->
      <div class="hidden md:flex items-center space-x-4 bg-black rounded-full pl-4">
        <Link
          :class="[
            'text-sm hover:text-yellow-400 transition-all duration-200 cursor-pointer',
            currentRoute === 'home' ? 'text-amber-400' : 'text-white'
          ]"
          href="/"
        >
          HOME
        </Link>

        <a
          :class="[
            'text-sm hover:text-yellow-400 transition-all duration-200 cursor-pointer',
            currentRoute === 'search.index' ? 'text-amber-400' : 'text-white'
          ]"
          :href="route('search.index')"
        >
          STARR SEARCH
        </a>

        <a
          :class="[
            'text-sm hover:text-yellow-400 transition-all duration-200 cursor-pointer',
            currentRoute === 'talent.index' ? 'text-amber-400' : 'text-white'
          ]"
          :href="route('talent.index')"
        >
          TALENT MALL
        </a>

        <a
          :class="[
            'text-sm hover:text-yellow-400 transition-all duration-200 cursor-pointer',
            (currentRoute === 'blog.index' || currentRoute === 'blog.detailed') ? 'text-amber-400' : 'text-white'
          ]"
          :href="route('blog.index')"
        >
          BLOG
        </a>

        <!-- Account Dropdown -->
        <div v-if="user && user.role_id !== 1" class="relative group">
          <button class="text-white text-sm hover:text-yellow-400 flex items-center cursor-pointer">
            <img v-if="user.profile_pic" :src="user.profile_pic" class="w-6 h-6 rounded-full mr-2" />
            My Account
            <svg class="w-4 h-4 ml-1" fill="currentColor" viewBox="0 0 20 20">
              <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414L10 13.414 5.293 8.707a1 1 0 010-1.414z" clip-rule="evenodd" />
            </svg>
          </button>
          <ul class="absolute top-full left-0 bg-white text-black rounded-md shadow-md p-2 w-48 z-10 hidden group-hover:block">
            <li><a class="block py-1 hover:bg-gray-100 cursor-pointer" :href="manageProfileLink">Manage Public Profile</a></li>
            <li><a class="block py-1 hover:bg-gray-100 cursor-pointer" :href="route('user.delete-account')">Delete Account</a></li>
            <li v-if="user.role_id === 3"><a class="block py-1 hover:bg-gray-100 cursor-pointer" :href="route('buyer.edit')">Account Info</a></li>
            <li v-if="user.role_id === 3"><a class="block py-1 hover:bg-gray-100 cursor-pointer" :href="route('buyer.billing.account')">Billing Account</a></li>
            <li v-if="user.role_id === 3"><a class="block py-1 hover:bg-gray-100 cursor-pointer" :href="route('buyer.changePassword')">Security</a></li>
            <li v-if="user.role_id === 4"><a class="block py-1 hover:bg-gray-100 cursor-pointer" :href="route('seller.edit')">Account Info</a></li>
            <li v-if="user.role_id === 4"><a class="block py-1 hover:bg-gray-100 cursor-pointer" :href="route('seller.changePassword')">Security</a></li>
            <li><a class="block py-1 hover:bg-gray-100 cursor-pointer" href="#" @click.prevent="logout">Logout</a></li>
          </ul>
        </div>

        <!-- Contact -->
        <a class="text-sm hover:text-yellow-400 transition-all duration-200 cursor-pointer" :href="route('contact-us.index')">
          CONTACT US
        </a>

        <SearchDropdown class="-mr-1">
          <template #input="{ query, handleFocus, debouncedSearch }">
            <div class="w-[220px] bg-amber-400 pl-8 pr-6 py-4 rounded-full flex items-center">
              <input
                type="text"
                :value="query"
                @focus="handleFocus"
                @keydown.enter.prevent
                @input="(e) => debouncedSearch(e.target.value)"
                placeholder="Search"
                autocomplete="off"
                class="w-full outline-none"
                ref="searchInput"
              />
              <font-awesome-icon icon="fa-magnifying-glass" class="text-white cursor-pointer" @click="debouncedSearch(searchInput.value)" />
            </div>
          </template>
        </SearchDropdown>
      </div>
    </div>
  </nav>
</template>
