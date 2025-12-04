<template>
  <div class="fs-page">
    <main>
      <section class="fs-hero">
        <div class="fs-hero-inner">
          <div class="fs-hero-visual">
            <div class="fs-hero-star-bg"></div>
            <img
              src="/assets/images/hero-creators-group.png"
              alt="Creators on FutureStarr"
              class="fs-hero-image"
              onerror="this.style.display='none'"
            />
          </div>

          <div class="fs-hero-content">
            <p class="fs-hero-kicker">THE ULTIMATE TALENT MARKETPLACE</p>
            <h1 class="fs-hero-title">
              SELL YOUR TALENT. MAKE SALES. EARN REWARDS.
            </h1>
            <p class="fs-hero-subtitle">
              FutureStarr connects serious creators with paying audiences.
              Upload, promote, and sell your digital talent on your terms.
            </p>
            <div class="fs-hero-actions">
              <Link :href="route('register')" class="fs-btn fs-btn--gold">
                EARN NOW
              </Link>
              <Link :href="route('login')" class="fs-btn fs-btn--outline">
                SIGN IN
              </Link>
            </div>
          </div>
        </div>
      </section>

      <section class="fs-section fs-why">
        <div class="fs-why-inner">
          <div>
            <h2 class="fs-section-eyebrow">WHY CHOOSE</h2>
            <h2 class="fs-section-title-left">
              FUTURE<span>STARR</span>
            </h2>

            <ul class="fs-why-list">
              <li>
                <span class="fs-why-bullet"></span>
                <div>
                  <strong>Have full control over your brand.</strong>
                  <p>Be independent, transparent, and true to your vision.</p>
                </div>
              </li>
              <li>
                <span class="fs-why-bullet"></span>
                <div>
                  <strong>Explore a wide range of talent.</strong>
                  <p>Find creators, build your shop, and collaborate globally.</p>
                </div>
              </li>
              <li>
                <span class="fs-why-bullet"></span>
                <div>
                  <strong>Engage with your favorites.</strong>
                  <p>Follow, support, and help your favorite creators grow.</p>
                </div>
              </li>
            </ul>

            <Link :href="route('register')" class="fs-btn fs-btn--gold mt-4">
              CREATE YOUR ACCOUNT
            </Link>
          </div>

          <div class="fs-why-profiles">
            <article
              v-for="artist in featuredArtists"
              :key="artist.name"
              class="fs-why-profile-card"
            >
              <div class="fs-why-avatar">
                <img
                  :src="artist.image"
                  :alt="artist.name"
                  onerror="this.src='/assets/images/futurestarr-logo.png'"
                />
              </div>
              <h3 class="fs-why-name">{{ artist.name }}</h3>
              <p class="fs-why-role">{{ artist.role }}</p>
              <p class="fs-why-desc">
                {{ artist.description }}
              </p>
            </article>
          </div>
        </div>
      </section>

      <section class="fs-section fs-start">
        <div class="fs-start-inner">
          <div class="fs-start-image-wrapper">
            <img
              src="/assets/images/hero-selfie-group.png"
              alt="Creators using FutureStarr"
              class="fs-start-image"
              onerror="this.style.display='none'"
            />
          </div>

          <div class="fs-start-text">
            <h2 class="fs-start-heading">
              Let’s Get <span>Started!</span>
            </h2>
            <ul class="fs-start-list">
              <li>
                <span class="fs-start-bullet"></span>
                <div>
                  <strong>How to join FutureStarr.com</strong>
                  <p>
                    Create your free account, complete your profile, and choose
                    your talent category.
                  </p>
                </div>
              </li>
              <li>
                <span class="fs-start-bullet"></span>
                <div>
                  <strong>Match with upcoming talent & fans</strong>
                  <p>
                    Showcase your work, connect with supporters, and grow your
                    audience.
                  </p>
                </div>
              </li>
              <li>
                <span class="fs-start-bullet"></span>
                <div>
                  <strong>Create your account, hit “Start,” and list your work</strong>
                  <p>
                    Upload songs, videos, courses, or digital products and make
                    them available 24/7.
                  </p>
                </div>
              </li>
            </ul>

            <Link :href="route('register')" class="fs-btn fs-btn--black mt-4">
              CREATE YOUR ACCOUNT
            </Link>
          </div>
        </div>
      </section>

      <section class="fs-section fs-explore">
        <h2 class="fs-section-title">Explore</h2>
        <p class="fs-section-subtitle">
          Explore, acquire, and engage your clients or mentor’s dreams and
          targeted audiences with our customized online campaigns.
        </p>

        <div class="fs-explore-grid">
          <article
            v-for="category in categories"
            :key="category.title"
            class="fs-explore-card"
          >
            <div class="fs-explore-image">
              <img
                :src="category.image"
                :alt="category.title"
                onerror="this.src='/assets/images/futurestarr-logo.png'"
              />
            </div>
            <div class="fs-explore-body">
              <h3>{{ category.title }}</h3>
              <p>{{ category.description }}</p>
            </div>
          </article>
        </div>
      </section>

      <section class="fs-section fs-blogs">
        <h2 class="fs-section-title">Latest Blogs</h2>

        <div v-if="blogs && blogs.length > 0" class="fs-blogs-grid">
          <article v-for="post in blogs" :key="post.id" class="fs-blog-card">
            <div class="fs-blog-thumb">
              <img
                :src="post.image || '/assets/images/futurestarr-logo.png'"
                :alt="post.title"
              />
            </div>
            <div class="fs-blog-body">
              <span class="fs-blog-tag" v-if="post.category">
                {{ post.category.name }}
              </span>
              <h3 class="fs-blog-title">
                <a :href="'/blog/' + post.slug">{{ post.title }}</a>
              </h3>
              <p class="fs-blog-excerpt">
                {{ (post.short_description || '').substring(0, 100) }}...
              </p>
              <a :href="'/blog/' + post.slug" class="fs-blog-link">
                Read more →
              </a>
            </div>
          </article>
        </div>

        <div v-else class="text-center py-12 text-gray-500">
          <p>No blog posts available at the moment.</p>
        </div>
      </section>
    </main>
  </div>
</template>

<script setup>
import { computed } from 'vue';
import { usePage, Link } from '@inertiajs/vue3';

const page = usePage();
const blogs = computed(() => page.props.blogs || []);
const user = computed(() => page.props.auth?.user || null);

// Featured mini profiles (Mapped to your new uploaded assets)
const featuredArtists = [
  {
    name: '1422',
    role: 'Hip-hop / R&B Vocalist',
    description: 'Bold vocalist with growing global fanbase.',
    image: '/assets/images/hip-hop-artist.png',
  },
  {
    name: 'Fitness Trainer',
    role: 'Athlete / Trainer',
    description: 'Expert training programs and digital wellness guides.',
    image: '/assets/images/fitness-trainer.png',
  },
  {
    name: 'Tattoo Artist',
    role: 'Creator / Artist',
    description: 'Custom designs and digital art portfolios.',
    image: '/assets/images/ai-tattoo-artist.png',
  },
];

// Explore categories (Mapped to your ai-*.png assets)
const categories = [
  {
    title: 'Comedian',
    description: 'Turn your stand-up and sketches into digital specials.',
    image: '/assets/images/ai-comedy.png',
  },
  {
    title: 'Food',
    description: 'Sell recipe bundles, cooking classes, and kitchen tips.',
    image: '/assets/images/ai-food.png',
  },
  {
    title: 'Photography',
    description: 'Offer presets, photo packs, and behind-the-lens tutorials.',
    image: '/assets/images/ai-photography.png',
  },
  {
    title: 'Music',
    description: 'License beats, instrumentals, and full tracks worldwide.',
    image: '/assets/images/ai-music.png',
  },
  {
    title: 'Fashion Designer',
    description: 'Share patterns, lookbooks, and design guides.',
    image: '/assets/images/ai-fashion.png',
  },
  {
    title: 'Cosmetics',
    description: 'Launch beauty tutorials, routines, and digital lookbooks.',
    image: '/assets/images/ai-cosmetics.png',
  },
  {
    title: 'Mathematics',
    description: 'Monetize step-by-step lessons and test prep notes.',
    image: '/assets/images/ai-math.png',
  },
  {
    title: 'Science',
    description: 'Teach concepts with labs, notes, and explainer videos.',
    image: '/assets/images/ai-science.png',
  },
];
</script>

<style scoped>
:root {
  --fs-bg: #ffffff;
  --fs-gold: #f6b414;
  --fs-gold-dark: #d59c10;
  --fs-text: #111111;
  --fs-muted: #6b7280;
}

/* page */
.fs-page {
  background: var(--fs-bg);
  color: var(--fs-text);
  min-height: 100vh;
  font-family: system-ui, -apple-system, BlinkMacSystemFont, 'SF Pro',
    sans-serif;
}

/* HERO */
.fs-hero {
  padding: 5rem 4vw 3rem;
}

.fs-hero-inner {
  max-width: 1200px;
  margin: 0 auto;
  text-align: center;
}

.fs-hero-visual {
  position: relative;
  margin-bottom: 2.5rem;
}

.fs-hero-star-bg {
  position: absolute;
  inset: 0;
  margin: auto;
  width: 420px;
  height: 420px;
  border-radius: 9999px;
  background: radial-gradient(circle at 30% 30%, #ffe58f, transparent 60%);
  opacity: 0.9;
  filter: blur(2px);
  z-index: 0;
}

.fs-hero-image {
  position: relative;
  z-index: 1;
  max-width: 760px;
  width: 100%;
  margin: 0 auto;
  display: block;
}

.fs-hero-kicker {
  color: #111827;
  font-weight: 900;
  letter-spacing: 0.22em;
  font-size: 0.85rem;
  text-transform: uppercase;
  margin-bottom: 0.75rem;
}

.fs-hero-title {
  font-size: 2.6rem;
  line-height: 1.1;
  font-weight: 900;
  text-transform: uppercase;
  margin-bottom: 1rem;
}

.fs-hero-subtitle {
  font-size: 1rem;
  color: var(--fs-muted);
  max-width: 34rem;
  margin: 0 auto 2rem;
}

.fs-hero-actions {
  display: flex;
  justify-content: center;
  gap: 1rem;
}

/* Buttons */
.fs-btn {
  display: inline-block;
  padding: 0.9rem 2.2rem;
  border-radius: 9999px;
  font-weight: 800;
  font-size: 0.9rem;
  letter-spacing: 0.12em;
  text-transform: uppercase;
  text-decoration: none;
}

.fs-btn--gold {
  background: var(--fs-gold);
  color: #111827;
  box-shadow: 0 12px 24px rgba(245, 158, 11, 0.35);
}

.fs-btn--gold:hover {
  background: var(--fs-gold-dark);
}

.fs-btn--outline {
  border: 2px solid #e5e7eb;
  color: #111827;
  background: #ffffff;
}

.fs-btn--outline:hover {
  background: #f9fafb;
}

.fs-btn--black {
  background: #111827;
  color: white;
}

/* SECTIONS */
.fs-section {
  padding: 4.5rem 4vw;
}

.fs-section-title {
  text-align: center;
  font-size: 2rem;
  font-weight: 800;
  margin-bottom: 2rem;
}

.fs-section-subtitle {
  max-width: 640px;
  margin: 0 auto 2.5rem;
  text-align: center;
  color: var(--fs-muted);
}

/* WHY CHOOSE */
.fs-why {
  background: #fffdf7;
}

.fs-why-inner {
  max-width: 1200px;
  margin: 0 auto;
  display: grid;
  grid-template-columns: minmax(0, 1.3fr) minmax(0, 1.2fr);
  gap: 3rem;
  align-items: center;
}

.fs-section-eyebrow {
  font-size: 0.9rem;
  letter-spacing: 0.2em;
  text-transform: uppercase;
  color: #111827;
  margin-bottom: 0.25rem;
}

.fs-section-title-left {
  font-size: 2.4rem;
  font-weight: 900;
  margin-bottom: 1.5rem;
}

.fs-section-title-left span {
  color: var(--fs-gold-dark);
}

.fs-why-list {
  list-style: none;
  padding: 0;
  margin: 0;
  display: grid;
  gap: 1rem;
}

.fs-why-list li {
  display: grid;
  grid-template-columns: auto minmax(0, 1fr);
  gap: 0.8rem;
}

.fs-why-bullet {
  width: 13px;
  height: 13px;
  border-radius: 999px;
  background: var(--fs-gold);
  margin-top: 0.4rem;
}

.fs-why-list strong {
  font-size: 0.97rem;
}

.fs-why-list p {
  font-size: 0.9rem;
  color: var(--fs-muted);
}

/* Right side artist circles */
.fs-why-profiles {
  display: grid;
  grid-template-columns: repeat(3, minmax(0, 1fr));
  gap: 1.5rem;
}

.fs-why-profile-card {
  text-align: center;
}

.fs-why-avatar {
  width: 110px;
  height: 110px;
  border-radius: 999px;
  border: 3px solid var(--fs-gold);
  overflow: hidden;
  margin: 0 auto 0.5rem;
}

.fs-why-avatar img {
  width: 100%;
  height: 100%;
  object-fit: cover;
}

.fs-why-name {
  font-weight: 700;
  font-size: 0.9rem;
}

.fs-why-role {
  font-size: 0.8rem;
  color: var(--fs-muted);
}

.fs-why-desc {
  font-size: 0.78rem;
  color: var(--fs-muted);
  margin-top: 0.3rem;
}

/* START SECTION */
.fs-start {
  background: #ffffff;
}

.fs-start-inner {
  max-width: 1120px;
  margin: 0 auto;
  display: grid;
  grid-template-columns: minmax(0, 1.1fr) minmax(0, 1.3fr);
  gap: 3rem;
  align-items: center;
}

.fs-start-image-wrapper {
  border-radius: 24px;
  overflow: hidden;
  box-shadow: 0 18px 40px rgba(15, 23, 42, 0.2);
}

.fs-start-image {
  width: 100%;
  height: 100%;
  object-fit: cover;
}

.fs-start-heading {
  font-size: 2rem;
  font-weight: 800;
  margin-bottom: 1.5rem;
}

.fs-start-heading span {
  color: var(--fs-gold-dark);
}

.fs-start-list {
  list-style: none;
  padding: 0;
  margin: 0;
  display: grid;
  gap: 1rem;
}

.fs-start-list li {
  display: grid;
  grid-template-columns: auto minmax(0, 1fr);
  gap: 0.8rem;
}

.fs-start-bullet {
  width: 11px;
  height: 11px;
  border-radius: 999px;
  background: var(--fs-gold);
  margin-top: 0.4rem;
}

.fs-start-list strong {
  font-size: 0.95rem;
}

.fs-start-list p {
  font-size: 0.88rem;
  color: var(--fs-muted);
}

/* EXPLORE */
.fs-explore {
  background: #f9fafb;
}

.fs-explore-grid {
  max-width: 1120px;
  margin: 0 auto;
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(230px, 1fr));
  gap: 1.5rem;
}

.fs-explore-card {
  background: #ffffff;
  border-radius: 18px;
  overflow: hidden;
  box-shadow: 0 10px 30px rgba(15, 23, 42, 0.08);
  display: flex;
  flex-direction: column;
}

.fs-explore-image img {
  width: 100%;
  height: 150px;
  object-fit: cover;
}

.fs-explore-body {
  padding: 1rem 1.2rem 1.2rem;
}

.fs-explore-body h3 {
  font-size: 0.98rem;
  margin-bottom: 0.25rem;
}

.fs-explore-body p {
  font-size: 0.86rem;
  color: var(--fs-muted);
}

/* BLOGS */
.fs-blogs {
  background: #ffffff;
}

.fs-blogs-grid {
  max-width: 1200px;
  margin: 0 auto;
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
  gap: 2rem;
}

.fs-blog-card {
  background: white;
  border-radius: 1rem;
  overflow: hidden;
  box-shadow: 0 4px 18px rgba(0, 0, 0, 0.08);
  transition: transform 0.2s;
}

.fs-blog-card:hover {
  transform: translateY(-4px);
}

.fs-blog-thumb img {
  width: 100%;
  height: 200px;
  object-fit: cover;
}

.fs-blog-body {
  padding: 1.4rem;
}

.fs-blog-tag {
  color: var(--fs-gold-dark);
  font-weight: 700;
  font-size: 0.75rem;
  text-transform: uppercase;
  margin-bottom: 0.5rem;
  display: block;
}

.fs-blog-title {
  font-size: 1.2rem;
  font-weight: 800;
  margin-bottom: 0.6rem;
}

.fs-blog-excerpt {
  color: var(--fs-muted);
  font-size: 0.9rem;
  margin-bottom: 1rem;
}

.fs-blog-link {
  color: #111827;
  font-weight: 700;
  font-size: 0.9rem;
}

/* RESPONSIVE */
@media (max-width: 1024px) {
  .fs-why-inner,
  .fs-start-inner {
    grid-template-columns: minmax(0, 1fr);
  }

  .fs-why-profiles {
    margin-top: 2rem;
  }
}

@media (max-width: 768px) {
  .fs-hero-title {
    font-size: 2.1rem;
  }

  .fs-hero-visual {
    margin-bottom: 2rem;
  }

  .fs-hero-star-bg {
    width: 320px;
    height: 320px;
  }

  .fs-hero-actions {
    flex-direction: column;
  }

  .fs-why-inner {
    text-align: left;
  }
}
</style>
