<template>
    <div class="bg-white min-h-screen py-10 flex items-center justify-center">
        <div class="max-w-4xl w-full bg-gray-50 rounded-lg shadow-xl overflow-hidden flex flex-col md:flex-row">
            
            <div class="bg-gradient-to-b from-[#FF503F] to-[#010134] text-white p-10 md:w-1/3 text-center flex flex-col justify-center items-center">
                <h2 class="text-3xl font-black uppercase tracking-wide mb-4">Welcome</h2>
                <p class="text-base mb-8 leading-relaxed opacity-90">
                    You are about to gain access to some of the best undiscovered Talent in the world.
                </p>
                <Link :href="route('login')" class="px-8 py-3 bg-white text-[#010134] font-bold rounded-full shadow-md hover:bg-gray-100 transition-colors">
                    Login
                </Link>
            </div>

            <div class="md:w-2/3 p-8 md:p-12">
                <h1 class="text-2xl font-bold text-gray-800 text-center mb-6">Create Account</h1>

                <div class="flex justify-center mb-8 space-x-4">
                    <button
                        :class="tab === 'buyer' ? activeTabClass : inactiveTabClass"
                        @click="tab = 'buyer'"
                    >
                        Buyer
                    </button>
                    <button
                        :class="tab === 'seller' ? activeTabClass : inactiveTabClass"
                        @click="tab = 'seller'"
                    >
                        Seller
                    </button>
                </div>

                <form v-if="tab === 'buyer'" @submit.prevent="submit('buyer')" class="space-y-4">
                    <input type="hidden" name="role_id" :value="3" />
                    
                    <RegisterFields v-model="form" :errors="errors" />

                    <div class="text-center mt-6">
                        <button type="submit" class="w-full bg-red-600 text-white font-bold py-3 px-6 rounded-lg hover:bg-red-700 transition-colors shadow-lg" :disabled="form.processing">
                            Register as Buyer
                        </button>
                    </div>
                </form>

                <form v-if="tab === 'seller'" @submit.prevent="submit('seller')" class="space-y-4">
                    <input type="hidden" name="role_id" :value="4" />
                    
                    <RegisterFields v-model="form" :errors="errors" />

                    <div class="text-center mt-6">
                        <button type="submit" class="w-full bg-green-600 text-white font-bold py-3 px-6 rounded-lg hover:bg-green-700 transition-colors shadow-lg" :disabled="form.processing">
                            Create Talent Account
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</template>

<script setup>
import { ref, reactive } from 'vue';
import { router, usePage, Link } from '@inertiajs/vue3';
import route from 'ziggy-js'; // Fixed import
import AppLayout from '@/Layouts/AppLayout.vue';
import RegisterFields from '@/components/auth/RegisterFields.vue'; // Adjust path if needed

// Use the main layout
defineOptions({ layout: AppLayout });

const tab = ref('buyer');
const props = defineProps({ errors: Object });

const form = reactive({
    first_name: '', // Changed to match DB column (usually snake_case in Laravel)
    last_name: '',
    username: '',
    email: '',
    password: '',
    password_confirmation: '',
    // cap: '' // Captcha field (add logic if needed)
});

function submit(role) {
    const roleId = role === 'buyer' ? 3 : 4;
    
    router.post(route('register'), { 
        ...form, 
        role_id: roleId 
    });
}

const activeTabClass = 'px-8 py-2 font-bold rounded-full bg-[#010134] text-white shadow-md transition-all';
const inactiveTabClass = 'px-8 py-2 font-bold rounded-full bg-white text-[#010134] border border-gray-300 hover:bg-gray-50 transition-all';
</script>