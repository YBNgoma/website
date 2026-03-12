'use client'

import { useEffect, useRef } from 'react'
import { motion } from 'framer-motion'

interface HeroProps {
    title: string;
    subtitle: string;
    backgroundImageUrl: string;
}

export default function HeroSection({ title, subtitle, backgroundImageUrl }: HeroProps) {
    const videoRef = useRef<HTMLVideoElement>(null)

    useEffect(() => {
        if (videoRef.current) {
            videoRef.current.play().catch(err => console.log('Video autoplay failed:', err))
        }
    }, [])

    return (
        <section className="relative h-[85vh] min-h-[600px] overflow-hidden">
            {/* Background - Tech-Prestige Overlay + Real Image */}
            <div className="absolute inset-0 bg-slate-grey-dark z-0">
                <div className="absolute inset-0 opacity-40">
                    <img src={backgroundImageUrl} alt="Hero Background" className="w-full h-full object-cover object-top" />
                </div>
                {/* Clean dark gradient for high contrast text */}
                <div className="absolute inset-0 bg-gradient-to-r from-slate-grey-dark/95 via-slate-grey-dark/70 to-transparent"></div>
            </div>

            {/* Content */}
            <div className="relative z-10 w-full max-w-7xl mx-auto px-4 h-full flex flex-col justify-center items-center pt-20 text-center">
                <motion.div
                    initial="hidden"
                    animate="visible"
                    variants={{
                        hidden: { opacity: 0 },
                        visible: {
                            opacity: 1,
                            transition: {
                                staggerChildren: 0.2
                            }
                        }
                    }}
                    className="max-w-5xl"
                >
                    <motion.div
                        variants={{
                            hidden: { opacity: 0, y: 20 },
                            visible: { opacity: 1, y: 0, transition: { duration: 0.8, ease: "easeOut" } }
                        }}
                        className="inline-block px-3 py-1 bg-victory-red/10 border border-victory-red/30 rounded-full text-victory-red-light text-sm font-bold uppercase tracking-widest mb-6"
                    >
                        Since 2026
                    </motion.div>

                    <motion.h1
                        variants={{
                            hidden: { opacity: 0, y: 20 },
                            visible: { opacity: 1, y: 0, transition: { duration: 0.8, ease: "easeOut" } }
                        }}
                        className="text-5xl md:text-7xl font-serif font-bold mb-6 leading-tight shadow-black drop-shadow-lg"
                        style={{ color: '#FFFFFF' }}
                        dangerouslySetInnerHTML={{ __html: title.replace('\n', '<br />') }}
                    />

                    <motion.p
                        variants={{
                            hidden: { opacity: 0, y: 20 },
                            visible: { opacity: 1, y: 0, transition: { duration: 0.8, ease: "easeOut" } }
                        }}
                        className="text-lg md:text-xl text-light-grey font-light mb-10 leading-relaxed border-l-4 border-victory-red pl-6 mx-auto" style={{ color: '#F3F4F6' }}>
                        {subtitle}
                    </motion.p>

                    <motion.div
                        variants={{
                            hidden: { opacity: 0, y: 20 },
                            visible: { opacity: 1, y: 0, transition: { duration: 0.8, ease: "easeOut" } }
                        }}
                        className="flex flex-col sm:flex-row gap-4 justify-center"
                    >
                        <a
                            href="#admissions"
                            className="px-8 py-4 bg-victory-blue text-pure-white min-w-[180px] text-center rounded-sm font-bold uppercase tracking-wider hover:bg-victory-blue-light transition-all shadow-lg border border-victory-blue-light/30"
                        >
                            Apply Now
                        </a>
                        <a
                            href="#about"
                            className="px-8 py-4 bg-pure-white text-victory-blue min-w-[180px] text-center rounded-sm font-bold uppercase tracking-wider hover:bg-light-grey transition-all shadow-lg"
                        >
                            Find Out More
                        </a>
                    </motion.div>
                </motion.div>
            </div>

            {/* Bottom Geometric Decoration */}
            <div className="absolute bottom-0 left-0 right-0 h-24 bg-gradient-to-t from-pure-white to-transparent pointer-events-none"></div>
        </section>
    )
}
