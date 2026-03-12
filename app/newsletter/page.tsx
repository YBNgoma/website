import PageHero from '@/components/common/PageHero'
import Link from 'next/link'

export default function NewsletterPage() {
    return (
        <main className="min-h-screen bg-off-white">
            <PageHero
                title="Newsletter"
                subtitle="Stay connected with the heartbeat of Victory College. Monthly updates, student achievements, and upcoming events."
                image="/images/prize-giving-group.jpg"
                pillText="Victory Voice"
            />

            <div className="container mx-auto px-4 py-16 -mt-20 relative z-20">
                {/* Featured Newsletter */}
                <div className="bg-white rounded-xl shadow-xl overflow-hidden mb-16 border-t-4 border-victory-red">
                    <div className="grid md:grid-cols-2">
                        <div className="p-8 md:p-12 flex flex-col justify-center">
                            <div className="inline-block px-3 py-1 bg-victory-blue/10 text-victory-blue text-xs font-bold rounded-full mb-4 self-start">LATEST EDITION</div>
                            <h2 className="text-3xl md:text-4xl font-serif font-bold text-slate-grey-dark mb-4">February 2026: A Term of Triumph</h2>
                            <p className="text-slate-grey text-lg mb-8 leading-relaxed">
                                In this issue: Lower 6th orientation success stories, the Swimming Team breaks regional records, and a special message from the Headmaster on 'Resilience'.
                            </p>
                            <div className="flex flex-wrap gap-4">
                                <button className="bg-victory-red text-white font-bold py-3 px-8 rounded hover:bg-red-600 transition-colors shadow-md">
                                    Read Online
                                </button>
                                <button className="border-2 border-slate-grey-light text-slate-grey-dark font-bold py-3 px-8 rounded hover:border-victory-blue hover:text-victory-blue transition-colors">
                                    Download PDF
                                </button>
                            </div>
                        </div>
                        <div className="bg-slate-100 flex items-center justify-center p-12 relative overflow-hidden">
                            {/* visual placeholder for newsletter cover */}
                            <div className="absolute inset-0 bg-victory-blue/5 pattern-dots"></div>
                            <div className="relative w-48 h-64 bg-white shadow-2xl rotate-3 transition-transform hover:rotate-0 duration-500 border border-slate-200">
                                <div className="h-full w-full flex flex-col">
                                    <div className="h-1/3 bg-victory-blue p-4 text-white text-center font-serif font-bold flex items-center justify-center">
                                        VICTORY<br />VOICE
                                    </div>
                                    <div className="flex-1 p-4">
                                        <div className="w-full h-2 bg-slate-200 mb-2"></div>
                                        <div className="w-3/4 h-2 bg-slate-200 mb-4"></div>
                                        <div className="w-full h-24 bg-slate-100 mb-2"></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                {/* Archive Section */}
                <div>
                    <h3 className="text-2xl font-serif font-bold text-victory-blue mb-8 border-l-4 border-victory-red pl-4">Past Editions</h3>
                    <div className="grid md:grid-cols-3 gap-8">
                        {[1, 2, 3].map((item) => (
                            <div key={item} className="bg-white p-6 rounded-lg shadow-md hover:shadow-xl transition-shadow border border-gray-100 group">
                                <div className="flex justify-between items-start mb-4">
                                    <div className="w-12 h-12 bg-off-white rounded flex items-center justify-center text-2xl group-hover:bg-victory-blue/10 transition-colors">
                                        📄
                                    </div>
                                    <span className="text-xs font-bold text-slate-grey-light uppercase">Jan 2026</span>
                                </div>
                                <h4 className="text-xl font-bold text-slate-grey-dark mb-2 group-hover:text-victory-blue transition-colors">Term 1 Beginnings</h4>
                                <p className="text-sm text-slate-grey mb-4">Welcoming our new Form 1s and looking ahead...</p>
                                <Link href="#" className="text-victory-red font-bold text-sm hover:underline">Download PDF &rarr;</Link>
                            </div>
                        ))}
                    </div>
                </div>
            </div>
        </main>
    )
}
