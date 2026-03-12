import Link from 'next/link'

interface PageHeroProps {
    title: string
    subtitle: string
    image: string
    pillText?: string
    align?: 'center' | 'left'
}

export default function PageHero({
    title,
    subtitle,
    image,
    pillText,
    align = 'center'
}: PageHeroProps) {
    return (
        <section className="relative h-[60vh] min-h-[500px] overflow-hidden flex items-center justify-center">
            {/* Background Image & Overlay */}
            <div className="absolute inset-0 bg-slate-grey-dark z-0">
                <div className="absolute inset-0 opacity-50">
                    <img
                        src={image}
                        alt={title}
                        className="w-full h-full object-cover object-top"
                    />
                </div>
                {/* Gradient Overlay for Text Readability */}
                <div className="absolute inset-0 bg-gradient-to-t from-slate-grey-dark via-slate-grey-dark/60 to-transparent"></div>
            </div>

            {/* Content Container */}
            <div className={`relative z-10 container mx-auto px-4 w-full flex flex-col ${align === 'center' ? 'items-center text-center' : 'items-start text-left'}`}>
                <div className="max-w-4xl animate-slide-up">

                    {/* Optional Pill Badge */}
                    {pillText && (
                        <div className="inline-block px-4 py-1 bg-victory-red text-white text-sm font-bold rounded-full mb-6 uppercase tracking-widest border border-white/20 shadow-lg">
                            {pillText}
                        </div>
                    )}

                    {/* Main Title */}
                    <h1 className="text-5xl md:text-7xl font-serif font-bold text-white mb-6 drop-shadow-lg leading-tight">
                        {title}
                        {/* Underline Accent */}
                        <div className={`h-2 bg-victory-red mt-4 rounded-full ${align === 'center' ? 'mx-auto w-24' : 'w-24'}`}></div>
                    </h1>

                    {/* Subtitle */}
                    <p className="text-xl md:text-2xl text-light-grey font-light leading-relaxed max-w-3xl mx-auto drop-shadow-md">
                        {subtitle}
                    </p>
                </div>
            </div>

            {/* Bottom Decorative Curve */}
            <div className="absolute bottom-0 left-0 right-0 h-16 bg-gradient-to-t from-off-white to-transparent opacity-90"></div>
        </section>
    )
}
