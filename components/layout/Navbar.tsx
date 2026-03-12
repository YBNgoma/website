'use client'

import { useState, useEffect } from 'react'
import Link from 'next/link'
import Image from 'next/image'

export default function Navbar() {
    const [isScrolled, setIsScrolled] = useState(false)
    const [isMobileMenuOpen, setIsMobileMenuOpen] = useState(false)

    // Handle scroll effect
    useEffect(() => {
        const handleScroll = () => {
            setIsScrolled(window.scrollY > 20)
        }
        window.addEventListener('scroll', handleScroll)
        return () => window.removeEventListener('scroll', handleScroll)
    }, [])

    return (
        <header className="fixed top-0 left-0 right-0 z-50 font-sans transition-transform duration-300">

            {/* 1. Top Utility Bar - Victory Navy */}
            <div className="bg-victory-blue text-pure-white text-xs py-2 px-4 hidden md:block">
                <div className="container mx-auto flex justify-end items-center space-x-6">
                    <Link href="/newsletter" className="hover:text-victory-red-light transition-colors">Newsletters</Link>
                    <Link href="/parents" className="hover:text-victory-red-light transition-colors">Parents Portal</Link>
                    <Link href="/news" className="hover:text-victory-red-light transition-colors">News</Link>
                    <Link href="/calendar" className="hover:text-victory-red-light transition-colors">Calendar</Link>
                    <Link href="/contact" className="hover:text-victory-red-light transition-colors">Contact</Link>
                    <Link href="/login" className="hover:text-victory-red-light transition-colors font-semibold">LMS Login</Link>
                    <Link
                        href="/apply"
                        className="bg-victory-red-light hover:bg-victory-red text-pure-white px-3 py-1 rounded-sm font-bold uppercase tracking-wider transition-colors"
                    >
                        Apply Now
                    </Link>
                </div>
            </div>

            {/* 2. Main Navigation Bar - White */}
            <div
                className={`bg-pure-white transition-all duration-300 ${isScrolled ? 'shadow-md py-2' : 'py-4 shadow-sm'
                    }`}
            >
                <div className="container mx-auto px-4 flex justify-between items-center">

                    {/* Logo */}
                    <Link href="/" className="flex items-center space-x-3 group">
                        <div className="relative w-12 h-12 md:w-16 md:h-16 flex-shrink-0">
                            <Image
                                src="/images/logo.png"
                                alt="The Victory College Logo"
                                fill
                                className="object-contain"
                            />
                        </div>
                        <div className="flex flex-col">
                            <span className="font-serif font-bold text-xl md:text-2xl text-victory-blue leading-none">
                                The Victory College
                            </span>
                            <span className="text-[10px] md:text-xs text-slate-grey-light tracking-widest uppercase mt-1 group-hover:text-victory-red transition-colors">
                                Excellence Through Innovation
                            </span>
                        </div>
                    </Link>

                    {/* Desktop Navigation */}
                    <nav className="hidden md:flex items-center space-x-8 text-sm font-bold text-slate-grey-dark tracking-wide">
                        <Link href="/" className="hover:text-victory-red transition-colors">Home</Link>

                        {/* Dropdown 1: About */}
                        <div className="relative group cursor-pointer py-2">
                            <span className="flex items-center hover:text-victory-red transition-colors">
                                About <svg className="w-3 h-3 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path strokeLinecap="round" strokeLinejoin="round" strokeWidth={2} d="M19 9l-7 7-7-7" /></svg>
                            </span>
                            {/* Dropdown Menu */}
                            <div className="absolute top-full left-0 w-48 bg-pure-white shadow-xl rounded-b-md opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-200 transform translate-y-2 group-hover:translate-y-0 border-t-2 border-victory-red">
                                <div className="py-2">
                                    <Link href="/about" className="block px-4 py-2 hover:bg-light-grey hover:text-victory-red">Our Story</Link>
                                    <Link href="/leadership" className="block px-4 py-2 hover:bg-light-grey hover:text-victory-red">Leadership</Link>
                                    <Link href="/campus" className="block px-4 py-2 hover:bg-light-grey hover:text-victory-red">Campus</Link>
                                </div>
                            </div>
                        </div>

                        <Link href="/academics" className="hover:text-victory-red transition-colors">Academics</Link>
                        <Link href="/clubs" className="hover:text-victory-red transition-colors">Clubs & Societies</Link>
                        <Link href="/admissions" className="hover:text-victory-red transition-colors">Admissions</Link>

                    </nav>

                    {/* Mobile Menu Button */}
                    <button
                        className="md:hidden text-victory-blue focus:outline-none"
                        onClick={() => setIsMobileMenuOpen(!isMobileMenuOpen)}
                    >
                        <svg className="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path
                                strokeLinecap="round"
                                strokeLinejoin="round"
                                strokeWidth={2}
                                d={isMobileMenuOpen ? "M6 18L18 6M6 6l12 12" : "M4 6h16M4 12h16M4 18h16"}
                            />
                        </svg>
                    </button>
                </div>
            </div>

            {/* Mobile Menu Overlay */}
            {isMobileMenuOpen && (
                <div className="md:hidden bg-pure-white absolute top-full left-0 right-0 shadow-xl border-t border-light-grey animate-slide-down">
                    <div className="flex flex-col py-4 px-4 space-y-4 text-victory-blue font-medium">
                        <Link href="/" className="hover:text-victory-red" onClick={() => setIsMobileMenuOpen(false)}>Home</Link>
                        <Link href="/about" className="hover:text-victory-red" onClick={() => setIsMobileMenuOpen(false)}>About Us</Link>
                        <Link href="/academics" className="hover:text-victory-red" onClick={() => setIsMobileMenuOpen(false)}>Academics</Link>
                        <Link href="/clubs" className="hover:text-victory-red" onClick={() => setIsMobileMenuOpen(false)}>Clubs</Link>
                        <Link href="/admissions" className="hover:text-victory-red" onClick={() => setIsMobileMenuOpen(false)}>Admissions</Link>
                        <hr className="border-light-grey my-2" />
                        <Link href="/parents" className="text-slate-grey-light hover:text-victory-red" onClick={() => setIsMobileMenuOpen(false)}>Parent Portal</Link>
                        <Link href="/login" className="text-slate-grey-light hover:text-victory-red font-semibold" onClick={() => setIsMobileMenuOpen(false)}>LMS Login</Link>
                        <Link href="/apply" className="text-victory-red font-bold uppercase tracking-wider" onClick={() => setIsMobileMenuOpen(false)}>Apply Now</Link>
                    </div>
                </div>
            )}
        </header>
    )
}
