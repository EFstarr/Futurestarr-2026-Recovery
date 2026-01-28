<template>
  <div class="fs-page">
    <main>
      <!-- HERO SECTION: Full Width Background + Clean Text -->
      <section class="fs-hero">
        <!-- Content Container with Light Backdrop for Readability -->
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
            <Link :href="route('login')" class="fs-btn fs-btn--dark">
              SIGN IN
            </Link>
          </div>
        </div>
      </section>

      <!-- WHY CHOOSE FUTURESTARR -->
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

          <!-- Featured Artists -->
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
              <p class="fs-why-desc">{{ artist.description }}</p>
            </article>
          </div>
        </div>
      </section>

      <!-- LET'S GET STARTED -->
      <section class="fs-section fs-start">
        <div class="fs-start-inner">
          <!-- Image left -->
          <div class="fs-start-image-wrapper">
            <img
              src="/assets/images/hero-selfie-group.png"
              alt="Creators using FutureStarr"
              class="fs-start-image"
              onerror="this.style.display='none'"
            />
          </div>

          <!-- Text right -->
          <div class="fs-start-text">
            <h2 class="fs-start-heading">
              Let’s Get <span>Started!</span>
            </h2>
            <ul class="fs-start-list">
              <li>
                <span class="fs-start-bullet"></span>
                <div>
                  <strong>How to join FutureStarr.com</strong>
                  <p>Create your free account, complete your profile, and choose your talent category.</p>
                </div>
              </li>
              <li>
                <span class="fs-start-bullet"></span>
                <div>
                  <strong>Match with upcoming talent & fans</strong>
                  <p>Showcase your work, connect with supporters, and grow your audience.</p>
                </div>
              </li>
              <li>
                <span class="fs-start-bullet"></span>
                <div>
                  <strong>Create your account, hit “Start,” and list your work</strong>
                  <p>Upload songs, videos, courses, or digital products and make them available 24/7.</p>
                </div>
              </li>
            </ul>
            <Link :href="route('register')" class="fs-btn fs-btn--black mt-4">
              CREATE YOUR ACCOUNT
            </Link>
          </div>
        </div>
      </section>

      <!-- EXPLORE CATEGORIES -->
      <section class="fs-section fs-explore">
        <h2 class="fs-section-title">Explore</h2>
        <p class="fs-section-subtitle">
          Explore, acquire, and engage your clients or mentor’s dreams with our customized online campaigns.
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

      <!-- LATEST BLOGS -->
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

// Updated Artists Data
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

const categories = [
  { title: 'Comedian', description: 'Turn your stand-up and sketches into digital specials.', image: '/assets/images/ai-comedy.png' },
  { title: 'Food', description: 'Sell recipe bundles, cooking classes, and kitchen tips.', image: '/assets/images/ai-food.png' },
  { title: 'Photography', description: 'Offer presets, photo packs, and behind-the-lens tutorials.', image: '/assets/images/ai-photography.png' },
  { title: 'Music', description: 'License beats, instrumentals, and full tracks worldwide.', image: '/assets/images/ai-music.png' },
  { title: 'Fashion Designer', description: 'Share patterns, lookbooks, and design guides.', image: '/assets/images/ai-fashion.png' },
  { title: 'Cosmetics', description: 'Launch beauty tutorials, routines, and digital lookbooks.', image: '/assets/images/ai-cosmetics.png' },
  { title: 'Mathematics', description: 'Monetize step-by-step lessons and test prep notes.', image: '/assets/images/ai-math.png' },
  { title: 'Science', description: 'Teach concepts with labs, notes, and explainer videos.', image: '/assets/images/ai-science.png' },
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

.fs-page {
  background: var(--fs-bg);
  color: var(--fs-text);
  min-height: 100vh;
  font-family: system-ui, -apple-system, BlinkMacSystemFont, 'SF Pro', sans-serif;
}

/* HERO: BACKGROUND IMAGE FIX */
.fs-hero {
  position: relative;
  width: 100%;
  min-height: 85vh;
  /* Updated Background logic per recommendations */
  background-image: url('/assets/images/hero-creators-group.png');
  background-size: cover;
  background-position: top center;
  background-repeat: no-repeat;
  display: flex;
  align-items: center;
  justify-content: center;
  text-align: center;
  color: #111; /* Dark text for readability against light panel */
  padding: 5rem 4vw 3rem;
}

/* No overlay on the whole image, but we add a panel behind text */
.fs-hero-content {
  position: relative;
  z-index: 2;
  max-width: 900px;
  background: rgba(255, 255, 255, 0.85); /* Light semi-transparent panel */
  padding: 3rem;
  border-radius: 24px;
  backdrop-filter: blur(10px);
  box-shadow: 0 20px 40px rgba(0,0,0,0.1);
  margin-top: 15vh; /* Push it down slightly */
}

.fs-hero-kicker {
  font-weight: 900;
  letter-spacing: 0.22em;
  font-size: 1rem;
  color: var(--fs-gold-dark);
  margin-bottom: 1rem;
  text-transform: uppercase;
}

.fs-hero-title {
  font-size: 3rem;
  line-height: 1.1;
  font-weight: 900;
  text-transform: uppercase;
  margin-bottom: 1.5rem;
  color: #111827;
}

.fs-hero-subtitle {
  font-size: 1.1rem;
  color: #374151;
  max-width: 40rem;
  margin: 0 auto 2.5rem;
  line-height: 1.6;
}

.fs-hero-actions {
  display: flex;
  justify-content: center;
  gap: 1.2rem;
}

.fs-btn {
  display: inline-block;
  padding: 1rem 2.4rem;
  border-radius: 9999px;
  font-weight: 800;
  font-size: 0.95rem;
  letter-spacing: 0.12em;
  text-transform: uppercase;
  text-decoration: none;
  transition: all 0.2s ease;
}
.fs-btn:hover { transform: translateY(-2px); }

.fs-btn--gold {
  background: var(--fs-gold);
  color: #111827;
  box-shadow: 0 12px 24px rgba(245, 158, 11, 0.35);
}
.fs-btn--gold:hover { background: var(--fs-gold-dark); }

.fs-btn--dark {
  background: #111827;
  color: #ffffff;
}
.fs-btn--dark:hover { background: #000000; }

.fs-btn--black {
  background: #111827;
  color: white;
}

/* GENERAL SECTIONS */
.fs-section { padding: 5rem 4vw; }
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
.fs-section-eyebrow {
  font-size: 0.9rem;
  letter-spacing: 0.2em;
  text-transform: uppercase;
  color: #111827;
  margin-bottom: 0.25rem;
}

/* WHY CHOOSE */
.fs-why { background: #fffdf7; }
.fs-why-inner {
  max-width: 1200px;
  margin: 0 auto;
  display: grid;
  grid-template-columns: minmax(0, 1.3fr) minmax(0, 1.2fr);
  gap: 3rem;
  align-items: center;
}
.fs-section-title-left {
  font-size: 2.4rem;
  font-weight: 900;
  margin-bottom: 1.5rem;
}
.fs-section-title-left span { color: var(--fs-gold-dark); }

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

/* ARTIST PROFILES */
.fs-why-profiles {
  display: grid;
  grid-template-columns: repeat(3, minmax(0, 1fr));
  gap: 1.5rem;
  text-align: center;
}
.fs-why-profile-card { text-align: center; }
.fs-why-avatar {
  width: 130px;
  height: 130px;
  border-radius: 50%;
  border: 4px solid var(--fs-gold);
  overflow: hidden;
  margin: 0 auto 1rem;
  box-shadow: 0 10px 20px rgba(0,0,0,0.08);
}
.fs-why-avatar img {
  width: 100%;
  height: 100%;
  object-fit: cover;
}
.fs-why-name { font-weight: 700; font-size: 0.95rem; margin-bottom: 0.2rem;}
.fs-why-role { font-size: 0.8rem; color: var(--fs-muted); font-weight: 600;}
.fs-why-desc { font-size: 0.78rem; color: var(--fs-muted); margin-top: 0.3rem; }

/* START SECTION */
.fs-start { background: #ffffff; }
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
.fs-start-heading { font-size: 2rem; font-weight: 800; margin-bottom: 1.5rem; }
.fs-start-heading span { color: var(--fs-gold-dark); }

.fs-start-list { list-style: none; padding: 0; margin: 0; display: grid; gap: 1rem; }
.fs-start-list li { display: grid; grid-template-columns: auto minmax(0, 1fr); gap: 0.8rem; }
.fs-start-bullet { width: 11px; height: 11px; border-radius: 999px; background: var(--fs-gold); margin-top: 0.4rem; }

/* EXPLORE - HEAD CROPPING FIX */
.fs-explore { background: #f9fafb; }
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
  transition: transform 0.2s;
}
.fs-explore-card:hover { transform: translateY(-5px); }
.fs-explore-image {
  height: 200px;
  overflow: hidden;
}
.fs-explore-image img {
  width: 100%;
  height: 100%;
  object-fit: cover;
  /* KEY FIX: Align top so heads are not cropped */
  object-position: top center;
}
.fs-explore-body { padding: 1.2rem; }
.fs-explore-body h3 { font-size: 1rem; margin-bottom: 0.25rem; font-weight: 700; }
.fs-explore-body p { font-size: 0.86rem; color: var(--fs-muted); }

/* LATEST BLOGS */
.fs-blogs { background: #ffffff; }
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
.fs-blog-card:hover { transform: translateY(-4px); }
.fs-blog-thumb img {
  width: 100%;
  height: 200px;
  object-fit: cover;
}
.fs-blog-body { padding: 1.4rem; }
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
  .fs-why-inner, .fs-start-inner { grid-template-columns: minmax(0, 1fr); }
  .fs-why-profiles { margin-top: 2rem; }
}
@media (max-width: 768px) {
  .fs-hero { min-height: 70vh; padding-top: 6rem; }
  .fs-hero-title { font-size: 2.2rem; }
  .fs-hero-actions { flex-direction: column; }
  .fs-why-inner { text-align: left; }
}
</style>