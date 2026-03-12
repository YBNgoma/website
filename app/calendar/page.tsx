import PageHero from '@/components/common/PageHero'
import config from '@/payload.config'
import { getPayload } from 'payload'

export const dynamic = 'force-dynamic'

// Helper to get nice colors for tags
const getTagColor = (tag: string) => {
    switch (tag) {
        case 'academic':
            return 'bg-blue-100 text-victory-blue'
        case 'sports':
        case 'swimming-gala':
        case 'football-match':
            return 'bg-green-100 text-green-700'
        case 'arts':
        case 'drama-performance':
            return 'bg-purple-100 text-purple-700'
        default:
            return 'bg-slate-100 text-slate-700'
    }
}

export default async function CalendarPage() {
    const payload = await getPayload({ config })

    // Fetch upcoming events from CMS
    const eventRes = await payload.find({
        collection: 'events',
        sort: 'date', // Ascending, next events first
        where: {
            date: {
                greater_than_equal: new Date().toISOString()
            }
        },
        limit: 10,
    })

    const events = eventRes.docs

    return (
        <main className="min-h-screen bg-off-white">
            <PageHero
                title="School Calendar"
                subtitle="Keep track of term dates, sporting fixtures, exams, and special events."
                image="/images/staff-meeting.jpg"
                pillText="Term 1 2026"
            />

            <div className="container mx-auto px-4 py-16 -mt-20 relative z-20">
                <div className="grid lg:grid-cols-3 gap-8">
                    {/* Main Events List */}
                    <div className="lg:col-span-2 space-y-8">
                        <div className="bg-white rounded-xl shadow-lg overflow-hidden">
                            <div className="bg-victory-blue p-6 flex justify-between items-center text-white">
                                <h2 className="text-2xl font-serif font-bold">Upcoming Events</h2>
                                <span className="opacity-80 font-bold">
                                    {new Date().toLocaleDateString('en-US', { month: 'long', year: 'numeric' })}
                                </span>
                            </div>

                            <div className="divide-y divide-slate-100">
                                {events.length === 0 ? (
                                    <div className="p-8 text-center text-slate-grey">
                                        No upcoming events found.
                                    </div>
                                ) : (
                                    events.map((event) => {
                                        const eventDate = new Date(event.date)
                                        return (
                                            <div key={event.id} className="p-6 flex gap-6 hover:bg-off-white transition-colors group">
                                                <div className="flex flex-col items-center justify-center w-20 h-20 bg-slate-50 rounded-lg border border-slate-200 shrink-0 group-hover:border-victory-red transition-colors">
                                                    <span className="text-victory-red font-bold text-2xl">
                                                        {eventDate.getDate().toString().padStart(2, '0')}
                                                    </span>
                                                    <span className="text-xs uppercase text-slate-grey font-bold">
                                                        {eventDate.toLocaleDateString('en-US', { month: 'short' })}
                                                    </span>
                                                </div>
                                                <div>
                                                    <div className={`inline-block px-2 py-0.5 text-[10px] font-bold uppercase tracking-wider rounded-sm mb-2 ${getTagColor(event.tag)}`}>
                                                        {event.tag?.replace('-', ' ')}
                                                    </div>
                                                    <h3 className="text-xl font-bold text-slate-grey-dark mb-1">{event.title}</h3>
                                                    <p className="text-slate-grey text-sm mb-2">
                                                        {event.time && `${event.time} • `}{event.location}
                                                    </p>
                                                    {/* We can render the richText description here if needed, or a summary */}
                                                </div>
                                            </div>
                                        )
                                    })
                                )}
                            </div>
                        </div>
                    </div>

                    {/* Sidebar Term Dates */}
                    <div className="lg:col-span-1">
                        <div className="bg-white p-6 rounded-xl shadow-lg sticky top-24 border-l-4 border-victory-red">
                            <h3 className="text-xl font-serif font-bold text-slate-grey-dark mb-6">Term Dates 2026</h3>

                            <div className="space-y-6">
                                <div>
                                    <p className="text-xs font-bold text-slate-grey-light uppercase mb-1">Term 1</p>
                                    <p className="font-bold text-victory-blue">12 Jan – 10 Apr</p>
                                    <p className="text-sm text-slate-grey mt-1">Half Term: 20-23 Feb</p>
                                </div>
                                <div className="w-full h-px bg-slate-100"></div>
                                <div>
                                    <p className="text-xs font-bold text-slate-grey-light uppercase mb-1">Term 2</p>
                                    <p className="font-bold text-victory-blue">12 May – 07 Aug</p>
                                    <p className="text-sm text-slate-grey mt-1">Half Term: 26-29 Jun</p>
                                </div>
                                <div className="w-full h-px bg-slate-100"></div>
                                <div>
                                    <p className="text-xs font-bold text-slate-grey-light uppercase mb-1">Term 3</p>
                                    <p className="font-bold text-victory-blue">08 Sep – 04 Dec</p>
                                    <p className="text-sm text-slate-grey mt-1">Half Term: 16-19 Oct</p>
                                </div>
                            </div>

                            <button className="w-full mt-8 bg-slate-grey-dark text-white font-bold py-3 rounded hover:bg-black transition-colors">
                                Download Term Card
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </main>
    )
}
