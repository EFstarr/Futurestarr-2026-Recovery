<template>
    <div class="flex flex-col md:flex-row bg-[#050223] text-white rounded-lg overflow-hidden w-full max-w-4xl shadow-2xl">
        <div class="flex-1 p-8 md:p-12 flex flex-col justify-center">
            <h3 class="text-3xl font-bold mb-8 text-center md:text-left">Login</h3>

            <form @submit.prevent="submit" class="space-y-6">
                <Alert v-if="hasErrors && errors.email" type="error" :message="errors.email" />

                <div class="flex items-center bg-white text-black rounded-lg overflow-hidden shadow-sm">
                      <span class="bg-[#ff503f] px-4 py-3 text-white flex items-center justify-center min-w-[3rem]">
                        <font-awesome-icon icon="user" />
                      </span>
                    <input
                            v-model="form.email"
                            type="text"
                            placeholder="Username or Email"
                            required
                            class="w-full px-4 py-3 outline-none placeholder-gray-500"
                    />
                </div>

                <div class="flex items-center bg-white text-black rounded-lg overflow-hidden shadow-sm">
                  <span class="bg-[#ff503f] px-4 py-3 text-white flex items-center justify-center min-w-[3rem]">
                      <font-awesome-icon icon="lock" />
                  </span>

                    <input
                            :type="showPassword ? 'text' : 'password'"
                            v-model="form.password"
                            placeholder="Password"
                            required
                            class="w-full px-4 py-3 outline-none placeholder-gray-500"
                    />
                    <button
                            type="button"
                            @click="showPassword = !showPassword"
                            class="px-4 text-gray-500 hover:text-gray-700 focus:outline-none"
                    >
                        <font-awesome-icon :icon="showPassword ? 'eye-slash' : 'eye'" />
                    </button>
                </div>

                <div class="flex justify-between items-center text-sm">
                    <label class="flex items-center space-x-2 cursor-pointer">
                        <input type="checkbox" v-model="form.remember" class="rounded text-[#ff503f] focus:ring-[#ff503f]"/>
                        <span class="text-gray-300">Remember Password</span>
                    </label>

                    <a
                            v-if="route().has('password.request')"
                            :href="route('password.request')"
                            class="text-[#ff503f] hover:text-[#ff7b6e] transition-colors"
                    >
                        Forgot Password?
                    </a>
                </div>

                <button
                        type="submit"
                        class="bg-[#ff503f] hover:bg-[#e04333] text-white w-full py-3 rounded-lg font-bold uppercase tracking-wide transition-transform active:scale-95 shadow-lg"
                        :disabled="form.processing"
                >
                    Log In
                </button>
            </form>

            <div class="mt-10 text-center">
                <p class="mb-4 text-gray-400 text-sm">Sign In with</p>
                <div class="flex justify-center gap-4">
                    <a v-if="route().has('social.login')" :href="route('social.login', 'facebook')"
                       class="bg-[#3b5998] hover:bg-[#2d4373] text-white font-bold py-2 px-4 rounded flex items-center gap-2 transition-colors">
                        <font-awesome-icon :icon="['fab', 'facebook-f']" /> Facebook
                    </a>
                    <a v-if="route().has('social.login')" :href="route('social.login', 'linkedin')"
                       class="bg-[#0077b5] hover:bg-[#005582] text-white font-bold py-2 px-4 rounded flex items-center gap-2 transition-colors">
                        <font-awesome-icon :icon="['fab', 'linkedin-in']" /> LinkedIn
                    </a>
                </div>
            </div>
        </div>

        <div class="hidden md:block md:w-1/2 relative">
            <div class="absolute inset-0 bg-black/30 z-10"></div>
            <img
                    :src="news21Image"
                    alt="Login Visual"
                    class="h-full w-full object-cover"
            />
        </div>
    </div>
</template>

<script setup>
import { computed, ref, reactive } from 'vue';
import { router, usePage } from '@inertiajs/vue3';
import route from 'ziggy-js'; // Fixed import
import news21Image from '@images/webp/news-21.webp';
import Alert from '@/components/ui/Alert.vue';
import { FontAwesomeIcon } from '@fortawesome/vue-fontawesome';

const page = usePage();

const form = reactive({
    email: '',
    password: '',
    remember: false,
    processing: false
});

const showPassword = ref(false);

const errors = computed(() => page.props.errors || {});
const hasErrors = computed(() => Object.keys(errors.value).length > 0);

const submit = () => {
    form.processing = true;
    router.post(route('login'), form, {
        onFinish: () => form.processing = false,
    });
};
</script>
