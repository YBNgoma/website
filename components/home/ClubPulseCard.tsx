import Image from 'next/image'
import Link from 'next/link'

interface ClubPulseCardProps {
    club: {
        name: string
        slug: string
        texture: 'circuit' | 'marble wave' | 'curtain' | 'none'
        latestUpdate?: {
            title: string
            photo: string
            date: string
        }
    }
}

export default function ClubPulseCard({ club }: ClubPulseCardProps) {
    return (
        <Link
            href={`/clubs/${club.slug}`}
            className="bento-item bg-white rounded-xl shadow-lg hover:shadow-xl transition-all overflow-hidden flex flex-col group border border-light-grey"
        >
            {/* Latest Photo - Top Half */}
            {club.latestUpdate?.photo && (
                <div className="relative h-48 w-full overflow-hidden">
                    <Image
                        src={club.latestUpdate.photo}
                        alt={club.latestUpdate.title}
                        fill
                        className="object-cover object-top group-hover:scale-105 transition-transform duration-500"
                    />
                    <div className="absolute top-4 right-4 bg-white/90 backdrop-blur-sm px-3 py-1 rounded-full text-xs font-bold text-victory-red shadow-sm">
                        Total Focus for 2026
                    </div>
                </div>
            )}

            {/* Content - Bottom Half */}
            <div className="p-6 relative flex-grow flex flex-col justify-between">
                <div>
                    {/* Club Name with Red Accent */}
                    <div className="flex items-center justify-between mb-3">
                        <h3 className="font-serif font-bold text-xl text-victory-blue">
                            {club.name}
                        </h3>
                    </div>

                    {/* Latest Update */}
                    {club.latestUpdate ? (
                        <>
                            <p className="text-slate-grey text-sm mb-3 font-medium line-clamp-2">
                                {club.latestUpdate.title}
                            </p>
                            <div className="flex items-center space-x-2">
                                <div className="w-2 h-2 bg-victory-red rounded-full animate-pulse"></div>
                                <span className="text-xs text-slate-grey-light uppercase tracking-wide">
                                    {new Date(club.latestUpdate.date).toLocaleDateString('en-US', {
                                        month: 'short',
                                        day: 'numeric',
                                    })}
                                </span>
                            </div>
                        </>
                    ) : (
                        <p className="text-slate-grey-light text-sm">
                            No recent updates
                        </p>
                    )}
                </div>

                {/* Hover Arrow */}
                <div className="mt-4 flex justify-end">
                    <span className="text-victory-red text-sm font-bold group-hover:translate-x-1 transition-transform flex items-center">
                        View Club <svg className="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path strokeLinecap="round" strokeLinejoin="round" strokeWidth={2} d="M17 8l4 4m0 0l-4 4m4-4H3" /></svg>
                    </span>
                </div>
            </div>
        </Link>
    )
}
