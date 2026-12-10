<template>
    <GuestLayout>
      <div
          class="auth-fixed auth-inset-0 auth-pointer-events-none auth-bg-[radial-gradient(ellipse_80%_80%_at_50%_-20%,rgba(49,152,220,0.15),rgba(10,14,20,0))]"
      ></div>
      <main class="auth-w-full auth-min-h-screen auth-relative auth-z-10 auth-flex auth-flex-col auth-items-center auth-justify-center">
          <div class="auth-flex auth-flex-col auth-w-full auth-min-h-screen auth-relative auth-items-center auth-justify-center auth-p-4 sm:auth-p-6 lg:auth-p-8">
              <!-- Dynamic Cinematic Dark Backdrop with Vignette -->
              <div class="auth-absolute auth-inset-0 auth-overflow-hidden auth-pointer-events-none auth-z-0">
                  <div
                      class="auth-w-full auth-h-full auth-bg-cover auth-bg-center auth-opacity-60 auth-scale-105 auth-filter auth-blur-sm"
                      data-alt="A cinematic action movie poster with a hero silhouetted in a neon-lit city at night"
                      style="
                          background-image: url(&quot;https://lh3.googleusercontent.com/aida-public/AB6AXuBHcqpZNuJhb8hJ1Wjhp0R_tMeZwU2Ca-zpkLv-yV709dG_llaGhteRVEHXwsh0VbUdW0L546AhdWl320wv62rmJvAKWqwkxa4-i0LnLnKIr4FYZiCTipgdFje0WPjX_C0Y5vV2qhgUVH1igIzZA_v3eulTkJki7F4tAKT4cGWaTKFv_DrLlStL7qBt4EoZoB2gV_t1I5zx7vZlXvdFJFHJAfAU-XKKq3Q525K2__RbihXucGyNE_ZizA&quot;);
                      "
                  ></div>
                  <!-- Dual Gradient Vignette for pure cinematic submersion -->
                  <div
                      class="auth-absolute auth-inset-0 auth-bg-gradient-to-t auth-from-surface-container-lowest auth-via-surface-container-lowest/45 auth-to-surface-container-lowest/30"
                  ></div>
                  <div
                      class="auth-absolute auth-inset-0 auth-bg-[radial-gradient(circle_at_center,transparent_0%,rgba(10,14,20,0.5)_80%)]"
                  ></div>
              </div>
              <!-- Registration Glass Card -->
              <div
                  class="auth-relative auth-z-10 auth-w-full auth-max-w-[480px] auth-bg-surface-container-low/95 auth-backdrop-blur-xl auth-rounded-xl auth-shadow-2xl auth-p-6 sm:auth-p-8 md:auth-p-10 auth-flex auth-flex-col auth-items-center"
              >
                  <!-- MovieLover Branding Badge -->
                  <div class="auth-flex auth-items-center auth-gap-space-sm auth-mb-4">
                      <router-link to="/" class="auth-flex auth-items-center auth-gap-2.5">
                          <div
                              class="auth-w-9 auth-h-9 auth-rounded-lg auth-bg-primary-container auth-flex auth-items-center auth-justify-center auth-shadow-[0_0_16px_rgba(49,152,220,0.35)] group-hover:auth-scale-105 auth-transition-transform"
                          >
                              <span class="auth-text-white-container auth-text-[22px] bi bi-play-fill"></span>
                          </div>
                          <span
                              class="auth-font-headline-md auth-text-headline-md auth-tracking-tight auth-text-on-surface auth-flex auth-items-center auth-font-bold"
                          >
                              Movie<span class="auth-text-primary-container">Lover</span>
                          </span>
                      </router-link>
                  </div>
                  <!-- Title and Value Proposition -->
                  <div class="auth-text-center auth-mb-6">
                      <h1 class="auth-font-headline-sm auth-text-headline-sm auth-text-on-surface auth-font-semibold auth-tracking-tight">
                          Create your account
                      </h1>
                      <p class="auth-font-body-sm auth-text-body-sm auth-text-on-surface-variant auth-mt-1">
                          Start streaming blockbusters in 4K HDR
                      </p>
                  </div>
                  <!-- Registration Form -->
                  <form class="auth-w-full auth-flex auth-flex-col auth-gap-4" id="registerForm" @submit.prevent="register">
                      <p
                          v-if="errorMessage && !hasFieldErrors()"
                          class="auth-text-error auth-font-body-sm auth-text-body-sm"
                          role="alert"
                      >
                          {{ errorMessage }}
                      </p>
                      <!-- Field: Full Name -->
                      <div class="auth-flex auth-flex-col auth-gap-1.5">
                          <label
                              class="auth-font-label-sm auth-text-label-sm auth-uppercase auth-tracking-wider auth-text-on-surface-variant auth-flex auth-items-center auth-gap-1"
                              for="fullName"
                          >
                              Full Name
                          </label>
                          <div class="auth-relative auth-flex auth-items-center">
                              <span
                                  class="auth-absolute auth-left-3.5 auth-text-outline auth-text-[20px] auth-pointer-events-none bi bi-person"
                              ></span>
                              <input
                                  class="auth-w-full auth-h-11 auth-pl-11 auth-pr-4 auth-bg-surface-container auth-rounded-lg auth-font-body-md auth-text-body-md auth-text-on-surface placeholder:auth-text-outline-variant focus:auth-outline-none focus:auth-bg-surface-variant auth-transition-all auth-shadow-inner"
                                  id="fullName"
                                  v-model="formData.name"
                                  placeholder="Enter your name"
                                  type="text"
                              />
                          </div>
                          <p
                              v-for="(message, index) in fieldErrors('name', 'first_name')"
                              :key="`name-error-${index}`"
                              class="auth-text-error auth-font-body-sm auth-text-body-sm"
                              role="alert"
                          >
                              {{ message }}
                          </p>
                      </div>
                      <!-- Field: Username -->
                      <div class="auth-flex auth-flex-col auth-gap-1.5">
                          <label
                              class="auth-font-label-sm auth-text-label-sm auth-uppercase auth-tracking-wider auth-text-on-surface-variant auth-flex auth-items-center auth-gap-1"
                              for="username"
                          >
                              Username
                          </label>
                          <div class="auth-relative auth-flex auth-items-center">
                              <span
                                  class="auth-absolute auth-left-3.5 auth-text-outline auth-text-[20px] auth-pointer-events-none bi bi-at"
                              ></span>
                              <input
                                  class="auth-w-full auth-h-11 auth-pl-11 auth-pr-4 auth-bg-surface-container auth-rounded-lg auth-font-body-md auth-text-body-md auth-text-on-surface placeholder:auth-text-outline-variant focus:auth-outline-none focus:auth-bg-surface-variant auth-transition-all auth-shadow-inner"
                                  id="username"
                                  v-model="formData.username"
                                  placeholder="Choose a username"
                                  type="text"
                                  autocomplete="username"
                                  required
                              />
                          </div>
                          <p
                              v-for="(message, index) in fieldErrors('username')"
                              :key="`username-error-${index}`"
                              class="auth-text-error auth-font-body-sm auth-text-body-sm"
                              role="alert"
                          >
                              {{ message }}
                          </p>
                      </div>
                      <!-- Field: Email / Mobile -->
                      <div class="auth-flex auth-flex-col auth-gap-1.5">
                          <label
                              class="auth-font-label-sm auth-text-label-sm auth-uppercase auth-tracking-wider auth-text-on-surface-variant auth-flex auth-items-center auth-gap-1"
                              for="identifier"
                          >
                              Email Address
                          </label>
                          <div class="auth-relative auth-flex auth-items-center">
                              <span
                                  class="auth-absolute auth-left-3.5 auth-text-outline auth-text-[20px] auth-pointer-events-none bi bi-envelope"
                              ></span>
                              <input
                                  class="auth-w-full auth-h-11 auth-pl-11 auth-pr-4 auth-bg-surface-container auth-rounded-lg auth-font-body-md auth-text-body-md auth-text-on-surface placeholder:auth-text-outline-variant focus:auth-outline-none focus:auth-bg-surface-variant auth-transition-all auth-shadow-inner"
                                  id="identifier"
                                  v-model="formData.email"
                                  placeholder="Enter your email address"
                                  type="text"
                              />
                          </div>
                          <p
                              v-for="(message, index) in fieldErrors('email', 'identifier')"
                              :key="`email-error-${index}`"
                              class="auth-text-error auth-font-body-sm auth-text-body-sm"
                              role="alert"
                          >
                              {{ message }}
                          </p>
                      </div>
                      <!-- Field: Password -->
                      <div class="auth-flex auth-flex-col auth-gap-1.5">
                          <label
                              class="auth-font-label-sm auth-text-label-sm auth-uppercase auth-tracking-wider auth-text-on-surface-variant auth-flex auth-items-center auth-justify-between"
                              for="password"
                          >
                              <span>Password</span>
                              <span class="auth-text-tertiary auth-font-label-sm auth-text-label-sm auth-lowercase auth-opacity-90">min. 8 chars</span>
                          </label>
                          <div class="auth-relative auth-flex auth-items-center">
                              <span
                                  class="auth-absolute auth-left-3.5 auth-text-outline auth-text-[20px] auth-pointer-events-none bi bi-lock"
                              ></span>
                              <input
                                  class="auth-w-full auth-h-11 auth-pl-11 auth-pr-11 auth-bg-surface-container auth-rounded-lg auth-font-body-md auth-text-body-md auth-text-on-surface placeholder:auth-text-outline-variant focus:auth-outline-none focus:auth-bg-surface-variant auth-transition-all auth-shadow-inner"
                                  id="password"
                                  v-model="formData.password"
                                  placeholder="Create a password"
                                  type="password"
                              />
                              <button
                                  class="auth-absolute auth-right-3 auth-text-outline hover:auth-text-on-surface auth-transition-colors auth-p-1 auth-flex auth-items-center auth-justify-center"
                                  id="togglePassBtn"
                                  onclick="const p = document.getElementById('password'); const icon = document.getElementById('passIcon'); const show = p.type === 'password'; p.type = show ? 'text' : 'password'; icon.classList.toggle('bi-eye', show); icon.classList.toggle('bi-eye-slash', !show);"
                                  type="button"
                              >
                                  <span class="auth-text-[18px] bi bi-eye-slash" id="passIcon"></span>
                              </button>
                          </div>
                          <p
                              v-for="(message, index) in passwordFieldErrors()"
                              :key="`password-error-${index}`"
                              class="auth-text-error auth-font-body-sm auth-text-body-sm"
                              role="alert"
                          >
                              {{ message }}
                          </p>
                      </div>
                      <!-- Field: Confirm Password -->
                      <div class="auth-flex auth-flex-col auth-gap-1.5">
                          <label
                              class="auth-font-label-sm auth-text-label-sm auth-uppercase auth-tracking-wider auth-text-on-surface-variant"
                              for="confirmPassword"
                          >
                              Confirm Password
                          </label>
                          <div class="auth-relative auth-flex auth-items-center">
                              <span
                                  class="auth-absolute auth-left-3.5 auth-text-outline auth-text-[20px] auth-pointer-events-none bi bi-patch-check"
                              ></span>
                              <input
                                  class="auth-w-full auth-h-11 auth-pl-11 auth-pr-11 auth-bg-surface-container auth-rounded-lg auth-font-body-md auth-text-body-md auth-text-on-surface placeholder:auth-text-outline-variant focus:auth-outline-none focus:auth-bg-surface-variant auth-transition-all auth-shadow-inner"
                                  id="confirmPassword"
                                  v-model="formData.password_confirmation"
                                  placeholder="Confirm your password"
                                  type="password"
                              />
                              <button
                                  class="auth-absolute auth-right-3 auth-text-outline hover:auth-text-on-surface auth-transition-colors auth-p-1 auth-flex auth-items-center auth-justify-center"
                                  id="toggleConfirmPassBtn"
                                  onclick="const p = document.getElementById('confirmPassword'); const icon = document.getElementById('confirmPassIcon'); const show = p.type === 'password'; p.type = show ? 'text' : 'password'; icon.classList.toggle('bi-eye', show); icon.classList.toggle('bi-eye-slash', !show);"
                                  type="button"
                              >
                                  <span class="auth-text-[18px] bi bi-eye-slash" id="confirmPassIcon"
                                      ></span
                                  >
                              </button>
                          </div>
                          <p
                              v-for="(message, index) in confirmationFieldErrors()"
                              :key="`confirmation-error-${index}`"
                              class="auth-text-error auth-font-body-sm auth-text-body-sm"
                              role="alert"
                          >
                              {{ message }}
                          </p>
                      </div>
                      <!-- Terms & Conditions Consent -->
                      <label class="auth-flex auth-items-start auth-gap-2.5 auth-mt-1 auth-cursor-pointer auth-select-none auth-group">
                          <input
                              checked=""
                              class="auth-mt-1 auth-h-4 auth-w-4 auth-rounded auth-bg-surface-container auth-text-primary-container focus:auth-ring-0 focus:auth-outline-none auth-accent-primary-container auth-cursor-pointer"
                              id="termsCheckbox"
                              required=""
                              type="checkbox"
                          />
                          <span
                              class="auth-font-body-sm auth-text-body-sm auth-text-on-surface-variant group-hover:auth-text-on-surface auth-transition-colors auth-leading-snug"
                          >
                              I agree to the
                              <router-link class="auth-text-primary hover:auth-underline" to="/legal/terms">Terms of Service</router-link>,
                              <router-link class="auth-text-primary hover:auth-underline" to="/legal/licensing">Content Licensing Policy</router-link> and
                              <router-link class="auth-text-primary hover:auth-underline" to="/legal/privacy">Privacy Statement</router-link>.
                          </span>
                      </label>
                      <!-- Primary Action CTA -->
                      <button
                          class="auth-mt-3 auth-w-full auth-h-12 auth-rounded-full auth-bg-gradient-to-r auth-from-primary-container auth-via-primary-container auth-to-secondary-container auth-text-white auth-font-label-lg auth-text-label-lg auth-flex auth-items-center auth-justify-center auth-gap-2 auth-shadow-lg auth-shadow-primary-container/25 hover:auth-shadow-primary-container/40 active:auth-scale-[0.99] auth-transition-all auth-duration-200"
                          id="submitBtn"
                          type="submit"
                          :disabled="isSubmitting"
                      >
                          <span>{{ isSubmitting ? 'Registering...' : 'Register' }}</span>
                          <span class="auth-text-[18px] bi bi-arrow-right"></span>
                      </button>
                  </form>
                  <!-- Social / Secondary Sign-Up Options Separator -->
                  <div class="auth-relative auth-w-full auth-my-6 auth-flex auth-items-center auth-justify-center">
                      <div class="auth-absolute auth-inset-0 auth-flex auth-items-center">
                          <div class="auth-w-full auth-bg-surface-variant auth-h-[1px]"></div>
                      </div>
                      <span
                          class="auth-relative auth-bg-surface-container-low auth-px-3 auth-font-label-sm auth-text-label-sm auth-text-outline auth-uppercase auth-tracking-wider"
                      >
                          Instant Access
                      </span>
                  </div>
                  <!-- Footer Prompt -->
                  <div class="auth-text-center">
                      <p class="auth-font-body-md auth-text-body-md auth-text-on-surface-variant">
                          Already have an account?
                          <router-link
                              class="auth-text-primary auth-font-semibold hover:auth-text-secondary hover:auth-underline auth-transition-colors auth-ml-1"
                              to="/login"
                          >
                              Login
                          </router-link>
                      </p>
                  </div>
                  <!-- Security & Quality Trust Badges -->
                  <div class="auth-mt-8 auth-pt-4 auth-w-full auth-flex auth-items-center auth-justify-center auth-gap-4 auth-text-on-surface-variant/60">
                      <div class="auth-flex auth-items-center auth-gap-1.5 auth-font-label-sm auth-text-label-sm auth-uppercase auth-tracking-wider">
                          <span class="auth-text-[16px] auth-text-tertiary bi bi-lock"></span>
                          <span>256-bit Encrypted</span>
                      </div>
                      <div class="auth-w-1 auth-h-1 auth-rounded-full auth-bg-outline-variant"></div>
                      <div class="auth-flex auth-items-center auth-gap-1.5 auth-font-label-sm auth-text-label-sm auth-uppercase auth-tracking-wider">
                          <span class="auth-text-[16px] auth-text-primary bi bi-badge-hd"></span>
                          <span>Ultra HD Stream</span>
                      </div>
                  </div>
              </div>
          </div>
      </main>
    </GuestLayout>
  </template>

  <script>
  import GuestLayout from '../layouts/GuestLayout.vue';
  import axios from 'axios';
  import { toast } from 'vue3-toastify';

  export default {
    components: {
      GuestLayout,
    },
    data() {
      return {
        formData: {
          name: '',
          username: '',
          email: '',
          password: '',
          password_confirmation: '',
        },
        errors: {},
        successMessage: '',
        errorMessage: '',
        isSubmitting: false,
      };
    },
    methods: {
      async register() {
        this.successMessage = '';
        this.errorMessage = '';
        this.errors = {};
        this.isSubmitting = true;

        try {
          const response = await axios.post('/api/register', this.formData);
          this.successMessage = response.data.message || 'User registered successfully.';
          toast.success(this.successMessage);
          await this.$router.push('/login');
        } catch (error) {
          const data = error.response && error.response.data;
          this.errors = data && data.errors ? data.errors : {};
          this.errorMessage = (data && data.message) || 'Unable to register. Please try again.';

          const validationMessages = Object.values(this.errors).flat();
          if (validationMessages.length) {
            validationMessages.forEach(message => toast.error(message));
          } else {
            toast.error(this.errorMessage);
          }
        } finally {
          this.isSubmitting = false;
        }
      },
      clearMessages() {
        // Clear success and error messages
        this.successMessage = '';
        this.errorMessage = '';
      },
      isValidationError(message) {
        // Check if the error message contains a validation keyword
        return message.toLowerCase().includes('validation');
      },
      fieldErrors(...fields) {
        return fields.flatMap(field => {
          const messages = this.errors[field];
          return messages ? (Array.isArray(messages) ? messages : [messages]) : [];
        });
      },
      passwordFieldErrors() {
        return this.fieldErrors('password').filter(message => !/confirm/i.test(message));
      },
      confirmationFieldErrors() {
        return [
          ...this.fieldErrors('password_confirmation'),
          ...this.fieldErrors('password').filter(message => /confirm/i.test(message)),
        ];
      },
      hasFieldErrors() {
        return [
          ...this.fieldErrors('name', 'first_name'),
          ...this.fieldErrors('username'),
          ...this.fieldErrors('email', 'identifier'),
          ...this.passwordFieldErrors(),
          ...this.confirmationFieldErrors(),
        ].length > 0;
      },
    },
  };
  </script>
