import Image from 'next/image'
import Link from 'next/link'

// Quick data for clubs using our new image assets
const clubs = [
    {
        name: "Debate Society",
        image: "/images/prize-giving-group.jpg", // Using group photo
        description: "Sharpening minds and tongues. Provincial champions 2024.",
        category: "Intellectual"
    },
    {
        name: "Prefects Board",
        image: "/images/prefects-trio.jpg", // Using the trio red blazer photo
        description: "Leadership in action. Serving the school community with pride.",
        category: "Leadership"
    },
    {
        name: "Outstanding Achievers",
        image: "/images/best-students.jpg", // Student receiving award
        description: "Recognizing academic excellence and hard work.",
        category: "Academic"
    },
    {
        name: "Robotics Club",
        image: "/images/staff-meeting.jpg", // Using staff photo as demo filler
        description: "Building the future, one bot at a time.",
        category: "STEM"
    },
    {
        name: "Drama Club",
        image: "/images/prize-giving-group.jpg", // Recycling prize giving as generic group
        description: "All the world's a stage.",
        category: "Arts"
    },
    {
        name: "Chess Club",
        image: "/images/prefects-trio.jpg", // Recycling prefects as generic team
        description: "Strategy and patience.",
        category: "Intellectual"
    }

]

import PageHero from '@/components/common/PageHero'

export default function ClubsPage() {
    return (
        <main className="min-h-screen bg-off-white">
            <PageHero
                title="Clubs & Societies"
                subtitle="Beyond the classroom, we build character through diverse extracurricular activities."
                image="/images/prize-giving-group.jpg"
                pillText="Student Life"
            />

            <section className="section container mx-auto px-4">
                <div className="grid md:grid-cols-2 lg:grid-cols-3 gap-8">
                    {clubs.map((club, i) => (
                        <div key={i} className="bg-white rounded-xl overflow-hidden shadow-lg hover:shadow-2xl transition-all group">
                            <div className="relative h-64 overflow-hidden">
                                <Image
                                    src={club.image}
                                    alt={club.name}
                                    fill
                                    className="object-cover object-top group-hover:scale-105 transition-transform duration-500"
                                />
                                <div className="absolute top-4 left-4 bg-victory-red text-white text-xs font-bold px-3 py-1 rounded-full uppercase tracking-wider">
                                    {club.category}
                                </div>
                            </div>
                            <div className="p-6">
                                <h3 className="text-2xl font-bold text-victory-blue mb-2 font-serif">{club.name}</h3>
                                <p className="text-slate-grey mb-4">{club.description}</p>
                                <Link href={`/clubs/${club.name.toLowerCase().replace(/ /g, '-')}`} className="text-victory-red font-bold hover:underline">
                                    Learn More &rarr;
                                </Link>
                            </div>
                        </div>
                    ))}
                </div>
            </section>
        </main>
    )
}
