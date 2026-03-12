import PageHero from '@/components/common/PageHero'
import Link from 'next/link'

export default function ParentsPage() {
    return (
        <main className="min-h-screen bg-off-white">
            <PageHero
                title="Parents Area"
                subtitle="Resources, updates, and portals for The Victory College families."
                image="/images/campus-arial.png"
                pillText="Community"
            />

            <div className="container mx-auto px-4 py-16 -mt-20 relative z-20">
                <div className="grid md:grid-cols-2 lg:grid-cols-3 gap-8">
                    {/* Portal Login Card */}
                    <div className="bg-victory-blue text-white p-8 rounded-xl shadow-xl flex flex-col items-center text-center col-span-full lg:col-span-1 lg:row-span-2">
                        <div className="w-20 h-20 bg-white/10 rounded-full flex items-center justify-center text-4xl mb-6">
                            🔐
                        </div>
                        <h2 className="text-3xl font-serif font-bold mb-4">Parent Portal</h2>
                        <p className="mb-8 opacity-90 leading-relaxed">
                            Access academic reports, fee statements, and update your contact details securely.
                        </p>
                        <Link href="/parents/portal" className="w-full bg-victory-red text-white font-bold py-4 rounded shadow-lg hover:bg-white hover:text-victory-red transition-all block text-center">
                            Login to Portal
                        </Link>
                        <p className="mt-4 text-xs opacity-60">
                            Having trouble logging in? <Link href="/contact" className="underline hover:text-white">Contact IT Support</Link>
                        </p>
                    </div>

                    {/* Quick Link: Calendar */}
                    <Link href="/calendar" className="bg-white p-6 rounded-xl shadow-md hover:shadow-xl transition-all group border-l-4 border-victory-red">
                        <div className="w-12 h-12 bg-victory-red/10 rounded-lg flex items-center justify-center text-2xl mb-4 group-hover:bg-victory-red group-hover:text-white transition-colors">
                            📅
                        </div>
                        <h3 className="text-xl font-bold text-slate-grey-dark mb-2">School Calendar</h3>
                        <p className="text-sm text-slate-grey">View term dates and upcoming events.</p>
                    </Link>

                    {/* Quick Link: Newsletter */}
                    <Link href="/newsletter" className="bg-white p-6 rounded-xl shadow-md hover:shadow-xl transition-all group border-l-4 border-victory-blue">
                        <div className="w-12 h-12 bg-victory-blue/10 rounded-lg flex items-center justify-center text-2xl mb-4 group-hover:bg-victory-blue group-hover:text-white transition-colors">
                            📰
                        </div>
                        <h3 className="text-xl font-bold text-slate-grey-dark mb-2">Newsletters</h3>
                        <p className="text-sm text-slate-grey">Read the latest Victory Voice updates.</p>
                    </Link>

                    {/* Quick Link: Uniforms */}
                    <div className="bg-white p-6 rounded-xl shadow-md hover:shadow-xl transition-all group border-l-4 border-slate-grey">
                        <div className="w-12 h-12 bg-slate-grey/10 rounded-lg flex items-center justify-center text-2xl mb-4 group-hover:bg-slate-grey group-hover:text-white transition-colors">
                            👔
                        </div>
                        <h3 className="text-xl font-bold text-slate-grey-dark mb-2">Uniform Shop</h3>
                        <p className="text-sm text-slate-grey">Price lists and opening hours.</p>
                    </div>

                    {/* Quick Link: Policies */}
                    <div className="bg-white p-6 rounded-xl shadow-md hover:shadow-xl transition-all group border-l-4 border-slate-grey">
                        <div className="w-12 h-12 bg-slate-grey/10 rounded-lg flex items-center justify-center text-2xl mb-4 group-hover:bg-slate-grey group-hover:text-white transition-colors">
                            📋
                        </div>
                        <h3 className="text-xl font-bold text-slate-grey-dark mb-2">School Policies</h3>
                        <p className="text-sm text-slate-grey">Code of conduct and handbook.</p>
                    </div>
                </div>

                {/* FAQ Style Section */}
                <div className="mt-16 bg-white rounded-xl shadow p-8">
                    <h2 className="text-2xl font-serif font-bold text-victory-blue mb-6">Frequently Asked Questions</h2>
                    <div className="space-y-4">
                        <details className="group border border-slate-100 rounded-lg open:bg-off-white open:border-victory-blue/20">
                            <summary className="flex cursor-pointer items-center justify-between p-4 font-bold text-slate-grey-dark">
                                How do I pay school fees?
                                <span className="transition group-open:rotate-180">▼</span>
                            </summary>
                            <div className="p-4 pt-0 text-slate-grey text-sm leading-relaxed">
                                Fees can be paid via bank transfer or at the Bursar's office. Please reference your child's student number. Banking details are available on the fee invoice.
                            </div>
                        </details>
                        <details className="group border border-slate-100 rounded-lg open:bg-off-white open:border-victory-blue/20">
                            <summary className="flex cursor-pointer items-center justify-between p-4 font-bold text-slate-grey-dark">
                                What are the sports practice times?
                                <span className="transition group-open:rotate-180">▼</span>
                            </summary>
                            <div className="p-4 pt-0 text-slate-grey text-sm leading-relaxed">
                                Sports practice generally runs from 2:00 PM to 4:00 PM on Mon, Tue, and Thu. Matches are usually held on Saturdays. Please check the specific schedule for your child's sport.
                            </div>
                        </details>
                    </div>
                </div>
            </div>
        </main>
    )
}
