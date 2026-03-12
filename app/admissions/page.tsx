import PageHero from '@/components/common/PageHero'
import Image from 'next/image'
import { FadeIn, StaggerContainer, StaggerItem } from '@/components/common/MotionWrappers'
import config from '@/payload.config'
import { getPayload } from 'payload'

export default async function AdmissionsPage() {
    const payload = await getPayload({ config })
    const settings = await payload.findGlobal({ slug: 'marketing-settings' })

    const stats = settings?.stats || {
        passRate: '100%',
        teacherRatio: '1:20',
        clubsCount: '50+',
    }

    const defaultSteps = [
        { title: 'Submit Application', description: 'Fill out the online form or download the physical prospectus and return it to the admin office.' },
        { title: 'Entrance Assessment', description: 'Prospective students sit for a general aptitude and academic readiness test.' },
        { title: 'Interview', description: 'A short interview with the Headmaster or Deputy Head for both student and parents.' },
        { title: 'Acceptance', description: 'Successful candidates receive an offer letter and welcome pack. Welcome to TVC!' },
    ]
    const steps = settings?.admissionsSteps?.length ? settings.admissionsSteps : defaultSteps

    const contact = settings?.contact || {
        phoneMain: '+263 77 123 4567',
        emailAdmissions: 'admissions@victorycollege.ac.zw'
    }
    return (
        <main className="min-h-screen bg-off-white">
            <PageHero
                title="Admissions"
                subtitle="Join a community dedicated to academic excellence, character development, and future leadership."
                image="/images/prefects-trio.jpg"
                pillText="Enrolling for 2026"
            />

            <div className="container mx-auto px-4 py-16 -mt-20 relative z-20">
                <div className="grid lg:grid-cols-3 gap-8">
                    {/* Left Column: Info & Process */}
                    <div className="lg:col-span-2 space-y-8">
                        {/* Intro Card */}
                        <FadeIn className="bg-white p-8 rounded-xl shadow-lg border-t-4 border-victory-blue">
                            <h2 className="text-3xl font-serif font-bold text-victory-blue mb-6">Your Future Starts Here</h2>
                            <p className="text-lg text-slate-grey leading-relaxed mb-6">
                                We invite you to become part of The Victory College family. Our admissions process is designed to identify students who will thrive in our rigorous and supportive environment, contributing their unique talents to our diverse community.
                            </p>
                            <div className="grid sm:grid-cols-3 gap-6 mt-8">
                                <div className="text-center p-4 bg-off-white rounded-lg">
                                    <div className="text-3xl font-bold text-victory-red mb-2">{stats.passRate}</div>
                                    <div className="text-sm font-bold text-slate-grey uppercase">Pass Rate</div>
                                </div>
                                <div className="text-center p-4 bg-off-white rounded-lg">
                                    <div className="text-3xl font-bold text-victory-red mb-2">{stats.teacherRatio}</div>
                                    <div className="text-sm font-bold text-slate-grey uppercase">Teacher Ratio</div>
                                </div>
                                <div className="text-center p-4 bg-off-white rounded-lg">
                                    <div className="text-3xl font-bold text-victory-red mb-2">{stats.clubsCount}</div>
                                    <div className="text-sm font-bold text-slate-grey uppercase">Clubs & Sports</div>
                                </div>
                            </div>
                        </FadeIn>

                        {/* Application Process Steps */}
                        <div className="bg-white p-8 rounded-xl shadow-lg">
                            <h3 className="text-2xl font-serif font-bold text-slate-grey-dark mb-8">Application Journey</h3>
                            <StaggerContainer className="space-y-8 relative before:absolute before:inset-0 before:ml-5 before:-translate-x-px md:before:mx-auto md:before:translate-x-0 before:h-full before:w-0.5 before:bg-gradient-to-b before:from-transparent before:via-slate-200 before:to-transparent">

                                {steps.map((step: { title: string, description: string }, index: number) => (
                                    <StaggerItem key={index} className="relative flex items-center justify-between md:justify-normal md:odd:flex-row-reverse group is-active">
                                        <div className={`flex items-center justify-center w-10 h-10 rounded-full border border-white ${index === 0 ? 'bg-victory-blue' : 'bg-slate-grey-light'} text-white shadow shrink-0 md:order-1 md:group-odd:-translate-x-1/2 md:group-even:translate-x-1/2 z-10 font-bold`}>
                                            {index + 1}
                                        </div>
                                        <div className="w-[calc(100%-4rem)] md:w-[calc(50%-2.5rem)] bg-white p-4 rounded border border-slate-100 shadow-sm">
                                            <div className="font-bold text-slate-grey-dark mb-1">{step.title}</div>
                                            <div className="text-slate-grey text-sm">{step.description}</div>
                                        </div>
                                    </StaggerItem>
                                ))}

                            </StaggerContainer>
                        </div>
                    </div>

                    {/* Right Column: Application Form */}
                    <div className="lg:col-span-1">
                        <FadeIn className="bg-victory-blue text-white p-8 rounded-xl shadow-2xl sticky top-24" delay={0.2}>
                            <h2 className="text-2xl font-serif font-bold mb-6 text-center border-b border-white/20 pb-4">Express Interest</h2>
                            <form className="space-y-4">
                                <div>
                                    <label className="block text-xs font-bold uppercase tracking-wider mb-2 opacity-80">Child&apos;s Name</label>
                                    <input type="text" className="w-full px-4 py-3 rounded bg-white/10 border border-white/20 focus:bg-white/20 focus:border-white outline-none transition-all placeholder-white/30 text-white" placeholder="First Name" />
                                </div>
                                <div>
                                    <label className="block text-xs font-bold uppercase tracking-wider mb-2 opacity-80">Surname</label>
                                    <input type="text" className="w-full px-4 py-3 rounded bg-white/10 border border-white/20 focus:bg-white/20 focus:border-white outline-none transition-all placeholder-white/30 text-white" placeholder="Last Name" />
                                </div>
                                <div>
                                    <label className="block text-xs font-bold uppercase tracking-wider mb-2 opacity-80">Current Level</label>
                                    <select className="w-full px-4 py-3 rounded bg-white/10 border border-white/20 focus:bg-white/20 focus:border-white outline-none transition-all text-white appearance-none">
                                        <option className="text-slate-grey">Grade 6</option>
                                        <option className="text-slate-grey">Grade 7</option>
                                        <option className="text-slate-grey">Form 1</option>
                                        <option className="text-slate-grey">Form 2</option>
                                        <option className="text-slate-grey">Form 3</option>
                                        <option className="text-slate-grey">Lower 6</option>
                                    </select>
                                </div>
                                <div>
                                    <label className="block text-xs font-bold uppercase tracking-wider mb-2 opacity-80">Parent Email</label>
                                    <input type="email" className="w-full px-4 py-3 rounded bg-white/10 border border-white/20 focus:bg-white/20 focus:border-white outline-none transition-all placeholder-white/30 text-white" placeholder="email@address.com" />
                                </div>
                                <button type="button" className="w-full mt-4 bg-victory-red text-white font-bold py-4 rounded shadow-lg hover:bg-red-600 transition-all transform hover:-translate-y-1">
                                    Start Application
                                </button>
                                <p className="text-center text-xs opacity-60 mt-4">
                                    Admissions Office: {contact.phoneMain || '+263 77 123 4567'}<br />
                                    {contact.emailAdmissions || 'admissions@victorycollege.ac.zw'}
                                </p>
                            </form>
                        </FadeIn>
                    </div>
                </div>
            </div>
        </main>
    )
}
