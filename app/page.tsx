import HeroSection from '@/components/home/HeroSection'
import ClubPulseCard from '@/components/home/ClubPulseCard'
import { FadeIn, StaggerContainer, StaggerItem } from '@/components/common/MotionWrappers'
import config from '@/payload.config'
import { getPayload } from 'payload'

export const dynamic = 'force-dynamic'

export default async function HomePage() {
  const payload = await getPayload({ config })

  // Fetch 'HomePage' global settings
  const homePageData = await payload.findGlobal({
    slug: 'home-page',
  })

  // Fetch recent active clubs for the pulse
  const clubsRes = await payload.find({
    collection: 'clubs',
    where: { status: { equals: 'active' } },
    limit: 6,
  })
  const clubs = clubsRes.docs

  // Fetch latest non-class-specific announcements
  const announcementsRes = await payload.find({
    collection: 'announcements',
    where: {
      class: { exists: false }
    },
    sort: '-published_date',
    limit: 2,
  })
  const announcements = announcementsRes.docs

  // Fallback data in case the CMS is completely empty
  const heroTitle = homePageData?.hero?.title || 'An Oasis of Innovation & Excellence'
  const heroSubtitle = homePageData?.hero?.subtitle || 'The Victory College stands as a beacon of academic power, shaping tomorrow\'s leaders through character, discipline, and cutting-edge education.'

  const aboutHeading = homePageData?.aboutSection?.heading || 'Welcome to Excellence'
  const aboutDesc = homePageData?.aboutSection?.description || 'The Victory College stands as a beacon of academic power and innovation in Zimbabwe\'s educational landscape. We don\'t just teach—we inspire, innovate, and ignite the potential within every student.'

  const heroImage = homePageData?.hero?.backgroundImage
  const heroImageUrl = heroImage && typeof heroImage === 'object' && heroImage.url ? heroImage.url : '/images/prefects-trio.jpg'

  return (
    <div className="animate-fade-in">
      {/* Hero Section */}
      <HeroSection
        title={heroTitle}
        subtitle={heroSubtitle}
        backgroundImageUrl={heroImageUrl}
      />

      {/* About Section - Centered */}
      <section id="about" className="section bg-pure-white text-center">
        <div className="container mx-auto px-4">
          <FadeIn className="max-w-4xl mx-auto">
            <h5 className="text-victory-red font-bold uppercase tracking-widest mb-2">Who We Are</h5>
            <h2 className="text-4xl md:text-5xl font-serif font-bold text-victory-blue mb-6">
              {aboutHeading}
            </h2>
            <p className="text-xl text-slate-grey leading-relaxed mb-12">
              {aboutDesc}
            </p>
          </FadeIn>

          {/* Why Choose Us Grid */}
          <StaggerContainer className="grid md:grid-cols-3 gap-8 text-center">
            <StaggerItem className="p-8 bg-off-white rounded-xl border-t-4 border-victory-red hover:-translate-y-2 transition-transform duration-300 shadow-lg cursor-default group">
              <div className="text-4xl mb-4 group-hover:scale-110 transition-transform">🔬</div>
              <h3 className="text-2xl font-serif font-bold text-victory-blue mb-3">Innovation First</h3>
              <p className="text-slate-grey">Pioneering Victory-AI learning assistants and smart classrooms that prepare students for the future.</p>
            </StaggerItem>
            <StaggerItem className="p-8 bg-off-white rounded-xl border-t-4 border-victory-blue hover:-translate-y-2 transition-transform duration-300 shadow-lg cursor-default group">
              <div className="text-4xl mb-4 group-hover:scale-110 transition-transform">🏆</div>
              <h3 className="text-2xl font-serif font-bold text-victory-blue mb-3">Proven Results</h3>
              <p className="text-slate-grey">Consistently achieving 98% pass rates at Cambridge IGCSE and A-Level, with graduates at top global universities.</p>
            </StaggerItem>
            <StaggerItem className="p-8 bg-off-white rounded-xl border-t-4 border-victory-red hover:-translate-y-2 transition-transform duration-300 shadow-lg cursor-default group">
              <div className="text-4xl mb-4 group-hover:scale-110 transition-transform">🤝</div>
              <h3 className="text-2xl font-serif font-bold text-victory-blue mb-3">Values Driven</h3>
              <p className="text-slate-grey">Rooted in Christian values, we mold characters of integrity, discipline, and compassionate leadership.</p>
            </StaggerItem>
          </StaggerContainer>
        </div>
      </section>

      {/* Clubs Section - Bento Grid */}
      <section id="clubs" className="section bg-off-white">
        <div className="container mx-auto px-4">
          <FadeIn className="text-center mb-12">
            <h2>Our Clubs <span className="text-victory-red">Live Pulse</span></h2>
            <p className="text-lg text-slate-grey">
              Real-time updates from our vibrant extracurricular community
            </p>
          </FadeIn>

          {/* Bento Grid */}
          <StaggerContainer className="bento-grid">
            {clubs.length > 0 ? clubs.map((club) => {
              const pulseCardClub = {
                name: club.name,
                slug: club.slug,
                texture: club.texture_theme as any,
                latestUpdate: club.latest_update?.title ? {
                  title: club.latest_update?.title,
                  photo: club.latest_update?.photo && typeof club.latest_update.photo === 'object' ? club.latest_update.photo.url : null,
                  date: club.latest_update?.date
                } : null
              }
              return (
                <StaggerItem key={club.slug}>
                  <ClubPulseCard club={pulseCardClub as any} />
                </StaggerItem>
              )
            }) : (
              <p className="w-full text-center text-slate-grey col-span-full">Clubs will be listed here soon.</p>
            )}
          </StaggerContainer>
        </div>
      </section>

      {/* News & Announcements Section */}
      <section className="section bg-pure-white">
        <div className="container mx-auto px-4">
          <FadeIn className="text-center mb-12">
            <h2>Latest News</h2>
            <p className="text-lg text-slate-grey">
              Stay informed with our latest announcements and updates
            </p>
          </FadeIn>

          <StaggerContainer className="grid md:grid-cols-2 gap-6 max-w-4xl mx-auto">
            {announcements.length > 0 ? announcements.map((announcement) => {
              const excerpt = announcement.content && announcement.content.root && announcement.content.root.children && announcement.content.root.children[0] && announcement.content.root.children[0].children ? announcement.content.root.children[0].children.map((c: any) => c.text).join('') : 'Click to read more...';

              return (
                <StaggerItem
                  key={announcement.id}
                  className={`bento-item h-full ${announcement.urgency_level === 'red-alert' ? 'red-highlight' : ''
                    }`}
                >
                  {announcement.urgency_level === 'red-alert' && (
                    <div className="flex items-center space-x-2 mb-2">
                      <div className="w-2 h-2 bg-pure-white rounded-full animate-pulse"></div>
                      <span className="text-xs font-bold uppercase tracking-wider text-pure-white">
                        Urgent
                      </span>
                    </div>
                  )}
                  <h3 className={`text-lg font-serif font-bold mb-2 ${announcement.urgency_level === 'red-alert' ? 'text-pure-white' : ''}`}>
                    {announcement.title}
                  </h3>
                  <p className={`text-sm mb-3 line-clamp-2 ${announcement.urgency_level === 'red-alert' ? 'text-light-grey' : 'text-slate-grey'}`}>
                    {excerpt}
                  </p>
                  <div className={`text-xs ${announcement.urgency_level === 'red-alert' ? 'text-light-grey' : 'text-slate-grey-light'}`}>
                    {new Date(announcement.published_date).toLocaleDateString('en-US', {
                      month: 'long',
                      day: 'numeric',
                      year: 'numeric',
                    })}
                  </div>
                </StaggerItem>
              )
            }) : (
              <p className="w-full text-center text-slate-grey col-span-full">No announcements at this time.</p>
            )}
          </StaggerContainer>
        </div>
      </section>

      {/* Newsletter Section */}
      <section className="section bg-slate-grey-dark text-pure-white">
        <div className="container mx-auto px-4">
          <FadeIn className="max-w-3xl mx-auto text-center border border-white/10 rounded-3xl p-12 bg-white/5 backdrop-blur-sm shadow-2xl">
            <h2 className="text-pure-white">Victory Voice Newsletter</h2>
            <p className="text-lg text-light-grey mb-8">
              Your monthly digest of student achievements, upcoming events, and school news
            </p>

            <div className="flex flex-col sm:flex-row gap-4 justify-center">
              <a
                href="/newsletter"
                className="px-8 py-4 bg-victory-red text-pure-white rounded-lg font-semibold hover:bg-victory-red-dark transition-all hover:scale-105 shadow-xl"
              >
                View Latest Issue
              </a>
              <a
                href="/newsletter/archive"
                className="px-8 py-4 glass-dark text-pure-white rounded-lg font-semibold hover:bg-slate-grey transition-all hover:scale-105 shadow-xl"
              >
                Browse Archive
              </a>
            </div>
          </FadeIn>
        </div>
      </section>

      {/* CTA Section */}
      <section className="section bg-pure-white">
        <div className="container mx-auto px-4">
          <FadeIn className="bento-item bento-large mx-auto text-center max-w-4xl red-highlight shadow-2xl overflow-hidden relative">
            {/* Background pattern for premium feel */}
            <div className="absolute inset-0 opacity-10 bg-[radial-gradient(ellipse_at_top,_var(--tw-gradient-stops))] from-white via-transparent to-transparent"></div>

            <div className="relative z-10">
              <h2 className="text-pure-white mb-4">Ready to Join Victory?</h2>
              <p className="text-lg text-light-grey mb-8 max-w-2xl mx-auto">
                Experience an education that goes beyond the classroom. Where innovation meets tradition,
                and every student is empowered to excel.
              </p>
              <div className="flex flex-col sm:flex-row gap-4 justify-center">
                <a
                  href="/admissions"
                  className="px-8 py-4 bg-pure-white text-victory-red rounded-lg font-bold uppercase tracking-wider hover:bg-light-grey transition-all hover:scale-105 shadow-xl"
                >
                  Apply Now
                </a>
                <a
                  href="/contact"
                  className="px-8 py-4 glass-dark text-pure-white rounded-lg font-bold uppercase tracking-wider hover:bg-slate-grey-dark transition-all hover:scale-105 shadow-xl border-2 border-pure-white"
                >
                  Contact Us
                </a>
              </div>
            </div>
          </FadeIn>
        </div>
      </section>
    </div>
  )
}
