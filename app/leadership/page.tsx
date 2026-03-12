import Image from 'next/image'

import PageHero from '@/components/common/PageHero'
import config from '@/payload.config'
import { getPayload } from 'payload'

export default async function LeadershipPage() {
    const payload = await getPayload({ config })
    const staffRes = await payload.find({
        collection: 'staff',
        limit: 100,
    })

    const allStaff = staffRes.docs;

    const formatStaff = (staffRecord: any) => ({
        name: staffRecord.name,
        role: staffRecord.role,
        image: staffRecord.image && typeof staffRecord.image === 'object' && staffRecord.image.url ? staffRecord.image.url : '/images/staff-new-1.png'
    })

    const cmsLeadership = allStaff.filter(s => s.category === 'leadership').map(formatStaff);
    const cmsTeachers = allStaff.filter(s => s.category === 'academic').map(formatStaff);
    const cmsAncillary = allStaff.filter(s => s.category === 'ancillary').map(formatStaff);

    const leadership = cmsLeadership.length > 0 ? cmsLeadership : [
        { name: "S. Ncube", role: "Head of School", image: "/images/staff-new-1.png" }, // Assuming first image is Head
    ]

    const teachers = cmsTeachers.length > 0 ? cmsTeachers : [
        { name: "S. Ndlovu", role: "Senior Teacher", image: "/images/staff-new-2.png" },
        { name: "Mr. Khumalo", role: "Teacher", image: "/images/staff-new-3.png" },
        { name: "Mr. Ngoma", role: "Teacher", image: "/images/staff-new-1.png" }, // Reusing images for now as we only have 3
        { name: "Y.V. Mlilo", role: "Teacher", image: "/images/staff-new-2.png" },
        { name: "R. Washaya", role: "Teacher", image: "/images/staff-new-3.png" },
        { name: "P. Mathumo", role: "Teacher", image: "/images/staff-new-1.png" },
    ]

    const ancillary = cmsAncillary.length > 0 ? cmsAncillary : [
        { name: "Support Staff Team", role: "Ancillary Sevices", image: "/images/staff-meeting.jpg" } // Using group photo for ancillary
    ]

    return (
        <main className="min-h-screen bg-off-white">
            <PageHero
                title="Leadership & Team"
                subtitle="The dedicated professionals guiding The Victory College towards a brighter future."
                image="/images/staff-meeting.jpg"
                pillText="Our People"
            />

            <section className="section container mx-auto px-4 space-y-20">

                {/* Head of School */}
                <div className="text-center">
                    <h2 className="text-3xl font-serif font-bold text-slate-grey-dark mb-12 relative inline-block">
                        School Leadership
                        <div className="absolute bottom-0 left-0 right-0 h-1 bg-victory-red mt-2"></div>
                    </h2>
                    <div className="flex justify-center items-center w-full">
                        {leadership.map((leader, i) => (
                            <div key={i} className="bg-white rounded-xl shadow-xl hover:shadow-2xl transition-all w-full md:w-auto min-w-[350px] max-w-2xl border-t-4 border-victory-red p-8">
                                <div className="relative w-48 h-48 mx-auto mb-6 bg-slate-100 rounded-full flex items-center justify-center border-4 border-victory-blue-light/10">
                                    {/* Placeholder Icon */}
                                    <svg className="w-24 h-24 text-slate-300" fill="currentColor" viewBox="0 0 24 24">
                                        <path d="M12 12c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm0 2c-2.67 0-8 1.34-8 4v2h16v-2c0-2.66-5.33-4-8-4z" />
                                    </svg>
                                </div>
                                <div className="text-center">
                                    <h3 className="text-2xl font-serif font-bold text-slate-grey-dark mb-2">{leader.name}</h3>
                                    <p className="text-victory-red font-bold uppercase tracking-wider text-sm">{leader.role}</p>
                                </div>
                            </div>
                        ))}
                    </div>
                </div>

                {/* Teachers */}
                <div>
                    <h2 className="text-3xl font-serif font-bold text-slate-grey-dark mb-12 text-center">Academic Staff</h2>
                    <div className="grid md:grid-cols-3 lg:grid-cols-3 gap-8">
                        {teachers.map((teacher, i) => (
                            <div key={i} className="bg-white rounded-lg p-6 shadow-md hover:shadow-xl transition-all group border-b-2 border-transparent hover:border-victory-red">
                                <div className="relative w-32 h-32 mx-auto mb-4 bg-slate-100 rounded-full flex items-center justify-center group-hover:bg-victory-red/5 transition-colors">
                                    <svg className="w-16 h-16 text-slate-300 group-hover:text-victory-red/50 transition-colors" fill="currentColor" viewBox="0 0 24 24">
                                        <path d="M12 12c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm0 2c-2.67 0-8 1.34-8 4v2h16v-2c0-2.66-5.33-4-8-4z" />
                                    </svg>
                                </div>
                                <div className="text-center">
                                    <h3 className="text-xl font-bold text-slate-grey-dark mb-1">{teacher.name}</h3>
                                    <p className="text-slate-grey-light text-sm">{teacher.role}</p>
                                </div>
                            </div>
                        ))}
                    </div>
                </div>

                {/* Ancillary Staff */}
                <div>
                    <h2 className="text-3xl font-serif font-bold text-slate-grey-dark mb-12 text-center">Ancillary Staff</h2>
                    <div className="grid md:grid-cols-1 gap-8 max-w-4xl mx-auto">
                        {ancillary.map((member, i) => (
                            <div key={i} className="bg-white rounded-xl p-8 shadow-lg flex flex-col md:flex-row items-center gap-8 border-l-4 border-slate-grey">
                                <div className="relative w-full md:w-1/3 h-48 rounded-lg overflow-hidden shadow-inner">
                                    <Image src={member.image} alt={member.name} fill className="object-cover" />
                                </div>
                                <div className="w-full md:w-2/3">
                                    <h3 className="text-2xl font-serif font-bold text-slate-grey-dark mb-2">{member.name}</h3>
                                    <p className="text-victory-red font-bold uppercase mb-4">{member.role}</p>
                                    <p className="text-slate-grey leading-relaxed">
                                        Our support staff are the backbone of our daily operations, ensuring a safe, clean, and conducive environment for learning.
                                    </p>
                                </div>
                            </div>
                        ))}
                    </div>
                </div>

            </section>
        </main>
    )
}
