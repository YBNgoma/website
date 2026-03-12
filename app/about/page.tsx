import Image from 'next/image'
import PageHero from '@/components/common/PageHero'
import { FadeIn, StaggerContainer, StaggerItem } from '@/components/common/MotionWrappers'
import config from '@/payload.config'
import { getPayload } from 'payload'

export default async function AboutPage() {
    const payload = await getPayload({ config })
    const settings = await payload.findGlobal({ slug: 'marketing-settings' })

    const aboutMission = settings?.about?.mission || "To empower students with the knowledge, character, and skills necessary to become transformative leaders in a global society, grounded in Christian values and academic rigor."
    const aboutVision = settings?.about?.vision || "To be the premier institution of learning in Zimbabwe, recognized globally for producing well-rounded graduates who excel in innovation, leadership, and service."
    const aboutHistory = settings?.about?.history || "From our humble beginnings, The Victory College has grown into a powerhouse of education. Our commitment to holistic development has seen us produce national debate champions, provincial sports leaders, and top academic achievers year after year."

    const stats = settings?.stats || {
        passRate: '98%',
        teacherRatio: '1:15',
        clubsCount: '25+',
        alumniCount: '1200+'
    }
    return (
        <main className="min-h-screen bg-off-white">
            {/* Hero Section */}
            <PageHero
                title="Our Legacy"
                subtitle="Founded on the principles of integrity, discipline, and academic excellence."
                image="/images/staff-meeting.jpg"
                pillText="Since 2026"
            />

            {/* Mission & Vision - Material Cards */}
            <section className="section container mx-auto px-4">
                <StaggerContainer className="grid md:grid-cols-2 gap-8">
                    <StaggerItem className="bg-pure-white p-8 rounded-xl shadow-lg border-l-4 border-victory-red relative overflow-hidden group hover:shadow-2xl transition-all duration-300">
                        <div className="absolute top-0 right-0 p-4 opacity-5 group-hover:opacity-10 transition-opacity">
                            <svg className="w-32 h-32" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z" /></svg>
                        </div>
                        <h2 className="text-3xl font-serif font-bold text-victory-blue mb-4">Our Mission</h2>
                        <p className="text-slate-grey leading-relaxed text-lg">
                            {aboutMission}
                        </p>
                    </StaggerItem>

                    <StaggerItem className="bg-pure-white p-8 rounded-xl shadow-lg border-l-4 border-victory-blue relative overflow-hidden group hover:shadow-2xl transition-all duration-300">
                        <div className="absolute top-0 right-0 p-4 opacity-5 group-hover:opacity-10 transition-opacity">
                            <svg className="w-32 h-32" fill="currentColor" viewBox="0 0 24 24"><path d="M12 4.5C7 4.5 2.73 7.61 1 12c1.73 4.39 6 7.5 11 7.5s9.27-3.11 11-7.5c-1.73-4.39-6-7.5-11-7.5zM12 17c-2.76 0-5-2.24-5-5s2.24-5 5-5 5 2.24 5 5-2.24 5-5 5zm0-8c-1.66 0-3 1.34-3 3s1.34 3 3 3 3-1.34 3-3-1.34-3-3-3z" /></svg>
                        </div>
                        <h2 className="text-3xl font-serif font-bold text-victory-blue mb-4">Our Vision</h2>
                        <p className="text-slate-grey leading-relaxed text-lg">
                            {aboutVision}
                        </p>
                    </StaggerItem>
                </StaggerContainer>
            </section>

            {/* Leadership Stats - Modern Counter */}
            <section className="bg-victory-blue py-16 relative overflow-hidden">
                <div className="absolute inset-0 bg-[url('/images/best-students.jpg')] bg-fixed bg-cover bg-top opacity-10"></div>
                <FadeIn className="container mx-auto px-4 relative z-10" delay={0.2}>
                    <div className="grid grid-cols-2 md:grid-cols-4 gap-8 text-center text-pure-white">
                        <div className="p-4 glass-dark rounded-lg">
                            <div className="text-4xl font-bold mb-2">{stats.passRate}</div>
                            <div className="text-sm uppercase tracking-widest text-victory-red-light">Pass Rate</div>
                        </div>
                        <div className="p-4 glass-dark rounded-lg">
                            <div className="text-4xl font-bold mb-2">{stats.teacherRatio}</div>
                            <div className="text-sm uppercase tracking-widest text-victory-red-light">Teacher/Student</div>
                        </div>
                        <div className="p-4 glass-dark rounded-lg">
                            <div className="text-4xl font-bold mb-2">{stats.clubsCount}</div>
                            <div className="text-sm uppercase tracking-widest text-victory-red-light">Clubs</div>
                        </div>
                        <div className="p-4 glass-dark rounded-lg">
                            <div className="text-4xl font-bold mb-2">{stats.alumniCount}</div>
                            <div className="text-sm uppercase tracking-widest text-victory-red-light">Alumni</div>
                        </div>
                    </div>
                </FadeIn>
            </section>

            {/* History / Story */}
            <section className="section container mx-auto px-4">
                <FadeIn className="flex flex-col md:flex-row items-center gap-12" delay={0.3}>
                    <div className="w-full md:w-1/2">
                        <div className="relative h-[400px] w-full rounded-2xl overflow-hidden shadow-2xl rotate-2 hover:rotate-0 transition-transform duration-500">
                            <Image
                                src="/images/prize-giving-group.jpg"
                                fill
                                alt="Prize Giving"
                                className="object-cover object-top"
                            />
                            <div className="absolute bottom-0 left-0 right-0 bg-gradient-to-t from-black/80 to-transparent p-6">
                                <p className="text-white font-bold"> Celebrating Excellence since 2026</p>
                            </div>
                        </div>
                    </div>
                    <div className="w-full md:w-1/2">
                        <h5 className="text-victory-red font-bold uppercase tracking-widest mb-2">Our History</h5>
                        <h2 className="text-4xl font-serif text-victory-blue font-bold mb-6">A Tradition of Excellence</h2>
                        <p className="text-slate-grey text-lg leading-relaxed mb-6">
                            {aboutHistory}
                        </p>
                        <button className="px-6 py-3 bg-victory-blue text-white font-bold rounded-sm shadow-lg hover:bg-victory-blue-light transition-all">
                            Meet Our Leadership
                        </button>
                    </div>
                </FadeIn>
            </section>
        </main>
    )
}
