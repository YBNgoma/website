'use client'

import { useState, useEffect } from 'react'
import Link from 'next/link'

export default function ParentDock() {
    const [isVisible, setIsVisible] = useState(true)
    const [lastScrollY, setLastScrollY] = useState(0)

    useEffect(() => {
        const handleScroll = () => {
            const currentScrollY = window.scrollY

            // Show dock when scrolling up, hide when scrolling down
            if (currentScrollY < lastScrollY || currentScrollY < 100) {
                setIsVisible(true)
            } else {
                setIsVisible(false)
            }

            setLastScrollY(currentScrollY)
        }

        window.addEventListener('scroll', handleScroll, { passive: true })
        return () => window.removeEventListener('scroll', handleScroll)
    }, [lastScrollY])

    return (
        <div
            className={`md:hidden fixed bottom-0 left-0 right-0 z-[var(--z-fixed)] transition-transform duration-300 ${isVisible ? 'translate-y-0' : 'translate-y-full'
                }`}
        >
            <div className="glass red-accent shadow-xl">
                <div className="flex justify-around items-center px-4 py-3">
                    {/* Calendar Link */}
                    <Link
                        href="/calendar"
                        className="flex flex-col items-center space-y-1 px-4 py-2 rounded-lg hover:bg-victory-red hover:bg-opacity-10 transition-colors"
                    >
                        <svg
                            className="w-6 h-6 text-slate-grey"
                            fill="none"
                            stroke="currentColor"
                            viewBox="0 0 24 24"
                        >
                            <path
                                strokeLinecap="round"
                                strokeLinejoin="round"
                                strokeWidth={2}
                                d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"
                            />
                        </svg>
                        <span className="text-xs font-medium text-slate-grey">Calendar</span>
                    </Link>

                    {/* News Link */}
                    <Link
                        href="/news"
                        className="flex flex-col items-center space-y-1 px-4 py-2 rounded-lg hover:bg-victory-red hover:bg-opacity-10 transition-colors relative"
                    >
                        <svg
                            className="w-6 h-6 text-slate-grey"
                            fill="none"
                            stroke="currentColor"
                            viewBox="0 0 24 24"
                        >
                            <path
                                strokeLinecap="round"
                                strokeLinejoin="round"
                                strokeWidth={2}
                                d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"
                            />
                        </svg>
                        <span className="text-xs font-medium text-slate-grey">News</span>
                        {/* Red dot for new updates */}
                        <div className="absolute top-1 right-3 w-2 h-2 bg-victory-red rounded-full"></div>
                    </Link>

                    {/* Clubs Link */}
                    <Link
                        href="/clubs"
                        className="flex flex-col items-center space-y-1 px-4 py-2 rounded-lg hover:bg-victory-red hover:bg-opacity-10 transition-colors"
                    >
                        <svg
                            className="w-6 h-6 text-slate-grey"
                            fill="none"
                            stroke="currentColor"
                            viewBox="0 0 24 24"
                        >
                            <path
                                strokeLinecap="round"
                                strokeLinejoin="round"
                                strokeWidth={2}
                                d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"
                            />
                        </svg>
                        <span className="text-xs font-medium text-slate-grey">Clubs</span>
                    </Link>
                </div>
            </div>
        </div>
    )
}
