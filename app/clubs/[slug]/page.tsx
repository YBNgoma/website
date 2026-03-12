import Image from 'next/image'
import Link from 'next/link'

export const runtime = 'edge'

// Simple mock data function for demo purposes
// In production this would come from PayloadCMS
function getClubData(slug: string) {
    const clubs: Record<string, any> = {
        'debate': {
            name: "Debate Society",
            image: "/images/prize-giving-group.jpg",
            description: "Sharpening minds and tongues through rigorous intellectual discourse. Our debate team competes at national levels, fostering critical thinking and public speaking confidence.",
            activities: ["Weekly Debates", "Public Speaking Workshops", "National Competitions", "Model UN"],
            patron: "Mrs. T. Dube"
        },
        'robotics': {
            name: "Robotics Club",
            image: "/images/staff-meeting.jpg",
            description: "Designing the future. Students learn coding, engineering, and automation principles by building functional robots for various challenges.",
            activities: ["Arduino Programming", "Bot Building", "Tech Fairs", "Hackathons"],
            patron: "Mr. G. Moyo"
        },
        'chess': {
            name: "Chess Club",
            image: "/images/prefects-trio.jpg",
            description: "The game of kings. Developing strategic foresight, patience, and concentration through competitive chess.",
            activities: ["Internal Leagues", "Grandmaster Studies", "Inter-Schools Tournaments"],
            patron: "Mr. S. Ndlovu"
        },
        'drama': {
            name: "Drama Club",
            image: "/images/prize-giving-group.jpg",
            description: "Bringing stories to life. A creative outlet for aspiring actors, directors, and stagehands.",
            activities: ["Annual School Play", "Improv Nights", "Talent Shows"],
            patron: "Ms. R. Washaya"
        },
        'taekwondo': {
            name: "Taekwondo Club",
            image: "/images/prize-giving-group.jpg",
            description: "Bringing stories to life. A creative outlet for aspiring actors, directors, and stagehands.",
            activities: ["Annual School Play", "Improv Nights", "Talent Shows"],
            patron: "Ms. R. Washaya"
        },
        'swimming': {
            name: "Swimming Club",
            image: "/images/staff-meeting.jpg",
            description: "Designing the future. Students learn coding, engineering, and automation principles by building functional robots for various challenges.",
            activities: ["Arduino Programming", "Bot Building", "Tech Fairs", "Hackathons"],
            patron: "Mr. G. Moyo"
        },
    }

    return clubs[slug] || {
        name: "Club Details",
        image: "/images/logo.png",
        description: "Details for this club are coming soon.",
        activities: [],
        patron: "Staff Member"
    }
}

export default async function ClubDetailPage({ params }: { params: Promise<{ slug: string }> }) {
    const slug = (await params).slug
    const club = getClubData(slug)

    return (
        <main className="min-h-screen bg-off-white">
            {/* Hero Section */}
            <section className="relative h-[50vh] flex items-center justify-center overflow-hidden">
                <div className="absolute inset-0 bg-slate-grey-dark">
                    <Image
                        src={club.image}
                        fill
                        alt={club.name}
                        className="object-cover object-top opacity-50"
                        priority
                    />
                </div>
                <div className="relative z-10 text-center container px-4">
                    <div className="inline-block px-4 py-1 bg-victory-red text-white text-sm font-bold rounded-full mb-4 uppercase tracking-widest">
                        Extracurricular
                    </div>
                    <h1 className="text-5xl md:text-7xl font-serif font-bold text-pure-white mb-2">{club.name}</h1>
                </div>
            </section>

            {/* Content Section */}
            <section className="container mx-auto px-4 py-16">
                <div className="grid md:grid-cols-3 gap-12">
                    {/* Main Content */}
                    <div className="md:col-span-2">
                        <div className="bg-white p-8 rounded-xl shadow-lg border-t-4 border-victory-blue">
                            <h2 className="text-3xl font-serif font-bold text-victory-blue mb-6">About the Club</h2>
                            <p className="text-slate-grey text-lg leading-relaxed mb-8">
                                {club.description}
                            </p>

                            <h3 className="text-2xl font-serif font-bold text-victory-blue mb-4">What We Do</h3>
                            <ul className="space-y-4">
                                {club.activities.map((activity: string, index: number) => (
                                    <li key={index} className="flex items-center text-slate-grey p-4 bg-off-white rounded-lg hover:bg-light-grey transition-colors">
                                        <div className="w-10 h-10 bg-victory-red/10 rounded-full flex items-center justify-center mr-4 text-victory-red font-bold">
                                            {index + 1}
                                        </div>
                                        {activity}
                                    </li>
                                ))}
                            </ul>
                        </div>
                    </div>

                    {/* Sidebar */}
                    <div className="space-y-8">
                        {/* Key Info Card */}
                        <div className="bg-white p-8 rounded-xl shadow-lg border-l-4 border-victory-red">
                            <h3 className="font-bold text-slate-grey-dark uppercase tracking-wider mb-6">Club Information</h3>

                            <div className="space-y-6">
                                <div>
                                    <p className="text-xs text-slate-grey-light uppercase font-bold">Patron</p>
                                    <p className="text-lg font-serif text-victory-blue">{club.patron}</p>
                                </div>
                                <div>
                                    <p className="text-xs text-slate-grey-light uppercase font-bold">Meeting Times</p>
                                    <p className="text-lg text-slate-grey">Fridays, 2:00 PM</p>
                                </div>
                                <div>
                                    <p className="text-xs text-slate-grey-light uppercase font-bold">Location</p>
                                    <p className="text-lg text-slate-grey">Main Hall / Block B</p>
                                </div>
                            </div>

                            <button className="w-full mt-8 py-3 bg-victory-blue text-white font-bold rounded hover:bg-victory-blue-light transition-colors shadow-md">
                                Join This Club
                            </button>
                        </div>

                        {/* More Link */}
                        <div className="text-center">
                            <Link href="/clubs" className="text-victory-red font-bold hover:underline">
                                &larr; Back to all Clubs
                            </Link>
                        </div>
                    </div>
                </div>
            </section>
        </main>
    )
}
