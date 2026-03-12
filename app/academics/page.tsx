import PageHero from '@/components/common/PageHero'
import Link from 'next/link'
import { FadeIn, StaggerContainer, StaggerItem } from '@/components/common/MotionWrappers'
import config from '@/payload.config'
import { getPayload } from 'payload'

export default async function AcademicsPage() {
    const payload = await getPayload({ config })

    const subjectsRes = await payload.find({
        collection: 'subjects',
        limit: 100,
    })

    const subjects = subjectsRes.docs.length > 0 ? subjectsRes.docs : [
        { name: "Mathematics", icon: "📐", description: "Developing logical reasoning and problem-solving skills." },
        { name: "Sciences", icon: "🔬", description: "Physics, Chemistry, and Biology laboratories." },
        { name: "Languages", icon: "🗣️", description: "English, Shona, Ndebele, and French." },
        { name: "Humanities", icon: "🌍", description: "History, Geography, and Divinity." },
        { name: "Computer Science", icon: "💻", description: "Coding, robotics, and digital literacy." },
        { name: "Commercials", icon: "📊", description: "Business Studies, Accounts, and Economics." },
        { name: "Arts & Culture", icon: "🎨", description: "Visual Arts, Music, and Drama." },
        { name: "Physical Ed", icon: "🏃", description: "Physical fitness and sports theory." },
    ]

    return (
        <main className="min-h-screen bg-off-white">
            <PageHero
                title="Academic Excellence"
                subtitle="Fostering intellectual curiosity and academic rigor through our comprehensive Cambridge curriculum."
                image="/images/staff-meeting.jpg"
                pillText="Curriculum"
            />

            {/* Curriculum Levels */}
            <section className="container mx-auto px-4 py-16 -mt-20 relative z-20">
                <StaggerContainer className="grid md:grid-cols-3 gap-8">
                    {[
                        { title: 'Lower Secondary', form: 'Form 1-2', color: 'border-victory-blue', desc: 'A broad foundation emphasizing core skills in literacy, numeracy, and scientific inquiry.' },
                        { title: 'IGCSE', form: 'Form 3-4', color: 'border-victory-red', desc: 'Rigorous preparation for international examinations with a wide choice of subjects.' },
                        { title: 'Advanced Level', form: 'Form 5-6', color: 'border-victory-blue', desc: 'Specialized study preparing students for top-tier university placement globally.' }
                    ].map((level, i) => (
                        <StaggerItem key={i} className={`bg-white p-8 rounded-xl shadow-lg hover:shadow-2xl transition-all duration-300 border-t-4 ${level.color} group relative overflow-hidden`}>
                            <div className="absolute top-0 right-0 p-4 opacity-5 group-hover:opacity-10 transition-opacity">
                                <span className="text-6xl font-serif font-bold text-slate-grey">0{i + 1}</span>
                            </div>
                            <span className="text-xs font-bold uppercase tracking-wider text-slate-grey-light mb-2 block">{level.form}</span>
                            <h3 className="text-2xl font-serif font-bold text-slate-grey-dark mb-4 group-hover:text-victory-blue transition-colors">{level.title}</h3>
                            <p className="text-slate-grey leading-relaxed mb-6">{level.desc}</p>
                            <ul className="space-y-2 text-sm text-slate-grey-light mb-6">
                                <li className="flex items-center"><span className="w-1.5 h-1.5 bg-victory-red rounded-full mr-2"></span>Cambridge Syllabus</li>
                                <li className="flex items-center"><span className="w-1.5 h-1.5 bg-victory-red rounded-full mr-2"></span>Expert Faculty</li>
                            </ul>
                            <Link href="#" className="text-victory-red font-bold hover:underline text-sm uppercase tracking-wide">View Subjects &rarr;</Link>
                        </StaggerItem>
                    ))}
                </StaggerContainer>
            </section>

            {/* Departments Grid */}
            <section className="bg-white py-20">
                <div className="container mx-auto px-4">
                    <FadeIn className="text-center mb-16 max-w-2xl mx-auto">
                        <h5 className="text-victory-red font-bold uppercase tracking-widest mb-2">Our Faculties</h5>
                        <h2 className="text-4xl font-serif font-bold text-slate-grey-dark mb-4">A Diverse Range of Subjects</h2>
                        <p className="text-slate-grey">We offer a holistic education pattern that allows students to explore their passions and find their strengths.</p>
                    </FadeIn>

                    <StaggerContainer className="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                        {subjects.map((subj, idx) => (
                            <StaggerItem key={idx} className="bg-off-white p-6 rounded-xl border border-slate-100 hover:border-victory-blue/30 hover:shadow-lg transition-all group hover:-translate-y-1">
                                <div className="flex items-start justify-between mb-4">
                                    <div className="text-3xl p-3 bg-white rounded-lg shadow-sm group-hover:scale-110 transition-transform">{subj.icon}</div>
                                </div>
                                <h4 className="font-bold text-lg text-slate-grey-dark mb-2 group-hover:text-victory-blue transition-colors">{subj.name}</h4>
                                <p className="text-sm text-slate-grey leading-snug">{subj.description}</p>
                            </StaggerItem>
                        ))}
                    </StaggerContainer>
                </div>
            </section>
        </main>
    )
}
