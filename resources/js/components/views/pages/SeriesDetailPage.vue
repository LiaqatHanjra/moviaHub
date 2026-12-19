<template>
  <AppLayout>
    <Header />
    <main class="mv-w-full mv-pt-28 mv-xl-pt-16 mv-bg-surface-container-lowest min-vh-100">
      <div class="mv-w-full mv-px-margin-mobile mv-sm-px-margin mv-py-space-lg mv-max-w-7xl mx-auto">
        <p v-if="isLoading" class="mv-py-space-xl mv-text-on-surface-variant">Loading series details...</p>
        <div v-else-if="errorMessage" class="mv-py-space-xl" role="alert">
          <p class="mv-text-on-surface-variant">{{ errorMessage }}</p>
          <router-link to="/home" class="mv-text-primary">Back to home</router-link>
        </div>
        <div v-else-if="series" class="d-flex flex-column mv-gap-space-xl">
          <nav aria-label="Breadcrumb" class="d-flex align-items-center mv-gap-space-xs mv-text-on-surface-variant">
            <router-link to="/home" class="mv-hover-text-primary">Home</router-link>
            <span class="bi bi-chevron-right" aria-hidden="true"></span>
            <span class="mv-text-primary">{{ series.name }}</span>
          </nav>
          <ContentDetailHero :item="series">
            <template #actions>
              <div class="detail-actions">
                <span v-if="needsPurchase" class="detail-price">
                  {{ formatMoney(series.rental_price, series.currency) }}
                </span>
                <!-- <button
                  v-if="needsPurchase"
                  type="button"
                  class="detail-action detail-action-primary"
                  @click="goToPayment"
                >
                  Buy now
                </button> -->
                <button
                  v-if="needsPurchase"
                  type="button"
                  class="detail-action detail-action-secondary"
                  :disabled="isPurchasing"
                  @click="purchaseWithWallet"
                >
                  {{ isPurchasing ? 'Processing...' : 'Use wallet' }}
                </button>
                <router-link
                  v-else-if="firstEpisode"
                  :to="episodeLink(firstEpisode)"
                  class="detail-action detail-action-primary"
                >
                  <span class="bi bi-play-fill"></span>
                  Watch series
                </router-link>
              </div>
              <p v-if="purchaseError" class="mv-text-error" role="alert">{{ purchaseError }}</p>
              <p v-if="series.is_purchased" class="mv-text-tertiary mv-font-label-md mv-text-label-md">
                This series is in your library.
              </p>
            </template>
          </ContentDetailHero>
          <section class="d-flex flex-column mv-gap-space-md">
            <h2 class="mv-font-headline-md mv-text-headline-md mv-font-bold mv-text-on-surface">Episodes</h2>
            <p v-if="!series.episodes || !series.episodes.length" class="mv-text-on-surface-variant">No episodes available.</p>
            <div v-else class="d-grid mv-grid-cols-2 mv-sm-grid-cols-3 mv-md-grid-cols-4 mv-lg-grid-cols-6 mv-gap-gutter-mobile mv-sm-gap-gutter">
              <component
                :is="canWatch ? 'router-link' : 'div'"
                v-for="episode in series.episodes"
                :key="episode.id"
                v-bind="canWatch ? { to: episodeLink(episode) } : {}"
                class="mv-group d-flex flex-column mv-bg-surface-container-low mv-rounded-xl overflow-hidden mv-hover-bg-surface-container mv-hover-ntranslate-y-1p5 mv-transition-all mv-duration-300 mv-shadow-md text-decoration-none"
              >
                <div class="mv-relative mv-aspect-bc11a5 mv-w-full overflow-hidden mv-bg-surface-container-high">
                  <img class="mv-w-full h-100 mv-object-cover mv-group-hover-scale-105 mv-transition-transform mv-duration-500"
                    :src="episode.poster_image || series.poster_image || series.thumbnail_image || '/frontend/favicon.png'"
                    :alt="`${episode.name} poster`" />
                  <span class="episode-play-icon bi bi-play-fill" aria-hidden="true"></span>
                </div>
                <div class="mv-p-space-sm">
                  <h3 class="mv-font-title-md mv-text-title-md mv-font-bold mv-text-on-surface">{{ episode.name }}</h3>
                  <p v-if="episode.episode_number" class="mv-font-body-sm mv-text-body-sm mv-text-on-surface-variant mb-0">
                    Episode {{ episode.episode_number }}
                  </p>
                </div>
              </component>
            </div>
          </section>
          <section class="d-flex flex-column mv-gap-space-md">
            <h2 class="mv-font-headline-md mv-text-headline-md mv-font-bold mv-text-on-surface">
              {{ series.more_items_are_similar ? 'Similar TV shows' : 'More TV shows' }}
            </h2>
            <p v-if="!series.more_items || !series.more_items.length" class="mv-text-on-surface-variant">No other TV shows available.</p>
            <div v-else class="d-grid mv-grid-cols-2 mv-sm-grid-cols-3 mv-md-grid-cols-4 mv-lg-grid-cols-6 mv-gap-gutter-mobile mv-sm-gap-gutter">
              <router-link v-for="item in series.more_items" :key="item.id" :to="`/series/${item.id}`"
                class="mv-bg-surface-container-low mv-rounded-xl overflow-hidden mv-shadow-md text-decoration-none">
                <img class="mv-w-full mv-aspect-bc11a5 mv-object-cover"
                  :src="item.poster_image || item.thumbnail_image || '/frontend/favicon.png'" :alt="`${item.name} poster`" loading="lazy" />
                <div class="mv-p-space-sm">
                  <h3 class="mv-font-title-md mv-text-title-md mv-font-semibold mv-text-on-surface text-truncate">{{ item.name }}</h3>
                  <p class="mv-font-body-sm mv-text-body-sm mv-text-outline mb-0">
                    {{ (item.genres || []).map((genre) => genre.name).filter(Boolean).join(', ') }}
                    <span v-if="item.release_year">{{ item.release_year }}</span>
                  </p>
                </div>
              </router-link>
            </div>
          </section>
        </div>
      </div>
    </main>
    <Footer />
  </AppLayout>
</template>

<script>
import axios from 'axios';
import AppLayout from '../../layouts/AppLayout.vue';
import Header from '../../layouts/SiteMenu.vue';
import Footer from '../../layouts/SiteFooter.vue';
import ContentDetailHero from '../../ContentDetailHero.vue';

export default {
  name: 'SeriesDetailPage',
  components: { AppLayout, Header, Footer, ContentDetailHero },
  data() {
    return {
      series: null,
      isLoading: true,
      isPurchasing: false,
      purchaseError: '',
      errorMessage: '',
    };
  },
  computed: {
    needsPurchase() {
      return Boolean(this.series && this.series.requires_purchase && !this.series.is_purchased);
    },
    canWatch() {
      return Boolean(this.series && !this.needsPurchase);
    },
    firstEpisode() {
      return this.series?.episodes?.[0] || null;
    },
  },
  watch: {
    '$route.params.id': {
      immediate: true,
      handler() {
        this.fetchSeries();
      },
    },
  },
  methods: {
    async fetchSeries({ silent = false } = {}) {
      const id = this.$route.params.id;
      const isCurrentRequest = () => String(this.$route.params.id) === String(id);
      this.errorMessage = '';
      if (!silent) {
        this.series = null;
        this.isLoading = true;
      }
      try {
        const response = await axios.get(`/api/tvshows/${encodeURIComponent(id)}`, { params: { summary: 1 } });
        if (!isCurrentRequest()) return;
        if (!response.data?.data) throw new Error('The series details response did not include a series.');
        this.series = response.data.data;
      } catch (error) {
        if (!isCurrentRequest()) return;
        console.error('Error fetching series details:', error);
        this.errorMessage = error.response?.status === 404
          ? 'This series could not be found.'
          : 'Unable to load series details. Please try again.';
      } finally {
        if (isCurrentRequest()) this.isLoading = false;
      }
    },
    episodeLink(episode) {
      return { name: 'episode-player', params: { seriesId: this.series.id, id: episode.id } };
    },
    goToPayment() {
      if (!this.series) return;
      this.$router.push({
        path: '/payment',
        query: { movie_id: this.series.id, type: 'tvshow' },
      });
    },
    async purchaseWithWallet() {
      if (this.isPurchasing || !this.series) return;
      this.isPurchasing = true;
      this.purchaseError = '';
      try {
        await axios.post('/api/payments/wallet-purchase', { movie_id: this.series.id, amount: this.series.rental_price });
        await this.fetchSeries({ silent: true });
      } catch (error) {
        this.purchaseError = error.response?.data?.message || 'Unable to complete this wallet purchase.';
      } finally {
        this.isPurchasing = false;
      }
    },
    formatMoney(amount, currency) {
      return new Intl.NumberFormat('en', {
        style: 'currency',
        currency: currency || 'PKR',
        maximumFractionDigits: 2,
      }).format(Number(amount) || 0);
    },
  },
};
</script>

<style scoped>
.detail-actions {
  display: flex;
  flex-wrap: wrap;
  align-items: center;
  gap: 0.5rem;
}

.detail-price {
  color: #fff;
  font-size: 1.25rem;
  font-weight: 700;
}

.detail-action {
  display: inline-flex;
  align-items: center;
  justify-content: center;
  gap: 0.35rem;
  min-height: 2.5rem;
  padding: 0.5rem 1rem;
  border: 0;
  border-radius: 0.35rem;
  color: #fff;
  font-size: 0.875rem;
  font-weight: 700;
  text-decoration: none;
}

.detail-action-primary {
  background: #087df4;
}

.detail-action-secondary {
  background: #173c60;
}

.detail-action:disabled {
  opacity: 0.6;
}

.episode-play-icon {
  position: absolute;
  right: 0.5rem;
  bottom: 0.5rem;
  display: flex;
  width: 2.5rem;
  height: 2.5rem;
  align-items: center;
  justify-content: center;
  border-radius: 50%;
  background: rgba(0, 0, 0, 0.75);
  color: #fff;
  font-size: 1.5rem;
}
</style>
