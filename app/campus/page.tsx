import PageHero from '@/components/common/PageHero'
import config from '@/payload.config'
import { getPayload } from 'payload'

export default async function CampusPage() {
    const payload = await getPayload({ config })
    const facilitiesRes = await payload.find({
        collection: 'facilities',
        limit: 100,
    })

    const facilities = facilitiesRes.docs.length > 0 ? facilitiesRes.docs : [
        { title: 'Academic Block', description: 'Modern classrooms equipped with smart boards, science laboratories with cutting-edge equipment, and a well-stocked library.', icon: '📚', colorTheme: 'victory-red' },
        { title: 'Sports Facilities', description: 'Olympic-sized swimming pool, multi-purpose courts, athletics track, and fully-equipped gymnasium.', icon: '🏃', colorTheme: 'victory-blue' },
        { title: 'Arts Center', description: 'Theatre hall, music studios, art rooms, and dedicated spaces for creative expression.', icon: '🎭', colorTheme: 'victory-red' },
        { title: 'Boarding Houses', description: 'Comfortable dormitories with dedicated houseparents ensuring a safe, nurturing environment.', icon: '🏠', colorTheme: 'victory-blue' },
    ]

    return (
        <main className="min-h-screen bg-off-white">
            <PageHero
                title="Our Campus"
                subtitle="State-of-the-art facilities designed for holistic development and academic excellence."
                image="/images/best-students.jpg"
                pillText="Facilities"
            />

            <section className="section container mx-auto px-4">
                <div className="grid md:grid-cols-2 gap-12">
                    {facilities.map((facility: any, index: number) => (
                        <div key={index} className={`bg-white p-8 rounded-xl shadow-lg border-t-4 border-${facility.colorTheme || 'victory-blue'}`}>
                            <h3 className="text-2xl font-serif font-bold text-victory-blue mb-4">{facility.icon} {facility.title}</h3>
                            <p className="text-slate-grey">{facility.description}</p>
                        </div>
                    ))}
                </div>
            </section>
        </main>
    )
}
