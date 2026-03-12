import PageHero from '@/components/common/PageHero'
import config from '@/payload.config'
import { getPayload } from 'payload'

export default async function ContactPage() {
    const payload = await getPayload({ config })
    const settings = await payload.findGlobal({ slug: 'marketing-settings' })
    const contact = settings?.contact || {
        address: '123 Victory Avenue\nHighlands, Harare\nZimbabwe',
        phoneMain: '+263 242 123 456',
        phoneAlt: '+263 77 987 6543',
        emailMain: 'info@victorycollege.ac.zw',
        emailAdmissions: 'admissions@victorycollege.ac.zw'
    }

    return (
        <main className="min-h-screen bg-off-white">
            <PageHero
                title="Contact Us"
                subtitle="We are here to help. Reach out to us with any questions about admissions, academics, or student life."
                image="/images/campus-arial.png"
            />

            <div className="container mx-auto px-4 py-16 -mt-20 relative z-20">
                <div className="grid lg:grid-cols-2 gap-12">
                    {/* Contact Form */}
                    <div className="bg-white p-8 rounded-xl shadow-lg border-t-4 border-victory-blue">
                        <h2 className="text-3xl font-serif font-bold text-victory-blue mb-6">Send us a Message</h2>
                        <form className="space-y-6">
                            <div className="grid md:grid-cols-2 gap-6">
                                <div>
                                    <label className="block text-sm font-bold text-slate-grey mb-2">Name</label>
                                    <input type="text" className="w-full px-4 py-3 rounded-lg border border-slate-grey-light/30 focus:border-victory-blue focus:ring-1 focus:ring-victory-blue outline-none transition-all" placeholder="John Doe" />
                                </div>
                                <div>
                                    <label className="block text-sm font-bold text-slate-grey mb-2">Email</label>
                                    <input type="email" className="w-full px-4 py-3 rounded-lg border border-slate-grey-light/30 focus:border-victory-blue focus:ring-1 focus:ring-victory-blue outline-none transition-all" placeholder="john@example.com" />
                                </div>
                            </div>
                            <div>
                                <label className="block text-sm font-bold text-slate-grey mb-2">Subject</label>
                                <select className="w-full px-4 py-3 rounded-lg border border-slate-grey-light/30 bg-white">
                                    <option>General Inquiry</option>
                                    <option>Admissions</option>
                                    <option>Fees & Finance</option>
                                    <option>Carrers</option>
                                </select>
                            </div>
                            <div>
                                <label className="block text-sm font-bold text-slate-grey mb-2">Message</label>
                                <textarea className="w-full px-4 py-3 rounded-lg border border-slate-grey-light/30 focus:border-victory-blue focus:ring-1 focus:ring-victory-blue outline-none transition-all h-32 resize-none" placeholder="How can we help you?"></textarea>
                            </div>
                            <button type="button" className="w-full bg-victory-blue text-white font-bold py-4 rounded-lg shadow-lg hover:shadow-xl hover:-translate-y-1 transition-all">
                                Send Message
                            </button>
                        </form>
                    </div>

                    {/* Contact Info Sidebar */}
                    <div className="space-y-8">
                        {/* Info Card */}
                        <div className="bg-victory-red text-white p-8 rounded-xl shadow-lg">
                            <h3 className="text-2xl font-serif font-bold mb-6 border-b border-white/20 pb-4">Contact Information</h3>
                            <div className="space-y-6">
                                <div className="flex items-start">
                                    <div className="w-10 h-10 bg-white/10 rounded-full flex items-center justify-center mr-4 shrink-0">
                                        📍
                                    </div>
                                    <div>
                                        <p className="font-bold uppercase text-sm opacity-70 mb-1">Visit Us</p>
                                        <p className="text-lg leading-relaxed whitespace-pre-line">
                                            {contact.address || '123 Victory Avenue\nHighlands, Harare\nZimbabwe'}
                                        </p>
                                    </div>
                                </div>
                                <div className="flex items-start">
                                    <div className="w-10 h-10 bg-white/10 rounded-full flex items-center justify-center mr-4 shrink-0">
                                        📞
                                    </div>
                                    <div>
                                        <p className="font-bold uppercase text-sm opacity-70 mb-1">Call Us</p>
                                        <p className="text-lg">
                                            {contact.phoneMain || '+263 242 123 456'}<br />
                                            {contact.phoneAlt || '+263 77 987 6543'}
                                        </p>
                                    </div>
                                </div>
                                <div className="flex items-start">
                                    <div className="w-10 h-10 bg-white/10 rounded-full flex items-center justify-center mr-4 shrink-0">
                                        ✉️
                                    </div>
                                    <div>
                                        <p className="font-bold uppercase text-sm opacity-70 mb-1">Email Us</p>
                                        <p className="text-lg">
                                            {contact.emailMain || 'info@victorycollege.ac.zw'}<br />
                                            {contact.emailAdmissions || 'admissions@victorycollege.ac.zw'}
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>

                        {/* Map Placeholder */}
                        <div className="bg-slate-300 rounded-xl h-64 shadow-inner flex items-center justify-center overflow-hidden relative">
                            {/* In a real app, this would be a Google Maps iframe */}
                            <div className="absolute inset-0 bg-slate-grey opacity-10 pattern-grid-lg"></div>
                            <p className="text-slate-grey font-bold z-10 flex items-center">
                                <span className="text-2xl mr-2">🗺️</span> Interactive Map Loading...
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </main>
    )
}
