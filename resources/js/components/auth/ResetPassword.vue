<template>
  <GuestLayout>
    <div
      class="auth-fixed auth-inset-0 auth-pointer-events-none auth-bg-[radial-gradient(ellipse_80%_80%_at_50%_-20%,rgba(49,152,220,0.15),rgba(10,14,20,0))]"
    ></div>
    <main class="auth-relative auth-z-10 auth-flex auth-min-h-screen auth-w-full auth-flex-col auth-items-center auth-justify-center auth-overflow-hidden auth-p-4 sm:auth-p-6">
      <div class="auth-absolute auth-inset-0 auth-z-0 auth-overflow-hidden auth-pointer-events-none">
        <div
          class="auth-h-full auth-w-full auth-scale-105 auth-bg-cover auth-bg-center auth-opacity-60 auth-blur-sm"
          style="background-image: url('https://lh3.googleusercontent.com/aida-public/AB6AXuBHcqpZNuJhb8hJ1Wjhp0R_tMeZwU2Ca-zpkLv-yV709dG_llaGhteRVEHXwsh0VbUdW0L546AhdWl320wv62rmJvAKWqwkxa4-i0LnLnKIr4FYZiCTipgdFje0WPjX_C0Y5vV2qhgUVH1igIzZA_v3eulTkJki7F4tAKT4cGWaTKFv_DrLlStL7qBt4EoZoB2gV_t1I5zx7vZlXvdFJFHJAfAU-XKKq3Q525K2__RbihXucGyNE_ZizA');"
        ></div>
        <div class="auth-absolute auth-inset-0 auth-bg-surface-container-lowest/50 auth-backdrop-blur-sm"></div>
        <div class="auth-absolute auth-inset-0 auth-bg-gradient-to-t auth-from-surface-container-lowest auth-via-surface-container-lowest/35 auth-to-transparent"></div>
      </div>

      <section
        class="auth-relative auth-z-10 auth-my-auto auth-w-full auth-max-w-[430px] auth-rounded-2xl auth-bg-surface-container-low/95 auth-p-6 auth-shadow-2xl auth-shadow-surface-container-lowest/90 auth-backdrop-blur-2xl sm:auth-p-9"
      >
        <div class="auth-mb-7 auth-flex auth-flex-col auth-items-center auth-text-center">
          <router-link to="/" class="auth-mb-5 auth-flex auth-items-center auth-gap-2.5">
            <span class="auth-flex auth-h-9 auth-w-9 auth-items-center auth-justify-center auth-rounded-lg auth-bg-primary-container auth-shadow-[0_0_16px_rgba(49,152,220,0.35)]">
              <span class="auth-text-[22px] auth-text-white-container bi bi-play-fill"></span>
            </span>
            <span class="auth-flex auth-items-center auth-font-bold auth-font-headline-md auth-text-headline-md auth-tracking-tight auth-text-on-surface">
              Movie<span class="auth-text-primary-container">Lover</span>
            </span>
          </router-link>
          <h1 class="auth-font-headline-lg-mobile auth-text-headline-lg-mobile auth-mb-1.5 auth-tracking-tight auth-text-on-surface sm:auth-font-headline-lg sm:auth-text-headline-lg">
            Create a new password
          </h1>
          <p class="auth-font-body-md auth-text-body-md auth-text-on-surface-variant">
            Choose a strong password for your account.
          </p>
        </div>

        <div
          v-if="successMessage"
          class="auth-mb-4 auth-rounded-lg auth-bg-primary-container/15 auth-p-3 auth-font-body-sm auth-text-body-sm auth-text-on-surface"
          role="status"
          aria-live="polite"
        >
          {{ successMessage }}
        </div>
        <p v-if="errorMessage" class="auth-mb-4 auth-font-body-sm auth-text-body-sm auth-text-error" role="alert">
          {{ errorMessage }}
        </p>

        <form class="auth-flex auth-w-full auth-flex-col auth-gap-4" @submit.prevent="submitForm">
          <div class="auth-flex auth-flex-col auth-gap-1.5">
            <label
              class="auth-pl-0.5 auth-font-label-md auth-text-label-md auth-text-on-surface-variant"
              for="yourPassword"
            >
              New password
            </label>
            <div
              class="auth-relative auth-flex auth-items-center auth-rounded-xl auth-bg-surface-container auth-transition-all auth-duration-200 focus-within:auth-bg-surface-container-high focus-within:auth-shadow-[0_0_0_2px_rgba(49,152,220,0.5)]"
            >
              <span class="auth-pointer-events-none auth-absolute auth-left-3.5 auth-flex auth-items-center auth-text-outline">
                <span class="auth-text-[19px] bi bi-lock"></span>
              </span>
              <input
                id="yourPassword"
                v-model="password"
                autocomplete="new-password"
                class="auth-h-11 auth-w-full auth-bg-transparent auth-pl-10 auth-pr-3.5 auth-font-body-md auth-text-body-md auth-text-on-surface placeholder:auth-text-outline-variant focus:auth-outline-none"
                minlength="6"
                name="password"
                placeholder="Enter your new password"
                type="password"
                required
              />
            </div>
            <p v-if="formErrors.password" class="auth-font-body-sm auth-text-body-sm auth-text-error" role="alert">
              {{ formErrors.password[0] }}
            </p>
          </div>

          <div class="auth-flex auth-flex-col auth-gap-1.5">
            <label
              class="auth-pl-0.5 auth-font-label-md auth-text-label-md auth-text-on-surface-variant"
              for="confirmPassword"
            >
              Confirm new password
            </label>
            <div
              class="auth-relative auth-flex auth-items-center auth-rounded-xl auth-bg-surface-container auth-transition-all auth-duration-200 focus-within:auth-bg-surface-container-high focus-within:auth-shadow-[0_0_0_2px_rgba(49,152,220,0.5)]"
            >
              <span class="auth-pointer-events-none auth-absolute auth-left-3.5 auth-flex auth-items-center auth-text-outline">
                <span class="auth-text-[19px] bi bi-shield-lock"></span>
              </span>
              <input
                id="confirmPassword"
                v-model="passwordConfirmation"
                autocomplete="new-password"
                class="auth-h-11 auth-w-full auth-bg-transparent auth-pl-10 auth-pr-3.5 auth-font-body-md auth-text-body-md auth-text-on-surface placeholder:auth-text-outline-variant focus:auth-outline-none"
                minlength="6"
                name="password_confirmation"
                placeholder="Confirm your new password"
                type="password"
                required
              />
            </div>
            <p
              v-if="formErrors.password_confirmation"
              class="auth-font-body-sm auth-text-body-sm auth-text-error"
              role="alert"
            >
              {{ formErrors.password_confirmation[0] }}
            </p>
          </div>

          <button
            class="auth-mt-1 auth-flex auth-h-12 auth-w-full auth-items-center auth-justify-center auth-gap-2 auth-rounded-xl auth-bg-primary-container auth-font-headline-sm auth-text-headline-sm auth-text-white auth-shadow-[0_8px_20px_-4px_rgba(49,152,220,0.45)] auth-transition-all hover:auth-brightness-110 active:auth-scale-[0.98] disabled:auth-cursor-not-allowed disabled:auth-opacity-60"
            type="submit"
            :disabled="isLoading"
          >
            <span>{{ isLoading ? 'Updating password...' : 'Reset password' }}</span>
            <span v-if="isLoading" class="auth-animate-spin auth-text-[18px] bi bi-arrow-repeat"></span>
            <span v-else class="auth-text-[18px] bi bi-arrow-right"></span>
          </button>
        </form>

        <div class="auth-mt-7 auth-border-t auth-border-surface-variant auth-pt-5 auth-text-center">
          <p class="auth-font-body-sm auth-text-body-sm auth-text-on-surface-variant">
            Remember your password?
            <router-link
              class="auth-ml-1 auth-font-label-lg auth-text-label-lg auth-font-semibold auth-text-primary hover:auth-text-secondary-fixed hover:auth-underline"
              to="/login"
            >
              Log in
            </router-link>
          </p>
        </div>
        <div class="auth-mt-6 auth-flex auth-items-center auth-justify-center auth-gap-2 auth-font-label-sm auth-text-label-sm auth-uppercase auth-tracking-wider auth-text-outline">
          <span class="auth-text-[16px] auth-text-tertiary bi bi-shield-check"></span>
          <span>Secure password update</span>
        </div>
      </section>
    </main>
  </GuestLayout>
</template>

<script>
import GuestLayout from "../layouts/GuestLayout.vue";
import axios from "axios";

export default {
  components: {
    GuestLayout,
  },
  data() {
    return {
      isLoading: false,
      password: "",
      passwordConfirmation: "",
      formErrors: {},
      successMessage: "",
      errorMessage: "",
    };
  },
  methods: {
    submitForm() {
      this.clearMessages(); // Clear previous messages
      this.isLoading = true;

      axios
        .post(`/api/reset-password/${this.$route.params.token}?email=${this.$route.query.email}`, {
          token: this.$route.params.token,
          email: this.$route.params.email,
          password: this.password,
          password_confirmation: this.passwordConfirmation,
        })
        .then((response) => {
          this.isLoading = false;
          // Check the status field in the response
          if (response.data.status) {
            // Success
            this.successMessage = response.data.message;
            // Clear password fields
            this.password = "";
            this.passwordConfirmation = "";
            // Redirect to the login page after a short delay
            setTimeout(() => {
              this.$router.push("/");
            }, 2000); // 2000 milliseconds delay (adjust as needed)
          } else {
            // Error
            this.errorMessage = response.data.message;
            // Set validation errors
            if (response.data.errors) {
              this.formErrors = response.data.errors;
            }
          }
        })
        .catch((error) => {
          this.isLoading = false

          // Handle error, show error messages, etc.
          if (error.response && error.response.data) {
            const { data } = error.response;
            if (data.errors) {
              this.formErrors = data.errors;
            }
            this.errorMessage = data.message || 'An error occurred';
          }
        })
        .finally(() => {
          this.isLoading = false;
        });
    },
    clearMessages() {
      // Clear success and error messages
      this.successMessage = "";
      this.errorMessage = "";
      this.formErrors = {};
    },
  },
};
</script>
