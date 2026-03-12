import PageHero from '@/components/common/PageHero'
import Link from 'next/link'

export default function NewsPage() {
    return (
        <main className="min-h-screen bg-off-white">
            <PageHero
                title="Latest News"
                subtitle="Stories of success, innovation, and daily life at The Victory College."
                image="/images/prize-giving-group.jpg"
                pillText="School News"
            />

            <div className="container mx-auto px-4 py-16 -mt-20 relative z-20">
                {/* Featured Story */}
                <div className="bg-white rounded-xl shadow-2xl overflow-hidden mb-16 grid md:grid-cols-2">
                    <div className="bg-slate-900 relative h-64 md:h-auto min-h-[300px]">
                        <div className="absolute inset-0 bg-gradient-to-t from-black/80 to-transparent z-10"></div>
                        {/* Placeholder for featured image */}
                        <div className="absolute inset-0 flex items-center justify-center text-white/20 text-6xl">📰</div>
                    </div>
                    <div className="p-8 md:p-12 flex flex-col justify-center">
                        <span className="text-victory-red font-bold uppercase tracking-widest text-xs mb-4">Featured Story • 5 Feb 2026</span>
                        <h2 className="text-3xl font-serif font-bold text-slate-grey-dark mb-4 group-hover:text-victory-blue transition-colors">
                            Victory College Debate Team Wins Nationals
                        </h2>
                        <p className="text-slate-grey text-lg mb-6">
                            Our seniors showcased exceptional oratorical skills and critical thinking, bringing home the trophy for the third consecutive year.
                        </p>
                        <Link href="#" className="text-victory-blue font-bold uppercase tracking-wider text-sm hover:underline">Read Full Story &rarr;</Link>
                    </div>
                </div>

                {/* News Grid */}
                <div className="grid md:grid-cols-2 lg:grid-cols-3 gap-8">
                    {[1, 2, 3, 4, 5, 6].map(i => (
                        <div key={i} className="bg-white rounded-lg shadow-md hover:shadow-xl transition-all duration-300 group overflow-hidden border border-slate-100">
                            {/* Image Placeholder */}
                            <div className="h-48 bg-slate-grey-light/10 relative overflow-hidden group-hover:bg-slate-grey-light/20 transition-colors">
                                <div className="absolute top-4 left-4 bg-white/90 px-3 py-1 rounded text-xs font-bold text-slate-grey-dark">
                                    Feb {i}, 2026
                                </div>
                            </div>
                            <div className="p-6">
                                <span className="text-xs font-bold text-victory-blue uppercase tracking-widest mb-2 block">Academics</span>
                                <h3 className="text-xl font-bold text-slate-grey-dark mb-3 group-hover:text-victory-red transition-colors line-clamp-2">
                                    Students Excel in Cambridge IGCSE Exams
                                </h3>
                                <p className="text-slate-grey text-sm line-clamp-3 mb-4">
                                    We are proud to announce another year of stellar results across all departments, setting a new record for A* grades.
                                </p>
                                <Link href="#" className="text-slate-grey-dark font-bold text-sm hover:text-victory-red transition-colors flex items-center">
                                    Read More <span className="ml-2 bg-slate-100 rounded-full w-6 h-6 flex items-center justify-center text-xs group-hover:bg-victory-red group-hover:text-white transition-colors">&rarr;</span>
                                </Link>
                            </div>
                        </div>
                    ))}
                </div>
            </div>
        </main>
    )
}
